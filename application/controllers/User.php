<?php

/**
 * USER Controller Class.
 * @pupose          :   Manage user information
 *
 * @filesource      :   application/controllers/User.php
 * @package         :   Baajna
 * @subpackage      :   Baajna.controllers.User
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
class User extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('custom'));
        $this->load->Model(array('Model_user', 'Model_general', ''));
    }

    /**
     * User Index page
     * @uses    :   Generate User Index page
     * @access  :   public
     * @return  :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     * */
    function index() {

        $this->load->library('pagination');
        $config['base_url'] = site_url('User/index');
        $total = $this->Model_user->get_list(-1, -1, $cond = null);
        $config['total_rows'] = $total - 1;
        $config['per_page'] = ROW_PER_PAGE;
        $this->pagination->initialize($config);
        $offset = (int) $this->uri->segment(3);

        $data['user_list'] = $this->Model_user->get_list($config['per_page'], $offset, $cond = null);
        $data['counter'] = $offset;
        $data['total_rows'] = " Total &nbsp;" . $config['total_rows'] . "&nbsp;User Found ";
        $data['headline'] = " Users Information";
        $this->layout->view('user/index', $data);
    }

    //Action to Add a user Information
    /**
     * @uses    :   To Add a user Information
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function add() {

        $this->_prepare_validation();
        if ($_POST) {
            $data = $this->_get_posted_data();
            if ($this->form_validation->run() === TRUE) {
                $add_data = array(
                    'name' => $data['full_name'],
                    'user_name' => $data['user_email'],
                    'user_email' => $data['user_email'],
                    'password' => md5($data['password']),
                    'plain_text' => $data['password'],
                    'status' => $data['status'],
                    'created_by' => $this->get_user_id(),
                    'created_date' => $this->get_current_date_or_sync_time(1),
                );
                if ($data['user_type'] == 1) {
                    $add_data['user_role_id'] = $data['user_role'];
                } elseif ($data['user_type'] == 2) {
                    $add_data['royalty_holder_id'] = $data['user_role'];
                }
                $user_insert = $this->Model_user->add_data($add_data);
                if ($user_insert) {
                    $this->session->set_flashdata('success', ADD_MESSAGE);
                    redirect('User/index');
                }
            }
        }
        $data = $this->_load_combo_data();
        $data['title'] = "Baajna";
        $data['headline'] = "Add User Information";
        $this->layout->view('user/add', $data);
    }

    //Action to Edit user Information
    /**
     * @uses    :   To Edit user Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $user_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function edit($user_id = null) {

        //redirect if no id provided
        if (empty($user_id) && !$_POST) {
            $this->session->set_flashdata('warning', 'Invalid ID provided');
            redirect('User/index');
        }

        if ($_POST) {
            $user_id = $this->input->post('user_id');
            $this->_prepare_validation();
            if ($this->form_validation->run() === TRUE) {
                $data = $this->_get_posted_data();
                $is_admin = 0;
                if ($data['user_role'] == 2) {
                    $is_admin = 1;
                }
                $update_data = array(
                    'name' => $data['full_name'],
                    'user_name' => $data['user_email'],
                    'user_email' => $data['user_email'],
                    'status' => $data['status'],
                    'modified_date' => $this->get_current_date_or_sync_time(1),
                    'modified_by' => $this->get_user_id(),
                    'mod_time' => $this->get_current_date_or_sync_time(0),
                );

                $user_update = $this->Model_user->update_data($update_data, $user_id);
                if ($user_update) {
                    $this->session->set_flashdata('success', EDIT_MESSAGE);
                    redirect('User/index');
                }
            }
        }
        $data = $this->_load_combo_data();
        $data['row'] = $this->Model_user->read($user_id);
        $data['headline'] = "Edit User Information";
        $this->layout->view('user/add', $data);
    }

    //Action to Delete user Information
    /**
     * @uses    :   To Delete user Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $user_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($user_id) {
        if ($this->Model_user->delete($user_id)) {
            $this->session->set_flashdata('success', DELETE_MESSAGE);
            redirect('User/index');
        }
    }

    //Action to Change Status of a user
    /**
     * @uses    :   To Change Status of a user
     * @access  :   Public
     * @return  :   void
     * @param   :   $user_id, $value
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function set_active_or_inactive($user_id, $value) {

        if (!empty($user_id)) {
            if (is_numeric($user_id) && is_numeric($value)) {
                $table_field['status'] = $value;
                if ($this->Model_general->set_active_or_inactive($table = "users", $table_field, $user_id)) {
                    if ($value == 1) {
                        $this->session->set_flashdata('success', ACTIVE_MESSAGE);
                    } else {
                        $this->session->set_flashdata('success', INACTIVE_MESSAGE);
                    }
                    redirect('User/index');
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
     * @Date    :   2017-10-18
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
     * @Date    :   2017-10-18
     */
    function _get_posted_data() {

        $data['user_type'] = $this->input->post('user_type');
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
     * @Date    :   2017-10-18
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
            $this->form_validation->set_rules('user_type', 'User Type', 'trim|required');
            $this->form_validation->set_rules('user_role', 'User Role', 'trim|required');
            $this->form_validation->set_rules('full_name', 'User Full Name', 'trim|required');
            $this->form_validation->set_rules('user_email', 'User Email Address', 'trim|required|valid_email');
            $this->form_validation->set_rules('password', 'User Password', 'trim|required');
            $this->form_validation->set_rules('verify_password', 'Password Confirmation', 'required|matches[password]');
            $this->form_validation->set_rules('status', 'Status', 'trim|required');
        }
    }

    /**
     * Action To Generate User roles combo by user cration type
     *
     * @uses    :   To Generate User roles combo by user cration type
     * @access  :   public
     * @param   :   void
     * @return  :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_get_user_role() {
        $callback_message = array();
        $user_type = $this->input->post('user_type');
        if (!empty($user_type) && is_numeric($user_type)) {
            $role_list = $this->Model_user->get_user_role_by_type($user_type);
            if (!empty($role_list)) {
                $callback_message['status'] = 'success';
                $callback_message['role_list'] = $role_list;
            } else {
                $callback_message['status'] = 'failure';
                $callback_message['message'] = 'No data found';
            }
        }
        $this->output->enable_profiler(FALSE);
        echo json_encode($callback_message);
    }

}
