<?php

namespace Lucinda\OAuth2\AccessToken;

/**
 * Encapsulates a successful access token response according to RFC6749
 */
final class Response
{
    /**
     * Access token authorizing the provider request
     */
    protected string $accessToken;
    /**
     * Token scheme returned by the provider, such as Bearer
     */
    protected string $tokenType;
    /**
     * Token lifetime reported by the provider in seconds
     */
    protected int $expiresIn;
    /**
     * Refresh token used to obtain a new access token
     */
    protected string $refreshToken;
    /**
     * Space-separated permissions requested from the provider
     */
    protected string $scope;

    /**
     * Populates response based on parameter keys defined in RFC6749
     *
     * @param array<string, string | int> $parameters Access token response
     * parameters received
     */
    public function __construct(array $parameters)
    {
        $this->accessToken = $parameters["access_token"];
        $this->tokenType = (!empty(
            $parameters["token_type"]
        ) ? $parameters["token_type"] : "Bearer");
        if (!empty($parameters["expires_in"])) {
            $this->expiresIn = time() + $parameters["expires_in"];
        }
        if (!empty($parameters["refresh_token"])) {
            $this->refreshToken = $parameters["refresh_token"];
        }
        if (!empty($parameters["scope"])) {
            $this->scope = $parameters["scope"];
        }
    }

    /**
     * Gets access token issued by the authorization server.
     *
     * @return string Access token authorizing the provider request
     */
    public function getAccessToken(): string
    {
        return $this->accessToken;
    }

    /**
     * Gets token type received by the authorization server to use for protected
     * resource request.
     *
     * @return string Token scheme returned by the provider, such as Bearer
     */
    public function getTokenType(): string
    {
        return $this->tokenType;
    }

    /**
     * Gets access token lifetime (in seconds) issued by the authorization
     * server.
     *
     * @return int Token lifetime reported by the provider in seconds
     */
    public function getExpiresIn(): int
    {
        return $this->expiresIn;
    }

    /**
     * Gets refresh token used to obtain new access tokens using the same
     * authorization grant
     *
     * @return string Refresh token used to obtain a new access token
     */
    public function getRefreshToken(): string
    {
        return $this->refreshToken;
    }

    /**
     * Gets scope of token issued by the authorization server.
     *
     * @return string Space-separated permissions requested from the provider
     */
    public function getScope(): string
    {
        return $this->scope;
    }
}
