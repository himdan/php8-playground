<?php

declare(strict_types=1);

namespace Devpro\Php8playground\Tests\Dummy;

use PHPUnit\Framework\TestCase;
use Devpro\Php8playground\Dummy\Email;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Email::class)]
final class EmailTest extends TestCase
{
    public function testCanBeCreatedFromValidEmail(): void
    {
        $string = 'user@example.com';

        $email = Email::fromString($string);

        $this->assertSame($string, $email->asString());
    }

    public function testCannotBeCreatedFromInvalidEmail(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Email::fromString('invalid');
    }
}
