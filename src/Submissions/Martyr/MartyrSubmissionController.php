<?php

declare(strict_types = 1);

namespace Thauritna\Core\Submissions\Martyr;

use WP_Error;

final class MartyrSubmissionController
{
    public function __construct(
        private MartyrSubmissionHandler $martyrSubmissionHandler
    ) {}

    public function handleSubmission(): void
    {
        if (
            ! isset($_SERVER['REQUEST_METHOD']) ||
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            wp_die('Invalid request method.');
        }

        if (! is_user_logged_in()) {
            wp_die('You must be logged in to submit a martyr.');
        }

        check_admin_referer(
            'submit_martyr',
            'thauritna_martyr_nonce'
        );

        $martyrArgs = [
            'name' => isset($_POST['martyr_name'])
                ? wp_unslash($_POST['martyr_name'])
                : null,

            'birth_date' => isset($_POST['birth_date'])
                ? wp_unslash($_POST['birth_date'])
                : null,

            'birth_place' => isset($_POST['birth_place'])
                ? wp_unslash($_POST['birth_place'])
                : null,

            'death_date' => isset($_POST['death_date'])
                ? wp_unslash($_POST['death_date'])
                : null,

            'death_place' => isset($_POST['death_place'])
                ? wp_unslash($_POST['death_place'])
                : null,

            'death_circumstances' => isset($_POST['death_circumstances'])
                ? wp_unslash($_POST['death_circumstances'])
                : null,
        ];

        $result = $this->martyrSubmissionHandler->submitMartyr($martyrArgs);

        $status = $result instanceof WP_Error
            ? 'error'
            : 'success';

        $referer = wp_get_referer();

        $redirectUrl = $referer
            ? add_query_arg('status', $status, $referer)
            : home_url('/');

        wp_safe_redirect($redirectUrl);
        exit;
    }

    public function registerHooks(): void
    {
        add_action(
            'admin_post_thauritna_submit_martyr',
            [$this, 'handleSubmission']
        );
    }
}
