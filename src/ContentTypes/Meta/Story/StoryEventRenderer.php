<?php


declare(strict_types = 1);

namespace Thauritna\Core\ContentTypes\Meta\Story;


final class StoryEventRenderer
{
	public function __construct(private StoryEventDisplay $storyEventDisplay)
	{

	}

	public function registerHooks(): void
	{
		add_filter('the_content', [$this, 'appendEventAttribution']);
	}

	public function appendEventAttribution(string $content): string
	{
		if(!in_the_loop() || !is_main_query()){
			return $content;
		}

		if(is_admin() || is_feed() || (defined('REST_REQUEST') && REST_REQUEST)){
			return $content;
		}

		if(is_singular('story')){
			$postId = get_the_ID();
			if(!$postId){
				return $content;
			}

			$eventData = $this->storyEventDisplay->displayEvent($postId);
			if(!empty($eventData)){

				return $content . '<div class="thauritna-story-event">' .esc_html($eventData).'</div>';
			}
		}
		return $content;
	}
}
