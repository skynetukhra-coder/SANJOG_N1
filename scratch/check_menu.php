<?php
define('BASEPATH', '1');
define('ENVIRONMENT', 'development');
require 'application/config/database.php';
$d = $db['default'];
$p = new PDO('mysql:host=' . $d['hostname'] . ';dbname=' . $d['database'], $d['username'], $d['password']);

$stmt = $p->query("SELECT DISTINCT om.sub_menu_id FROM agb_office_menu om WHERE om.office_code = 'AGAE'");
$subIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo "Unique sub_menu_ids for AGAE: " . implode(', ', $subIds) . "\n";

foreach ($subIds as $sid) {
    echo "\n--- Sub Menu Parent ID: $sid ---\n";
    $q = $p->query("SELECT om.office_menu_id, om.menu_name, omd.display_name, om.page_id, p.page_url 
        FROM agb_office_menu om 
        LEFT JOIN agb_office_menu_details omd ON om.office_menu_id = omd.office_menu_id AND omd.language_id = 1
        LEFT JOIN agb_page p ON om.page_id = p.page_id
        WHERE om.office_code = 'AGAE' AND om.sub_menu_id = $sid AND om.status = 'ACTIVE' ORDER BY om.sort");
    while ($r = $q->fetch(PDO::FETCH_ASSOC)) {
        echo "  [{$r['office_menu_id']}] {$r['menu_name']} (display: {$r['display_name']}, page: {$r['page_url']})\n";
    }
}
