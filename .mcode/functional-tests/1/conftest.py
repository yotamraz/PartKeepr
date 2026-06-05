"""Shared constants and helpers for milestone 1 functional tests."""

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


def read_file(filepath):
    """Read file contents."""
    full_path = f"{WORKSPACE}/{filepath}"
    with open(full_path, "r") as f:
        return f.read()
