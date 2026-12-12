<?php

namespace Test\Lucinda\OAuth2\Support;

/**
 * Loads package fixtures used by controlled OAuth2 provider tests
 */
class Fixtures
{
    /**
     * Evaluates path for the fixtures
     *
     * @param string $relativePath Fixture path resolved beneath the package's
     * test directory
     * @return string Resolved path produced by this fixtures
     */
    public static function path(string $relativePath): string
    {
        return dirname(__DIR__) . '/tests_config/fixtures/' . $relativePath;
    }

    /**
     * Evaluates url for the fixtures
     *
     * @param string $relativePath Fixture path resolved beneath the package's
     * test directory
     * @return string Resolved url produced by this fixtures
     */
    public static function url(string $relativePath): string
    {
        return "file://" . self::path($relativePath);
    }

    /**
     * Builds or loads the XML settings used by the fixture
     *
     * @param string $relativePath Fixture path resolved beneath the package's
     * test directory
     * @return \SimpleXMLElement Resolved xml produced by this fixtures
     */
    public static function xml(
        string $relativePath = "oauth2.xml"
    ): \SimpleXMLElement {
        return simplexml_load_file(self::path($relativePath));
    }
}
