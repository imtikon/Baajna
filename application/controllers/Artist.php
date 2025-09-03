<?php

/**
 * ARTIST Controller Class.
 * @pupose          :   Manage artist information
 *
 * @filesource      :   application/controllers/artist.php
 * @package         :   Baajna
 * @subpackage      :   Baajna.controllers.artist
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
class Artist extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->Model(array('Model_artist', 'Model_general'));
    }

    /**
     * Artist Index page
     * @author  :   Md. Rokibul Hasan
     * @uses    :   Generate Artist Index page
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
            $cond['name'] = trim(isset($search_data['artist_name']) ? $search_data['artist_name'] : '');
            $cond['status'] = isset($search_data['status']) ? $search_data['status'] : '';
            $cond['show_entries'] = isset($search_data['show_entries']) ? $search_data['show_entries'] : '';
        }

        $this->load->library('pagination');
        $config['enable_query_string'] = TRUE;
        $config['suffix'] = "?" . http_build_query($search_data, "&amp;");
        $config['base_url'] = site_url('Artist/index');
        $config['first_url'] = $config['base_url'] . "?" . http_build_query($search_data, "&amp;");
        if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
            $no_of_rows = isset($cond['status']) ? $this->Model_general->count_total_row_role_wise($module_data, $table = 'royalty_holder_list', $cond) : $this->Model_general->count_total_row_role_wise($module_data, $table = 'royalty_holder_list');
        } else {
            $no_of_rows = $this->Model_artist->get_list(null, null, -1, -1, $cond);
        }
        $config['total_rows'] = isset($no_of_rows) ? $no_of_rows : 0;
        $total = $config['total_rows'];
        $config['per_page'] = !empty($cond['show_entries']) ? $cond['show_entries'] : ROW_PER_PAGE;
        $this->pagination->initialize($config);
        $offset = (int) $this->uri->segment(3);

        if (isset($module_data['royalty_holder_id']) && !empty($module_data['royalty_holder_id'])) {
            $is_admin = FALSE;
            $data['artist_list'] = $this->Model_artist->get_list($module_data, $is_admin, $config['per_page'], $offset, $cond);
        } else {
            $is_admin = TRUE;
            $data['artist_list'] = $this->Model_artist->get_list(null, $is_admin, $config['per_page'], $offset, $cond);
        }

        $data['search_data'] = $search_data;
        $data['counter'] = $offset;
        $data['total_rows'] = " Total &nbsp;" . $total . "&nbsp;Artist Found ";
        $data['headline'] = " Artist Information";
        $this->layout->view('artist/index', $data);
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
        $data['artist_role_from_user_roles'] = $this->Model_artist->get_role_of_artist_for_combo();
        return $data;
    }

    /**
     * Action to set an artist Top or not
     *
     * @uses     :  To set an artist Top or not
     * @access   :  public
     * @return   :  Void
     * @param    :  $artist_id, $value
     * @author   :  Md. Rokibul Hasan
     * @Date     :  2017-10-18
     */
    function set_or_unset_top_artist($artist_id, $value) {

        if (!empty($artist_id)) {
            if (is_numeric($artist_id) && is_numeric($value)) {
                $table_field['is_top_artist'] = $value;
                if ($value == 1) {
                    $config = 10;
                    $data = $this->Model_artist->get_count_is_top_artist();
                    if ($data->no_of_top_artist >= $config) {
                        $this->session->set_flashdata('warning', 'You have already Crossed the limit to select top artist. Please Delete Previous entries');
                        redirect('Artist/index');
                    } else {
                        $result = $this->Model_general->set_active_or_inactive($table = "royalty_holder_list", $table_field, $artist_id);
                        if ($result) {
                            $this->session->set_flashdata('success', ACTIVE_MESSAGE);
                        }
                    }
                } elseif ($value == 0) {
                    $this->Model_general->set_active_or_inactive($table = "royalty_holder_list", $table_field, $artist_id);
                    $this->session->set_flashdata('success', ACTIVE_MESSAGE);
                }
                redirect('Artist/index');
            }
        }
    }

    /**
     * Ajax Function To Get Artist Id wise song list
     * @uses    :   Ajax Function To Get Artist Id wise song list
     * @access  :   Public
     * @return  :   Array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function ajax_artist_id_wise_all_song() {
        $artist_id = $this->input->post('artist_id');
        $result = "";
        if (!empty($artist_id) && is_numeric($artist_id)) {
            $result = $this->Model_artist->get_artist_id_wise_song_list($artist_id);
        }
        echo json_encode($result);
    }

}
