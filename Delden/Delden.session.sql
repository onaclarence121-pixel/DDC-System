CREATE TABLE IF NOT EXISTS users (
  id              INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  username        VARCHAR(50)  NOT NULL UNIQUE,
  full_name       VARCHAR(100) NOT NULL,
  password_hash   VARCHAR(255) NOT NULL,
  role            VARCHAR(20)  NOT NULL DEFAULT 'staff'
                  CHECK (role IN ('admin','accountant','staff')),
  is_active       BOOLEAN      NOT NULL DEFAULT TRUE,
  failed_attempts SMALLINT     NOT NULL DEFAULT 0,
  locked_until    TIMESTAMP NULL,
  last_login      TIMESTAMP NULL,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);


CREATE ROLE ddc_user WITH LOGIN PASSWORD '1234567890';
GRANT CONNECT ON DATABASE "DDC_db" TO ddc_user;
GRANT USAGE ON SCHEMA public TO ddc_user;
GRANT SELECT, INSERT, UPDATE ON users TO ddc_user;

