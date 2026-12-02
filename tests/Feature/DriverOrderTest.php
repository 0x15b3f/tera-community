<?php

namespace Tests\Feature;

use App\Livewire\Admin\Orders;
use App\Livewire\OrderPage;
use App\Models\Driver;
use App\Models\DriverOrder;
use App\Models\Place;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use Tests\TestCase;

class DriverOrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Cache::flush();
    }

    private function driver(): Driver
    {
        return Driver::active()->firstOrFail();
    }

    private function place(): Place
    {
        return Place::where('is_active', true)->firstOrFail();
    }

    private function form(Driver $driver)
    {
        return Livewire::test(OrderPage::class, ['driver' => $driver])
            ->set('place_id', (string) $this->place()->id)
            ->set('items', '٢ كيلو طماطم وعلبة لبن')
            ->set('customer_name', 'إسماعيل')
            ->set('customer_phone', '01012345678');
    }

    public function test_the_order_page_opens_for_an_active_driver(): void
    {
        $driver = $this->driver();

        $this->get('/order/'.$driver->id)
            ->assertOk()
            ->assertSee($driver->name)
            ->assertSee($this->place()->name);
    }

    public function test_an_inactive_driver_has_no_order_page(): void
    {
        $driver = $this->driver();
        $driver->update(['is_active' => false]);

        $this->get('/order/'.$driver->id)->assertNotFound();
    }

    public function test_the_drivers_page_offers_the_order_button(): void
    {
        $driver = $this->driver();

        $this->get('/drivers')->assertOk()->assertSee('/order/'.$driver->id, false);
    }

    public function test_an_order_is_saved_and_the_whatsapp_link_carries_it(): void
    {
        $driver = $this->driver();

        $component = $this->form($driver)->call('submit')->assertSet('sent', true);

        $order = DriverOrder::firstOrFail();
        $this->assertSame($driver->id, $order->driver_id);
        $this->assertSame($this->place()->id, $order->place_id);
        $this->assertSame('new', $order->status);
        $this->assertSame('إسماعيل', $order->customer_name);

        $wa = $component->get('waUrl');
        $this->assertStringContainsString('wa.me/201001234901', $wa);
        $this->assertStringContainsString(rawurlencode('٢ كيلو طماطم وعلبة لبن'), $wa);
        $this->assertStringContainsString(rawurlencode($this->place()->name), $wa);
    }

    public function test_a_driver_without_a_whatsapp_number_still_gets_the_message_on_his_phone(): void
    {
        $driver = $this->driver();
        $driver->update(['whatsapp' => null, 'phone' => '01112223344']);

        $component = $this->form($driver)->call('submit');

        $this->assertStringContainsString('wa.me/201112223344', $component->get('waUrl'));
    }

    public function test_a_bad_order_is_refused(): void
    {
        $driver = $this->driver();

        Livewire::test(OrderPage::class, ['driver' => $driver])
            ->set('place_id', '')
            ->set('items', '')
            ->set('customer_phone', '123')
            ->call('submit')
            ->assertHasErrors(['place_id', 'items', 'customer_phone']);

        $this->assertSame(0, DriverOrder::count());
    }

    public function test_a_place_that_does_not_exist_is_refused(): void
    {
        Livewire::test(OrderPage::class, ['driver' => $this->driver()])
            ->set('place_id', '999999')
            ->set('items', 'عيش')
            ->set('customer_phone', '01012345678')
            ->call('submit')
            ->assertHasErrors('place_id');

        $this->assertSame(0, DriverOrder::count());
    }

    public function test_the_honeypot_stores_nothing(): void
    {
        $component = $this->form($this->driver())->set('website', 'http://spam.example')->call('submit');

        $component->assertSet('sent', true);
        $this->assertSame(0, DriverOrder::count());
    }

    public function test_one_visitor_cannot_flood_orders(): void
    {
        $driver = $this->driver();

        for ($i = 0; $i < 5; $i++) {
            $this->form($driver)->call('submit')->assertHasNoErrors();
        }

        $this->form($driver)->call('submit')->assertHasErrors('items');
        $this->assertSame(5, DriverOrder::count());
    }

    public function test_the_admin_list_needs_an_admin(): void
    {
        $this->get('/admin/orders')->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())->get('/admin/orders')->assertForbidden();
    }

    public function test_the_admin_sees_the_order_and_can_close_it(): void
    {
        $driver = $this->driver();
        $this->form($driver)->call('submit');
        $order = DriverOrder::firstOrFail();

        $this->actingAs(User::where('is_admin', true)->firstOrFail())
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee('٢ كيلو طماطم وعلبة لبن')
            ->assertSee($driver->name);

        Livewire::test(Orders::class)->call('mark', $order->id)->assertHasNoErrors();

        $this->assertSame('done', $order->fresh()->status);
    }

    public function test_order_text_is_escaped_in_the_admin_list(): void
    {
        $driver = $this->driver();

        DriverOrder::create([
            'driver_id' => $driver->id,
            'place_name' => 'مكان تجربة',
            'items' => '<script>alert(1)</script> عيش',
            'customer_phone' => '01012345678',
            'status' => 'new',
        ]);

        $this->actingAs(User::where('is_admin', true)->firstOrFail())
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
