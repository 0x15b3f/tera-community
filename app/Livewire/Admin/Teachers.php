<?php

namespace App\Livewire\Admin;

use App\Models\Teacher;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;

class Teachers extends Component
{
    use RequiresAdmin;

    public string $name = '';

    public string $type = 'private';

    public string $subject = '';

    public string $stages = '';

    public string $phone = '';

    public string $whatsapp = '';

    public string $address = '';

    public string $priceNote = '';

    public string $bio = '';

    public float $rating = 0;

    public int $reviews = 0;

    public bool $accepting = true;

    public bool $isActive = true;

    public string $tagsText = '';

    public ?int $editingId = null;

    public string $search = '';

    public function resetForm(): void
    {
        $this->reset('name', 'subject', 'stages', 'phone', 'whatsapp', 'address', 'priceNote', 'bio', 'tagsText', 'editingId');
        $this->type = 'private';
        $this->rating = 0;
        $this->reviews = 0;
        $this->accepting = true;
        $this->isActive = true;
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $teacher = Teacher::with('tags')->findOrFail($id);
        $this->resetForm();
        $this->editingId = $teacher->id;
        $this->name = $teacher->name;
        $this->type = $teacher->type;
        $this->subject = (string) $teacher->subject;
        $this->stages = (string) $teacher->stages;
        $this->phone = (string) $teacher->phone;
        $this->whatsapp = (string) $teacher->whatsapp;
        $this->address = (string) $teacher->address;
        $this->priceNote = (string) $teacher->price_note;
        $this->bio = (string) $teacher->bio;
        $this->rating = (float) $teacher->rating;
        $this->reviews = $teacher->reviews_count;
        $this->accepting = $teacher->accepting;
        $this->isActive = $teacher->is_active;
        $this->tagsText = $teacher->tags->pluck('name')->implode('، ');
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'type' => ['required', 'in:private,center'],
            'subject' => ['nullable', 'string', 'max:120'],
            'stages' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:180'],
            'priceNote' => ['nullable', 'string', 'max:80'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'rating' => ['nullable', 'numeric', 'between:0,5'],
            'reviews' => ['nullable', 'integer', 'min:0'],
        ], ['name.required' => 'اسم المدرس أو السنتر مطلوب.']);

        $values = [
            'name' => $data['name'],
            'type' => $data['type'],
            'subject' => $data['subject'],
            'stages' => $data['stages'],
            'phone' => $data['phone'],
            'whatsapp' => $data['whatsapp'] ?: $data['phone'],
            'address' => $data['address'],
            'price_note' => $data['priceNote'],
            'bio' => $data['bio'],
            'rating' => $data['rating'] ?: 0,
            'reviews_count' => $data['reviews'] ?: 0,
            'icon' => $data['type'] === 'center' ? 'i-school' : 'i-cap',
            'accepting' => $this->accepting,
            'is_active' => $this->isActive,
        ];

        if ($this->editingId) {
            $teacher = Teacher::findOrFail($this->editingId);
            $teacher->update($values);
        } else {
            $teacher = Teacher::create($values + ['theme' => 't-purple']);
        }

        $teacher->tags()->delete();
        foreach (preg_split('/[,،\n]+/u', $this->tagsText) ?: [] as $order => $tag) {
            $tag = trim($tag);
            if ($tag !== '') {
                $teacher->tags()->create(['name' => $tag, 'sort_order' => $order]);
            }
        }

        $this->resetForm();
        session()->flash('status', 'تم حفظ بيانات المدرس.');
    }

    public function toggle(int $id): void
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->update(['is_active' => ! $teacher->is_active]);
    }

    public function delete(int $id): void
    {
        Teacher::findOrFail($id)->delete();
        session()->flash('status', 'تم الحذف.');
    }

    public function render()
    {
        return view('livewire.admin.teachers', [
            'teachers' => Teacher::with('tags')->when(trim($this->search) !== '', fn ($q) => $q->search($this->search))->orderBy('sort_order')->orderBy('id')->get(),
        ])->layout('components.layouts.admin', ['title' => 'المدرسين والسناتر']);
    }
}
