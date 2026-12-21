<?php

declare(strict_types = 1);

namespace Thauritna\Core\ContentTypes\Meta\Story;



final class StoryAuthorDisplay
{
	public function displayAuthorName(int $postId): string
	{
		$fetchPost = get_post($postId);

		if (!$fetchPost){
			return 'Anonymous';
		}

		$postMetaField = get_post_meta($postId, '_thauritna_display_author', true);
		if($postMetaField === '1'){
			$authorName = get_the_author_meta('display_name', $fetchPost->post_author);
			if(empty($authorName)){
				return 'Anonymous';
			} else {
				return $authorName;
			}
		} else {
			return 'Anonymous';
		}


	}
}
