<?php
declare(strict_types=1);

final class SiteHelperTest extends SanjogTestCaseBase {

    public function testDateHelpersHandleNullAndZeroDatesSafelyOnPhp85(): void {
        $this->assertSame('', get_date(null));
        $this->assertSame('', get_date('0000-00-00'));
        $this->assertSame('15-08-2025', get_date('2025-08-15'));

        $this->assertSame('00-00-0000', get_datepicker_date(null));
        $this->assertSame('01-01-2026', get_datepicker_date('2026-01-01'));

        $this->assertSame('00/00/0000', get_display_date(null));
        $this->assertSame('08-12-2026', get_display_date('2026-12-08'));
    }

    public function testAgeHelpersHandleNullAndValidDates(): void {
        $this->assertSame('0 Years ', getAge(null));
        $this->assertSame('0 Years 0 Months 0 Days', getAgeFull(null));
        $this->assertSame('10 Years 0 Months 0 Days', getAgeOn('1990-05-10', '2000-05-10'));
        $this->assertSame('0 Years 0 Months 0 Days', getTotalService(null, '2020-01-01'));
    }

    public function testExcelFormulaInjectionSanitization(): void {
        $this->assertSame("'=CMD|'/C calc'!A0", sanitize_excel_cell("=CMD|'/C calc'!A0"));
        $this->assertSame("'+SUM(A1:A2)", sanitize_excel_cell('+SUM(A1:A2)'));
        $this->assertSame("'-1+1", sanitize_excel_cell('-1+1'));
        $this->assertSame("'@SUM(1,2)", sanitize_excel_cell('@SUM(1,2)'));
        $this->assertSame('Normal Text', sanitize_excel_cell('Normal Text'));
        $this->assertSame(12345, sanitize_excel_cell(12345));

        $rows = array(
            array('=1+1', 'Safe'),
            array('@evil', 42),
        );
        $clean = sanitize_excel_rows($rows);
        $this->assertSame("'=1+1", $clean[0][0]);
        $this->assertSame('Safe', $clean[0][1]);
        $this->assertSame("'@evil", $clean[1][0]);
        $this->assertSame(42, $clean[1][1]);
    }

    public function testCmsHtmlSanitizerStripsScriptsAndEventHandlers(): void {
        $dirty = '<p onclick="alert(1)">Hello</p><script>steal()</script><a href="javascript:alert(2)">Link</a><iframe src="https://evil.test"></iframe>';
        $clean = sanitize_cms_html($dirty);
        $this->assertStringContainsString('<p >Hello</p>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('<iframe', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
    }

    public function testEhrmsHelperBuildsArchiveBanner(): void {
        $this->assertSame('https://e-hrms.gov.in', ehrms_portal_url());
        $banner = ehrms_archive_banner('Leave History <test>');
        $this->assertStringContainsString('Read-Only Historical Archive', $banner);
        $this->assertStringContainsString('Leave History &lt;test&gt;', $banner);
        $this->assertStringContainsString('https://e-hrms.gov.in', $banner);
        $this->assertStringContainsString('rel="noopener noreferrer"', $banner);
    }

    public function testEmployeeAvatarFallbackHandlesNullAndMissingFiles(): void {
        $maleUrl = sanjog_employee_avatar_url(null, 'MALE');
        $this->assertStringContainsString('dummy-profile-pic-male.jpg', $maleUrl);

        $femaleMissing = sanjog_employee_avatar_url('nonexistent_pic_123.jpg', 'FEMALE');
        $this->assertStringContainsString('dummy-female.png', $femaleMissing);

        $errAttr = sanjog_employee_avatar_onerror('FEMALE');
        $this->assertStringContainsString('dummy-female.png', $errAttr);

        $bar = sanjog_portal_backbar('/emp/dashboard', 'Employee Dashboard', 'Office Orders <2026>');
        $this->assertStringContainsString('portal-backbar', $bar);
        $this->assertStringContainsString('Back to Employee Dashboard', $bar);
        $this->assertStringContainsString('Office Orders &lt;2026&gt;', $bar);
    }
}
