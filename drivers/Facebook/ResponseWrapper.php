<?php

namespace Lucinda\OAuth2\Vendor\Facebook;

use Lucinda\OAuth2\Exceptions\Server\Exception as ServerException;

/**
 * Implements parsing of Facebook OAUTH2 API response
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
            $exception = new ServerException($result["error"]["message"]);
            $exception->setErrorCode($result["error"]["code"]);
            $exception->setErrorDescription($result["error"]["message"]);
            throw $exception;
        }
        $this->response = $result;
    }
}
