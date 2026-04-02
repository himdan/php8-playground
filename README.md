# PHP 8 Playground

A Docker-based PHP 8 development environment for experimenting with modern PHP features, testing practices, and development tools.

## Features

- **PHP 8** with strict typing and modern features
- **PHPUnit** for testing
- **Xdebug** for debugging
- **PCov** for code coverage
- **Docker** containerization for consistent environment
- **VS Code** integration with tasks and debugging

## Prerequisites

- Docker & Docker Compose
- Make (optional, for using Makefile commands)

## Quick Start

```bash
# Start the development environment
docker-compose up -d

# Or using Make
make up
```

## Project Structure

### Root Directory Structure

```
php-playground/
├── app/                  # Application code (mounted into Docker container)
├── .docker/              # Docker configuration files
├── .vscode/              # VS Code editor configuration
├── docker-compose.yml    # Docker Compose configuration
├── Makefile             # Build automation commands
└── README.md            # This file
```

### Directory Explanations

#### `app/` - Application Code
The main PHP application directory, mounted as a volume in the Docker container. This is where all your PHP code lives.

```
app/
├── src/                  # Source code (PSR-4: Devpro\Php8playground\\)
│   └── Dummy/
│       └── Email.php     # Example: Email value object
├── tests/                # Test suite (PSR-4: Devpro\Php8playground\Tests\\)
│   └── Dummy/
│       └── EmailTest.php # PHPUnit tests
├── vendor/               # Composer dependencies (auto-generated)
├── .phpunit.cache/       # PHPUnit cache files (auto-generated)
├── composer.json         # Project dependencies and scripts
├── composer.lock         # Locked dependency versions
└── phpunit.xml          # PHPUnit configuration
```

**Key files in app/:**
- `composer.json` - Defines project dependencies (PHPUnit), autoloading rules, and custom scripts
- `phpunit.xml` - PHPUnit configuration for test execution

#### `.docker/` - Docker Configuration
Contains all Docker-related files for building and configuring the development environment.

```
.docker/
├── Dockerfile           # PHP 8.4.1-cli image definition
└── php-ini/
    ├── xdebug.ini       # Xdebug debugger configuration
    └── pcov.ini         # PCov code coverage configuration
```

**Key components:**
- `Dockerfile` - Builds PHP 8.4.1 CLI image with Composer, Xdebug, and PCov
- `php-ini/xdebug.ini` - Xdebug settings for debugging (port 9003)
- `php-ini/pcov.ini` - PCov settings for code coverage analysis

#### `.vscode/` - VS Code Configuration
Editor-specific settings for Visual Studio Code integration.

```
.vscode/
├── launch.json          # Debugging configuration (Xdebug on port 9003)
└── tasks.json           # Build tasks for testing and coverage
```

**Features:**
- Pre-configured Xdebug listener on port 9003
- Path mappings for Docker container (`/app` → `${workspaceFolder}/app`)
- Tasks for running tests and generating coverage reports

#### Configuration Files

**`docker-compose.yml`** - Defines the development services
- Creates `php-cli` service with PHP 8.4
- Mounts `./app` directory as volume
- Configures Xdebug environment variables
- Sets up proper user permissions (1000:1000)

**`Makefile`** - Simplified command shortcuts
- `make build` - Build and start containers
- `make up` - Start existing containers
- `make down` - Stop containers
- `make shell-cli` - Access PHP container shell

### Data Flow

1. You edit code in `app/` on your host machine
2. Docker mounts `app/` into the container at `/app`
3. PHP runs with Xdebug/PCov extensions loaded from `.docker/php-ini/`
4. Tests execute inside the container and generate results
5. Coverage reports and cache stored in `app/.phpunit.cache/`

## Available Commands

### Using Make

```bash
make up      # Start containers
make down    # Stop containers
make shell   # Access PHP container shell
make test    # Run tests
make test-cover  # Run tests with coverage
make test-debug  # Run tests with Xdebug
```

### Using Composer Scripts

```bash
# From within the container or app directory
cd app

# Run tests
composer test

# Run tests with code coverage
composer test:cover

# Run tests with Xdebug (for debugging)
composer test:debug
```

### Docker Commands

```bash
# Access PHP container shell
docker-compose exec php bash

# Run tests
docker-compose exec php bash -c "cd /app && composer test"

# Run tests with coverage
docker-compose exec php bash -c "cd /app && composer test:cover"
```

## Example: Email Value Object

This project includes a sample `Email` value object demonstrating PHP 8 features:

```php
use Devpro\Php8playground\Dummy\Email;

// Create a valid email
$email = Email::fromString('user@example.com');
echo $email->asString(); // 'user@example.com'

// Invalid emails throw InvalidArgumentException
$email = Email::fromString('invalid'); // Throws exception
```

## Development Tools

### Xdebug Configuration

Xdebug is pre-configured for debugging. To trigger a debugging session:

1. Set breakpoints in your code
2. Run tests with: `make test-debug` or `composer test:debug`
3. VS Code is configured to listen on port 9003

### Code Coverage

PCov is enabled for fast code coverage analysis:

```bash
make test-cover
```

## VS Code Integration

The project includes VS Code configuration for:

- **Debugging**: Pre-configured launch.json for Xdebug
- **Tasks**: Tasks for running tests and coverage

Open the project in VS Code and use the Run and Debug panel to start debugging.

## License

MIT

## Author

Mohamed Chehimi
