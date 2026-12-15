<?php

use App\Models\Popup;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

new class extends Component {
    use WithFileUploads, WithPagination;

    public ?int $editingId = null;

    public string $title = '';
    public string $slug = '';
    public string $start_date = '';
    public string $end_date = '';
    public bool $is_active = true;

    public $image; // TemporaryUploadedFile
    public ?string $existingImageUrl = null;

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('popups', 'slug')->ignore($this->editingId),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['boolean'],
            'image' => [
                $this->editingId ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,webp',
                'max:2048', // 2 MB max
            ],
        ];
    }

    protected array $messages = [
        'image.mimes' => 'The popup image must be a JPG or WebP file.',
        'image.max' => 'The popup image must not exceed 2 MB.',
    ];

    public function updatedTitle(string $value): void
    {
        if (!$this->editingId) {
            $this->slug = Str::slug($value);
        }
    }

    public function save(): void
    {
        $this->validate();

        $popup = Popup::updateOrCreate(
            ['id' => $this->editingId],
            [
                'title' => $this->title,
                'slug' => Str::slug($this->slug),
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'is_active' => $this->is_active,
            ]
        );

        if ($this->image) {
            $popup->addMedia($this->image->getRealPath())
                ->usingFileName($this->image->hashName())
                ->toMediaCollection('popup_image');
        }

        session()->flash('success', $this->editingId ? 'Popup updated successfully.' : 'Popup created successfully.');
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $popup = Popup::findOrFail($id);

        $this->editingId = $popup->id;
        $this->title = $popup->title;
        $this->slug = $popup->slug;
        $this->start_date = $popup->start_date->format('Y-m-d');
        $this->end_date = $popup->end_date->format('Y-m-d');
        $this->is_active = $popup->is_active;
        $this->existingImageUrl = $popup->getFirstMediaUrl('popup_image', 'square_600');
        $this->image = null;
        $this->resetValidation();
    }

    public function delete(int $id): void
    {
        $popup = Popup::findOrFail($id);
        $popup->delete(); // Automatically deletes associated Spatie media

        if ($this->editingId === $id) {
            $this->resetForm();
        }

        session()->flash('success', 'Popup deleted.');
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'title', 'slug', 'start_date', 'end_date', 'image', 'existingImageUrl']);
        $this->is_active = true;
        $this->resetValidation();
    }

    public function with(): array
    {
        return [
            'popups' => Popup::with('media')->latest()->paginate(10),
        ];
    }
};
?>

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    @if (session('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            role="alert"
            class="mb-6 flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
        >
            <span>{{ session('success') }}</span>
            <button
                type="button"
                @click="show = false"
                aria-label="Close"
                class="ml-4 inline-flex h-6 w-6 items-center justify-center rounded-md text-emerald-700 hover:bg-emerald-100 hover:text-emerald-900 focus:outline-none"
            >
                &times;
            </button>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Form Column -->
        <div class="lg:col-span-5">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 bg-gray-50 px-5 py-3.5 text-sm font-bold text-gray-900">
                    {{ $editingId ? 'Edit Popup' : 'Create New Popup' }}
                </div>
                <div class="p-5">
                    <form wire:submit="save">
                        <div class="mb-4">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Title <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                wire:model.live="title"
                                class="block w-full rounded-lg border px-3 py-2 text-sm text-gray-900 shadow-sm focus:outline-none focus:ring-2 {{ $errors->has('title') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20' }}"
                            >
                            @error('title')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Page Slug / Identifier <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                wire:model="slug"
                                placeholder="e.g. home, pricing"
                                class="block w-full rounded-lg border px-3 py-2 text-sm text-gray-900 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 {{ $errors->has('slug') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20' }}"
                            >
                            <p class="mt-1 text-xs text-gray-500">Use this slug (or the generated ID) to render the
                                popup on a page.</p>
                            @error('slug')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4 grid grid-cols-2 gap-4">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    From Date <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="date"
                                    wire:model="start_date"
                                    class="block w-full rounded-lg border px-3 py-2 text-sm text-gray-900 shadow-sm focus:outline-none focus:ring-2 {{ $errors->has('start_date') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20' }}"
                                >
                                @error('start_date')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    To Date <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="date"
                                    wire:model="end_date"
                                    class="block w-full rounded-lg border px-3 py-2 text-sm text-gray-900 shadow-sm focus:outline-none focus:ring-2 {{ $errors->has('end_date') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20' }}"
                                >
                                @error('end_date')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Popup Image (600x600px, JPG/WebP, Max 2MB)
                                @if(!$editingId)
                                    <span class="text-red-500">*</span>
                                @endif
                            </label>
                            <input
                                type="file"
                                wire:model="image"
                                accept=".jpg,.jpeg,.webp"
                                class="block w-full rounded-lg border text-sm text-gray-700 file:mr-4 file:border-0 file:bg-gray-100 file:px-3.5 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200 focus:outline-none {{ $errors->has('image') ? 'border-red-500' : 'border-gray-300' }}"
                            >
                            <div wire:loading wire:target="image" class="mt-1 text-xs text-gray-500">Uploading
                                preview...
                            </div>
                            @error('image')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4 flex items-center">
                            <input
                                type="checkbox"
                                wire:model="is_active"
                                id="isActiveSwitch"
                                class="peer sr-only"
                            >
                            <label
                                for="isActiveSwitch"
                                class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-gray-200 transition-colors duration-200 ease-in-out peer-checked:bg-blue-600 peer-focus:ring-2 peer-focus:ring-blue-500 peer-focus:ring-offset-2 after:pointer-events-none after:inline-block after:h-5 after:w-5 after:translate-x-0 after:rounded-full after:bg-white after:shadow after:transition after:duration-200 after:ease-in-out peer-checked:after:translate-x-5"
                            ></label>
                            <label for="isActiveSwitch" class="ml-3 cursor-pointer text-sm text-gray-700">
                                Active
                            </label>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                {{ $editingId ? 'Update Popup' : 'Save Popup' }}
                            </button>
                            @if ($editingId)
                                <button
                                    type="button"
                                    wire:click="resetForm"
                                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2"
                                >
                                    Cancel
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table Column -->
        <div class="lg:col-span-7">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 bg-gray-50 px-5 py-3.5 text-sm font-bold text-gray-900">
                    Managed Popups
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Preview</th>
                            <th class="px-4 py-3">ID / Slug</th>
                            <th class="px-4 py-3">Title</th>
                            <th class="px-4 py-3">Schedule</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($popups as $item)
                            <tr wire:key="popup-{{ $item->id }}" class="transition hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3">
                                    <img
                                        src="{{ $item->getFirstMediaUrl('popup_image', 'square_600') }}"
                                        alt="{{ $item->title }}"
                                        class="h-[55px] w-[55px] rounded-lg object-cover"
                                    >
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <span
                                        class="inline-block rounded bg-gray-600 px-2 py-0.5 text-xs font-medium text-white">#{{ $item->id }}</span><br>
                                    <code
                                        class="mt-1 inline-block rounded bg-gray-100 px-1.5 py-0.5 text-xs text-pink-600">{{ $item->slug }}</code>
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $item->title }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-xs text-gray-600">
                                    {{ $item->start_date->format('M d, Y') }}<br>
                                    to {{ $item->end_date->format('M d, Y') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    @if ($item->is_active)
                                        <span
                                            class="inline-flex items-center rounded-md bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
                                                Active
                                            </span>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-md bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">
                                                Inactive
                                            </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            wire:click="edit({{ $item->id }})"
                                            class="inline-flex items-center rounded-md border border-blue-600 px-2.5 py-1 text-xs font-medium text-blue-600 transition hover:bg-blue-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="delete({{ $item->id }})"
                                            wire:confirm="Delete this popup?"
                                            class="inline-flex items-center rounded-md border border-red-600 px-2.5 py-1 text-xs font-medium text-red-600 transition hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">No popups created
                                    yet.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($popups->hasPages())
                    <div class="border-t border-gray-200 bg-gray-50 px-5 py-3">
                        {{ $popups->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
