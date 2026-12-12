<?php

namespace Lucinda\OAuth2\DriverRequest;

use Lucinda\OAuth2\Client\Information as ClientInformation;
use Lucinda\OAuth2\Server\Information as ServerInformation;
use Lucinda\OAuth2\AuthorizationCode\Request as AuthorizationCodeRequest;
use Lucinda\OAuth2\RedirectionExecutor;

/**
 * Builds and retains the provider authorization URL during construction
 *
 * The result is a URL for the caller to navigate to; construction does not send
 * the browser redirect.
 */
final class AuthorizationCodeRequestWrapper
{
    /**
     * Authorization URL assembled from the application and provider settings
     */
    private string $redirectURL;

    /**
     * Builds the authorization URL from the supplied provider and client
     * settings
     *
     * @param ClientInformation $clientInformation Client credentials and
     * redirect settings for the application
     * @param ServerInformation $serverInformation Authorization, token and
     * profile endpoints for the provider
     * @param string $state Browser-bound correlation value for the
     * authorization attempt
     */
    public function __construct(
        ClientInformation $clientInformation,
        ServerInformation $serverInformation,
        string $state = ""
    ) {
        $this->execute($clientInformation, $serverInformation, $state);
    }

    /**
     * Builds the provider authorization URL and retains it
     *
     * @param ClientInformation $clientInformation Client credentials and
     * redirect settings for the application
     * @param ServerInformation $serverInformation Authorization, token and
     * profile endpoints for the provider
     * @param string $state Browser-bound correlation value for the
     * authorization attempt
     * @return void
     */
    private function execute(
        ClientInformation $clientInformation,
        ServerInformation $serverInformation,
        string $state
    ): void {
        $executor = new RedirectionExecutor();
        $acr = new AuthorizationCodeRequest(
            $serverInformation->getAuthorizationUrl()
        );
        $acr->setClientInformation($clientInformation);
        $acr->setRedirectURL($clientInformation->getSiteURL());
        $acr->setScope(implode(" ", $serverInformation->getScopes()));
        if ($state) {
            $acr->setState($state);
        }
        $acr->execute($executor);
        $this->redirectURL = $executor->getRedirectURL();
    }

    /**
     * Returns the result retained by this OAuth2 grant operation
     *
     * @return string Authorization URL to navigate to
     */
    public function getResponse(): string
    {
        return $this->redirectURL;
    }
}
