<?php

namespace Lucinda\OAuth2\UserInfo;

use Lucinda\OAuth2\UserInfo;

/**
 * Converts a provider-specific profile response into a normalized remote
 * identity
 */
interface Extractor
{
    /**
     * Extracts the provider account identifier, name and available email
     *
     * @param array $data Provider response fields keyed by their JSON property
     * names
     * @return UserInfo Normalized provider account identity
     */
    public function convert(array $data): UserInfo;
}
