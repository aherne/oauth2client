<?php

namespace Lucinda\OAuth2\Vendor\GitHub\UserInfo;

use Lucinda\OAuth2\UserInfo;
use Lucinda\OAuth2\UserInfo\Extractor as ExtractorInterface;

/**
 * Normalizes GitHub profile fields into the OAuth2 account value
 *
 * Conversion reads the supplied payload; profile transport belongs to the
 * provider requester.
 */
final class Extractor implements ExtractorInterface
{
    /**
     * Extracts the provider account identifier, name and available email
     *
     * @param array $data Provider response fields keyed by their JSON property
     * names
     * @return UserInfo Normalized provider account identity
     */
    public function convert(array $data): UserInfo
    {
        return new UserInfo(
            $data[0]["id"],
            $data[0]["name"],
            $data[1]["email"] ?? ""
        );
    }
}
