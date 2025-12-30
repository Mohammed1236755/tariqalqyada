<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\Gender;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Notifications\CustomRestPassword;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable, HasRoles, \App\Traits\PermissionsTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'logout',
        'password',
        'status',
        'timezone',
        'gender'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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

    public function getAvatar()
    {
        try {
            return [
                Gender::MALE  => asset('/dashboard_assets/assets/images/user/User-Male.png'),
                Gender::FEMALE => asset('/dashboard_assets/assets/images/user/User-Female.png')
            ][$this->gender];
        } catch (\Throwable $th) {
            return  asset('/dashboard_assets/assets/images/user/default-user.png');
        }
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomRestPassword($token));
    }

    /**
     * The channels the user receives notification broadcasts on.
     */
    public function receivesBroadcastNotificationsOn(): string
    {
        return 'users.' . $this->id;
    }

    public function isSuperAdmin()
    {
        return $this->id == 1;
    }

    /**
     * A model may have multiple roles.
     */
    public function getFirstRole()
    {
        return once(function () {
            return $this->roles->first(); // Get the first role
        });
    }

    public function roleCustomName()
    {
        return $this->getFirstRole() ? $this->getFirstRole()->custom_name : 'لا يوجد';
    }

    /** Relations */

    public function downloadables()
    {
        return $this->hasMany(Downloadable::class);
    }
}
