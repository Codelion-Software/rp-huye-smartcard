-- Migration 002: unique index on card_payments.used_for_card_id (D17)
-- Prevents double-consumption of a payment at the DB level.
-- NULL values are exempt (a payment not yet used has no card id).

USE rp_huye_smartcard;

ALTER TABLE card_payments
  ADD CONSTRAINT uq_cp_used_for_card UNIQUE (used_for_card_id);
