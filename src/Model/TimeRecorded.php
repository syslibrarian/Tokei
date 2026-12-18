<?php

declare(strict_types=1);

namespace Tokei\Model;

interface TimeRecorded
{
    public int $created { get; }
    public ?int $modified { get; }
}
