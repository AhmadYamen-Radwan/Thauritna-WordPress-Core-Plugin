<?php

declare(strict_types = 1);

namespace Thauritna\Core\Submissions\Story;


final class StorySubmissionShortcode
{
	public function __construct(private StorySubmissionForm $storySubmissionForm)
	{

	}

	public function registerHooks(): void
	{
		add_shortcode('thauritna_story_submission', [$this, 'render']);
	}

	public function render(): string
	{
		return $this->storySubmissionForm->render();
	}


}
