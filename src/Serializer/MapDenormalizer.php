<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient\Serializer;

use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use YourVendor\KeycloakApiClient\Type\Map;

class MapDenormalizer implements DenormalizerInterface
{
    /**
     * @param array<string, mixed> $context
     */
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        if ($data instanceof Map) {
            return $data;
        }

        if (!is_array($data) || empty($data)) {
            return new Map();
        }

        return new Map($data);
    }

    /**
     * @param array<string, mixed> $context
     */
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === Map::class;
    }

    /**
     * @return array<class-string|'*'|'object'|string, bool|null>
     */
    public function getSupportedTypes(?string $format): array
    {
        return [
            Map::class => true,
        ];
    }
}
