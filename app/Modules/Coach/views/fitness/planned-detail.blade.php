{{-- Exercices d'une séance de fitness prévue : machine, cible, repos, réglages et consignes de placement. Paramètre : $planned (exercices et machines chargés). --}}
@if ($planned->notes)<p class="desc small">{{ $planned->notes }}</p>@endif
<ol class="planned-items">
  @foreach ($planned->items as $item)
    <li>
      <strong>{{ $item->exercise->name }}</strong>
      <span class="muted small">· {{ $item->exercise->equipment?->name ?? 'poids du corps' }}</span>
      <div><strong>{{ $item->target() }}</strong>@if ($item->restLabel())<span class="muted small"> · {{ $item->restLabel() }}</span>@endif</div>
      @if ($item->notes)<div class="small">{{ $item->notes }}</div>@endif
      @if ($item->exercise->notes)<div class="small muted">{{ $item->exercise->notes }}</div>@endif
      @if ($item->exercise->tips)
        <ul class="tips">@foreach ($item->exercise->tips as $tip)<li>{{ $tip }}</li>@endforeach</ul>
      @endif
    </li>
  @endforeach
</ol>
