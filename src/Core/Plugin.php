<?php

declare(strict_types = 1);

namespace Thauritna\Core\Core;

use Thauritna\Core\ContentTypes\CustomPostTypes;
use Thauritna\Core\ContentTypes\Config\PostTypes;
use Thauritna\Core\Submissions\StorySubmissionController;
use Thauritna\Core\Submissions\StorySubmissionAssets;
use Thauritna\Core\Submissions\StorySubmissionShortcode;
use Thauritna\Core\ContentTypes\Meta\StoryMetaFields;
use Thauritna\Core\ContentTypes\Meta\StoryAuthorRenderer;
use Thauritna\Core\ContentTypes\Meta\StoryEventRenderer;
use Thauritna\Core\ContentTypes\Meta\StoryEditorAssets;

final class Plugin
{

	public function __construct(private CustomPostTypes $customPostTypes,
	    private PostTypes $postTypeConfig,
		private StorySubmissionController $submissionController,
		private StorySubmissionAssets $storySubmissionAssets,
		private StorySubmissionShortcode $submissionShortcode,
		private StoryMetaFields $storyMetaFields,
		private StoryAuthorRenderer $storyAuthorRenderer,
		private StoryEventRenderer $storyEventRenderer,
		private StoryEditorAssets $storyEditorAssets) {}

	/**
	 * Register WordPress hooks.
	 */
	public function registerHook(): void
	{
		add_action(
			'plugins_loaded',
			[$this, 'loadTextDomain']
		);

		add_action('init', function (): void {
			$this->customPostTypes->registerPostTypes($this->postTypeConfig->getAll());
			$this->storyMetaFields->register();
		});

		$this->submissionController->registerHooks();
		$this->storySubmissionAssets->registerHooks();
		$this->submissionShortcode->registerHooks();
		$this->storyAuthorRenderer->registerHooks();
		$this->storyEventRenderer->registerHooks();
		$this->storyEditorAssets->registerHooks();

	}

	/**
	 * Load plugin translations
	 */
	public function loadTextDomain(): void
	{
		load_plugin_textDomain(
			'thauritna-core',
			false,
			dirname(plugin_basename(THAURITNA_CORE_FILE)) . '/languages'
		);
	}

	/**
	 * Handle plugin activation
	 */
	public static function activate(): void
	{
		add_option(
			'thauritna_core_version',
			THAURITNA_CORE_VERSION
		);
	}
}
