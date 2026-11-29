<?php

namespace App\Livewire;

use App\Models\Message;
use Livewire\Component;

class ContactPage extends Component
{
    public string $type = 'ad';

    public string $name = '';

    public string $phone = '';

    public string $body = '';

    public bool $sent = false;

    public string $waUrl = '';

    public function mount(): void
    {
        $type = (string) request('type', 'ad');
        $this->type = array_key_exists($type, Message::TYPES) ? $type : 'ad';
    }

    public function submit(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'min:3', 'max:80'],
            'phone' => ['required', 'string', 'regex:/^0?1[0-9]{9}$/'],
            'body' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'in:'.implode(',', array_keys(Message::TYPES))],
        ], [
            'name.required' => 'اكتب اسمك يا معلم.',
            'name.min' => 'الاسم قصير أوي.',
            'phone.required' => 'محتاجين رقم تليفون نكلمك عليه.',
            'phone.regex' => 'الرقم لازم يكون رقم موبايل مصري (مثال: 01012345678).',
            'body.max' => 'الرسالة طويلة، اختصرها شوية.',
        ]);

        Message::create($data + ['status' => 'new']);

        $label = Message::TYPES[$data['type']] ?? $data['type'];
        $text = "طلب جديد من موقع تيره\n"
            ."النوع: {$label}\n"
            ."الاسم: {$data['name']}\n"
            ."الموبايل: {$data['phone']}"
            .(filled($data['body'] ?? null) ? "\nالتفاصيل: {$data['body']}" : '');

        $this->waUrl = 'https://wa.me/'.preg_replace('/\D+/', '', (string) setting('contact.whatsapp', '201016283173'))
            .'?text='.rawurlencode($text);

        $this->reset('name', 'phone', 'body');
        $this->sent = true;

        $this->redirect($this->waUrl);
    }

    public function render()
    {
        return view('livewire.contact-page', [
            'types' => Message::TYPES,
        ])->layout('components.layouts.app', [
            'title' => 'كلمنا',
            'description' => 'كلم إدارة موقع تيره (تيرة): أضف خدمتك أو إعلانك أو ابعت خبر أو معلومة عن القرية.',
        ]);
    }
}
