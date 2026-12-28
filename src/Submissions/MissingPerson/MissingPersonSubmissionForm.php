<?php

declare(strict_types=1);

namespace Thauritna\Core\Submissions\MissingPerson;

final class MissingPersonSubmissionForm
{
    public function render(): string
    {
        if (!is_user_logged_in()) {
            return '<p class="thauritna-login-required">You must be logged in to submit a missing person.</p>';
        }

        $status = isset($_GET['status'])
            ? sanitize_key(wp_unslash($_GET['status']))
            : '';

        $html = '<div class="thauritna-missing-person-submission">';

        if ($status === 'success') {
            $html .= '<div class="thauritna-missing-person-submission-status thauritna-success" role="status">';
            $html .= '<p>Your missing person submission has been received and is awaiting moderator approval.</p>';
            $html .= '</div>';
        } elseif ($status === 'error') {
            $html .= '<div class="thauritna-missing-person-submission-status thauritna-error" role="alert">';
            $html .= '<p>Your submission could not be completed. Please check your information and try again.</p>';
            $html .= '</div>';
        }

        $html .= '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="thauritna-missing-person-form">';

        $html .= '<input type="hidden" name="action" value="thauritna_submit_missing_person">';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="person_name">Person\'s Full Name</label>';
        $html .= '<input type="text" id="person_name" name="person_name" required>';
        $html .= '</div>';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="birth_date">Date of Birth</label>';
        $html .= '<input type="date" id="birth_date" name="birth_date">';
        $html .= '</div>';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="missing_date">Date Last Known Missing</label>';
        $html .= '<input type="date" id="missing_date" name="missing_date">';
        $html .= '</div>';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="last_seen_location">Last Known Location</label>';
        $html .= '<input type="text" id="last_seen_location" name="last_seen_location">';
        $html .= '</div>';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="last_seen_details">Details About the Disappearance</label>';
        $html .= '<textarea id="last_seen_details" name="last_seen_details" rows="5"></textarea>';
        $html .= '</div>';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="physical_description">Physical Description</label>';
        $html .= '<textarea id="physical_description" name="physical_description" rows="4"></textarea>';
        $html .= '</div>';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="missing_status">Current Status</label>';
        $html .= '<select id="missing_status" name="missing_status">';
        $html .= '<option value="missing">Missing</option>';
        $html .= '<option value="found_alive">Found Alive</option>';
        $html .= '<option value="found_deceased">Found Deceased</option>';
        $html .= '<option value="unknown">Unknown</option>';
        $html .= '</select>';
        $html .= '</div>';

        $html .= wp_nonce_field(
            'submit_missing_person',
            'thauritna_missing_person_nonce',
            false,
            false
        );

        $html .= '<button type="submit" class="thauritna-submit-button">';
        $html .= 'Submit Missing Person';
        $html .= '</button>';

        $html .= '</form>';
        $html .= '</div>';

        return $html;
    }
}
