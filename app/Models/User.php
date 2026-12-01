<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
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
            'role',
            'phone_number',
            'gender',
            'birth_year_range',
            'study_level',
            'occupation',
            'course',
            'location',
            'skills',
            'bio',
            'profile_photo_path',
            'profile_setup_expires_at',
            'profile_completed_at',
    ];

        public function isAdmin(): bool
        {
            return $this->role === 'admin';
        }

    public function needsProfileSetup(): bool
    {
        $requiredDetailsMissing = blank($this->name)
            || blank($this->email)
            || blank($this->password)
            || blank($this->phone_number)
            || blank($this->gender);

        return $requiredDetailsMissing
            || ($this->profile_setup_expires_at !== null && $this->profile_completed_at === null);
    }

    public function ensureProfileSetupDeadline(): void
    {
        if ($this->needsProfileSetup() && $this->profile_setup_expires_at === null) {
            $this->profile_setup_expires_at = now()->addDays(5);
            $this->saveQuietly();
        }
    }

        public function activities()
        {
            return $this->hasMany(\App\Models\Activity::class);
}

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
            'profile_setup_expires_at' => 'datetime',
            'profile_completed_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
