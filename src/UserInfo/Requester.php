<?php

namespace Lucinda\OAuth2\UserInfo;

use Lucinda\OAuth2\ResponseWrapper;
use Lucinda\OAuth2\Server\Information as ServerInformation;

/**
 * Retrieves a provider profile payload using an issued access token
 */
interface Requester
{
    /**
     * Retrieves the provider account profile using the issued access token
     *
     * @param ServerInformation $serverInformation Authorization, token and
     * profile endpoints for the provider
     * @param ResponseWrapper $responseWrapper Provider adapter used to decode
     * response fields
     * @param string $accessToken Access token authorizing the provider request
     * @return array<array-key,mixed> Decoded provider profile fields
     */
    public function request(
        ServerInformation $serverInformation,
        ResponseWrapper $responseWrapper,
        string $accessToken
    ): array;
}
