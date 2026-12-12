<?php

namespace Lucinda\OAuth2\Exceptions\Server;

use Lucinda\OAuth2\Server\Information;

/**
 * Encapsulates error response received from OAuth2 server according to RFC6749
 */
final class Exception extends \Exception
{
    /**
     * Provider error code returned by the failed OAuth2 request
     */
    private ?string $errorCode = null;
    /**
     * Provider explanation of the failed OAuth2 request
     */
    private ?string $errorDescription = null;
    /**
     * Provider URL describing the failed OAuth2 request
     */
    private ?string $errorURL = null;
    /**
     * Browser-bound correlation value for the authorization attempt
     */
    private ?string $state = null;

    /**
     * Sets error code received from server.
     *
     * @param string $errorCode Provider error code returned by the failed
     * OAuth2 request
     */
    public function setErrorCode(string $errorCode): void
    {
        $this->errorCode = $errorCode;
    }

    /**
     * Gets error code received from server.
     *
     * @return string Provider error code returned by the failed OAuth2 request
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * Sets error description received from server.
     *
     * @param string $errorDescription Provider explanation of the failed OAuth2
     * request
     */
    public function setErrorDescription(string $errorDescription): void
    {
        $this->errorDescription = $errorDescription;
    }

    /**
     * Gets error description received from server.
     *
     * @return string Provider explanation of the failed OAuth2 request
     */
    public function getErrorDescription(): string
    {
        return $this->errorDescription;
    }

    /**
     * Sets URI of web page with information about the error received from
     * server
     *
     * @param string $errorURL Provider URL describing the failed OAuth2 request
     */
    public function setErrorURL(string $errorURL): void
    {
        $this->errorURL = $errorURL;
    }

    /**
     * Gets URI of web page with information about the error received from
     * server
     *
     * @return string Provider URL describing the failed OAuth2 request
     */
    public function getErrorURL(): string
    {
        return $this->errorURL;
    }

    /**
     * Sets opaque value used by the client to maintain state between the
     * request and callback received from server
     *
     * @param string $state Browser-bound correlation value for the
     * authorization attempt
     */
    public function setState(string $state): void
    {
        $this->state = $state;
    }

    /**
     * Gets opaque value used by the client to maintain state between the
     * request and callback received from server
     *
     * @return string Browser-bound correlation value for the authorization
     * attempt
     */
    public function getState(): string
    {
        return $this->state;
    }
}
