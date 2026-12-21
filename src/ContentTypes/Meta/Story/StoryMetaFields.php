<?php

declare(strict_types = 1);

namespace Thauritna\Core\ContentTypes\Meta\Story;

use DateTimeImmutable;

final class StoryMetaFields
{

	public function sanitizeEventDate(string $value): string{
		$date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

		$errors = DateTimeImmutable::getLastErrors();

		if (!$date || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) || $date->format('Y-m-d') !== $value)
		{
			return '';
		}
		return $date->format('Y-m-d');
	}
	public function register(): void
	{
		register_post_meta('story', '_thauritna_event_date', [
			'type' => 'string',
			'single' => true,
			'show_in_rest' => true,
			'sanitize_callback' => [$this, 'sanitizeEventDate'],
			'auth_callback' => function ($allowed, $meta_key, $post_id
			): bool{
				return current_user_can('edit_post', $post_id);
			}
		]);

		register_post_meta('story', '_thauritna_event_location', [
			'type' => 'string',
			'single' => true,
			'show_in_rest' => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback' => function ($allowed, $meta_key, $post_id): bool{
				return current_user_can('edit_post', $post_id);
			}
		]);

		register_post_meta('story', '_thauritna_display_author', [
			'type' => 'boolean',
			'single' => true,
			'show_in_rest' => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
			'auth_callback' => function ($allowed, $meta_key, $post_id): bool{
				return current_user_can('edit_post', $post_id);
			}

		]);
	}
}
