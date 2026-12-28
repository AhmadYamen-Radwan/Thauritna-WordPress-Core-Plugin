<?php

declare(strict_types=1);

namespace Thauritna\Core\Submissions\MissingPerson;

use DateTimeImmutable;
use WP_Error;

final class MissingPersonSubmissionHandler
{
    private const ALLOWED_STATUSES = [
        'missing',
        'found_alive',
        'found_deceased',
        'unknown',
    ];

    public function submitMissingPerson(array $personArgs): int|WP_Error
    {
        if (!is_user_logged_in()) {
            return new WP_Error(
                'not_logged_in',
                'You must be logged in to submit a missing person.'
            );
        }

        $name = $personArgs['name'] ?? null;

        if (!is_string($name) || trim($name) === '') {
            return new WP_Error(
                'invalid_name',
                'The person\'s name is required.'
            );
        }

        $name = sanitize_text_field($name);

        $birthDate = $personArgs['birth_date'] ?? null;
        $missingDate = $personArgs['missing_date'] ?? null;
        $lastSeenLocation = $personArgs['last_seen_location'] ?? null;
        $lastSeenDetails = $personArgs['last_seen_details'] ?? null;
        $physicalDescription = $personArgs['physical_description'] ?? null;
        $status = $personArgs['missing_status'] ?? 'missing';

        $optionalFields = [
            'birth_date' => $birthDate,
            'missing_date' => $missingDate,
            'last_seen_location' => $lastSeenLocation,
            'last_seen_details' => $lastSeenDetails,
            'physical_description' => $physicalDescription,
            'missing_status' => $status,
        ];

        foreach ($optionalFields as $field => $value) {
            if (!is_string($value) && $value !== null) {
                return new WP_Error(
                    'invalid_' . $field,
                    'Invalid value supplied for ' . str_replace('_', ' ', $field) . '.'
                );
            }
        }

        foreach ([
            'birth_date' => $birthDate,
            'missing_date' => $missingDate,
        ] as $field => $date) {
            if ($date !== '' && !$this->isValidDate($date)) {
                return new WP_Error(
                    'invalid_' . $field,
                    'Please provide a valid date in YYYY-MM-DD format.'
                );
            }
        }

        $status = sanitize_key($status);

        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            return new WP_Error(
                'invalid_missing_status',
                'Please select a valid missing-person status.'
            );
        }

        $postData = [
            'post_type'   => 'missing_person',
            'post_title'  => $name,
            'post_status' => 'pending',
            'post_author' => get_current_user_id(),
        ];

        $postId = wp_insert_post($postData, true);

        if (is_wp_error($postId)) {
            return $postId;
        }

        $metadata = [
            '_thauritna_birth_date' => $birthDate,
            '_thauritna_missing_date' => $missingDate,
            '_thauritna_last_seen_location' => $lastSeenLocation,
            '_thauritna_last_seen_details' => $lastSeenDetails,
            '_thauritna_physical_description' => $physicalDescription,
            '_thauritna_missing_status' => $status,
        ];

        foreach ($metadata as $metaKey => $value) {
            if ($value === '' || $value === null) {
                continue;
            }

            $value = in_array($metaKey,
                                [
                                    '_thauritna_last_seen_details',
                                    '_thauritna_physical_description'
                                ],
                                true)  ? sanitize_textarea_field($value) : sanitize_text_field($value);

            update_post_meta($postId, $metaKey, $value);
        }

        return $postId;
    }

    private function isValidDate(string $date): bool
    {
        $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = DateTimeImmutable::getLastErrors();

        return $parsedDate !== false
            && ($errors === false || (
                $errors['warning_count'] === 0
                && $errors['error_count'] === 0
            ))
            && $parsedDate->format('Y-m-d') === $date;
    }
}
