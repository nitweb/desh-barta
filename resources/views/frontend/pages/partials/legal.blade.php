<div class="pg-legal">
    <aside>
        <div class="pg-toc">
            <p class="pg-kicker">On this page</p>
            <ol>
                @foreach ($sections as $heading => $body)
                    <li><a href="#{{ Str::slug($heading) }}">{{ $heading }}</a></li>
                @endforeach
            </ol>
            <button type="button" class="pg-btn pg-btn-line" data-print>Print this page</button>
        </div>
    </aside>

    <article>
        <p class="pg-updated">Last updated: {{ $updated }}</p>
        @foreach ($sections as $heading => $body)
            <section id="{{ Str::slug($heading) }}">
                <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <h2>{{ $heading }}</h2>
                <p>{{ $body[0] }}</p>
                @if (count($body) > 1)
                    <ul>
                        @foreach (array_slice($body, 1) as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endforeach
    </article>
</div>
