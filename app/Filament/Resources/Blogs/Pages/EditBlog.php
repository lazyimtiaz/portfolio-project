<?php

namespace App\Filament\Resources\Blogs\Pages;

use App\Filament\Resources\Blogs\BlogResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EditBlog extends EditRecord
{
    protected static string $resource = BlogResource::class;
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
