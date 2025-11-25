<?php

namespace App\Filament\Resources\Contacts\Pages;

use App\Filament\Resources\Contacts\ContactResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CreateContact extends CreateRecord
{
    protected static string $resource = ContactResource::class;
      /**
     * Assign user_id automatically before creating the record
     */
    protected function handleRecordCreation(array $data): Model
    {
        $data['user_id'] = Auth::id(); // attach logged-in user

        return static::getModel()::create($data);
    }
}
