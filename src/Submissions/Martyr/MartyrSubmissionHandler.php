<?php

declare(strict_types = 1);

namespace Thauritna\Core\Submissions\Martyr;

use DateTimeImmutable;
use WP_Error;

final class MartyrSubmissionHandler
{
    public function submitMartyr(array $martyrArgs): int | WP_Error
    {
        if (! is_user_logged_in()) {
            return new WP_Error(
                'not_logged_in',
                'You must be logged in to submit a martyr.'
            );
        }

        // Validate the required name.
        $name = $martyrArgs['name'] ?? null;

        if (! is_string($name) || trim($name) === '') {
            return new WP_Error(
                'missing_name',
                'A martyr name is required.'
            );
        }

        $name = sanitize_text_field($name);

        if ($name === '') {
            return new WP_Error(
                'invalid_name',
                'Please provide a valid martyr name.'
            );
        }

        // Retrieve optional fields.
        $birthDate = $martyrArgs['birth_date'] ?? null;
        $deathDate = $martyrArgs['death_date'] ?? null;
        $birthPlace = $martyrArgs['birth_place'] ?? null;
        $deathPlace = $martyrArgs['death_place'] ?? null;
        $deathCircumstances = $martyrArgs['death_circumstances'] ?? null;

        // Validate optional field types.
        $optionalFields = [
            'birth_date' => $birthDate,
            'death_date' => $deathDate,
            'birth_place' => $birthPlace,
            'death_place' => $deathPlace,
            'death_circumstances' => $deathCircumstances,
        ];

        foreach ($optionalFields as $key => $value) {
            if ($value !== null && ! is_string($value)) {
                return new WP_Error(
                    'invalid_' . $key,
                    'Invalid value for ' . $key . '.'
                );
            }
        }

        // Validate optional dates.
        foreach ([
            'birth_date' => $birthDate,
            'death_date' => $deathDate,
        ] as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
            $errors = DateTimeImmutable::getLastErrors();

            if (
                ! $date ||
                (
                    $errors !== false &&
                    (
                        $errors['warning_count'] > 0 ||
                        $errors['error_count'] > 0
                    )
                ) ||
                $date->format('Y-m-d') !== $value
            ) {
                return new WP_Error(
                    'invalid_' . $key,
                    ucfirst(str_replace('_', ' ', $key)) .
                    ' must be a valid date in Y-m-d format.'
                );
            }
        }

        // Sanitize optional text fields.
        $birthPlace = $birthPlace !== null
            ? sanitize_text_field($birthPlace)
            : null;

        $deathPlace = $deathPlace !== null
            ? sanitize_text_field($deathPlace)
            : null;

        $deathCircumstances = $deathCircumstances !== null
            ? wp_kses_post($deathCircumstances)
            : null;

        // Create the pending martyr post.
        $postData = [
            'post_type' => 'martyr',
            'post_title' => $name,
            'post_status' => 'pending',
            'post_author' => get_current_user_id(),
        ];

        $postId = wp_insert_post($postData, true);

        if ($postId instanceof WP_Error) {
            return $postId;
        }

        // Save optional metadata.
        $metadata = [
            '_thauritna_birth_date' => $birthDate,
            '_thauritna_birth_place' => $birthPlace,
            '_thauritna_death_date' => $deathDate,
            '_thauritna_death_place' => $deathPlace,
            '_thauritna_death_circumstances' => $deathCircumstances,
        ];

        foreach ($metadata as $metaKey => $metaValue) {
            if ($metaValue !== null && $metaValue !== '') {
                update_post_meta($postId, $metaKey, $metaValue);
            }
        }

        return $postId;
    }
}
