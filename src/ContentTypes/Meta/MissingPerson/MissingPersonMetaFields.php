<?php

declare(strict_types = 1);

namespace Thauritna\Core\ContentTypes\Meta\MissingPerson;

use DateTimeImmutable;


final class MissingPersonMetaFields
{
    private const ALLOWED_STATUSES = ['missing', 'found_alive', 'found_deceased', 'unknown'];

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

	public function sanitizeStatus(string $currentStatus): string
	{

	    if (!in_array($currentStatus, self::ALLOWED_STATUSES, true)){
			return '';
		}
		return $currentStatus;
	}
    public function register(): void
    {

        register_post_meta('missing_person', '_thauritna_birth_date', [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => [$this, 'sanitizeDate'],
            'auth_callback' => [$this, 'canEditMeta']
        ]);

        register_post_meta('missing_person', '_thauritna_missing_date', [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => [$this, 'sanitizeDate'],
            'auth_callback' => [$this, 'canEditMeta']
        ]);

        register_post_meta('missing_person', '_thauritna_last_seen_location', [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => [$this, 'canEditMeta']
        ]);

        register_post_meta('missing_person', '_thauritna_last_seen_details', [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => [$this, 'canEditMeta']
        ]);

        register_post_meta('missing_person', '_thauritna_physical_description', [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => [$this, 'canEditMeta']
        ]);

        register_post_meta('missing_person', '_thauritna_missing_status', [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => ['schema' =>
                [
                    'type' => 'string',
                    'default' => 'missing',
                    'enum' => self::ALLOWED_STATUSES],
                ],
            'sanitize_callback' => [$this, 'sanitizeStatus'],
            'auth_callback' => [$this, 'canEditMeta']
        ]);

        add_action('save_post_missing_person', [$this, 'setDefaultStatus']);
    }

    public function setDefaultStatus(int $postId): void
    {
        if(wp_is_post_autosave($postId)){
            return;
        }

        if(wp_is_post_revision($postId)){
            return;
        }

        if(get_post_status($postId) === 'auto-draft'){
            return;
        }

        if(!current_user_can('edit_post', $postId)){
            return;
        }

        if(!metadata_exists('post', $postId, '_thauritna_missing_status')){
            update_post_meta($postId, '_thauritna_missing_status', 'missing');
        }
    }
}
