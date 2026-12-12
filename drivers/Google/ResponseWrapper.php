<?php

namespace Lucinda\OAuth2\Vendor\Google;

use Lucinda\OAuth2\Exceptions\Server\Exception as ServerException;

/**
 * Implements parsing of Google OAUTH2 API response
 */
final class ResponseWrapper extends \Lucinda\OAuth2\ResponseWrapper
{
    /**
     * Parses response received from OAuth2 server.
     *
     * @param string $response Response whose status, headers or body are being
     * inspected or changed
     * @throws ServerException If wrap cannot complete with the supplied
     * dependencies
     */
    public function wrap(string $response): void
    {
        $result = json_decode($response, true);
        if (json_last_error() != JSON_ERROR_NONE) {
            throw new ServerException(json_last_error_msg());
        }
        if (!empty($result["error"])) {
            if (isset($result["error"]["message"])) {
                // error when retrieving resource
                $exception = new ServerException($result["error"]["message"]);
                $exception->setErrorCode($result["error"]["code"]);
                $exception->setErrorDescription($result["error"]["message"]);
                throw $exception;
            } elseif (isset($result["error_description"])) {
                // error when authorization code was already redeemed
                $exception = new ServerException($result["error_description"]);
                $exception->setErrorCode($result["error"]);
                $exception->setErrorDescription($result["error_description"]);
                throw $exception;
            } else {
                // error when authorization code is incorrect
                throw new ServerException($result["error"]);
            }
        }
        $this->response = $result;
    }
}
