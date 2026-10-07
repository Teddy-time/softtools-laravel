<?php

namespace SoftTools\Affiliates\Filament\Affiliate\Pages;

use Filament\Auth\Pages\Register;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use SensitiveParameter;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Support\Links;

/**
 * Registration doubles as the affiliate application: new accounts start pending.
 */
class Apply extends Register
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                TextInput::make('website')
                    ->label('Website or social profile')
                    ->url()
                    ->maxLength(255)
                    ->placeholder('https://'),
                Textarea::make('promotion_plan')
                    ->label('How will you promote us?')
                    ->helperText('Tell us about your audience and where you plan to share your link.')
                    ->required()
                    ->minLength(20)
                    ->maxLength(2000)
                    ->rows(4),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                Checkbox::make('accept_terms')
                    ->label(new HtmlString('I agree to the <a href="'.e((string) Links::terms()).'" target="_blank" class="underline">affiliate terms</a>'))
                    ->accepted()
                    ->validationMessages(['accepted' => 'Please accept the affiliate terms to apply.'])
                    ->visible(fn () => Links::terms() !== null),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeRegister(#[SensitiveParameter] array $data): array
    {
        return [
            ...collect($data)->only(['name', 'email', 'password', 'website', 'promotion_plan'])->all(),
            'status' => AffiliateStatus::Pending,
            'terms_accepted_at' => ! empty($data['accept_terms']) ? now() : null,
        ];
    }

    public function getTitle(): string|Htmlable
    {
        return 'Apply to become an affiliate';
    }

    public function getHeading(): string|Htmlable|null
    {
        return 'Apply to become an affiliate';
    }
}
