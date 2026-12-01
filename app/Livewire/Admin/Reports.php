<?php

namespace App\Livewire\Admin;

use App\Models\PlaceReport;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;

class Reports extends Component
{
    use RequiresAdmin;

    public string $filter = 'open';

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
    }

    public function mark(int $id): void
    {
        PlaceReport::findOrFail($id)->update(['handled_at' => now()]);
        session()->flash('status', 'تم تعليم التبليغ كمتعالج.');
    }

    public function reopen(int $id): void
    {
        PlaceReport::findOrFail($id)->update(['handled_at' => null]);
        session()->flash('status', 'رجّعت التبليغ لقايمة المفتوح.');
    }

    public function delete(int $id): void
    {
        PlaceReport::findOrFail($id)->delete();
        session()->flash('status', 'تم حذف التبليغ.');
    }

    public function render()
    {
        $reports = PlaceReport::with('place')
            ->when($this->filter === 'open', fn ($q) => $q->whereNull('handled_at'))
            ->when($this->filter === 'done', fn ($q) => $q->whereNotNull('handled_at'))
            ->orderByRaw('CASE WHEN handled_at IS NULL THEN 0 ELSE 1 END')
            ->orderByDesc('id')
            ->get();

        return view('livewire.admin.reports', [
            'reports' => $reports,
            'reasons' => PlaceReport::REASONS,
            'openCount' => PlaceReport::whereNull('handled_at')->count(),
        ])->layout('components.layouts.admin', ['title' => 'تبليغات الأماكن']);
    }
}
