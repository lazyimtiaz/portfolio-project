<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Resources\Services\ServiceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CreateService extends CreateRecord
{
    protected static string $resource = ServiceResource::class;
     /**
     * Assign user_id automatically before creating the record
     */
    protected function handleRecordCreation(array $data): Model
    {
        $data['user_id'] = Auth::id(); // attach logged-in user

        return static::getModel()::create($data);
    }
}
