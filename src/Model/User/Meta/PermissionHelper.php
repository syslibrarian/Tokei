<?php

declare(strict_types=1);

namespace Tokei\Model\User\Meta;

use Tokei\Model\User\Role;
use Tempest\Container\Singleton;
use Tempest\Http\Request;

#[Singleton]
final class PermissionHelper
{
    private(set) array $permissions;

    public function __construct()
    {
        $this->loadPermissions();
    }

    public function buildForCommand(Request $request): array
    {
        $permissions = [];

        foreach ($this->permissions as $group) {
            foreach ($group as $permission) {
                $permissions[$permission] = (int) $request->get($permission, 0);
            }
        }

        return $permissions;
    }

    public function buildForForm(?Role $role = null): \Generator
    {
        $permissionFunc = static function (array $permissions, ?Role $role = null): \Generator {
            foreach ($permissions as $permission) {
                yield ['name' => $permission, 'value' => $role !== null ? $role->hasPermission($permission) : 0];
            }
        };

        foreach ($this->permissions as $groupName => $permissions) {
            yield ['name' => $groupName, 'permissions' => $permissionFunc($permissions, $role)];
        }
    }

    private function loadPermissions(): void
    {
        $this->permissions = PermissionGroup::select()->with('permissions')->orderBy('meta_permission_group.position')->all();
    }
}
