<?php

/**
 * USER Controller Class.
 * @pupose          :   Manage user information
 *
 * @filesource      :   application/controllers/user.php
 * @package         :   Baajna
 * @subpackage      :   Baajna.controllers.album
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-04-05
 */
class App_user extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('custom'));
        $this->load->Model(array('Model_app_user', 'Model_general'));
    }

    /**
     * Action to Generate List of Apps user
     * @author  :   Md. Rokibul Hasan
     * @uses    :   To Generate List of Apps user
     * @access  :   public
     * @return  :   void
     * @Date    :   2017-03-12
     * */
    function index() {

        $search_data = $this->input->get();
        $cond = array();
        if (!empty($search_data)) {
            $cond['user_email'] = trim(isset($search_data['app_user_email']) ? $search_data['app_user_email'] : '');
            $cond['status'] = isset($search_data['status']) ? $search_data['status'] : '';
            $cond['show_entries'] = isset($search_data['show_entries']) ? $search_data['show_entries'] : '';
        }

        $this->load->library('pagination');
        $config['enable_query_string'] = TRUE;
        $config['suffix'] = "?" . http_build_query($search_data, "&amp;");
        $config['base_url'] = site_url('App_user/index');
        $config['first_url'] = $config['base_url'] . "?" . http_build_query($search_data, "&amp;");
        $total = $this->Model_app_user->get_list(-1, -1, $cond);
        $config['total_rows'] = $total;
        $config['per_page'] = !empty($cond['show_entries']) ? $cond['show_entries'] : ROW_PER_PAGE;
        $this->pagination->initialize($config);
        $offset = (int) $this->uri->segment(3);

        $data['app_user_list'] = $this->Model_app_user->get_list($config['per_page'], $offset, $cond);
        $data['search_data'] = $search_data;
        $data['counter'] = $offset;
        $data['total_rows'] = " Total &nbsp;" . $total . "&nbsp;App User Found ";
        $data['headline'] = " Baajna App Users Information";
        $this->layout->view('app_user/index', $data);
    }

    //Action to Edit  App user Information
    /**
     * @uses    :   To Edit  App user Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $user_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-03-12
     */
    function edit($user_id = null) {

        //redirect if no id provided
        if (empty($user_id) && !$_POST) {
            $this->session->set_flashdata('warning', 'Invalid ID provided');
            redirect('App_user/index');
        }

        if ($_POST) {
            $user_id = $this->input->post('user_id');
            $this->_prepare_validation();
            if ($this->form_validation->run() === TRUE) {
                $data = $this->_get_posted_data();
                $update_data = array(
                    'user_role_id' => $data['user_role'],
                    'name' => $data['full_name'],
                    'user_name' => $data['user_email'],
                    'user_email' => $data['user_email'],
                    'activated' => $data['status'],
                    'modified_by' => 1,
                    'modified_date' => $this->get_current_date_or_sync_time(1),
                );

                $user_update = $this->Model_app_user->update_data($update_data, $user_id);
                if ($user_update) {
                    $this->session->set_flashdata('success', EDIT_MESSAGE);
                    redirect('App_user/index');
                }
            }
        }
        $data = $this->_load_combo_data();
        $data['row'] = $this->Model_app_user->read($user_id);
        $data['headline'] = "Edit App User Information";
        $this->layout->view('app_user/add', $data);
    }

    //Action to Delete user role Information
    /**
     * @uses    :   To Delete user role Information
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-03-12
     */
    function delete($user_id) {

        if (!empty($user_id)) {
            if ($this->Model_app_user->delete($user_id)) {
                $this->session->set_flashdata('success', DELETE_MESSAGE);
            }
            redirect('App_user/index');
        }
    }

    //Action to Active or inactive user role
    /**
     * @uses    :   To Active or inactive user role
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-03-12
     */
    function set_active_or_inactive($user_id, $value) {

        if (!empty($user_id)) {
            if (is_numeric($user_id) && is_numeric($value)) {
                $table_field['activated'] = $value;
                if ($this->Model_general->set_active_or_inactive($table = "users", $table_field, $user_id)) {
                    if ($value == 1) {
                        $this->session->set_flashdata('success', ACTIVE_MESSAGE);
                    } else {
                        $this->session->set_flashdata('success', INACTIVE_MESSAGE);
                    }
                    redirect('App_user/index');
                }
            }
        }
    }

    /**
     * Prepares data for combo
     *
     * @uses    :   To prepares data for combo
     * @access  :   public
     * @param   :   void
     * @return  :   array
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-03-12
     */
    function _load_combo_data() {
        $data['user_role_list'] = $this->Model_user->get_user_role_list_for_combo();
        return $data;
    }

    //To Get All Posted data from form
    /**
     * @uses    :   To Get All Posted data from form
     * @author  :   Md. Rokibul Hasan
     * @access  :   Public
     * @return  :   array
     * @Date    :   2017-03-12
     */
    function _get_posted_data() {

        $data['user_role'] = $this->input->post('user_role');
        $data['full_name'] = $this->input->post('full_name');
        $data['user_email'] = $this->input->post('user_email');
        $password = $this->input->post('password');
        $verify_password = $this->input->post('verify_password');
        if (!empty($password) && !empty($verify_password)) {
            $data['password'] = $password;
            $data['verify_password'] = $verify_password;
        }
        $data['status'] = $this->input->post('status');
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
     * @Date    :   2017-03-12
     */
    function _prepare_validation() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="alert alert-danger alert-dismissible">', '</div>');

        $action = $this->uri->segment(2);
        if ($action == 'edit' && $this->input->post('password') == '' && $this->input->post('verify_password') == '') {
            $this->form_validation->set_rules('user_role', 'User Role', 'trim|required');
            $this->form_validation->set_rules('full_name', 'User Full Name', 'trim|required');
            $this->form_validation->set_rules('user_email', 'User Email Address', 'trim|required|valid_email');
            $this->form_validation->set_rules('status', 'Status', 'trim|required');
        } else {
            $this->form_validation->set_rules('user_role', 'User Role', 'trim|required');
            $this->form_validation->set_rules('full_name', 'User Full Name', 'trim|required');
            $this->form_validation->set_rules('user_email', 'User Email Address', 'trim|required|valid_email');
            $this->form_validation->set_rules('password', 'User Password', 'trim|required');
            $this->form_validation->set_rules('verify_password', 'Password Confirmation', 'required|matches[password]');
            $this->form_validation->set_rules('status', 'Status', 'trim|required');
        }
    }

    /**
     * Ajax Autocomplete Function To Get Genre suggesstion
     * @uses    :   Ajax Autocomplete Function To Get Genre suggesstion
     * @access  :   Public
     * @return  :   Array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function ajax_get_app_user_list_auto() {
        $user_email = $this->input->post('query');
        $query = trim($user_email);
        $result = $this->Model_app_user->get_app_user_list_auto_ajax($query);
        $data = array();
        if (!empty($result)) {
            foreach ($result as $row) {
                $data[] = $row['user_email'];
            }
        } else {
            $data['status'] = "Failure";
            $data['message'] = "No Data Found";
        }
        echo json_encode($data);
    }

}
