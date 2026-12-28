<?php

declare(strict_types=1);

namespace Thauritna\Core\Submissions\Martyr;

final class MartyrSubmissionForm
{
    public function render(): string
    {
        if (!is_user_logged_in()) {
            return '<p class="thauritna-login-required">You must be logged in to submit a martyr memorial.</p>';
        }

        $status = isset($_GET['status'])
            ? sanitize_key(wp_unslash($_GET['status']))
            : '';

        $html = '<div class="thauritna-martyr-submission">';

        if ($status === 'success') {
            $html .= '<div class="thauritna-martyr-submission-status thauritna-success" role="status">';
            $html .= '<p>Your martyr memorial submission has been received and is awaiting moderator review.</p>';
            $html .= '</div>';
        } elseif ($status === 'error') {
            $html .= '<div class="thauritna-martyr-submission-status thauritna-error" role="alert">';
            $html .= '<p>We could not process your submission. Please review the information and try again.</p>';
            $html .= '</div>';
        }

        $html .= '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="thauritna-martyr-submission-form">';

        $html .= '<input type="hidden" name="action" value="thauritna_submit_martyr">';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="martyr_name">Full Name of the Martyr</label>';
        $html .= '<input type="text" id="martyr_name" name="martyr_name" required>';
        $html .= '</div>';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="birth_date">Date of Birth</label>';
        $html .= '<input type="date" id="birth_date" name="birth_date">';
        $html .= '</div>';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="birth_place">Place of Birth</label>';
        $html .= '<input type="text" id="birth_place" name="birth_place">';
        $html .= '</div>';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="death_date">Date of Martyrdom</label>';
        $html .= '<input type="date" id="death_date" name="death_date">';
        $html .= '</div>';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="death_place">Place of Martyrdom</label>';
        $html .= '<input type="text" id="death_place" name="death_place">';
        $html .= '</div>';

        $html .= '<div class="thauritna-form-field">';
        $html .= '<label for="death_circumstances">Circumstances of Martyrdom</label>';
        $html .= '<textarea id="death_circumstances" name="death_circumstances" rows="5"></textarea>';
        $html .= '</div>';

        $html .= wp_nonce_field(
            'submit_martyr',
            'thauritna_martyr_nonce',
            false,
            false
        );

        $html .= '<button type="submit" class="thauritna-submit-button">';
        $html .= 'Submit Memorial Record';
        $html .= '</button>';

        $html .= '</form>';
        $html .= '</div>';

        return $html;
    }
}
