<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\RequiresAdmin;
use App\Models\Category;
use App\Models\Place;
use App\Support\QrCode;
use App\Support\QrTemplates;
use Livewire\Component;

class QrCodes extends Component
{
    use RequiresAdmin;

    public string $search = '';

    public string $category = '';

    public string $template = QrTemplates::DEFAULT;

    public function updating(string $field): void
    {
        if (in_array($field, ['search', 'category'], true)) {
            $this->resetPage();
        }
    }

    public function pickCategory(string $slug): void
    {
        $this->category = $this->category === $slug ? '' : $slug;
    }

    public function pickTemplate(string $id): void
    {
        if (QrTemplates::exists($id)) {
            $this->template = $id;
        }
    }

    public function render()
    {
        $term = trim($this->search);
        $places = Place::query()
            ->with('category')
            ->where('is_active', true)
            ->where('status', Place::STATUS_APPROVED)
            ->when($term !== '', function ($query) use ($term) {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like) {
                    $inner->where('name', 'like', $like)
                        ->orWhere('tagline', 'like', $like)
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
                });
            })
            ->when($this->category !== '', fn ($query) => $query->whereHas('category', fn ($c) => $c->where('slug', $this->category)))
            ->orderBy('name')
            ->get();

        $sample = $places->first();
        $thumbUrl = $sample ? route('place', $sample->slug) : url('/');

        return view('livewire.admin.qr-codes', [
            'places' => $places,
            'templates' => QrTemplates::all(),
            'thumb' => QrCode::svg($thumbUrl, [
                'level' => 'M',
                'pixel' => 1,
                'quiet' => 1,
                'dark' => '#0B3B2C',
                'light' => '#FFFFFF',
            ]),
            'categories' => Category::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['name', 'slug', 'icon']),
            'host' => preg_replace('#^www\.#', '', (string) parse_url(url('/'), PHP_URL_HOST)),
        ])->layout('components.layouts.admin', ['title' => 'كروت QR']);
    }
}
