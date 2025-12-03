<?php

namespace App\Domain\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Role Entity - Domain Model
 *
 * SOLID: Single Responsibility Principle (SRP)
 * This class is responsible only for defining the Role entity and its relationships.
 */
class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get the users for the role.
     */
    public function users(): HasMany
    {
        return $this->hasMany(\App\Models\User::class);
    }

    // Role constants
    const ADMIN = 'admin';
    const USER = 'user';
}

