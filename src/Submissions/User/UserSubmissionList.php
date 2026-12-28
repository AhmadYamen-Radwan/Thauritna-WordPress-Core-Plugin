<?php

declare(strict_types = 1);

namespace Thauritna\Core\Submissions\User;

use WP_Query;

final class UserSubmissionList
{
    public function render(WP_Query $query): string
    {


        $htmlQueryView = '';

        if($query->have_posts())
        {
            $htmlQueryView .= '<ul>';
            while ($query->have_posts()){
                $query->the_post();
                $htmlQueryView .= '<li>' . '<h3>' . esc_html(get_the_title()) . '</h3>';
                $htmlQueryView .= '<span>' . esc_html(get_post_status()) . '</span></li>';

            }
            $htmlQueryView .= '</ul>';
            if ($query->max_num_pages > 1){
                $htmlQueryView .= '<nav>' . paginate_links(['total' => $query->max_num_pages,
                    'current' => max(1, $query->get('paged')), 'type' => 'list']) . '</nav>';
            }
        } else {
            $htmlQueryView .= '<p>' . esc_html__('Sorry, no posts were found', 'thauritna-core') . '</p>';
        }
        wp_reset_postdata();
        return $htmlQueryView;
    }
}
