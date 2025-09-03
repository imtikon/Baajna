<?php

/**
 * General Model Class.
 * @pupose          :   Manage General Operation for all model
 *
 * @filesource      :   application/models/Model_general.php
 * @package         :   Baajna
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-04-05
 */
Class Model_general extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    /**
     * Action for Counting No of row in any table
     *
     * @uses    :   To Count No of row in any table
     * @access  :   public
     * @param   :   $table_name
     * @return	:   int
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function count_total_row_table_wise($table_name = null) {
        if (!empty($table_name)) {
            $total_row = $this->db->count_all($table_name);
            return $total_row;
        }
        return FALSE;
    }

    /**
     * Action for Counting No of row in any table
     *
     * @uses    :   To Count No of row in any table
     * @access  :   public
     * @param   :   $table_name
     * @return	:   int
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function count_total_row_role_wise($module, $table_name, $cond = null) {

        if ((isset($module['royalty_holder_id']) && !empty($module['royalty_holder_id'])) && !empty($table_name)) {
            $relation_column = "artist_id";
            $join_column = "song_id";
            if ($table_name == "song_genre") {
                $fetch_table = "song_genre_relation";
            } elseif ($table_name == "song_sub_genre") {
                $fetch_table = "song_sub_genre_relation";
            } else {
                $fetch_table = "songs_artist";
            }
            if ($module['module_name'] == "Distributor") {
                $join_table = "songs_distributor_relation";
                $this->db->join("$join_table", "$join_table.$join_column = $fetch_table.$join_column", 'LEFT');
            } elseif ($module['module_name'] == "Composer") {
                $join_table = "songs_composer_relation";
                $this->db->join("$join_table", "$join_table.$join_column = $fetch_table.$join_column", 'LEFT');
            } elseif ($module['module_name'] == "Singer") {
                $join_table = "songs_artist";
            }
        }
        if ($table_name == "album_list") {
            $this->db->select(" DISTINCT(songs_artist.album_id) AS id ");
        } elseif ($table_name == "royalty_holder_list") {
            $this->db->select(" DISTINCT(songs_artist.artist_id) AS id ");
            $this->db->join("royalty_relation_type", "royalty_relation_type.royalty_holder_id = songs_artist.artist_id", 'LEFT');
            $this->db->where(" royalty_relation_type.role_id ", 5);
        } elseif ($table_name == "song_list") {
            $this->db->select(" DISTINCT(songs_artist.song_id) AS id ");
        } elseif ($table_name == "song_genre") {
            $this->db->select(" DISTINCT(song_genre_relation.genre_id) AS id ");
            if ($module['module_name'] == "Singer") {
                $this->db->join("$join_table", "$join_table.$join_column = $fetch_table.$join_column", 'LEFT');
            }
        } elseif ($table_name == "song_sub_genre") {
            $this->db->select(" DISTINCT(song_sub_genre_relation.sub_genre_id) AS id ");
            if ($module['module_name'] == "Singer") {
                $this->db->join("$join_table", "$join_table.$join_column = $fetch_table.$join_column", 'LEFT');
            }
        }

        if (isset($join_table) && isset($join_column) && isset($relation_column) && isset($fetch_table)) {
            $this->db->from(" $fetch_table ");
            $this->db->where(" $join_table.$relation_column = ", $module['royalty_holder_id']);
            $query = $this->db->get()->result_array();
        }
        if (empty($cond)) {
            $total_row = count($query);
            return $total_row;
        } else {
            if (isset($query) && !empty($query)) {
                foreach ($query as $num_row) {
                    $id_list[] = $num_row['id'];
                }

                if ($table_name == "song_list") {
                    if (isset($cond['status'])) {
                        if ($cond['status'] != -1 && $cond['status'] != 2) {
                            $this->db->where('song_list.status', $cond['status']);
                        } elseif ($cond['status'] == 2) {
                            $featured_list = 1;
                            $this->db->where('song_list.featured_list', $featured_list);
                        }
                    }
                    $this->db->select(" id ");
                    $this->db->from('song_list');
                    $this->db->where_in('song_list.id', $id_list);
                    $song = $this->db->get()->result_array();
                    $total_row = count($song);
                    return $total_row;
                } elseif ($table_name == "album_list") {
                    if (isset($cond['status'])) {
                        if ($cond['status'] == 1 || $cond['status'] == 0) {
                            $this->db->where('album_list.status', $cond['status']);
                        } elseif ($cond['status'] == 2) {
                            $this->db->where('album_list.is_virtual_album', 1);
                        } elseif ($cond['status'] == 3) {
                            $this->db->where('album_list.is_featured_list', 1);
                        }
                    }
                    $this->db->select(" album_list.id ");
                    $this->db->from('album_list');
                    $this->db->where_in('album_list.id', $id_list);
                    $album = $this->db->get()->result_array();
                    $total_row = count($album);
                    return $total_row;
                } elseif ($table_name == "royalty_holder_list") {

                    if (isset($cond['status'])) {
                        if ($cond['status'] == 1 || $cond['status'] == 0) {
                            $this->db->where('royalty_holder_list.status', $cond['status']);
                        } elseif ($cond['status'] == 2) {
                            $this->db->where('royalty_holder_list.is_top_artist', 1);
                        }
                    }
//                    if (isset($module['royalty_holder_id']) && !empty($module['royalty_holder_id'])) {
//                        $artist_role_id = array($module['user_role_id']);
//                    } else {
//                        $artist_role_id = array(5, 7);
//                    }
                    $artist_role_id = array(5);
                    $this->db->select(" DISTINCT(royalty_relation_type.royalty_holder_id) ");
                    $this->db->from('royalty_holder_list');
                    $this->db->join('royalty_relation_type', 'royalty_relation_type.royalty_holder_id = royalty_holder_list.id', 'LEFT');
                    $this->db->where_in('royalty_relation_type.role_id', $artist_role_id);
                    $this->db->where_in('royalty_holder_list.id', $id_list);
                    $artist = $this->db->get()->result_array();
                    $total_row = count($artist);
                    return $total_row;
                } elseif ($table_name == "song_genre") {

                    if (isset($cond['status'])) {
                        if ($cond['status'] == 1 || $cond['status'] == 0) {
                            $this->db->where('song_genre.status', $cond['status']);
                        }
                    }
                    $this->db->select(" song_genre.id ");
                    $this->db->from('song_genre');
                    $this->db->where_in('song_genre.id', $id_list);
                    $genre = $this->db->get()->result_array();
                    $total_row = count($genre);
                    return $total_row;
                } elseif ($table_name == "song_sub_genre") {

                    if (isset($cond['status'])) {
                        if ($cond['status'] == 1 || $cond['status'] == 0) {
                            $this->db->where('song_sub_genre.status', $cond['status']);
                        }
                    }
                    $this->db->select(" song_sub_genre.id ");
                    $this->db->from('song_sub_genre');
                    $this->db->where_in('song_sub_genre.id', $id_list);
                    $sub_genre = $this->db->get()->result_array();
                    $total_row = count($sub_genre);
                    return $total_row;
                }
            }
        }
    }

    /**
     * Action for Counting No of row in any table
     *
     * @uses    :   To Count No of row in any table
     * @access  :   public
     * @param   :   $table_name
     * @return	:   int
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function conditional_count_total_row_table_wise($table_name = null, $cond = null) {

        if (!empty($table_name) && !empty($cond)) {
            $total_row = $this->db->count_all($table_name);
            return $total_row;
        }
        return FALSE;
    }

    //Action to Active or Inactive an item
    /**
     * @uses    :   To Active or Inactive an item
     * @access  :   Public
     * @param   :   $table_name, $field, $id
     * @return  :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function set_active_or_inactive($table_name = '', $field = '', $id = '') {
        if (!empty($table_name) && !empty($field) && !empty($id)) {
            return $this->db->update($table_name, $field, array('id' => $id));
        }
        return FALSE;
    }

    //Action to Check English or Bangla name Already exist or not in any declared table
    /**
     * @uses    :   To Check English or Bangla name Already exist or not in any declared table
     * @access  :   Public
     * @param   :   $table_name, $field_name, $query
     * @return  :   VOID
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function check_name_exist($table_name, $field_name, $query) {

        if (!empty($table_name) && !empty($field_name) && !empty($query)) {

            $where = $table_name . '.' . $field_name;
            $this->db->select('id');
            $this->db->from($table_name);
            $this->db->where($where, $query);
            $query = $this->db->get();
            return $query->result_array();
        }
        return FALSE;
    }

    //Action to Get artist list for artist combo Used in Song index page
    /**
     * @uses    :   To Get artist list for artist combo Used in Song index page
     * @access  :   Public
     * @param   :   VOID
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function get_album_list_for_combo() {

        $this->db->select('id,name');
        $this->db->from('album_list');
        $this->db->where('status', 1);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    //Action to Get artist list for artist combo Used in Song index page
    /**
     * @uses    :   To Get artist list for artist combo Used in Song index page
     * @access  :   Public
     * @param   :   VOID
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function get_artist_list_for_combo() {

        $artist_role_id = array(5, 10, 11, 12);
        $this->db->select('DISTINCT(royalty_holder_list.id),royalty_holder_list.name');
        $this->db->from('royalty_holder_list');
        $this->db->join('royalty_relation_type', 'royalty_relation_type.royalty_holder_id = royalty_holder_list.id', 'LEFT');
        $this->db->where_in('royalty_relation_type.role_id', $artist_role_id);
        $this->db->where('royalty_holder_list.status', 1);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get()->result_array();
        return $query;
    }

    //Action to Generate Genre List for combo
    /**
     * @uses    :   To Generate Genre List for combo
     * @access  :   Public
     * @param   :   VOID
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function get_genre_list_for_combo() {

        $this->db->select('id,name');
        $this->db->from('song_genre');
        $this->db->where('status', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    //Action to Generate Sub Genre List for combo
    /**
     * @uses    :   To Generate Sub Genre List for combo
     * @access  :   Public
     * @param   :   VOID
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function get_sub_genre_list_for_combo() {

        $this->db->select('id,name');
        $this->db->from('song_sub_genre');
        $this->db->where('status', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    //Action to Generate Composer List
    /**
     * @uses    :   To Generate Composer List
     * @access  :   Public
     * @param   :   VOID
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function get_composer_list_for_combo() {

        $this->db->select('royalty_holder_list.id,royalty_holder_list.name');
        $this->db->from('royalty_holder_list');
        $this->db->join('royalty_relation_type', 'royalty_relation_type.royalty_holder_id = royalty_holder_list.id', 'LEFT');
        $this->db->where('royalty_relation_type.role_id', 7);
        $this->db->where('royalty_holder_list.status', 1);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get()->result_array();
        return $query;
    }

    //Action to Generate Distributor List
    /**
     * @uses    :   To Generate Distributor List
     * @access  :   Public
     * @param   :   VOID
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function get_distributor_list_for_combo() {

        $this->db->select('royalty_holder_list.id ,royalty_holder_list.name');
        $this->db->from('royalty_holder_list');
        $this->db->join('royalty_relation_type', 'royalty_relation_type.royalty_holder_id = royalty_holder_list.id', 'LEFT');
        $this->db->where('royalty_relation_type.role_id', 6);
        $this->db->where('royalty_holder_list.status', 1);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get()->result_array();
        return $query;
    }

    //Action to Generate Languag List
    /**
     * @uses    :   To Generate Languag List
     * @access  :   Public
     * @param   :   void
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function get_language_list() {
        $this->db->select('id,name');
        $this->db->from('language');
        $this->db->where('status', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    //Action to Generate Country List
    /**
     * @uses    :   To Generate Country List
     * @access  :   Public
     * @param   :   VOID
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function get_country_list() {
        $this->db->select('id,name');
        $this->db->from('country');
        $this->db->where('status', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

}
