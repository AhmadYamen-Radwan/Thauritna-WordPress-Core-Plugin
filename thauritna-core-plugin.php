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

$storySubmissionHandler = new \Thauritna\Core\Submissions\Story\StorySubmissionHandler();
$storySubmissionController = new \Thauritna\Core\Submissions\Story\StorySubmissionController($storySubmissionHandler);
$storySubmissionAssets = new \Thauritna\Core\Submissions\Story\StorySubmissionAssets();
$storySubmissionForm = new \Thauritna\Core\Submissions\Story\StorySubmissionForm();
$storySubmissionShortcode = new \Thauritna\Core\Submissions\Story\StorySubmissionShortcode($storySubmissionForm);

$storyMetaFields = new \Thauritna\Core\ContentTypes\Meta\Story\StoryMetaFields();
$storyAuthorDisplay = new \Thauritna\Core\ContentTypes\Meta\Story\StoryAuthorDisplay();
$storyAuthorRenderer = new \Thauritna\Core\ContentTypes\Meta\Story\StoryAuthorRenderer($storyAuthorDisplay);

$storyEventDisplay = new \Thauritna\Core\ContentTypes\Meta\Story\StoryEventDisplay();
$storyEventRenderer = new \Thauritna\Core\ContentTypes\Meta\Story\StoryEventRenderer($storyEventDisplay);
$storyEditorAssets = new \Thauritna\Core\ContentTypes\Meta\Story\StoryEditorAssets();

$martyrMetaFields = new \Thauritna\Core\ContentTypes\Meta\Martyr\MartyrMetaFields();
$missingPersonMetaFields = new \Thauritna\Core\ContentTypes\Meta\MissingPerson\MissingPersonMetaFields();

$frontendServiceProvider = new \Thauritna\Core\Providers\FrontendServiceProvider($storyAuthorRenderer,
                                                                                 $storyEventRenderer);

$submissionsServiceProvider = new \Thauritna\Core\Providers\SubmissionsServiceProvider($storySubmissionController,
                                                                                       $storySubmissionAssets,
                                                                                       $storySubmissionShortcode);

$contentTypesServiceProvider = new \Thauritna\Core\Providers\ContentTypesServiceProvider($customPostTypes,
                                                                                         $postTypeConfig,
                                                                                         $storyMetaFields,
                                                                                         $storyEditorAssets,
                                                                                         $martyrMetaFields,
                                                                                         $missingPersonMetaFields);

$plugin = new \Thauritna\Core\Core\Plugin([$contentTypesServiceProvider,
                                           $frontendServiceProvider,
                                           $submissionsServiceProvider,

                                          ]);


$plugin->registerHook();

/**
 * Register Lifecycle hooks.
 */

register_activation_hook(
	__FILE__,
	[\Thauritna\Core\Core\Plugin::class, 'activate']
);
