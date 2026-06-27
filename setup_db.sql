-- ============================================================
--  setup_db.sql — Run this once in phpMyAdmin or MySQL CLI
--  Karamantas Gym Database Setup
-- ============================================================

CREATE DATABASE IF NOT EXISTS karamantas_gym
  CHARACTER SET utf8
  COLLATE utf8_general_ci;

USE karamantas_gym;

CREATE TABLE IF NOT EXISTS members (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL UNIQUE,
    phone       VARCHAR(20)   DEFAULT NULL,
    password    VARCHAR(255)  NOT NULL,
    gender      ENUM('male','female') NOT NULL,
    plan        ENUM('basic','standard','premium') NOT NULL DEFAULT 'basic',
    message     TEXT          DEFAULT NULL,
    joined_at   TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);
