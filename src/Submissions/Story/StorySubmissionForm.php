<?php

declare(strict_types = 1);

namespace Thauritna\Core\Submissions\Story;

final class StorySubmissionForm
{
	public function render(): string
	{
		$statusRedirecting = isset($_GET['status']) ? sanitize_key(wp_unslash($_GET['status'])) : null;

		if (! in_array($statusRedirecting, ['success', 'error'], true)){
			$html = '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">'
	        . '<input type="hidden" name="action" value="thauritna_submit_story">'
	        . '<label for="titleLb">Title:</label>'
	        . '<input type="text" id="titleLb" name="title" required>'
	        . '<label for="contentLb">Content:</label>'
	        . '<textarea name="content" id="contentLb" required></textarea>'
	        . '<label for="dateLb">Event Date: </label>'
	        . '<input type="date" id="dateLb" name="event_date">'
	        . '<label for="locationLb">Event Location: </label>'
	        . '<input type="text" id="locationLb" name="event_location">'
	        . '<input type="checkbox" id="displayAuthor" name="display_author" value="1">'
	        . '<label for="displayAuthor">Display my name publicly</label>'
	        . '<button type="submit">Submit</button>'
	        . wp_nonce_field('submit_story', 'thauritna_story_nonce', false, false)
	        . '</form>';
	        return $html;

		} else {
			if ($statusRedirecting === 'success'){
				$noticeRole = 'status';
				$message = 'Your story has been submitted successfully and is awaiting moderator approval.';
			} else {
				$noticeRole = 'alert';
				$message = 'Something went wrong. Your story could not be submitted. Please try again.';
			}

			$htmlMessage = '<div class = "thauritna-story-submission-status" role="'.esc_attr($noticeRole) . '">'
						  .'<p>'.esc_html($message).'</p>'
						  .'<button type="button" class="thauritna-notice-close">×</button>'
						  .'</div>';

			return $htmlMessage;
		}

	}

}
