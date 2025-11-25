<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable =['user_id','title','slug','body','description','image','tags','is_active'];
    protected $casts = [
        'tags' => 'array',
    ];
    public function user()
        {
            return $this->belongsTo(User::class);
        }
}
