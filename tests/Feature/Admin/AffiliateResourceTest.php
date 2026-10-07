<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Carbon\CarbonImmutable;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Enums\CommissionModel;
use SoftTools\Affiliates\Events\AffiliateApproved;
use SoftTools\Affiliates\Facades\Affiliates;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages\CreateAffiliate;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages\EditAffiliate;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages\ListAffiliates;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages\ViewAffiliate;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers\CommissionsRelationManager;
use SoftTools\Affiliates\Models\Affiliate;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class AffiliateResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->withMfa()->create(['name' => 'Boss']);
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_pages_render(): void
    {
        $affiliate = Affiliate::factory()->create();

        $this->get('/admin/affiliates')->assertOk()->assertSee($affiliate->name);
        $this->get('/admin/affiliates/create')->assertOk();
        $this->get("/admin/affiliates/{$affiliate->id}")->assertOk()->assertSee($affiliate->referralUrl());
        $this->get("/admin/affiliates/{$affiliate->id}/edit")->assertOk();
    }

    public function test_non_admin_cannot_open_affiliates(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/affiliates')->assertForbidden();
    }

    public function test_list_shows_records_and_application_tab(): void
    {
        $approved = Affiliate::factory()->create();
        $pending = Affiliate::factory()->pending()->create();

        Livewire::test(ListAffiliates::class)
            ->assertCanSeeTableRecords([$approved, $pending])
            ->set('activeTab', 'pending')
            ->assertCanSeeTableRecords([$pending])
            ->assertCanNotSeeTableRecords([$approved]);
    }

    public function test_approve_action_approves_pending_affiliate(): void
    {
        Event::fake([AffiliateApproved::class]);
        $pending = Affiliate::factory()->pending()->create();

        Livewire::test(ListAffiliates::class)
            ->assertTableActionVisible('approve', $pending)
            ->assertTableActionHidden('suspend', $pending)
            ->callTableAction('approve', $pending);

        $pending->refresh();
        $this->assertSame(AffiliateStatus::Approved, $pending->status);
        $this->assertNotNull($pending->approved_at);
        Event::assertDispatched(AffiliateApproved::class);
    }

    public function test_suspend_and_reject_actions(): void
    {
        $approved = Affiliate::factory()->create();
        $pending = Affiliate::factory()->pending()->create();

        Livewire::test(ListAffiliates::class)
            ->callTableAction('suspend', $approved)
            ->callTableAction('reject', $pending);

        $this->assertSame(AffiliateStatus::Suspended, $approved->fresh()->status);
        $this->assertSame(AffiliateStatus::Rejected, $pending->fresh()->status);
    }

    public function test_create_affiliate_with_custom_deal(): void
    {
        Livewire::test(CreateAffiliate::class)
            ->fillForm([
                'name' => 'Jane Partner',
                'email' => 'Jane@Example.com',
                'code' => '',
                'status' => AffiliateStatus::Approved->value,
                'rate_bp' => 30,
                'model' => CommissionModel::FirstPayment->value,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $affiliate = Affiliate::query()->where('email', 'jane@example.com')->firstOrFail();

        $this->assertSame(3000, $affiliate->rate_bp);
        $this->assertSame(CommissionModel::FirstPayment, $affiliate->model);
        $this->assertNull($affiliate->recurring_months);
        $this->assertMatchesRegularExpression(Affiliate::CODE_PATTERN, $affiliate->code);
        $this->assertTrue($affiliate->isApproved());
    }

    public function test_create_validates_code_format_and_uniqueness(): void
    {
        Affiliate::factory()->create(['code' => 'taken']);

        Livewire::test(CreateAffiliate::class)
            ->fillForm(['name' => 'A', 'email' => 'a@example.com', 'code' => 'Bad Code!', 'rate_bp' => 25, 'model' => 'first_payment'])
            ->call('create')
            ->assertHasFormErrors(['code']);

        Livewire::test(CreateAffiliate::class)
            ->fillForm(['name' => 'A', 'email' => 'a@example.com', 'code' => 'taken', 'rate_bp' => 25, 'model' => 'first_payment'])
            ->call('create')
            ->assertHasFormErrors(['code' => 'unique']);
    }

    public function test_edit_deal_is_saved_and_logged(): void
    {
        $affiliate = Affiliate::factory()->deal(CommissionModel::RecurringMonths, 2500, 12)->create();

        Livewire::test(EditAffiliate::class, ['record' => $affiliate->getRouteKey()])
            ->assertSchemaStateSet(['rate_bp' => 25, 'recurring_months' => 12])
            ->fillForm(['rate_bp' => 40, 'model' => CommissionModel::RecurringMonths->value, 'recurring_months' => 24])
            ->call('save')
            ->assertHasNoFormErrors();

        $affiliate->refresh();
        $this->assertSame(4000, $affiliate->rate_bp);
        $this->assertSame(24, $affiliate->recurring_months);

        $activity = Activity::query()->where('subject_id', $affiliate->id)->where('event', 'updated')->latest('id')->firstOrFail();
        $this->assertSame($this->admin->id, $activity->causer_id);
        $this->assertSame(4000, $activity->attribute_changes['attributes']['rate_bp']);
        $this->assertSame(2500, $activity->attribute_changes['old']['rate_bp']);
    }

    public function test_view_page_shows_commissions(): void
    {
        $affiliate = Affiliate::factory()->create(['code' => 'john']);
        $commission = Affiliates::recordSale(new Sale('polar', 'ord_123', 7900, 'USD', 'buyer@example.com', CarbonImmutable::now(), 'john'));

        Livewire::test(CommissionsRelationManager::class, [
            'ownerRecord' => $affiliate,
            'pageClass' => ViewAffiliate::class,
        ])->assertCanSeeTableRecords([$commission]);

        $this->get("/admin/affiliates/{$affiliate->id}")->assertOk()->assertSee('$19.75');
    }
}
