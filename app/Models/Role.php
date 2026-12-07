<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'description', 'status'])]
class Role extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    /**
     * Get the admins assigned to this role.
     */
    public function admins(): HasMany
    {
        return $this->hasMany(Admin::class, 'role', 'name');
    }

    /**
     * Get all translations for this role.
     */
    public function translations(): HasMany
    {
        return $this->hasMany(RoleTranslation::class);
    }

    /**
     * Get the translation for the given locale.
     */
    public function translation(?string $locale = null): ?RoleTranslation
    {
        $locale ??= app()->getLocale();

        return $this->translations->firstWhere('locale', $locale)
            ?? $this->translations()->where('locale', $locale)->first();
    }
}
