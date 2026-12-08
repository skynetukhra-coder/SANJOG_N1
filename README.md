# SANJOG 2.0 - Principal Accountant General (A&E), West Bengal Portal

Institutional web portal, stakeholder gateway, and internal administrative management suite for the Office of the Principal Accountant General (A&E), West Bengal (IA&AD / Comptroller and Auditor General of India).

## Architecture & Technology Stack
- **Framework:** CodeIgniter 3.1.13 (`application/` + `system/`) running on **PHP 8.2 - 8.5**
- **Database:** MySQL 8.0+ (`agwb`, `utf8mb4` / `utf8mb4_unicode_ci`, indexed via Phinx migrations in `db/migrations/`)
- **Core Libraries:** `phpmailer/phpmailer`, `phpoffice/phpspreadsheet`, `mpdf/mpdf`, `endroid/qr-code`
- **Accessibility & UI:** GIGW 3.0 / WCAG 2.1 AA trilingual interface (`english`, `hindi`, `bengali`), unified `design-tokens.css` & `modern_ui.css`, single local jQuery + Bootstrap asset stack
- **Security & Auth:** DB/Redis session handling, CSRF protection, security response headers, rate limiting, audit trail, DigiLocker/MeriPehchan integration hooks, RFC 6238 TOTP MFA readiness (`TotpMfaService`), and PII redaction (`PiiRedactor`)

## Pluggable Sovereign AI & RAG Assistant (AWS-Ready)
The interactive SANJOG AI Help Desk operates cleanly out of the box **without an external API key**, and automatically upgrades to generative synthesis once your AWS endpoint/credentials are configured in `.env`:

1. **Local Sovereign Mode (Default: `AI_PROVIDER=local`):**
   - Runs deterministic WBS (DCRB) 1971, WBSR Leave Rules, GPF interest rate, and local pension/case lookups alongside MySQL 8.0 `FULLTEXT` grounded retrieval (`RagSearchService`) across FAQs, CMS pages, circulars, tenders, and extracted PDF text (`agb_document_index`).
2. **AWS OpenAI-Compatible Server (`AI_PROVIDER=openai_compatible`):**
   - For self-hosted models (vLLM, Ollama, TGI, or Bedrock Access Gateway) on AWS EC2/VPC, set in `.env`:
     - `AI_PROVIDER=openai_compatible`
     - `AI_ENDPOINT=https://your-aws-llm-endpoint/v1/chat/completions`
     - `AI_MODEL=your-model-id`
     - `AI_API_KEY=your-secret-bearer-token`
3. **Native AWS Bedrock Runtime (`AI_PROVIDER=aws_bedrock`):**
   - Uses built-in pure-PHP AWS SigV4 signing against Bedrock Converse API (`ap-south-1` default). Set in `.env`:
     - `AI_PROVIDER=aws_bedrock`
     - `AWS_REGION=ap-south-1`
     - `AI_MODEL=anthropic.claude-3-5-sonnet-...` (or chosen Bedrock model ID)
     - `AWS_ACCESS_KEY_ID=...` and `AWS_SECRET_ACCESS_KEY=...` (or IAM/bearer `AI_API_KEY`)

All external/AWS calls pass through `PiiRedactor` prior to egress and fall back cleanly to local grounded RAG results on timeout or error.

## Operations, Health Checks & Maintenance
- **Health Probe (`/healthz`):** Verifies DB, optional Redis, writable `logs/` & `cache/`, and active AI mode (`200 ok` / `503 degraded`).
- **Reverse Proxy Support:** Set `TRUSTED_PROXIES` in `.env` for AWS ALB / Nginx `X-Forwarded-For` handling.
- **Cron Maintenance:** Run `php index.php cli_maintenance run` periodically to prune expired `agb_sessions` and `agb_rate_limits` and index recent circular PDFs into `agb_document_index`.
- **Automated Tests:** Run `php tests/run_tests.php` locally (and PHPUnit + PHPStan via `.github/workflows/ci.yml`).
