<?php

namespace Tests\Feature;

use App\Livewire\ContactPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_it_saves_a_request(): void
    {
        Livewire::test(ContactPage::class)
            ->set('type', 'ad')
            ->set('name', 'أحمد صاحب محل')
            ->set('phone', '01012345678')
            ->set('body', 'عايز أضيف محلي على الموقع')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertRedirectContains('https://wa.me/201016283173?text=');

        $this->assertDatabaseHas('messages', [
            'name' => 'أحمد صاحب محل',
            'phone' => '01012345678',
            'type' => 'ad',
            'status' => 'new',
        ]);
    }

    public function test_it_rejects_a_bad_phone(): void
    {
        Livewire::test(ContactPage::class)
            ->set('name', 'أحمد')
            ->set('phone', '12345')
            ->call('submit')
            ->assertHasErrors(['phone']);

        $this->assertDatabaseCount('messages', 0);
    }
}
