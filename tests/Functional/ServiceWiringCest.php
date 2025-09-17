<?php

namespace YourVendor\KeycloakApiClient\Tests\Functional;

use Symfony\Component\DependencyInjection\ContainerInterface;
use YourVendor\KeycloakApiClient\Service\KeycloakApiService;
use YourVendor\KeycloakApiClient\Tests\Support\FunctionalTester;

class ServiceWiringCest
{
    protected ContainerInterface $container;

    public function _before(FunctionalTester $I)
    {
        $this->container = $I->getContainer();
    }

    /**
     * Try to create instance of the services in your bundle
     *
     * @param FunctionalTester $I
     * @return void
     */
    public function createServiceInstance(FunctionalTester $I)
    {
        // Retrieve the KeycloakApiService from the container
        /** @var KeycloakApiService $keycloakService */
        $keycloakService = $this->container?->get(KeycloakApiService::class);
        $I->assertInstanceOf(KeycloakApiService::class, $keycloakService);
    }
}
