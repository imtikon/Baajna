<?php

/**
 * ROYALTY HOLDER Controller Class.
 * @pupose          :   Manage ROYALTY HOLDER information
 *
 * @filesource      :   application/controllers/Royalty_holder.php
 * @package         :   Baajna
 * @subpackage      :   Baajna.controllers.Royalty_holder
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
class Royalty_holder extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('custom'));
        $this->load->Model(array('Model_royalty_holder', 'Model_general'));
    }

    /**
     * Royalty holder Index page
     * @author  :   Md. Rokibul Hasan
     * @uses    :   Generate Royalty holder Index page
     * @access  :   public
     * @return  :   void
     * @Date    :   2017-10-18
     * */
    public function index() {

        $data = $this->_load_combo_data();
        $search_data = $this->input->get();
        $cond = array();
        if (!empty($search_data)) {
            $cond['name'] = trim(isset($search_data['royalty_holder_name']) ? $search_data['royalty_holder_name'] : '');
            $cond['status'] = isset($search_data['status']) ? $search_data['status'] : '';
            $cond['show_entries'] = isset($search_data['show_entries']) ? $search_data['show_entries'] : '';
        }

        $this->load->library('pagination');
        $config['enable_query_string'] = TRUE;
        $config['suffix'] = "?" . http_build_query($search_data, "&amp;");
        $config['base_url'] = site_url('Royalty_holder/index');
        $config['first_url'] = $config['base_url'] . "?" . http_build_query($search_data, "&amp;");
        $total = isset($cond['status']) ? $this->Model_royalty_holder->get_list(-1, -1, $cond) : $this->Model_general->count_total_row_table_wise($table = 'royalty_holder_list');
        $config['total_rows'] = $total;
        $config['per_page'] = !empty($cond['show_entries']) ? $cond['show_entries'] : ROW_PER_PAGE;
        $this->pagination->initialize($config);
        $offset = (int) $this->uri->segment(3);

        $data['royalty_holder_list'] = $this->Model_royalty_holder->get_list($config['per_page'], $offset, $cond);
        $data['search_data'] = $search_data;
        $data['counter'] = $offset;
        $data['total_rows'] = " Total &nbsp;" . $total . "&nbsp;Royalty Holder Found ";
        $data['headline'] = " List of Royalty Holder ";
        $this->layout->view('royalty_holder/index', $data);
    }

    //Action to Add Royalty holder Information
    /**
     * @uses    :   To Add Royalty holder Information
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function add() {

        $this->session->set_flashdata('error', '');
        $this->_prepare_validation();
        if ($_POST) {
            $data = $this->_get_posted_data();
            if ($this->form_validation->run() === TRUE) {
                $royalty_role = implode(',', $data['royalty_role']);
                $add_data = array(
                    'name' => $data['name'],
                    'name_bn' => $data['name_bn'],
                    'details' => $data['details'],
                    'details_bn' => $data['details_bn'],
                    'royalty_role' => $royalty_role,
                    'status' => $data['status'],
                    'created_date' => $this->get_current_date_or_sync_time(1),
                    'created_by' => $this->get_user_id(),
                    'mod_time' => $this->get_current_date_or_sync_time(0),
                );
                $image_error_null = TRUE;
                if (!empty($_FILES['cover_image']['name'])) {
                    $image = upload_image($_FILES); //calling helper
                    if ($image) {
                        resize_image($image); //calling helper
                        $add_data['cover_image'] = $image;
                    } else {
                        $image_error_null = FALSE;
                        $this->session->set_flashdata('error', $this->upload->display_errors());
                    }
                }

                if ($image_error_null) {
                    $royalty_holder_insert = $this->Model_royalty_holder->add_data($add_data);
                    if ($royalty_holder_insert) {
                        $last_id = $this->Model_royalty_holder->get_new_id($table = "royalty_holder_list", 'id');
                        $royalty_holder_id = $last_id - 1;
                        if (!empty($data['royalty_role'])) {
                            foreach ($data['royalty_role'] as $key => $row) {
                                $rel_data[$key]['royalty_holder_id'] = $royalty_holder_id;
                                $rel_data[$key]['role_id'] = $row;
                            }
                        }
                        $royalty_holder_update = $this->Model_royalty_holder->add_data(null, $rel_data, $royalty_holder_id);
                        if ($royalty_holder_update) {
                            $this->session->set_flashdata('success', ADD_MESSAGE);
                        } else {
                            $this->session->set_flashdata('error', ERROR_MESSAGE);
                        }
                        redirect('Royalty_holder/index');
                    }
                }
            }
        }
        $data = $this->_load_combo_data();
        $data['title'] = "Baajna";
        $data['headline'] = "Add Royalty Holder Information";
        $this->layout->view('royalty_holder/add', $data);
    }

    //Action to Edit Royalty holder Information
    /**
     * @uses    :   To Edit Royalty holder Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $artist_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function edit($royalty_holder_id = null) {

        //redirect if no id provided
        if (empty($royalty_holder_id) && !$_POST) {
            $this->session->set_flashdata('warning', 'Invalid ID provided');
            redirect('Royalty_holder/index');
        }

        $data = $this->_load_combo_data();
        if ($_POST) {

            $royalty_holder_id = $this->input->post('royalty_holder_id');
            $this->_prepare_validation();
            if ($this->form_validation->run() === TRUE) {
                $data = $this->_get_posted_data();
                $royalty_role = implode(',', $data['royalty_role']);
                $update_data = array(
                    'name' => $data['name'],
                    'name_bn' => $data['name_bn'],
                    'details' => $data['details'],
                    'details_bn' => $data['details_bn'],
                    'royalty_role' => $royalty_role,
                    'status' => $data['status'],
                    'modified_date' => $this->get_current_date_or_sync_time(1),
                    'modified_by' => $this->get_user_id(),
                    'mod_time' => $this->get_current_date_or_sync_time(0),
                );

                if (!empty($data['royalty_role'])) {
                    foreach ($data['royalty_role'] as $key => $row) {
                        $rel_data[$key]['royalty_holder_id'] = $royalty_holder_id;
                        $rel_data[$key]['role_id'] = $row;
                    }
                }
                $image_error_null = TRUE;
                if (!empty($_FILES['cover_image']['name'])) {

                    $image_info = $this->Model_royalty_holder->simple_read('royalty_holder_list', (array('id' => $royalty_holder_id)), 'cover_image');
                    if (isset($image_info->cover_image)) {
                        unlink_image($image_info->cover_image); //calling helper
                    }
                    $image = upload_image($_FILES); //calling helper
                    if ($image) {
                        resize_image($image); //calling helper
                        $update_data['cover_image'] = $image;
                    } else {
                        $image_error_null = FALSE;
                        $this->session->set_flashdata('error', $this->upload->display_errors());
                    }
                }
                if ($image_error_null) {
                    $royalty_holder_update = $this->Model_royalty_holder->update_data($update_data, $royalty_holder_id, $rel_data);
                    if ($royalty_holder_update) {
                        $this->session->set_flashdata('success', EDIT_MESSAGE);
                    } else {
                        $this->session->set_flashdata('error', ERROR_MESSAGE);
                    }
                    redirect('Royalty_holder/index');
                }
            }
        }

        $data['row'] = $this->Model_royalty_holder->read($royalty_holder_id);
        $data['headline'] = "Edit Royalty Holder Information";
        $this->layout->view('royalty_holder/add', $data);
    }

    //Action to Delete Royalty holder Information
    /**
     * @uses    :   To Delete Royalty holder Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $royalty_holder_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($royalty_holder_id) {

        $role_of_royalty_holder = $this->Model_royalty_holder->simple_read('royalty_relation_type', (array('royalty_holder_id' => $royalty_holder_id)), 'role_id', 1);
        if (!empty($role_of_royalty_holder)) {
            foreach ($role_of_royalty_holder as $role_row) {
                if ($role_row['role_id'] == 5) {
                    $has_entry = $this->Model_royalty_holder->simple_read('songs_artist', (array('artist_id' => $royalty_holder_id)), 'artist_id');
                    if ($has_entry) {
                        $this->session->set_flashdata('warning', DEPENDENT_DATA_FOUND . "This Royalty Holder has an entry as artist in song ");
                        break;
                    }
                } elseif ($role_row['user_role_id'] == 6) {
                    $has_entry = $this->Model_royalty_holder->simple_read('songs_distributor_relation', (array('artist_id' => $royalty_holder_id)), 'artist_id');
                    if ($has_entry) {
                        $this->session->set_flashdata('warning', DEPENDENT_DATA_FOUND . "This Royalty Holder has an entry as distributor in song ");
                        break;
                    }
                } elseif ($role_row['user_role_id'] == 7) {
                    $has_entry = $this->Model_royalty_holder->simple_read('songs_composer_relation', (array('artist_id' => $royalty_holder_id)), 'artist_id');
                    if ($has_entry) {
                        $this->session->set_flashdata('warning', DEPENDENT_DATA_FOUND . "This Royalty Holder has an entry as Composer in song ");
                        break;
                    }
                }
            }
        }
        if (empty($has_entry)) {
            $image_info = $this->Model_royalty_holder->simple_read('royalty_holder_list', (array('id' => $royalty_holder_id)), 'cover_image');
            if (isset($image_info->cover_image)) {
                unlink_image($image_info->cover_image);
            }
            if ($this->Model_royalty_holder->delete($royalty_holder_id)) {
                $this->session->set_flashdata('success', DELETE_MESSAGE);
            }
        }
        redirect('royalty_holder/index');
    }

    //Action to Change status of Royalty holder
    /**
     * @uses    :   To Change status of Royalty holder
     * @access  :   Public
     * @return  :   void
     * @param   :   $royalty_holder_id, $value
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function set_active_or_inactive($royalty_holder_id, $value) {

        if (!empty($artist_id)) {
            if (is_numeric($artist_id) && is_numeric($value)) {
                $table_field['status'] = $value;
                if ($this->Model_general->set_active_or_inactive($table = "royalty_holder_list", $table_field, $royalty_holder_id)) {
                    if ($value == 1) {
                        $this->session->set_flashdata('success', ACTIVE_MESSAGE);
                    } else {
                        $this->session->set_flashdata('success', INACTIVE_MESSAGE);
                    }
                    redirect('royalty_holder/index');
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
        $data['royalty_role_from_user_roles'] = $this->Model_royalty_holder->get_role_of_royalty_holder_for_combo();
        return $data;
    }

    //To Get All Posted data from form
    /**
     * @uses    :   To Get All Posted data from form
     * @access  :   Public
     * @return  :   array
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function _get_posted_data() {
        $data['name'] = $this->input->post('name');
        $data['name_bn'] = $this->input->post('name_bn');
        $data['details'] = $this->input->post('details');
        $data['details_bn'] = $this->input->post('details_bn');
        $data['royalty_role'] = $this->input->post('royalty_role');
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
        $this->form_validation->set_rules('name', 'Name', 'trim|required');
        $this->form_validation->set_rules('name_bn', 'Bangla Name', 'trim|required');
        $this->form_validation->set_rules('details', 'Details In English', 'trim|required');
        $this->form_validation->set_rules('details_bn', 'Details In Bangla', 'trim|required');
        $this->form_validation->set_rules('royalty_role[]', 'Royalty Role', 'trim|required');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');
    }

    /**
     * Ajax Autocomplete Function To Get Royalty holder Information 
     * @uses    :   Ajax Autocomplete Function To Get Royalty holder Information
     * @access  :   Public
     * @return  :   Array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function ajax_get_royalty_holder_list_auto() {

        $royalty_holder_name = $this->input->post('query');
        $query = trim($royalty_holder_name);
        $result = $this->Model_royalty_holder->get_royalty_holder_list_auto($query);
        $data = array();
        if (!empty($result)) {
            foreach ($result as $row) {
                $data[] = $row['name'];
            }
        } else {
            $data['status'] = "Failure";
            $data['message'] = "No Data Found";
        }
        echo json_encode($data);
    }

}
