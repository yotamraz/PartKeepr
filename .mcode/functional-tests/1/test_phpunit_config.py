"""
Test: Verify PHPUnit 10.x configuration and test infrastructure.

Checks:
1. phpunit.xml.dist is valid XML with PHPUnit 10.x schema
2. No deprecated attributes (syntaxCheck, convertErrorsToExceptions, etc.)
3. No PHPUnit_Framework_TestCase references in test files
4. Test classes use namespaced PHPUnit\\Framework\\TestCase
"""
import subprocess
import os
import re
import xml.etree.ElementTree as ET
import pytest

WORKSPACE = "/l2l/workspace/PartKeepr"
PHPUNIT_CONFIG = f"{WORKSPACE}/app/phpunit.xml.dist"

# Deprecated PHPUnit 5.x attributes that should NOT exist in PHPUnit 10.x config
DEPRECATED_ATTRIBUTES = [
    "syntaxCheck",
    "convertErrorsToExceptions",
    "convertNoticesToExceptions",
    "convertWarningsToExceptions",
]


class TestPhpunitConfig:
    """Verify phpunit.xml.dist is valid for PHPUnit 10.x."""

    def test_phpunit_config_is_valid_xml(self):
        tree = ET.parse(PHPUNIT_CONFIG)
        root = tree.getroot()
        assert root.tag == "phpunit", (
            f"Root element should be 'phpunit', got '{root.tag}'"
        )

    def test_phpunit_schema_is_10x(self):
        tree = ET.parse(PHPUNIT_CONFIG)
        root = tree.getroot()
        schema = root.attrib.get(
            "{http://www.w3.org/2001/XMLSchema-instance}noNamespaceSchemaLocation", ""
        )
        assert "10." in schema or "10" in schema, (
            f"PHPUnit schema should reference version 10.x, got: {schema}"
        )

    @pytest.mark.parametrize("attr", DEPRECATED_ATTRIBUTES)
    def test_no_deprecated_attribute(self, attr):
        tree = ET.parse(PHPUNIT_CONFIG)
        root = tree.getroot()
        assert attr not in root.attrib, (
            f"Deprecated attribute '{attr}' should not be in phpunit.xml.dist. "
            f"This was removed in PHPUnit 10.x."
        )

    def test_has_testsuites(self):
        tree = ET.parse(PHPUNIT_CONFIG)
        root = tree.getroot()
        testsuites = root.find("testsuites")
        assert testsuites is not None, (
            "phpunit.xml.dist must have a <testsuites> element"
        )

    def test_has_source_element_instead_of_filter(self):
        """PHPUnit 10.x uses <source> instead of <filter>."""
        tree = ET.parse(PHPUNIT_CONFIG)
        root = tree.getroot()
        source = root.find("source")
        filter_elem = root.find("filter")
        assert source is not None, (
            "phpunit.xml.dist must have <source> element (PHPUnit 10.x format)"
        )
        assert filter_elem is None, (
            "phpunit.xml.dist should not have <filter> element "
            "(deprecated in PHPUnit 10.x, replaced by <source>)"
        )

    def test_bootstrap_points_to_autoload(self):
        tree = ET.parse(PHPUNIT_CONFIG)
        root = tree.getroot()
        bootstrap = root.attrib.get("bootstrap", "")
        assert "autoload" in bootstrap, (
            f"bootstrap should reference vendor/autoload.php, got: {bootstrap}"
        )


class TestPhpTestClasses:
    """Verify test classes use namespaced PHPUnit\\Framework\\TestCase."""

    def test_no_legacy_phpunit_class_references(self):
        """No test files should reference PHPUnit_Framework_TestCase."""
        result = subprocess.run(
            ["grep", "-r", "PHPUnit_Framework_TestCase",
             f"{WORKSPACE}/src"],
            capture_output=True,
            text=True,
            timeout=30,
        )
        assert result.returncode != 0 or result.stdout.strip() == "", (
            f"Found legacy PHPUnit_Framework_TestCase references:\n{result.stdout}"
        )

    def test_web_test_case_extends_liip(self):
        """WebTestCase should extend Liip\\FunctionalTestBundle\\Test\\WebTestCase."""
        filepath = f"{WORKSPACE}/src/PartKeepr/CoreBundle/Tests/WebTestCase.php"
        if os.path.exists(filepath):
            with open(filepath, "r") as f:
                content = f.read()
            assert "Liip\\FunctionalTestBundle\\Test\\WebTestCase" in content, (
                "WebTestCase should extend Liip FunctionalTestBundle WebTestCase"
            )
