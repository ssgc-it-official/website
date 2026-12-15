<?php

use App\Models\HeroSlide;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public string $search = '';

    #[Computed]
    public function slides()
    {
        $term = trim($this->search);

        return HeroSlide::with('media')
            ->when($term !== '', function ($query) use ($term) {
                $query->where(function ($q) use ($term) {
                    $q->where('key', 'like', "%{$term}%")
                        ->orWhere('title_line1', 'like', "%{$term}%")
                        ->orWhere('title_line2', 'like', "%{$term}%");
                });
            })
            ->orderBy('key')
            ->get();
    }

    public function toggleActive(int $id): void
    {
        $slide = HeroSlide::findOrFail($id);
        $slide->update(['is_active' => ! $slide->is_active]);
        unset($this->slides);
    }

    public function delete(int $id): void
    {
        HeroSlide::findOrFail($id)->delete(); // also deletes all image files
        unset($this->slides);
        session()->flash('success', 'Slide deleted.');
    }
};
?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <flux:heading size="xl" level="1">Home Slider</flux:heading>
        <flux:button variant="primary" :href="route('hero-slides.create')" wire:navigate>New Slide</flux:button>
    </div>

    @if (session('success'))
        <flux:callout variant="success" icon="check-circle" :heading="session('success')" />
    @endif

    <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
        placeholder="Search by key or title..." class="max-w-sm" clearable />

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Image</flux:table.column>
            <flux:table.column>Key</flux:table.column>
            <flux:table.column>Title</flux:table.column>
            <flux:table.column>Order</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse ($this->slides as $slide)
            <flux:table.row :key="$slide->id">
                <flux:table.cell>
                    @if ($url = $slide->getFirstMediaUrl('image', 'tablet') ?: $slide->getFirstMediaUrl('image'))
                        <img src="{{ $url }}" class="h-12 w-24 rounded object-cover" alt="">
                    @endif
                </flux:table.cell>
                <flux:table.cell>{{ $slide->key }}</flux:table.cell>
                <flux:table.cell>{{ $slide->title_line1 }} {{ $slide->title_line2 }}</flux:table.cell>
                <flux:table.cell>{{ $slide->sort }}</flux:table.cell>
                <flux:table.cell>
                    <button type="button" wire:click="toggleActive({{ $slide->id }})" title="Click to toggle">
                        <flux:badge :color="$slide->is_active ? 'green' : 'zinc'">
                            {{ $slide->is_active ? 'Active' : 'Hidden' }}
                        </flux:badge>
                    </button>
                </flux:table.cell>
                <flux:table.cell class="flex gap-2">
                    <flux:button size="sm" :href="route('hero-slides.edit', $slide)" wire:navigate>Edit</flux:button>
                    <flux:button size="sm" variant="danger" wire:click="delete({{ $slide->id }})"
                        wire:confirm="Delete this slide?">Delete</flux:button>
                </flux:table.cell>
            </flux:table.row>
            @empty
            <flux:table.row>
                <flux:table.cell colspan="6">No slides found.</flux:table.cell>
            </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
