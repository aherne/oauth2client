<?php

namespace Lucinda\OAuth2;

/**
 * Defines response wrapping methods.
 */
abstract class ResponseWrapper
{
    /**
     * Response whose status, headers or body are being inspected or changed
     *
     * @var array<mixed>
     */
    protected array $response;

    /**
     * Parses response received from OAuth2 server.
     *
     * @param string $response Response whose status, headers or body are being
     * inspected or changed
     */
    abstract public function wrap(string $response): void;

    /**
     * Gets parsed response
     *
     * @return array<mixed> Decoded token response retained after the exchange
     */
    public function getResponse(): array
    {
        return $this->response;
    }
}
