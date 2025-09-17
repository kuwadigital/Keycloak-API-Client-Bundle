<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient\Collection;

use YourVendor\KeycloakApiClient\Representation\Group;
use YourVendor\KeycloakApiClient\Representation\User;

/**
 * @extends Collection<User>
 *
 * @codeCoverageIgnore
 */
class GroupCollection extends Collection
{
    public static function getRepresentationClass(): string
    {
        return Group::class;
    }
}
