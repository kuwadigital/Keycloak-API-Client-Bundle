<?php

namespace YourVendor\KeycloakApiClient\Resource;

use YourVendor\KeycloakApiClient\Collection\GroupCollection;
use YourVendor\KeycloakApiClient\Collection\UserCollection;
use YourVendor\KeycloakApiClient\Representation\User as UserRepresentation;

class User extends BaseResource
{
    public function all(array $query = [], array $headers = []): UserCollection
    {
        $options['query'] = $query;

        if (!empty($headers)) {
            $options['headers'] = $headers;
        }

        $response = $this->keycloakClient->request(
            'GET',
            "{$this->baseUrl}/admin/realms/{$this->realm}/users",
            $options
        );

        return $this->serializer->deserialize(
            UserCollection::class,
            $response->getContent()
        );
    }

    public function get(string $id, array $headers = []): UserRepresentation
    {
        $options = [];
        if (!empty($headers)) {
            $options['headers'] = $headers;
        }

        $response = $this->keycloakClient->request(
            'GET',
            "{$this->baseUrl}/admin/realms/{$this->realm}/users/{$id}",
            $options
        );

        return $this->serializer->deserialize(
            UserRepresentation::class,
            $response->getContent()
        );
    }

    public function create(UserRepresentation $user, array $headers = []): void
    {
        $options['body'] = $this->serializer->serialize($user);
        if (!empty($headers)) {
            $options['headers'] = $headers;
        }

        $response = $this->keycloakClient->request(
            'POST',
            "{$this->baseUrl}/admin/realms/{$this->realm}/users",
            $options
        );

        // this will throw an exception if the status code is not 2xx
        $response->getContent();
    }

    public function update(string $id, UserRepresentation $updatedUser, array $headers = []): void
    {
        $options['body'] = $this->serializer->serialize($updatedUser);
        $options['headers'] = [
            'Content-Type' => 'application/json',
            "Accept" => "application/json;charset=UTF-8",
        ];

        if (!empty($headers)) {
            $options['headers'] = array_merge($options['headers'], $headers);
        }

        $response = $this->keycloakClient->request(
            'PUT',
            "{$this->baseUrl}/admin/realms/{$this->realm}/users/{$id}",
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
            "{$this->baseUrl}/admin/realms/{$this->realm}/users/{$id}",
            $options
        );

        // this will throw an exception if the status code is not 2xx
        $response->getContent();
    }

    public function updatePassword(string $id, string $password, bool $temporary = false, array $headers = []): void
    {
        $options['body'] = [
            "type" => "password",
            "value" => $password,
            "temporary" => $temporary
        ];

        if (!empty($headers)) {
            $options['headers'] = $headers;
        }

        $response = $this->keycloakClient->request(
            'PUT',
            "{$this->baseUrl}/admin/realms/{$this->realm}/users/{$id}/reset-password",
            $options
        );

        // this will throw an exception if the status code is not 2xx
        $response->getContent();
    }

    public function groups(string $id, array $headers = []): GroupCollection
    {
        $options = [];
        if (!empty($headers)) {
            $options['headers'] = $headers;
        }

        $response = $this->keycloakClient->request(
            'GET',
            "{$this->baseUrl}/admin/realms/{$this->realm}/users/{$id}/groups",
            $options
        );

        return $this->serializer->deserialize(
            GroupCollection::class,
            $response->getContent()
        );
    }

    public function sendEmailVerificationRequest(string $id, array $headers = []): void
    {
        $options = [];

        if (!empty($headers)) {
            $options['headers'] = $headers;
        }

        $response = $this->keycloakClient->request(
            'PUT',
            "{$this->baseUrl}/admin/realms/{$this->realm}/users/{$id}/send-verify-email",
            $options
        );

        // this will throw an exception if the status code is not 2xx
        $response->getContent();
    }
}
