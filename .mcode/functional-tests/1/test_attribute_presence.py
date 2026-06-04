"""
Test: Verify new PHP 8 attribute patterns are present in all 11 converted entity files.

Checks for #[ORM\\...], #[Gedmo\\...], #[Groups(...)], and #[Assert\\...] attributes
in the appropriate files.
"""
import re
import pytest

WORKSPACE = "/l2l/workspace/PartKeepr"

ALL_ENTITY_FILES = [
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
    full_path = f"{WORKSPACE}/{filepath}"
    with open(full_path, "r") as f:
        return f.read()


class TestOrmAttributePresence:
    """Verify #[ORM\\...] attributes exist in all converted entity files."""

    @pytest.mark.parametrize("entity_file", ALL_ENTITY_FILES, ids=[
        f.split("/")[-1].replace(".php", "") for f in ALL_ENTITY_FILES
    ])
    def test_has_orm_attributes(self, entity_file):
        content = read_file(entity_file)
        matches = re.findall(r'#\[ORM\\', content)
        assert len(matches) > 0, (
            f"No #[ORM\\...] attributes found in {entity_file}. "
            f"Entity should use PHP 8 attribute syntax."
        )

    def test_base_entity_has_mapped_superclass(self):
        content = read_file("src/PartKeepr/CoreBundle/Entity/BaseEntity.php")
        assert "#[ORM\\MappedSuperclass]" in content, (
            "BaseEntity must have #[ORM\\MappedSuperclass] attribute"
        )

    def test_base_entity_has_id_attributes(self):
        content = read_file("src/PartKeepr/CoreBundle/Entity/BaseEntity.php")
        assert "#[ORM\\Id]" in content, "BaseEntity must have #[ORM\\Id] attribute"
        assert "#[ORM\\Column" in content, "BaseEntity must have #[ORM\\Column] attribute"
        assert "#[ORM\\GeneratedValue" in content, (
            "BaseEntity must have #[ORM\\GeneratedValue] attribute"
        )

    def test_system_notice_has_entity_attribute(self):
        content = read_file("src/PartKeepr/CoreBundle/Entity/SystemNotice.php")
        assert "#[ORM\\Entity]" in content, (
            "SystemNotice must have #[ORM\\Entity] attribute"
        )

    def test_stock_entry_has_lifecycle_callbacks(self):
        content = read_file("src/PartKeepr/StockBundle/Entity/StockEntry.php")
        assert "#[ORM\\HasLifecycleCallbacks]" in content, (
            "StockEntry must have #[ORM\\HasLifecycleCallbacks] attribute"
        )
        assert "#[ORM\\PrePersist]" in content, (
            "StockEntry must have #[ORM\\PrePersist] attribute on checkPrice method"
        )

    def test_unit_has_many_to_many_and_join_table(self):
        content = read_file("src/PartKeepr/UnitBundle/Entity/Unit.php")
        assert "#[ORM\\ManyToMany" in content, (
            "Unit must have #[ORM\\ManyToMany] attribute"
        )
        assert "#[ORM\\JoinTable" in content, (
            "Unit must have #[ORM\\JoinTable] attribute"
        )

    def test_cron_logger_has_unique_constraint(self):
        content = read_file("src/PartKeepr/CronLoggerBundle/Entity/CronLogger.php")
        assert "#[ORM\\UniqueConstraint" in content, (
            "CronLogger must have #[ORM\\UniqueConstraint] attribute"
        )

    def test_grid_preset_has_unique_constraint(self):
        content = read_file("src/PartKeepr/FrontendBundle/Entity/GridPreset.php")
        assert "#[ORM\\UniqueConstraint" in content, (
            "GridPreset must have #[ORM\\UniqueConstraint] attribute"
        )

    def test_system_preference_has_custom_id(self):
        content = read_file(
            "src/PartKeepr/SystemPreferenceBundle/Entity/SystemPreference.php"
        )
        assert "#[ORM\\Id]" in content, (
            "SystemPreference must have #[ORM\\Id] on preferenceKey"
        )


class TestGedmoAttributePresence:
    """Verify #[Gedmo\\...] attributes in AbstractCategory."""

    def test_abstract_category_has_gedmo_tree_attributes(self):
        content = read_file(
            "src/PartKeepr/CategoryBundle/Entity/AbstractCategory.php"
        )
        assert "#[Gedmo\\TreeLeft]" in content, (
            "AbstractCategory must have #[Gedmo\\TreeLeft] attribute"
        )
        assert "#[Gedmo\\TreeRight]" in content, (
            "AbstractCategory must have #[Gedmo\\TreeRight] attribute"
        )
        assert "#[Gedmo\\TreeLevel]" in content, (
            "AbstractCategory must have #[Gedmo\\TreeLevel] attribute"
        )
        assert "#[Gedmo\\TreeRoot]" in content, (
            "AbstractCategory must have #[Gedmo\\TreeRoot] attribute"
        )

    def test_abstract_category_has_index_attributes(self):
        content = read_file(
            "src/PartKeepr/CategoryBundle/Entity/AbstractCategory.php"
        )
        assert "#[ORM\\Index" in content, (
            "AbstractCategory must have #[ORM\\Index] attributes for lft/rgt columns"
        )


class TestGroupsAttributePresence:
    """Verify #[Groups(...)] attributes in entities that use serialization groups."""

    ENTITIES_WITH_GROUPS = [
        "src/PartKeepr/CoreBundle/Entity/SystemNotice.php",
        "src/PartKeepr/CategoryBundle/Entity/AbstractCategory.php",
        "src/PartKeepr/SiPrefixBundle/Entity/SiPrefix.php",
        "src/PartKeepr/UnitBundle/Entity/Unit.php",
        "src/PartKeepr/StockBundle/Entity/StockEntry.php",
        "src/PartKeepr/TipOfTheDayBundle/Entity/TipOfTheDay.php",
        "src/PartKeepr/TipOfTheDayBundle/Entity/TipOfTheDayHistory.php",
        "src/PartKeepr/FrontendBundle/Entity/GridPreset.php",
        "src/PartKeepr/SystemPreferenceBundle/Entity/SystemPreference.php",
    ]

    @pytest.mark.parametrize("entity_file", ENTITIES_WITH_GROUPS, ids=[
        f.split("/")[-1].replace(".php", "") for f in ENTITIES_WITH_GROUPS
    ])
    def test_has_groups_attributes(self, entity_file):
        content = read_file(entity_file)
        matches = re.findall(r"#\[Groups\(", content)
        assert len(matches) > 0, (
            f"No #[Groups(...)] attributes found in {entity_file}. "
            f"Serialization groups should use PHP 8 attribute syntax."
        )


class TestAssertAttributePresence:
    """Verify #[Assert\\...] attributes in entities with validation constraints."""

    def test_siprefix_has_assert_attributes(self):
        content = read_file("src/PartKeepr/SiPrefixBundle/Entity/SiPrefix.php")
        assert "#[Assert\\NotBlank" in content, (
            "SiPrefix must have #[Assert\\NotBlank] attribute"
        )
        assert "#[Assert\\Type" in content, (
            "SiPrefix must have #[Assert\\Type] attribute"
        )

    def test_unit_has_assert_all_with_nested_new(self):
        content = read_file("src/PartKeepr/UnitBundle/Entity/Unit.php")
        assert "#[Assert\\All(" in content, (
            "Unit must have #[Assert\\All(...)] attribute"
        )
        # The nested Assert\All requires PHP 8.1 new-in-initializer syntax
        assert "new Assert\\Type" in content, (
            "Unit must use 'new Assert\\Type(...)' nested inside #[Assert\\All()], "
            "which requires PHP 8.1 new-in-initializer support"
        )

    def test_unit_has_not_blank_assertions(self):
        content = read_file("src/PartKeepr/UnitBundle/Entity/Unit.php")
        assert "#[Assert\\NotBlank" in content, (
            "Unit must have #[Assert\\NotBlank] attributes"
        )
