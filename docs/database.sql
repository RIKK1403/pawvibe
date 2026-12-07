CREATE DATABASE IF NOT EXISTS pawvibe
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE pawvibe;

CREATE TABLE owners (
  owner_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (owner_id),
  UNIQUE KEY uq_owners_phone (phone)
) ENGINE=InnoDB;

CREATE TABLE pet_types (
  pet_type_id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  code VARCHAR(30) NOT NULL,
  name VARCHAR(80) NOT NULL,
  PRIMARY KEY (pet_type_id),
  UNIQUE KEY uq_pet_types_code (code)
) ENGINE=InnoDB;

CREATE TABLE pets (
  pet_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  owner_id BIGINT UNSIGNED NOT NULL,
  pet_type_id SMALLINT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (pet_id),
  KEY idx_pets_owner (owner_id),
  CONSTRAINT fk_pets_owner
    FOREIGN KEY (owner_id) REFERENCES owners (owner_id)
    ON DELETE CASCADE,
  CONSTRAINT fk_pets_type
    FOREIGN KEY (pet_type_id) REFERENCES pet_types (pet_type_id)
) ENGINE=InnoDB;

CREATE TABLE veterinarians (
  veterinarian_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  specialty VARCHAR(120) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (veterinarian_id)
) ENGINE=InnoDB;

CREATE TABLE consultation_topics (
  topic_id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  code VARCHAR(30) NOT NULL,
  name VARCHAR(120) NOT NULL,
  PRIMARY KEY (topic_id),
  UNIQUE KEY uq_consultation_topics_code (code)
) ENGINE=InnoDB;

CREATE TABLE appointments (
  appointment_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  owner_id BIGINT UNSIGNED NOT NULL,
  pet_id BIGINT UNSIGNED NULL,
  pet_type_id SMALLINT UNSIGNED NOT NULL,
  veterinarian_id BIGINT UNSIGNED NOT NULL,
  topic_id SMALLINT UNSIGNED NULL,
  appointment_time DATETIME NOT NULL,
  status ENUM('pending', 'confirmed', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (appointment_id),
  KEY idx_appointments_owner (owner_id),
  KEY idx_appointments_vet_time (veterinarian_id, appointment_time),
  KEY idx_appointments_status_time (status, appointment_time),
  CONSTRAINT fk_appointments_owner
    FOREIGN KEY (owner_id) REFERENCES owners (owner_id),
  CONSTRAINT fk_appointments_pet
    FOREIGN KEY (pet_id) REFERENCES pets (pet_id)
    ON DELETE SET NULL,
  CONSTRAINT fk_appointments_type
    FOREIGN KEY (pet_type_id) REFERENCES pet_types (pet_type_id),
  CONSTRAINT fk_appointments_veterinarian
    FOREIGN KEY (veterinarian_id) REFERENCES veterinarians (veterinarian_id),
  CONSTRAINT fk_appointments_topic
    FOREIGN KEY (topic_id) REFERENCES consultation_topics (topic_id)
    ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO pet_types (code, name) VALUES
  ('cat', 'Kucing'),
  ('dog', 'Anjing'),
  ('rabbit', 'Kelinci'),
  ('exotic', 'Hewan eksotis & burung');

INSERT INTO consultation_topics (code, name) VALUES
  ('general', 'Pemeriksaan Umum & Flu'),
  ('nutrition', 'Nutrisi, Berat & Diet'),
  ('dermatology', 'Dermatologi & Masalah Kulit'),
  ('behavior', 'Perilaku & Gejala Stres'),
  ('digestive', 'Pencernaan & Muntah/Diare');