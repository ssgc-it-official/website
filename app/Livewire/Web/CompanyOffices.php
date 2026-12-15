<?php

namespace App\Livewire\Web;

use App\Models\CompanyOffice;
use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class CompanyOffices extends Component
{
    use WithPagination;

    public string $search = '';

    public string $region = '';

    public string $department = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRegion(): void
    {
        $this->resetPage();
    }

    public function updatedDepartment(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'region', 'department']);
        $this->resetPage();
    }

    #[Computed]
    public function locations(): Collection
    {
        return CompanyOffice::query()
            ->when($this->search, function (Builder $query) {
                $query->where(function (Builder $query) {
                    $query->where('location', 'like', '%'.$this->search.'%')
                        ->orWhere('address', 'like', '%'.$this->search.'%')
                        ->orWhere('department', 'like', '%'.$this->search.'%')
                        ->orWhere('region', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->region, fn (Builder $query) => $query->where('region', $this->region))
            ->when($this->department, fn (Builder $query) => $query->where('department', $this->department))
            ->orderBy('region')
            ->orderBy('location')
            ->get();
    }

    #[Computed]
    public function regions()
    {
        return CompanyOffice::query()
            ->select('region')
            ->distinct()
            ->orderBy('region')
            ->pluck('region');
    }

    #[Computed]
    public function departments()
    {
        return CompanyOffice::query()
            ->select('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');
    }

    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        $title = 'Company Offices';

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'company-offices')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.company-offices', compact('title', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
