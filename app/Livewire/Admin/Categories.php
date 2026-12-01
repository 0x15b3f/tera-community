<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;

class Categories extends Component
{
    use RequiresAdmin;

    public string $name = '';

    public string $icon = 'i-pin';

    public string $theme = 't-green';

    public string $tagline = '';

    public int $sortOrder = 0;

    public ?int $editingId = null;

    public function resetForm(): void
    {
        $this->reset('name', 'tagline', 'editingId');
        $this->icon = 'i-pin';
        $this->theme = 't-green';
        $this->sortOrder = 0;
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->icon = $category->icon;
        $this->theme = $category->theme;
        $this->tagline = (string) $category->tagline;
        $this->sortOrder = $category->sort_order;
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:60'],
            'icon' => ['required', 'string', 'max:30'],
            'theme' => ['required', 'string', 'max:20'],
            'tagline' => ['nullable', 'string', 'max:120'],
            'sortOrder' => ['nullable', 'integer', 'min:0'],
        ], ['name.required' => 'اسم التصنيف مطلوب.']);

        $values = [
            'name' => $data['name'],
            'icon' => $data['icon'],
            'theme' => $data['theme'],
            'tagline' => $data['tagline'],
            'sort_order' => $data['sortOrder'] ?? 0,
        ];

        if ($this->editingId) {
            Category::findOrFail($this->editingId)->update($values);
        } else {
            Category::create($values + ['is_active' => true]);
        }

        $this->resetForm();
        session()->flash('status', 'تم حفظ التصنيف.');
    }

    public function toggle(int $id): void
    {
        $category = Category::findOrFail($id);
        $category->update(['is_active' => ! $category->is_active]);
    }

    public function delete(int $id): void
    {
        Category::findOrFail($id)->delete();
        session()->flash('status', 'تم حذف التصنيف.');
    }

    public function render()
    {
        return view('livewire.admin.categories', [
            'categories' => Category::ordered()->withCount('places')->get(),
            'icons' => ['i-pin', 'i-fork', 'i-cup', 'i-steth', 'i-pharma', 'i-cap', 'i-school', 'i-cart', 'i-meat', 'i-bus', 'i-wrench', 'i-wifi', 'i-mobile', 'i-leaf', 'i-mega'],
            'themes' => ['t-green', 't-amber', 't-red', 't-blue', 't-teal', 't-purple', 't-brown', 't-gray', 't-pink'],
        ])->layout('components.layouts.admin', ['title' => 'التصنيفات']);
    }
}
