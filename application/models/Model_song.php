<?php

/**
 * SONG Model Class. 
 * @pupose          :   Manage song information
 * 		
 * @filesource      :   application/models/Model_song.php
 * @package         :   Baajna
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
Class Model_song extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    /**
     * Generate Song list
     * @uses    :   To Generate Song list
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
                //$this->db->order_by(" $join_table.$join_column ", 'DESC');
                $query = $this->db->get()->result_array();
            }
        }

        if (isset($cond['status'])) {
            if ($cond['status'] != -1 && $cond['status'] != 2) {
                $this->db->where('song_list.status', $cond['status']);
            } elseif ($cond['status'] == 2) {
                $featured_list = 1;
                $this->db->where('song_list.featured_list', $featured_list);
            }
        }

        if (!empty($cond['name'])) {
            $this->db->like('song_list.name', $cond['name']);
        }

        if ($offset == -1 && $limit == -1) {
            $this->db->select("count(0) as num");
            $this->db->from('song_list');
            return $this->db->get()->row()->num;
        }

        if ($is_admin) {
            $this->db->select("song_list.id AS song_id");
            $this->db->from('song_list');
            $this->db->order_by('song_list.id', 'DESC');
            $this->db->limit($limit, $offset);
            $query = $this->db->get()->result_array();
        }

        if (isset($query) && !empty($query)) {

            foreach ($query as $row) {
                $song_id_list[] = $row['song_id'];
            }

            $this->db->select(" song_list.name, song_list.name_bn, song_list.release_date, 
            song_list.duration, song_list.cover_image, song_list.album_id, song_list.genre, song_list.composer_id, 
            song_list.status, song_list.featured_list,
            songs_artist.song_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name,
            GROUP_CONCAT(royalty_holder_list.name) artist_name, GROUP_CONCAT(royalty_holder_list.name_bn) artist_bangla_name, 
            GROUP_CONCAT(royalty_holder_list.id) artist_id ");
            $this->db->from('songs_artist');
            $this->db->join('song_list', 'song_list.id = songs_artist.song_id', 'LEFT');
            $this->db->join('album_list', 'album_list.id = songs_artist.album_id', 'LEFT');
            $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
            $this->db->where_in('songs_artist.song_id', $song_id_list);
            $this->db->group_by('songs_artist.song_id');
            $this->db->order_by('song_list.id', 'DESC');
            if (isset($module['royalty_holder_id']) && !empty($module['royalty_holder_id'])) {
                $this->db->limit($limit, $offset);
            }
            $song_query = $this->db->get()->result_array();
            return $song_query;
        }
    }

    /**
     * Action for adding an Song
     *
     * @uses    :   To add an Song
     * @access  :   public
     * @param   :   array($insert_data, $relation_data = null, $song_id = null)
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function add_data($insert_data, $relation_data = null, $song_id = null) {

        if (!empty($insert_data)) {
            $this->db->trans_start();
            $this->db->insert('song_list', $insert_data);
            $this->db->trans_complete();
            return $this->db->trans_status();
        } elseif (!empty($relation_data) && !empty($song_id)) {
            $this->db->trans_start();

            if (!empty($relation_data['album'])) {
                $this->db->insert('songs_album', $relation_data['album']);
            }
            if (!empty($relation_data['artist'])) {
                $this->db->insert_batch('songs_artist', $relation_data['artist']);
            }
            if (!empty($relation_data['genre'])) {
                $this->db->insert_batch('song_genre_relation', $relation_data['genre']);
            }
            if (!empty($relation_data['distributor'])) {
                $this->db->insert_batch('songs_distributor_relation', $relation_data['distributor']);
            }
            if (!empty($relation_data['composer'])) {
                $this->db->insert_batch('songs_composer_relation', $relation_data['composer']);
            }
            $this->db->trans_complete();
            return $this->db->trans_status();
        } else {
            return FALSE;
        }
    }

    /**
     * Action for Updating an Song Information
     *
     * @uses    :   To Update an Song Information
     * @access  :   public
     * @param   :   array ($update_data, $song_id, $relation_data)
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function update_data($update_data, $relation_data, $song_id) {

        if (!empty($update_data) && !empty($relation_data) && !empty($song_id)) {
            $this->db->trans_start();
            $this->db->update('song_list', $update_data, array('id' => $song_id));
            if (!empty($relation_data['album'])) {
                $this->db->delete('songs_album', array('song_id' => $song_id));
                $this->db->insert('songs_album', $relation_data['album']);
            }
            if (!empty($relation_data['artist'])) {
                $this->db->delete('songs_artist', array('song_id' => $song_id));
                $this->db->insert_batch('songs_artist', $relation_data['artist']);
            }
            $this->db->delete('song_genre_relation', array('song_id' => $song_id));
            if (!empty($relation_data['genre'])) {
                $this->db->insert_batch('song_genre_relation', $relation_data['genre']);
            }
            $this->db->delete('songs_distributor_relation', array('song_id' => $song_id));
            if (!empty($relation_data['distributor'])) {
                $this->db->insert_batch('songs_distributor_relation', $relation_data['distributor']);
            }
            $this->db->delete('songs_composer_relation', array('song_id' => $song_id));
            if (!empty($relation_data['composer'])) {
                $this->db->insert_batch('songs_composer_relation', $relation_data['composer']);
            }
            $this->db->trans_complete();
            return $this->db->trans_status();
        }
        return FALSE;
    }

    /**
     * Delete an Song information

     * @uses    :   To delete an Song information
     * @access  :   public
     * @return	:   boolean
     * @param   :   int $song_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($song_id) {

        if (!empty($song_id)) {
            $this->db->trans_start();
            $this->db->delete('songs_album', array('song_id' => $song_id));
            $this->db->delete('songs_artist', array('song_id' => $song_id));
            $this->db->delete('song_genre_relation', array('song_id' => $song_id));
            $this->db->delete('songs_distributor_relation', array('song_id' => $song_id));
            $this->db->delete('songs_composer_relation', array('song_id' => $song_id));
            $this->db->delete('download_history', array('song_id' => $song_id));
            $this->db->delete('listen_history', array('song_id' => $song_id));
            $this->db->delete('song_list', array('id' => $song_id));
            $this->db->trans_complete();
            return $this->db->trans_status();
        }
        return FALSE;
    }

    //Action to read single song Info
    /**
     * @uses    :   To read single song Info
     * @access  :   Public
     * @param   :   $song_id
     * @return  :   row()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function read($song_id) {
        if (!empty($song_id)) {

            $this->db->select("song_list.id AS song_id, song_list.name, song_list.name_bn, song_list.details, song_list.details_bn, song_list.file_name, song_list.encrypt_file, song_list.release_date, 
            song_list.track_number, song_list.duration, song_list.cover_image, song_list.artist_id, song_list.album_id, song_list.genre, song_list.composer_id, song_list.status, song_list.featured_list,
            song_list.distributor_id, song_list.language_id, song_list.country_id, song_list.noc");
            $this->db->from('song_list');
            $this->db->where('song_list.id', $song_id);
            $query_data = $this->db->get()->row();
            return $query_data;
        }
        return FALSE;
    }

    //Action to get track number for selected album
    /**
     * @uses    :   To get track number for selected album
     * @access  :   Public
     * @param   :   $album_id
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function get_track_number($album_id) {

        if (!empty($album_id)) {
            $query = " SELECT MAX(`song_list`.`track_number`) AS track_number FROM `song_list` WHERE `song_list`.`album_id` = $album_id ORDER BY `song_list`.`track_number` ASC ";
            $result = $this->db->query($query)->row();

            if (!empty($result) && ($result->track_number > 0)) {
                $start = $result->track_number + 1;
                $n = 21;
                for ($i = $start; $i < $n; $i++) {
                    $track_number[] = $i;
                }
            } else {
                $track_number = array('1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20');
            }
            return $track_number;
        }
    }

    //Action to get Auto Suggestions For Song Name
    /**
     * @uses    :   To get Auto Suggestions For Song Name
     * @access  :   Public
     * @param   :   string($song_name)
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function get_song_list_auto_ajax($query) {
        if (!empty($query)) {
            $this->db
                    ->select('id,name')
                    ->from('song_list')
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
