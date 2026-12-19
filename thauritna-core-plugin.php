<?php

/**
 * Plugin Name: Thauritna Core
 * Description: Core functionality for the Thauritna platform.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.4
 * Author: Thauritna
 * Text Domain: thauritna-core
 */

declare(strict_types = 1);

if (!defined('ABSPATH')){
	exit;
}


/**
 * Plugin constants.
 */
define('THAURITNA_CORE_VERSION', '1.0.0');
define('THAURITNA_CORE_FILE', __FILE__);
define('THAURITNA_CORE_PATH', plugin_dir_path(__FILE__));


/**
 * Load Composer autoload
 */

require_once THAURITNA_CORE_PATH . 'vendor/autoload.php';

/**
 * Initialize the plugin
 */

$customPostTypes = new \Thauritna\Core\ContentTypes\CustomPostTypes();
$postTypeConfig = new \Thauritna\Core\ContentTypes\Config\PostTypes();
$submissionHandler = new \Thauritna\Core\Submissions\SubmissionHandler();
$submissionController = new \Thauritna\Core\Submissions\StorySubmissionController($submissionHandler);
$storySubmissionAssets = new \Thauritna\Core\Submissions\StorySubmissionAssets();
$storySubmissionForm = new \Thauritna\Core\Submissions\StorySubmissionForm();
$storySubmissionShortcode = new \Thauritna\Core\Submissions\StorySubmissionShortcode($storySubmissionForm);

$storyMetaFields = new \Thauritna\Core\ContentTypes\Meta\StoryMetaFields();
$storyAuthorDisplay = new \Thauritna\Core\ContentTypes\Meta\StoryAuthorDisplay();
$storyAuthorRenderer = new \Thauritna\Core\ContentTypes\Meta\StoryAuthorRenderer($storyAuthorDisplay);

$storyEventDisplay = new \Thauritna\Core\ContentTypes\Meta\StoryEventDisplay();
$storyEventRenderer = new \Thauritna\Core\ContentTypes\Meta\StoryEventRenderer($storyEventDisplay);
$storyEditorAssets = new \Thauritna\Core\ContentTypes\Meta\StoryEditorAssets();

$plugin = new \Thauritna\Core\Core\Plugin($customPostTypes, $postTypeConfig, $submissionController, $storySubmissionAssets, $storySubmissionShortcode,
	$storyMetaFields, $storyAuthorRenderer, $storyEventRenderer, $storyEditorAssets);

$plugin->registerHook();

/**
 * Register Lifecycle hooks.
 */

register_activation_hook(
	__FILE__,
	[\Thauritna\Core\Core\Plugin::class, 'activate']
);
