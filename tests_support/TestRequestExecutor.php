<?php

namespace Test\Lucinda\OAuth2\Support;

/**
 * Captures provider request parameters and returns controlled responses
 */
class TestRequestExecutor implements \Lucinda\OAuth2\RequestExecutor
{
    /**
     * Resource URL used for the outgoing request
     */
    private string $url = "";
    /**
     * Request input values indexed by parameter name
     */
    private array $parameters = [];

    /**
     * Evaluates execute for the test request executor
     *
     * @param string $url Resource URL used for the outgoing request
     * @param array $parameters Request input values indexed by parameter name
     * @return void
     */
    public function execute(string $url, array $parameters): void
    {
        $this->url = $url;
        $this->parameters = $parameters;
    }

    /**
     * Returns the retained url
     *
     * @return string Resource URL used for the outgoing request
     */
    public function getURL(): string
    {
        return $this->url;
    }

    /**
     * Returns the retained parameters
     *
     * @return array<array-key, mixed> Request input values indexed by parameter
     * name
     */
    public function getParameters(): array
    {
        return $this->parameters;
    }
}
