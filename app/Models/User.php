<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $primaryKey = 'userID';
    public $incrementing = true; // or false if not auto-increment
    protected $keyType = 'int'; // or 'string' if your PK is not integer

    public function getRouteKeyName()
    {
        return 'userID';
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'password',
        'firstName',
        'middleName',
        'lastName',
        'roleID',
        'departmentID',
        'phoneNo',
        'is_locked',
        'locked_at',
        'failed_login_attempts',
        'locked_until',
        'must_change_password',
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
            'password' => 'hashed',
        ];
    }

    /**
     * Search name, username and role. Every word typed has to match somewhere, in any order.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $words = preg_split('/\s+/', trim((string) $term), -1, PREG_SPLIT_NO_EMPTY);

        foreach ($words as $word) {
            $like = '%' . $word . '%';
            $query->where(function ($q) use ($like) {
                $q->where('username', 'like', $like)
                  ->orWhere('firstName', 'like', $like)
                  ->orWhere('lastName', 'like', $like)
                  ->orWhereHas('role', fn ($r) => $r->where('roleName', 'like', $like));
            });
        }

        return $query;
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'roleID', 'roleID');
    }

    /** Role names that count as staff (can access staff routes and document actions). */
    public const STAFF_ROLES = ['Staff Issuances', 'Incoming', 'Outgoing'];

    /** The document type this user is scoped to, or null when they see all types. */
    public function documentType(): ?string
    {
        return match ($this->role?->roleName) {
            'Staff Issuances' => 'issuance',
            'Incoming' => 'incoming',
            'Outgoing' => 'outgoing',
            default => null,
        };
    }

    /** Whether this user is any kind of staff (handles incoming or outgoing documents). */
    public function isStaff(): bool
    {
        return filled($this->role?->roleName) && in_array($this->role?->roleName, self::STAFF_ROLES);
    }
}
