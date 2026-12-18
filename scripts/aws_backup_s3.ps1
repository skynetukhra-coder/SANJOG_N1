<#
.SYNOPSIS
    SANJOG 2.0 Automated Encrypted MySQL & Document Backup Script for AWS S3
#>
param(
    [string]$S3Bucket = $(if ($env:AWS_BACKUP_S3_BUCKET) { $env:AWS_BACKUP_S3_BUCKET } else { "s3://agwb-sanjog-backups-ap-south-1" }),
    [string]$BackupDir = "$env:TEMP\sanjog_backups"
)

$ErrorActionPreference = "Stop"
$Stamp = (Get-Date).ToUniversalTime().ToString("yyyyMMdd_HHmmss")
New-Item -ItemType Directory -Force -Path $BackupDir | Out-Null
$DumpFile = Join-Path $BackupDir "agwb_$Stamp.sql"

Write-Host "[1/2] Exporting MySQL database cleanly..."
& mysqldump --single-transaction --routines --triggers --quick -h "$($env:DB_HOST ?? '127.0.0.1')" -u "$($env:DB_USER ?? 'root')" "-p$($env:DB_PASS)" "$($env:DB_NAME ?? 'agwb')" > $DumpFile
Compress-Archive -Path $DumpFile -DestinationPath "$DumpFile.zip" -Force
Remove-Item $DumpFile -Force

Write-Host "[2/2] Syncing compressed backup & files/ to $S3Bucket ..."
& aws s3 cp "$DumpFile.zip" "$S3Bucket/mysql/$Stamp/agwb_$Stamp.sql.zip" --sse aws:kms
& aws s3 sync ".\files" "$S3Bucket/files/" --sse aws:kms
Remove-Item "$DumpFile.zip" -Force
Write-Host "SANJOG 2.0 backup completed cleanly."
