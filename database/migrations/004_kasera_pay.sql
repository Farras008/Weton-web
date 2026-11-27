-- Safe migration for a live legacy installation. It retains historical data
-- and columns; new Kasera records do not use email or legacy provider fields.
ALTER TABLE payments MODIFY email VARCHAR(254) NULL;
ALTER TABLE payments ADD COLUMN access_token_hash CHAR(64) NULL AFTER email;
ALTER TABLE payments ADD COLUMN provider_transaction_id VARCHAR(100) NULL AFTER reference;
ALTER TABLE payments ADD COLUMN expires_at DATETIME NULL AFTER provider_transaction_id;
ALTER TABLE payments ADD KEY idx_payments_provider_transaction_id (provider_transaction_id);
CREATE TABLE IF NOT EXISTS payment_webhook_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  provider_event_id VARCHAR(100) NOT NULL,
  payload_hash CHAR(64) NOT NULL,
  received_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_payment_webhook_events_provider_event_id (provider_event_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
