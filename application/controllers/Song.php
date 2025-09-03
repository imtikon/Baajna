<?php

/**
 * SONG Controller Class.
 * @pupose          :   Manage song information
 *
 * @filesource      :   application/controllers/song.php
 * @package         :   Baajna
 * @subpackage      :   Baajna.controllers.song
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
class Song extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('custom'));
        $this->load->Model(array('Model_song', 'Model_general'));
    }

    /**
     * Song Index page
     * @author  :   Md. Rokibul Hasan
     * @uses    :   Generate Song Index page
     * @access  :   public
     * @return  :   void
     * @Date    :   2017-10-18
     * */
    public function index() {

        $data = $this->_load_combo_data();
        $search_data = $this->input->get();
        $module_data = $this->get_module_info();
        $cond = array();
        if (!empty($search_data)) {
            $cond['name'] = trim(isset($search_data['song_name']) ? $search_data['song_name'] : '');
            $cond['status'] = isset($search_data['status']) ? $search_data['status'] : '';
            $cond['show_entries'] = isset($search_data['show_entries']) ? $search_data['show_entries'] : '';
        }

        $this->load->library('pagination');
        $config['enable_query_string'] = TRUE;
        $config['suffix'] = "?" . http_build_query($search_data, "&amp;");
        $config['base_url'] = site_url('Song/index');
        $config['first_url'] = $config['base_url'] . "?" . http_build_query($search_data, "&amp;");
        if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
            $no_of_rows = isset($cond['status']) ? $this->Model_general->count_total_row_role_wise($module_data, $table = 'song_list', $cond) : $this->Model_general->count_total_row_role_wise($module_data, $table = 'song_list');
        } else {
            $no_of_rows = isset($cond['status']) ? $this->Model_song->get_list(null, null, -1, -1, $cond) : $this->Model_general->count_total_row_table_wise($table = 'song_list');
        }
        $config['total_rows'] = $no_of_rows;
        $total = $config['total_rows'];
        $config['per_page'] = !empty($cond['show_entries']) ? $cond['show_entries'] : ROW_PER_PAGE;
        $this->pagination->initialize($config);
        $offset = (int) $this->uri->segment(3);
        if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
            $is_admin = FALSE;
            $data['song_list'] = $this->Model_song->get_list($module_data, $is_admin, $config['per_page'], $offset, $cond);
        } else {
            $is_admin = TRUE;
            $data['song_list'] = $this->Model_song->get_list(null, $is_admin, $config['per_page'], $offset, $cond);
        }
        $data['search'] = 1;
        if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
            $data['search'] = 0;
        }
        $data['search_data'] = $search_data;
        $data['counter'] = $offset;
        $data['total_rows'] = " Total &nbsp;" . $total . "&nbsp;Song Found ";
        $data['headline'] = " Song Information";
        $this->layout->view('song/index', $data);
    }

    //Action to Add Song Information
    /**
     * @uses    :   To Add Song Information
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
                $artist = !empty($data['artist']) ? implode(',', $data['artist']) : "";
                $genre = !empty($data['genre']) ? implode(',', $data['genre']) : "";
                $distributor = !empty($data['distributor']) ? implode(',', $data['distributor']) : "";
                $composer = !empty($data['composer']) ? implode(',', $data['composer']) : "";
                $add_data = array(
                    'name' => $data['name'],
                    'name_bn' => $data['name_bn'],
                    'details' => $data['details'],
                    'details_bn' => $data['details_bn'],
                    'artist_id' => $artist,
                    'genre' => $genre,
                    'distributor_id' => $distributor,
                    'composer_id' => $composer,
                    'release_date' => $data['release_date'],
                    'album_id' => $data['album_id'],
                    'track_number' => $data['track_number'],
                    'duration' => $data['duration'],
                    'country_id' => $data['country_id'],
                    'language_id' => $data['language_id'],
                    'noc' => $data['noc'],
                    'featured_list' => $data['featured_list'],
                    'status' => $data['status'],
                    'created_date' => $this->get_current_date_or_sync_time(1),
                    'created_by' => $this->get_user_id(),
                    'mod_time' => $this->get_current_date_or_sync_time(0),
                );

                $file_upload_error_null = TRUE;
                if (!empty($_FILES['file_name']['name'])) {
                    $mp3 = upload_mp3($_FILES); //calling helper
                    if ($mp3) {
                        $add_data['file_name'] = $mp3;
                        if (!empty($_FILES['encrypt_file']['name'])) {
                            $encrypted_mp3 = upload_encrypted_mp3($_FILES);
                            if ($encrypted_mp3) {
                                $add_data['encrypt_file'] = $encrypted_mp3;
                                if (!empty($_FILES['cover_image']['name'])) {
                                    $image = upload_image($_FILES); //calling helper
                                    if ($image) {
                                        resize_image($image); //calling helper
                                        $add_data['cover_image'] = $image;
                                    } else {
                                        unlink_mp3($add_data['encrypt_file'], $action = 1);
                                        unlink_mp3($add_data['file_name']);
                                        $file_upload_error_null = FALSE;
                                        $this->session->set_flashdata('error', $this->upload->display_errors());
                                    }
                                }
                            } else {
                                unlink_mp3($add_data['file_name']);
                                $file_upload_error_null = FALSE;
                                $this->session->set_flashdata('error', $this->upload->display_errors());
                            }
                        }
                    } else {
                        unlink_mp3($add_data['file_name']);
                        $file_upload_error_null = FALSE;
                        $this->session->set_flashdata('error', $this->upload->display_errors());
                    }
                }
                if ($file_upload_error_null) {
                    $song_insert = $this->Model_song->add_data($add_data);
                    if ($song_insert) {
                        $last_id = $this->Model_song->get_new_id($table = "song_list", 'id');
                        $song_id = $last_id - 1;

                        if (!empty($data['album_id'])) {
                            $relation_data['album']['song_id'] = $song_id;
                            $relation_data['album']['album_id'] = $data['album_id'];
                        }

                        if (!empty($data['artist'])) {
                            foreach ($data['artist'] as $key => $row) {
                                $relation_data['artist'][$key]['song_id'] = $song_id;
                                $relation_data['artist'][$key]['artist_id'] = $row;
                                $relation_data['artist'][$key]['album_id'] = $data['album_id'];
                            }
                        }

                        if (!empty($data['genre'])) {
                            foreach ($data['genre'] as $key => $row) {
                                $relation_data['genre'][$key]['song_id'] = $song_id;
                                $relation_data['genre'][$key]['genre_id'] = $row;
                            }
                        }

                        if (!empty($data['distributor'])) {
                            foreach ($data['distributor'] as $key => $row) {
                                $relation_data['distributor'][$key]['song_id'] = $song_id;
                                $relation_data['distributor'][$key]['artist_id'] = $row;
                            }
                        }

                        if (!empty($data['composer'])) {
                            foreach ($data['composer'] as $key => $row) {
                                $relation_data['composer'][$key]['song_id'] = $song_id;
                                $relation_data['composer'][$key]['artist_id'] = $row;
                            }
                        }

                        $song_update = $this->Model_song->add_data(null, $relation_data, $song_id);
                        if ($song_update) {
                            $this->session->set_flashdata('success', ADD_MESSAGE);
                        }
                    } else {
                        $this->session->set_flashdata('error', ERROR_MESSAGE);
                    }
                    redirect('Song/index');
                }
            }
        }
        $data = $this->_load_combo_data();
        $data['title'] = "Baajna";
        $data['headline'] = "Add Song Information";
        $this->layout->view('song/add', $data);
    }

    //Action to Edit Song Information
    /**
     * @uses    :   To Edit Song Information
     * @access  :   Public
     * @return  :   void
     * @param   :   $song_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function edit($song_id = null) {

        //redirect if no id provided
        if (empty($song_id) && !$_POST) {
            $this->session->set_flashdata('warning', 'Invalid ID provided');
            redirect('Song/index');
        }

        $data = $this->_load_combo_data();
        if ($_POST) {
            $song_id = $this->input->post('song_id');
            $this->_prepare_validation();
            if ($this->form_validation->run() === TRUE) {
                $data = $this->_get_posted_data();

                $artist = !empty($data['artist']) ? implode(',', $data['artist']) : "";
                $genre = !empty($data['genre']) ? implode(',', $data['genre']) : "";
                $distributor = !empty($data['distributor']) ? implode(',', $data['distributor']) : "";
                $composer = !empty($data['composer']) ? implode(',', $data['composer']) : "";

                $update_data = array(
                    'name' => $data['name'],
                    'name_bn' => $data['name_bn'],
                    'details' => $data['details'],
                    'details_bn' => $data['details_bn'],
                    'artist_id' => $artist,
                    'genre' => $genre,
                    'distributor_id' => $distributor,
                    'composer_id' => $composer,
                    'release_date' => $data['release_date'],
                    'album_id' => $data['album_id'],
                    'track_number' => $data['track_number'],
                    'duration' => $data['duration'],
                    'country_id' => $data['country_id'],
                    'language_id' => $data['language_id'],
                    'noc' => $data['noc'],
                    'featured_list' => $data['featured_list'],
                    'status' => $data['status'],
                    'modified_date' => $this->get_current_date_or_sync_time(1),
                    'modified_by' => $this->get_user_id(),
                    'mod_time' => $this->get_current_date_or_sync_time(0),
                );

                $file_upload_error_null = TRUE;
                if (!empty($_FILES['file_name']['name'])) {
                    $mp3 = upload_mp3($_FILES); //calling helper
                    if ($mp3) {
                        $mp3_info = $this->Model_song->simple_read('song_list', (array('id' => $song_id)), 'file_name');
                        if (isset($mp3_info->file_name)) {
                            unlink_mp3($mp3_info->file_name); //calling helper
                        }
                        $update_data['file_name'] = $mp3;
                    } else {
                        $file_upload_error_null = FALSE;
                    }
                }
                if ($file_upload_error_null) {
                    if (!empty($_FILES['encrypt_file']['name'])) {
                        if ($encrypted_mp3) {
                            $encrypt_mp3_info = $this->Model_song->simple_read('song_list', (array('id' => $song_id)), 'encrypt_file');
                            if (isset($encrypt_mp3_info->encrypt_file)) {
                                unlink_mp3($encrypt_mp3_info->encrypt_file, $action = 1); //calling helper
                            }
                            $update_data['encrypt_file'] = $encrypted_mp3;
                        } else {
                            unlink_mp3($update_data['file_name']);
                            $file_upload_error_null = FALSE;
                        }
                    }
                }
                if ($file_upload_error_null) {
                    if (!empty($_FILES['cover_image']['name'])) {
                        $image = upload_image($_FILES); //calling helper
                        if ($image) {
                            $image_info = $this->Model_song->simple_read('song_list', (array('id' => $song_id)), 'cover_image');
                            if (isset($image_info->cover_image)) {
                                unlink_image($image_info->cover_image); //calling helper
                            }
                            resize_image($image); //calling helper
                            $update_data['cover_image'] = $image;
                        } else {
                            unlink_mp3($update_data['encrypt_file'], $action = 1);
                            unlink_mp3($update_data['file_name']);
                            $file_upload_error_null = FALSE;
                        }
                    }
                }

                if ($file_upload_error_null) {

                    if (!empty($data['album_id'])) {
                        $relation_data['album']['song_id'] = $song_id;
                        $relation_data['album']['album_id'] = $data['album_id'];
                    }

                    if (!empty($data['artist'])) {
                        foreach ($data['artist'] as $key => $row) {
                            $relation_data['artist'][$key]['song_id'] = $song_id;
                            $relation_data['artist'][$key]['artist_id'] = $row;
                            $relation_data['artist'][$key]['album_id'] = $data['album_id'];
                        }
                    }

                    if (isset($genre)) {
                        if (!empty($genre)) {
                            foreach ($data['genre'] as $key => $row) {
                                $relation_data['genre'][$key]['song_id'] = $song_id;
                                $relation_data['genre'][$key]['genre_id'] = $row;
                            }
                        } else {
                            $relation_data['genre'] = "";
                        }
                    }

                    if (isset($distributor)) {
                        if (!empty($distributor)) {
                            foreach ($data['distributor'] as $key => $row) {
                                $relation_data['distributor'][$key]['song_id'] = $song_id;
                                $relation_data['distributor'][$key]['artist_id'] = $row;
                            }
                        } else {
                            $relation_data['distributor'] = "";
                        }
                    }

                    if (isset($composer)) {
                        if (!empty($composer)) {
                            foreach ($data['composer'] as $key => $row) {
                                $relation_data['composer'][$key]['song_id'] = $song_id;
                                $relation_data['composer'][$key]['artist_id'] = $row;
                            }
                        } else {
                            $relation_data['composer'] = "";
                        }
                    }
                    $song_update = $this->Model_song->update_data($update_data, $relation_data, $song_id);
                    if ($song_update) {
                        $this->session->set_flashdata('success', EDIT_MESSAGE);
                    } else {
                        $this->session->set_flashdata('error', ERROR_MESSAGE);
                    }
                    redirect('Song/index');
                }
            }
        }
        $data['row'] = $this->Model_song->read($song_id);
        $data['headline'] = "Edit Song Information";
        $this->layout->view('song/add', $data);
    }

    //Action to Delete Song Information
    /**
     * @uses    :   To Delete Song Information
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($song_id) {

        if (empty($song_id)) {
            $this->session->set_flashdata('warning', 'Invalid ID provided');
            redirect('Song/index');
        }
        $file_info = $this->Model_song->simple_read('song_list', (array('id' => $song_id)), 'file_name,encrypt_file,cover_image');
        if (isset($file_info->cover_image)) {
            unlink_image($file_info->cover_image);
        }
        if (isset($file_info->file_name)) {
            unlink_mp3($file_info->file_name);
        }
        if (isset($file_info->encrypt_file)) {
            unlink_mp3($file_info->encrypt_file, $action = 1);
        }
        if ($this->Model_song->delete($song_id)) {
            $this->session->set_flashdata('success', DELETE_MESSAGE);
        }
        redirect('Song/index');
    }

    //Action to Change Status of Song
    /**
     * @uses    :   To Change Status of Song
     * @access  :   Public
     * @return  :   void
     * @param   :   $song_id, $value
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function set_active_or_inactive($song_id, $value) {

        if (!empty($song_id)) {
            if (is_numeric($song_id) && is_numeric($value)) {
                $table_field['status'] = $value;
                if ($this->Model_general->set_active_or_inactive($table = "song_list", $table_field, $song_id)) {
                    if ($value == 1) {
                        $this->session->set_flashdata('success', ACTIVE_MESSAGE);
                    } else {
                        $this->session->set_flashdata('success', INACTIVE_MESSAGE);
                    }
                    redirect('Song/index');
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

        $data['album_list'] = $this->Model_general->get_album_list_for_combo();
        $data['genre_list'] = $this->Model_general->get_genre_list_for_combo();
        $data['sub_genre_list'] = $this->Model_general->get_sub_genre_list_for_combo();
        $data['artist_list'] = $this->Model_general->get_artist_list_for_combo();
        $data['language_list'] = $this->Model_general->get_language_list();
        $data['country_list'] = $this->Model_general->get_country_list();
        $data['composer_list'] = $this->Model_general->get_composer_list_for_combo();
        $data['distributor_list'] = $this->Model_general->get_distributor_list_for_combo();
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
        $data['artist'] = $this->input->post('artist');
        $data['album_id'] = $this->input->post('album_id');
        $data['track_number'] = $this->input->post('track_number');
        $data['duration'] = $this->input->post('duration');
        $data['release_date'] = $this->input->post('release_date');
        $data['genre'] = $this->input->post('genre');
        $data['distributor'] = $this->input->post('distributor');
        $data['composer'] = $this->input->post('composer');
        $data['country_id'] = $this->input->post('country_list');
        $data['language_id'] = $this->input->post('language_list');
        $data['noc'] = $this->input->post('noc');
        $data['status'] = $this->input->post('status');
        $featured_list = $this->input->post('featured_list');
        if (empty($featured_list)) {
            $data['featured_list'] = 0;
        } else {
            $data['featured_list'] = $this->input->post('featured_list');
        }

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

        $this->form_validation->set_rules('name', 'Song Name', 'trim|required');
        $this->form_validation->set_rules('name_bn', 'Song Bangla Name', 'trim|required');
        $this->form_validation->set_rules('details', 'Song Details In English', 'trim|required');
        $this->form_validation->set_rules('details_bn', 'Song Details In Bangla', 'trim|required');

        $this->form_validation->set_rules('artist[]', 'Song Artist', 'trim|required');
        $this->form_validation->set_rules('genre[]', 'Song Genre', 'trim');
        $this->form_validation->set_rules('album_id', 'Album', 'required');
        $this->form_validation->set_rules('track_number', 'Song Track Number', 'required');
        $this->form_validation->set_rules('release_date', 'Song Release date', 'trim|required');
        $this->form_validation->set_rules('duration', 'Song Duration', 'trim|required');
        $this->form_validation->set_rules('country_list', 'Country', 'trim|required');
        $this->form_validation->set_rules('language_list', 'Language', 'trim|required');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');
    }

    //Action to get track number for selected album through ajax
    /**
     * @uses    :   To get track number for selected album through ajax
     * @access  :   Public
     * @param   :   $album_id
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_get_track_number() {

        $callback_message = array();
        $album_id = $this->input->post('album_id');
        if (!empty($album_id) && is_numeric($album_id)) {
            $track_list = $this->Model_song->get_track_number($album_id);
            if (!empty($track_list)) {
                $callback_message['status'] = 'success';
                $callback_message['track_list'] = $track_list;
            } else {
                $callback_message['status'] = 'failure';
                $callback_message['message'] = 'No data found';
            }
        }
        $this->output->enable_profiler(FALSE);
        echo json_encode($callback_message);
    }

    /**
     * Ajax Autocomplete Function To Get Song suggesstion
     * @uses    :   Ajax Autocomplete Function To Get Song suggesstion
     * @access  :   Public
     * @return  :   Array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_get_song_list_auto() {
        $song_name = $this->input->post('query');
        $query = trim($song_name);
        $result = $this->Model_song->get_song_list_auto_ajax($query);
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

    //Action to Check Song name Already exist or not through Ajax
    /**
     * @uses    :   To Check Song name Already exist or not through Ajax
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_check_song_name_exist() {

        $callback_message = array();
        $query = $this->input->post('english_name');
        $result = $this->Model_general->check_name_exist($table_name = "song_list", $field_name = "name", $query);

        if (count($result) > 0) {
            $callback_message['status'] = 'failure';
            $callback_message['message'] = 'Song Name is Already Exist';
        } else {
            $callback_message['status'] = 'success';
            $callback_message['message'] = 'NO DEPENDENCY FOUND';
        }
        echo json_encode($callback_message);
    }

    //Action to Check Song Bangla name Already exist or not through Ajax
    /**
     * @uses    :   To Check Song Bangla name Already exist or not through Ajax
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function ajax_check_song_bangla_name_exist() {

        $callback_message = array();
        $query = $this->input->post('bangla_name');
        $result = $this->Model_general->check_name_exist($table_name = "song_list", $field_name = "name_bn", $query);
        if (count($result) > 0) {
            $callback_message['status'] = 'failure';
            $callback_message['message'] = 'Song Bangla Name is Already Exist';
        } else {
            $callback_message['status'] = 'success';
            $callback_message['message'] = 'NO DEPENDENCY FOUND';
        }
        echo json_encode($callback_message);
    }

}
