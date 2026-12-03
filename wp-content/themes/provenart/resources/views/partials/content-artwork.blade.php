<tr @php(post_class())>
  <td class="font-semibold tabular-nums align-top">
    <a href="{{ get_permalink() }}" class="hover:text-provenart-muted">
      {{ get_field('inv_nr_fzc') }}
    </a>
  </td>
  <td class="tabular-nums align-top">{{ get_field('description') }}</td>
  <td class="align-top break-words">
    <a href="{{ get_permalink() }}" class="hover:text-provenart-muted font-medium">
      {{ get_field('author') }}
    </a>
  </td>
  <td class="align-top break-words">{{ get_field('measurements') }}</td>
  <td class="align-top">{{ get_field('dating') }}</td>
  <td class="align-top break-words">{{ get_field('provenance') }}</td>
</tr>
