<?php


declare(strict_types = 1);

namespace Thauritna\Core\Providers;

use Thauritna\Core\Core\ServiceProviderInterface;
use Thauritna\Core\ContentTypes\Meta\Story\StoryAuthorRenderer;
use Thauritna\Core\ContentTypes\Meta\Story\StoryEventRenderer;


final class FrontendServiceProvider implements ServiceProviderInterface
{
    public function __construct(
                    private StoryAuthorRenderer $storyAuthorRenderer,
                    private StoryEventRenderer $storyEventRenderer
    )
    {

    }

    public function register(): void
    {
        $this->storyAuthorRenderer->registerHooks();
        $this->storyEventRenderer->registerHooks();
    }
}
