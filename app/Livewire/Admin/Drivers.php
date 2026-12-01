<?php

namespace App\Livewire\Admin;

use App\Models\Driver;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;

class Drivers extends Component
{
    use RequiresAdmin;

    public string $name = '';

    public string $line = '';

    public string $phone = '';

    public string $whatsapp = '';

    public string $note = '';

    public ?int $editingId = null;

    public function resetForm(): void
    {
        $this->reset('name', 'line', 'phone', 'whatsapp', 'note', 'editingId');
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $driver = Driver::findOrFail($id);
        $this->editingId = $driver->id;
        $this->name = $driver->name;
        $this->line = (string) $driver->line;
        $this->phone = $driver->phone;
        $this->whatsapp = (string) $driver->whatsapp;
        $this->note = (string) $driver->note;
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'line' => ['nullable', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^0?1[0-9]{9}$/'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'note' => ['nullable', 'string', 'max:200'],
        ], [
            'name.required' => 'اسم السواق مطلوب.',
            'phone.required' => 'رقم التليفون مطلوب.',
            'phone.regex' => 'الرقم لازم يكون موبايل مصري (01012345678).',
        ]);

        $values = [
            'name' => $data['name'],
            'line' => $data['line'],
            'phone' => $data['phone'],
            'whatsapp' => $data['whatsapp'] ?: $data['phone'],
            'note' => $data['note'],
        ];

        if ($this->editingId) {
            Driver::findOrFail($this->editingId)->update($values);
        } else {
            Driver::create($values + ['is_active' => true]);
        }

        $this->resetForm();
        session()->flash('status', 'تم الحفظ.');
    }

    public function toggle(int $id): void
    {
        $driver = Driver::findOrFail($id);
        $driver->update(['is_active' => ! $driver->is_active]);
    }

    public function delete(int $id): void
    {
        Driver::findOrFail($id)->delete();
        session()->flash('status', 'تم الحذف.');
    }

    public function render()
    {
        return view('livewire.admin.drivers', [
            'drivers' => Driver::orderBy('sort_order')->orderBy('name')->get(),
        ])->layout('components.layouts.admin', ['title' => 'سواقين المواصلات']);
    }
}
