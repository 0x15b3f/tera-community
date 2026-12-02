<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\RequiresAdmin;
use App\Models\Category;
use App\Support\QrCode;
use App\Support\QrSubjects;
use App\Support\QrTemplates;
use Livewire\Attributes\Url;
use Livewire\Component;

class QrCodes extends Component
{
    use RequiresAdmin;

    public string $search = '';

    public string $category = '';

    public string $template = QrTemplates::DEFAULT;

    #[Url(as: 'type')]
    public string $type = QrSubjects::DEFAULT;

    public function pickType(string $type): void
    {
        if (QrSubjects::exists($type)) {
            $this->type = $type;
            $this->search = '';
            $this->category = '';
        }
    }

    /** Categories whose records live in their own table, not in places. */
    private const OWN_TAB = ['teachers' => 'teacher', 'centers' => 'teacher'];

    public function pickCategory(string $slug): void
    {
        if (isset(self::OWN_TAB[$slug])) {
            $this->pickType(self::OWN_TAB[$slug]);

            return;
        }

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
        $type = QrSubjects::exists($this->type) ? $this->type : QrSubjects::DEFAULT;
        $items = QrSubjects::list($type, $this->search, $type === 'place' ? $this->category : '');

        $sample = $items[0] ?? null;
        $thumbUrl = $sample ? $sample->url : url('/');

        return view('livewire.admin.qr-codes', [
            'type' => $type,
            'types' => QrSubjects::types(),
            'items' => $items,
            'templates' => QrTemplates::all(),
            'thumb' => QrCode::svg($thumbUrl, [
                'level' => 'M',
                'pixel' => 1,
                'quiet' => 1,
                'dark' => '#0B3B2C',
                'light' => '#FFFFFF',
            ]),
            'categoryName' => $type === 'place' && $this->category !== ''
                ? Category::where('slug', $this->category)->value('name')
                : null,
            'categories' => $type === 'place'
                ? Category::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(['name', 'slug', 'icon'])
                : collect(),
            'host' => preg_replace('#^www\.#', '', (string) parse_url(url('/'), PHP_URL_HOST)),
        ])->layout('components.layouts.admin', ['title' => 'كروت QR']);
    }
}
