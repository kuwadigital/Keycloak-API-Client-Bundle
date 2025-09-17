<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient\Attribute;

use Attribute;

/**
 * @internal
 */
#[Attribute]
class Since
{
    public function __construct(
        public readonly string $version,
    ) {
    }
}
