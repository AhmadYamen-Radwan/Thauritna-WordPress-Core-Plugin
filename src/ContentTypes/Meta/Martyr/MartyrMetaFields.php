<?php

declare(strict_types = 1);

namespace Thauritna\Core\ContentTypes\Meta\Martyr;

use DateTimeImmutable;

final class MartyrMetaFields
{
    public function sanitizeDate(string $value): string{
		$date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

		$errors = DateTimeImmutable::getLastErrors();

		if (!$date || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) || $date->format('Y-m-d') !== $value)
		{
			return '';
		}
		return $date->format('Y-m-d');
	}

	public function canEditMeta(bool $allowed, string $metaKey, int $postId): bool
	{
	    return current_user_can('edit_post', $postId);
	}

    public function register(): void
    {
        register_post_meta('martyr', '_thauritna_birth_date', [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => [$this, 'sanitizeDate'],
            'auth_callback' => [$this, 'canEditMeta']

        ]);

        register_post_meta('martyr', '_thauritna_death_date', [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => [$this, 'sanitizeDate'],
            'auth_callback' => [$this, 'canEditMeta']

        ]);

        register_post_meta('martyr', '_thauritna_birth_place', [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => [$this, 'canEditMeta']

        ]);

        register_post_meta('martyr', '_thauritna_death_place', [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => [$this, 'canEditMeta']

        ]);

        register_post_meta('martyr', '_thauritna_death_circumstances', [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => [$this, 'canEditMeta']

        ]);


    }
}
