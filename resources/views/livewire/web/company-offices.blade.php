<div>
    <x-breadcrumb-with-image title="Company Offices" watermark="Company Offices"/>

    <div class="bread-crumb-large-area tmp-section-gapBottom pt--80 pt_md--40 pt_sm--40">
        <div class="container">
            <div class="row">
                <div>
                    <div class="d-flex flex-wrap gap-2 mb-5">
                        <div class="grow single-input">
                            <label>Search Location:</label>
                            <input class="ms-2 py-3" style="color: var(--color-heading-1); background-color: var(--color-info)"
                                type="search"
                                placeholder="text..."
                                wire:model.live.debounce.300ms="search"
                            >
                        </div>

                        <div style="min-width: 180px;" class="single-input px-1">
                            <select wire:model.live="region" class="ms-2 py-3 px-2" style="color: var(--color-heading-1); background-color: var(--color-info)">
                                <option value="">All Regions</option>
                                @foreach ($this->regions as $item)
                                    <option value="{{ $item }}">{{ ucwords(strtolower($item)) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="min-width: 240px;">
                            <select wire:model.live="department" class="ms-2 py-3 px-2" style="color: var(--color-heading-1); background-color: var(--color-info)">
                                <option value="">All Departments</option>
                                @foreach ($this->departments as $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="min-width: 150px;">
                            <button type="button" wire:click="clearFilters" style="color: var(--color-heading-1); background-color:var(--primary-500)" class="ms-2 px-3 py-3">
                                Clear
                            </button>
                        </div>
                    </div>

                    @if (!$this->region)
                        <div class="mb-3 mt-5">
                            <h5>Region: All</h5>
                        </div>
                    @else
                        <div class="mb-3 mt-5">
                            <h5>Region: {{ ucwords($this->region) }}</h5>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped align-middle w-full">
                            <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">Departments</th>
                                <th scope="col">Location</th>
                                <th scope="col">Address</th>
                                <th style="width: 12%" scope="col"></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($this->locations as $item)
                                <tr wire:key="company-location-{{ $item->id }}">
                                    <td class="text-center border-0"><button class="button-1"><x-building/></button></td>
                                    <td class="border-0">{{ $item->department }}</td>
                                    <td class="border-0">{{ $item->location }}</td>
                                    <td class="border-0"><x-location/>{{ $item->address }}</td>
                                    <td class="border-0"><button class="button-1"><x-map/>View on Map</button></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">No company locations found.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

{{--                    <div class="mt-3">--}}
{{--                        {{ $this->locations->links() }}--}}
{{--                    </div>--}}
                </div>
            </div>
        </div>
    </div>
</div>
