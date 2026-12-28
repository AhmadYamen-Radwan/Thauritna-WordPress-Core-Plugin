<?php

declare(strict_types = 1);

namespace Thauritna\Core\Providers;

use Thauritna\Core\Submissions\User\UserSubmissionsShortcode;
use Thauritna\Core\Core\ServiceProviderInterface;

final class SubmissionManagmentServiceProvider implements ServiceProviderInterface
{
    public function __construct(private UserSubmissionsShortcode $userSubmissionsShortcode)
    {

    }

    public function register(): void
    {
        $this->userSubmissionsShortcode->registerHooks();
    }
}
