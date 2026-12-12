<?php

namespace Lucinda\OAuth2\DriverRequest;

use Lucinda\OAuth2\ResponseWrapper;
use Lucinda\OAuth2\RefreshToken\Request as RefreshTokenRequest;
use Lucinda\OAuth2\AccessToken\Response as AccessTokenResponse;
use Lucinda\OAuth2\Client\Information as ClientInformation;
use Lucinda\OAuth2\Server\Information as ServerInformation;
use Lucinda\OAuth2\WrappedExecutor;
use Lucinda\URL\Request\Method;

/**
 * Exchanges a refresh token during construction and retains the new token
 * response
 *
 * The refresh request is synchronous and retains the decoded response for
 * getResponse().
 */
final class RefreshTokenRequestWrapper
{
    /**
     * Decoded token response retained after the synchronous exchange
     */
    private AccessTokenResponse $accessTokenResponse;

    /**
     * Performs the refresh-token exchange and captures the token response
     *
     * @param ClientInformation $clientInformation Client credentials and
     * redirect settings for the application
     * @param ServerInformation $serverInformation Authorization, token and
     * profile endpoints for the provider
     * @param ResponseWrapper $responseWrapper Provider adapter used to decode
     * response fields
     * @param string $refreshToken Refresh token used to obtain a new access
     * token
     * @throws \Throwable If transport, provider response validation or token
     * decoding fails
     */
    public function __construct(
        ClientInformation $clientInformation,
        ServerInformation $serverInformation,
        ResponseWrapper $responseWrapper,
        string $refreshToken
    ) {
        $this->execute(
            $clientInformation,
            $serverInformation,
            $responseWrapper,
            $refreshToken
        );
    }

    /**
     * Sends the token grant request and retains its decoded response
     *
     * @param ClientInformation $clientInformation Client credentials and
     * redirect settings for the application
     * @param ServerInformation $serverInformation Authorization, token and
     * profile endpoints for the provider
     * @param ResponseWrapper $responseWrapper Provider adapter used to decode
     * response fields
     * @param string $refreshToken Refresh token used to obtain a new access
     * token
     * @return void
     * @throws \Throwable If transport, provider response validation or token
     * decoding fails
     */
    private function execute(
        ClientInformation $clientInformation,
        ServerInformation $serverInformation,
        ResponseWrapper $responseWrapper,
        string $refreshToken
    ): void {
        $wrappedExecutor = new WrappedExecutor($responseWrapper);
        $wrappedExecutor->setHttpMethod(Method::POST);
        $wrappedExecutor->addHeader(
            "Content-Type",
            "application/x-www-form-urlencoded"
        );
        $atr = new RefreshTokenRequest($serverInformation->getAccessTokenUrl());
        $atr->setClientInformation($clientInformation);
        $atr->setRefreshToken($refreshToken);
        $atr->setRedirectURL($clientInformation->getSiteURL());
        $atr->execute($wrappedExecutor);
        $this->accessTokenResponse =  new AccessTokenResponse(
            $responseWrapper->getResponse()
        );
    }

    /**
     * Returns the result retained by this OAuth2 grant operation
     *
     * @return AccessTokenResponse Decoded token response retained after the
     * exchange
     */
    public function getResponse(): AccessTokenResponse
    {
        return $this->accessTokenResponse;
    }
}
