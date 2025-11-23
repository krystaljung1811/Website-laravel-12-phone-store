<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Permission extends SpatiePermission
{
    protected $fillable = ['name', 'display_name', 'guard_name'];

    public function users(): MorphToMany
    {
        return $this->morphedByMany(User::class, 'model', 'model_has_permissions');
    }
}
