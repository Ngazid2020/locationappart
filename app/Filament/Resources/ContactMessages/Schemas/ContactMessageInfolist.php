<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Expéditeur')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nom'),
                        TextEntry::make('email')
                            ->label('Email')
                            ->copyable(),
                        TextEntry::make('phone')
                            ->label('Téléphone')
                            ->placeholder('Non renseigné')
                            ->copyable(),
                        TextEntry::make('created_at')
                            ->label('Reçu le')
                            ->dateTime('d/m/Y à H:i'),
                    ])->columns(2),

                Section::make('Message')
                    ->schema([
                        TextEntry::make('subject_label')
                            ->label('Sujet'),
                        TextEntry::make('message')
                            ->label('Contenu')
                            ->prose()
                            ->columnSpanFull(),
                    ]),
            ])
            ->columns(1);
    }
}
