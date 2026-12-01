<?php

namespace App\Livewire\Admin;

use App\Models\Message;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;

class Messages extends Component
{
    use RequiresAdmin;

    public string $filter = 'all';

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
    }

    public function mark(int $id, string $status): void
    {
        Message::findOrFail($id)->update(['status' => $status]);
    }

    public function delete(int $id): void
    {
        Message::findOrFail($id)->delete();
        session()->flash('status', 'تم الحذف.');
    }

    public function render()
    {
        $messages = Message::when($this->filter !== 'all', fn ($q) => $q->where('status', $this->filter))
            ->orderByDesc('id')
            ->get();

        return view('livewire.admin.messages', [
            'messages' => $messages,
            'statuses' => Message::STATUSES,
        ])->layout('components.layouts.admin', ['title' => 'طلبات ورسايل']);
    }
}
