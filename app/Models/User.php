<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles ,HasApiTokens;
    // protected $guard_name = 'api';
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',

        'profile_image',
        'is_active',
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

    public function getProfileImageUrlAttribute()
    {
        return $this->profile_image
            ? asset('storage/profile_images/' . $this->profile_image)
            : null;
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'user_id');
    }

    public function designs()
    {
        return $this->hasMany(Design::class);
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function getAvatarUrlAttribute()
    {
        $image = $this->images()->where('type', 'profile')->first();
        if ($image) {
            return asset('storage/' . $image->path);
        }
        return asset('images/default-avatar.png');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

//     public function guardName()
// {
//     return 'web';
// }


// هذا التعديل يخبر المكتبة أن تتجاهل صراع الـ Guards
// protected function getDefaultGuardName(): string
// {
//     return 'web';
// }

// // هذه الدالة ستجعل الـ Roles والـ Permissions تعمل دائماً للأدمن
// public function hasPermissionTo($permission, $guardName = null): bool
// {
//     // إذا لم يحدد Guard، نستخدم web افتراضياً بدلاً من تركها للصدفة
//     $guardName = $guardName ?? 'web';

//     try {
//         return parent::hasPermissionTo($permission, $guardName);
//     } catch (\Exception $e) {
//         // إذا فشلت المكتبة لأي سبب تقني، نبحث في أسماء الصلاحيات يدوياً لضمان عدم الـ 403
//         return $this->getAllPermissions()->pluck('name')->contains($permission);
//     }
// }

public function hasPermissionTo($permission, $guardName = null): bool
{
    // 1. إذا كان سوبر أدمن، امنحه الصلاحية فوراً
    if ($this->hasRole('super_admin')) {
        return true;
    }

    try {
        // 2. المحاولة العادية باستخدام المكتبة
        return parent::hasPermissionTo($permission, $guardName ?? 'web');
    } catch (\Exception $e) {
        // 3. الحل البديل: إذا حدث خطأ Guard، ابحث في الصلاحيات بالاسم يدوياً
        return $this->getAllPermissions()->pluck('name')->contains($permission);
    }
}
}
