<?php
declare(strict_types=1);

if (!function_exists('base_url')) {
    function base_url($uri = ''): string {
        return 'http://localhost/SANJOG2/' . ltrim((string)$uri, '/');
    }
}
require_once APPPATH . 'services/QueryAssistantService.php';

final class QueryAssistantRegressionTest extends SanjogTestCaseBase {

    private function service(): QueryAssistantService {
        return new QueryAssistantService();
    }

    public function testGreetingWithQuestionProcessesActualIntent(): void {
        $res = $this->service()->processQuery('Hi, how is commutation calculated?');
        $this->assertStringContainsString('Commutation of Pension', $res['reply']);
        $this->assertStringContainsString('40%', $res['reply']);
    }

    public function testWordBoundaryPreventsSubstringCollisions(): void {
        // 'certificate' contains 'rti' - must NOT return RTI Act fee
        $cert = $this->service()->processQuery('Where do I submit life certificate?');
        $this->assertStringNotContainsString('Right to Information Act, 2005', $cert['reply']);

        // 'apartment' contains 'apar' - must NOT return APAR e-HRMS
        $apt = $this->service()->processQuery('Rules regarding apartment');
        $this->assertStringNotContainsString('e-HRMS 2.0 Portal &amp; SANJOG', $apt['reply']);

        // 'birthplace' contains 'hpl' - must NOT return Leave Rules
        $bp = $this->service()->processQuery('What is birthplace verification?');
        $this->assertStringNotContainsString('Casual Leave (CL)', $bp['reply']);

        // 'pensioner = 5000' contains 'oner =' - must NOT trip XSS fallback incorrectly on normal words
        $xssFalse = $this->service()->processQuery('pensioner = 5000 pension commutation');
        $this->assertStringContainsString('Commutation', $xssFalse['reply']);
        $this->assertStringNotContainsString("I'm sorry, I don't have that specific information on file", $xssFalse['reply']);
    }

    public function testPincodeAndSalaryNumbersDoNotTriggerPensionerOtpError(): void {
        $pin = $this->service()->processQuery('What is office pincode 700001 address?');
        $this->assertStringContainsString('Treasury Buildings', $pin['reply']);
        $this->assertStringNotContainsString('Pensioner Authentication Required', $pin['reply']);

        $pay = $this->service()->processQuery('basic pay 50000 gratuity formula');
        $this->assertStringContainsString('Gratuity', $pay['reply']);
        $this->assertStringNotContainsString('Pensioner Authentication Required', $pay['reply']);
    }

    public function testOutOfScopeQueriesArePolitelyRejected(): void {
        $weather = $this->service()->processQuery('What is the weather in Kolkata today?');
        $this->assertSame('fallback', $weather['type']);
        $this->assertStringContainsString('can only answer official queries', $weather['reply']);

        $code = $this->service()->processQuery('python code error TypeError');
        $this->assertSame('fallback', $code['type']);
    }

    public function testWorkingHoursLeaveRulesAndTwoOptionPayslipAreAccurate(): void {
        $hours = $this->service()->processQuery('What are the office working hours and contact number?');
        $this->assertStringContainsString('10:00 AM to 06:30 PM', $hours['reply']);
        $this->assertStringContainsString('edppen-agae-wb@nic.in', $hours['reply']);
        $this->assertStringContainsString('agae-contact-us', json_encode($hours['action_links']));
        $this->assertStringNotContainsString('agae/page/directory', json_encode($hours['action_links']));

        $leave = $this->service()->processQuery('What are the leave entitlements under CCS Rules?');
        $this->assertStringContainsString('8 days', $leave['reply']);
        $this->assertStringContainsString('https://e-hrms.gov.in', $leave['reply']);

        $payslip = $this->service()->processQuery('Where can I download my monthly payslip?');
        $this->assertStringContainsString('PFMS', $payslip['reply']);
        $this->assertStringContainsString('e-HRMS 2.0', $payslip['reply']);
        $this->assertStringContainsString('Form-16 Certificates', $payslip['reply']);
        $this->assertStringNotContainsString('Salary &raquo; Pay Slip', $payslip['reply']);
    }

    public function testSanitizeFaqHtmlStripsUnquotedAndEntityEncodedSchemes(): void {
        $svc = $this->service();
        $evil = '<a href=javascript:alert(1)>Bad1</a> <a href="&#106;avascript:alert(2)">Bad2</a> <a href="https://e-hrms.gov.in">Good</a>';
        $safe = $svc->sanitizeFaqHtml($evil);
        $this->assertStringNotContainsString('javascript:', strtolower($safe));
        $this->assertStringContainsString('href="#"', $safe);
        $this->assertStringContainsString('https://e-hrms.gov.in', $safe);
    }

    public function testRagCitationsDoNotExposeLocalDrivePaths(): void {
        require_once APPPATH . 'services/RagSearchService.php';
        $rag = new RagSearchService();
        $res = $rag->search('waste paper sale tender', 3, 1);
        foreach ($res as $doc) {
            $url = (string)($doc['url'] ?? '');
            $this->assertStringNotContainsString('C:/', $url);
            $this->assertStringNotContainsString('C%3A', $url);
        }
    }

    public function testEnterpriseNluTyposDisambiguationHinglishAndMultiTurnContext(): void {
        $svc = $this->service();

        // 1. Typo tolerance
        $typo = $svc->processQuery('What is my pensoin gratuty celing?');
        $this->assertStringContainsString('20,00,000', $typo['reply']);
        $this->assertSame('pension', $typo['wing']);

        // 2. Semantic disambiguation (GPF House Building withdrawal != Departmental HBA loan)
        $gpfAdv = $svc->processQuery('Can I take non-refundable advance from GPF for house building?');
        $this->assertSame('fund', $gpfAdv['wing']);
        $this->assertStringContainsString('Form 103', $gpfAdv['reply']);

        // 3. Semantic disambiguation (Pension Transfer != e-HRMS Employee Transfer)
        $pnsTransfer = $svc->processQuery('How to transfer pension from Murshidabad treasury to SBI Kolkata?');
        $this->assertSame('pension', $pnsTransfer['wing']);
        $this->assertStringContainsString('Special Seal Authority', $pnsTransfer['reply']);

        // 4. Hinglish & Banglish queries
        $hinglish = $svc->processQuery('office kab khulta hai aur lunch break kab hota hai?');
        $this->assertStringContainsString('10:00 AM', $hinglish['reply']);
        $banglish = $svc->processQuery('amer ppo paper harie geche, ki korbo?');
        $this->assertSame('pension', $banglish['wing']);
        $this->assertStringContainsString('Rule 87', $banglish['reply']);

        // 5. Multi-turn context anchoring (Gratuity -> "What documents or nomination does it require?")
        $turn2 = $svc->processQuery('What documents or nomination does it require?', 'GUEST', [
            ['role' => 'user', 'content' => 'What is the maximum gratuity amount?'],
            ['role' => 'assistant', 'content' => 'Gratuity (DCRG) Rules & Maximum Ceiling: ₹20,00,000/- under ROPA 2019.'],
        ]);
        $this->assertSame('pension', $turn2['wing']);
        $this->assertStringContainsString('Form A', $turn2['reply']);

        // 6. Multi-turn explicit language switch ("explain in hindi")
        $hindiSwitch = $svc->processQuery('explain in hindi', 'GUEST', [
            ['role' => 'user', 'content' => 'What is the maximum gratuity amount?'],
            ['role' => 'assistant', 'content' => 'Gratuity (DCRG) Rules & Maximum Ceiling: ₹20,00,000/-.'],
        ]);
        $this->assertStringContainsString('ग्रेच्युटी', $hindiSwitch['reply']);

        // 7. Executive Officers & Welfare Officer directory
        $pag = $svc->processQuery('Who is the current Accountant General of this office?');
        $this->assertStringContainsString('Madhumita Basu', $pag['reply']);
        $wo = $svc->processQuery('Who is the Welfare Officer and what is his number?');
        $this->assertStringContainsString('2213-8002', $wo['reply']);
    }
}
