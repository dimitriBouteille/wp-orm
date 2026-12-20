<?php
/**
 * Copyright © Dimitri BOUTEILLE (https://github.com/dimitriBouteille)
 * See LICENSE.txt for license details.
 */

namespace Dbout\WpOrm\Tests\Unit\PHPStan;

use PHPStan\Testing\TypeInferenceTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Checks the types that PHPStan infers from the generics of the builders and models.
 */
#[CoversNothing]
class BuilderTypesTest extends TypeInferenceTestCase
{
    /**
     * @return iterable<string, array<mixed>>
     */
    public static function providerTestFileAsserts(): iterable
    {
        yield from self::gatherAssertTypes(__DIR__ . '/data/builders.php');
    }

    /**
     * @param string $assertType
     * @param string $file
     * @param mixed ...$args
     * @return void
     */
    #[DataProvider('providerTestFileAsserts')]
    public function testFileAsserts(string $assertType, string $file, mixed ...$args): void
    {
        $this->assertFileAsserts($assertType, $file, ...$args);
    }
}
