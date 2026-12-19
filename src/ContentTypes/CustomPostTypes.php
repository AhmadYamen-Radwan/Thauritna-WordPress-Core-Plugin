<?php

declare(strict_types = 1);

namespace Thauritna\Core\ContentTypes;

use InvalidArgumentException;

final class CustomPostTypes implements CustomPostTypeRegistrarInterface
{
    public function registerPostTypes(array $post_types_args): void
    {
        if ($post_types_args === []) {
            throw new InvalidArgumentException('No Post Types Provided');
        }

        foreach ($post_types_args as $type => $args) {

            // Validate the post type slug.
            if (
                ! is_string($type) ||
                $type === '' ||
                strlen($type) > 20 ||
                preg_match('/^[a-z0-9_-]+$/', $type) !== 1
            ) {
                throw new InvalidArgumentException('Invalid Post Type Slug');
            }

            // Validate the post type arguments.
            if (! is_array($args) || $args === []) {
                throw new InvalidArgumentException('Invalid Post Type Arguments');
            }

            // Validate labels.
            if (
                ! isset($args['labels']) ||
                ! is_array($args['labels']) ||
                empty($args['labels']['name']) ||
                empty($args['labels']['singular_name'])
            ) {
                throw new InvalidArgumentException('Invalid Post Type Labels');
            }

            register_post_type($type, $args);
        }
    }
}
