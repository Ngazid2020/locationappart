<?php

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewContactMessage extends ViewRecord
{
    protected static string $resource = ContactMessageResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        // Ouvrir un message le marque comme lu.
        $this->getRecord()->markAsRead();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('reply')
                ->label('Répondre par email')
                ->icon(Heroicon::OutlinedPaperAirplane)
                ->url(fn (ContactMessage $record): string => 'mailto:'.$record->email
                    .'?subject='.rawurlencode('Re : '.$record->subject_label)),
            Action::make('markUnread')
                ->label('Marquer comme non lu')
                ->icon(Heroicon::OutlinedEnvelope)
                ->color('gray')
                ->action(function (ContactMessage $record): void {
                    $record->update(['read_at' => null]);
                    $this->redirect(ContactMessageResource::getUrl('index'));
                }),
            DeleteAction::make(),
        ];
    }
}
