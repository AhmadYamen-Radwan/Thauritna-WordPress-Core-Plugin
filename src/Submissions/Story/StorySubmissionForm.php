<?php

declare(strict_types = 1);

namespace Thauritna\Core\Submissions\Story;

final class StorySubmissionForm
{
    public function render(): string
    {
        $statusRedirecting = isset($_GET['status'])
            ? sanitize_key(wp_unslash($_GET['status']))
            : null;

        if (! in_array($statusRedirecting, ['success', 'error'], true)) {

            $html = '<div class="thauritna-story-submission">'

            . '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="thauritna-story-submission-form">'

            . '<div class="thauritna-form-field">'
            . '<label for="titleLb">Story Title:</label>'
            . '<input type="text" id="titleLb" name="title" required>'
            . '</div>'

            . '<div class="thauritna-form-field">'
            . '<label for="contentLb">Tell Your Story:</label>'
            . '<textarea name="content" id="contentLb" required></textarea>'
            . '</div>'

            . '<div class="thauritna-form-field">'
            . '<label for="dateLb">Date of the Event:</label>'
            . '<input type="date" id="dateLb" name="event_date">'
            . '</div>'

            . '<div class="thauritna-form-field">'
            . '<label for="locationLb">Location of the Event:</label>'
            . '<input type="text" id="locationLb" name="event_location">'
            . '</div>'

            . '<div class="thauritna-form-field thauritna-checkbox-field">'
            . '<input type="checkbox" id="displayAuthor" name="display_author" value="1">'
            . '<label for="displayAuthor">Display my name publicly</label>'
            . '</div>'

            . '<button type="submit" class="thauritna-submit-button">Submit Story</button>'

            . wp_nonce_field('submit_story', 'thauritna_story_nonce', false, false)

            . '</form>'
            . '</div>';

            return $html;

        } else {

            if ($statusRedirecting === 'success') {
                $noticeRole = 'status';
                $message = 'Your story has been submitted successfully and is awaiting moderator approval.';
            } else {
                $noticeRole = 'alert';
                $message = 'Something went wrong. Your story could not be submitted. Please try again.';
            }

            $htmlMessage = '<div class="thauritna-story-submission-status" role="' . esc_attr($noticeRole) . '">'
                . '<p>' . esc_html($message) . '</p>'
                . '<button type="button" class="thauritna-notice-close">×</button>'
                . '</div>';

            return $htmlMessage;
        }
    }
}
