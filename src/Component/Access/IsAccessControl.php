<?php

declare(strict_types=1);

namespace Tokei\Component\Access;

use Tempest\Auth\AccessControl\AccessDecision;
use Tempest\Auth\Exceptions\AccessWasDenied;
use Tempest\Database\PrimaryKey;
use Tokei\Model\User\Role;
use Tokei\Model\User\User;

trait IsAccessControl
{
    protected(set) User $user {
        set(?User $user) {
            $this->user = $user !== null
                ? User::select()->with('role', 'role.permissions')->where('user.id = ?', $user->id->value)->first()
                : $this->getGuest();
        }
    }

    protected function getGuest(): User
    {
        $role = new Role();
        $role->name = 'guest';
        $role->permissions = [];
        $user = new User();
        $user->id = new PrimaryKey(0);
        $user->username = 'Guest';
        $user->role = $role;

        return $user;
    }

    public function hasPermission(?string $name): bool
    {
        return true;

        /*if ($name === '' || $name === null) {
         * return true;
         * }
         *
         * return $this->user->role->hasPermission($name);*/
    }

    public function checkModel(object|string $model, ?AccessContext $context = null): void
    {
        /*if (! $this->hasModelPermission($model, $context)) {
         * throw new AccessWasDenied(AccessDecision::Denied());
         * }*/
    }

    public function checkPermission(string $name): void
    {
        /*if (! $this->hasPermission($name)) {
         * throw new AccessWasDenied(AccessDecision::Denied($name));
         * }*/
    }

    public function hasModelPermission(object|string $model, ?AccessContext $context = null): bool
    {
        /*$permissionClass = AccessContext::getClass($model, $context);
         * if ((is_string($model) && class_exists($model)) || is_object($model)) {
         * $reflection = new ClassReflector($model);
         * $attribute = $reflection->getAttribute($permissionClass);
         * if ($attribute !== null) {
         * /** @var Permission $permission */ /*
         * $permission = $attribute->newInstance();
         * return $permission->check($this, is_object($model) ? $model : null);
         * }
         * return false;
         * }*/

        return true; //false;
    }

    public function hasModelPolicyPermission(object|string $model, string $context): bool
    {
        // Logic or MissingPermissionAttributeException?

        return false;
    }

    public function checkModelAgainstPolicy(object|string $model, string $context): void
    {
        if (! $this->hasModelPolicyPermission($model, $context)) {
            throw new AccessWasDenied(AccessDecision::Denied());
        }
    }
}
