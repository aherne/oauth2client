<?php

namespace Lucinda\OAuth2;

/**
 * Retains the normalized remote account identity returned by an OAuth2 vendor
 *
 * The provider extractor constructs this value after decoding the profile
 * response. Its accessors do not initiate network or persistence operations.
 */
final class UserInfo
{
    /**
     * Provider-specific stable account identifier
     */
    private string|int $id;
    /**
     * Display name supplied by the remote account profile
     */
    private string $name;
    /**
     * Email address supplied by the profile, or empty when unavailable
     */
    private string $email;

    /**
     * Captures the normalized identity extracted from the remote profile
     *
     * @param string|int $id Provider-specific stable account identifier
     * @param string $name Display name supplied by the remote account profile
     * @param string $email Email address supplied by the profile, or empty when
     * unavailable
     */
    public function __construct(string|int $id, string $name, string $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    /**
     * Returns the retained id
     *
     * @return string|int Provider-specific stable account identifier
     */
    public function getId(): string|int
    {
        return $this->id;
    }

    /**
     * Returns the retained name
     *
     * @return string Display name supplied by the remote account profile
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Returns the retained email
     *
     * @return string Email address supplied by the profile, or empty when
     * unavailable
     */
    public function getEmail(): string
    {
        return $this->email;
    }
}
