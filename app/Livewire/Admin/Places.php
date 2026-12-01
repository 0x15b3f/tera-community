<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Place;
use App\Support\MapsLink;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;
use Livewire\WithPagination;

class Places extends Component
{
    use RequiresAdmin;

    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = [];

    public string $tagsText = '';

    public string $mapsLink = '';

    public string $mapsMessage = '';

    public bool $mapsOk = false;

    public function applyMapsLink(): void
    {
        $this->mapsMessage = '';
        $this->mapsOk = false;
        $text = trim($this->mapsLink);
        if ($text === '') {
            return;
        }
        if (MapsLink::isShort($text)) {
            $full = MapsLink::expand($text);
            if (! $full) {
                $this->mapsMessage = 'اللينك المختصر (maps.app.goo.gl) مقدرتش أفتحه من السيرفر. افتحه في جوجل ماب، وانسخ اللينك الطويل من شريط العنوان أو الإحداثيات، وحطه هنا.';

                return;
            }
            $text = $full;
        }
        $pair = MapsLink::parse($text);
        if (! $pair) {
            $this->mapsMessage = 'مقدرتش أطلع الإحداثيات من اللينك. الصق لينك جوجل ماب كامل أو رقمين بالشكل ده: 31.090873, 31.246981';

            return;
        }
        [$this->form['lat'], $this->form['lng']] = $pair;
        $this->mapsOk = true;
        $this->mapsMessage = 'تم: خط العرض '.$pair[0].' ، خط الطول '.$pair[1].' (لا تنسى تضغط حفظ).';
    }

    public string $opensAt = '10:00';

    public string $closesAt = '23:00';

    public bool $closedFriday = false;

    public bool $alwaysOpen = false;

    public function mount(): void
    {
        $this->resetForm();
    }

    public function resetForm(): void
    {
        $this->reset('mapsLink', 'mapsMessage', 'mapsOk');
        $this->editingId = null;
        $this->tagsText = '';
        $this->opensAt = '10:00';
        $this->closesAt = '23:00';
        $this->closedFriday = false;
        $this->alwaysOpen = false;
        $this->form = [
            'name' => '', 'category_id' => '', 'tagline' => '', 'description' => '',
            'address' => '', 'phone' => '', 'whatsapp' => '', 'lat' => '', 'lng' => '',
            'rating' => 0, 'reviews_count' => 0, 'icon' => 'i-pin', 'theme' => 't-green',
            'is_featured' => false, 'is_active' => true, 'sort_order' => 0,
        ];
        $this->resetErrorBag();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $place = Place::with(['tags', 'hours'])->findOrFail($id);
        $this->resetForm();
        $this->editingId = $place->id;
        $this->form = [
            'name' => $place->name, 'category_id' => $place->category_id, 'tagline' => $place->tagline,
            'description' => $place->description, 'address' => $place->address, 'phone' => $place->phone,
            'whatsapp' => $place->whatsapp, 'lat' => $place->lat, 'lng' => $place->lng,
            'rating' => (float) $place->rating, 'reviews_count' => $place->reviews_count,
            'icon' => $place->icon, 'theme' => $place->theme, 'is_featured' => $place->is_featured,
            'is_active' => $place->is_active, 'sort_order' => $place->sort_order,
        ];
        $this->tagsText = $place->tags->pluck('name')->implode('، ');
        $first = $place->hours->first();
        $this->opensAt = $first?->opens_at ?? '10:00';
        $this->closesAt = $first?->closes_at ?? '23:00';
        $this->closedFriday = (bool) $place->hours->firstWhere('day_of_week', 5)?->is_closed;
        $this->alwaysOpen = $this->opensAt === '00:00' && $this->closesAt === '23:59';
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate([
            'form.name' => ['required', 'string', 'min:2', 'max:120'],
            'form.category_id' => ['required', 'exists:categories,id'],
            'form.tagline' => ['nullable', 'string', 'max:120'],
            'form.description' => ['nullable', 'string', 'max:2000'],
            'form.address' => ['nullable', 'string', 'max:180'],
            'form.phone' => ['nullable', 'string', 'max:20'],
            'form.whatsapp' => ['nullable', 'string', 'max:20'],
            'form.lat' => ['nullable', 'required_with:form.lng', 'numeric', 'between:-90,90'],
            'form.lng' => ['nullable', 'required_with:form.lat', 'numeric', 'between:-180,180'],
            'form.rating' => ['nullable', 'numeric', 'between:0,5'],
            'form.reviews_count' => ['nullable', 'integer', 'min:0'],
            'form.icon' => ['required', 'string', 'max:30'],
            'form.theme' => ['required', 'string', 'max:20'],
            'form.is_featured' => ['boolean'],
            'form.is_active' => ['boolean'],
            'form.sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'form.name.required' => 'اسم المكان مطلوب.',
            'form.category_id.required' => 'اختار التصنيف.',
            'form.lat.required_with' => 'لو كتبت خط الطول لازم تكتب خط العرض كمان (أو سيب الاتنين فاضيين).',
            'form.lng.required_with' => 'لو كتبت خط العرض لازم تكتب خط الطول كمان (أو سيب الاتنين فاضيين).',
        ]);

        $values = $data['form'];
        foreach (['lat', 'lng'] as $k) {
            $values[$k] = ($values[$k] ?? '') === '' ? null : $values[$k];
        }
        $values['rating'] = $values['rating'] ?: 0;
        $values['reviews_count'] = $values['reviews_count'] ?: 0;
        $values['sort_order'] = $values['sort_order'] ?: 0;

        if ($this->editingId) {
            $place = Place::findOrFail($this->editingId);
            $place->update($values);
        } else {
            $place = Place::create($values);
        }

        $place->tags()->delete();
        foreach (preg_split('/[,،\n]+/u', $this->tagsText) ?: [] as $order => $tag) {
            $tag = trim($tag);
            if ($tag !== '') {
                $place->tags()->create(['name' => $tag, 'sort_order' => $order]);
            }
        }

        $opens = $this->alwaysOpen ? '00:00' : $this->opensAt;
        $closes = $this->alwaysOpen ? '23:59' : $this->closesAt;
        $place->hours()->delete();
        for ($day = 0; $day <= 6; $day++) {
            $closed = $this->closedFriday && $day === 5;
            $place->hours()->create([
                'day_of_week' => $day,
                'opens_at' => $closed ? null : $opens,
                'closes_at' => $closed ? null : $closes,
                'is_closed' => $closed,
            ]);
        }

        $this->showForm = false;
        $this->resetForm();
        session()->flash('status', 'تم حفظ المكان.');
    }

    /**
     * Owner-submitted places wait here until an admin approves them.
     */
    public function approve(int $id): void
    {
        Place::findOrFail($id)->update([
            'status' => Place::STATUS_APPROVED,
            'is_active' => true,
        ]);
        session()->flash('status', 'تمت الموافقة، والمكان بقى ظاهر على الموقع.');
    }

    public function reject(int $id): void
    {
        Place::findOrFail($id)->update([
            'status' => Place::STATUS_REJECTED,
            'is_active' => false,
        ]);
        session()->flash('status', 'تم رفض المكان، ومش هيظهر على الموقع.');
    }

    public function toggle(int $id): void
    {
        $place = Place::findOrFail($id);
        $place->update(['is_active' => ! $place->is_active]);
    }

    public function delete(int $id): void
    {
        Place::findOrFail($id)->delete();
        session()->flash('status', 'تم حذف المكان.');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin.places', [
            'places' => Place::with(['category', 'hours'])
                ->when($this->search, fn ($q) => $q->search($this->search))
                ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
                ->orderByDesc('updated_at')
                ->paginate(12),
            'categories' => Category::ordered()->get(),
            'icons' => ['i-pin', 'i-fork', 'i-cup', 'i-steth', 'i-pharma', 'i-cap', 'i-school', 'i-cart', 'i-meat', 'i-bus', 'i-wrench', 'i-wifi', 'i-mobile', 'i-leaf', 'i-mega', 'i-home', 'i-star', 'i-tag', 'i-landmark'],
            'themes' => ['t-green', 't-amber', 't-red', 't-blue', 't-teal', 't-purple', 't-brown', 't-gray', 't-pink'],
            'pendingCount' => Place::pending()->count(),
        ])->layout('components.layouts.admin', ['title' => 'الأماكن والخدمات']);
    }
}
