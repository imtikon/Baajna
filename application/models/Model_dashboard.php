<?php

/**
 * DASHBOARD Model Class. 
 * @pupose          :   Manage Dashboard information
 * 		
 * @filesource      :   application/models/Model_dashboard.php
 * @package         :   Baajna
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-04-05
 */
Class Model_dashboard extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    //Action to Generate data for Top Song or album or Artist
    /**
     * @uses    :   To Generate data for Top Song or album or Artist
     * @access  :   Public
     * @return  :   array()
     * @param   :   $role_id, $user_role, $is_admin, $start_date, $end_date, $graph_type = null
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_top_data($role_id, $user_role, $is_admin, $start_date, $end_date, $graph_type = null) {

        $no_of_download_or_listen = $this->get_no_of_download_or_listen($role_id, $user_role, $is_admin, $start_date, $end_date);
        $song_id_list = array();
        $top_array = array();
        $prepare_array = array();
        if (!empty($no_of_download_or_listen)) {
            foreach ($no_of_download_or_listen as $row) {
                $song_id_list[] = $row['song_id'];
            }
        }

        if (!empty($song_id_list)) {

            if ($graph_type == "AR") {
                $this->db->select(" songs_artist.artist_id, songs_artist.song_id, royalty_holder_list.name AS artist_name ");
                $this->db->from('songs_artist');
                $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
                if (!empty($user_role) && ($user_role == "Singer")) {
                    $this->db->where('songs_artist.artist_id', $role_id);
                }
                $this->db->where_in('songs_artist.song_id', $song_id_list);
                $query = $this->db->get()->result_array();
                //echo $this->db->last_query();die;
            } else {
                $this->db->select("song_list.name AS song_name, album_list.id AS album_id, song_list.id AS song_id, album_list.name AS album_name ");
                $this->db->from('song_list');
                $this->db->join('album_list', 'album_list.id = song_list.album_id', 'LEFT');
                $this->db->where_in('song_list.id', $song_id_list);
                $query = $this->db->get()->result_array();
            }

            if (!empty($query)) {
                if ($graph_type == "AL") {
                    foreach ($query as $rows) {
                        $total_stream = isset($no_of_download_or_listen[$rows['song_id']]['no_of_listen_download']) ? $no_of_download_or_listen[$rows['song_id']]['no_of_listen_download'] : 0;
                        if (!isset($prepare_array[$rows['song_id']]['count_value'])) {
                            $prepare_array[$rows['song_id']]['count_value'] = 0;
                        }
                        $prepare_array[$rows['song_id']]['name'] = $rows['album_name'];
                        $prepare_array[$rows['song_id']]['album_id'] = $rows['album_id'];
                        $prepare_array[$rows['song_id']]['count_value'] = $total_stream;
                    }
                    foreach ($prepare_array as $album_row) {
                        if (!isset($top_array[$album_row['album_id']]['count_value'])) {
                            $top_array[$album_row['album_id']]['count_value'] = 0;
                        }
                        $top_array[$album_row['album_id']]['name'] = $album_row['name'];
                        $top_array[$album_row['album_id']]['count_value'] += $album_row['count_value'];
                    }
                    rsort($top_array);
                } elseif ($graph_type == "AR") {
                    $artist_id_list = array();
                    foreach ($query as $key => $artist_row) {
                        if (!isset($artist_id_list[$artist_row['artist_id']]['no_of_stream'])) {
                            $artist_id_list[$artist_row['artist_id']]['no_of_stream'] = 0;
                        }
                        $total_stream = isset($no_of_download_or_listen[$artist_row['song_id']]['no_of_listen_download']) ? $no_of_download_or_listen[$artist_row['song_id']]['no_of_listen_download'] : 0;
                        if (!in_array($artist_row['artist_id'], $artist_id_list)) {
                            $artist_id_list[$artist_row['artist_id']]['artist_id'] = $artist_row['artist_id'];
                            $artist_id_list[$artist_row['artist_id']]['artist_name'] = $artist_row['artist_name'];
                            $artist_id_list[$artist_row['artist_id']][$artist_row['song_id']] = $total_stream;
                            $artist_id_list[$artist_row['artist_id']]['no_of_stream'] += $artist_id_list[$artist_row['artist_id']][$artist_row['song_id']];
                        }
                    }
                    foreach ($artist_id_list as $item) {
                        $top_array[$item['no_of_stream']]['name'] = $item['artist_name'];
                        $top_array[$item['no_of_stream']]['count_value'] = $item['no_of_stream'];
                    }
                    krsort($top_array);
                } else {
                    foreach ($query as $rows) {
                        $total_stream = isset($no_of_download_or_listen[$rows['song_id']]['no_of_listen_download']) ? $no_of_download_or_listen[$rows['song_id']]['no_of_listen_download'] : 0;
                        if (!isset($top_array[$rows['song_id']]['count_value'])) {
                            $top_array[$rows['song_id']]['count_value'] = 0;
                        }
                        $top_array[$rows['song_id']]['name'] = $rows['song_name'];
                        $top_array[$rows['song_id']]['count_value'] = $total_stream;
                    }
                    rsort($top_array);
                }
                $final_data = !empty($top_array) ? array_slice($top_array, 0, 15, true) : "";
                return $final_data;
            }
        }
        return FALSE;
    }

    //Action to Calculate and Add  no of Download and Listen 
    /**
     * @uses    :   To Calculate and Add  no of Download and Listen 
     * @access  :   Public
     * @return  :   array()
     * @param   :   $role_id, $user_role, $is_admin, $start_date, $end_date
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_no_of_download_or_listen($role_id, $user_role, $is_admin, $start_date, $end_date) {

        $listen_history = $this->get_download_or_listen_history($role_id, $user_role, $is_admin, $table = "listen_history", $start_date, $end_date);
        $download_history = $this->get_download_or_listen_history($role_id, $user_role, $is_admin, $table = "download_history", $start_date, $end_date);

        $song_list = array();
        $result_1 = array();
        $result_2 = array();
        $no_of_listen_download = array();
        if (!empty($download_history)) {
            foreach ($download_history as $key => $dh_row) {
                if (!in_array($dh_row['song_id'], $song_list)) {
                    $song_list[$dh_row['song_id']]['song_id'] = $dh_row['song_id'];
                }
                $result_1[$dh_row['song_id']]['song_id'] = $dh_row['song_id'];
                $result_1[$dh_row['song_id']]['no_of_download'] = $dh_row['count_value'];
            }
        }

        if (!empty($listen_history)) {
            foreach ($listen_history as $lh_row) {
                if (!in_array($lh_row['song_id'], $song_list)) {
                    $song_list[$lh_row['song_id']]['song_id'] = $lh_row['song_id'];
                }
                $result_2[$lh_row['song_id']]['song_id'] = $lh_row['song_id'];
                $result_2[$lh_row['song_id']]['no_of_listen'] = $lh_row['count_value'];
            }
        }

        if (!empty($song_list)) {
            foreach ($song_list as $key => $sl) {
                if (!isset($no_of_listen_download[$sl['song_id']]['no_of_listen_download'])) {
                    $no_of_listen_download[$sl['song_id']]['no_of_listen_download'] = 0;
                }
                $no_of_download = isset($result_1[$sl['song_id']]['no_of_download']) ? $result_1[$sl['song_id']]['no_of_download'] : 0;
                $no_of_listen = isset($result_2[$sl['song_id']]['no_of_listen']) ? $result_2[$sl['song_id']]['no_of_listen'] : 0;
                $no_of_listen_download[$sl['song_id']]['song_id'] = $sl['song_id'];
                $no_of_listen_download[$sl['song_id']]['no_of_listen_download'] = $no_of_download + $no_of_listen;
            }
            //rsort($no_of_listen_download);
            //$final_data = !empty($no_of_listen_download) ? array_slice($no_of_listen_download, 0, 15, true) : "";
            return $no_of_listen_download;
        }
        return FALSE;
    }

    //Action to Generate no of Download or Listen 
    /**
     * @uses    :   To Generate no of Download or Listen 
     * @access  :   Public
     * @return  :   array()
     * @param   :   $role_id, $user_role, $is_admin, $table_name, $start_date, $end_date, $is_graph = null
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_download_or_listen_history($role_id, $user_role, $is_admin, $table_name, $start_date, $end_date, $is_graph = null) {

        if (!empty($table_name)) {
            if ($is_admin == true) {
                $join_column = "song_id";
            } elseif ($is_admin == false) {
                if ($user_role == "Distributor") {
                    $join_table = "songs_distributor_relation";
                    $join_column = "song_id";
                    $relation = "artist_id";
                } elseif ($user_role == "Composer") {
                    $join_table = "songs_composer_relation";
                    $join_column = "song_id";
                    $relation = "artist_id";
                } else {
                    $join_table = "songs_artist";
                    $join_column = "song_id";
                    $relation = "artist_id";
                }
            }
            if (isset($join_table) && isset($relation)) {
                $this->db->select(" $table_name.$join_column, DATE(`$table_name`.`mod_time`) AS date, IFNULL(COUNT($table_name.`id`),0) AS count_value ");
                $this->db->join("$join_table", "$join_table.$join_column = $table_name.$join_column", 'LEFT');
                $this->db->where(" $join_table.$relation = $role_id ");
            } else {
                $join_column = "song_id";
                $this->db->select(" $table_name.$join_column, DATE(`$table_name`.`mod_time`) AS date, IFNULL(COUNT($table_name.`id`),0) AS count_value ");
            }
            $this->db->from($table_name);
            if (!empty($start_date) && !empty($end_date)) {
                $date_condition = " DATE(`$table_name`.`mod_time`) BETWEEN '$start_date'  AND '$end_date' ";
            } else {
                $y = date('Y');
                $m = date('m');
                $year_and_month = $y . "" . $m;
                $date_condition = " EXTRACT(YEAR_MONTH FROM $table_name.`mod_time`) = '$year_and_month' ";
            }
            $this->db->where($date_condition);
            if (!empty($is_graph) && ($is_graph == "day")) {
                $this->db->group_by("DATE(`$table_name`.`mod_time`)");
            } else {
                $this->db->group_by("$table_name.$join_column");
            }

            $history = $this->db->get()->result_array();
            return $history;
        }
        return FALSE;
    }

}
