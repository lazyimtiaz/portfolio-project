<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    protected $fillable =['user_id','heading','body','image','motto','info','is_active'];
    
    public function user()
        {
            return $this->belongsTo(User::class);
        }
}