<?php

namespace Lucinda\OAuth2;

use Lucinda\OAuth2\Exceptions\Client\Exception as ClientException;
use Lucinda\OAuth2\Exceptions\Server\Exception as ServerException;
use Lucinda\URL\Request as UrlRequest;
use Lucinda\URL\Exceptions\FileNotFoundException;
use Lucinda\URL\Request\Method;

/**
 * Implements an executor on top of cURL implementing OAuth2 request execution
 * rules in accordance to RFC6749.
 */
final class WrappedExecutor implements RequestExecutor
{
    /**
     * Provider adapter used to decode response fields
     */
    protected ResponseWrapper $responseWrapper;
    /**
     * HTTP verb used for the outgoing provider request
     */
    protected Method $httpMethod;
    /**
     * Header values indexed by name
     *
     * @var array<string,string>
     */
    protected array $headers = [];
    /**
     * User-agent identifier reported by the client
     */
    protected string $userAgent = "";

    /**
     * Saves object received to be used in issuing requests to OAuth2 vendor
     *
     * @param ResponseWrapper $responseWrapper Provider adapter used to decode
     * response fields
     */
    public function __construct(ResponseWrapper $responseWrapper)
    {
        $this->responseWrapper = $responseWrapper;
    }

    /**
     * Sets request http method
     *
     * @param Method $httpMethod HTTP verb used for the outgoing provider
     * request
     */
    public function setHttpMethod(Method $httpMethod = Method::POST): void
    {
        $this->httpMethod = $httpMethod;
    }

    /**
     * Sets request user agent
     *
     * @param string $userAgent User-agent identifier reported by the client
     */
    public function setUserAgent(string $userAgent): void
    {
        $this->userAgent = $userAgent;
    }

    /**
     * Adds header to request
     *
     * @param string $name Display name supplied by the remote account profile
     * @param string $value Value associated with the selected entry
     */
    public function addHeader(string $name, string $value): void
    {
        $this->headers[$name] = $value;
    }

    /**
     * Executes request
     *
     * @param string $url OAuth2 server endpoint url.
     * @param array<string, mixed> $parameters Associative array of parameters
     * to send.
     * @throws ClientException If execute cannot complete with the supplied
     * dependencies
     * @throws ServerException If execute cannot complete with the supplied
     * dependencies
     * @throws FileNotFoundException If the selected file is missing or cannot
     * be read
     */
    public function execute(string $url, array $parameters): void
    {
        try {
            $request = new UrlRequest();
            $request->setMethod($this->httpMethod);
            if ($this->httpMethod == Method::POST) {
                $request->setParameters($parameters);
                $request->setURL($url);
            } else {
                $request->setURL(
                    $url . ($parameters ? "?" . http_build_query(
                        $parameters
                    ) : "")
                );
            }
            $headers = $request->setHeaders();
            if ($this->userAgent) {
                $headers->setUserAgent($this->userAgent);
            }
            foreach ($this->headers as $name => $value) {
                $headers->addCustomHeader($name, $value);
            }
            $response = $request->execute();
            $this->responseWrapper->wrap($response->getBody());
        } catch (\Lucinda\URL\Exceptions\Request\Exception $e) {
            throw new ClientException($e->getMessage());
        } catch (\Lucinda\URL\Exceptions\Response\Exception $e) {
            throw new ServerException($e->getMessage(), $e->getCode());
        }
    }
}
