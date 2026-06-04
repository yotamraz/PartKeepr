"""
Test: Verify old annotation patterns are removed from all 11 converted entity files.

Checks that @ORM\\, @Gedmo\\, @Groups, and @Assert\\ annotation patterns
are no longer present in the converted files (outside of docblock comments
that describe parameters, not metadata).
"""
import re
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

# Old annotation patterns that should NOT appear in converted files.
# These are metadata annotations used inside docblocks like /** @ORM\Entity */
OLD_ANNOTATION_PATTERNS = [
    (r'@ORM\\', "@ORM\\ annotation"),
    (r'@Gedmo\\', "@Gedmo\\ annotation"),
    (r'@Groups\s*\(', "@Groups annotation"),
    (r'@Assert\\', "@Assert\\ annotation"),
]


def read_file(filepath):
    """Read file contents."""
    full_path = f"{WORKSPACE}/{filepath}"
    with open(full_path, "r") as f:
        return f.read()


class TestAnnotationRemoval:
    """Verify old annotation patterns are fully removed from converted entities."""

    @pytest.mark.parametrize("entity_file", ENTITY_FILES, ids=[
        f.split("/")[-1].replace(".php", "") for f in ENTITY_FILES
    ])
    def test_no_orm_annotations(self, entity_file):
        content = read_file(entity_file)
        matches = re.findall(r'@ORM\\', content)
        assert len(matches) == 0, (
            f"Found {len(matches)} @ORM\\ annotations in {entity_file}. "
            f"All should be converted to #[ORM\\...] attributes."
        )

    @pytest.mark.parametrize("entity_file", [
        "src/PartKeepr/CategoryBundle/Entity/AbstractCategory.php",
    ], ids=["AbstractCategory"])
    def test_no_gedmo_annotations(self, entity_file):
        content = read_file(entity_file)
        matches = re.findall(r'@Gedmo\\', content)
        assert len(matches) == 0, (
            f"Found {len(matches)} @Gedmo\\ annotations in {entity_file}. "
            f"All should be converted to #[Gedmo\\...] attributes."
        )

    @pytest.mark.parametrize("entity_file", [
        "src/PartKeepr/CoreBundle/Entity/SystemNotice.php",
        "src/PartKeepr/CategoryBundle/Entity/AbstractCategory.php",
        "src/PartKeepr/SiPrefixBundle/Entity/SiPrefix.php",
        "src/PartKeepr/UnitBundle/Entity/Unit.php",
        "src/PartKeepr/StockBundle/Entity/StockEntry.php",
        "src/PartKeepr/TipOfTheDayBundle/Entity/TipOfTheDay.php",
        "src/PartKeepr/TipOfTheDayBundle/Entity/TipOfTheDayHistory.php",
        "src/PartKeepr/FrontendBundle/Entity/GridPreset.php",
        "src/PartKeepr/SystemPreferenceBundle/Entity/SystemPreference.php",
    ], ids=[
        "SystemNotice", "AbstractCategory", "SiPrefix", "Unit",
        "StockEntry", "TipOfTheDay", "TipOfTheDayHistory",
        "GridPreset", "SystemPreference",
    ])
    def test_no_groups_annotations(self, entity_file):
        content = read_file(entity_file)
        matches = re.findall(r'@Groups\s*\(', content)
        assert len(matches) == 0, (
            f"Found {len(matches)} @Groups annotations in {entity_file}. "
            f"All should be converted to #[Groups(...)] attributes."
        )

    @pytest.mark.parametrize("entity_file", [
        "src/PartKeepr/SiPrefixBundle/Entity/SiPrefix.php",
        "src/PartKeepr/UnitBundle/Entity/Unit.php",
    ], ids=["SiPrefix", "Unit"])
    def test_no_assert_annotations(self, entity_file):
        content = read_file(entity_file)
        matches = re.findall(r'@Assert\\', content)
        assert len(matches) == 0, (
            f"Found {len(matches)} @Assert\\ annotations in {entity_file}. "
            f"All should be converted to #[Assert\\...] attributes."
        )
