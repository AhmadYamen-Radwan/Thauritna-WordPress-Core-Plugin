<?php

declare(strict_types=1);

namespace Thauritna\Core\Submissions\MissingPerson;

final class MissingPersonSubmissionShortcode
{
    public function __construct(
        private MissingPersonSubmissionForm $submissionForm
    ) {}

    public function registerHooks(): void
    {
        add_shortcode(
            'thauritna_missing_person_submission',
            [$this, 'render']
        );
    }

    public function render(): string
    {
        return $this->submissionForm->render();
    }
}
