<?php

/**
 * PAGES Controller Class.
 * @pupose          :   Manage Pages routing information
 *
 * @filesource      :   application/controllers/Pages.php
 * @package         :   Baajna
 * @subpackage      :   Baajna.controllers.pages
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
class Pages extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->Model(array('Model_dashboard', 'Model_user', 'Model_general', 'Model_artist'));
    }

    //Action to Generate dashboard on user role wise
    /**
     * @uses    :   To Generate dashboard on user role wise
     * @access  :   Public
     * @return  :   array
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function index() {
        redirect('Pages/set_dashboard', 'refresh');
    }

    //Action to Set a role by force for dashboard
    /**
     * @uses    :   To Set a role by force for dashboard
     * @access  :   Public
     * @return  :   array
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function set_dashboard() {
        $user = $this->get_user_info();
        if ($_POST) {
            $role_name = trim($this->input->post('role_name'));
            $this->session->unset_userdata('module_info');
            if (!empty($role_name)) {
                $role_id = $this->Model_dashboard->simple_read('user_roles', (array('name' => $role_name)), 'id')->id;
                $module_info = array(
                    'module_name' => $role_name,
                    'user_role_id' => $role_id,
                    'royalty_holder_id' => $user['royalty_holder_id']
                );
                $this->session->set_userdata('module_info', $module_info);
            }
            redirect('Pages/dashboard');
        } else {
            if (isset($user['user_role']) && is_array($user['user_role'])) {
                $module_info = array(
                    'module_name' => $user['user_role'][0]['name'],
                    'user_role_id' => $user['user_role'][0]['user_role_id'],
                    'royalty_holder_id' => $user['royalty_holder_id']
                );
                $this->session->set_userdata('module_info', $module_info);
            } elseif (isset($user['user_role']) && !is_array($user['user_role'])) {
                $module_info = array(
                    'module_name' => $user['user_role'],
                    'user_role_id' => $user['user_role_id'],
                    'royalty_holder_id' => !empty($user['royalty_holder_id']) ? $user['royalty_holder_id'] : ""
                );
                $this->session->set_userdata('module_info', $module_info);
            }
            redirect('Pages/dashboard');
        }
    }

    //Action to Generate Dashboard data role wise
    /**
     * @uses    :   To Generate Dashboard data role wise
     * @access  :   Public
     * @return  :   array
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function dashboard() {
        $module_data = $this->get_module_info();
        if (!empty($module_data['royalty_holder_id'])) {
            $total_song = $this->Model_general->count_total_row_role_wise($module_data, $table = 'song_list');
            $total_album = $this->Model_general->count_total_row_role_wise($module_data, $table = 'album_list');
            $total_artist = $this->Model_general->count_total_row_role_wise($module_data, $table = 'royalty_holder_list');
            $total_genre = $this->Model_general->count_total_row_role_wise($module_data, $table = 'song_genre');
        } elseif (($module_data['user_role_id'] == 1) || ($module_data['user_role_id'] == 2) || ($module_data['user_role_id'] == 3)) {
            $total_song = $this->Model_general->count_total_row_table_wise($table = 'song_list');
            $total_album = $this->Model_general->count_total_row_table_wise($table = 'album_list');
            $total_artist = $this->Model_artist->get_list(null, null, -1, -1);
            $total_genre = $this->Model_general->count_total_row_table_wise($table = 'song_genre');
        }
        $data['total_song'] = !empty($total_song) ? $total_song : 0;
        $data['total_album'] = !empty($total_album) ? $total_album : 0;
        $data['total_artist'] = !empty($total_artist) ? $total_artist : 0;
        $data['total_genre'] = !empty($total_genre) ? $total_genre : 0;
        $data['headline'] = 'Welcome to Baajna Web Panel';
        $this->layout->view('pages/dashboard', $data);
    }

    //Action to Generate profile page as home page
    /**
     * @uses    :   To Generate profile page as home page
     * @access  :   Public
     * @return  :   array
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function profile() {
        $user = $this->session->userdata('system.user');
        $data['name'] = $user['name'];
        $data['user_email'] = $user['user_email'];
        $data['status'] = 'Active';
        $this->layout->view('pages/profile', $data);
    }

    //Action to Generate Access Denied Page if user role is not permitted
    /**
     * @uses    :   To Generate Access Denied Page if user role is not permitted
     * @access  :   Public
     * @return  :   array
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function access_denied() {
        $data['headline'] = 'Access Denied';
        $this->layout->view('pages/access_denied', $data);
    }

    //Action to Change Password
    /**
     * @uses    :   To Change Password
     * @access  :   Public
     * @return  :   array
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function change_password() {

        $data = $this->_get_posted_data();
        if (empty($data['user_id']) && !$_POST) {
            redirect('Pages/profile');
        }

        $this->_prepare_validation();
        if ($_POST) {
            if ($this->form_validation->run() === TRUE) {
                $user_id = $data['user_id'];
                $change_password_data = array(
                    'password' => md5($data['new_password']),
                    'plain_text' => $data['new_password'],
                    'modified_date' => $this->get_current_date_or_sync_time(1),
                    'modified_by' => $this->get_user_id(),
                    'mod_time' => $this->get_current_date_or_sync_time(0),
                );
                $user_update = $this->Model_user->update_data($change_password_data, $user_id);
                if ($user_update) {
                    $this->session->set_flashdata('success', EDIT_MESSAGE);
                } else {
                    $this->session->set_flashdata('error', ERROR_MESSAGE);
                }
                redirect('Pages/profile');
            }
        }
        $this->layout->view('pages/profile');
    }

    //To Get All Posted data from form
    /**
     * @uses    :   To Get All Posted data from form
     * @author  :   Md. Rokibul Hasan
     * @access  :   Public
     * @return  :   array
     * @Date    :   2017-10-18
     */
    function _get_posted_data() {

        $data['user_id'] = $this->input->post('user_id');
        $data['old_password'] = $this->input->post('old_password');
        $data['new_password'] = $this->input->post('new_password');
        $data['verify_password'] = $this->input->post('verify_password');
        return $data;
    }

    /**
     * Action for setting validation rules
     *
     * @uses    :   To set validation rules
     * @access  :   public
     * @param   :   void
     * @return  :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function _prepare_validation() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="alert alert-danger alert-dismissible">', '</div>');

        $this->form_validation->set_rules('old_password', 'Old Password', 'callback_check_old_password_is_valid');
        $this->form_validation->set_rules('new_password', 'New Password', 'trim|required');
        $this->form_validation->set_rules('verify_password', 'Password Confirmation', 'required|matches[new_password]');
    }

    /**
     * Action To check Old Password is valid used in _prepare_validation
     *
     * @uses    :   To check Old Password is valid used in _prepare_validation
     * @access  :   public
     * @param   :   $old_password
     * @return  :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function check_old_password_is_valid($old_password) {

        $user_id = $this->input->post('user_id');
        if (empty($user_id)) {
            return FALSE;
        }
        $user = $this->Model_dashboard->simple_read('users', (array('id' => $user_id)), 'password');
        if (isset($user->password)) {
            if ($user->password != md5(trim($old_password))) {
                $this->form_validation->set_message('check_old_password_is_valid', 'You Entered wrong {field} ');
                return FALSE;
            }
        }
        return TRUE;
    }

    //Action to Generate purpose wise date format
    /**
     * @uses    :   To Generate purpose wise date format
     * @access  :   Public
     * @return  :   array
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_purpose_wise_date() {
        $data = array();
        //Current Date
        $data['today_date'] = $this->get_current_date_or_sync_time(1);
        //Start from 20 days Before
        $data['20_days_before'] = date('Y-m-d', strtotime($data['today_date'] . ' - 60 days'));
        //Start from 90 days Before
        $data['90_days_before'] = date('Y-m-d', strtotime($data['today_date'] . ' - 90 days'));
        //Start from 7 days Before
        $data['7_days_before'] = date('Y-m-d', strtotime($data['today_date'] . ' - 7 days'));
        //Start from 1 days Before
        $data['1_days_before'] = date('Y-m-d', strtotime($data['today_date'] . ' - 1 days'));
        //Start from 30 days Before
        $data['30_days_before'] = date('Y-m-d', strtotime($data['today_date'] . ' - 30 days'));
        // Only Month Name And Year Format
        $data['current_date'] = date('F Y');
        return $data;
    }

    //Action to Generate dashboard  Data on ajax calling user role wise
    /**
     * @uses    :   To Generate dashboard  Data on ajax calling user role wise
     * @access  :   Public
     * @return  :   array
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_get_dashboard_data() {

        $date = $this->get_purpose_wise_date();
        $_7_days_before = $date['7_days_before'];
        $_20_days_before = $date['20_days_before'];
        $date_30_days_before = $date['30_days_before'];
        $today_date = $date['today_date'];

        $is_admin = false;
        $top_graph_data = array();
        $dh_or_lh_graph_data = array();
        $module = $this->get_module_info();

        if (!empty($module['royalty_holder_id'])) {
            $role = $module['module_name'];
            $royalty_holder_id = $module['royalty_holder_id'];
        } elseif (($module['user_role_id'] == 1) || ($module['user_role_id'] == 2) || ($module['user_role_id'] == 3)) {
            $is_admin = true;
            $role = null;
            $royalty_holder_id = null;
        }

        $download_or_listen_history = $this->Model_dashboard->get_download_or_listen_history($royalty_holder_id, $role, $is_admin, $table = "listen_history", $_20_days_before, $today_date, $is_graph = "day");
        $top_data = $this->Model_dashboard->get_top_data($royalty_holder_id, $role, $is_admin, $_20_days_before, $today_date, $graph_type = null);

        if (!empty($top_data)) {
            foreach ($top_data as $top_row) {
                $top_graph_data[] = array(
                    'name' => $top_row['name'],
                    'y' => intval($top_row['count_value'])
                );
            }
        }

        if (!empty($download_or_listen_history)) {
            foreach ($download_or_listen_history as $dh_or_lh_graph_row) {
                $dh_or_lh_graph_data[] = array(
                    'name' => date("M-d", strtotime($dh_or_lh_graph_row['date'])),
                    'data' => array(intval($dh_or_lh_graph_row['count_value']))
                );
            }
        }

        $data['top_graph_data'] = $top_graph_data;
        $data['top_graph_title'] = "Top 15 Songs Counting No of Download And listen";
        $data['download_or_listen_graph_title'] = "Last 20 Days Listen History";
        $data['download_or_listen_graph_data'] = $dh_or_lh_graph_data;
        echo json_encode($data, JSON_NUMERIC_CHECK);
    }

    //Action to Get Download or Listen History data on ajax calling user role wise
    /**
     * @uses    :   To Get Download or Listen History data on ajax calling user role wise
     * @access  :   Public
     * @return  :   array
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_get_dh_or_lh_history() {

        $date = $this->get_purpose_wise_date();
        $_90_days_before = $date['90_days_before'];
        $_7_days_before = $date['7_days_before'];
        $_20_days_before = $date['20_days_before'];
        $date_30_days_before = $date['30_days_before'];
        $today_date = $date['today_date'];

        $is_admin = false;
        $dh_or_lh_graph_data = array();
        $module = $this->get_module_info();

        $value = $this->input->post('param');
        if (!empty($module['royalty_holder_id'])) {
            $role = $module['module_name'];
            $royalty_holder_id = $module['royalty_holder_id'];
        } elseif (($module['user_role_id'] == 1) || ($module['user_role_id'] == 2) || ($module['user_role_id'] == 3)) {
            $is_admin = true;
            $role = null;
            $royalty_holder_id = null;
        }
        if (!empty($value)) {
            if ($value == "dh") {
                $download_or_listen_history = $this->Model_dashboard->get_download_or_listen_history($royalty_holder_id, $role, $is_admin, $table = "download_history", $_90_days_before, $today_date, $is_graph = "day");
                $data['download_or_listen_graph_title'] = "Last 20 Days Download History";
            } elseif ($value == "lh") {
                $download_or_listen_history = $this->Model_dashboard->get_download_or_listen_history($royalty_holder_id, $role, $is_admin, $table = "listen_history", $_20_days_before, $today_date, $is_graph = "day");
                $data['download_or_listen_graph_title'] = "Last 20 Days Listen History";
            }
        } else {
            $download_or_listen_history = $this->Model_dashboard->get_download_or_listen_history($royalty_holder_id, $role, $is_admin, $table = "listen_history", $_20_days_before, $today_date, $is_graph = "day");
            $data['download_or_listen_graph_title'] = "Last 20 Days Listen History";
        }
        $dh_or_lh_graph_data = array();
        if (!empty($download_or_listen_history)) {
            foreach ($download_or_listen_history as $dh_or_lh_graph_row) {
                $dh_or_lh_graph_data[] = array(
                    'name' => date("M-d", strtotime($dh_or_lh_graph_row['date'])),
                    'data' => array(intval($dh_or_lh_graph_row['count_value']))
                );
            }
        }
        $data['download_or_listen_graph_data'] = $dh_or_lh_graph_data;
        echo json_encode($data, JSON_NUMERIC_CHECK);
    }

    //Action to Get Top business data on ajax calling user role wise
    /**
     * @uses    :   To Get Top business data on ajax calling user role wise
     * @access  :   Public
     * @return  :   array
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_get_top_graph_data() {

        $date = $this->get_purpose_wise_date();
        $_90_days_before = $date['90_days_before'];
        $_7_days_before = $date['7_days_before'];
        $_20_days_before = $date['20_days_before'];
        $date_30_days_before = $date['30_days_before'];
        $today_date = $date['today_date'];

        $is_admin = false;
        $dh_or_lh_graph_data = array();
        $module = $this->get_module_info();

        $value = $this->input->post('param');
        if (!empty($module['royalty_holder_id'])) {
            $role = $module['module_name'];
            $royalty_holder_id = $module['royalty_holder_id'];
        } elseif (($module['user_role_id'] == 1) || ($module['user_role_id'] == 2) || ($module['user_role_id'] == 3)) {
            $is_admin = true;
            $role = null;
            $royalty_holder_id = null;
        }

        if (!empty($value)) {
            if ($value == "S") {
                $top_graph_data = $this->Model_dashboard->get_top_data($royalty_holder_id, $role, $is_admin, $_20_days_before, $today_date, $graph_type = null);
                $data['top_graph_title'] = "Top 15 Songs Counting No of Download And listen";
            } elseif ($value == "AL") {
                $top_graph_data = $this->Model_dashboard->get_top_data($royalty_holder_id, $role, $is_admin, $_20_days_before, $today_date, $graph_type = "AL");
                $data['top_graph_title'] = "Top 15 Album Counting No of Download And listen";
            } elseif ($value == "AR") {
                $top_graph_data = $this->Model_dashboard->get_top_data($royalty_holder_id, $role, $is_admin, $_20_days_before, $today_date, $graph_type = "AR");
                $data['top_graph_title'] = "Top 15 Artist Counting No of Download And listen";
            }
        } else {
            $top_data = $this->Model_dashboard->get_top_data($royalty_holder_id, $role, $is_admin, $_20_days_before, $today_date, $graph_type = null);
            $data['top_graph_title'] = "Top 15 Songs Counting No of Download And listen";
        }

        $top_data = array();
        if (!empty($top_graph_data)) {
            foreach ($top_graph_data as $top_row) {
                $top_data[] = array(
                    'name' => $top_row['name'],
                    'y' => intval($top_row['count_value'])
                );
            }
        }
        $data['top_graph_data'] = $top_data;
        echo json_encode($data, JSON_NUMERIC_CHECK);
    }

}
