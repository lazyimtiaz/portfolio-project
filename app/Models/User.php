<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable 
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'url_name',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    

    // Backwards-compatible alias required by some Filament versions
    

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    public function about()
    {
        return $this->hasMany(About::class);
    }

    public function contact()
    {
        return $this->hasMany(Contact::class);
    }
     // Auto-generate unique url_name from name
    public static function booted()
    {
        static::creating(function ($user) {
            $base = str_replace(' ', '-', strtolower($user->name));
            $url_name = $base;
            $counter = 1;

            while (User::where('url_name', $url_name)->exists()) {
                $url_name = $base . '-' . $counter++;
            }

            $user->url_name = $url_name;
        });
    }
}
