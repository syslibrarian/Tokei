<?php

declare(strict_types=1);

namespace Tokei\Component\Access;

use Tokei\Model\TimeRecorded;
use Tokei\Model\Located;
use Tempest\DateTime\DateTime;
use Tempest\DateTime\Timezone;

trait PermissionOperations
{
    public function timeLimited(object $model, int|string $timeLimit): bool
    {
        if (! $model instanceof TimeRecorded || $timeLimit === -1) {
            return true;
        }

        $timeLimit = is_string($timeLimit) ? $this->getSeconds($timeLimit) : $timeLimit;

        return DateTime::now(Timezone::UTC)->getSeconds() <= ($model->created + $timeLimit);
    }

    public function located(object $model, AccessControl $accessControl): bool
    {
        if (! $model instanceof Located || $accessControl->user->seal === '') {
            return true;
        }

        return $model->seal === $accessControl->user->seal;
    }

    protected function getSeconds(string $timeString): int
    {
        preg_match('/^(\d+h)?(\d+m)?$/', $timeString, $matches);
        $hours = (int) ($matches[1] ?? 0);
        $minutes = (int) ($matches[2] ?? 0);

        return ($hours * 3600) + ($minutes * 60);
    }
}
