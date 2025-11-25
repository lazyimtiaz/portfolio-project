<?php

namespace App\Filament\Resources\Blogs\Pages;

use App\Filament\Resources\Blogs\BlogResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CreateBlog extends CreateRecord
{
    protected static string $resource = BlogResource::class;
      /**
     * Assign user_id automatically before creating the record
     */
    protected function handleRecordCreation(array $data): Model
    {
        $data['user_id'] = Auth::id(); // attach logged-in user

        return static::getModel()::create($data);
    }
}
