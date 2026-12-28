<?php

declare(strict_types=1);

namespace Thauritna\Core\Submissions\MissingPerson;

final class MissingPersonSubmissionController
{
    public function __construct(
        private MissingPersonSubmissionHandler $submissionHandler
    ) {}

    public function getPostString(string $key): ?string
    {
        if(!isset($_POST[$key]) || !is_string($_POST[$key])){
            return null;
        }
        return wp_unslash($_POST[$key]);
    }
    public function registerHooks(): void
    {
        add_action(
            'admin_post_thauritna_submit_missing_person',
            [$this, 'handleSubmission']
        );
    }

    public function handleSubmission(): void
    {
        if (
            !isset($_SERVER['REQUEST_METHOD'])
            || $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            wp_die('Invalid request method.');
        }

        if (!is_user_logged_in()) {
            wp_die('You must be logged in to submit this form.');
        }

        check_admin_referer(
            'submit_missing_person',
            'thauritna_missing_person_nonce'
        );

        $personArgs = [
            'name' => $this->getPostString('person_name'),

            'birth_date' => $this->getPostString('birth_date') ?? '',

            'missing_date' => $this->getPostString('missing_date') ?? '',

            'last_seen_location' => isset($_POST['last_seen_location'])
                ? wp_unslash($_POST['last_seen_location'])
                : '',

            'last_seen_details' => isset($_POST['last_seen_details'])
                ? wp_unslash($_POST['last_seen_details'])
                : '',

            'physical_description' => isset($_POST['physical_description'])
                ? wp_unslash($_POST['physical_description'])
                : '',

            'missing_status' => isset($_POST['missing_status'])
                ? wp_unslash($_POST['missing_status'])
                : 'missing',
        ];

        $result = $this->submissionHandler->submitMissingPerson($personArgs);

        $status = is_wp_error($result) ? 'error' : 'success';

        $referer = wp_get_referer();

        if (!$referer) {
            $referer = home_url('/');
        }

        $redirectUrl = add_query_arg('status', $status, $referer);

        wp_safe_redirect($redirectUrl);
        exit;
    }
}
