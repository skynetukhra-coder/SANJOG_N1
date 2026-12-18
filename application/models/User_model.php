<?php
class User_model extends CI_Model {

    function __construct(){
        parent::__construct();
    }

    public function getAdminByUsername($username = ''){
        return $this->db->select('*, COALESCE(legacy_id, id) AS admin_id', false)
                        ->from('admin_users')
                        ->where('record_type', 'ADMIN')
                        ->where('admin_username', $username)
                        ->get()
                        ->row_array();
    }

    public function getAdminByUsernameOrEmail($uname_or_email = ''){
        return $this->db->select('*, COALESCE(legacy_id, id) AS admin_id', false)
                        ->from('admin_users')
                        ->where('record_type', 'ADMIN')
                        ->group_start()
                            ->where('admin_username', $uname_or_email)
                            ->or_where('admin_email', $uname_or_email)
                        ->group_end()
                        ->get()
                        ->row_array();
    }

    public function getAdminById($id = ''){
        return $this->db->select('*, COALESCE(legacy_id, id) AS admin_id', false)
                        ->from('admin_users')
                        ->where('record_type', 'ADMIN')
                        ->where('COALESCE(legacy_id, id) =', (int)$id, false)
                        ->get()
                        ->row_array();
    }

    public function generatePasswordHash($password = ''){
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function checkPasswordHashMatched($password = '', $hash = '', $admin_id = null){
        if (password_verify($password, $hash)) {
            return true;
        }
        if ($hash === md5($password) || hash_equals($hash, md5($password))) {
            if ($admin_id) {
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                $this->db->where('record_type', 'ADMIN')->where('COALESCE(legacy_id, id) =', (int)$admin_id, false)->update('admin_users', ['admin_password' => $new_hash]);
            }
            return true;
        }
        return false;
    }

    public function getAllOtherAdmins($admin_id = ''){
        return $this->db->select('*, COALESCE(legacy_id, id) AS admin_id', false)
                        ->from('admin_users')
                        ->where('record_type', 'ADMIN')
                        ->where('base_super_admin !=', 1)
                        ->get()
                        ->result_array();
    }

    public function addAdmin($admin_data = array()){
        if (!empty($admin_data)) {
            $admin_data['record_type'] = 'ADMIN';
            if (empty($admin_data['admin_type_name']) && !empty($admin_data['admin_type_id'])) {
                foreach ($this->getAllWings() as $w) {
                    if ((int)$w['admin_type_id'] === (int)$admin_data['admin_type_id']) {
                        $admin_data['admin_type_name'] = $w['admin_type_name'];
                        break;
                    }
                }
            }
            $ok = $this->db->insert('admin_users', $admin_data);
            if ($ok) {
                $insId = (int)$this->db->insert_id();
                if ($insId > 0 && empty($admin_data['legacy_id'])) {
                    $this->db->where('id', $insId)->update('admin_users', ['legacy_id' => $insId]);
                }
            }
            return $ok;
        }
        return false;
    }

    public function updateAdmin($id = '', $admin_data = array()){
        if (!empty($admin_data)) {
            if (!empty($admin_data['admin_type_id']) && empty($admin_data['admin_type_name'])) {
                foreach ($this->getAllWings() as $w) {
                    if ((int)$w['admin_type_id'] === (int)$admin_data['admin_type_id']) {
                        $admin_data['admin_type_name'] = $w['admin_type_name'];
                        break;
                    }
                }
            }
            return $this->db->where('record_type', 'ADMIN')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('admin_users', $admin_data);
        }
        return false;
    }
public function updateAdminLogin($id = '') {
    $token = hash('sha256', uniqid(random_bytes(16), true)); // generate secure token

    $update_data = array(
        'admin_login_time' => date('Y-m-d H:i:s'),
        'admin_login_ip'   => $_SERVER['REMOTE_ADDR'],
        'login_token'      => $token
    );

    $this->db->where('record_type', 'ADMIN')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('admin_users', $update_data);

    // Also update session with token
    $admin_data = $this->session->userdata('admin_details');
    $admin_data['login_token'] = $token;
    $this->session->set_userdata('admin_details', $admin_data);
}

    public function getAllWings(){
        $wings = $this->db->select('DISTINCT admin_type_id, admin_type_name', false)
                          ->from('admin_users')
                          ->where('record_type', 'ADMIN')
                          ->where('admin_type_name IS NOT NULL', null, false)
                          ->order_by('admin_type_id', 'ASC')
                          ->get()
                          ->result_array();
        $ids = array_column($wings, 'admin_type_id');
        if (!in_array('10', array_map('strval', $ids), true)) {
            $wings[] = ['admin_type_id' => 10, 'admin_type_name' => 'G&SSA'];
            usort($wings, fn($a, $b) => (int)$a['admin_type_id'] <=> (int)$b['admin_type_id']);
        }
        return $wings;
    }

    public function is_base_super_admin($admin_id = ''){
        $res = $this->db->select('id')
                       ->from('admin_users')
                       ->where('record_type', 'ADMIN')
                       ->where('COALESCE(legacy_id, id) =', (int)$admin_id, false)
                       ->where('base_super_admin', 1)
                       ->get();
        return $res->num_rows() > 0;
    }

    public function deleteAdmin($admin_id = ''){
        $this->db->where('record_type', 'ADMIN')
                 ->where('COALESCE(legacy_id, id) =', (int)$admin_id, false)
                 ->where('base_super_admin', 0)
                 ->delete('admin_users');
    }

    //  New: Set login token to prevent session hijacking & multiple logins
    public function setLoginToken($admin_id, $token){
        return $this->db->where('record_type', 'ADMIN')->where('COALESCE(legacy_id, id) =', (int)$admin_id, false)->update('admin_users', ['login_token' => $token]);
    }

    //  New: Get login token for session verification
    public function getLoginToken($admin_id){
        $row = $this->db->select('login_token')->from('admin_users')->where('record_type', 'ADMIN')->where('COALESCE(legacy_id, id) =', (int)$admin_id, false)->get()->row_array();
        return $row ? $row['login_token'] : null;
    }

    //  New: Clear login token on logout
    public function clearLoginToken($admin_id){
        return $this->db->where('record_type', 'ADMIN')->where('COALESCE(legacy_id, id) =', (int)$admin_id, false)->update('admin_users', ['login_token' => null]);
    }

    // Optional helper: Example of inserting user
    public function insert_user($name, $email) {
        $data = [
            'name' => $name,
            'email' => $email
        ];
        return $this->db->insert('users', $data);
    }
}