<li
  class="post-list__item group relative z-0 border-t border-provenart-ink py-6 transition-[margin,padding,background-color] duration-200 ease-out hover:z-10 hover:-mt-1.5 hover:bg-[#f0feb7] hover:pt-[calc(1.5rem+0.375rem)] motion-reduce:hover:mt-0 motion-reduce:hover:pt-6"
>
  <div
    class="post-list__inner grid grid-cols-1 items-start gap-4 origin-bottom transition-transform duration-200 ease-out group-hover:scale-y-[1.02] motion-reduce:group-hover:scale-none min-[48rem]:grid-cols-[8.5rem_minmax(0,1fr)_22rem] min-[48rem]:gap-x-10"
  >
    <time
      class="post-list__date m-0 font-mono text-sm text-provenart-ink min-[48rem]:col-start-1"
      datetime="{{ esc_attr(get_post_time('c', true)) }}"
    >
      {{ esc_html(get_the_date('j. n. Y')) }}
    </time>

    <h2 class="post-list__title m-0 min-w-0 text-xl font-bold leading-tight max-w-[40rem] min-[48rem]:col-start-2 sm:text-2xl pr-15">
      <a href="{{ esc_url(get_permalink()) }}" class="text-inherit">
        {!! get_the_title() !!}
      </a>
    </h2>

    <figure class="post-list__media m-0 w-full max-w-[22rem] min-[48rem]:col-start-3 min-[48rem]:justify-self-end">
      @if (has_post_thumbnail())
        {!! get_the_post_thumbnail(null, 'medium', [
          'class' => 'post-list__image block aspect-[4/3] h-auto w-full object-cover',
          'loading' => 'lazy',
          'decoding' => 'async',
        ]) !!}
      @endif
    </figure>
  </div>
</li>