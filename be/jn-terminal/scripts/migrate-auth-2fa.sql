-- 2FA login support for JetsNet Terminal (aligned with jetsbranch v1)

ALTER TABLE login
  ADD COLUMN email VARCHAR(255) NULL DEFAULT NULL,
  ADD COLUMN email_verified CHAR(1) NOT NULL DEFAULT 'Y',
  ADD COLUMN email_verified_at DATETIME NULL DEFAULT NULL;

UPDATE login SET email_verified = 'Y' WHERE email_verified IS NULL OR email_verified = '';

CREATE TABLE IF NOT EXISTS auth_2fa_challenges (
  challenge_id VARCHAR(36) NOT NULL,
  user_id VARCHAR(50) NOT NULL,
  channel VARCHAR(20) NOT NULL,
  destination VARCHAR(255) NOT NULL,
  otp_hash VARCHAR(64) NOT NULL,
  otp_salt VARCHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  max_attempts INT NOT NULL DEFAULT 5,
  attempts_used INT NOT NULL DEFAULT 0,
  status ENUM('PENDING','SENT','SEND_FAILED','VERIFIED','FAILED','EXPIRED') NOT NULL DEFAULT 'PENDING',
  requested_ip VARCHAR(45) NULL,
  requested_ua VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  verified_at DATETIME NULL,
  PRIMARY KEY (challenge_id),
  KEY idx_auth_2fa_user_channel (user_id, channel, status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS auth_2fa_logs (
  id BIGINT NOT NULL AUTO_INCREMENT,
  challenge_id VARCHAR(36) NULL,
  user_id VARCHAR(50) NULL,
  channel VARCHAR(20) NULL,
  event_type VARCHAR(50) NOT NULL,
  message VARCHAR(255) NULL,
  requested_ip VARCHAR(45) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_auth_2fa_logs_user (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
