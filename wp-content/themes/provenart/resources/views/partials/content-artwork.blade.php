<tr @php(post_class())>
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
    <p>{{ get_field('provenance') }}</p>
    @if (get_field('publishable'))
      <a href="{{ get_permalink() }}" class="hover:text-provenart-muted shrink-0 rounded-lg bg-blue-950 px-3 py-1 text-xs font-medium text-amber-50">
        Katalog
      </a>
    @endif
  </td>
</tr>
