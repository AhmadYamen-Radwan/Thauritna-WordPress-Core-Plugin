<?php

declare(strict_types = 1);

namespace Thauritna\Core\Submissions\User;

use DateTimeImmutable;
use WP_Error;

final class UserSubmissionEditor
{
    public function sanitizeEventDate(string $value): string
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();

        if (
            !$date ||
            ($errors !== false && (
                $errors['warning_count'] > 0 ||
                $errors['error_count'] > 0
            )) ||
            $date->format('Y-m-d') !== $value
        ) {
            return '';
        }

        return $date->format('Y-m-d');
    }

    public function updatePost(int $postId, array $data): int | WP_Error
    {
        if (!is_user_logged_in()) {
            return new WP_Error(
                'invalid_authentication',
                __('You must be logged in.', 'thauritna-core')
            );
        }

        $post = get_post($postId);

        if (!$post instanceof \WP_Post) {
            return new WP_Error(
                'invalid_post',
                __('The requested post does not exist.', 'thauritna-core')
            );
        }

        if ((int) $post->post_author !== get_current_user_id()) {
            return new WP_Error(
                'unmatched_author',
                __('You cannot edit this submission.', 'thauritna-core')
            );
        }

        if ($post->post_status !== 'draft') {
            return new WP_Error(
                'post_not_draft',
                __('Only draft submissions can be edited.', 'thauritna-core')
            );
        }

        $allowedTypes = ['story', 'martyr', 'missing_person'];

        if (!in_array($post->post_type, $allowedTypes, true)) {
            return new WP_Error(
                'invalid_post_type',
                __('This post type is not allowed.', 'thauritna-core')
            );
        }

        $title = $data['title'] ?? '';
        $content = $data['content'] ?? '';

        if (!is_string($title) || !is_string($content)) {
            return new WP_Error(
                'invalid_submission_data',
                __('Invalid submission data.', 'thauritna-core')
            );
        }

        $title = sanitize_text_field($title);
        $content = wp_kses_post($content);

        if (trim($title) === '') {
            return new WP_Error(
                'empty_title',
                __('The title is required.', 'thauritna-core')
            );
        }

        $metadata = [];

        switch ($post->post_type) {
            case 'story':
                $eventDate = $data['event_date'] ?? '';
                $eventLocation = $data['event_location'] ?? '';
                $displayAuthor = $data['display_author'] ?? '';

                if (!is_string($eventDate)) {
                    return new WP_Error(
                        'invalid_event_date',
                        __('Invalid event date.', 'thauritna-core')
                    );
                }

                if (!is_string($eventLocation)) {
                    return new WP_Error(
                        'invalid_event_location',
                        __('Invalid event location.', 'thauritna-core')
                    );
                }

                $eventDate = $this->sanitizeEventDate($eventDate);

                if ($eventDate === '') {
                    return new WP_Error(
                        'invalid_event_date',
                        __('The event date is invalid.', 'thauritna-core')
                    );
                }

                if (
                    !is_string($displayAuthor) ||
                    !in_array($displayAuthor, ['0', '1'], true)
                ) {
                    return new WP_Error(
                        'invalid_display_author',
                        __('Invalid display author value.', 'thauritna-core')
                    );
                }

                $metadata = [
                    '_thauritna_event_date' => $eventDate,
                    '_thauritna_event_location' => sanitize_text_field($eventLocation),
                    '_thauritna_display_author' => $displayAuthor,
                ];

                break;

            case 'martyr':
                $birthDate = $data['birth_date'] ?? '';
                $deathDate = $data['death_date'] ?? '';
                $birthPlace = $data['birth_place'] ?? '';
                $deathPlace = $data['death_place'] ?? '';
                $deathCircumstances = $data['death_circumstances'] ?? '';

                if(!is_string($birthDate)){
                    return new WP_Error('invalid_birth_date', __('Error: Invalid Birth Date', 'thauritna-core'));
                }

                if(!is_string($deathDate)){
                    return new WP_Error('invalid_death_date', __('Error: Invalid Death Date', 'thauritna-core'));
                }

                if(!is_string($birthPlace)){
                    return new WP_Error('invalid_birth_place', __('Error: Invalid Birth Place', 'thauritna-core'));
                }

                if(!is_string($deathPlace)){
                    return new WP_Error('invalid_death_place', __('Error: Invalid Death Place', 'thauritna-core'));
                }

                if(!is_string($deathCircumstances)){
                    return new WP_Error('invalid_death_circumstances', __('Error: Invalid Death Cicumstances', 'thauritna-core'));
                }

                $birthDate = $this->sanitizeEventDate($birthDate);
                if($birthDate === ''){
                    return new WP_Error('empty_birth_date', __('Error: Empty Birth date', 'thauritna-core'));
                }

                $deathDate = $this->sanitizeEventDate($deathDate);
                if($deathDate === ''){
                    return new WP_Error('empty_death_date', __('Error: Empty Death date', 'thauritna-core'));
                }


                if($birthDate > $deathDate){
                    return new WP_Error('invalid_death_birth', __('Error: Death date must be greater than birth date', 'thauritna-core'));
                }
                $metadata = [
                    '_thauritna_birth_date' => $birthDate,
                    '_thauritna_birth_place' => sanitize_text_field($birthPlace),
                    '_thauritna_death_place' => sanitize_text_field($deathPlace),
                    '_thauritna_death_date' => $deathDate,
                    '_thauritna_death_circumstances' => wp_kses_post($deathCircumstances)
                ];
                break;

            case 'missing_person':
                $missingDate = $data['missing_date'] ?? '';
                $birthDate = $data['birth_date'] ?? '';

                $lastSeenLocation = $data['last_seen_location'] ?? '';
                $lastSeenDetails = $data['last_seen_details'] ?? '';
                $physicalDescription = $data['physical_description'] ?? '';
                $missingStatus = $data['missing_status'] ?? '';


                if(!is_string($missingDate)){
                    return new WP_Error('invalid_missing_date', __('Error: Invalid Missing Date', 'thauritna-core'));
                }

                if(!is_string($birthDate)){
                    return new WP_Error('', __('', 'thauritna-core'));
                }

                if(!is_string($lastSeenDetails)){
                    return new WP_Error('', __('', 'thauritna-core'));
                }

                if(!is_string($lastSeenLocation)){
                    return new WP_Error('', __('', 'thauritna-core'));
                }

                if(!is_string($physicalDescription)){
                    return new WP_Error('', __('', 'thauritna-core'));
                }

                if(!is_string($missingStatus)){
                    return new WP_Error('', __('', 'thauritna-core'));
                }

                $missingDate = $this->sanitizeEventDate($missingDate);
                $birthDate = $this->sanitizeEventDate($birthDate);

                if($missingDate === ''){
                    return new WP_Error('', __('', 'thauritna-core'));
                }

                if($birthDate === ''){
                    return new WP_Error('', __('', 'thauritna-core'));
                }

                $metadata = [
                    '_thauritna_birth_date' => $birthDate,
                    '_thauritna_missing_date' => $missingDate,
                    '_thauritna_last_seen_details' => sanitize_text_field($lastSeenDetails),
                    '_thauritna_physical_description' => sanitize_text_field($physicalDescription),
                    '_thauritna_last_seen_location' => sanitize_text_field($lastSeenLocation),
                    '_thauritna_missing_status' =>
                ];

                break;
        }

        $result = wp_update_post([
            'ID' => $postId,
            'post_title' => $title,
            'post_content' => $content,
            'post_status' => 'pending',
        ], true);

        if (is_wp_error($result)) {
            return $result;
        }

        foreach ($metadata as $metaKey => $metaValue) {
            update_post_meta($postId, $metaKey, $metaValue);
        }

        return $result;
    }
}
