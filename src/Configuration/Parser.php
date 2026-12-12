<?php

namespace Lucinda\OAuth2\Configuration;

use Lucinda\OAuth2\Exceptions\Client\Exception as ClientException;

/**
 * Detects oauth2 information based on contents of <oauth2> XML tag
 */
final class Parser
{
    /**
     * XML element containing the settings consumed by this component
     */
    private \SimpleXMLElement $xml;
    /**
     * Configured OAuth2 clients indexed by provider name
     *
     * @var TagInfo[]
     */
    private array $drivers = [];

    /**
     * Kick-starts detection process.
     *
     * @param \SimpleXMLElement $xml XML element containing the settings
     * consumed by this component
     * @throws ClientException If XML is improperly configured.
     */
    public function __construct(\SimpleXMLElement $xml)
    {
        // set drivers
        $this->xml = $xml->oauth2;
        $this->setDrivers();
    }

    /**
     * Sets oauth2 drivers information based on XML
     *
     * @throws ClientException If XML is improperly configured.
     */
    private function setDrivers(): void
    {
        $list = $this->xml->xpath("driver");
        if (empty($list)) {
            throw new ClientException("No driver tag was found!");
        }
        foreach ($list as $element) {
            $information = new TagInfo($element);
            $this->drivers[] = $information;
        }
    }

    /**
     * Gets oauth2 drivers detected
     *
     * @return TagInfo[] Configured OAuth2 clients indexed by provider name
     */
    public function getDrivers(): array
    {
        return $this->drivers;
    }
}
