<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient\Collection;

use YourVendor\KeycloakApiClient\Representation\FederatedIdentity;
use YourVendor\KeycloakApiClient\Representation\User;

/**
 * @extends Collection<User>
 *
 * @codeCoverageIgnore
 */
class FederatedIdentityCollection extends Collection
{
    public static function getRepresentationClass(): string
    {
        return FederatedIdentity::class;
    }
}
