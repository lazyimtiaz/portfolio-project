<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable =['user_id','quote','author','designation','image','is_active'];
public function user()
        {
            return $this->belongsTo(User::class);
        }
}
