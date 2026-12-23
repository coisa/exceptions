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

interface DomainError
{
}

/**
 * Class UnexpectedValueExceptionTest.
 *
 * @package CoiSA\Exception\Spl
 *
 * @internal
 * @coversDefaultClass \CoiSA\Exception\Spl\UnexpectedValueException
 */
final class UnexpectedValueExceptionTest extends AbstractExceptionTestCase
{
    /**
     * @covers ::create
     * @covers ::createFromThrowable
     * @covers ::throw
     */
    public function testInheritedFactoriesPreserveTheCalledClass(): void
    {
        $derived = new class extends UnexpectedValueException implements DomainError {
        };
        $previous = new \Exception('diagnostic', 42);
        $exceptions = [
            $derived::create('diagnostic', 42, $previous),
            $derived::createFromThrowable($previous),
        ];

        try {
            $derived::throw('diagnostic', 42, $previous);
            self::fail('Expected the inherited helper to throw.');
        } catch (UnexpectedValueException $exception) {
            $exceptions[] = $exception;
        }

        foreach ($exceptions as $exception) {
            self::assertSame(\get_class($derived), \get_class($exception));
            self::assertInstanceOf(DomainError::class, $exception);
            self::assertSame('diagnostic', $exception->getMessage());
            self::assertSame(42, $exception->getCode());
            self::assertSame($previous, $exception->getPrevious());
        }
        self::assertSame(UnexpectedValueException::class, \get_class(UnexpectedValueException::create('base')));
    }

    public function getExceptionClass(): string
    {
        return UnexpectedValueException::class;
    }
}
