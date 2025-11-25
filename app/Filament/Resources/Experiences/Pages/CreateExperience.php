<?php

namespace App\Filament\Resources\Experiences\Pages;

use App\Filament\Resources\Experiences\ExperienceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CreateExperience extends CreateRecord
{
    protected static string $resource = ExperienceResource::class;
     /**
     * Assign user_id automatically before creating the record
     */
    protected function handleRecordCreation(array $data): Model
    {
        $data['user_id'] = Auth::id(); // attach logged-in user

        return static::getModel()::create($data);
    }
}
