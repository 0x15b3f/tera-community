<?php

namespace App\Livewire;

use App\Models\Driver;
use App\Models\DriverOrder;
use App\Models\Place;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class OrderPage extends Component
{
    public Driver $driver;

    public string $place_id = '';

    public string $items = '';

    public string $customer_name = '';

    public string $customer_phone = '';

    public string $note = '';

    public bool $sent = false;

    public string $waUrl = '';

    /** Hidden field: a person never fills it, so a filled one is a bot. */
    public string $website = '';

    public function mount(Driver $driver): void
    {
        abort_unless($driver->is_active, 404);

        $this->driver = $driver;
    }

    public function submit(): void
    {
        // Bots: answer like a success and store nothing.
        if (filled($this->website)) {
            $this->sent = true;

            return;
        }

        // Five orders an hour from one visitor; the form is public.
        $key = 'order|'.sha1(request()->ip().'|'.(string) request()->userAgent());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('items', 'وصلنا طلبات كتير من نفس الجهاز. جرّب تاني بعد شوية.');

            return;
        }

        $data = $this->validate([
            'place_id' => ['required', 'exists:places,id'],
            'items' => ['required', 'string', 'min:3', 'max:500'],
            'customer_name' => ['nullable', 'string', 'min:3', 'max:60'],
            'customer_phone' => ['required', 'string', 'regex:/^0?1[0-9]{9}$/'],
            'note' => ['nullable', 'string', 'max:200'],
        ], [
            'place_id.required' => 'اختار المكان اللي عايز تطلب منه.',
            'place_id.exists' => 'اختار المكان من القايمة.',
            'items.required' => 'اكتب الطلب بتاعك (مثال: ٢ كيلو طماطم وعلبة لبن).',
            'items.min' => 'اكتب الطلب بتاعك بالتفصيل شوية.',
            'items.max' => 'الطلب طويل أوي، اختصره شوية.',
            'customer_name.min' => 'اكتب اسمك كامل شوية (أو سيبه فاضي).',
            'customer_phone.required' => 'اكتب رقم موبايلك عشان السواق يكلمك.',
            'customer_phone.regex' => 'الرقم لازم يكون رقم موبايل مصري (مثال: 01012345678).',
            'note.max' => 'الملاحظة طويلة أوي، اختصرها.',
        ]);

        $place = Place::find($data['place_id']);

        $order = DriverOrder::create([
            'driver_id' => $this->driver->id,
            'place_id' => $place?->id,
            'place_name' => $place?->name,
            'items' => $data['items'],
            'customer_name' => $data['customer_name'] ?: null,
            'customer_phone' => $data['customer_phone'],
            'note' => $data['note'] ?: null,
            'status' => 'new',
            'requester_ip' => request()->ip(),
        ]);

        RateLimiter::hit($key, 3600);

        $this->sent = true;
        // Free route: the customer sends it from their own WhatsApp, so the
        // site needs no paid WhatsApp Business API.
        $this->waUrl = wa_link($this->driver->whatsapp ?? $this->driver->phone, $order->waText());
    }

    public function render()
    {
        return view('livewire.order-page', [
            'places' => Place::where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ])->layout('components.layouts.app', [
            'title' => 'اطلب أوردر من '.$this->driver->name,
            'description' => 'اطلب من أي مكان في تيره والسواق يوصلك الطلب.',
            'noindex' => true,
        ]);
    }
}
