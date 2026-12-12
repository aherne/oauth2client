<?php

namespace Test\Lucinda\OAuth2\Support;

/**
 * Supplies JSON response decoding for controlled OAuth2 requests
 */
class JsonResponseWrapper extends \Lucinda\OAuth2\ResponseWrapper
{
    /**
     * Evaluates wrap for the json response wrapper
     *
     * @param string $response Response captured from the API under test
     * @return void
     */
    public function wrap(string $response): void
    {
        $this->response = json_decode($response, true);
    }
}
