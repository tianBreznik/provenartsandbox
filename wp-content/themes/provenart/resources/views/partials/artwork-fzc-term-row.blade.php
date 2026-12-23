@php
  $termIds = array_values(array_filter((array) (get_field($fieldKey) ?: [])));
@endphp

@if ($termIds !== [])
  <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
    <span class="text-sm font-medium text-provenart-muted">{{ $label }}</span>
    <span class="text-provenart-ink">
      @foreach ($termIds as $termId)
        @php($term = get_term((int) $termId))
        @if ($term && ! is_wp_error($term))
          {{ $term->name }}@if (! $loop->last), @endif
        @endif
      @endforeach
    </span>
  </li>
@endif