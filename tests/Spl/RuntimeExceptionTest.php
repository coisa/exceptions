<?php

declare(strict_types=1);

/**
 * This file is part of coisa/exceptions.
 *
 * This source file is subject to the license that is bundled
 * with this source code in the file LICENSE.
 *
 * @link      https://github.com/coisa/exceptions
 * @copyright Copyright (c) 2020-2022 Felipe Sayão Lobato Abreu <github@felipeabreu.com.br>
 * @license   https://opensource.org/licenses/MIT MIT License
 */

namespace CoiSA\Exception\Spl;

use CoiSA\Exception\AbstractExceptionTestCase;
use Exception;

/**
 * Class RuntimeExceptionTest.
 *
 * @package CoiSA\Exception\Spl
 *
 * @internal
 * @coversDefaultClass \CoiSA\Exception\Spl\RuntimeException
 */
final class RuntimeExceptionTest extends AbstractExceptionTestCase
{
    /** @covers ::createFromThrowable */
    public function testWrappingPreservesTheOriginalDiagnosticCode(): void
    {
        foreach ([0, 42, 'HY000', '23000'] as $code) {
            $cause = new class($code) extends Exception {
                public function __construct($code)
                {
                    parent::__construct('database error');
                    $this->code = $code;
                }
            };
            $wrapped = RuntimeException::createFromThrowable($cause);

            self::assertSame('database error', $wrapped->getMessage());
            self::assertSame(\is_int($code) ? $code : 0, $wrapped->getCode());
            self::assertSame($cause, $wrapped->getPrevious());
            self::assertSame($code, $wrapped->getPrevious()->getCode());
        }
    }

    public function getExceptionClass(): string
    {
        return RuntimeException::class;
    }
}
