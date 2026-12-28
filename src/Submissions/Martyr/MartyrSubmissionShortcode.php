<?php

declare(strict_types=1);

namespace Thauritna\Core\Submissions\Martyr;

final class MartyrSubmissionShortcode
{
    public function __construct(
        private MartyrSubmissionForm $martyrSubmissionForm
    ) {}

    public function registerHooks(): void
    {
        add_shortcode(
            'thauritna_martyr_submission',
            [$this, 'render']
        );
    }

    public function render(): string
    {
        return $this->martyrSubmissionForm->render();
    }
}
