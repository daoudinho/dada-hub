<?php

namespace App\Modules\Coach\Models;

use App\Models\User;
use App\Modules\Coach\Database\Factories\ConversationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Échange avec le coach : premier échange, débrief d'une course, retour sur une séance annulée, ou discussion libre.
 *
 * « pending » : le coach attend l'athlète (débrief en attente) ; « open » : en cours ; « closed » : terminé.
 */
class Conversation extends Model
{
    use BelongsToUser;

    /** @use HasFactory<ConversationFactory> */
    use HasFactory;

    public const KINDS = ['onboarding' => 'Premier échange', 'debrief' => 'Débrief', 'cancellation' => 'Séance annulée', 'chat' => 'Discussion'];

    /** Jours sans nouveau message après lesquels une discussion est purgée. */
    public const RETENTION_DAYS = 15;

    protected $table = 'coach_conversations';

    protected $fillable = ['kind', 'session_id', 'planned_workout_id', 'activity_id', 'title', 'status', 'context_hash'];

    /** @return HasMany<Message, $this> */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('id');
    }

    /** @return HasMany<Proposal, $this> */
    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }

    /** @return BelongsTo<RunningSession, $this> */
    public function session(): BelongsTo
    {
        return $this->belongsTo(RunningSession::class, 'session_id');
    }

    /**
     * Séance de fitness prévue (retour sur une séance de salle annulée).
     *
     * @return BelongsTo<PlannedWorkout, $this>
     */
    public function plannedWorkout(): BelongsTo
    {
        return $this->belongsTo(PlannedWorkout::class, 'planned_workout_id');
    }

    /** Séance annulée dont parle un retour d'annulation : de course ou de salle. */
    public function cancelledItem(): RunningSession|PlannedWorkout|null
    {
        return $this->kind === 'cancellation' ? ($this->session ?? $this->plannedWorkout) : null;
    }

    /** Un retour sur une séance annulée peut être fermé par l'athlète : il quitte l'accueil sans être effacé. */
    public function isClosableByAthlete(): bool
    {
        return $this->kind === 'cancellation';
    }

    /** @return BelongsTo<RunningActivity, $this> */
    public function activity(): BelongsTo
    {
        return $this->belongsTo(RunningActivity::class, 'activity_id');
    }

    public function kindLabel(): string
    {
        return self::KINDS[$this->kind] ?? $this->kind;
    }

    /** Un débrief ou un retour d'annulation pas encore fait : affiché comme « en attente » sur le tableau de bord. */
    public function isAwaitingFeedback(): bool
    {
        return in_array($this->kind, ['debrief', 'cancellation'], true) && $this->status !== 'closed';
    }

    /**
     * Supprime les discussions de l'athlète sans message depuis RETENTION_DAYS jours (messages et propositions avec elles).
     * Le coach ne relit jamais une ancienne discussion : ce qui compte est déjà gardé ailleurs (mémoire, fiche, ressentis,
     * bilans des courses). Restent le premier échange (il marque l'athlète comme accueilli), un débrief ou un retour
     * d'annulation encore en attente, et une discussion dont une proposition attend une réponse.
     *
     * @return int nombre de discussions supprimées
     */
    public static function purgeStale(User $user): int
    {
        $cutoff = now()->subDays(self::RETENTION_DAYS);

        return static::ownedBy($user)
            ->where('kind', '!=', 'onboarding')
            ->where('created_at', '<', $cutoff)
            ->where(fn ($query) => $query->whereNotIn('kind', ['debrief', 'cancellation'])->orWhere('status', 'closed'))
            ->whereDoesntHave('messages', fn ($query) => $query->where('created_at', '>=', $cutoff))
            ->whereDoesntHave('proposals', fn ($query) => $query->where('status', 'pending'))
            ->delete();
    }

    protected static function newFactory(): ConversationFactory
    {
        return ConversationFactory::new();
    }
}
