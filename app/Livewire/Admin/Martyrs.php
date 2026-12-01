<?php

namespace App\Livewire\Admin;

use App\Models\Martyr;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;

class Martyrs extends Component
{
    use RequiresAdmin;

    public string $name = '';

    public string $affiliation = '';

    public string $year = '';

    public string $note = '';

    public int $sortOrder = 0;

    public ?int $editingId = null;

    public function resetForm(): void
    {
        $this->reset('name', 'affiliation', 'year', 'note', 'editingId');
        $this->sortOrder = 0;
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $martyr = Martyr::findOrFail($id);
        $this->editingId = $martyr->id;
        $this->name = $martyr->name;
        $this->affiliation = (string) $martyr->affiliation;
        $this->year = (string) $martyr->year;
        $this->note = (string) $martyr->note;
        $this->sortOrder = $martyr->sort_order;
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'affiliation' => ['nullable', 'string', 'max:80'],
            'year' => ['nullable', 'string', 'max:40'],
            'note' => ['nullable', 'string', 'max:3000'],
            'sortOrder' => ['nullable', 'integer', 'min:0'],
        ], [
            'name.required' => 'اسم الشهيد مطلوب.',
            'name.min' => 'الاسم لازم يكون حرفين على الأقل.',
            'name.max' => 'الاسم طويل (أقصى حد 120 حرف).',
            'affiliation.max' => 'الجهة / السلاح طويلة (أقصى حد 80 حرف).',
            'year.max' => 'السنة طويلة (أقصى حد 40 حرف). اكتب السنة بس زي ٢٠١٢.',
            'note.max' => 'الملاحظة طويلة (أقصى حد 3000 حرف). اختصرها.',
            'sortOrder.integer' => 'الترتيب لازم يكون رقم.',
        ]);

        $values = [
            'name' => $data['name'],
            'affiliation' => $data['affiliation'],
            'year' => $data['year'],
            'note' => $data['note'],
            'sort_order' => $data['sortOrder'] ?? 0,
        ];

        if ($this->editingId) {
            Martyr::findOrFail($this->editingId)->update($values);
        } else {
            Martyr::create($values + ['is_active' => true]);
        }

        $this->resetForm();
        session()->flash('status', 'تم الحفظ.');
    }

    public function delete(int $id): void
    {
        Martyr::findOrFail($id)->delete();
        session()->flash('status', 'تم الحذف.');
    }

    public function toggle(int $id): void
    {
        $martyr = Martyr::findOrFail($id);
        $martyr->update(['is_active' => ! $martyr->is_active]);
    }

    public function render()
    {
        return view('livewire.admin.martyrs', [
            'martyrs' => Martyr::orderBy('sort_order')->orderBy('id')->get(),
        ])->layout('components.layouts.admin', ['title' => 'شهداء القرية']);
    }
}
