<?php

declare(strict_types = 1);

namespace Thauritna\Core\Submissions\User;

use WP_Query;

final class UserSubmissionRepository
{
    public function getUserSubmissions(int $userId): WP_Query
    {
        $query = new WP_Query([
            'post_type' => [
                'story',
                'martyr',
                'missing_person'
            ],
            'author' => $userId,
            'post_status' => [
                'publish',
                'pending',
                'draft',
                'trash'
            ],
            'posts_per_page' => 10,
            'paged' => max(1, get_query_var('paged'), get_query_var('page')),
            'orderby' => 'date',
            'order' => 'DESC'
        ]);

        return $query;
    }
}
