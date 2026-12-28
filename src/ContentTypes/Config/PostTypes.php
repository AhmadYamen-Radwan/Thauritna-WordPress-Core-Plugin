<?php

declare(strict_types = 1);

namespace Thauritna\Core\ContentTypes\Config;


final class PostTypes
{
	public function getAll(): array
	{
		$sharedConfigs = ['has_archive' => true,
					'public' => true,
					'show_in_rest' => true,
					'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields']];

		$configs = [
				'story' => [
					...$sharedConfigs,
					'labels' => ['name' => 'Stories',
								 'singular_name' => 'Story',
								 'new_item' => 'New Story',
								 'add_new_item' => 'Add New Story',
								 'edit_item' => 'Edit Story',
								 'view_item' => 'View Story',
								 'search_items' => 'Search Stories',
								 'not_found' => 'No stories found',
								 'not_found_in_trash' => 'No stories found in trash',
								 'all_items' => 'All Stories'],
					'rewrite' => ['slug' => 'stories'],
					'capability_type' => ['story', 'stories'],
					'capabilities' => ['create_posts' => 'edit_stories'],
					'map_meta_cap' => true

				],
				'martyr' => [
					...$sharedConfigs,
					'labels' => ['name' => 'Martyrs',
								 'singular_name' => 'Martyr',
								 'new_item' => 'New Martyr',
								 'add_new_item' => 'Add New Martyr',
								 'edit_item' => 'Edit Martyr',
								 'view_item' => 'View Martyr',
								 'search_items' => 'Search Martyrs',
								 'not_found' => 'No martyrs found',
								 'not_found_in_trash' => 'No martyrs found in trash',
								 'all_items' => 'All Martyrs'],
					'rewrite' => ['slug' => 'martyrs'],
					'capability_type' => ['martyr', 'martyrs'],
					'capabilities' => ['create_posts' => 'edit_martyrs'],
					'map_meta_cap' => true
				],
				'missing_person' => [
					...$sharedConfigs,
					'labels' => ['name' => 'Missing People',
								 'singular_name' => 'Missing Person',
								 'new_item' => 'New Missing Person',
								 'add_new_item' => 'Add New Missing Person',
								 'edit_item' => 'Edit Missing Person',
								 'view_item' => 'View Missing Person',
								 'search_items' => 'Search Missing People',
								 'not_found' => 'No missing people found',
								 'not_found_in_trash' => 'No missing people found in trash',
								 'all_items' => 'All Missing People'],
					'rewrite' => ['slug' => 'missing-persons'],
					'capability_type' => ['missing_person', 'missing_people'],
					'capabilities' => ['create_posts' => 'edit_missing_people'],
					'map_meta_cap' => true
				]];
		return $configs;
	}
}
