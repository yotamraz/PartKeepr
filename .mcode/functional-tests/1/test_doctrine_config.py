"""
Test: Verify Doctrine ORM dual-driver configuration in config_doctrine.yml.

Checks that:
1. auto_mapping is enabled (for annotation-based bundles not yet converted)
2. 10 explicit type:attribute mappings exist (9 converted bundles + gedmo_tree)
3. The gedmo_tree mapping has correct type, prefix, and dir
"""
import pytest

WORKSPACE = "/l2l/workspace/PartKeepr"
CONFIG_FILE = f"{WORKSPACE}/app/config/config_doctrine.yml"


def read_config():
    with open(CONFIG_FILE, "r") as f:
        return f.read()


# The 9 converted bundle mappings that should have type: attribute
CONVERTED_BUNDLE_MAPPINGS = [
    "PartKeeprCoreBundle",
    "PartKeeprCategoryBundle",
    "PartKeeprSiPrefixBundle",
    "PartKeeprUnitBundle",
    "PartKeeprStockBundle",
    "PartKeeprCronLoggerBundle",
    "PartKeeprSystemPreferenceBundle",
    "PartKeeprTipOfTheDayBundle",
    "PartKeeprFrontendBundle",
]


class TestDoctrineConfig:
    """Verify Doctrine ORM config has dual-driver setup."""

    def test_auto_mapping_enabled(self):
        content = read_config()
        assert "auto_mapping: true" in content, (
            "config_doctrine.yml must have auto_mapping: true for "
            "annotation-based bundles not yet converted"
        )

    @pytest.mark.parametrize("bundle_name", CONVERTED_BUNDLE_MAPPINGS)
    def test_bundle_has_attribute_mapping(self, bundle_name):
        content = read_config()
        assert bundle_name in content, (
            f"{bundle_name} must be listed in Doctrine ORM mappings"
        )
        # Verify the bundle has type: attribute
        # Find the bundle section and check for type: attribute
        lines = content.split("\n")
        found_bundle = False
        found_type = False
        for i, line in enumerate(lines):
            if bundle_name + ":" in line:
                found_bundle = True
                # Check the next few lines for type: attribute
                for j in range(i + 1, min(i + 5, len(lines))):
                    if "type: attribute" in lines[j]:
                        found_type = True
                        break
                    # If we hit another mapping entry, stop
                    if lines[j].strip() and not lines[j].startswith(" " * 10):
                        if ":" in lines[j] and "type" not in lines[j]:
                            break
                break
        assert found_bundle, f"{bundle_name} mapping not found in config"
        assert found_type, (
            f"{bundle_name} must have 'type: attribute' in its mapping config"
        )

    def test_gedmo_tree_mapping_exists(self):
        content = read_config()
        assert "gedmo_tree:" in content, (
            "config_doctrine.yml must have a gedmo_tree mapping"
        )

    def test_gedmo_tree_has_attribute_type(self):
        content = read_config()
        lines = content.split("\n")
        in_gedmo = False
        found_type = False
        for line in lines:
            if "gedmo_tree:" in line:
                in_gedmo = True
                continue
            if in_gedmo:
                if "type: attribute" in line:
                    found_type = True
                    break
                if line.strip() and not line.startswith(" "):
                    break
        assert found_type, (
            "gedmo_tree mapping must have type: attribute"
        )

    def test_gedmo_tree_has_correct_prefix(self):
        content = read_config()
        assert "Gedmo\\Tree\\Entity" in content, (
            "gedmo_tree mapping must have prefix: Gedmo\\Tree\\Entity"
        )

    def test_total_attribute_mappings_count(self):
        """There should be exactly 10 type: attribute mappings
        (9 converted bundles + gedmo_tree)."""
        content = read_config()
        count = content.count("type: attribute")
        assert count == 10, (
            f"Expected 10 'type: attribute' mappings "
            f"(9 bundles + gedmo_tree), found {count}"
        )

    def test_stof_doctrine_extensions_tree_enabled(self):
        content = read_config()
        assert "tree: true" in content, (
            "stof_doctrine_extensions must have tree: true"
        )
