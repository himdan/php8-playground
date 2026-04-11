# AGENTS.md

Guide for agentic coding agents working in this PHP 8 playground repository.

## Build & Test Commands

### Docker Environment
```bash
make up           # Start containers (docker compose up -d)
make down         # Stop containers (docker compose down)
make build        # Build and start containers (--build)
make shell-cli    # Access PHP container shell
```

### Testing (run from inside the docker container `/app/` directory)
```bash
make shell-cli

# Run all tests
composer test

# Run tests with code coverage
composer test:cover

# Run tests with Xdebug enabled
composer test:debug

# Run a single test class
vendor/bin/phpunit tests/Dummy/EmailTest.php

# Run a single test method
vendor/bin/phpunit --filter testCanBeCreatedFromValidEmail

# Run tests for specific namespace
vendor/bin/phpunit --filter 'Devpro\Php8playground\Tests\Dummy'
```

### Code Style (PHP_CodeSniffer)
```bash
make shell-cli

# Check code style against PSR-12 standard
composer cs

# Fix code style automatically
composer cs:fix
```

#### PHP_CodeSniffer Configuration
- Configuration file: `app/phpcs.xml`
- Standard: PSR-12
- Source directories: `src/` and `tests/`
- Shows progress and sniff codes in verbose mode
- Uses colors for better readability

## Code Style Guidelines

### PHP Version & Types
- Apply PSR-12 code standard
- PHP 8.4+ with strict typing enforced
- Always declare `<?php declare(strict_types=1);` at file start
- Use strong typing: return types, parameter types, property types
- Use `void` return type for methods that don't return values

### Namespaces & Autoloading
- PSR-4 autoloading configured in `composer.json`
- Source: `Devpro\Php8playground\` → `src/`
- Tests: `Devpro\Php8playground\Tests\` → `tests/`
- Match namespace exactly to directory structure

### Class Design
- Declare classes `final` by default unless designed for extension
- Use private constructors with named static factory methods (e.g., `fromString()`)
- Value objects should be immutable

### Naming Conventions
- Classes: PascalCase (e.g., `Email`, `UserService`)
- Methods: camelCase (e.g., `fromString()`, `asString()`)
- Properties: camelCase with private visibility preferred
- Test classes: Suffix with `Test` (e.g., `EmailTest`)
- Test methods: prefix with `test` (e.g., `testCanBeCreatedFromValidEmail()`)

### Error Handling
- Throw `InvalidArgumentException` for invalid input validation
- Use descriptive error messages with `sprintf()` formatting
- Validate in private methods (e.g., `ensureIsValidEmail()`)

### Testing Standards
```php
<?php 

declare(strict_types=1);

namespace Devpro\Php8playground\Tests\Dummy;

use PHPUnit\Framework\TestCase;
use Devpro\Php8playground\Dummy\Email;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Email::class)]  // Required for coverage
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
```

### PHPUnit Configuration
- Coverage metadata required (`#[CoversClass]` attribute mandatory)
- Tests located in `tests/` directory
- PHPUnit config: `app/phpunit.xml`
- Cache directory: `app/.phpunit.cache/`

### Imports & Formatting
- Use explicit imports with `use` statements
- Group imports: PHPUnit first, then project classes
- One blank line between import groups
- Keep line length reasonable (around 120 chars)

## Debugging

### Xdebug
- Configured on port 9003
- Use `composer test:debug` to trigger debugging session
- VS Code launch config available in `.vscode/launch.json`

## Project Structure
```
app/
├── src/           # Application source code
├── tests/         # PHPUnit test suite
├── composer.json  # Dependencies & scripts
└── phpunit.xml    # PHPUnit configuration
└── phpcs.xml      # PHP code sniffer rules configuration
```
