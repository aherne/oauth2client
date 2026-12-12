<?php

namespace Lucinda\OAuth2\Vendor\GitHub;

use Lucinda\OAuth2\Exceptions\Server\Exception as ServerException;

/**
 * Implements parsing of GitHub OAUTH2 API response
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
            // error when authorization code is invalid
            parse_str($response, $result);
            $exception = new ServerException($result["error"]);
            $exception->setErrorCode($result["error"]);
            $exception->setErrorDescription($result["error_description"]);
            $exception->setErrorURL($result["error_uri"]);
            throw $exception;
        } elseif (!empty($result["message"])) {
            // error when access token is invalid or in retrieving resource
            throw new ServerException($result["message"]);
        }
        $this->response = $result;
    }
}
