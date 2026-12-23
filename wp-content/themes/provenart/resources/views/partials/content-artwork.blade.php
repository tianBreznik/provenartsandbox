<tr @php(post_class(get_field('publishable') ? 'artwork-archive-row--katalog' : 'artwork-archive-row--compact'))">
  <td class="font-semibold tabular-nums align-top">
    <a href="{{ get_permalink() }}" class="hover:text-provenart-muted">
      {{ get_field('inv_nr_fzc') }}
    </a>
  </td>
  <td class="tabular-nums align-top">{{ get_field('description') }}</td>
  <td class="align-top break-words">{{ get_field('author') }}</td>
  <td class="align-top break-words">{{ get_field('measurements') }}</td>
  <td class="align-top">{{ get_field('dating') }}</td>
  <td class="align-top break-words">
    <p class="mb-2">{{ get_field('provenance') }}</p>
    @if (get_field('publishable'))
      <a href="{{ get_permalink() }}" class="provenart-btn-hover-scale inline-flex shrink-0 rounded-lg bg-black px-3 py-1 my-3 text-xs font-medium text-amber-50">
        Katalog
      </a>
    @endif
  </td>
</tr>
