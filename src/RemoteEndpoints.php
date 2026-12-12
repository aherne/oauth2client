<?php

namespace Lucinda\OAuth2;

use Lucinda\OAuth2\Exceptions\Client\Exception as ClientException;
use Lucinda\OAuth2\Server\Information as ServerInformation;

/**
 * Loads provider endpoint definitions and selects them by vendor name
 *
 * Construction reads the package endpoint catalog. Lookups reuse those
 * definitions rather than issuing provider requests.
 */
final class RemoteEndpoints
{
    /**
     * Provider endpoint definitions indexed by vendor name
     */
    private array $endpoints;

    /**
     * Loads the package endpoint catalog into provider-indexed definitions
     */
    public function __construct()
    {
        $json = json_decode(
            file_get_contents(dirname(__DIR__) . "/endpoints.json"),
            true
        );
        foreach ($json as $vendor => $info) {
            $this->endpoints[$vendor] = new ServerInformation($info);
        }
    }

    /**
     * Checks whether endpoint settings exist for the requested provider
     *
     * @param string $string Provider name used to select the endpoint catalog
     * entry
     * @return bool True when endpoint configuration exists for the provider
     */
    public function has(string $string): bool
    {
        return isset($this->endpoints[$string]);
    }

    /**
     * Returns the endpoint settings registered for the provider
     *
     * @param string $vendor Provider name used to select the endpoint catalog
     * entry
     * @return ServerInformation Value selected by the supplied key, or the
     * operation-specific fallback
     */
    public function get(string $vendor): ServerInformation
    {
        return $this->endpoints[$vendor];
    }
}
