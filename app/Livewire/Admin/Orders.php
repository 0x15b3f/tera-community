<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\RequiresAdmin;
use App\Models\DriverOrder;
use Livewire\Component;

class Orders extends Component
{
    use RequiresAdmin;

    public string $filter = 'new';

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
    }

    public function mark(int $id): void
    {
        DriverOrder::findOrFail($id)->update(['status' => 'done']);
        session()->flash('status', 'تم تعليم الأوردر كمنفَّذ.');
    }

    public function cancel(int $id): void
    {
        DriverOrder::findOrFail($id)->update(['status' => 'cancelled']);
        session()->flash('status', 'الأوردر اتلغى.');
    }

    public function reopen(int $id): void
    {
        DriverOrder::findOrFail($id)->update(['status' => 'new']);
        session()->flash('status', 'رجّعت الأوردر لقايمة الجديد.');
    }

    public function delete(int $id): void
    {
        DriverOrder::findOrFail($id)->delete();
        session()->flash('status', 'تم حذف الأوردر.');
    }

    public function render()
    {
        $orders = DriverOrder::with(['driver', 'place'])
            ->when($this->filter === 'new', fn ($q) => $q->where('status', 'new'))
            ->when($this->filter === 'done', fn ($q) => $q->where('status', 'done'))
            ->when($this->filter === 'cancelled', fn ($q) => $q->where('status', 'cancelled'))
            ->orderByRaw("CASE WHEN status = 'new' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->get();

        return view('livewire.admin.orders', [
            'orders' => $orders,
            'newCount' => DriverOrder::where('status', 'new')->count(),
        ])->layout('components.layouts.admin', ['title' => 'أوردرات السواقين']);
    }
}
