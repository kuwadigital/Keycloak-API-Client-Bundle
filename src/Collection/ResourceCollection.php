<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient\Collection;

use YourVendor\KeycloakApiClient\Representation\Resource;
use YourVendor\KeycloakApiClient\Representation\User;

/**
 * @extends Collection<User>
 *
 * @codeCoverageIgnore
 */
class ResourceCollection extends Collection
{
    public static function getRepresentationClass(): string
    {
        return Resource::class;
    }
}
