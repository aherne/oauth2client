<?php

namespace Lucinda\OAuth2\Configuration;

use Lucinda\OAuth2\Exceptions\Client\Exception as ClientException;

/**
 * Encapsulates information about oauth2 provider detected from a &lt;driver&gt;
 * tag
 */
final class TagInfo
{
    /**
     * Configured database driver identifier
     */
    private string $driverName;
    /**
     * OAuth2 client identifier registered with the provider
     */
    private string $clientId;
    /**
     * OAuth2 client secret registered with the provider
     */
    private string $clientSecret;
    /**
     * Application callback URL registered with the OAuth2 provider
     */
    private string $callbackUrl;
    /**
     * Application identifier included in provider or system-log requests
     */
    private ?string $applicationName = null;

    /**
     * Starts detection process
     *
     * @param  \SimpleXMLElement $element Pointer to tag content
     * @throws ClientException If XML is improperly configured.
     */
    public function __construct(\SimpleXMLElement $element)
    {
        $this->driverName = (string) $element["name"];
        $this->clientId = (string) $element["client_id"];
        $this->clientSecret = (string) $element["client_secret"];
        $this->callbackUrl = (string) $element["callback"];
        if (
            !$this->driverName || !$this->clientId || !$this->clientSecret
                || !$this->callbackUrl
        ) {
            throw new ClientException(
                "Attributes are mandatory for 'driver' @ 'oauth2' " .
                    "tag: name, client_id, client_secret, callback"
            );
        }
        if ($this->driverName == "GitHub") {
            $this->applicationName = (string) $element["application_name"];
            if (!$this->applicationName) {
                throw new ClientException(
                    "Attribute 'application_name' is mandatory for " .
                        "GitHub 'driver' @ 'oauth2' tag!"
                );
            }
        }
    }

    /**
     * Gets name of vendor
     *
     * @return string Configured database driver identifier
     */
    public function getDriverName(): string
    {
        return $this->driverName;
    }

    /**
     * Gets client id to send to vendor in order to obtain an authorization code
     *
     * @return string OAuth2 client identifier registered with the provider
     */
    public function getClientId(): string
    {
        return $this->clientId;
    }

    /**
     * Gets client secret to use in converting authorization code to access
     * token
     *
     * @return string OAuth2 client secret registered with the provider
     */
    public function getClientSecret(): string
    {
        return $this->clientSecret;
    }

    /**
     * Gets relative url vendor will use to send authorization code
     *
     * @return string Application callback URL registered with the OAuth2
     * provider
     */
    public function getCallbackUrl()
    {
        return $this->callbackUrl;
    }

    /**
     * Gets application name (requirement when GitHub is used)
     *
     * @return string | NULL Application identifier included in provider or
     * system-log requests
     */
    public function getApplicationName(): ?string
    {
        return $this->applicationName;
    }
}
