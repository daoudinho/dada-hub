{{-- Champs du ressenti rapide (effort, forme, sommeil, douleurs). Paramètres : $required ; $measuredSleep (DailyWellness de la nuit
     précédant la course, mesurée par la montre) : la question du sommeil disparaît alors au profit de la mesure. --}}
@php
  $measuredSleep = $measuredSleep ?? null;
  $scales = array_filter([
      'rpe' => ['Effort ressenti', range(1, 10), '1 très facile · 10 maximal'],
      'freshness' => ['Forme avant la séance', range(1, 5), '1 épuisé·e · 5 en pleine forme'],
      'sleep' => $measuredSleep ? null : ['Sommeil des dernières nuits', range(1, 5), '1 très mauvais · 5 excellent'],
  ]);
@endphp
<div class="quick">
  @foreach ($scales as $name => [$label, $values, $hint])
    <fieldset class="field" style="border:0;padding:0">
      <legend class="small" style="padding:0;font-weight:700;color:var(--muted)">{{ $label }} <span class="muted" style="font-weight:400">({{ $hint }})</span></legend>
      <div class="scale">
        @foreach ($values as $value)
          <label>
            <input type="radio" name="{{ $name }}" value="{{ $value }}" @checked((int) old($name) === $value) @if (($required ?? false) && $name !== 'sleep') required @endif>
            <span>{{ $value }}</span>
          </label>
        @endforeach
      </div>
    </fieldset>
  @endforeach
  @if ($measuredSleep)
    <p class="small muted">Sommeil mesuré par ta montre : <strong>{{ $measuredSleep->sleepLabel() }}</strong>@if ($measuredSleep->sleep_score) (score {{ $measuredSleep->sleep_score }})@endif</p>
  @endif
  <label class="field"><span>Douleurs ou gênes ?</span><textarea name="pain_notes" rows="3" maxlength="1000" placeholder="Mollet gauche un peu tendu au 5e km, genou droit qui tire dans les descentes…">{{ old('pain_notes') }}</textarea></label>
</div>
