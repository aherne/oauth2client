<?php

namespace Lucinda\OAuth2\Vendor\GitHub;

use Lucinda\OAuth2\ResponseWrapper;
use Lucinda\OAuth2\Vendor\GitHub\ResponseWrapper as VendorResponseWrapper;
use Lucinda\OAuth2\Vendor\GitHub\UserInfo\Extractor as VendorExtractor;
use Lucinda\OAuth2\Vendor\GitHub\UserInfo\Requester as VendorRequester;
use Lucinda\OAuth2\UserInfo\Requester as UserInfoRequester;
use Lucinda\OAuth2\UserInfo\Extractor as UserInfoExtractor;

/**
 * Implements Facebook OAuth2 driver on top of \Lucinda\OAuth2\Driver
 * architecture
 */
final class Driver extends \Lucinda\OAuth2\Driver
{
    /**
     * Application identifier included in provider or system-log requests
     */
    private string $applicationName = "";

    /**
     * Captures the application name sent in provider request headers
     *
     * @param string $applicationName Application identifier included in
     * provider or system-log requests
     * @return void
     */
    public function setApplicationName(string $applicationName): void
    {
        $this->applicationName = $applicationName;
    }

    /**
     * Creates the provider adapter used to decode OAuth2 responses
     *
     * @return ResponseWrapper Provider-specific response decoder
     */
    protected function getResponseWrapper(): ResponseWrapper
    {
        return new VendorResponseWrapper();
    }

    /**
     * Creates the adapter that retrieves this provider's account profile
     *
     * @return UserInfoRequester Provider profile request adapter
     */
    protected function getUserInfoRequester(): UserInfoRequester
    {
        return new VendorRequester();
    }

    /**
     * Creates the adapter that normalizes this provider's account profile
     *
     * @return UserInfoExtractor Provider profile normalization adapter
     */
    protected function getUserInfoExtractor(): UserInfoExtractor
    {
        return new VendorExtractor();
    }
}
