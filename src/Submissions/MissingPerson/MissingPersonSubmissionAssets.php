<?php

declare(strict_types=1);

namespace Thauritna\Core\Submissions\MissingPerson;

final class MissingPersonSubmissionAssets
{
    public function registerHooks(): void
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueue']);
    }

    public function enqueue(): void
    {
        wp_enqueue_style(
            'thauritna-missing-person-submission',
            plugins_url(
                'assets/css/missing-person-submission.css',
                THAURITNA_CORE_FILE
            ),
            [],
            THAURITNA_CORE_VERSION
        );
    }
}
