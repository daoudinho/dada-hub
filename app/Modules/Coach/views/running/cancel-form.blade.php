{{-- Annuler une séance prévue (course ou salle), raison facultative. Séance du jour : la vidéo de motivation passe d'abord. Paramètres : $action, $date. --}}
<form method="POST" action="{{ $action }}" class="form" style="margin-top:12px" {{ $date->isToday() ? 'data-motivation' : '' }}>
  @csrf
  <label class="field"><span>Annuler la séance (raison facultative)</span><input name="reason" maxlength="500" placeholder="Fatigue, douleur, imprévu…"></label>
  <div><button class="btn danger small">Annuler la séance</button></div>
</form>
