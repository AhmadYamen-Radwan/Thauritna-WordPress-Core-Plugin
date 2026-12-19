<?php

declare(strict_types = 1);

namespace Thauritna\Core\ContentTypes;

interface CustomPostTypeRegistrarInterface
{
	public function registerPostTypes(array $post_types_args);
}