<?php

/**
 * SUB GENRE Controller Class.
 * @pupose          :   Manage genre information
 *
 * @filesource      :   application/controllers/Sub_genre.php
 * @package         :   Baajna
 * @subpackage      :   Baajna.controllers.Sub_genre
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
class Sub_genre extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('custom'));
        $this->load->Model(array('Model_sub_genre', 'Model_general'));
    }

    /**
     * SUB GENRE Index page
     * @author  :   Md. Rokibul Hasan
     * @uses    :   Generate SUB GENRE Index page
     * @access  :   public
     * @return  :   void
     * @Date    :   2017-10-18
     * */
    public function index() {

        $search_data = $this->input->get();
        $module_data = $this->get_module_info();
        $cond = array();
        if (!empty($search_data)) {
            $cond['name'] = trim(isset($search_data['sub_genre_name']) ? $search_data['sub_genre_name'] : '');
            $cond['status'] = isset($search_data['status']) ? $search_data['status'] : '';
            $cond['show_entries'] = isset($search_data['show_entries']) ? $search_data['show_entries'] : '';
        }

        $this->load->library('pagination');
        $config['enable_query_string'] = TRUE;
        $config['suffix'] = "?" . http_build_query($search_data, "&amp;");
        $config['base_url'] = site_url('Sub_genre/index');
        $config['first_url'] = $config['base_url'] . "?" . http_build_query($search_data, "&amp;");
        if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
            $no_of_rows = isset($cond['status']) ? $this->Model_general->count_total_row_role_wise($module_data, $table = 'song_sub_genre', $cond) : $this->Model_general->count_total_row_role_wise($module_data, $table = 'song_sub_genre');
        } else {
            $no_of_rows = isset($cond['status']) ? $this->Model_sub_genre->get_list(null, null, -1, -1, $cond) : $this->Model_general->count_total_row_table_wise($table = 'song_sub_genre');
        }
        $config['total_rows'] = isset($no_of_rows) ? $no_of_rows : 0;
        $total = $config['total_rows'];
        $config['per_page'] = !empty($cond['show_entries']) ? $cond['show_entries'] : ROW_PER_PAGE;
        $this->pagination->initialize($config);
        $offset = (int) $this->uri->segment(3);

        if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
            $is_admin = FALSE;
            $data['sub_genre_list'] = $this->Model_sub_genre->get_list($module_data, $is_admin, $config['per_page'], $offset, $cond);
        } else {
            $is_admin = TRUE;
            $data['sub_genre_list'] = $this->Model_sub_genre->get_list(null, $is_admin, $config['per_page'], $offset, $cond);
        }
        $data['search'] = 1;
        if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
            $data['search'] = 0;
        }

        $data['search_data'] = $search_data;
        $data['counter'] = $offset;
        $data['total_rows'] = " Total &nbsp;" . $total . "&nbsp;Sub Genre Found ";
        $data['headline'] = " Genre Information";
        $this->layout->view('sub_genre/index', $data);
    }

    //Action to Add Genre Information
    /**
     * @uses    :   To Add Genre Information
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
                $add_data = array(
                    'genre_id' => $data['genre_id'],
                    'name' => $data['name'],
                    'name_bn' => $data['name_bn'],
                    'status' => $data['status'],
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
                    $sub_genre_insert = $this->Model_sub_genre->add_data($add_data);
                    if ($sub_genre_insert) {
                        $this->session->set_flashdata('success', ADD_MESSAGE);
                    } else {
                        $this->session->set_flashdata('error', ERROR_MESSAGE);
                    }
                    redirect('Sub_genre/index');
                }
            }
        }
        $data = $this->_load_combo_data();
        $data['title'] = "Baajna";
        $data['headline'] = "Add Sub Genre Information";
        $this->layout->view('sub_genre/add', $data);
    }

    //Action to Edit Genre Information
    /**
     * @uses    :   To Edit Genre Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $genre_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function edit($sub_genre_id = null) {

        //redirect if no id provided
        if (empty($sub_genre_id) && !$_POST) {
            $this->session->set_flashdata('warning', 'Invalid ID provided');
            redirect('Sub_genre/index');
        }
        $data = $this->_load_combo_data();
        if ($_POST) {
            $sub_genre_id = $this->input->post('sub_genre_id');
            $this->_prepare_validation();
            if ($this->form_validation->run() === TRUE) {
                $data = $this->_get_posted_data();
                $update_data = array(
                    'genre_id' => $data['genre_id'],
                    'name' => $data['name'],
                    'name_bn' => $data['name_bn'],
                    'status' => $data['status'],
                    'mod_time' => $this->get_current_date_or_sync_time(0),
                );
                $image_error_null = TRUE;
                if (!empty($_FILES['cover_image']['name'])) {
                    $image_info = $this->Model_sub_genre->simple_read('song_sub_genre', (array('id' => $sub_genre_id)), 'cover_image');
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
                    $sub_genre_update = $this->Model_sub_genre->update_data($update_data, $genre_id);
                    if ($sub_genre_update) {
                        $this->session->set_flashdata('success', EDIT_MESSAGE);
                    } else {
                        $this->session->set_flashdata('error', ERROR_MESSAGE);
                    }
                    redirect('Sub_genre/index');
                }
            }
        }
        $data['row'] = $this->Model_sub_genre->read($sub_genre_id);
        $data['headline'] = "Edit Sub Genre Information";
        $this->layout->view('sub_genre/add', $data);
    }

    //Action to Delete Genre Information
    /**
     * @uses    :   To Delete Genre Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $genre_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($sub_genre_id) {

        $has_entry = $this->Model_sub_genre->is_dependency_found('song_sub_genre_relation', array('sub_genre_id' => $sub_genre_id));
        if ($has_entry) {
            $this->session->set_flashdata('warning', DEPENDENT_DATA_FOUND);
        } else {
            $image_info = $this->Model_sub_genre->simple_read('song_sub_genre', (array('id' => $sub_genre_id)), 'cover_image');
            if (isset($image_info->image)) {
                unlink_image($image_info->image);
            }
            if ($this->Model_sub_genre->delete($sub_genre_id)) {
                $this->session->set_flashdata('success', DELETE_MESSAGE);
            }
        }
        redirect('Sub_genre/index');
    }

    //Action to Change the status of Genre
    /**
     * @uses    :   To Change the status of Genre
     * @access  :   Public
     * @return  :   void
     * @param   :   $genre_id, $value
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function set_active_or_inactive($sub_genre_id, $value) {

        if (!empty($sub_genre_id)) {
            if (is_numeric($sub_genre_id) && is_numeric($value)) {
                $table_field['status'] = $value;
                if ($this->Model_general->set_active_or_inactive($table = "song_sub_genre", $table_field, $sub_genre_id)) {
                    if ($value == 1) {
                        $this->session->set_flashdata('success', ACTIVE_MESSAGE);
                    } else {
                        $this->session->set_flashdata('success', INACTIVE_MESSAGE);
                    }
                    redirect('Sub_genre/index');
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
        $data['genre_list'] = $this->Model_general->get_genre_list_for_combo();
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
        $data = array();
        $data['name'] = $this->input->post('name');
        $data['name_bn'] = $this->input->post('name_bn');
        $data['genre_id'] = $this->input->post('genre_id');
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
        $this->form_validation->set_rules('name', 'Sub Genre Name', 'trim|required');
        $this->form_validation->set_rules('name_bn', 'Sub Genre Bangla Name', 'trim|required');
        $this->form_validation->set_rules('genre_id', 'Genre', 'trim|required');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');
    }

    //Action to Check Genre name Already exist or not through Ajax
    /**
     * @uses    :   To Check Genre name Already exist or not through Ajax
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_check_sub_genre_name_exist() {

        $callback_message = array();
        $query = $this->input->post('english_name');
        $result = $this->Model_general->check_name_exist($table_name = "song_sub_genre", $field_name = "name", $query);

        if (count($result) > 0) {
            $callback_message['status'] = 'failure';
            $callback_message['message'] = 'Sub Genre Name is Already Exist';
        } else {
            $callback_message['status'] = 'success';
            $callback_message['message'] = 'NO DEPENDENCY FOUND';
        }
        echo json_encode($callback_message);
    }

    //Action to Check Genre Bangla name Already exist or not through Ajax
    /**
     * @uses    :   To Check Genre Bangla name Already exist or not through Ajax
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_check_sub_genre_bangla_name_exist() {

        $callback_message = array();
        $query = $this->input->post('bangla_name');
        $result = $this->Model_general->check_name_exist($table_name = "song_sub_genre", $field_name = "name_bn", $query);
        if (count($result) > 0) {
            $callback_message['status'] = 'failure';
            $callback_message['message'] = 'Sub Genre Bangla Name is Already Exist';
        } else {
            $callback_message['status'] = 'success';
            $callback_message['message'] = 'NO DEPENDENCY FOUND';
        }
        echo json_encode($callback_message);
    }

    /**
     * Ajax Autocomplete Function To Get Genre suggesstion
     * @uses    :   Ajax Autocomplete Function To Get Genre suggesstion
     * @access  :   Public
     * @return  :   Array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_get_sub_genre_list_auto() {

        $genre_name = $this->input->post('query');
        $query = trim($genre_name);
        $result = $this->Model_sub_genre->get_sub_genre_list_auto_ajax($query);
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
