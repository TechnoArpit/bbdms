ALTER TABLE tblblooddonars
    ADD COLUMN latitude DECIMAL(10, 8) NULL,
    ADD COLUMN longitude DECIMAL(11, 8) NULL,
    ADD COLUMN location_updated_at DATETIME NULL,
    ADD COLUMN is_location_enabled TINYINT(1) NOT NULL DEFAULT 0;
