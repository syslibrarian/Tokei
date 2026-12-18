<?php

declare(strict_types=1);

namespace Tokei\Component\Access;

use Attribute;

use function Tempest\Container\get;

#[Attribute(Attribute::TARGET_CLASS)]
final class PolicyPermission
{
    /**
     * @param class-string $className
     */
    public function __construct(
        protected(set) string $className,
    ) {}

    public function check(AccessControl $accessControl, string $context, ?object $model = null): bool
    {
        $policy = get($this->className);
        if (! $policy instanceof Policy) {
            throw new \InvalidArgumentException(
                sprintf(
                    'Policy class "%s" does not implement "%s", got "%s".',
                    $this->className,
                    Policy::class,
                    get_debug_type($policy),
                ),
            );
        }

        return $policy->check($accessControl, $context, $model);
    }
}
