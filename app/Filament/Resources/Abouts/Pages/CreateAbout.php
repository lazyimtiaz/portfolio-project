<?php

namespace App\Filament\Resources\Abouts\Pages;

use App\Filament\Resources\Abouts\AboutResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CreateAbout extends CreateRecord
{
    protected static string $resource = AboutResource::class;
     /**
     * Assign user_id automatically before creating the record
     */
    protected function handleRecordCreation(array $data): Model
    {
        $data['user_id'] = Auth::id(); // attach logged-in user

        return static::getModel()::create($data);
    }
}
