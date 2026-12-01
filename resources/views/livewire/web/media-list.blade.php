<div>
    <x-breadcrumb :title="$category->name" :watermark="$category->name" />

    <div class="tmp-section-gap">
        <div class="container">

            @if ($category->slug === 'advertisements')

                {{-- Advertisements: all images, no links, no detail page --}}
                <div class="row g-4">
                    @forelse ($images as $image)
                        <div class="col-lg-4 col-md-6" wire:key="img-{{ $image->id }}">
                            {{ $image->img('card', [
                                'alt'     => $category->name,
                                'loading' => 'lazy',
                                'class'   => 'w-100 rounded shadow',
                                'style'   => 'height:auto;',
                            ]) }}
                        </div>
                    @empty
                        <p class="text-center text-muted">Nothing published yet.</p>
                    @endforelse
                </div>

                <div class="mt--60">{{ $images->links() }}</div>

            @else

                {{-- Other categories: cards that open the detail page --}}
                <div class="row g-5">
                    @forelse ($posts as $post)
                        @php($url = route('media.show', [$category->slug, $post->slug]))

                        <div class="col-lg-4 col-md-6" wire:key="post-{{ $post->id }}">
                            <a href="{{ $url }}" class="d-block mb-3">
                                {{ $post->thumbnail()?->img('card', [
                                    'alt'     => $post->title,
                                    'loading' => 'lazy',
                                    'class'   => 'w-100 rounded shadow',
                                    'style'   => 'height:auto;',
                                ]) }}
                            </a>

                            <h4 class="mb-1"><a href="{{ $url }}">{{ $post->title }}</a></h4>
                            <small class="text-muted d-block mb-2">{{ $post->published_at->format('F j, Y') }}</small>

                            @if ($post->excerpt)
                                <p>{{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}</p>
                            @endif

                            <a href="{{ $url }}">Read more…</a>
                        </div>
                    @empty
                        <p class="text-center text-muted">Nothing published yet.</p>
                    @endforelse
                </div>

                <div class="mt--60">{{ $posts->links() }}</div>

            @endif

        </div>
    </div>
</div>
