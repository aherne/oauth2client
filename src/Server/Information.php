<?php

namespace Lucinda\OAuth2\Server;

/**
 * Retains the authorization, token and profile endpoints for one OAuth2 vendor
 *
 * Construction captures the supplied endpoint configuration. Accessors expose
 * that configuration without contacting the provider.
 */
final class Information
{
    /**
     * Provider endpoint used to request an authorization code
     */
    private string $authorizationUrl;
    /**
     * Provider endpoint used to exchange or refresh access tokens
     */
    private string $accessTokenUrl;
    /**
     * Permissions requested when building the authorization URL
     */
    private array $scopes;
    /**
     * Provider profile endpoint, or endpoints used to assemble one profile
     */
    private string|array $resourceURL;
    /**
     * Profile field names requested from the provider
     */
    private array $resourceFields;

    /**
     * Captures the configured endpoints, scopes and profile field selection
     *
     * @param array $info Endpoint catalog fields for one OAuth2 vendor
     */
    public function __construct(array $info)
    {
        $this->authorizationUrl = $info["authorization_url"];
        $this->accessTokenUrl = $info["access_token_url"];
        $this->scopes = $info["scopes"];
        $this->resourceURL = $info["resource_url"];
        $this->resourceFields = $info["resource_fields"] ?? [];
    }

    /**
     * Returns the retained authorization url
     *
     * @return string Provider endpoint used to request an authorization code
     */
    public function getAuthorizationUrl(): string
    {
        return $this->authorizationUrl;
    }

    /**
     * Returns the retained access token url
     *
     * @return string Provider endpoint used to exchange or refresh access
     * tokens
     */
    public function getAccessTokenUrl(): string
    {
        return $this->accessTokenUrl;
    }

    /**
     * Returns the retained scopes
     *
     * @return array<array-key, mixed> Provider permissions requested during
     * authorization
     */
    public function getScopes(): array
    {
        return $this->scopes;
    }

    /**
     * Returns the retained resource url
     *
     * @return string | array Endpoint URL or endpoint list needed to retrieve
     * the profile
     */
    public function getResourceURL(): string|array
    {
        return $this->resourceURL;
    }

    /**
     * Returns the retained resource fields
     *
     * @return array<array-key, mixed> Profile field names requested from this
     * provider
     */
    public function getResourceFields(): array
    {
        return $this->resourceFields;
    }
}
