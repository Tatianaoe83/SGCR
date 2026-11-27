<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Permission::findOrCreate('elementos.delete', 'web');

        foreach (['Super Administrador', 'Administrador'] as $rol) {
            Role::where('name', $rol)->first()?->givePermissionTo('elementos.delete');
        }
    }

    public function down(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Permission::where('name', 'elementos.delete')->delete();
    }
};
