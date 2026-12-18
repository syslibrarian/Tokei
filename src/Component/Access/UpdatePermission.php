<?php

declare(strict_types=1);

namespace Tokei\Component\Access;

#[Attribute(Attribute::TARGET_CLASS)]
final class UpdatePermission implements Permission
{
    use PermissionOperations;

    public function __construct(
        protected(set) string $name,
        protected(set) string $super = '',
        protected(set) int|string $timeLimit = -1,
    ) {}

    public function check(AccessControl $accessControl, ?object $model = null): bool
    {
        if ($model === null) {
            throw new \RuntimeException('Object cannot be null when checking update permission');
        }

        if ($this->name === '' || ($this->super !== '' && $accessControl->hasPermission($this->super))) {
            return true;
        }

        if ($accessControl->hasPermission($this->name)) {
            return $this->timeLimited($model, $this->timeLimit) && $this->userBounded($model, $accessControl);
        }

        return false;
    }
}
