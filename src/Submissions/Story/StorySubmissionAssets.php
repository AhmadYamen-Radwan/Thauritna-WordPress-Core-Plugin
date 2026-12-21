<?php

declare(strict_types = 1);

namespace Thauritna\Core\Submissions\Story;

final class StorySubmissionAssets
{
    public function registerHooks(): void
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueue']);
    }

    public function enqueue(): void
    {
        wp_enqueue_style(
            'thauritna-story-submission',
            plugins_url('assets/css/story-submission.css', THAURITNA_CORE_FILE),
            [],
            THAURITNA_CORE_VERSION
        );

        wp_enqueue_script(
            'thauritna-story-submission',
            plugins_url('assets/js/story-submission.js', THAURITNA_CORE_FILE),
            [],
            THAURITNA_CORE_VERSION,
            true
        );
    }
}
