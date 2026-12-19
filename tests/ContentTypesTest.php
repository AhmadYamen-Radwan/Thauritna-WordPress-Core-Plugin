<?php

declare(strict_types=1);

namespace Tests;

use Thauritna\Core\ContentTypes\CustomPostTypes;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;


final readonly class ContentTypesTest extends TestCase
{
	public function testValidPostType(): void
	{
		$cpt = new CustomPostTypes();
	}
}