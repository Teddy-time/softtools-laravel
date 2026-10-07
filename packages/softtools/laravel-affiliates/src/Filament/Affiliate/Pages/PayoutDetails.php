<?php

namespace SoftTools\Affiliates\Filament\Affiliate\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\Rule;
use SoftTools\Affiliates\Enums\PayoutMethod;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Support\Money;

/**
 * @property-read Schema $form
 */
class PayoutDetails extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWallet;

    protected static ?string $navigationLabel = 'Payout details';

    protected static ?string $title = 'Payout details';

    protected static ?int $navigationSort = 3;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->affiliate()->only(['payout_method', 'payout_details']));
    }

    protected function affiliate(): Affiliate
    {
        /** @var Affiliate $affiliate */
        $affiliate = Filament::auth()->user();

        return $affiliate;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Where should we send your money?')
                    ->description('Payouts are sent manually once your owed balance reaches '
                        .Money::format((int) config('affiliates.minimum_payout')).'. Your details are stored encrypted.')
                    ->schema([
                        Select::make('payout_method')
                            ->label('Method')
                            ->options(PayoutMethod::options())
                            ->rule(Rule::enum(PayoutMethod::class))
                            ->required()
                            ->live(),
                        Textarea::make('payout_details')
                            ->label(fn (Get $get) => match ($get('payout_method')) {
                                PayoutMethod::PayPal->value => 'PayPal email address',
                                PayoutMethod::Wise->value => 'Wise email address',
                                PayoutMethod::Bank->value => 'Bank details',
                                default => 'Details',
                            })
                            ->helperText(fn (Get $get) => $get('payout_method') === PayoutMethod::Bank->value
                                ? 'Account holder name, bank name, account number or IBAN, SWIFT/BIC and bank country.'
                                : null)
                            ->required()
                            ->maxLength(1000)
                            ->rows(3),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Save payout details')->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $this->affiliate()->update($this->form->getState());

        Notification::make()->title('Payout details saved')->success()->send();
    }
}
