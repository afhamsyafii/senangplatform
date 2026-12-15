<?php

namespace App\Models;

use App\Identity\Notice;
use App\Identity\Role;
use Database\Factories\UserFactory;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property string $email_key
 * @property string $terms_version
 * @property mixed $accepted_at
 * @property string $email
 * @property string $password
 * @property string|null $totp_secret
 * @property string|null $pending_email
 * @property string|null $pending_digest
 * @property int|null $last_step
 * @property array|null $recovery
 * @property int $auth_version
 * @property mixed $suspended_at
 * @property mixed $deletion_requested_at
 * @property mixed $email_verified_at
 * @property string|null $file_path
 * @property Role $role
 */
class User extends Authenticatable implements MustVerifyEmail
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
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token', 'totp_secret', 'last_step', 'recovery', 'pending_digest', 'email_key', 'auth_version',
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
            'password' => 'hashed', 'role' => Role::class, 'totp_secret' => 'encrypted', 'recovery' => 'array',
        ];
    }

    protected $attributes = ['role' => 'member', 'auth_version' => 1];

    public static function keyFor(string $email): string
    {
        return hash('sha256', mb_strtolower(trim($email), 'UTF-8'));
    }

    protected static function booted(): void
    {
        static::saving(function (self $user) {
            $user->email_key = self::keyFor($user->email);
        });
    }

    public function getRememberToken()
    {
        return null;
    }

    public function eligible(): bool
    {
        return ! $this->suspended_at && ($this->role === Role::Member || ($this->hasVerifiedEmail() && $this->totp_secret && ! $this->deletion_requested_at));
    }

    public function matches(#[\SensitiveParameter] string $password): bool
    {
        if (str_contains($password, "\0") || strlen($password) > 4096) {
            return false;
        }

        return match (password_get_info($this->password)['algoName']) {
            'bcrypt' => strlen($password) <= 72 && password_verify($password, $this->password),
            'argon2id','argon2i' => password_verify($password, $this->password),
            default => false,
        };
    }

    public function sendEmailVerificationNotification(): void
    {
        Notice::deliver($this, new VerifyEmail);
    }
}
