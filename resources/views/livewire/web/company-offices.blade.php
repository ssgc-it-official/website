<div>
    <x-breadcrumb-with-image title="Company Offices" watermark="Company Offices"/>

    <div class="bread-crumb-large-area tmp-section-gapBottom pt--80 pt_md--40 pt_sm--40">
        <div class="container">
            <div class="row">
                <div>
                    <div style="border:2px solid #ddd; padding:0 0 12px 0; border-radius:5px;">
                        <div class="ps-2 bg-gray-100 rounded-2">
                            <h5 class="py-2 px-1">Search Location <i class="fas fa-map-marker-alt" style="color: var(--primary-500)"></i></h5>
                        </div>

                        <div class="row w-100 align-items-center px-3">
                            {{-- Headings --}}
                            <div class="col-md-3 d-none d-md-block ps-5 fs-5">
                                <div class="ps-5">
                                    <div class="ps-4">
                                        LOCATION
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 d-none d-md-block ps-4 fs-5">
                                REGION
                            </div>

                            <div class="col-md-3 d-none d-md-block ps-4 fs-5">
                                DEPARTMENT
                            </div>

                            <div class="col-md-3 d-none d-md-block"></div>


                            {{-- Location Search --}}
                            <div class="col-12 col-md-3 py-2">
                                <div class="d-flex align-items-center">
                                    <label class="text-nowrap mb-0">
                                        Search:
                                    </label>

                                    <input class="ms-2 py-3 w-100 input-blue"
                                        style="min-width: 0; height:41px;"
                                        type="search"
                                        placeholder="Location..."
                                        wire:model.live.debounce.300ms="search">
                                </div>
                            </div>


                            {{-- Region --}}
                            <div class="col-12 col-md-3 py-2">
                                <select wire:model.live="region"
                                        class="w-100 py-3 px-3 input-blue">
                                    <option value="">All Regions</option>

                                    @foreach ($this->regions as $item)
                                        <option value="{{ $item }}">
                                            {{ ucwords(strtolower($item)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            {{-- Department --}}
                            <div class="col-12 col-md-3 py-2">
                                <select wire:model.live="department"
                                        class="w-100 py-3 px-3 input-blue">
                                    <option value="">All Departments</option>

                                    @foreach ($this->departments as $item)
                                        <option value="{{ $item }}">
                                            {{ $item }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            {{-- Clear Button --}}
                            <div class="col-12 col-md-3 py-2">
                                <button type="button"
                                        wire:click="clearFilters"
                                        class="px-3 py-3 input-orange">
                                    Clear
                                </button>
                            </div>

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
                                    <td class="text-center border-0">
                                        <button class="button-1">
                                            <x-building/>
                                        </button>
                                    </td>
                                    <td class="border-0">{{ $item->department }}</td>
                                    <td class="border-0"><x-location-blue/>{{ $item->location }}</td>
                                    </td>
                                    <td class="border-0">
                                        <x-location/>{{ $item->address }}</td>
                                    <td class="border-0">
                                        <button class="button-1">
                                            <x-map/>
                                            View on Map
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">No company locations found.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
