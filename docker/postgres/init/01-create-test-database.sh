#!/bin/sh
# Runs once on first container init. Creates the separate database used by the test suite
# so tests never touch development data.
set -eu
psql -v ON_ERROR_STOP=1 --username "$POSTGRES_USER" --dbname "$POSTGRES_DB" <<EOSQL
CREATE DATABASE "${PRISM_TEST_DB}" OWNER "${POSTGRES_USER}";
EOSQL
