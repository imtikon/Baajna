<?php

/**
 * ALBUM Controller Class.
 * @pupose          :   Manage album information
 *
 * @filesource      :   application/controllers/album.php
 * @package         :   Baajna
 * @subpackage      :   Baajna.controllers.album
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
class Album extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('custom'));
        $this->load->Model(array('Model_album', 'Model_general'));
    }

    /**
     * Album Index page
     * @uses    :   Generate Album Index page
     * @access  :   public
     * @return  :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     * */
    function index() {

        $search_data = $this->input->get();
        $module_data = $this->get_module_info();
        $cond = array();
        if (!empty($search_data)) {
            $cond['name'] = trim(isset($search_data['album_name']) ? $search_data['album_name'] : '');
            $cond['status'] = isset($search_data['status']) ? $search_data['status'] : '';
            $cond['show_entries'] = isset($search_data['show_entries']) ? $search_data['show_entries'] : '';
        }

        $this->load->library('pagination');
        $config['enable_query_string'] = TRUE;
        $config['suffix'] = "?" . http_build_query($search_data, "&amp;");
        $config['base_url'] = site_url('Album/index');
        $config['first_url'] = $config['base_url'] . "?" . http_build_query($search_data, "&amp;");
        if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
            $no_of_rows = isset($cond['status']) ? $this->Model_general->count_total_row_role_wise($module_data, $table = 'album_list', $cond) : $this->Model_general->count_total_row_role_wise($module_data, $table = 'album_list');
        } else {
            $no_of_rows = isset($cond['status']) ? $this->Model_album->get_list(null, null, -1, -1, $cond) : $this->Model_general->count_total_row_table_wise($table = 'album_list');
        }
        $config['total_rows'] = isset($no_of_rows) ? $no_of_rows : 0;
        $total = $config['total_rows'];
        $config['per_page'] = !empty($cond['show_entries']) ? $cond['show_entries'] : ROW_PER_PAGE;
        $this->pagination->initialize($config);
        $offset = (int) $this->uri->segment(3);
        if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
            $is_admin = FALSE;
            $data['album_list'] = $this->Model_album->get_list($module_data, $is_admin, $config['per_page'], $offset, $cond);
        } else {
            $is_admin = TRUE;
            $data['album_list'] = $this->Model_album->get_list(null, $is_admin, $config['per_page'], $offset, $cond);
        }
        $data['search'] = 1;
        if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
            $data['search'] = 0;
        }
        $data['search_data'] = $search_data;
        $data['counter'] = $offset;
        $data['total_rows'] = " Total &nbsp;" . $total . "&nbsp;Album Found ";
        $data['headline'] = " Album Information";
        $this->layout->view('album/index', $data);
    }

    //Action to Add Album Information
    /**
     * @uses    :   To Add Album Information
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
                    'name' => $data['name'],
                    'name_bn' => $data['name_bn'],
                    'details' => $data['details'],
                    'details_bn' => $data['details_bn'],
                    'status' => $data['status'],
                    'release_date' => $data['release_date'],
                    'is_virtual_album' => $data['is_virtual_album'],
                    'is_featured_list' => $data['is_featured_list'],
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
                    $album_insert = $this->Model_album->add_data($add_data);
                    if ($album_insert) {
                        $this->session->set_flashdata('success', ADD_MESSAGE);
                    } else {
                        $this->session->set_flashdata('error', ERROR_MESSAGE);
                    }
                    redirect('Album/index');
                }
            }
        }
        $data['title'] = "Baajna";
        $data['headline'] = "Add Album Information";
        $this->layout->view('album/add', $data);
    }

    //Action to Edit Album Information
    /**
     * @uses    :   To Edit Album Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $album_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function edit($album_id = null) {

        //redirect if no id provided
        if (empty($album_id) && !$_POST) {
            $this->session->set_flashdata('warning', 'Invalid ID provided');
            redirect('Album/index');
        }

        if ($_POST) {
            $album_id = $this->input->post('album_id');
            $this->_prepare_validation();
            if ($this->form_validation->run() === TRUE) {

                $data = $this->_get_posted_data();
                $update_data = array(
                    'name' => $data['name'],
                    'name_bn' => $data['name_bn'],
                    'details' => $data['details'],
                    'details_bn' => $data['details_bn'],
                    'status' => $data['status'],
                    'release_date' => $data['release_date'],
                    'is_virtual_album' => $data['is_virtual_album'],
                    'is_featured_list' => $data['is_featured_list'],
                    'modified_date' => $this->get_current_date_or_sync_time(1),
                    'modified_by' => $this->get_user_id(),
                    'mod_time' => $this->get_current_date_or_sync_time(0),
                );

                $image_error_null = TRUE;
                if (!empty($_FILES['cover_image']['name'])) {

                    $image_info = $this->Model_album->simple_read('album_list', (array('id' => $album_id)), 'cover_image');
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
                    $album_update = $this->Model_album->update_data($update_data, $album_id);
                    if ($album_update) {
                        $this->session->set_flashdata('success', EDIT_MESSAGE);
                    } else {
                        $this->session->set_flashdata('error', ERROR_MESSAGE);
                    }
                    redirect('Album/index');
                }
            }
        }
        $data['row'] = $this->Model_album->read($album_id);
        $data['headline'] = "Edit Album Information";
        $this->layout->view('album/add', $data);
    }

    //Action to Delete Album Information
    /**
     * @uses    :   To Delete Album Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $album_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($album_id) {

        $has_entry = $this->Model_album->is_dependency_found('songs_album', array('album_id' => $album_id));
        if ($has_entry) {
            $this->session->set_flashdata('warning', DEPENDENT_DATA_FOUND);
        } else {
            $image_info = $this->Model_album->simple_read('album_list', (array('id' => $album_id)), 'cover_image');
            if (isset($image_info->cover_image)) {
                unlink_image($image_info->cover_image);
            }
            if ($this->Model_album->delete($album_id)) {
                $this->session->set_flashdata('success', DELETE_MESSAGE);
            }
        }
        redirect('Album/index');
    }

    //Action to Change Status of Album
    /**
     * @uses    :   To Change Status of Album
     * @access  :   Public
     * @return  :   void
     * @param   :   $album_id, $value
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function set_active_or_inactive($album_id, $value) {

        if (!empty($album_id)) {
            if (is_numeric($album_id) && is_numeric($value)) {
                $table_field['status'] = $value;
                if ($this->Model_general->set_active_or_inactive($table = "album_list", $table_field, $album_id)) {
                    if ($value == 1) {
                        $this->session->set_flashdata('success', ACTIVE_MESSAGE);
                    } else {
                        $this->session->set_flashdata('success', INACTIVE_MESSAGE);
                    }
                    redirect('Album/index');
                }
            }
        }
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
        $data['release_date'] = $this->input->post('release_date');
        $data['status'] = $this->input->post('status');
        $data['is_virtual_album'] = $this->input->post('is_virtual_album');
        $data['is_featured_list'] = $this->input->post('is_featured_list');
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
        $this->form_validation->set_rules('name', 'Album Name', 'trim|required');
        $this->form_validation->set_rules('name_bn', 'Album Bangla Name', 'trim|required');
        $this->form_validation->set_rules('details', 'Album Details In English', 'trim|required');
        $this->form_validation->set_rules('details_bn', 'Album Details In Bangla', 'trim|required');
        $this->form_validation->set_rules('release_date', 'Album Release date', 'trim|required');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');
    }

    //Action to Check Album name Already exist or not through Ajax
    /**
     * @uses    :   To Check Album name Already exist or not through Ajax
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_check_album_name_exist() {

        $callback_message = array();
        $query = trim($this->input->post('english_name'));
        $result = $this->Model_general->check_name_exist($table_name = "album_list", $field_name = "name", $query);

        if (count($result) > 0) {
            $callback_message['status'] = 'failure';
            $callback_message['message'] = 'Album Name is Already Exist';
        } else {
            $callback_message['status'] = 'success';
            $callback_message['message'] = 'NO DEPENDENCY FOUND';
        }
        echo json_encode($callback_message);
    }

    //Action to Check Album Bangla name Already exist or not through Ajax
    /**
     * @uses    :   To Check Album Bangla name Already exist or not through Ajax
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_check_album_bangla_name_exist() {

        $callback_message = array();
        $query = trim($this->input->post('bangla_name'));
        $result = $this->Model_general->check_name_exist($table_name = "album_list", $field_name = "name_bn", $query);
        if (count($result) > 0) {
            $callback_message['status'] = 'failure';
            $callback_message['message'] = 'Album Bangla Name is Already Exist';
        } else {
            $callback_message['status'] = 'success';
            $callback_message['message'] = 'NO DEPENDENCY FOUND';
        }
        echo json_encode($callback_message);
    }

    /**
     * Ajax Autocomplete Function To Get Album Information 
     * @uses    :   Ajax Autocomplete Function To Get Album Information
     * @access  :   Public
     * @return  :   Array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_get_album_list_auto() {

        $album_name = $this->input->post('query');
        $query = trim($album_name);
        $result = $this->Model_album->get_album_list_auto_ajax($query);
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

    /**
     * Ajax Function To Get Album Id wise song list
     * @uses    :   Ajax Function To Get Album Id wise song list
     * @access  :   Public
     * @return  :   Array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_album_id_wise_all_song() {

        $module_data = $this->get_module_info();
        $album_id = $this->input->post('album_id');
        $result = "";
        if (!empty($album_id) && is_numeric($album_id)) {
            if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
                $result = $this->Model_album->get_album_id_wise_song_list($album_id, $module_data);
            } else {
                $result = $this->Model_album->get_album_id_wise_song_list($album_id);
            }
        }
        echo json_encode($result);
    }

}
