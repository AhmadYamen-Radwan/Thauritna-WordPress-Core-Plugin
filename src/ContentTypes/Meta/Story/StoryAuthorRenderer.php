<?php

declare(strict_types = 1);


namespace Thauritna\Core\ContentTypes\Meta\Story;

final class StoryAuthorRenderer
{
	public function __construct(private StoryAuthorDisplay $storyAuthorDisplay)
	{

	}
	public function registerHooks(): void
	{
		add_filter('the_content', [$this, 'appendAuthorAttribution']);
	}

	public function appendAuthorAttribution(string $content): string
	{
		if (!in_the_loop() || !is_main_query()){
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
			$authorName = $this->storyAuthorDisplay->displayAuthorName($postId);

			return $content . '<p class="thauritna-story-author">By ' . esc_html($authorName) . '</p>';
		}

		return $content;
	}
}
