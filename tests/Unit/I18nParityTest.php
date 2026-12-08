<?php
declare(strict_types=1);

final class I18nParityTest extends SanjogTestCaseBase {

    /**
     * @return array<string, string>
     */
    private function loadLangFile(string $folder): array {
        $file = APPPATH . 'language' . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . 'main_lang.php';
        $this->assertFileExists($file, "Missing language file: {$folder}/main_lang.php");
        $lang = array();
        require $file;
        return $lang;
    }

    public function testAllThreeLanguagesHaveIdenticalKeysAndNonEmptyValues(): void {
        $en = $this->loadLangFile('english');
        $hi = $this->loadLangFile('hindi');
        $bn = $this->loadLangFile('bengali');

        $this->assertGreaterThan(50, count($en), 'English language pack unexpectedly small');

        $missingInHi = array_diff_key($en, $hi);
        $missingInBn = array_diff_key($en, $bn);
        $extraInHi   = array_diff_key($hi, $en);
        $extraInBn   = array_diff_key($bn, $en);

        $this->assertEmpty($missingInHi, 'Keys missing in hindi/main_lang.php: ' . implode(', ', array_keys($missingInHi)));
        $this->assertEmpty($missingInBn, 'Keys missing in bengali/main_lang.php: ' . implode(', ', array_keys($missingInBn)));
        $this->assertEmpty($extraInHi, 'Extra unaligned keys in hindi/main_lang.php: ' . implode(', ', array_keys($extraInHi)));
        $this->assertEmpty($extraInBn, 'Extra unaligned keys in bengali/main_lang.php: ' . implode(', ', array_keys($extraInBn)));

        foreach (array('skip_to_main', 'online_services', 'office_name_header', 'iaad_cag_sub', 'emp_circulars_orders', 'emp_my_training_orders', 'emp_as_trainee', 'emp_as_faculty') as $requiredKey) {
            $this->assertTrue(isset($en[$requiredKey]) && trim((string)$en[$requiredKey]) !== '', "Missing/empty EN key: {$requiredKey}");
            $this->assertTrue(isset($hi[$requiredKey]) && trim((string)$hi[$requiredKey]) !== '', "Missing/empty HI key: {$requiredKey}");
            $this->assertTrue(isset($bn[$requiredKey]) && trim((string)$bn[$requiredKey]) !== '', "Missing/empty BN key: {$requiredKey}");
        }
    }
}
