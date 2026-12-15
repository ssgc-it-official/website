@props(['target' => null])

@php
    $popup = \App\Models\Popup::with('media')->activeForTarget($target)->first();
    $imageUrl = $popup?->getFirstMediaUrl('popup_image', 'square_600');
@endphp

@if ($popup && $imageUrl)
    @php
        $modalId = 'sitePopupModal_' . $popup->id;
    @endphp

    @once
        <style>
            .modal-backdrop.show {
                --bs-backdrop-opacity: 0.35; /* Default is 0.5; lower = lighter */
                opacity: 0.5;
            }
        </style>
    @endonce

    <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0 position-relative">
                    <!-- Close Button -->
                    <button type="button"
                            class="btn-close btn-close-white position-absolute top-0 end-0 m-3 p-2 bg-white bg-opacity-75 rounded-circle shadow"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                            style="z-index: 10;">
                            X
                    </button>

                    <!-- 600x600 Image with 2px Orange Border & Shadow -->
                    <img src="{{ $imageUrl }}"
                         alt="{{ $popup->title }}"
                         class="img-fluid rounded d-block mx-auto"
                         width="600"
                         height="600"
                         style="border: 2px solid #fd7e14; box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.55);">
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('{{ $modalId }}');
            if (modalEl && typeof bootstrap !== 'undefined') {
                const popupModal = new bootstrap.Modal(modalEl, {
                    backdrop: true,
                    keyboard: true
                });
                popupModal.show();
            }
        });
    </script>
    @endpush
@endif
