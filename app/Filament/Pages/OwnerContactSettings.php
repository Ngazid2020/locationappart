<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Support\OwnerContact;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class OwnerContactSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static string|UnitEnum|null $navigationGroup = 'Paramètres';

    protected static ?string $navigationLabel = 'Coordonnées';

    protected static ?string $title = 'Coordonnées du propriétaire';

    protected static ?string $slug = 'coordonnees';

    protected static ?int $navigationSort = 90;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(OwnerContact::load()->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Identité')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom du propriétaire')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('company')
                            ->label('Société / raison sociale')
                            ->helperText('Facultatif')
                            ->maxLength(150),
                        TextInput::make('email')
                            ->label('Email de contact')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->helperText('Les messages de la page Contact sont envoyés à cette adresse.'),
                        TextInput::make('availability_hours')
                            ->label('Horaires de disponibilité')
                            ->placeholder('Ex. : du lundi au samedi, 9h – 19h')
                            ->maxLength(150),
                        TextInput::make('availability_hours_en')
                            ->label('Horaires de disponibilité (anglais)')
                            ->placeholder('Ex.: Monday to Saturday, 9am – 7pm')
                            ->helperText('Affiché sur la version anglaise du site.')
                            ->maxLength(150),
                    ])->columns(2),

                Section::make('Téléphones')
                    ->description('Ajoutez autant de numéros que nécessaire.')
                    ->schema([
                        Repeater::make('phones')
                            ->hiddenLabel()
                            ->schema([
                                Select::make('type')
                                    ->label('Type')
                                    ->options(OwnerContact::PHONE_TYPES)
                                    ->default('mobile')
                                    ->selectablePlaceholder(false)
                                    ->required(),
                                TextInput::make('number')
                                    ->label('Numéro')
                                    ->tel()
                                    ->placeholder('+33 6 12 34 56 78')
                                    ->required()
                                    ->maxLength(30)
                                    ->regex('/^[0-9+().\s-]{6,30}$/')
                                    ->validationMessages([
                                        'regex' => 'Ce numéro de téléphone n\'est pas valide.',
                                    ]),
                                TextInput::make('note')
                                    ->label('Précision')
                                    ->placeholder('Ex. : urgences uniquement')
                                    ->maxLength(100),
                            ])
                            ->columns(3)
                            ->defaultItems(1)
                            ->addActionLabel('Ajouter un numéro')
                            ->reorderable()
                            ->itemLabel(fn (array $state): ?string => filled($state['number'] ?? null)
                                ? (OwnerContact::PHONE_TYPES[$state['type'] ?? 'mobile'] ?? '').' · '.$state['number']
                                : null),
                    ]),

                Section::make('Adresse')
                    ->schema([
                        Textarea::make('address')
                            ->label('Adresse')
                            ->rows(2)
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('postal_code')
                            ->label('Code postal')
                            ->maxLength(20),
                        TextInput::make('city')
                            ->label('Ville')
                            ->maxLength(100),
                        TextInput::make('country')
                            ->label('Pays')
                            ->maxLength(100),
                    ])->columns(3),

                Section::make('Affichage public')
                    ->schema([
                        Toggle::make('show_on_contact_page')
                            ->label('Afficher ces coordonnées sur la page Contact')
                            ->helperText('Si désactivé, seul le formulaire de contact est visible. L\'email reste utilisé pour recevoir les messages.')
                            ->default(true),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Enregistrer')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $data['phones'] = array_values($data['phones'] ?? []);

        Setting::setValue(OwnerContact::SETTING_KEY, $data);

        Notification::make()
            ->title('Coordonnées enregistrées')
            ->success()
            ->send();
    }
}
