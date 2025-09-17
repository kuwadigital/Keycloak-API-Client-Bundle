<?php

namespace YourVendor\KeycloakApiClient\Resource;

use YourVendor\KeycloakApiClient\Collection\ResourceCollection;
use YourVendor\KeycloakApiClient\Representation\Resource as ResourceRepresentation;
use YourVendor\KeycloakApiClient\Representation\User as UserRepresentation;

class Resource extends BaseResource
{
    public function all(array $query = [], array $headers = []): ResourceCollection
    {
        $options['query'] = $query;

        if (!empty($headers)) {
            $options['headers'] = $headers;
        }

        // dd("{$this->baseUrl}/authz/protection/resource_set");
        $response = $this->keycloakClient->request(
            'GET',
            "{$this->baseUrl}/realms/{$this->realm}/authz/protection/resource_set",
            $options
        );

        // since this endpoint returns only the ids, in an array, we need to map the ids to ResourceRepresentation objects
        $data = array_map(
            fn($id) =>[ "id" => $id ],
            json_decode($response->getContent(), true)
        );

        return $this->serializer->deserialize(
            ResourceCollection::class,
            json_encode($data)
        );
    }

    public function get(string $id, array $headers = []): ResourceRepresentation
    {
        $options = [];
        if (!empty($headers)) {
            $options['headers'] = $headers;
        }

        $response = $this->keycloakClient->request(
            'GET',
            "{$this->baseUrl}/realms/{$this->realm}/authz/protection/resource_set/{$id}",
            $options
        );

        return $this->serializer->deserialize(
            ResourceRepresentation::class,
            $response->getContent()
        );
    }

    public function create(ResourceRepresentation $resource, array $headers = []): void
    {
        $options['body'] = $this->serializer->serialize($resource);
        if (!empty($headers)) {
            $options['headers'] = $headers;
        }

        $response = $this->keycloakClient->request(
            'POST',
            "{$this->baseUrl}/realms/{$this->realm}/authz/protection/resource_set",
            $options
        );

        // this will throw an exception if the status code is not 2xx
        $response->getContent();
    }

    public function update(string $id, UserRepresentation $updatedResource, array $headers = []): void
    {
        $options['body'] = $this->serializer->serialize($updatedResource);
        $options['headers'] = [
            'Content-Type' => 'application/json',
            "Accept" => "application/json;charset=UTF-8",
        ];

        if (!empty($headers)) {
            $options['headers'] = array_merge($options['headers'], $headers);
        }

        $response = $this->keycloakClient->request(
            'PUT',
            "{$this->baseUrl}/realms/{$this->realm}/authz/protection/resource_set/{$id}",
            $options
        );

        // this will throw an exception if the status code is not 2xx
        $response->getContent();
    }

    public function delete(string $id, array $headers = []): void
    {
        $options['headers'] = [];

        if (!empty($headers)) {
            $options['headers'] = array_merge($options['headers'], $headers);
        }

        $response = $this->keycloakClient->request(
            'DELETE',
            "{$this->baseUrl}/realms/{$this->realm}/authz/protection/resource_set/{$id}",
            $options
        );

        // this will throw an exception if the status code is not 2xx
        $response->getContent();
    }
}
