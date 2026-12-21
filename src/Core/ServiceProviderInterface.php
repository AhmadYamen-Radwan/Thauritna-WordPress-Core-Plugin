<?php

declare(strict_types = 1);

namespace Thauritna\Core\Core;

interface ServiceProviderInterface
{
    public function register(): void;
}
