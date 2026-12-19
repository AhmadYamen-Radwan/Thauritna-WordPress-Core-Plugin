<?php

declare(strict_types = 1);

namespace Thauritna\Core\ContentTypes\Meta;

use PHPUnit\Runner\TestRunHistory\TestRunnerExecutionAbortedSubscriber;

final class StoryEditorAssets
{
    public function registerHooks(): void
    {
        add_action('enqueue_block_editor_assets', [$this, 'enqueueAssets']);
    }

    public function enqueueAssets(): void
    {
        $assetFile = require THAURITNA_CORE_PATH . 'build/index.asset.php';
        $dependenciesAsset = array_key_exists('dependencies', $assetFile) ? $assetFile['dependencies'] : [];
        $versionAsset = array_key_exists('version', $assetFile) ? $assetFile['version'] : '';

        wp_enqueue_script('thauritna-story-editor', plugins_url('build/index.js', THAURITNA_CORE_FILE), $dependenciesAsset, $versionAsset, true);
    }
}
