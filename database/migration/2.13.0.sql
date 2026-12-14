-- Remove support for training cards
DROP TABLE IF EXISTS equipment_type_x_cards;

-- Delete training cards if any
DELETE FROM cards WHERE type_id = 3;
DELETE FROM card_types WHERE id = 3;

INSERT INTO schema_versioning(version, comment) VALUES ("2.13.0", "Migration Complete");
