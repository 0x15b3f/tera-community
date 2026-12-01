<?php

namespace App\Livewire\Admin;

use App\Models\Offer;
use App\Models\Place;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;

class Offers extends Component
{
    use RequiresAdmin;

    public string $title = '';

    public string $description = '';

    public string $badge = '';

    public string $ctaLabel = 'التفاصيل';

    public string $theme = '';

    public string $placeId = '';

    public string $startsAt = '';

    public string $endsAt = '';

    public bool $featured = false;

    public bool $isActive = true;

    public ?int $editingId = null;

    public function resetForm(): void
    {
        $this->reset('title', 'description', 'badge', 'placeId', 'startsAt', 'endsAt', 'editingId');
        $this->ctaLabel = 'التفاصيل';
        $this->theme = '';
        $this->featured = false;
        $this->isActive = true;
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $offer = Offer::findOrFail($id);
        $this->resetForm();
        $this->editingId = $offer->id;
        $this->title = $offer->title;
        $this->description = (string) $offer->description;
        $this->badge = (string) $offer->badge;
        $this->ctaLabel = $offer->cta_label;
        $this->theme = (string) $offer->theme;
        $this->placeId = (string) ($offer->place_id ?? '');
        $this->startsAt = $offer->starts_at?->toDateString() ?? '';
        $this->endsAt = $offer->ends_at?->toDateString() ?? '';
        $this->featured = $offer->is_featured;
        $this->isActive = $offer->is_active;
    }

    public function save(): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'min:3', 'max:140'],
            'description' => ['nullable', 'string', 'max:600'],
            'badge' => ['nullable', 'string', 'max:40'],
            'ctaLabel' => ['required', 'string', 'max:40'],
            'theme' => ['nullable', 'in:,alt,alt2'],
            'placeId' => ['nullable', 'exists:places,id'],
            'startsAt' => ['nullable', 'date'],
            'endsAt' => ['nullable', 'date', 'after_or_equal:startsAt'],
        ], [
            'title.required' => 'عنوان العرض مطلوب.',
            'endsAt.after_or_equal' => 'تاريخ النهاية لازم يكون بعد البداية.',
        ]);

        $values = [
            'title' => $data['title'],
            'description' => $data['description'],
            'badge' => $data['badge'],
            'cta_label' => $data['ctaLabel'],
            'theme' => $data['theme'] ?? '',
            'place_id' => $data['placeId'] ?: null,
            'starts_at' => $data['startsAt'] ?: null,
            'ends_at' => $data['endsAt'] ?: null,
            'is_featured' => $this->featured,
            'is_active' => $this->isActive,
        ];

        if ($this->editingId) {
            Offer::findOrFail($this->editingId)->update($values);
        } else {
            Offer::create($values);
        }

        $this->resetForm();
        session()->flash('status', 'تم حفظ العرض.');
    }

    public function toggle(int $id): void
    {
        $offer = Offer::findOrFail($id);
        $offer->update(['is_active' => ! $offer->is_active]);
    }

    public function delete(int $id): void
    {
        Offer::findOrFail($id)->delete();
        session()->flash('status', 'تم الحذف.');
    }

    public function render()
    {
        return view('livewire.admin.offers', [
            'offers' => Offer::with('place')->orderByDesc('is_featured')->orderByDesc('id')->get(),
            'places' => Place::orderBy('name')->get(['id', 'name']),
        ])->layout('components.layouts.admin', ['title' => 'العروض والإعلانات']);
    }
}
