<?php

declare(strict_types=1);

namespace Thauritna\Core\Submissions\Martyr;

final class MartyrSubmissionAssets
{
    public function registerHooks(): void
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueue']);
    }

    public function enqueue(): void
    {
        wp_enqueue_style(
            'thauritna-martyr-submission',
            plugins_url(
                'assets/css/martyr-submission.css',
                THAURITNA_CORE_FILE
            ),
            [],
            THAURITNA_CORE_VERSION
        );
    }
}
