#!/bin/bash

# Configuration
DB_NAME="sendit"
DB_USER="postgres"
DB_PASSWORD="root"
PGHOST="localhost"
PGPORT="5432"

# Créer la base de données si elle n'existe pas
echo "Vérification de l'existence de la base de données..."
psql -U "$DB_USER" -h "$PGHOST" -p "$PGPORT" -d postgres -tc "SELECT 1 FROM pg_database WHERE datname = '$DB_NAME'" | grep -q 1 || \
psql -U "$DB_USER" -h "$PGHOST" -p "$PGPORT" -d postgres -c "CREATE DATABASE $DB_NAME"

echo "Base de données $DB_NAME prête."

# Créer les tables dans la base 'sendit'
echo "Création des tables dans $DB_NAME..."

psql -U "$DB_USER" -h "$PGHOST" -p "$PGPORT" -d "$DB_NAME" <<EOF

-- Table USERS
CREATE TABLE IF NOT EXISTS USERS (
    usId SERIAL PRIMARY KEY,
    usEmail VARCHAR(100) NOT NULL,
    usPassword VARCHAR(100) NOT NULL,
    usRole VARCHAR(100),
    usremember_token VARCHAR(200),
    ustoken_expiration TIMESTAMP DEFAULT NULL,
    usCreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table RAFTS
CREATE TABLE IF NOT EXISTS RAFTS (
    raId SERIAL PRIMARY KEY,
    raStoragePath VARCHAR(100),
    raUploadedAt TIMESTAMP,
    raLink VARCHAR(100),
    raPassword VARCHAR(100),
    raCreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    raExpiresAt TIMESTAMP,
    raNbDownloads INT DEFAULT 0,
    maxDownload INTEGER DEFAULT 150,
    usId INT,
    FOREIGN KEY (usId) REFERENCES USERS(usId) ON DELETE SET NULL
);

-- Table BANS
CREATE TABLE IF NOT EXISTS BANS (
    baId SERIAL PRIMARY KEY,
    baReason VARCHAR(100),
    baFingerPrint VARCHAR(100),
    baCreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    baExpiresAt TIMESTAMP,
    baIp VARCHAR(100),
    usId INT,
    FOREIGN KEY (usId) REFERENCES USERS(usId) ON DELETE SET NULL
);

-- Table FILES
CREATE TABLE IF NOT EXISTS FILES (
    fiId SERIAL PRIMARY KEY,
    fiFileName VARCHAR(100),
    fiSize INT,
    fiMimeType VARCHAR(100),
    firelativepath VARCHAR(200),
    raId INT,
    FOREIGN KEY (raId) REFERENCES RAFTS(raId) ON DELETE CASCADE
);

EOF

echo "Tables créées avec succès dans la base $DB_NAME."
