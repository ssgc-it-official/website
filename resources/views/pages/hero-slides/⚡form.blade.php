<?php

use App\Models\HeroSlide;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Image\Enums\Fit;
use Spatie\Image\Image;

new class extends Component {
    use WithFileUploads;

    public ?HeroSlide $heroSlide = null; // null = create, set = edit

    public $key = '';
    public $tagline = '';
    public $title_line1 = '';
    public $title_line2 = '';
    public $text = '';
    public $btn1_label = '';
    public $btn1_url = '';
    public $btn2_label = '';
    public $btn2_url = '';
    public bool $show_helpline = false;
    public $sort = 0;
    public bool $is_active = true;
    public $image;
    public $video;

    public function mount(?HeroSlide $heroSlide = null): void
    {
        if ($heroSlide?->exists) {
            $this->heroSlide     = $heroSlide;
            $this->key           = $heroSlide->key ?? '';
            $this->tagline       = $heroSlide->tagline ?? '';
            $this->title_line1   = $heroSlide->title_line1;
            $this->title_line2   = $heroSlide->title_line2 ?? '';
            $this->text          = $heroSlide->text ?? '';
            $this->btn1_label    = $heroSlide->btn1_label ?? '';
            $this->btn1_url      = $heroSlide->btn1_url ?? '';
            $this->btn2_label    = $heroSlide->btn2_label ?? '';
            $this->btn2_url      = $heroSlide->btn2_url ?? '';
            $this->show_helpline = $heroSlide->show_helpline;
            $this->sort          = $heroSlide->sort;
            $this->is_active     = $heroSlide->is_active;
        } else {
            $this->sort = (HeroSlide::max('sort') ?? 0) + 1; // new slide goes last
        }
    }

    #[Computed]
    public function currentImage()
    {
        return $this->heroSlide?->getFirstMedia('image');
    }

    #[Computed]
    public function currentVideo()
    {
        return $this->heroSlide?->getFirstMedia('video');
    }

    // Keep the key lowercase with dashes only
    public function updatedKey($value): void
    {
        $this->key = Str::slug($value);
    }

    // Reject a wrong image type as soon as it is chosen
    public function updatedImage(): void
    {
        $this->validateOnly('image', [
            'image' => ['file', 'mimes:webp', 'mimetypes:image/webp', 'max:10240'],
        ], [
            'image.mimes'     => 'Only .webp images are allowed.',
            'image.mimetypes' => 'Only .webp images are allowed.',
        ]);
    }

    // Reject a wrong video type as soon as it is chosen
    public function updatedVideo(): void
    {
        $this->validateOnly('video', [
            'video' => ['file', 'mimetypes:video/mp4,video/webm', 'max:51200'],
        ], [
            'video.mimetypes' => 'Only MP4 or WebM videos are allowed.',
            'video.max'       => 'The video must not be larger than 50 MB.',
        ]);
    }

    // Delete the saved video immediately
    public function removeVideo(): void
    {
        if ($this->heroSlide) {
            $this->heroSlide->clearMediaCollection('video');
            unset($this->currentVideo);
        }
    }

    public function save()
    {
        $this->key = Str::slug($this->key);

        $data = $this->validate([
            'key'           => ['required', 'string', 'max:100', 'alpha_dash'],
            'tagline'       => ['nullable', 'string', 'max:255'],
            'title_line1'   => ['required', 'string', 'max:255'],
            'title_line2'   => ['nullable', 'string', 'max:255'],
            'text'          => ['nullable', 'string', 'max:1000'],
            'btn1_label'    => ['nullable', 'string', 'max:100'],
            'btn1_url'      => ['nullable', 'string', 'max:2048'],
            'btn2_label'    => ['nullable', 'string', 'max:100'],
            'btn2_url'      => ['nullable', 'string', 'max:2048'],
            'show_helpline' => ['boolean'],
            'sort'          => ['required', 'integer', 'min:0'],
            'is_active'     => ['boolean'],
            'image'         => [
                $this->heroSlide ? 'nullable' : 'required',
                'file',
                'mimes:webp',
                'mimetypes:image/webp',
                'max:10240',
            ],
            'video'         => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:51200'],
        ], [
            'image.mimes'     => 'Only .webp images are allowed.',
            'image.mimetypes' => 'Only .webp images are allowed.',
            'video.mimetypes' => 'Only MP4 or WebM videos are allowed.',
            'video.max'       => 'The video must not be larger than 50 MB.',
        ]);

        unset($data['image'], $data['video']);

        // trim text fields, empty strings -> null
        $data = array_map(function ($v) {
            $v = is_string($v) ? trim($v) : $v;
            return $v === '' ? null : $v;
        }, $data);

        if ($this->heroSlide) {
            $this->heroSlide->update($data);
            $slide = $this->heroSlide;
        } else {
            $slide = HeroSlide::create($data);
        }

        if ($this->image) {
            // Temp file with a real .webp extension so Spatie knows the output format
            $tmp = tempnam(sys_get_temp_dir(), 'hero_');
            $webpPath = $tmp . '.webp';
            rename($tmp, $webpPath);

            Image::load($this->image->getRealPath())
                ->fit(Fit::Max, 1920, 1920)
                ->save($webpPath);

            $slide->addMedia($webpPath)
                ->usingFileName(pathinfo($this->image->getClientOriginalName(), PATHINFO_FILENAME) . '.webp')
                ->toMediaCollection('image');

            @unlink($webpPath);
        }

        if ($this->video) {
            $ext = strtolower($this->video->getClientOriginalExtension()) ?: 'mp4';

            $slide->addMedia($this->video->getRealPath())
                ->usingFileName(Str::slug(pathinfo($this->video->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $ext)
                ->toMediaCollection('video');
        }

        session()->flash('success', 'Slide saved.');

        return $this->redirectRoute('hero-slides.index', navigate: true);
    }
};
?>

<div class="space-y-6">
    <flux:heading size="xl" level="1">{{ $heroSlide ? 'Edit Slide' : 'New Slide' }}</flux:heading>

    <form wire:submit="save" class="space-y-6 max-w-2xl">
        <flux:input wire:model.blur="key" label="Section key"
            description="Unique name that identifies this slide, e.g. home-slide-1. Lowercase letters, numbers and dashes only."
            placeholder="home-slide-1" />

        <flux:input wire:model="tagline" label="Tagline (small text above title)"
            placeholder="Powering Homes And Industries Across Sindh & Balochistan" />

        <flux:input wire:model="title_line1" label="Title line 1" placeholder="Safe, Reliable" />
        <flux:input wire:model="title_line2" label="Title line 2 (optional)" placeholder="Natural Gas Supply" />

        <flux:textarea wire:model="text" label="Description" rows="3" />

        <div class="grid grid-cols-2 gap-4">
            <flux:input wire:model="btn1_label" label="Button 1 label" placeholder="Apply for New Connection" />
            <flux:input wire:model="btn1_url" label="Button 1 link" placeholder="/new-connection" />
            <flux:input wire:model="btn2_label" label="Button 2 label" placeholder="Pay Your Bill" />
            <flux:input wire:model="btn2_url" label="Button 2 link" placeholder="/pay-bill" />
        </div>

        <flux:switch wire:model="show_helpline" label="Show 24/7 helpline (1199)" />

        <div class="grid grid-cols-2 gap-4">
            <flux:input type="number" wire:model="sort" label="Order" description="Smaller number shows first." />
            <div class="pt-6">
                <flux:switch wire:model="is_active" label="Active" />
            </div>
        </div>

        {{-- Background image --}}
        <div class="space-y-2">
            @if ($this->currentImage)
            <img src="{{ $this->currentImage->getUrl() }}" class="h-32 rounded object-cover" alt="">
            @endif

            <flux:input type="file" wire:model="image" accept=".webp,image/webp"
                :label="$heroSlide ? 'Replace background image (optional)' : 'Background image'"
                description="WebP format only, about 1920×900. Also used as the video poster and on phones." />

            <div wire:loading wire:target="image" class="text-sm text-zinc-500">Uploading...</div>

            @error('image') <div class="text-sm text-red-600">{{ $message }}</div> @enderror

            @if ($image && ! $errors->has('image'))
            <img src="{{ $image->temporaryUrl() }}" class="h-32 rounded object-cover" alt="">
            @endif
        </div>

        {{-- Background video --}}
        <div class="space-y-2">
            @if ($this->currentVideo)
            <video src="{{ $this->currentVideo->getUrl() }}" class="h-32 rounded" controls muted
                preload="metadata"></video>
            <div class="text-sm text-zinc-500">
                {{ $this->currentVideo->file_name }} ({{ $this->currentVideo->human_readable_size }})
            </div>
            <flux:button type="button" size="sm" variant="danger" wire:click="removeVideo"
                wire:confirm="Remove the saved video?">Remove video</flux:button>
            @endif

            <flux:input type="file" wire:model="video" accept="video/mp4,video/webm"
                :label="$this->currentVideo ? 'Replace background video (optional)' : 'Background video (optional)'"
                description="MP4 or WebM, up to 50 MB. Plays muted and looped behind the text." />

            <div wire:loading wire:target="video" class="text-sm text-zinc-500">Uploading video...</div>

            @error('video') <div class="text-sm text-red-600">{{ $message }}</div> @enderror

            @if ($video && ! $errors->has('video'))
            <div class="text-sm text-green-600">Selected: {{ $video->getClientOriginalName() }}</div>
            @endif
        </div>

        <div class="flex gap-3">
            <flux:button type="submit" variant="primary" wire:loading.attr="disabled"
                wire:target="image, video, save">
                {{ $heroSlide ? 'Update' : 'Save' }}
            </flux:button>
            <flux:button :href="route('hero-slides.index')" wire:navigate>Cancel</flux:button>
        </div>
    </form>
</div>
