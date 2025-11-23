<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class User
 *
 * @property \App\Models\ShopCustomer|null $customer
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ShopNotification[] $notifications
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ShopWishlist[] $wishlists
 *
 * @method bool hasRole(string|array $roles)
 * @method bool hasAnyRole(string|array $roles)
 * @method bool hasAllRoles(string|array $roles)
 * @method $this assignRole(...$roles)
 * @method $this removeRole(...$roles)
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User update(array $attributes = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User updateOrCreate(array $attributes, array $values = [])
 */
class User extends Authenticatable
{
    use HasRoles, Notifiable;

    protected $fillable = [
        'username',
        'password',
        'last_name',
        'first_name',
        'gender',
        'email',
        'birthday',
        'avatar',
        'code',
        'job_title',
        'department',
        'manager_id',
        'phone',
        'address1',
        'address2',
        'city',
        'state',
        'postal_code',
        'country',
        'remember_token',
        'active_code',
        'status'
    ];

    protected $hidden = ['password', 'remember_token'];
    protected $casts = [
        'status' => 'boolean',
        'birthday' => 'datetime',
    ];

    /**
     * Get the customer record associated with the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function customer(): HasOne
    {
        return $this->hasOne(ShopCustomer::class, 'user_id');
    }

    /**
     * User wishlists relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function wishlists(): HasMany
    {
        return $this->hasMany(ShopWishlist::class, 'user_id');
    }

    /**
     * Notifications relation using the shop_notifications table.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(ShopNotification::class, 'user_id');
    }

    /**
     * Social login connections for the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function socialLogins(): HasMany
    {
        return $this->hasMany(SocialLogin::class);
    }
    public function news(): HasMany
    {
        return $this->hasMany(ShopNews::class);
    }
    public function getNameAttribute()
    {
        // Ghép họ và tên, dùng trim để xóa khoảng trắng thừa nếu thiếu 1 trong 2
        $fullName = trim($this->first_name . ' ' . $this->last_name);

        return $fullName ?: 'N/A'; // Nếu rỗng thì trả về N/A
    }
}
