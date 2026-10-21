<?php

namespace SoftTools\Affiliates\Filament\Affiliate\Pages;

use Filament\Auth\Pages\Register;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use SensitiveParameter;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Models\Affiliate;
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
                    ->label('Primary URL or platform where you will promote Softtools AI Folders')
                    ->url()
                    ->required()
                    ->maxLength(255)
                    ->placeholder('https://'),
                Section::make('Other social profiles')
                    ->description('Optional — leave blank if you do not use that platform.')
                    ->columns(2)
                    ->schema($this->socialLinkFields()),
                Select::make('audience_size')
                    ->label('How large is your current audience or subscriber base?')
                    ->options(Affiliate::AUDIENCE_SIZE_OPTIONS)
                    ->required(),
                Textarea::make('promotion_plan')
                    ->label('What is your primary promotional method?')
                    ->helperText('e.g., YouTube reviews, newsletter, blog post, AI directory.')
                    ->required()
                    ->minLength(20)
                    ->maxLength(2000)
                    ->rows(4),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                Checkbox::make('accept_terms')
                    ->label(new HtmlString(
                        'I agree to the <a href="'.e((string) Links::terms()).'" target="_blank" class="underline">Affiliate Terms of Service</a>, which strictly prohibits running brand-bidding search ads (e.g., bidding on \'Softtools AI Folders\' or \'AI Folders\') and sending unsolicited bulk emails (spam).'
                    ))
                    ->accepted()
                    ->validationMessages(['accepted' => 'Please accept the affiliate terms to apply.'])
                    ->visible(fn () => Links::terms() !== null),
            ]);
    }

    /**
     * @return array<int, TextInput>
     */
    protected function socialLinkFields(): array
    {
        $fields = [];

        foreach (Affiliate::SOCIAL_LINK_PLATFORMS as $key => [$label, $placeholder]) {
            $fields[] = TextInput::make("social_links.{$key}")
                ->label($label)
                ->url()
                ->maxLength(255)
                ->placeholder($placeholder);
        }

        return $fields;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeRegister(#[SensitiveParameter] array $data): array
    {
        return [
            ...collect($data)->only(['name', 'email', 'password', 'website', 'audience_size', 'promotion_plan'])->all(),
            'social_links' => Affiliate::cleanSocialLinks($data['social_links'] ?? null),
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
