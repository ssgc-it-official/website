<?php

use App\Models\CapacityInfo;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component
{
    /** Kept in the URL (?tab=sindh) so a tab can be linked to and the back button works. */
    #[Url(as: 'tab', history: true, except: 'transmission')]
    public string $activeTab = 'transmission';

    public function setTab(string $tab): void
    {
        if (isset(CapacityInfo::TABS[$tab])) {
            $this->activeTab = $tab;
        }
    }

    /** Falls back to the first tab if the URL has an unknown value. */
    #[Computed]
    public function current(): string
    {
        return isset(CapacityInfo::TABS[$this->activeTab]) ? $this->activeTab : 'transmission';
    }

    /** The PDFs of the open tab. */
    #[Computed]
    public function documents(): array
    {
        $row = CapacityInfo::with('media')->find(CapacityInfo::TABS[$this->current]['id']);

        return $row ? $row->documents() : [];
    }
};
?>

@php
    $tabs      = \App\Models\CapacityInfo::TABS;
    $current   = $this->current;
    $documents = $this->documents;
@endphp

{{-- Livewire needs exactly one root element. Markup and styles are both in this file. --}}
<section class="tmp-section-gap ci" aria-label="Capacity information">
    <div class="container-3">

        {{-- Page heading --}}
        {{-- A div, not <header>: the theme styles every <header> as the site header (high z-index) --}}
        <div class="ci-heading">
            <h1 class="ci-heading-title">Capacity Information</h1>
            <p class="ci-heading-text">
                View or download capacity documents for gas transmission and for distribution in Sindh, Karachi and Balochistan.
            </p>
        </div>

        {{-- Tabs --}}
        <div class="ci-tabs" role="tablist" aria-label="Capacity information sections">
            @foreach ($tabs as $key => $tab)
                <button type="button" role="tab" wire:key="tab-{{ $key }}" wire:click="setTab('{{ $key }}')"
                    aria-selected="{{ $current === $key ? 'true' : 'false' }}"
                    @class(['ci-tab', 'is-active' => $current === $key])>
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </div>

        {{-- Loading bar shown while a tab loads --}}
        <div class="ci-progress" wire:loading.class="is-loading" wire:target="setTab" aria-hidden="true"></div>

        {{-- Panel --}}
        <div role="tabpanel" wire:key="panel-{{ $current }}" class="ci-panel" wire:loading.class="ci-loading"
            wire:target="setTab">

            <div class="ci-panel-head">
                <h2 class="ci-panel-title">{{ $tabs[$current]['label'] }}</h2>
                {{-- <span class="ci-badge">{{ count($documents) }} {{ count($documents) === 1 ? 'document' : 'documents' }}</span> --}}
            </div>

            @if (empty($documents))
                <p class="ci-empty">No documents are available for this section yet.</p>
            @else
                <ul class="ci-grid" role="list">
                    @foreach ($documents as $doc)
                        <li wire:key="doc-{{ $current }}-{{ $loop->index }}" style="--i: {{ $loop->index }}">
                            <article class="ci-card">
                                <span class="ci-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor"
                                        stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                                        <path d="M14 2v6h6" />
                                        <path d="M8 13h8" />
                                        <path d="M8 17h5" />
                                    </svg>
                                </span>

                                <div class="ci-body">
                                    <h3 class="ci-title">{{ $doc['title'] }}</h3>
                                    <p class="ci-meta">PDF · Updated {{ $doc['updated']->format('j F Y') }}</p>

                                    <div class="ci-actions">
                                        <a href="{{ $doc['url'] }}" target="_blank" rel="noopener noreferrer"
                                            class="ci-btn ci-btn--primary"
                                            aria-label="View {{ $doc['title'] }} (PDF, opens in a new tab)">View PDF</a>

                                        <a href="{{ $doc['url'] }}" download="{{ $doc['name'] }}"
                                            class="ci-btn ci-btn--ghost"
                                            aria-label="Download {{ $doc['title'] }} (PDF)">Download</a>
                                    </div>
                                </div>
                            </article>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- Styles (px sizes on purpose: the theme's root font size is small, so rem looks tiny) --}}
    <style>
        .ci {
            --ci-ink: #1C2539;
            --ci-muted: #5b6b7f;
            --ci-line: #dfe6ee;
            --ci-tint: #eef4fb;
            --ci-accent: #0b5cab;
            --ci-flame: #ff5f15;
        }

        /* Section: light background, space under the header and at the bottom */
        .ci.tmp-section-gap {
            padding-top: clamp(70px, 8vw, 110px);
            padding-bottom: clamp(60px, 8vw, 100px);
            background: #f6f8fb;
        }

        /* ---------- Page heading (centered) ---------- */
        .ci .ci-heading {
            max-width: 720px;
            margin: 0 auto 44px;
            text-align: center;
        }

        .ci .ci-heading-title {
            margin: 0;
            font-size: clamp(30px, 4vw, 42px);
            font-weight: 700;
            line-height: 1.2;
            color: var(--ci-ink);
        }

        .ci .ci-heading-title::after {
            content: "";
            display: block;
            width: 56px;
            height: 4px;
            margin: 16px auto 0;
            background: var(--ci-flame);
            border-radius: 4px;
        }

        .ci .ci-heading-text {
            margin: 18px 0 0;
            font-size: 17px;
            line-height: 1.6;
            color: var(--ci-muted);
        }

        /* ---------- Tabs: 4 equal buttons, 2x2 on smaller screens ---------- */
        .ci .ci-tabs {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .ci .ci-tab {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 60px;
            margin: 0;
            padding: 14px 16px;
            font: inherit;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.3;
            text-align: center;
            color: var(--ci-ink);
            background: #fff;
            border: 1px solid var(--ci-line);
            border-radius: 12px;
            box-shadow: none;
            cursor: pointer;
            appearance: none;
            transition: color .2s ease, background .2s ease, border-color .2s ease, box-shadow .2s ease, transform .15s ease;
        }

        .ci .ci-tab:hover {
            color: var(--ci-accent);
            border-color: var(--ci-accent);
        }

        .ci .ci-tab:active {
            transform: scale(.97);
        }

        .ci .ci-tab.is-active {
            color: #fff;
            background: var(--ci-ink);
            border-color: var(--ci-ink);
            box-shadow: 0 6px 20px rgba(28, 37, 57, .18);
        }

        .ci .ci-tab.is-active::after {
            content: "";
            position: absolute;
            left: 18px;
            right: 18px;
            bottom: -1px;
            height: 3px;
            background: var(--ci-flame);
            border-radius: 3px 3px 0 0;
            animation: ci-grow .35s ease both;
        }

        .ci .ci-tab:focus-visible {
            outline: 3px solid var(--ci-accent);
            outline-offset: 2px;
        }

        /* ---------- Loading bar ---------- */
        .ci .ci-progress {
            height: 3px;
            margin-top: 14px;
            overflow: hidden;
            border-radius: 3px;
        }

        .ci .ci-progress.is-loading::before {
            content: "";
            display: block;
            width: 35%;
            height: 100%;
            background: var(--ci-flame);
            animation: ci-slide .8s ease-in-out infinite;
        }

        /* ---------- Panel ---------- */
        .ci .ci-panel {
            padding-top: 27px;
            transition: opacity .2s ease;
            animation: ci-fade-up .45s ease both;
        }

        .ci .ci-panel.ci-loading {
            opacity: .5;
            pointer-events: none;
            animation: none; /* lets the dimmed opacity show while loading */
        }

        .ci .ci-panel-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 24px;
        }

        .ci .ci-panel-title {
            margin: 0;
            padding-left: 14px;
            font-size: clamp(22px, 2.4vw, 28px);
            font-weight: 700;
            line-height: 1.3;
            color: var(--ci-ink);
            border-left: 4px solid var(--ci-flame);
        }

        .ci .ci-badge {
            padding: 6px 14px;
            font-size: 14px;
            font-weight: 600;
            color: var(--ci-accent);
            background: var(--ci-tint);
            border-radius: 999px;
        }

        /* ---------- Cards ---------- */
        .ci .ci-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 440px), 1fr));
            gap: 20px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        /* Cards appear one after another */
        .ci .ci-grid > li {
            animation: ci-fade-up .45s ease both;
            animation-delay: calc(var(--i, 0) * 90ms + 100ms);
        }

        .ci .ci-card {
            display: flex;
            gap: 20px;
            height: 100%;
            padding: 24px;
            background: #fff;
            border: 1px solid var(--ci-line);
            border-radius: 14px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .ci .ci-card:hover {
            border-color: var(--ci-accent);
            box-shadow: 0 6px 20px rgba(11, 92, 171, .12);
        }

        .ci .ci-icon {
            flex: none;
            display: grid;
            place-items: center;
            width: 60px;
            height: 60px;
            color: var(--ci-accent);
            background: var(--ci-tint);
            border-radius: 12px;
        }

        .ci .ci-body {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .ci .ci-title {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            line-height: 1.35;
            color: var(--ci-ink);
        }

        .ci .ci-meta {
            margin: 0;
            font-size: 14px;
            color: var(--ci-muted);
        }

        .ci .ci-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        .ci .ci-btn {
            display: inline-flex;
            align-items: center;
            padding: 11px 20px;
            font-size: 14px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            border: 1px solid transparent;
            border-radius: 8px;
            transition: background .2s ease, color .2s ease, border-color .2s ease;
        }

        .ci .ci-btn:focus-visible {
            outline: 3px solid var(--ci-accent);
            outline-offset: 2px;
        }

        .ci .ci-btn--primary {
            color: #fff;
            background: var(--ci-flame);
        }

        .ci .ci-btn--primary:hover {
            color: #fff;
            background: #e04e0c;
        }

        .ci .ci-btn--ghost {
            color: var(--ci-ink);
            background: #fff;
            border-color: var(--ci-line);
        }

        .ci .ci-btn--ghost:hover {
            color: var(--ci-accent);
            border-color: var(--ci-accent);
        }

        .ci .ci-empty {
            margin: 0;
            padding: 40px 24px;
            font-size: 16px;
            text-align: center;
            color: var(--ci-muted);
            background: #fff;
            border: 1px dashed var(--ci-line);
            border-radius: 14px;
        }

        /* ---------- Animations ---------- */
        @keyframes ci-slide {
            from { transform: translateX(-100%); }
            to   { transform: translateX(290%); }
        }

        @keyframes ci-fade-up {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes ci-grow {
            from { transform: scaleX(0); }
            to   { transform: scaleX(1); }
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 991px) {
            .ci .ci-tabs {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575px) {
            .ci .ci-tab {
                min-height: 52px;
                padding: 12px;
                font-size: 15px;
            }

            .ci .ci-card {
                flex-direction: column;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .ci .ci-tab,
            .ci .ci-panel,
            .ci .ci-card,
            .ci .ci-btn {
                transition: none;
            }

            .ci .ci-tab.is-active::after,
            .ci .ci-progress.is-loading::before,
            .ci .ci-panel,
            .ci .ci-grid > li {
                animation: none;
            }
        }
    </style>
</section>
