<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Place;
use App\Support\MapsLink;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class AddPlace extends Component
{
    public string $name = '';

    public string $category_id = '';

    public string $tagline = '';

    public string $phone = '';

    public string $whatsapp = '';

    public string $address = '';

    public string $description = '';

    public string $mapsLink = '';

    public string $submitter_name = '';

    public string $submitter_phone = '';

    public bool $sent = false;

    /** Hidden field: a person never fills it, so a filled one is a bot. */
    public string $website = '';

    public string $waUrl = '';

    public function submit(): void
    {
        // Bots: answer like a success and store nothing.
        if (filled($this->website)) {
            $this->sent = true;

            return;
        }

        // Five submissions an hour from one visitor; the form is public.
        $key = 'add-place|'.sha1(request()->ip().'|'.(string) request()->userAgent());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('name', 'وصلنا طلبات كتير من نفس الجهاز. جرّب تاني بعد شوية.');

            return;
        }

        $data = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
            'tagline' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'required_without:whatsapp', 'regex:/^0?1[0-9]{9}$/'],
            'whatsapp' => ['nullable', 'required_without:phone', 'regex:/^0?1[0-9]{9}$/'],
            'address' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:800'],
            'mapsLink' => ['nullable', 'string', 'max:600'],
            'submitter_name' => ['required', 'string', 'min:3', 'max:80'],
            'submitter_phone' => ['required', 'string', 'regex:/^0?1[0-9]{9}$/'],
        ], [
            'name.required' => 'اكتب اسم المكان.',
            'name.min' => 'اسم المكان قصير أوي.',
            'category_id.required' => 'اختار نوع المكان (مطعم، صيدلية، ورشة…).',
            'category_id.exists' => 'اختار نوع المكان من القايمة.',
            'phone.required_without' => 'لازم رقم موبايل أو واتساب للتواصل.',
            'phone.regex' => 'الرقم لازم يكون رقم موبايل مصري (مثال: 01012345678).',
            'whatsapp.regex' => 'رقم الواتساب لازم يكون رقم موبايل مصري (مثال: 01012345678).',
            'submitter_name.required' => 'اكتب اسمك عشان نعرف مين صاحب المكان.',
            'submitter_name.min' => 'اكتب اسمك كامل شوية.',
            'submitter_phone.required' => 'محتاجين رقمك عشان نكلمك لو محتاجين حاجة.',
            'submitter_phone.regex' => 'رقمك لازم يكون رقم موبايل مصري (مثال: 01012345678).',
            'description.max' => 'الوصف طويل، اختصره شوية.',
        ]);

        $coords = null;

        if (filled($data['mapsLink'] ?? null)) {
            $text = trim((string) $data['mapsLink']);

            if (MapsLink::isShort($text)) {
                $text = (string) MapsLink::expand($text);
            }

            $coords = $text !== '' ? MapsLink::parse($text) : null;

            if (! $coords) {
                $this->addError('mapsLink', 'مقدرتش أطلع الموقع من اللينك ده. الصق لينك جوجل ماب كامل، أو سيب الخانة فاضية.');

                return;
            }
        }

        $place = Place::create([
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'tagline' => ($data['tagline'] ?? '') ?: null,
            'phone' => ($data['phone'] ?? '') ?: null,
            'whatsapp' => (($data['whatsapp'] ?? '') ?: ($data['phone'] ?? '')) ?: null,
            'address' => ($data['address'] ?? '') ?: null,
            'description' => ($data['description'] ?? '') ?: null,
            'lat' => $coords[0] ?? null,
            'lng' => $coords[1] ?? null,
            'rating' => 0,
            'reviews_count' => 0,
            'icon' => 'i-pin',
            'theme' => 't-green',
            'is_featured' => false,
            'is_active' => false,
            'status' => Place::STATUS_PENDING,
            'submitter_name' => $data['submitter_name'],
            'submitter_phone' => $data['submitter_phone'],
            'submitted_at' => now(),
        ]);

        // There is no mail on the host, so the details also go out as a
        // ready-made WhatsApp message to the site admin.
        $text = "مكان جديد على دليل تيره (محتاج موافقة)\n"
            ."الاسم: {$place->name}\n"
            .'التصنيف: '.($place->category?->name ?? '—')."\n"
            .'الموبايل: '.($place->phone ?: $place->whatsapp)."\n"
            .($place->address ? "العنوان: {$place->address}\n" : '')
            ."مقدّم الطلب: {$place->submitter_name} — {$place->submitter_phone}";

        RateLimiter::hit($key, 3600);

        $this->waUrl = wa_link(setting('contact.whatsapp', '201016283173'), $text);
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.add-place', [
            'categories' => Category::active()->ordered()->get(),
        ])->layout('components.layouts.app', [
            'title' => 'أضف مكانك',
            'description' => 'صاحب محل أو خدمة في تيره؟ ضيف مكانك على دليل خدمات القرية، وفريق الموقع يراجعه وينزله.',
        ]);
    }
}
