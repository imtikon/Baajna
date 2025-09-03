<?php

/**
 * ALBUM Model Class. 
 * @pupose          :   Manage album information
 * 		
 * @filesource      :   application/models/Model_album.php
 * @package         :   Baajna
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
Class Model_album extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    /**
     * Generate Album list
     * @uses    :   To Generate Album list
     * @access  :   Public
     * @param   :   $module, $is_admin, $limit, $offset, $cond = null
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_list($module, $is_admin, $limit, $offset, $cond = null) {
        
        if (isset($module['royalty_holder_id']) && !empty($module['royalty_holder_id'])) {
            $relation_column = "artist_id";
            if ($module['module_name'] == "Distributor") {
                $join_table = "songs_distributor_relation";
                $join_column = "song_id";
            } elseif ($module['module_name'] == "Composer") {
                $join_table = "songs_composer_relation";
                $join_column = "song_id";
            } elseif ($module['module_name'] == "Singer") {
                $join_table = "songs_artist";
                $join_column = "song_id";
            }
            if (isset($join_table) && isset($relation_column)) {
                $this->db->select(" $join_table.$join_column ");
                $this->db->from(" $join_table ");
                $this->db->where(" $join_table.$relation_column = ", $module['royalty_holder_id']);
                $query = $this->db->get()->result_array();
            }

            if (isset($query) && !empty($query)) {
                foreach ($query as $song_row) {
                    $song_id_list[] = $song_row['song_id'];
                }
            }

            if (isset($song_id_list) && !empty($song_id_list)) {
                $this->db->select(" DISTINCT(songs_album.album_id) ");
                $this->db->from('songs_album');
                $this->db->where_in('songs_album.song_id', $song_id_list);
                $no_of_album = $this->db->get()->result_array();
            }
        }

        if (isset($cond['status'])) {
            if ($cond['status'] == 1 || $cond['status'] == 0) {
                $this->db->where('album_list.status', $cond['status']);
            } elseif ($cond['status'] == 2) {
                $this->db->where('album_list.is_virtual_album', 1);
            } elseif ($cond['status'] == 3) {
                $this->db->where('album_list.is_featured_list', 1);
            }
        }
        if (!empty($cond['name'])) {
            $this->db->like('album_list.name', $cond['name']);
        }

        if ($offset == -1 && $limit == -1) {
            $this->db->select("count(0) as num");
            $this->db->from('album_list');
            return $this->db->get()->row()->num;
        }

        if (isset($no_of_album) && !empty($no_of_album)) {
            foreach ($no_of_album as $album_row) {
                $album_id_list[] = $album_row['album_id'];
            }
        }

        if (isset($album_id_list) && !empty($album_id_list)) {
            $this->db->where_in('album_list.id', $album_id_list);
        }

        $this->db->select("album_list.id AS album_id, album_list.name, album_list.name_bn, album_list.details,
        album_list.is_virtual_album, album_list.is_featured_list, album_list.cover_image, album_list.release_date,
        album_list.status");
        $this->db->from('album_list');
        $this->db->order_by('album_list.id', 'DESC');
        $this->db->limit($limit, $offset);
        $result = $this->db->get()->result_array();


        if (!empty($result)) {
            $album_id_list = array();
            $result_array = array();
            $final_array = array();

            foreach ($result as $row) {
                $album_id_list[] = $row['album_id'];
            }

            if (!empty($album_id_list)) {

                $this->db->select(" IFNULL(COUNT(song_list.id),0) AS no_of_song, song_list.album_id ");
                $this->db->from('song_list');
                $this->db->where_in('song_list.album_id', $album_id_list);
                $this->db->group_by('song_list.album_id');
                $no_of_song_query = $this->db->get()->result_array();

                if (!empty($no_of_song_query)) {
                    foreach ($no_of_song_query as $rows) {
                        $result_array[$rows['album_id']]['album_id'] = $rows['album_id'];
                        $result_array[$rows['album_id']]['no_of_song'] = $rows['no_of_song'];
                    }
                }
                foreach ($result as $final_row) {

                    $no_of_song = isset($result_array[$final_row['album_id']]['no_of_song']) ? $result_array[$final_row['album_id']]['no_of_song'] : 0;

                    $final_array[$final_row['album_id']]['album_id'] = $final_row['album_id'];
                    $final_array[$final_row['album_id']]['name'] = $final_row['name'];
                    $final_array[$final_row['album_id']]['name_bn'] = $final_row['name_bn'];
                    $final_array[$final_row['album_id']]['details'] = $final_row['details'];
                    $final_array[$final_row['album_id']]['is_virtual_album'] = $final_row['is_virtual_album'];
                    $final_array[$final_row['album_id']]['release_date'] = $final_row['release_date'];
                    $final_array[$final_row['album_id']]['is_featured_list'] = $final_row['is_featured_list'];
                    $final_array[$final_row['album_id']]['cover_image'] = $final_row['cover_image'];
                    $final_array[$final_row['album_id']]['status'] = $final_row['status'];
                    $final_array[$final_row['album_id']]['no_of_song'] = $no_of_song;
                }
                return $final_array;
            }
        }
        return FALSE;
    }

    /**
     * Action for adding an Album
     *
     * @uses    :   To add an Album
     * @access  :   public
     * @param   :   array() $insert_data
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function add_data($insert_data) {

        if (!empty($insert_data)) {
            return $this->db->insert('album_list', $insert_data);
        }
        return FALSE;
    }

    /**
     * Action for Updating an Album Information
     *
     * @uses    :   To Update an Album Information
     * @access  :   public
     * @param   :   array ($update_data, $album_id)
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function update_data($update_data, $album_id) {

        if (!empty($update_data) && !empty($album_id)) {
            return $this->db->update('album_list', $update_data, array('id' => $album_id));
        }
        return FALSE;
    }

    /**
     * Delete an Album information

     * @uses    :   To delete an Album information
     * @access  :   public
     * @return	:   boolean
     * @param   :   int $album_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($album_id) {

        if (!empty($album_id)) {
            return $this->db->delete('album_list', array('id' => $album_id));
        }
        return FALSE;
    }

    //Action to read single album Info
    /**
     * @uses    :   To read single album Info
     * @access  :   Public
     * @param   :   $album_id
     * @return  :   row()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function read($album_id) {
        if (!empty($album_id)) {
            $this->db->select(" album_list.id AS album_id, album_list.name, album_list.name_bn, album_list.details, 
            album_list.details_bn, album_list.is_virtual_album,album_list.is_featured_list, album_list.cover_image, 
            album_list.release_date, album_list.status ");
            $this->db->from('album_list');
            $this->db->where('album_list.id', $album_id);
            $query_data = $this->db->get()->row();
            return $query_data;
        }
        return FALSE;
    }

    //Action to Get Album id wise Song List & song details
    /**
     * @uses    :   To Get Album id  wise Song List & song details
     * @access  :   Public
     * @return  :   array()
     * @param   :   $album_id, $module = null
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_album_id_wise_song_list($album_id, $module = null) {

        if (!empty($album_id)) {

            if (isset($module['royalty_holder_id']) && !empty($module['royalty_holder_id'])) {
                $relation_column = "artist_id";
                $join_column = "song_id";
                if ($module['module_name'] == "Distributor") {
                    $join_table = "songs_distributor_relation";
                } elseif ($module['module_name'] == "Composer") {
                    $join_table = "songs_composer_relation";
                } elseif ($module['module_name'] == "Singer") {
                    $join_table = "songs_artist";
                }
            }

            if (isset($join_table) && isset($join_column) && isset($relation_column)) {
                $this->db->join("$join_table", "$join_table.$join_column = songs_album.song_id", 'LEFT');
                $this->db->where("$join_table.$relation_column", $module['royalty_holder_id']);
            }

            $this->db->select(' songs_album.song_id ');
            $this->db->from('songs_album');
            $this->db->where('songs_album.album_id', $album_id);
            $no_of_song_query = $this->db->get()->result_array();

            if (!empty($no_of_song_query)) {
                foreach ($no_of_song_query as $song_row) {
                    $no_of_song[] = $song_row['song_id'];
                }
            }

            if (isset($no_of_song) && !empty($no_of_song)) {
                $this->db->where_in('songs_artist.song_id', $no_of_song);
            }

            $this->db->select("song_list.id AS song_id, song_list.distributor_id, song_list.name, song_list.name_bn, song_list.release_date, 
            song_list.duration, song_list.cover_image, song_list.genre, 
            IF(song_list.status=1, 'Active', 'Inactive') as status, song_list.featured_list,
            album_list.id AS album_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name,
            GROUP_CONCAT(royalty_holder_list.name) artist_name, GROUP_CONCAT(royalty_holder_list.name_bn) artist_bangla_name ");
            $this->db->from('songs_artist');
            $this->db->join('song_list', 'song_list.id = songs_artist.song_id', 'LEFT');
            $this->db->join('album_list', 'album_list.id = songs_artist.album_id', 'LEFT');
            $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
            $this->db->group_by('songs_artist.song_id');
            $query = $this->db->get()->result_array();
            if (!empty($query)) {
                return $query;
            }
        }
        return FALSE;
    }

    //Action to get Auto Suggestions For Album Name
    /**
     * @uses    :   To get Auto Suggestions For Album Name
     * @access  :   Public
     * @param   :   string($song_name)
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_album_list_auto_ajax($query) {
        if (!empty($query)) {
            $this->db
                    ->select('id,name')
                    ->from('album_list')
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
