<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient\Enum;

enum PolicyEnforcementMode: string implements Enum
{
    case DISABLED = 'DISABLED';
    case ENFORCING = 'ENFORCING';
    case PERMISSIVE = 'PERMISSIVE';
}