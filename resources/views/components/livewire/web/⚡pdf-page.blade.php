<?php

use App\Models\DocumentSection;
use App\Models\HeroSlide;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.template-1')] class extends Component
{
    public DocumentSection $section;

    public ?HeroSlide $banner = null;

    public string $bg = '';

    public function mount(string $slug): void
    {
        $this->section = DocumentSection::query()
            ->where('slug', $slug)
            ->firstOrFail();

        $this->banner = HeroSlide::with('media')
            ->where('is_active', true)
            ->where('key', $this->section->slug)
            ->first();

        $this->bg = $this->banner?->getFirstMediaUrl('image', 'desktop')
            ?: $this->banner?->getFirstMediaUrl('image')
            ?: asset('assets/images/banner/default.webp');
    }
};
?>

<div>
    <!-- Breadcrumb Start -->
    <x-breadcrumb-with-image :title="$section->title" :bg="$bg" />
    <!-- Breadcrumb End -->

    @php($files = $section->getMedia('pdf'))

    <div class="container tmp-section-gapBottom pt--80 pt_md--40 pt_sm--40">
        {{-- One flex row holds all the cards --}}
        <div style="display: flex; flex-direction: row; flex-wrap: nowrap; justify-content: center; gap: 24px;">
            @foreach ($files as $media)
                @php($title = $files->count() > 1 ? $media->name : $section->sub_heading)

                <div wire:key="pdf-{{ $media->id }}"
                     class="d-flex flex-column justify-content-between align-items-center text-center bg-primary text-white shadow-lg rounded-5 py-5 px-3"
                     style="flex: 1 1 0; min-width: 0; max-width: 700px;">
                    <h5 class="text-white text-break">{{ $title }} PDF</h5>

                    <a href="{{ $media->getUrl() }}" download class="pdf-download my-4">
                        <span class="pdf-icon-wrapper shadow">
                            <img src="{{ asset('assets/images/pdf.svg') }}" alt="Download {{ $title }}">
                        </span>
                    </a>

                    <div>Updated: {{ $media->created_at?->format('F j, Y') }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <style>
        .pdf-download { display: inline-block; text-decoration: none; }
        .pdf-icon-wrapper {
            width: 100px; height: 100px; padding: 20px;
            display: inline-flex; align-items: center; justify-content: center;
            background: #fff; border-radius: 50%;
            transition: background-color .3s ease, transform .3s ease;
        }
        .pdf-download:hover .pdf-icon-wrapper { background: #ffff00; transform: scale(1.08); }
    </style>
</div>
