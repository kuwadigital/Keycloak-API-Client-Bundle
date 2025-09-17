<?php

namespace YourVendor\KeycloakApiClient\Service;

use YourVendor\KeycloakApiClient\Resource\Group;
use YourVendor\KeycloakApiClient\Resource\Resource;
use YourVendor\KeycloakApiClient\Resource\User;
use YourVendor\KeycloakApiClient\Serializer\Serializer;
use YourVendor\OAuth2HttpClient\OAuth2HttpClientInterface;

class KeycloakApiService
{
    public function __construct(
        protected OAuth2HttpClientInterface $keycloakClient,
        protected string $baseUrl,
        protected string $realm,
        protected Serializer $serializer,
    ) {
    }


    public function users(): User
    {
        return new User($this->keycloakClient, $this->baseUrl, $this->realm, $this->serializer);
    }

    public function groups(): Group
    {
        return new Group($this->keycloakClient, $this->baseUrl, $this->realm, $this->serializer);
    }

    public function resources(): Resource
    {
        return new Resource($this->keycloakClient, $this->baseUrl, $this->realm, $this->serializer);
    }
}
