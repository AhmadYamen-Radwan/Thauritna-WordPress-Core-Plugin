<?php


declare(strict_types = 1);

namespace Thauritna\Core\Providers;

use Thauritna\Core\Core\ServiceProviderInterface;

use Thauritna\Core\ContentTypes\CustomPostTypes;
use Thauritna\Core\ContentTypes\Config\PostTypes;

use Thauritna\Core\ContentTypes\Meta\Martyr\MartyrMetaFields;
use Thauritna\Core\ContentTypes\Meta\MissingPerson\MissingPersonMetaFields;
use Thauritna\Core\ContentTypes\Meta\Story\StoryMetaFields;
use Thauritna\Core\ContentTypes\Meta\Story\StoryEditorAssets;


final class ContentTypesServiceProvider implements ServiceProviderInterface
{
    public function __construct(
                                private CustomPostTypes $customPostTypes,
                                private PostTypes $postTypes,
                                private StoryMetaFields $storyMetaFields,
                                private StoryEditorAssets $storyEditorAssets,
                                private MartyrMetaFields $martyrMetaFields,
                                private MissingPersonMetaFields $missingPersonMetaFields)
    {

    }

    public function register(): void
    {
        add_action('init', function (): void {
            $this->customPostTypes->registerPostTypes($this->postTypes->getAll());
            $this->storyMetaFields->register();
            $this->martyrMetaFields->register();
            $this->missingPersonMetaFields->register();
        });

        $this->storyEditorAssets->registerHooks();

    }
}
