<?php

declare(strict_types=1);

namespace Tokei\Component\Access;

interface Policy
{
    public function check(AccessControl $accessControl, string $context, ?object $model = null): bool;
}
