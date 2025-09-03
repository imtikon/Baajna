<?php

/**
 * USER ROLE Controller Class.
 * @pupose          :   Manage user role information
 *
 * @filesource      :   application/controllers/User_role.php
 * @package         :   Baajna
 * @subpackage      :   Baajna.controllers.User_role
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
class User_role extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('custom'));
        $this->load->library('encryption');
        $this->load->Model(array('Model_user_role', 'Model_general'));
    }

    /**
     * User Role Index page
     * @uses    :   Generate User Role Index page
     * @access  :   public
     * @return  :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     * */
    function index() {

        $this->load->library('pagination');
        $config['base_url'] = site_url('User_role/index');
        $total = $this->Model_user_role->get_list(-1, -1, $cond = null);
        $config['total_rows'] = $total;
        $config['per_page'] = ROW_PER_PAGE;
        $this->pagination->initialize($config);
        $offset = (int) $this->uri->segment(3);

        $data['user_role_list'] = $this->Model_user_role->get_list($config['per_page'], $offset, $cond = null);
        $data['counter'] = $offset;
        $data['total_rows'] = " Total &nbsp;" . $config['total_rows'] . "&nbsp;User Role Found ";
        $data['headline'] = " User Role Information";
        $this->layout->view('user_role/index', $data);
    }

    //Action to Add user role Information
    /**
     * @uses    :   To Add user role Information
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
                    'name' => $data['role_name'],
                    'parent_id' => $data['parent_id'],
                    'status' => $data['status'],
                );
                $user_role_insert = $this->Model_user_role->add_data($add_data);
                if ($user_role_insert) {
                    $this->session->set_flashdata('success', ADD_MESSAGE);
                    redirect('User_role/index');
                }
            }
        }
        $data = $this->_load_combo_data();
        $data['title'] = "Baajna";
        $data['headline'] = "Add User Role Information";
        $this->layout->view('user_role/add', $data);
    }

    //Action to Edit user role Information
    /**
     * @uses    :   To Edit user role Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $role_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function edit($role_id = null) {

        //redirect if no id provided
        if (empty($role_id) && !$_POST) {
            $this->session->set_flashdata('warning', 'Invalid ID provided');
            redirect('User_role/index');
        }

        if ($_POST) {
            $role_id = $this->input->post('role_id');
            $this->_prepare_validation();
            if ($this->form_validation->run() === TRUE) {

                $data = $this->_get_posted_data();
                $update_data = array(
                    'name' => $data['role_name'],
                    'parent_id' => $data['parent_id'],
                    'status' => $data['status'],
                );

                $user_role_update = $this->Model_user_role->update_data($update_data, $role_id);
                if ($user_role_update) {
                    $this->session->set_flashdata('success', EDIT_MESSAGE);
                    redirect('User_role/index');
                }
            }
        }
        $data = $this->_load_combo_data();
        $data['row'] = $this->Model_user_role->read($role_id);
        $data['headline'] = "Edit Album Information";
        $this->layout->view('user_role/add', $data);
    }

    //Action to Delete user role Information
    /**
     * @uses    :   To Delete user role Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $role_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($role_id) {

        if (($role_id == 2) || ($role_id == 3) || ($role_id == 4)) {
            $this->session->set_flashdata('warning', DEPENDENT_DATA_FOUND);
            redirect('User_role/index');
        } else {
            $has_entry = $this->Model_user_role->is_dependency_found('royalty_relation_type', array('role_id' => $role_id));
            if ($has_entry) {
                $this->session->set_flashdata('warning', DEPENDENT_DATA_FOUND);
            } else {
                if ($this->Model_user_role->delete($role_id)) {
                    $this->session->set_flashdata('success', DELETE_MESSAGE);
                }
            }
        }
        redirect('User_role/index');
    }

    //Action to Change status of user role
    /**
     * @uses    :   To Change status of user role
     * @access  :   Public
     * @return  :   void
     * @param   :   $role_id, $value
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function set_active_or_inactive($role_id, $value) {

        if (!empty($role_id)) {
            if (is_numeric($role_id) && is_numeric($value)) {
                $table_field['status'] = $value;
                if ($this->Model_general->set_active_or_inactive($table = "user_roles", $table_field, $role_id)) {
                    if ($value == 1) {
                        $this->session->set_flashdata('success', ACTIVE_MESSAGE);
                    } else {
                        $this->session->set_flashdata('success', INACTIVE_MESSAGE);
                    }
                    redirect('User_role/index');
                }
            }
        }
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

        $data['parent_id'] = $this->input->post('cbo_parent');
        $data['role_name'] = $this->input->post('role_name');
        $data['status'] = $this->input->post('status');
        return $data;
    }

    /**
     * Loads data to combo box
     * @author  :   Md. Rokibul Hasan
     * @uses    :   To load data of user role to combo box
     * @access  :   private
     * @param   :   void
     * @return  :   array 
     */
    function _load_combo_data() {

        //$current_role_data = $this->Model_user_role->read($this->get_role_id());
        $data['parent_list'] = $this->Model_user_role->get_list(null, null, $this->get_role_id());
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
        $this->form_validation->set_rules('cbo_parent', 'User Role Parent', 'trim|required');
        $this->form_validation->set_rules('role_name', 'User Role Name', 'trim|required');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');
    }

    //Action to Check User Role name Already exist or not through Ajax
    /**
     * @uses    :   To Check User Role Already exist or not through Ajax
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function ajax_check_role_name_exist() {

        $callback_message = array();
        $query = trim($this->input->post('english_name'));
        $result = $this->Model_general->check_name_exist($table_name = "user_roles", $field_name = "name", $query);

        if (count($result) > 0) {
            $callback_message['status'] = 'failure';
            $callback_message['message'] = 'User Role Name is Already Exist';
        } else {
            $callback_message['status'] = 'success';
            $callback_message['message'] = 'NO DEPENDENCY FOUND';
        }
        echo json_encode($callback_message);
    }

    //Action to Generate and save User role wise privileges
    /**
     * @uses    :   To Generate and save User role wise privileges
     * @access  :   Public
     * @param   :   $role_id
     * @return  :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function user_role_wise_privileges($role_id = null) {

        if (empty($role_id)) {
            return false;
        }
        if ($_POST) {
            $this->Model_user_role->save_user_role_wise_privileges($_POST['data'], $role_id);
            $this->session->set_flashdata('success', 'User Role Wise Privileges Successfully Saved');
            redirect('User_role/index');
        }

        $this->load->library('role_wise_privileges');
        $data['saved_data'] = $this->Model_user_role->get_user_role_wise_privileges($role_id);
        $data['items'] = $this->role_wise_privileges->generate_role_data();
        $data['headline'] = " Set User Role Wise Privileges";
        $this->layout->view("user_role/user_role_wise_privileges", $data);
    }

}
