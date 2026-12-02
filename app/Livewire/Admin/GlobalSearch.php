<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\RequiresAdmin;
use App\Models\Driver;
use App\Models\Offer;
use App\Models\Place;
use App\Models\Teacher;
use Livewire\Component;

/**
 * The search box at the top of every admin page. Finds places, teachers and
 * centers (hidden ones too), drivers and offers, and links each result to its
 * admin page and its QR card.
 */
class GlobalSearch extends Component
{
    use RequiresAdmin;

    public string $q = '';

    public function render()
    {
        $term = trim($this->q);
        $groups = [];

        if (mb_strlen($term) >= 2) {
            $like = '%'.$term.'%';

            $places = Place::query()->search($term)->orderBy('name')->limit(6)->get();
            $teachers = Teacher::query()->search($term)->orderBy('name')->limit(6)->get();
            $drivers = Driver::query()->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('line', 'like', $like))->orderBy('name')->limit(6)->get();
            $offers = Offer::query()->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('description', 'like', $like))->orderByDesc('id')->limit(6)->get();

            $groups = array_filter([
                'الأماكن' => $places->map(fn ($p) => [
                    'name' => $p->name,
                    'sub' => $p->status !== Place::STATUS_APPROVED || ! $p->is_active ? 'مخفي أو في الانتظار' : '',
                    'admin' => route('admin.places'),
                    'qr' => ($p->status === Place::STATUS_APPROVED && $p->is_active) ? route('admin.qr.card', $p) : null,
                ])->all(),
                'المدرسين والسناتر' => $teachers->map(fn ($t) => [
                    'name' => $t->name,
                    'sub' => ($t->type === 'center' ? 'سنتر' : 'مدرس').(filled($t->subject) ? ' · '.$t->subject : '').($t->is_active ? '' : ' · مخفي'),
                    'admin' => route('admin.teachers'),
                    'qr' => $t->is_active ? route('admin.qr.item', ['teacher', $t->slug]) : null,
                ])->all(),
                'السواقين' => $drivers->map(fn ($d) => [
                    'name' => $d->name,
                    'sub' => $d->line.($d->is_active ? '' : ' · مخفي'),
                    'admin' => route('admin.drivers'),
                    'qr' => $d->is_active ? route('admin.qr.item', ['driver', $d->getKey()]) : null,
                ])->all(),
                'العروض' => $offers->map(fn ($o) => [
                    'name' => $o->title,
                    'sub' => '',
                    'admin' => route('admin.offers'),
                    'qr' => route('admin.qr.item', ['offer', $o->getKey()]),
                ])->all(),
            ]);
        }

        return view('livewire.admin.global-search', ['groups' => $groups, 'term' => $term]);
    }
}
