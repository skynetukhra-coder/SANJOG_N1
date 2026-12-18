# SANJOG 2.0 Architecture Modernization Runbook (CodeIgniter 3.1.13 -> CodeIgniter 4 / Laravel Strangler-Fig)

## 1. Current Baseline
- **Framework:** CodeIgniter 3.1.13 (PHP 8.2 web / PHP 8.5 CLI tested)
- **Domain Services Decoupled in `application/services/`:**
  - `LeaveService`, `GpfStatementService`, `AparService`, `PensionCaseService`
  - `RagSearchService`, `LlmGatewayService`, `PiiRedactor`, `TotpMfaService`, `AuditLogService`, `NotificationService`, `CacheService`, `TelemetryService`
- **Wing Consolidation Completed:** `MY_Emp_Controller` unifies duplicated auth, session, archive, and profile logic across `Emp_ersa`, `Emp_gssa`, and wing portals.

## 2. Zero-Downtime Strangler-Fig Upgrade Path (3 Stages)

### Stage A: Domain Extraction (Complete Controllers -> Services)
1. Continue migrating raw `$this->emp_model` / `$this->gpf_model` business rules out of `Emp.php` (6,790L), `Emp_model.php` (8,935L), `agadmin/Accounts.php` (5,168L), `agadmin/Administration.php` (4,794L), and `agadmin/Gpf.php` (3,921L) into pure PHP 8.2+ `application/services/*` classes accepting typed PDO/mysqli repositories.
2. Enforce `CacheService` (AWS ElastiCache Redis) in front of `Faq_model`, `Page_model`, and `rate_of_interest`.

### Stage B: Side-by-Side Reverse Proxy Routing (Nginx / AWS ALB)
Deploy a clean PHP 8.3 **CodeIgniter 4** or **Laravel 11** application container behind AWS ALB alongside the legacy CI3 app:
- Route `/api/v2/*`, `/ai/*`, `/gpf/*`, `/healthz`, and `/pension/*` first to the new framework.
- Share MySQL 8.0 (RDS) + Redis (`agb_sessions` / Valkey) session schema so SSO/CSRF cookies remain transparent during cutover.

### Stage C: View Modernization & Retire CI3
- Replace remaining 900 Bootstrap 2.3/3 PHP templates incrementally with unified Blade/CI4 view layouts using `assets/css/design-tokens.css` and `assets/js/sanjog_ui.js`.
- Decommission `system/` (CI 3.1.13 core) once 100% of controller routes are migrated.
