# Keycloak API Client Bundle

## Description
Keycloak API Client Bundle

A Symfony bundle that provides a way to communicate with Keycloak. It uses an OAuth2 client bundle to generate the tokens
you need to send the requests.

## Release Plan

| Release | Supported Symfony Versions | Release Date | Maintained     | Branch        |
|---------|----------------------------|--------------|----------------|---------------|
| **2.x** | `^6.4`                     | xx.xx.2024   | Feature Branch | main          |
| **1.x** | `^5.4`                     | xx.xx.2024   | Unsupported    | 1.x           |

## Installation 
These instructions will show you how to install the bundle in your project.

### Modify composer.json
Add this snippet in the composer.json of your project if you need private repositories.
```json
    ...
    "repositories": [
        {
            "type": "composer",
            "url": "YOUR_PRIVATE_REPOSITORY_URL"
        }
    ]
    ...
```

### Install
Execute:

```bash
composer require your-vendor/keycloak-api-client-bundle
```

### Configuration
Modify the file *config/bundle.php* in your symfony project to enabled this bundle

```php

return [
    ...
     YourVendor\KeycloakApiClient\KeycloakApiClientBundle::class => ['all' => true],
];

```

#### Example config
```yaml

keycloak_api_client:
  oauth2_http_client: '%env(KEYCLOAK_OAUTH_CLIENT)%' # which http_service client to use
  base_url: '%env(KEYCLOAK_BASE_URL)%'
  realm: '%env(KEYCLOAK_REALM)%'

```


### Usage
Code example

```php
<?php
 
namespace App\Command;
 
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use YourVendor\KeycloakApiClient\Service\KeycloakApiService;
 
#[AsCommand(
    name: 'app:keycloak-test',
 
)]
class KeycloakTestCommand extends Command
{
 
    private KeycloakApiService $keycloakService;
   
    public function __construct(KeycloakApiService $keycloakService)
    {
        parent::__construct();
 
        $this->keycloakService = $keycloakService;
    }
 
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $users = $this->keycloakService->users()->all();
        $groups = $this->keycloakService->groups()->all();
        $resource = $this->keycloakService->resource()->all();
        return Command::SUCCESS;
 
    }
 
}
```


### How it works

1. The bundle reads your configuration and environment variables.
2. It exposes a pre-configured Keycloak client as a Symfony service.
3. You can inject and use this service to interact with Keycloak (e.g., resources, permissions, etc.).

## Dependencies
See composer.json 

## Development

### Private Repository Authentication (if needed)
If you're using a private repository, create an authentication file in your home folder:
```bash
vim ~/.composer/auth.json

{
    "http-basic": {
        "your-private-repo.com": {
            "username": "YOUR_USERNAME",
            "password": "YOUR_PASSWORD"
        }
    }
}

```bash
chmod 0600 ~/.composer/auth.json
```

### Create composer package
Create your module as composer package and upload it to your repository:

```bash
# Tag your version
git tag v1.0.0
git push origin v1.0.0
```


### Useful make commands for development
```bash
make help
```

Codeception is a testing framework for PHP that supports unit, functional, and acceptance testing. It is used to ensure the quality and reliability of the bundle.

### Test automation framework
1. Install codeception: 
    Reference: https://codeception.com/ 

    ```bash
    composer require --dev codeception/codeception codeception/module-asserts codeception/module-doctrine2 codeception/module-phpbrowser codeception/module-rest codeception/module-symfony codeception/module-webdriver
    ```

    Symfony bundle test: 
    Reference: https://symfonycasts.com/screencast/symfony-bundle/controller-functional-test    

    Required dependency only for bundle test:
    ```bash
    composer require --dev symfony/config symfony/dependency-injection symfony/http-kernel symfony/framework-bundle
    composer require --dev symfony/http-client symfony/serializer symfony/serializer-pack
    ```

2. Install alice-bundle (https://github.com/theofidry/AliceBundle):
    ```bash
    composer require --dev alice
    ```

3. Install fakerphp/faker: https://fakerphp.github.io/
    ```bash
    composer require --dev fakerphp/faker
    ```

4. Create codeception test suite with given namespace (example: "YourVendor\KeycloakApiClient\Tests")
    ```bash
    php vendor/bin/codecept bootstrap  --namespace=YourVendor\\KeycloakApiClient\\Tests
    ```

5. Create functional test cest (example: "ServiceWiring")
    ```bash
    php vendor/bin/codecept generate:cest Functional ServiceWiring
    ```

6. Create unit test cest (example: "KeycloakApiService")
    ```bash
    php vendor/bin/codecept generate:cest Unit KeycloakApiService
    ```
