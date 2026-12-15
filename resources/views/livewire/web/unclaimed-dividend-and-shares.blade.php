<div>
    <x-breadcrumb-with-image title="Unclaimed Dividend & Shares" :bg="$bg"/>

    <div class="bread-crumb-large-area tmp-section-gapBottom pt--80 pt_md--40 pt_sm--40">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-9">

                    {{-- Header --}}
                    <div class="text-center mb-4">
                        <p class="text-muted mb-0">
                            Enter your Folio / CDC Account Number below to search for your records.
                        </p>
                    </div>

                    {{-- Search Form --}}
                    <div class="card bg-light border mb-4">
                        <div class="card-body p-4">
                            <form wire:submit="search" novalidate>
                                <label for="folio_number" class="form-label fw-semibold">
                                    Folio / CDC Account Number
                                </label>

                                <div class="row g-2">
                                    <div class="col-sm">
                                        <input
                                            type="text"
                                            id="folio_number"
                                            wire:model="folio_number"
                                            class="form-control form-control-lg @error('folio_number') is-invalid @enderror"
                                            placeholder="Enter Folio / CDC Account Number"
                                            autocomplete="off"
                                            required
                                        >
                                        @error('folio_number')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="col-sm-auto d-grid">
                                        <button type="submit" class="btn btn-primary btn-lg px-4 fw-semibold"
                                                wire:loading.attr="disabled">
                                            <span wire:loading.remove wire:target="search">Search</span>
                                            <span wire:loading wire:target="search">
                                        <span class="spinner-border spinner-border-sm me-1" role="status"
                                              aria-hidden="true"></span>
                                        Searching...
                                    </span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Not Found Alert --}}
                    @if ($searched && $notFoundError)
                        <div class="alert alert-danger mb-4" role="alert">
                            {{ $notFoundError }}
                        </div>
                    @endif

                    {{-- =========================================================
                         DIVIDEND RESULTS
                         ========================================================= --}}
                    @if ($records->isNotEmpty())
                        <div class="mt-4">
                            <h5 class="fw-bold mb-3 mt-5">UNPAID DIVIDEND</h5>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle bg-white mb-0">
                                    <thead class="table-light">
                                    <tr>
                                        <th class="text-center">Dividend Issue</th>
                                        <th>Folio / CDC Account #</th>
                                        <th>Name of Shareholder</th>
                                        <th>Amount</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($records as $record)
                                        <tr>
                                            <td class="text-center">{{ $record->d_issue }}</td>
                                            <td>{{ $record->folio_number }}</td>
                                            <td>{{ $record->shareholder_name }}</td>
                                            <td>{{ number_format((float) $record->amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    {{-- =========================================================
                         UNCLAIMED SHARES RESULTS
                         ========================================================= --}}
                    @if ($share_records->isNotEmpty())
                        <div class="mt-5">
                            <h5 class="fw-bold mt-5 mb-3">UNCLAIMED BONUS / RIGHT SHARES</h5>

                            <div class="table-responsive border" style="max-height: 350px;">
                                <table class="table table-bordered table-hover align-middle bg-white mb-0">
                                    <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Issue Number</th>
                                        <th class="text-center">Folio / CDC Account #</th>
                                        <th>Name of Shareholder</th>
                                        <th class="text-center">Number of Shares</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($share_records as $share_record)
                                        <tr>
                                            <td>{{ $share_record->issue_number }}</td>
                                            <td class="text-center">{{ $share_record->folio_number }}</td>
                                            <td>{{ $share_record->name }}</td>
                                            <td class="text-center">{{ number_format((int) $share_record->total_shares) }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
