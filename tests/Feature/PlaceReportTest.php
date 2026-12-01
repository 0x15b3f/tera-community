<?php

namespace Tests\Feature;

use App\Livewire\Admin\Reports;
use App\Livewire\PlacePage;
use App\Models\Place;
use App\Models\PlaceReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PlaceReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_the_place_page_offers_a_report_link(): void
    {
        $place = Place::firstOrFail();

        $this->get('/p/'.$place->slug)
            ->assertOk()
            ->assertSee('الرقم غلط أو المكان اتقفل');
    }

    public function test_a_visitor_can_report_a_wrong_number(): void
    {
        $place = Place::firstOrFail();

        Livewire::test(PlacePage::class, ['place' => $place])
            ->call('setReason', 'wrong_phone')
            ->set('reportNote', 'الرقم بيقول الرقم غلط')
            ->call('submitReport')
            ->assertHasNoErrors()
            ->assertSet('reportSent', true);

        $this->assertDatabaseHas('place_reports', [
            'place_id' => $place->id,
            'reason' => 'wrong_phone',
            'note' => 'الرقم بيقول الرقم غلط',
        ]);
    }

    public function test_a_report_needs_a_reason(): void
    {
        $place = Place::firstOrFail();

        Livewire::test(PlacePage::class, ['place' => $place])
            ->call('submitReport')
            ->assertHasErrors('reportReason');

        $this->assertSame(0, PlaceReport::count());
    }

    public function test_admin_can_mark_a_report_handled_and_reopen_it(): void
    {
        $this->actingAs(User::where('is_admin', true)->firstOrFail());

        $place = Place::firstOrFail();
        $report = $place->reports()->create(['reason' => 'closed']);

        Livewire::test(Reports::class)->call('mark', $report->id);
        $this->assertNotNull($report->fresh()->handled_at);

        Livewire::test(Reports::class)->call('reopen', $report->id);
        $this->assertNull($report->fresh()->handled_at);
    }

    public function test_the_admin_reports_page_lists_open_reports(): void
    {
        $this->actingAs(User::where('is_admin', true)->firstOrFail());

        $place = Place::firstOrFail();
        $place->reports()->create(['reason' => 'wrong_phone', 'note' => 'الرقم مش شغال']);

        $this->get('/admin/reports')->assertOk()->assertSee($place->name)->assertSee('الرقم مش شغال');
    }
}
