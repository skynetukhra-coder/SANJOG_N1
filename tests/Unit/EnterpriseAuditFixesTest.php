<?php
declare(strict_types=1);

if (!function_exists('base_url')) {
    function base_url($uri = ''): string {
        return 'http://localhost/SANJOG2/' . ltrim((string)$uri, '/');
    }
}
require_once APPPATH . 'services/QueryAssistantService.php';
require_once APPPATH . 'services/RagSearchService.php';
require_once APPPATH . 'services/NotificationService.php';

final class EnterpriseAuditFixesTest extends SanjogTestCaseBase {

    public function testHindiAndBengaliAiIntentsRespondInMatchingLanguage(): void {
        $assistant = new QueryAssistantService();

        $hiPension = $assistant->processQuery('पेंशन स्थिति');
        $this->assertStringContainsString('पेंशन', (string)$hiPension['reply']);
        $this->assertSame('pension', $hiPension['wing']);

        $hiGpf = $assistant->processQuery('जीपीएफ ब्याज दर');
        $this->assertStringContainsString('जीपीएफ', (string)$hiGpf['reply']);
        $this->assertStringContainsString('%', (string)$hiGpf['reply']);

        $bnHours = $assistant->processQuery('অফিসের সময়সূচি');
        $this->assertStringContainsString('সকাল ১০:০০ টা', (string)$bnHours['reply']);
        $this->assertSame('administration', $bnHours['wing']);

        $bnLeave = $assistant->processQuery('ছুটির নিয়মাবলী');
        $this->assertStringContainsString('e-HRMS 2.0', (string)$bnLeave['reply']);
        $this->assertStringContainsString('৮ দিন', (string)$bnLeave['reply']);

        // Small-talk in Hindi/Bengali stays concise and localized
        $hiGreet = $assistant->processQuery('धन्यवाद');
        $this->assertStringContainsString('संयोग 2.0', (string)$hiGreet['reply']);
        $bnGreet = $assistant->processQuery('ধন্যবাদ');
        $this->assertStringContainsString('সংযোগ ২.০', (string)$bnGreet['reply']);
    }

    public function testUnicodeWordBoundariesProtectEnglishAndIndicTerms(): void {
        $assistant = new QueryAssistantService();
        $ref = new ReflectionMethod(QueryAssistantService::class, 'hasWord');
        $ref->setAccessible(true);

        $this->assertFalse($ref->invoke($assistant, 'birth certificate copy', ['rti']));
        $this->assertTrue($ref->invoke($assistant, 'rti disclosure act', ['rti']));
        $this->assertTrue($ref->invoke($assistant, 'मेरा पेंशन केस', ['पेंशन']));
        $this->assertTrue($ref->invoke($assistant, 'আমার ছুটির আবেদন', ['ছুটির']));
    }

    public function testRagPreservesUnicodeVowelMarksAndAutoSyncHooksExist(): void {
        $rag = new RagSearchService();
        $norm = new ReflectionMethod(RagSearchService::class, 'normalizeQuery');
        $norm->setAccessible(true);

        $normalizedHi = $norm->invoke($rag, 'पेंशन और जीपीएफ नियम?');
        $this->assertStringContainsString('पेंशन', $normalizedHi);

        $normalizedBn = $norm->invoke($rag, 'অফিসের সময়সূচি!');
        $this->assertStringContainsString('সময়সূচি', $normalizedBn);

        foreach (['Wing_model.php', 'Page_model.php', 'Faq_model.php', 'Common_model.php'] as $modelFile) {
            $src = (string)file_get_contents(APPPATH . 'models/' . $modelFile);
            $this->assertStringContainsString('RagSearchService.php', $src, "{$modelFile} missing Auto-RAG hook");
            $this->assertStringContainsString('deleteDocumentIndex', $src, "{$modelFile} missing Auto-RAG delete cleanup");
        }
        $cli = (string)file_get_contents(APPPATH . 'controllers/Cli_maintenance.php');
        $this->assertStringContainsString('indexInstitutionalCorpus', $cli);
    }

    public function testQueryAssistantTargetBlankLinksIncludeNoopener(): void {
        $src = (string)file_get_contents(APPPATH . 'services/QueryAssistantService.php');
        preg_match_all('/target\s*=\s*[\'"]_blank[\'"][^>]*/i', $src, $matches);
        $this->assertNotEmpty($matches[0]);
        foreach ($matches[0] as $attrFragment) {
            $this->assertStringContainsString('rel=', strtolower($attrFragment), "Missing rel on: {$attrFragment}");
            $this->assertStringContainsString('noopener', strtolower($attrFragment), "Missing noopener on: {$attrFragment}");
        }
    }

    public function testCmsSanitizerNormalizesLegacyAssetsAndArchivedDocs(): void {
        $raw = '<img src="/agae/userfiles/organogram_2025.jpg" alt="Organisation Chart" xss="removed" />'
             . '<a href="/userfiles/legacy_missing_report_999.pdf">Old Circular</a>';
        $clean = sanitize_cms_html($raw);

        $this->assertStringNotContainsString('xss="removed"', $clean);
        $this->assertStringContainsString('org_chart_fallback.svg', $clean);
        $this->assertStringContainsString('cms-archived-doc', $clean);
        $this->assertStringContainsString('Archived', $clean);
    }

    public function testLanguageFallbackAndSampleTemplatesAreProvisioned(): void {
        $pageModelSrc = (string)file_get_contents(APPPATH . 'models/Page_model.php');
        $this->assertGreaterThan(2, substr_count($pageModelSrc, 'language_id = 1'));

        $expectedSamples = [
            'STATE_DDO_MASTER_SAMPLE.xls',
            'sample_MISSING_CREDITS.csv',
            'sample_accounts_treasury_misclassification.xls',
            'sample_accounts_treasury_obsuspense.xls',
            'sample_employee_details.xls',
            'sample_family_member.xls',
            'sample_leave_avail.xls',
            'sample_treasury_outsttanding_paras.xls',
        ];
        foreach ($expectedSamples as $sample) {
            $path = FCPATH . 'excel/sample/' . $sample;
            $this->assertFileExists($path);
            $this->assertGreaterThan(10, filesize($path), "Sample file is empty: {$sample}");
        }

        foreach (['models/Common_model.php', 'models/Emp_model.php', 'models/Gpf_model.php', 'controllers/agadmin/Admin_ii.php'] as $f) {
            $src = (string)file_get_contents(APPPATH . $f);
            $this->assertStringContainsString('table_exists(', $src, "Missing table_exists guard in {$f}");
        }
    }

    public function testNotificationServiceDismissalAndAdminWingFilter(): void {
        $serviceSrc = (string)file_get_contents(APPPATH . 'services/NotificationService.php');
        $this->assertStringContainsString('dismissed', $serviceSrc);
        $this->assertStringContainsString('admin_wing', $serviceSrc);

        $ajaxSrc = (string)file_get_contents(APPPATH . 'controllers/Ajax.php');
        $this->assertStringContainsString('dismissed_notifications', $ajaxSrc);
        $this->assertStringContainsString('mark_notification_read', $ajaxSrc);
        $this->assertStringContainsString("subscribers_data", $ajaxSrc);
        $this->assertStringContainsString("admin_logged_in", $ajaxSrc);
    }

    public function testAtomicRateLimiterUsesUpsertSql(): void {
        $src = (string)file_get_contents(APPPATH . 'libraries/Rate_limiter.php');
        $this->assertStringContainsString('ON DUPLICATE KEY UPDATE', $src);
    }

    public function testRequirePostMethodReturnsTrueOnPost(): void {
        foreach (['core/MY_Controller.php', 'controllers/Emp.php'] as $ctrl) {
            $src = (string)file_get_contents(APPPATH . $ctrl);
            $this->assertStringContainsString('return true;', $src, "{$ctrl} missing return true in _require_post_method");
        }
    }

    public function testAllFontAwesomeClassesExistInLocalWebfont(): void {
        $svg = (string)file_get_contents(FCPATH . 'assets/css/fontawesome-webfont.svg');
        preg_match_all('/unicode="&#x([0-9a-f]+);"/i', $svg, $sm);
        $svgCodes = array_flip(array_map('strtolower', $sm[1]));

        $css = (string)file_get_contents(FCPATH . 'assets/css/font-awesome.css');
        $missingInFont = [];
        foreach (explode('}', $css) as $block) {
            if (preg_match('/content:\s*"\\\\([0-9a-f]+)"/i', $block, $cm)) {
                $code = strtolower($cm[1]);
                if (!isset($svgCodes[$code]) && preg_match_all('/\.fa-([a-z0-9-]+):before/i', $block, $nms)) {
                    foreach ($nms[1] as $n) {
                        $missingInFont['fa-' . $n] = $code;
                    }
                }
            }
        }

        $usedMissing = [];
        foreach ([APPPATH, FCPATH . 'assets/js'] as $dir) {
            $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
            foreach ($it as $file) {
                if (!in_array($file->getExtension(), ['php', 'js'], true)) continue;
                $txt = (string)file_get_contents($file->getPathname());
                if (preg_match_all('/\b(fa-[a-z0-9-]+)\b/', $txt, $m)) {
                    foreach ($m[1] as $cls) {
                        if (isset($missingInFont[$cls])) {
                            $usedMissing[] = $cls . '@' . basename($file->getPathname());
                        }
                    }
                }
            }
        }
        $this->assertEmpty(array_values(array_unique($usedMissing)), 'Missing glyphs in fontawesome-webfont: ' . implode(', ', array_unique($usedMissing)));
    }

    public function testSanjogV2ThemeGreyDarkModeAndFontScaleWiredEverywhere(): void {
        $this->assertFileExists(FCPATH . 'assets/css/sanjog_v2.css');
        $v2 = (string)file_get_contents(FCPATH . 'assets/css/sanjog_v2.css');
        $this->assertStringContainsString('--v2-canvas: #181b22', $v2);
        foreach (['-3', '-2', '-1', '0', '1', '2', '3'] as $stepVal) {
            $this->assertStringContainsString('data-font-scale="' . $stepVal . '"', $v2, "Missing CSS scale step {$stepVal}");
        }
        $this->assertStringNotContainsString('#ffff00', strtolower($v2));

        $themeCss = (string)file_get_contents(FCPATH . 'assets/css/theme.css');
        $this->assertStringContainsString('#181b22', $themeCss);
        $this->assertStringNotContainsString('#ffff00', strtolower($themeCss));

        $modernCss = (string)file_get_contents(FCPATH . 'assets/css/modern_ui.css');
        $this->assertStringNotContainsString('#ffff00', strtolower($modernCss));

        foreach (['views/layout/header.php', 'views/agadmin/layout/header.php', 'views/agadmin/layout/login_header.php'] as $hdr) {
            $src = (string)file_get_contents(APPPATH . $hdr);
            $this->assertStringContainsString('sanjog_v2.css', $src, "{$hdr} missing sanjog_v2.css");
        }

        $scriptJs = (string)file_get_contents(FCPATH . 'assets/js/script.js');
        $this->assertStringContainsString('_applySanjogFontScale', $scriptJs);
        $this->assertStringContainsString('data-font-scale', $scriptJs);
    }

    public function testCenteredNavbarAuthenticatedWorkspaceAndDarkModeCoverage(): void {
        $v2 = (string)file_get_contents(FCPATH . 'assets/css/sanjog_v2.css');
        $this->assertStringContainsString('justify-content: center !important', $v2);
        $this->assertStringContainsString('sanjog-authenticated-shell', $v2);
        $this->assertStringContainsString('auth-workspace-bar', $v2);

        $headerPhp = (string)file_get_contents(APPPATH . 'views/layout/header.php');
        $this->assertStringContainsString('sanjog_active_portal_session', $headerPhp);
        $this->assertStringContainsString('auth-workspace-bar', $headerPhp);

        $siteHelper = (string)file_get_contents(APPPATH . 'helpers/site_helper.php');
        $this->assertStringContainsString('function sanjog_active_portal_session', $siteHelper);

        // Exercise sanjog_active_portal_session() across stakeholder logins & logout
        if (!function_exists('base_url')) {
            function base_url($uri = '') {
                return 'http://localhost/SANJOG2/' . ltrim((string)$uri, '/');
            }
        }
        require_once APPPATH . 'helpers/site_helper.php';

        // Mock minimal CodeIgniter super-object if unit bootstrap does not load CI core
        $mockSession = new class {
            public array $data = [];
            public function userdata(?string $key = null) {
                if ($key === null) return $this->data;
                return $this->data[$key] ?? null;
            }
        };
        if (!function_exists('get_instance')) {
            $GLOBALS['__sanjog_test_ci'] = new class($mockSession) {
                public $session;
                public function __construct($s) { $this->session = $s; }
            };
            function &get_instance() {
                return $GLOBALS['__sanjog_test_ci'];
            }
        }

        $CI =& get_instance();
        $origSession = isset($CI->session) ? $CI->session : null;
        $CI->session = $mockSession;

        // 1. Logged out -> null (public navbar dropdowns visible)
        $this->assertTrue(sanjog_active_portal_session() === null, 'Expected null portal session when logged out');

        // 2. Employee logged in -> full workspace detection & logout URL
        $mockSession->data = ['emp_data' => ['empid' => 'WB1234', 'empname' => 'A. Sen']];
        $empPortal = sanjog_active_portal_session();
        $this->assertTrue(is_array($empPortal) && $empPortal['prefix'] === 'emp');
        $this->assertStringContainsString('emp/dashboard', (string)$empPortal['dashboard_url']);
        $this->assertStringContainsString('emp/logout', (string)$empPortal['logout_url']);

        // 3. Pensioner OTP verified -> detected; unverified -> null
        $mockSession->data = ['pension_auth' => 'PEN-99', 'pension_otp_verified' => FALSE];
        $this->assertTrue(sanjog_active_portal_session() === null, 'Unverified pension OTP must stay public');
        $mockSession->data = ['pension_auth' => 'PEN-99', 'pension_otp_verified' => TRUE];
        $penPortal = sanjog_active_portal_session();
        $this->assertTrue(is_array($penPortal) && $penPortal['prefix'] === 'pension');

        // 4. Logout clears session -> returns null again
        $mockSession->data = [];
        $this->assertTrue(sanjog_active_portal_session() === null, 'Expected null after logout');

        if ($origSession !== null) {
            $CI->session = $origSession;
        }
    }
}
