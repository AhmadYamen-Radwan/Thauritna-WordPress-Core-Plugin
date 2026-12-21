<?php

declare(strict_types = 1);

namespace Thauritna\Core\Submissions\Story;

use WP_Error;

final class StorySubmissionController
{
	public function __construct(private StorySubmissionHandler $storySubmissionHandler) {}
	public function handleSubmission(): void
	{
		if (! isset($_REQUEST['action']) || $_REQUEST['action'] !== 'thauritna_submit_story') {
		    return;
		}
		if(!isset($_SERVER['REQUEST_METHOD'])){
			exit;
		}

		if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
			exit;
		}

		check_admin_referer('submit_story', 'thauritna_story_nonce');

		$title = isset($_POST['title']) ? wp_unslash($_POST['title']) : null;
		$content = isset($_POST['content']) ? wp_unslash($_POST['content']) : null;
		$event_date = isset($_POST['event_date']) ? wp_unslash($_POST['event_date']) : null;
		$event_location = isset($_POST['event_location']) ? wp_unslash($_POST['event_location']) : null;

		if(!array_key_exists('display_author', $_POST)){
			$display_author = false;
		} else if ($_POST['display_author'] === '1'){
			$display_author = true;
		} else {
			exit;
		}
		if ($title === null || $content === null){
			exit;
		}

		if (!(is_string($title) && is_string($content)) || (!is_string($event_date) && $event_date !== null) ){
			exit;
		}

		if($event_location !== null && !is_string($event_location)){
			exit;
		}

		if($event_date === ''){
			$event_date = null;
		}

		if($event_location === ''){
			$event_location = null;
		}

		$result = $this->$storySubmissionHandler->submitStory(
				['title' => $title,
				 'content' => $content,
				 'event_date' => $event_date,
				 'event_location' => $event_location,
				 'display_author' => $display_author
				]);

		if($result instanceof WP_Error){
			$status = 'error';
		}
		else{
			$status = 'success';
		}

		$currentURL = wp_get_referer();

		if ($currentURL){
			$redirect_url = add_query_arg('status', $status, $currentURL);
			wp_safe_redirect($redirect_url);
			exit;
		} else{
			wp_safe_redirect(home_url('/'));
			exit;
		}

	}

	public function registerHooks(): void
	{
		add_action('admin_post_thauritna_submit_story', [$this, 'handleSubmission']);
	}
}
