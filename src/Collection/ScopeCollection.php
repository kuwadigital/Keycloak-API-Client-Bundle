<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient\Collection;

use YourVendor\KeycloakApiClient\Representation\Scope;

/**
 * @extends Collection<Scope>
 *
 * @codeCoverageIgnore
 */
class ScopeCollection extends Collection
{
    public static function getRepresentationClass(): string
    {
        return Scope::class;
    }
}
