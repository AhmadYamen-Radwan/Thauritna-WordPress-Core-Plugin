<?php


declare(strict_types = 1);

namespace Thauritna\Core\Submissions\User;


final class UserSubmissionsShortcode
{
    public function __construct(private UserSubmissionList $userSubmissionList,
                                private UserSubmissionRepository $userSubmissionRepository)
    {

    }
    public function registerHooks(): void
    {
        add_shortcode('thauritna_my_submissions', [$this, 'renderShortcode']);
    }

    public function renderShortcode(): string
    {
        if(!is_user_logged_in()){
            return esc_html__('You must be logged in to view your submissions.', 'thauritna-core');
        }

        $query = $this->userSubmissionRepository->getUserSubmissions(get_current_user_id());
        return $this->userSubmissionList->render($query);
    }
}
