<?php

use App\Models\DocumentSection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    public ?DocumentSection $documentSection = null; // null = create, set = edit

    public $name = '';
    public $heading = '';
    public $sub_heading = '';
    public $slug = '';
    public $pdfs = [];
    public $title = '';
    public bool $slugEdited = false;

    public function mount(?DocumentSection $documentSection = null): void
    {
        if ($documentSection?->exists) {
            $this->documentSection = $documentSection;
            $this->name = $documentSection->name;
            $this->title = $documentSection->title ?? '';
            $this->heading = $documentSection->heading ?? '';
            $this->sub_heading = $documentSection->sub_heading ?? '';
            $this->slug = $documentSection->slug;
            $this->slugEdited = true;
        }
    }

    public function updatedName($value): void
    {
        if (! $this->slugEdited) {
            $this->slug = Str::slug($value);
        }

        if ($this->heading === '') {
            $this->heading = $value;
        }

        if ($this->title === '') {
            $this->title = $value;
        }
    }

    public function updatedSlug($value): void
    {
        $this->slugEdited = true;
        $this->slug = Str::slug($value);
    }

    protected function rules(): array
    {
        // A PDF is required only when the section has none yet
        $needsPdf = ! $this->documentSection?->getFirstMedia('pdf');

        return [
            'name'        => ['required', 'string', 'max:255'],
            'title'       => ['required', 'string', 'max:255'],
            'heading'     => ['required', 'string', 'max:255'],
            'sub_heading' => ['nullable', 'string', 'max:255'],
            'slug'        => [
                'required', 'string', 'max:255', 'alpha_dash',
                Rule::unique('document_sections', 'slug')->ignore($this->documentSection?->id),
            ],
            'pdfs'   => [$needsPdf ? 'required' : 'nullable', 'array', 'max:10'],
            'pdfs.*' => ['file', 'mimes:pdf', 'max:51200'],
        ];
    }

    #[Computed]
    public function currentPdfs()
    {
        return $this->documentSection?->getMedia('pdf') ?? collect();
    }

    public function removePdf(int $mediaId): void
    {
        // Scoped to this section, so other records' files can't be deleted
        $media = $this->documentSection?->media()
            ->where('collection_name', 'pdf')
            ->findOrFail($mediaId);

        $media?->delete();

        $this->documentSection?->unsetRelation('media');
        unset($this->currentPdfs);
    }

    public function save()
    {
        $this->slug = Str::slug($this->slug);

        $data = $this->validate();

        $attributes = [
            'name'        => $data['name'],
            'title'       => $data['title'],
            'heading'     => $data['heading'],
            'sub_heading' => $data['sub_heading'] ?: null,
            'slug'        => $data['slug'],
        ];

        if ($this->documentSection) {
            $this->documentSection->update($attributes);
            $section = $this->documentSection;
            $message = 'Document section updated.';
        } else {
            $section = DocumentSection::create($attributes);
            $message = 'Document section created.';
        }

        foreach ($this->pdfs as $pdf) {
            $section->addMedia($pdf->getRealPath())
                ->usingName(pathinfo($pdf->getClientOriginalName(), PATHINFO_FILENAME))
                ->usingFileName($pdf->getClientOriginalName())
                ->toMediaCollection('pdf');
        }

        session()->flash('success', $message);

        return $this->redirectRoute('document-sections.index', navigate: true);
    }
};
?>

<div class="space-y-6">
    <flux:heading size="xl" level="1">
        {{ $documentSection ? 'Edit Document Section' : 'New Document Section' }}
    </flux:heading>

    <form wire:submit="save" class="space-y-6">
        <flux:input wire:model.live.debounce.300ms="name" label="Name" placeholder="e.g. Annual Report" />
        <flux:input wire:model="title" label="Title" description="Shown on the PDF download card."
            placeholder="e.g. Environmental Impact Assessment Report" />
        <flux:input wire:model="heading" label="Heading" description="Shown in the page banner."
            placeholder="e.g. Environmental Impact Assessment RLNG-II" />

        <flux:input wire:model="sub_heading" label="Sub Heading (optional)" placeholder="e.g. Updated June 2017" />

        <flux:input wire:model.blur="slug" label="Slug" placeholder="annual-report" />

        <div class="space-y-2">
            @foreach ($this->currentPdfs as $media)
            <div wire:key="media-{{ $media->id }}" class="flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300">
                <a href="{{ route('document-sections.download', [$documentSection, $media]) }}" target="_blank"
                    class="underline text-blue-600 dark:text-blue-400">{{ $media->file_name }}</a>
                <span class="text-zinc-400">({{ $media->human_readable_size }})</span>

                @if ($this->currentPdfs->count() > 1)
                <flux:button size="xs" variant="danger" wire:click="removePdf({{ $media->id }})"
                    wire:confirm="Delete this PDF?">Remove</flux:button>
                @endif
            </div>
            @endforeach

            <flux:input type="file" wire:model="pdfs" accept="application/pdf" multiple
                :label="$documentSection ? 'Add more PDFs (optional)' : 'PDF files'" />
            <flux:error name="pdfs.*" />

            <div wire:loading wire:target="pdfs" class="text-sm text-zinc-500 dark:text-zinc-400">Uploading...</div>

            @foreach ($pdfs as $pdf)
            <div class="text-sm text-green-600 dark:text-green-400">Selected: {{ $pdf->getClientOriginalName() }}</div>
            @endforeach
        </div>

        <div class="flex gap-3">
            <flux:button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="pdfs, save">
                {{ $documentSection ? 'Update' : 'Save' }}
            </flux:button>
            <flux:button :href="route('document-sections.index')" wire:navigate>Cancel</flux:button>
        </div>
    </form>
</div>
