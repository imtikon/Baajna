<?php

/**
 * ARTIST Model Class.
 * @pupose          :   Manage artist information
 *
 * @filesource      :   application/models/Model_artist.php
 * @package         :   Baajna
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
Class Model_artist extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    /**
     * Generate Artist list
     * @uses    :   To Generate Artist list
     * @access  :   Public
     * @param   :   $limit, $offset, $status
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_list($module, $is_admin, $limit, $offset, $cond = null) {

        if (isset($module['royalty_holder_id']) && !empty($module['royalty_holder_id'])) {
            $relation_column = "artist_id";
            $join_column = "song_id";
            $fetch_table = "songs_artist";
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

        if (isset($join_table) && isset($join_column) && isset($relation_column)) {
            $this->db->select(" DISTINCT(songs_artist.artist_id) ");
            $this->db->from(" songs_artist ");
            $this->db->where(" $join_table.$relation_column = ", $module['royalty_holder_id']);
            $artist_query = $this->db->get()->result_array();
        }

        if (isset($artist_query) && !empty($artist_query)) {
            foreach ($artist_query as $artist_row) {
                $artist_id_list[] = $artist_row['artist_id'];
            }
        }

        if (isset($artist_id_list) && !empty($artist_id_list)) {
            $this->db->where_in('royalty_holder_list.id', $artist_id_list);
        }

        if (isset($cond['status'])) {
            if ($cond['status'] == 1 || $cond['status'] == 0) {
                $this->db->where('royalty_holder_list.status', $cond['status']);
            } elseif ($cond['status'] == 2) {
                $this->db->where('royalty_holder_list.is_top_artist', 1);
            }
        }

        if (!empty($cond['name'])) {
            $this->db->like('royalty_holder_list.name', $cond['name']);
        }
        $artist_role_id = array(5);
        if ($offset == -1 && $limit == -1) {
            $this->db->select("count(DISTINCT(royalty_holder_list.id)) as num");
            $this->db->from('royalty_holder_list');
            $this->db->join('royalty_relation_type', 'royalty_relation_type.royalty_holder_id = royalty_holder_list.id', 'LEFT');
            $this->db->where_in('royalty_relation_type.role_id', $artist_role_id);
            $num_of_row = $this->db->get()->row()->num;
            return $num_of_row;
        }

        $this->db->select("DISTINCT(`royalty_holder_list`.`id`)  AS `artist_id`, royalty_holder_list.name, royalty_holder_list.name_bn, royalty_holder_list.details,
        royalty_holder_list.royalty_role, royalty_holder_list.is_top_artist,
        royalty_holder_list.cover_image, royalty_holder_list.status");
        $this->db->from('royalty_holder_list');
        $this->db->join('royalty_relation_type', 'royalty_relation_type.royalty_holder_id = royalty_holder_list.id', 'LEFT');
        $this->db->where_in('royalty_relation_type.role_id', $artist_role_id);
        $this->db->order_by('royalty_holder_list.id', 'DESC');
        $this->db->limit($limit, $offset);
        $result = $this->db->get()->result_array();

        if (!empty($result)) {

            $artist_id_lists = array();
            $result_array = array();
            $final_array = array();

            foreach ($result as $row) {
                $artist_id_lists[] = $row['artist_id'];
            }

            if (!empty($artist_id_lists)) {

                $this->db->select(" IFNULL(COUNT(songs_artist.song_id),0) AS no_of_song, songs_artist.artist_id ");
                $this->db->from('songs_artist');
                $this->db->where_in('songs_artist.artist_id', $artist_id_lists);
                $this->db->group_by('songs_artist.artist_id');
                $no_of_song_query = $this->db->get()->result_array();

                if (!empty($no_of_song_query)) {
                    foreach ($no_of_song_query as $rows) {
                        $result_array[$rows['artist_id']]['artist_id'] = $rows['artist_id'];
                        $result_array[$rows['artist_id']]['no_of_song'] = $rows['no_of_song'];
                    }
                }

                foreach ($result as $final_row) {

                    $no_of_song = isset($result_array[$final_row['artist_id']]['no_of_song']) ? $result_array[$final_row['artist_id']]['no_of_song'] : 0;

                    $final_array[$final_row['artist_id']]['artist_id'] = $final_row['artist_id'];
                    $final_array[$final_row['artist_id']]['name'] = $final_row['name'];
                    $final_array[$final_row['artist_id']]['name_bn'] = $final_row['name_bn'];
                    $final_array[$final_row['artist_id']]['details'] = $final_row['details'];
                    $final_array[$final_row['artist_id']]['artist_type'] = $final_row['royalty_role'];
                    $final_array[$final_row['artist_id']]['is_top_artist'] = $final_row['is_top_artist'];
                    $final_array[$final_row['artist_id']]['cover_image'] = $final_row['cover_image'];
                    $final_array[$final_row['artist_id']]['status'] = $final_row['status'];
                    $final_array[$final_row['artist_id']]['no_of_song'] = $no_of_song;
                }
                return $final_array;
            }
        }
        return FALSE;
    }

    //Action to Get user data as artist list for artist combo
    /**
     * @uses    :   To Get user data as artist list for artist combo
     * @access  :   Public
     * @param   :   VOID
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_role_of_artist_for_combo() {
        // This data fetches from user roles
        $parent_id = array(4, 5);
        $this->db->select('id,name');
        $this->db->from('user_roles');
        $this->db->where_in('user_roles.parent_id', $parent_id);
        $this->db->where('user_roles.status', 1);
        $query = $this->db->get()->result_array();
        return $query;
    }

    //Action to count no of top artist alredy selected
    /**
     * @uses    :   To count no of top artist alredy selected
     * @access  :   Public
     * @param   :   void
     * @return  :   no of top artist
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_count_is_top_artist() {

        $this->db->select(" COUNT(`royalty_holder_list`.id) AS no_of_top_artist ");
        $this->db->from(' royalty_holder_list ');
        $this->db->join(' royalty_relation_type ', ' royalty_relation_type.royalty_holder_id = royalty_holder_list.id ', 'LEFT');
        $this->db->where(' royalty_holder_list.is_top_artist ', 1);
        $this->db->where(' royalty_holder_list.status ', 1);
        $this->db->where(' royalty_relation_type.role_id ', 5);
        $query = $this->db->get()->row();
        return $query;
    }

    //Action to Get Artist id wise Song List & song details
    /**
     * @uses    :   To Get Artist id  wise Song List & song details
     * @access  :   Public
     * @return  :   array()
     * @param   :   $artist_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-23
     */
    function get_artist_id_wise_song_list($artist_id) {

        if (!empty($artist_id)) {

            $this->db->select("song_list.id AS song_id, song_list.name, song_list.name_bn, song_list.release_date, 
            song_list.duration, song_list.cover_image, song_list.genre, IF(song_list.status=1, 'Active', 'Inactive') as status, song_list.featured_list,
            album_list.id AS album_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name,
            GROUP_CONCAT(royalty_holder_list.name) artist_name, GROUP_CONCAT(royalty_holder_list.name_bn) artist_bangla_name ");

            $this->db->from('songs_artist');
            $this->db->join('song_list', 'song_list.id = songs_artist.song_id', 'LEFT');
            $this->db->join('album_list', 'album_list.id = songs_artist.album_id', 'LEFT');
            $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
            $this->db->where('songs_artist.artist_id', $artist_id);
            $this->db->where('song_list.status', 1);
            $this->db->group_by('songs_artist.song_id');
            $query = $this->db->get()->result_array();
            if (!empty($query)) {
                return $query;
            }
        }
        return FALSE;
    }

}
