<li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
  <span class="text-sm font-medium text-provenart-muted">{{ $label }}</span>
  <span class="text-provenart-ink">
    @if (! empty($multiline))
      {!! nl2br(e($value)) !!}
    @else
      {{ $value }}
    @endif
  </span>
</li>