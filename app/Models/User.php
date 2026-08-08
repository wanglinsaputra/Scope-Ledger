<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
        'username',
        'email',
        'password',
        'google_id',
        'avatar',
        'currency',
        'locale',
        'plan',
    ];

    /**
     * Find a user by email OR username (for login).
     */
    public static function findForLogin(string $identifier): ?self
    {
        return static::query()
            ->where('email', $identifier)
            ->orWhere('username', $identifier)
            ->first();
    }

    public static function makeUniqueUsername(string $base): string
    {
        $slug = preg_replace('/[^a-z0-9_]/', '', strtolower($base)) ?: 'user';
        $slug = substr($slug, 0, 32);
        $candidate = $slug;
        $i = 1;

        while (static::where('username', $candidate)->exists()) {
            $candidate = substr($slug, 0, 32 - strlen((string) $i)).$i;
            $i++;
        }

        return $candidate;
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isPro(): bool
    {
        return $this->plan === 'pro';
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
            'password' => 'hashed',
        ];
    }
}
