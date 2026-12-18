<?php

declare(strict_types=1);

namespace Tokei\Component\Access;

use Tokei\Model\User\User;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class DeletePermission implements Permission
{
    use PermissionOperations;

    public function __construct(
        protected(set) string $name,
        protected(set) string $super = '',
        protected(set) int|string $timeLimit = -1,
    ) {}

    public function check(AccessControl $accessControl, ?object $model = null): bool
    {
        if ($this->name === '') {
            throw new \RuntimeException('Delete permission should not be empty');
        }

        if ($model === null) {
            throw new \RuntimeException('Object cannot be null when checking delete permission');
        }

        if ($model instanceof User && $model->id->value === $accessControl->user->id->value) {
            throw new \RuntimeException('Can\'t delete self');
        }

        if ($this->super !== '' && $accessControl->hasPermission($this->super)) {
            return true;
        }

        if ($accessControl->hasPermission($this->name)) {
            return $this->timeLimited($model, $this->timeLimit) && $this->located($model, $accessControl);
        }

        return false;
    }
}