<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient\Resource;

use YourVendor\KeycloakApiClient\Serializer\Serializer;
use YourVendor\OAuth2HttpClient\OAuth2HttpClientInterface;

/**
 * @codeCoverageIgnore
 */
abstract class BaseResource
{
    public function __construct(
        protected OAuth2HttpClientInterface $keycloakClient,
        protected string $baseUrl,
        protected string $realm,
        protected Serializer $serializer,
    ) {
    }
}
