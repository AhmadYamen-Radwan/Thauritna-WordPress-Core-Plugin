<?php

declare(strict_types = 1);

namespace Thauritna\Core\Providers;

use Thauritna\Core\Core\ServiceProviderInterface;
use Thauritna\Core\Submissions\Story\StorySubmissionController;
use Thauritna\Core\Submissions\Story\StorySubmissionAssets;
use Thauritna\Core\Submissions\Story\StorySubmissionShortcode;


final class SubmissionsServiceProvider implements ServiceProviderInterface
{
    public function __construct(
                                private StorySubmissionController $storySubmissionController,
                                private StorySubmissionAssets $storySubmissionAssets,
                                private StorySubmissionShortcode $storySubmissionShortcode)
    {

    }

    public function register(): void
    {
        $this->storySubmissionController->registerHooks();
		$this->storySubmissionAssets->registerHooks();
		$this->storySubmissionShortcode->registerHooks();
    }
}
