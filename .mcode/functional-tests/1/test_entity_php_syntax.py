"""
Test: PHP syntax validation for all 11 converted entity files.

Verifies that each entity file passes `php -l` (lint check), confirming
the PHP 8.1 attribute syntax is valid and parseable.
"""
import subprocess
import pytest

WORKSPACE = "/l2l/workspace/PartKeepr"

ENTITY_FILES = [
    "src/PartKeepr/CoreBundle/Entity/BaseEntity.php",
    "src/PartKeepr/CoreBundle/Entity/SystemNotice.php",
    "src/PartKeepr/CategoryBundle/Entity/AbstractCategory.php",
    "src/PartKeepr/SiPrefixBundle/Entity/SiPrefix.php",
    "src/PartKeepr/UnitBundle/Entity/Unit.php",
    "src/PartKeepr/StockBundle/Entity/StockEntry.php",
    "src/PartKeepr/CronLoggerBundle/Entity/CronLogger.php",
    "src/PartKeepr/SystemPreferenceBundle/Entity/SystemPreference.php",
    "src/PartKeepr/TipOfTheDayBundle/Entity/TipOfTheDay.php",
    "src/PartKeepr/TipOfTheDayBundle/Entity/TipOfTheDayHistory.php",
    "src/PartKeepr/FrontendBundle/Entity/GridPreset.php",
]


def run_php_lint(filepath):
    """Run php -l on a file and return the result."""
    full_path = f"{WORKSPACE}/{filepath}"
    result = subprocess.run(
        ["php", "-l", full_path],
        capture_output=True,
        text=True,
        timeout=30,
    )
    return result


class TestEntityPhpSyntax:
    """Verify all 11 converted entity files pass PHP syntax check."""

    @pytest.mark.parametrize("entity_file", ENTITY_FILES, ids=[
        f.split("/")[-1].replace(".php", "") for f in ENTITY_FILES
    ])
    def test_php_lint_passes(self, entity_file):
        result = run_php_lint(entity_file)
        assert result.returncode == 0, (
            f"PHP lint failed for {entity_file}:\n"
            f"stdout: {result.stdout}\nstderr: {result.stderr}"
        )
        assert "No syntax errors" in result.stdout, (
            f"Expected 'No syntax errors' in output for {entity_file}, "
            f"got: {result.stdout}"
        )
