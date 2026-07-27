<?php

namespace EHAERER\Redirect403\Tests\Unit\Error;

use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class ErrorHandlerTest extends UnitTestCase
{

    /**
     * the extension key
     */
    const EXTKEY = 'redirect_403';

    protected function setUp(): void
    {

    }

    /**
     * @test
     */
    public function isExtKeyValid(): void
    {
        self::assertStringContainsString('redirect_403', self::EXTKEY);
    }
}
