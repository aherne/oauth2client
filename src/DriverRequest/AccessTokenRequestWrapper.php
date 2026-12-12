<?php

namespace Lucinda\OAuth2\DriverRequest;

use Lucinda\OAuth2\ResponseWrapper;
use Lucinda\OAuth2\AccessToken\Request as AccessTokenRequest;
use Lucinda\OAuth2\AccessToken\Response as AccessTokenResponse;
use Lucinda\OAuth2\Client\Information as ClientInformation;
use Lucinda\OAuth2\Server\Information as ServerInformation;
use Lucinda\OAuth2\WrappedExecutor;
use Lucinda\URL\Request\Method;

/**
 * Exchanges an authorization code during construction and retains the token
 * response
 *
 * The exchange is synchronous: callers receive an instance only after transport
 * and response decoding complete successfully.
 */
final class AccessTokenRequestWrapper
{
    /**
     * Decoded token response retained after the synchronous exchange
     */
    private AccessTokenResponse $accessTokenResponse;

    /**
     * Performs the authorization-code exchange and captures the token response
     *
     * @param ClientInformation $clientInformation Client credentials and
     * redirect settings for the application
     * @param ServerInformation $serverInformation Authorization, token and
     * profile endpoints for the provider
     * @param ResponseWrapper $responseWrapper Provider adapter used to decode
     * response fields
     * @param string $authorizationCode Authorization code returned by the
     * provider redirect
     * @throws \Throwable If transport, provider response validation or token
     * decoding fails
     */
    public function __construct(
        ClientInformation $clientInformation,
        ServerInformation $serverInformation,
        ResponseWrapper $responseWrapper,
        string $authorizationCode
    ) {
        $this->execute(
            $clientInformation,
            $serverInformation,
            $responseWrapper,
            $authorizationCode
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
     * @param string $authorizationCode Authorization code returned by the
     * provider redirect
     * @return void
     * @throws \Throwable If transport, provider response validation or token
     * decoding fails
     */
    private function execute(
        ClientInformation $clientInformation,
        ServerInformation $serverInformation,
        ResponseWrapper $responseWrapper,
        string $authorizationCode
    ): void {
        $wrappedExecutor = new WrappedExecutor($responseWrapper);
        $wrappedExecutor->setHttpMethod(Method::POST);
        $wrappedExecutor->addHeader(
            "Content-Type",
            "application/x-www-form-urlencoded"
        );
        $atr = new AccessTokenRequest($serverInformation->getAccessTokenUrl());
        $atr->setClientInformation($clientInformation);
        $atr->setCode($authorizationCode);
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
