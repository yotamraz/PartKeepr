"""
Test: Verify composer.json validity and PHP 8.1+ constraint.

Checks:
1. composer.json is valid JSON
2. PHP constraint is >=8.1
3. Key dependency versions are correct for the migration
"""
import json
import pytest

WORKSPACE = "/l2l/workspace/PartKeepr"
COMPOSER_FILE = f"{WORKSPACE}/composer.json"


def load_composer():
    with open(COMPOSER_FILE, "r") as f:
        return json.load(f)


class TestComposerJson:
    """Verify composer.json is valid and has correct constraints."""

    def test_valid_json(self):
        """composer.json must be valid JSON."""
        with open(COMPOSER_FILE, "r") as f:
            data = json.load(f)
        assert isinstance(data, dict), "composer.json should be a JSON object"

    def test_php_constraint_is_8_1(self):
        data = load_composer()
        php_constraint = data.get("require", {}).get("php", "")
        assert "8.1" in php_constraint, (
            f"PHP constraint should require >=8.1, got: {php_constraint}"
        )

    def test_doctrine_orm_version(self):
        data = load_composer()
        orm_version = data.get("require", {}).get("doctrine/orm", "")
        assert orm_version != "", "doctrine/orm must be in require"
        # Should be ^2.14 or higher
        assert "2.14" in orm_version or "2.15" in orm_version or "2.16" in orm_version or "3." in orm_version, (
            f"doctrine/orm should be ^2.14+, got: {orm_version}"
        )

    def test_symfony_version(self):
        data = load_composer()
        sf_version = data.get("require", {}).get("symfony/symfony", "")
        assert "5.4" in sf_version, (
            f"symfony/symfony should be 5.4.*, got: {sf_version}"
        )

    def test_fos_rest_bundle_version(self):
        data = load_composer()
        fos_version = data.get("require", {}).get(
            "friendsofsymfony/rest-bundle", ""
        )
        assert fos_version != "", "friendsofsymfony/rest-bundle must be in require"
        assert "3" in fos_version, (
            f"friendsofsymfony/rest-bundle should be ^3.0, got: {fos_version}"
        )

    def test_phpunit_version(self):
        data = load_composer()
        phpunit_version = data.get("require-dev", {}).get("phpunit/phpunit", "")
        if not phpunit_version:
            phpunit_version = data.get("require", {}).get("phpunit/phpunit", "")
        assert phpunit_version != "", "phpunit/phpunit must be in require or require-dev"
        assert "10" in phpunit_version, (
            f"phpunit/phpunit should be ^10.0, got: {phpunit_version}"
        )

    def test_has_name_field(self):
        data = load_composer()
        assert "name" in data, "composer.json must have a name field"
        assert data["name"] == "partkeepr/partkeepr", (
            f"Package name should be partkeepr/partkeepr, got: {data['name']}"
        )

    def test_has_required_sections(self):
        data = load_composer()
        assert "require" in data, "composer.json must have a require section"
        assert "autoload" in data or "autoload-dev" in data, (
            "composer.json should have autoload or autoload-dev section"
        )
