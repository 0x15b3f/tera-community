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

        $this->reset('name', 'phone', 'body');
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.contact-page', [
            'types' => Message::TYPES,
        ])->layout('components.layouts.app', ['title' => 'كلمنا']);
    }
}
