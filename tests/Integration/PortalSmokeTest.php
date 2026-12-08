<?php
declare(strict_types=1);

final class PortalSmokeTest extends SanjogTestCaseBase {

    public function testCoreFrontendAndAdminAssetsExistLocally(): void {
        $requiredAssets = array(
            FCPATH . 'assets/js/jquery.min.js',
            FCPATH . 'assets/js/bootstrap.js',
            FCPATH . 'assets/js/jquery-ui.js',
            FCPATH . 'assets/js/script.js',
            FCPATH . 'assets/css/design-tokens.css',
            FCPATH . 'assets/css/modern_ui.css',
            FCPATH . 'assets/css/menu.css',
            FCPATH . 'assets/admin/bootstrap/css/bootstrap.min.css',
            FCPATH . 'assets/admin/bootstrap/js/bootstrap.min.js',
        );
        foreach ($requiredAssets as $path) {
            $this->assertFileExists($path, "Required local asset missing: {$path}");
        }
    }

    public function testNoMidBodyInsecureCdnLinksInPrimaryPortals(): void {
        $filesToCheck = array(
            APPPATH . 'views/layout/header.php',
            APPPATH . 'views/layout/footer.php',
            APPPATH . 'views/layout/accounts_entitlement.php',
            APPPATH . 'views/layout/emp_dacadre_left_panel.php',
            APPPATH . 'views/agadmin/layout/header.php',
            APPPATH . 'views/agadmin/layout/footer.php',
            APPPATH . 'views/pages/emp/message_box.php',
        );
        foreach ($filesToCheck as $file) {
            $content = (string) file_get_contents($file);
            $this->assertStringNotContainsString('http://code.jquery.com/', $content, "Insecure http://code.jquery.com reference in {$file}");
        }
    }
}
