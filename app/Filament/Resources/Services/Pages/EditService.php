<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Resources\Services\ServiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EditService extends EditRecord
{
    protected static string $resource = ServiceResource::class;
     /**
     * Make sure user_id is not lost on update
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $data['user_id'] = Auth::id(); // preserve or reassign

        $record->update($data);

        return $record;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
