#!/usr/bin/env bash
# SANJOG 2.0 Automated Encrypted Database & Document Backup to AWS S3
set -euo pipefail

STAMP="$(date -u +%Y%m%d_%H%M%S)"
BACKUP_DIR="${BACKUP_DIR:-/tmp/sanjog_backups}"
S3_BUCKET="${AWS_BACKUP_S3_BUCKET:-s3://agwb-sanjog-backups-ap-south-1}"
mkdir -p "${BACKUP_DIR}"

echo "[1/3] Creating consistent MySQL backup for ${DB_NAME:-agwb}..."
mysqldump --single-transaction --routines --triggers --quick \
  -h "${DB_HOST:-127.0.0.1}" -u "${DB_USER:-root}" \
  -p"${DB_PASS:?DB_PASS required}" "${DB_NAME:-agwb}" | gzip -9 > "${BACKUP_DIR}/agwb_${STAMP}.sql.gz"

echo "[2/3] Uploading DB snapshot with KMS server-side encryption..."
aws s3 cp "${BACKUP_DIR}/agwb_${STAMP}.sql.gz" "${S3_BUCKET}/mysql/${STAMP}/agwb_${STAMP}.sql.gz" \
  --sse aws:kms --only-show-errors

echo "[3/3] Syncing protected document storage (files/)..."
aws s3 sync ./files "${S3_BUCKET}/files/" --sse aws:kms --only-show-errors

rm -f "${BACKUP_DIR}/agwb_${STAMP}.sql.gz"
echo "Backup complete: ${S3_BUCKET}/mysql/${STAMP}/"
