<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('read_at')
                    ->label('')
                    ->state(fn (ContactMessage $record): bool => $record->isRead())
                    ->icon(fn (bool $state): Heroicon => $state ? Heroicon::OutlinedEnvelopeOpen : Heroicon::Envelope)
                    ->color(fn (bool $state): string => $state ? 'gray' : 'primary')
                    ->tooltip(fn (bool $state): string => $state ? 'Lu' : 'Non lu'),
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->weight(fn (ContactMessage $record) => $record->isRead() ? null : 'bold'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('subject')
                    ->label('Sujet')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ContactMessage::SUBJECTS[$state] ?? $state),
                TextColumn::make('message')
                    ->label('Message')
                    ->limit(60)
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Reçu le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('read_at')
                    ->label('Statut')
                    ->nullable()
                    ->placeholder('Tous')
                    ->trueLabel('Lus')
                    ->falseLabel('Non lus'),
                SelectFilter::make('subject')
                    ->label('Sujet')
                    ->options(ContactMessage::SUBJECTS),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('reply')
                    ->label('Répondre')
                    ->tooltip('Répondre dans Gmail')
                    ->icon(Heroicon::OutlinedPaperAirplane)
                    ->url(fn (ContactMessage $record): string => $record->gmailReplyUrl())
                    ->openUrlInNewTab(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markAsRead')
                        ->label('Marquer comme lus')
                        ->icon(Heroicon::OutlinedEnvelopeOpen)
                        ->action(fn (Collection $records) => $records->each->markAsRead())
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
