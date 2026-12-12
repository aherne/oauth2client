<?php

namespace Lucinda\OAuth2\AccessToken;

use Lucinda\OAuth2\Client\Information as ClientInformation;
use Lucinda\OAuth2\RequestExecutor;
use Lucinda\OAuth2\Exceptions\Client\Exception as ClientException;

/**
 * Encapsulates an access token request according to RFC6749
 */
final class Request implements \Lucinda\OAuth2\Request
{
    /**
     * Provider endpoint receiving the OAuth2 request
     */
    protected string $endpointURL;
    /**
     * Client credentials and redirect settings for the application
     */
    protected ?ClientInformation $clientInformation;
    /**
     * Authorization URL assembled from the application and provider settings
     */
    protected ?string $redirectURL;
    /**
     * Authorization code returned by the provider for the token exchange
     */
    protected ?string $code;

    /**
     * (Mandatory) Sets URL of access token endpoint @ Oauth2 Server
     *
     * @param string $endpointURL Provider endpoint receiving the OAuth2 request
     */
    public function __construct(string $endpointURL)
    {
        $this->endpointURL = $endpointURL;
    }

    /**
     * (Mandatory) Sets authorization code
     *
     * @param string $code Authorization code returned by the provider for the
     * token exchange
     */
    public function setCode(string $code): void
    {
        $this->code = $code;
    }

    /**
     * (Mandatory) Sets client information.
     *
     * @param ClientInformation $clientInformation Client credentials and
     * redirect settings for the application
     */
    public function setClientInformation(
        ClientInformation $clientInformation
    ): void {
        $this->clientInformation = $clientInformation;
    }

    /**
     * (Optional) Sets callback redirect URL to send access token to.
     *
     * @param string $redirectURL Authorization URL assembled from the
     * application and provider settings
     */
    public function setRedirectURL(string $redirectURL): void
    {
        $this->redirectURL = $redirectURL;
    }

    /**
     * Executes request.
     *
     * @param RequestExecutor $executor Performs request execution.
     * @throws ClientException If insufficient parameters are supplied to issue
     * a request.
     */
    public function execute(RequestExecutor $executor): void
    {
        if (
            !$this->clientInformation
                || !$this->clientInformation->getApplicationID()
        ) {
            throw new ClientException(
                "Client ID is required for access token requests!"
            );
        }
        if (!$this->code) {
            throw new ClientException(
                "Authorization code is required for access token requests!"
            );
        }
        $parameters = [];
        $parameters["grant_type"] = "authorization_code";
        $parameters["client_id"] = $this->clientInformation->getApplicationID();
        $parameters["code"] = $this->code;
        if ($this->clientInformation->getApplicationSecret()) {
            $parameters["client_secret"] = $this->clientInformation
                ->getApplicationSecret();
        }
        if ($this->redirectURL) {
            $parameters["redirect_uri"] = $this->redirectURL;
        }
        $executor->execute($this->endpointURL, $parameters);
    }
}
