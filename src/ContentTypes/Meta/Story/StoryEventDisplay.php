<?php

declare(strict_types = 1);

namespace Thauritna\Core\ContentTypes\Meta\Story;


final class StoryEventDisplay
{
	public function displayEvent(int $postId): string
	{
		$fetchPost = get_post($postId);
		if(!$fetchPost){
			return '';
		}

		$eventDate = get_post_meta($postId, '_thauritna_event_date', true);
		$eventLocation = get_post_meta($postId, '_thauritna_event_location', true);

		$availableValues = array_filter([$eventDate, $eventLocation], fn($value) => !empty($value));
		return implode(', ', $availableValues);
	}
}
