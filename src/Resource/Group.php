<?php

namespace YourVendor\KeycloakApiClient\Resource;

use YourVendor\KeycloakApiClient\Collection\GroupCollection;
use YourVendor\KeycloakApiClient\Representation\Group as GroupRepresentation;

class Group extends BaseResource
{
    public function all(array $query = [], array $headers = []): GroupCollection
    {
        $options['query'] = $query;

        if (!empty($headers)) {
            $options['headers'] = $headers;
        }

        $response = $this->keycloakClient->request(
            'GET',
            "{$this->baseUrl}/admin/realms/{$this->realm}/groups/",
            $options
        );

        return $this->serializer->deserialize(
            GroupCollection::class,
            $response->getContent()
        );
    }

    public function get(string $id, array $headers = []): GroupRepresentation
    {
        $options = [];

        if (!empty($headers)) {
            $options['headers'] = $headers;
        }

        $response = $this->keycloakClient->request(
            'GET',
            "{$this->baseUrl}/admin/realms/{$this->realm}/groups/{$id}",
            $options
        );

        return $this->serializer->deserialize(
            GroupRepresentation::class,
            $response->getContent()
        );
    }
}
