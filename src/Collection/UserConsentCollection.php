<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient\Collection;

use YourVendor\KeycloakApiClient\Representation\User;
use YourVendor\KeycloakApiClient\Representation\UserConsent;

/**
 * @extends Collection<User>
 *
 * @codeCoverageIgnore
 */
class UserConsentCollection extends Collection
{
    public static function getRepresentationClass(): string
    {
        return UserConsent::class;
    }
}
