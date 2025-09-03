<?php

/**
 * GENRE Model Class.
 * @pupose          :   Manage genre information
 *
 * @filesource      :   application/models/Model_genre.php
 * @package         :   Baajna
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
Class Model_genre extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    /**
     * Action To Generate Song Genre list
     * @uses    :   To Generate Song Genre list
     * @access  :   Public
     * @param   :   $module, $is_admin, $limit, $offset, $cond = null
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_list($module, $is_admin, $limit, $offset, $cond = null) {

        if ((isset($module['royalty_holder_id']) && !empty($module['royalty_holder_id']))) {
            $relation_column = "artist_id";
            $join_column = "song_id";
            $fetch_table = "song_genre_relation";
            if ($module['module_name'] == "Distributor") {
                $join_table = "songs_distributor_relation";
                $this->db->join("$join_table", "$join_table.$join_column = $fetch_table.$join_column", 'LEFT');
            } elseif ($module['module_name'] == "Composer") {
                $join_table = "songs_composer_relation";
                $this->db->join("$join_table", "$join_table.$join_column = $fetch_table.$join_column", 'LEFT');
            } elseif ($module['module_name'] == "Singer") {
                $join_table = "songs_artist";
                $this->db->join("$join_table", "$join_table.$join_column = $fetch_table.$join_column", 'LEFT');
            }
        }

        if (isset($join_table) && isset($join_column) && isset($relation_column)) {
            $this->db->select(" DISTINCT(song_genre_relation.genre_id) ");
            $this->db->from(" song_genre_relation ");
            $this->db->where(" $join_table.$relation_column = ", $module['royalty_holder_id']);
            $genre_query = $this->db->get()->result_array();
        }

        if (isset($genre_query) && !empty($genre_query)) {
            foreach ($genre_query as $genre_row) {
                $genre_id_list[] = $genre_row['genre_id'];
            }
        }

        if (isset($genre_id_list) && !empty($genre_id_list)) {
            $this->db->where_in('song_genre.id', $genre_id_list);
        }

        if (isset($cond['status'])) {
            if ($cond['status'] == 1 || $cond['status'] == 0) {
                $this->db->where('song_genre.status', $cond['status']);
            }
        }

        if (!empty($cond['name'])) {
            $this->db->like('song_genre.name', $cond['name']);
        }

        if ($offset == -1 && $limit == -1) {
            $this->db->select("count(0) as num");
            $this->db->from('song_genre');
            return $this->db->get()->row()->num;
        }

        $this->db->select("song_genre.id as genre_id, song_genre.name, song_genre.name_bn, song_genre.cover_image, song_genre.status ");
        $this->db->from('song_genre');
        $this->db->order_by('song_genre.id', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get()->result_array();

        $genre_id_lists = array();
        $result_array = array();
        $final_array = array();

        if (!empty($query)) {
            foreach ($query as $row) {
                $genre_id_lists[] = $row['genre_id'];
            }
            if (!empty($genre_id_lists)) {
                $this->db->select(" IFNULL(COUNT(song_genre_relation.song_id),0) AS no_of_song, song_genre_relation.genre_id ");
                $this->db->from('song_genre_relation');
                $this->db->where_in('song_genre_relation.genre_id', $genre_id_lists);
                $this->db->group_by('song_genre_relation.genre_id');
                $no_of_song_query = $this->db->get()->result_array();

                if (!empty($no_of_song_query)) {
                    foreach ($no_of_song_query as $rows) {
                        $result_array[$rows['genre_id']]['genre_id'] = $rows['genre_id'];
                        $result_array[$rows['genre_id']]['no_of_song'] = $rows['no_of_song'];
                    }
                }

                foreach ($query as $final_row) {

                    $no_of_song = isset($result_array[$final_row['genre_id']]['no_of_song']) ? $result_array[$final_row['genre_id']]['no_of_song'] : 0;

                    $final_array[$final_row['genre_id']]['genre_id'] = $final_row['genre_id'];
                    $final_array[$final_row['genre_id']]['name'] = $final_row['name'];
                    $final_array[$final_row['genre_id']]['name_bn'] = $final_row['name_bn'];
                    $final_array[$final_row['genre_id']]['cover_image'] = $final_row['cover_image'];
                    $final_array[$final_row['genre_id']]['status'] = $final_row['status'];
                    $final_array[$final_row['genre_id']]['no_of_song'] = $no_of_song;
                }
                return $final_array;
            }
        }
    }

    /**
     * Action for adding a Genre
     *
     * @uses    :   To add a Genre
     * @access  :   public
     * @param   :   array() $insert_data
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function add_data($insert_data) {

        if (!empty($insert_data)) {
            return $this->db->insert('song_genre', $insert_data);
        }
        return FALSE;
    }

    /**
     * Action for Updating a Genre Information
     *
     * @uses    :   To Update a Genre Information
     * @access  :   public
     * @param   :   array ($update_data, $genre_id)
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function update_data($update_data, $genre_id) {

        if (!empty($update_data) && !empty($genre_id)) {
            return $this->db->update('song_genre', $update_data, array('id' => $genre_id));
        }
        return FALSE;
    }

    /**
     * Delete an Album information

     * @uses    :   To delete an Album information
     * @access  :   public
     * @return	:   boolean
     * @param   :   $genre_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($genre_id) {

        if (!empty($genre_id)) {
            return $this->db->delete('song_genre', array('id' => $genre_id));
        }
        return FALSE;
    }

    //Action to read single Genre Info
    /**
     * @uses    :   To read single Genre Info
     * @access  :   Public
     * @param   :   $genre_id
     * @return  :   row()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function read($genre_id) {

        if (!empty($genre_id)) {
            $this->db->select("song_genre.id as genre_id, song_genre.name, song_genre.name_bn, song_genre.cover_image, song_genre.status ");
            $this->db->from('song_genre');
            $this->db->where('song_genre.id', $genre_id);
            $query_data = $this->db->get()->row();
            return $query_data;
        }
        return FALSE;
    }

    //Action to get Auto Suggestions For Genre Name
    /**
     * @uses    :   To get Auto Suggestions For Genre Name
     * @access  :   Public
     * @param   :   string($genre_name)
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_genre_list_auto_ajax($query) {
        if (!empty($query)) {
            $this->db
                    ->select('id,name')
                    ->from('song_genre')
                    ->like('UPPER(name)', $query)
                    ->limit(10)
                    ->order_by('name', 'ASC')
                    ->group_by('name');
            $query = $this->db->get();
            return $query->result_array();
        }
        return FALSE;
    }

}
