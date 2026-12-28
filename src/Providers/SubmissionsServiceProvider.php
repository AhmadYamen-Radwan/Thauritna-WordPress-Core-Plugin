<?php

declare(strict_types = 1);

namespace Thauritna\Core\Providers;

use Thauritna\Core\Core\ServiceProviderInterface;

use Thauritna\Core\Submissions\Story\StorySubmissionController;
use Thauritna\Core\Submissions\Story\StorySubmissionAssets;
use Thauritna\Core\Submissions\Story\StorySubmissionShortcode;

use Thauritna\Core\Submissions\Martyr\MartyrSubmissionController;
use Thauritna\Core\Submissions\Martyr\MartyrSubmissionAssets;
use Thauritna\Core\Submissions\Martyr\MartyrSubmissionShortcode;

use Thauritna\Core\Submissions\MissingPerson\MissingPersonSubmissionHandler;
use Thauritna\Core\Submissions\MissingPerson\MissingPersonSubmissionController;
use Thauritna\Core\Submissions\MissingPerson\MissingPersonSubmissionForm;
use Thauritna\Core\Submissions\MissingPerson\MissingPersonSubmissionShortcode;
use Thauritna\Core\Submissions\MissingPerson\MissingPersonSubmissionAssets;

final class SubmissionsServiceProvider implements ServiceProviderInterface
{
    public function __construct(
                                private StorySubmissionController $storySubmissionController,
                                private StorySubmissionAssets $storySubmissionAssets,
                                private StorySubmissionShortcode $storySubmissionShortcode,
                                private MartyrSubmissionController $martyrSubmissionController,
                                private MartyrSubmissionAssets $martyrSubmissionAssets,
                                private MartyrSubmissionShortcode $martyrSubmissionShortcode,
                                private MissingPersonSubmissionController $missingPersonSubmissionController,
                                private MissingPersonSubmissionAssets $missingPersonSubmissionAssets,
                                private MissingPersonSubmissionShortcode $missingPersonSubmissionShortcode)
    {

    }

    public function register(): void
    {
        $this->storySubmissionController->registerHooks();
		$this->storySubmissionAssets->registerHooks();
		$this->storySubmissionShortcode->registerHooks();

		$this->martyrSubmissionController->registerHooks();
		$this->martyrSubmissionAssets->registerHooks();
		$this->martyrSubmissionShortcode->registerHooks();

		$this->missingPersonSubmissionController->registerHooks();
		$this->missingPersonSubmissionShortcode->registerHooks();
		$this->missingPersonSubmissionAssets->registerHooks();
    }
}
