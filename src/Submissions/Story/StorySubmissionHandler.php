<?php

declare(strict_types = 1);


namespace Thauritna\Core\Submissions\Story;

use WP_Error;
use DateTimeImmutable;

final class StorySubmissionHandler
{
	public function submitStory(array $storyArgs): int | WP_Error
	{
		if (! is_user_logged_in()){
			return new WP_Error(
				'not_logged_in',
				'You must be logged in to submit a story'
			);
		}


		/** We check for the items we need to perserve */
		if(!isset($storyArgs['title'])){
			return new WP_Error('missing_title', 'Error: Missing Title');
		}
		if(!isset($storyArgs['content'])){
			return new WP_Error('missing_content', 'Error: Missing Content');
		}

		if(!is_string($storyArgs['title']) || !is_string($storyArgs['content'])){
			return new WP_Error('not_string_literals', 'Error: Either Title or Content are not string literals');
		}

		if(trim($storyArgs['title']) === '' || trim($storyArgs['content']) === '')
		{
			return new WP_Error('empty_args', 'Empty Content or Title');
		}

		$eventDate = $storyArgs['event_date'] ?? null;
		$eventLocation = $storyArgs['event_location'] ?? null;

		if(!is_string($eventDate) && $eventDate !== null){
			return new WP_Error('invalid_event_date', 'Error: Invalid Event Date');
		}

		if(!is_string($eventLocation) && $eventLocation !== null){
			return new WP_Error('invalid_event_location', 'Error: Invalid Event Location');
		}

		$displayAuthor = $storyArgs['display_author'] ?? false;
		if(!is_bool($displayAuthor)){
			return new WP_Error('invalid_display_author', 'Error: Invalid Display Author');
		}

		$title = sanitize_text_field($storyArgs['title']);
		$content = wp_kses_post($storyArgs['content']);
		$eventLocation = $eventLocation !== null ? sanitize_text_field($eventLocation) : null;

		if($eventDate !== null && $eventDate !== ''){
		    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $eventDate);
			$errors = DateTimeImmutable::getLastErrors();

			if(!$date || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) || $date->format('Y-m-d') !== $eventDate){
			    return new WP_Error('invalid_event_date', 'Event date must be a valid date in Y-m-d format');
			}
		}

		if(trim($title) === '' || trim($content) === '')
		{
			return new WP_Error('empty_args', 'Empty Content or Title');
		}

		$postData = [
			'post_type' => 'story',
			'post_title' => $title,
			'post_content' => $content,
			'post_status' => 'pending',
			'post_author' => get_current_user_id()
		];

		$postId = wp_insert_post($postData, true);
		if($postId instanceof WP_Error){
			return $postId;
		}

		if ($eventDate !== null && $eventDate !== ''){
			update_post_meta(
			$postId,
			'_thauritna_event_date',
			$eventDate
			);
		}

		if ($eventLocation !== null && $eventLocation !== ''){
			update_post_meta(
				$postId,
				'_thauritna_event_location',
				$eventLocation
			);
		}

		update_post_meta($postId, '_thauritna_display_author', $displayAuthor);

		return $postId;
	}
}
