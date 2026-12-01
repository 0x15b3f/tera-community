<?php

namespace App\Livewire\Admin;

use App\Models\AboutItem;
use App\Models\Stat;
use App\Models\Setting;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;

class AboutContent extends Component
{
    use RequiresAdmin;

    public string $intro = '';

    public string $martyrsIntro = '';

    public string $type = 'timeline';

    public string $title = '';

    public string $body = '';

    public string $icon = 'i-star';

    public string $theme = 't-green';

    public ?int $editingId = null;

    public string $statLabel = '';

    public string $statValue = '';

    public ?int $statId = null;

    public function mount(): void
    {
        $this->intro = (string) setting('about.intro');
        $this->martyrsIntro = (string) setting('martyrs.intro');
    }

    public function saveSettings(): void
    {
        Setting::put('about.intro', $this->intro);
        Setting::put('martyrs.intro', $this->martyrsIntro);
        session()->flash('status', 'تم حفظ نص الصفحة.');
    }

    public function resetItem(): void
    {
        $this->reset('title', 'body', 'editingId');
        $this->type = 'timeline';
        $this->icon = 'i-star';
        $this->theme = 't-green';
        $this->resetErrorBag();
    }

    public function editItem(int $id): void
    {
        $item = AboutItem::findOrFail($id);
        $this->editingId = $item->id;
        $this->type = $item->type;
        $this->title = $item->title;
        $this->body = (string) $item->body;
        $this->icon = $item->icon;
        $this->theme = $item->theme;
    }

    public function saveItem(): void
    {
        $data = $this->validate([
            'type' => ['required', 'in:timeline,achievement'],
            'title' => ['required', 'string', 'min:2', 'max:120'],
            'body' => ['nullable', 'string', 'max:800'],
            'icon' => ['required', 'string', 'max:30'],
            'theme' => ['required', 'string', 'max:20'],
        ], ['title.required' => 'العنوان مطلوب.']);

        if ($this->editingId) {
            AboutItem::findOrFail($this->editingId)->update($data);
        } else {
            AboutItem::create($data + ['is_active' => true]);
        }

        $this->resetItem();
        session()->flash('status', 'تم حفظ العنصر.');
    }

    public function deleteItem(int $id): void
    {
        AboutItem::findOrFail($id)->delete();
        session()->flash('status', 'تم الحذف.');
    }

    public function editStat(int $id): void
    {
        $stat = Stat::findOrFail($id);
        $this->statId = $stat->id;
        $this->statLabel = $stat->label;
        $this->statValue = $stat->value;
    }

    public function saveStat(): void
    {
        $data = $this->validate([
            'statLabel' => ['required', 'string', 'max:60'],
            'statValue' => ['required', 'string', 'max:30'],
        ], [
            'statLabel.required' => 'اسم الإحصائية مطلوب.',
            'statValue.required' => 'القيمة مطلوبة.',
        ]);

        if ($this->statId) {
            Stat::findOrFail($this->statId)->update(['label' => $data['statLabel'], 'value' => $data['statValue']]);
        } else {
            Stat::create(['label' => $data['statLabel'], 'value' => $data['statValue'], 'is_active' => true]);
        }

        $this->reset('statId', 'statLabel', 'statValue');
        session()->flash('status', 'تم حفظ الإحصائية.');
    }

    public function deleteStat(int $id): void
    {
        Stat::findOrFail($id)->delete();
        session()->flash('status', 'تم الحذف.');
    }

    public function render()
    {
        return view('livewire.admin.about-content', [
            'timeline' => AboutItem::ofType('timeline')->get(),
            'achievements' => AboutItem::ofType('achievement')->get(),
            'stats' => Stat::orderBy('sort_order')->get(),
            'icons' => ['i-star', 'i-landmark', 'i-school', 'i-news', 'i-users', 'i-wrench', 'i-pin', 'i-heart', 'i-tag'],
            'themes' => ['t-green', 't-amber', 't-red', 't-blue', 't-teal', 't-purple', 't-brown', 't-gray'],
        ])->layout('components.layouts.admin', ['title' => 'صفحة عن القرية']);
    }
}
