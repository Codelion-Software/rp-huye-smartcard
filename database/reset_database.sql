-- reset_database.sql  –  DEV ONLY
-- Drops the database and recreates it empty.
-- DO NOT run in production.
-- After running this, re-import schema.sql then seed.sql, then php database/seed.php

DROP DATABASE IF EXISTS rp_huye_smartcard;
CREATE DATABASE rp_huye_smartcard
  CHARACTER SET  utf8mb4
  COLLATE        utf8mb4_unicode_ci;
