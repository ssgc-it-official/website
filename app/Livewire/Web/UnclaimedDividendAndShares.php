<?php

namespace App\Livewire\Web;

use App\Models\DividendRecord;
use App\Models\HeroSlide;
use App\Models\MenuItem;
use App\Models\UnclaimedShare;
use DB;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Validate;
use Livewire\Component;

class UnclaimedDividendAndShares extends Component
{
    #[Validate('required|string|max:100', as: 'Folio / CDC Account Number')]
    public string $folio_number = '';

    public Collection $records;
    public Collection $share_records;
    public string $notFoundError = '';
    public bool $searched = false;

    public function mount(): void
    {
        $this->records = collect();
        $this->share_records = collect();
    }

    public function search(): void
    {
        $this->reset(['notFoundError']);
        $this->records = collect();
        $this->share_records = collect();
        $this->searched = false;

        $this->folio_number = trim($this->folio_number);

        $this->validate();

        $this->searched = true;

        // 1. Search Dividend Records
        $this->records = DividendRecord::query()
            ->select([
                'd_issue',
                'serial_number',
                'folio_number',
                'warrant_number',
                'shareholder_name',
                'address',
                'amount',
                'status',
            ])
            ->where('folio_number', $this->folio_number)
            ->orderBy('d_issue', 'asc')
            ->orderBy('serial_number', 'asc')
            ->get();

        // 2. Search Unclaimed Shares
        $this->share_records = UnclaimedShare::query()
            ->select([
                'issue_number',
                'folio_number',
                'name',
                DB::raw('SUM(CAST(number_of_shares AS UNSIGNED)) AS total_shares'),
            ])
            ->where('folio_number', $this->folio_number)
            ->groupBy('issue_number', 'folio_number', 'name')
            ->orderBy('issue_number', 'asc')
            ->get();

        // 3. Show error only if nothing was found in either table
        if ($this->records->isEmpty() && $this->share_records->isEmpty()) {
            $this->notFoundError = 'No record was found for the Folio / CDC Account Number entered.';
        }
    }

    /**
     * @return Factory|View|\Illuminate\View\View
     */
    public function render()
    {
        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'unclaimed-dividend')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        $navItems = MenuItem::activeTree();

        $title = 'Unclaimed Dividend & Shares';

        return view('livewire.web.unclaimed-dividend-and-shares', compact('bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
