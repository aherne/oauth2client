<?php

namespace Lucinda\OAuth2\Vendor\Microsoft;

use Lucinda\OAuth2\ResponseWrapper;
use
    Lucinda\OAuth2\Vendor\Microsoft\ResponseWrapper as VendorResponseWrapper;
use Lucinda\OAuth2\Vendor\Microsoft\UserInfo\Extractor as VendorExtractor;
use Lucinda\OAuth2\Vendor\Microsoft\UserInfo\Requester as VendorRequester;
use Lucinda\OAuth2\UserInfo\Requester as UserInfoRequester;
use Lucinda\OAuth2\UserInfo\Extractor as UserInfoExtractor;

/**
 * Implements Facebook OAuth2 driver on top of \Lucinda\OAuth2\Driver
 * architecture
 */
final class Driver extends \Lucinda\OAuth2\Driver
{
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
