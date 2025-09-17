<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient\Collection;

use YourVendor\KeycloakApiClient\Representation\Credential;
use YourVendor\KeycloakApiClient\Representation\User;

/**
 * @extends Collection<User>
 *
 * @codeCoverageIgnore
 */
class CredentialCollection extends Collection
{
    public static function getRepresentationClass(): string
    {
        return Credential::class;
    }
}
