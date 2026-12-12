<?php

namespace Lucinda\OAuth2\Client;

/**
 * Encapsulates information about OAuth2 client.
 */
final class Information
{
    /**
     * OAuth2 client identifier registered with the provider
     */
    private string $appID;
    /**
     * OAuth2 client secret registered with the provider
     */
    private string $appSecret;
    /**
     * Application callback URL registered with the OAuth2 provider
     */
    private string $siteURL;

    /**
     * Saves information about OAuth2 Client APP
     *
     * @param string $clientID Unique id of client app on OAuth2 vendor
     * @param string $clientSecret Secret key of client app on OAuth2 vendor
     * @param string $siteURL Callback url on client app OAuth2 vendor must
     * redirect authorization codes
     */
    public function __construct(
        string $clientID,
        string $clientSecret,
        string $siteURL
    ) {
        $this->appID = $clientID;
        $this->appSecret = $clientSecret;
        $this->siteURL = $siteURL;
    }

    /**
     * Gets unique client/application ID.
     *
     * @return string OAuth2 client identifier registered with the provider
     */
    public function getApplicationID(): string
    {
        return $this->appID;
    }

    /**
     * Gets private client secret.
     *
     * @return string OAuth2 client secret registered with the provider
     */
    public function getApplicationSecret(): string
    {
        return $this->appSecret;
    }

    /**
     * Gets client default callback URL.
     *
     * @return string Application callback URL registered with the OAuth2
     * provider
     */
    public function getSiteURL(): string
    {
        return $this->siteURL;
    }
}
