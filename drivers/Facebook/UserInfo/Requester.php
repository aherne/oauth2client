<?php

namespace Lucinda\OAuth2\Vendor\Facebook\UserInfo;

use Lucinda\OAuth2\ResponseWrapper;
use Lucinda\OAuth2\Server\Information as ServerInformation;
use Lucinda\OAuth2\WrappedExecutor;
use Lucinda\URL\Request\Method;
use Lucinda\OAuth2\UserInfo\Requester as RequesterInterface;

/**
 * Retrieves Facebook account data with the supplied access token
 *
 * Each request uses the configured provider endpoints and response wrapper. The
 * normalized identity is produced separately by the profile extractor.
 */
final class Requester implements RequesterInterface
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
    ): array {
        $fields = $serverInformation->getResourceFields();

        $wrappedExecutor = new WrappedExecutor($responseWrapper);
        $wrappedExecutor->setHttpMethod(Method::GET);
        $wrappedExecutor->addHeader("Authorization", "Bearer " . $accessToken);
        $wrappedExecutor->execute(
            $serverInformation->getResourceURL(),
            ["fields" => implode(",", $fields)]
        );
        return $responseWrapper->getResponse();
    }
}
