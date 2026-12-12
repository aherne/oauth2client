<?php

namespace Lucinda\OAuth2\AuthorizationCode;

/**
 * Encapsulates a successful authorization code response according to RFC6749
 */
final class Response
{
    /**
     * Authorization code returned by the provider for the token exchange
     */
    protected string $code;
    /**
     * Browser-bound correlation value for the authorization attempt
     */
    protected string $state;

    /**
     * Populates response based on parameter keys defined in RFC6749
     *
     * @param array<string, string> $parameters Authorization code response
     * parameters received
     */
    public function __construct(array $parameters)
    {
        $this->code = $parameters["code"];
        if (!empty($parameters["state"])) {
            $this->state = $parameters["state"];
        }
    }

    /**
     * Gets authorization code.
     *
     * @return string Authorization code returned by the provider for the token
     * exchange
     */
    public function getCode(): string
    {
        return $this->code;
    }

    /**
     * Gets opaque value used by the client to maintain state between the
     * request and callback
     *
     * @return string Browser-bound correlation value for the authorization
     * attempt
     */
    public function getState(): string
    {
        return $this->state;
    }
}
