<?php

Class App_model_v2 extends My_Model {

    function __construct() {
        parent::__construct();
    }

    //Action to Sign Up User
    /**
     * @uses    :   To Sign Up  or Register User
     * @access  :   Public
     * @return  :   boolean
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-07-20
     */
    function signup($data) {
        if (!empty($data)) {
            $query = $this->db->insert('app_user', $data);
            if ($query) {
                $insert_id = $this->get_new_id('app_user', 'id');
                return $insert_id - 1;
            }
        } else {
            return FALSE;
        }
    }

    //Action to activate User after verified email
    /**
     * @uses    :   To activate User after verified email
     * @access  :   Public
     * @return  :   boolean
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-07-23
     */
    function activate_user($data) {
        $query = $this->db->update('app_user', $data, array('token' => $data['token']));
        if ($query) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    //Action to Check User email and password to get access
    /**
     * @uses    :   To Check User email and password to get access
     * @access  :   Public
     * @return  :   boolean
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-07-23
     */
    function is_authticated($user_email, $password) {

        $this->db->select('id, user_email');
        $this->db->from('app_user');
        $this->db->where('user_email', $user_email);
        $this->db->where('password', $password);
        $this->db->where('status', 1);
        $query = $this->db->get()->row();
        return $query;
    }

    //Action to Change User Current Password 
    /**
     * @uses    :   To Change User Password 
     * @access  :   Public
     * @return  :   array()
     * @param   :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-19
     */
    function change_user_password($data, $user_email) {

        $query = $this->db->update('app_user', $data, array('user_email' => $user_email));
        if ($query) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    //Action to reset User Password if User Forget password
    /**
     * @uses    :   To reset User Password if User Forget password
     * @access  :   Public
     * @return  :   array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-19
     */
    function insert_or_update_forget_password_data($data, $update_users_data, $user_email = null, $action = null) {

        if (!empty($data)) {
            if ($action == 1) {    //1 refers to insert
                $this->db->trans_start();
                $this->db->insert('forgote_password', $data);
                $this->db->update('app_user', $update_users_data, array('user_email' => $user_email));
                $this->db->trans_complete();
                return $this->db->trans_status();
            } else {
                $this->db->trans_start();
                $this->db->update('forgote_password', $data, array('email' => $user_email));
                $this->db->update('app_user', $update_users_data, array('user_email' => $user_email));
                $this->db->trans_complete();
                return $this->db->trans_status();
            }
        }
    }

    //Action to Add subscription Data
    /**
     * @uses    :   To Add subscription Data
     * @access  :   Public
     * @return  :   void
     * @param   :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-09-13
     */
    function add_subscription($insert_data, $update_data = null, $user_id = null) {

        if (!empty($insert_data)) {
            return $this->db->insert('subscription', $insert_data);
        } elseif (!empty($update_data) && !empty($user_id)) {
            return $this->db->update('subscription', $update_data, array('user_id' => $user_id));
        }
    }

    //Action to Add subscription Details Data
    /**
     * @uses    :   To Add Genre Data and Image
     * @access  :   Public
     * @return  :   void
     * @param   :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-09-13
     */
    function add_subscription_details($details_data) {
        if (!empty($details_data)) {
            return $this->db->insert('subscription_details', $details_data);
        }
        return FALSE;
    }

    //Action to Add Listen or Download history and song stream history
    /**
     * @uses    :   To Add Listen or Download history and song stream history
     * @access  :   Public
     * @return  :   void
     * @param   :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-09-13
     */
    function insert_listen_or_download_history($insert_data, $table_name, $stream_history, $type) {

        if (!empty($insert_data) && !empty($table_name) && !empty($stream_history)) {
            $this->db->trans_start();
            $this->db->insert("$table_name", $insert_data);
            if ($type == 1) {
                $this->db->update('song_stream_history', $stream_history, array('song_id' => $stream_history['song_id']));
            } else {
                $this->db->insert("song_stream_history", $stream_history);
            }
            $this->db->trans_complete();
            return $this->db->trans_status();
        }
        return FALSE;
    }

    //Action to Get new and trending song list used in app home
    /**
     * @uses    :   To Get new and trending song list used in app home
     * @access  :   Public
     * @return  :   array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-23
     */
    function get_new_and_trending_song_list($sync_time = null) {

//        /***********************Get 10 Songs id Selected By Admin****************************/
        $this->db->select('song_list.id');
        $this->db->from('song_list');
        $this->db->where('song_list.featured_list', 1);
        $this->db->where('song_list.status', 1);
        $this->db->limit(10);
        $selected_song = $this->db->get()->result_array();

        foreach ($selected_song as $row_2) {
            $songs_id_list[$row_2['id']] = $row_2['id'];
        }
//        /********************** Get 10 Songs id Selected By Admin ****************************/
//        /*************** Get 15 Songs id Counting Highest hit and check admin selected song are not in this list ***********/
        $this->db->select(' song_stream_history.song_id, song_stream_history.total_stream AS highest_hit');
        $this->db->from('song_stream_history');
        $this->db->where_not_in('song_stream_history.song_id', $songs_id_list);
        $this->db->order_by('song_stream_history.total_stream', 'DESC');
        $this->db->limit(15);
        $highest_hit_song = $this->db->get()->result_array();

        foreach ($highest_hit_song as $row_1) {
            $id_list[$row_1['song_id']] = $row_1['song_id'];
        }
//        /**************** Get 15 Songs id Counting Highest hit and check admin selected song are not in this list ***********/
//        /*********************** Get this 25 sons id and their All information **********************/

        $total_song_id_list = array_merge($id_list, $songs_id_list);

        $this->db->select("song_list.id AS song_id, song_list.name AS song_name, song_list.name_bn AS song_bangla_name,
        song_list.details AS song_details, song_list.details_bn AS song_details_bangla, song_list.file_name,
        song_list.duration, song_list.cover_image, song_list.featured_list AS admin_selected,
        album_list.id AS album_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name,
        GROUP_CONCAT(royalty_holder_list.id) artist_id, GROUP_CONCAT(royalty_holder_list.name) artist_name, GROUP_CONCAT(royalty_holder_list.name_bn) artist_bangla_name ");

        $this->db->from('songs_artist');
        $this->db->join('song_list', 'song_list.id = songs_artist.song_id', 'LEFT');
        $this->db->join('album_list', 'album_list.id = songs_artist.album_id', 'LEFT');
        $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
        $this->db->where_in('song_list.id', $total_song_id_list);
        if (!empty($sync_time)) {
            $this->db->where('song_list.mod_time >', $sync_time);
        }
        $this->db->group_by('songs_artist.song_id');
        $this->db->order_by('admin_selected', 'DESC');
        $query = $this->db->get()->result_array();
        return $query;
    }

    //Action to Get Artist Id wise top song List
    /**
     * @uses    :   To Get Artist Id wise top song List
     * @access  :   Public
     * @return  :   array()
     * @param   :   $artist_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-30
     */
    function get_artist_id_wise_top_song_list($artist_id, $limit = null, $sync_time = null) {

        $this->db->select('songs_artist.song_id, song_list.name AS song_name, song_list.name_bn AS song_bangla_name,
        song_list.details AS song_details, song_list.details_bn AS song_details_bangla, song_list.file_name,
        song_list.duration, song_list.release_date, song_list.cover_image, 
        songs_artist.album_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name,
        songs_artist.artist_id, royalty_holder_list.name AS artist_name, royalty_holder_list.name_bn AS artist_bangla_name
        ');
        $this->db->from('songs_artist');
        $this->db->join('song_list', 'song_list.id = songs_artist.song_id', 'LEFT');
        $this->db->join('album_list', 'album_list.id = song_list.album_id', 'LEFT');
        $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
        $this->db->where('songs_artist.artist_id', $artist_id);
        $this->db->where('song_list.status', 1);
        $this->db->group_by('songs_artist.song_id');
        $song_query = $this->db->get()->result_array();

        if (!empty($song_query)) {

            foreach ($song_query as $song_row) {
                $song_array[$song_row['song_id']]['song_id'] = $song_row['song_id'];
                $song_array[$song_row['song_id']]['song_name'] = $song_row['song_name'];
                $song_array[$song_row['song_id']]['song_bangla_name'] = $song_row['song_bangla_name'];
                $song_array[$song_row['song_id']]['song_details'] = $song_row['song_details'];
                $song_array[$song_row['song_id']]['song_details_bangla'] = $song_row['song_details_bangla'];
                $song_array[$song_row['song_id']]['file_name'] = $song_row['file_name'];
                $song_array[$song_row['song_id']]['duration'] = $song_row['duration'];
                $song_array[$song_row['song_id']]['cover_image'] = $song_row['cover_image'];
                $song_array[$song_row['song_id']]['album_id'] = $song_row['album_id'];
                $song_array[$song_row['song_id']]['album_name'] = $song_row['album_name'];
                $song_array[$song_row['song_id']]['album_bangla_name'] = $song_row['album_bangla_name'];
                $song_array[$song_row['song_id']]['artist_id'] = $song_row['artist_id'];
                $song_array[$song_row['song_id']]['artist_name'] = $song_row['artist_name'];
                $song_array[$song_row['song_id']]['artist_bangla_name'] = $song_row['artist_bangla_name'];
            }

            if (!empty($song_array)) {

                $song_id_list = array_keys($song_array);

                $this->db->select(' song_stream_history.song_id, song_stream_history.total_stream AS total_count');
                $this->db->from('song_stream_history');
                $this->db->where_in('song_stream_history.song_id', $song_id_list);
                $this->db->order_by('song_stream_history.total_stream', 'DESC');
                if (!empty($limit)) {
                    $this->db->limit($limit);
                }
                $query = $this->db->get()->result_array();

                if (!empty($query)) {

                    foreach ($query as $final_row) {

                        $final_data[] = array(
                            'song_id' => $final_row['song_id'],
                            'song_name' => $song_array[$final_row['song_id']]['song_name'],
                            'song_bangla_name' => $song_array[$final_row['song_id']]['song_bangla_name'],
                            'song_details' => $song_array[$final_row['song_id']]['song_details'],
                            'song_details_bangla' => $song_array[$final_row['song_id']]['song_details_bangla'],
                            'file_name' => $song_array[$final_row['song_id']]['file_name'],
                            'duration' => $song_array[$final_row['song_id']]['duration'],
                            'cover_image' => $song_array[$final_row['song_id']]['cover_image'],
                            'album_id' => $song_array[$final_row['song_id']]['album_id'],
                            'album_name' => $song_array[$final_row['song_id']]['album_name'],
                            'album_bangla_name' => $song_array[$final_row['song_id']]['album_bangla_name'],
                            'artist_id' => $song_array[$final_row['song_id']]['artist_id'],
                            'artist_name' => $song_array[$final_row['song_id']]['artist_name'],
                            'artist_bangla_name' => $song_array[$final_row['song_id']]['artist_bangla_name']
                        );
                    }
                    return $final_data;
                } else {
                    return $song_query;
                }
            }
        }
        return FALSE;
    }

    //Action to Get Artist Id wise top album List
    /**
     * @uses    :   To Get Artist Id wise top album List
     * @access  :   Public
     * @return  :   array()
     * @param   :   $artist_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-30
     */
    function get_artist_id_wise_top_album_list($artist_id, $limit = null, $sync_time = null) {

        $this->db->select('songs_artist.artist_id, album_list.id AS album_id, album_list.name AS album_name,
        album_list.name_bn AS album_bangla_name, album_list.cover_image');
        $this->db->from('song_stream_history');
        $this->db->join('songs_artist', 'songs_artist.song_id = song_stream_history.song_id', 'LEFT');
        $this->db->join('album_list', 'album_list.id = songs_artist.album_id', 'LEFT');
        $this->db->where('songs_artist.artist_id', $artist_id);
        $this->db->where('album_list.status', 1);
        if (!empty($sync_time)) {
            $this->db->where('album_list.mod_time > ', $sync_time);
        }
        $this->db->group_by('album_list.id');
        $this->db->order_by('song_stream_history.total_stream', 'DESC');
        if (!empty($limit)) {
            $this->db->limit($limit);
        }
        $query = $this->db->get()->result_array();
        if (!empty($query)) {
            return $query;
        } else {
            $this->db->select('songs_artist.artist_id, album_list.id AS album_id, album_list.name AS album_name,
            album_list.name_bn AS album_bangla_name, album_list.details AS album_details,
            album_list.details_bn AS album_details_bangla, album_list.cover_image ');
            $this->db->from('songs_artist');
            $this->db->join('album_list', 'album_list.id = songs_artist.album_id', 'LEFT');
            $this->db->where('songs_artist.artist_id', $artist_id);
            $this->db->where('album_list.status', 1);
            $this->db->group_by('album_list.id');
            $query = $this->db->get()->result_array();
            return $query;
        }
    }

    //Action to Get album list with all song Information purpose wise
    /**
     * @uses    :   To Get album list with all song Information purpose wise
     * @access  :   Public
     * @return  :   array()
     * @param   :   $limit = null, $offset = null, $album_type = null, $is_new_release = null
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-23
     */
    function get_album_list_with_song_info($limit = null, $offset = null, $is_virtual_album = null, $is_new_release = null, $sync_time = null) {

        if (!empty($limit)) {
            $this->db->limit($limit, $offset);
        }

        if (!empty($is_virtual_album)) {
            $this->db->where('album_list.is_virtual_album', 1);
        }

        if (!empty($is_new_release)) {
            $this->db->order_by('album_list.release_date', 'DESC');
            $this->db->limit(50);
        }

        $this->db->select('album_list.id AS album_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name,
        album_list.release_date, album_list.cover_image AS album_cover_image ');
        $this->db->from('album_list');
        $this->db->where('album_list.status', 1);
        $query = $this->db->get()->result_array();

        $prepare_array = array();
        if (!empty($query)) {
            foreach ($query as $album_row) {

                $prepare_array[$album_row['album_id']] = $album_row['album_id'];
            }
            $al_array = array_keys($prepare_array);
        }

        if (!empty($al_array)) {

            $this->db->select('songs_artist.song_id, songs_artist.album_id,  GROUP_CONCAT(royalty_holder_list.id) artist_id,
                GROUP_CONCAT(royalty_holder_list.name) artist_name, GROUP_CONCAT(royalty_holder_list.name_bn) artist_bangla_name,
                song_list.name AS song_name, song_list.name_bn AS song_bangla_name, song_list.details AS song_details,
                song_list.details_bn AS song_details_bangla, song_list.duration,
                song_list.cover_image AS song_cover_image, song_list.file_name ');
            $this->db->from('songs_artist');
            $this->db->join('song_list', 'song_list.id = songs_artist.song_id', 'LEFT');
            $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
            $this->db->where_in('songs_artist.album_id', $al_array);
            $this->db->where('song_list.status', 1);
            $this->db->group_by('songs_artist.song_id');
            $this->db->order_by('songs_artist.album_id', 'DESC');
            $song_list = $this->db->get()->result_array();

            if (!empty($song_list)) {

                foreach ($song_list as $song_row) {
                    $album_data[$song_row['album_id']][] = array(
                        'song_id' => $song_row['song_id'],
                        'song_name' => $song_row['song_name'],
                        'song_bangla_name' => $song_row['song_bangla_name'],
                        'song_details' => $song_row['song_details'],
                        'song_details_bangla' => $song_row['song_details_bangla'],
                        'duration' => $song_row['duration'],
                        'song_cover_image' => $song_row['song_cover_image'],
                        'file_name' => $song_row['file_name'],
                        'artist_id' => $song_row['artist_id'],
                        'artist_name' => $song_row['artist_name'],
                        'artist_bangla_name' => $song_row['artist_bangla_name'],
                    );
                }

                foreach ($query as $final_row) {
                    if (!empty($album_data[$final_row['album_id']])) {
                        $final_data[] = array(
                            'album_id' => $final_row['album_id'],
                            'album_name' => $final_row['album_name'],
                            'album_bangla_name' => $final_row['album_bangla_name'],
                            'release_date' => $final_row['release_date'],
                            'album_cover_image' => $final_row['album_cover_image'],
                            'songs' => !empty($album_data[$final_row['album_id']]) ? $album_data[$final_row['album_id']] : "",
                        );
                    }
                }
                return $final_data;
            }
        }
        return FALSE;
    }

    //Action to Get Artist id wise Song List
    /**
     * @uses    :   To Get Artist id  wise Song List
     * @access  :   Public
     * @return  :   array()
     * @param   :   $artist_id, $limit=null, $offset=null
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-23
     */
    function get_artist_id_wise_song_list($artist_id, $limit = null, $offset = null, $sync_time = null) {

        $this->db->select("song_list.id AS song_id, song_list.name AS song_name, song_list.name_bn AS song_bangla_name,
        song_list.details AS song_details, song_list.details_bn AS song_details_bangla, song_list.file_name,
        song_list.duration, song_list.cover_image AS song_cover_image,
        album_list.id AS album_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name,
        royalty_holder_list.id AS artist_id, royalty_holder_list.name AS artist_name, royalty_holder_list.name_bn AS artist_bangla_name ");

        $this->db->from('songs_artist');
        $this->db->join('song_list', 'song_list.id = songs_artist.song_id', 'LEFT');
        $this->db->join('album_list', 'album_list.id = songs_artist.album_id', 'LEFT');
        $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
        $this->db->where('songs_artist.artist_id', $artist_id);
        $this->db->where('song_list.status', 1);
        if (!empty($sync_time)) {
            $this->db->where('song_list.mod_time > ', $sync_time);
        }
        if (!empty($limit)) {
            $this->db->limit($limit, $offset);
        }
        $this->db->order_by('song_list.id', 'DESC');
        $query = $this->db->get()->result_array();
        return $query;
    }

    //Action to Get Album id wise Song List
    /**
     * @uses    :   To Get Album id  wise Song List
     * @access  :   Public
     * @return  :   array()
     * @param   :   $album_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-23
     */
    function get_album_id_wise_song_list($album_id, $limit = null, $offset = null, $sync_time = null) {

        if (!empty($album_id)) {

            $this->db->select("song_list.id AS song_id, song_list.name AS song_name,song_list.name_bn AS song_bangla_name,
            song_list.details AS song_details, song_list.details_bn AS song_details_bangla,song_list.file_name, song_list.duration, song_list.cover_image,
            album_list.id AS album_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name,
            GROUP_CONCAT(royalty_holder_list.id) artist_id, GROUP_CONCAT(royalty_holder_list.name) artist_name, GROUP_CONCAT(royalty_holder_list.name_bn) artist_bangla_name ");

            $this->db->from('songs_artist');
            $this->db->join('song_list', 'song_list.id = songs_artist.song_id', 'LEFT');
            $this->db->join('album_list', 'album_list.id = songs_artist.album_id', 'LEFT');
            $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
            $this->db->where('songs_artist.album_id', $album_id);
            $this->db->where('song_list.status', 1);
            if (!empty($sync_time)) {
                $this->db->where('song_list.mod_time > ', $sync_time);
            }
            $this->db->group_by('songs_artist.song_id');
            $this->db->order_by('song_list.id', 'ASC');
            if (!empty($limit)) {
                $this->db->limit($limit, $offset);
            }
            $query = $this->db->get()->result_array();
            return $query;
        }
    }

    //Action to Get artist id wise only song list or album list with all song info
    /**
     * @uses    :   To Get artist id wise only song list or album list with all song info
     * @access  :   Public
     * @return  :   array()
     * @param   :   $artist_id, $limit, $offset = null, $sync_time = null
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-23
     */
    function get_artist_id_wise_album_list_with_song_info($artist_id, $limit, $offset = null, $sync_time = null) {

        $this->db->select('songs_artist.song_id, songs_artist.album_id,  GROUP_CONCAT(royalty_holder_list.id) artist_id,
        GROUP_CONCAT(royalty_holder_list.name) artist_name, GROUP_CONCAT(royalty_holder_list.name_bn) artist_bangla_name,
        song_list.name AS song_name, song_list.name_bn AS song_bangla_name, song_list.details AS song_details,
        song_list.details_bn AS song_details_bangla, song_list.duration,
        song_list.cover_image AS song_cover_image, song_list.file_name, song_list.encrypt_file');
        $this->db->from('songs_artist');
        $this->db->join('song_list', 'song_list.id = songs_artist.song_id', 'LEFT');
        $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
        $this->db->where('songs_artist.artist_id', $artist_id);
        $this->db->where('song_list.status', 1);
        $this->db->group_by('songs_artist.song_id');
        $song_list = $this->db->get()->result_array();

        if (!empty($song_list)) {

            foreach ($song_list as $get_album_id_row) {
                $id_list[$get_album_id_row['album_id']] = $get_album_id_row['album_id'];
            }
            $album_id_list = array_keys($id_list);

            $this->db->select('album_list.id AS album_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name,
            album_list.details AS album_details, album_list.details_bn AS album_details_bangla, album_list.release_date,
            album_list.cover_image AS album_cover_image ');
            $this->db->from('album_list');
            $this->db->where_in('album_list.id', $album_id_list);
            $this->db->where('album_list.status', 1);
            if (!empty($limit)) {
                $this->db->limit($limit, $offset);
            }
            $query = $this->db->get()->result_array();

            foreach ($song_list as $song_row) {

                $album_data[$song_row['album_id']][] = array(
                    'song_id' => $song_row['song_id'],
                    'song_name' => $song_row['song_name'],
                    'song_bangla_name' => $song_row['song_bangla_name'],
                    'song_details' => $song_row['song_details'],
                    'song_details_bangla' => $song_row['song_details_bangla'],
                    'duration' => $song_row['duration'],
                    'song_cover_image' => $song_row['song_cover_image'],
                    'file_name' => $song_row['file_name'],
                    'encrypt_file' => $song_row['encrypt_file'],
                    'artist_id' => $song_row['artist_id'],
                    'artist_name' => $song_row['artist_name'],
                    'artist_bangla_name' => $song_row['artist_bangla_name'],
                );
            }

            foreach ($query as $final_row) {
                $final_data[] = array(
                    'album_id' => $final_row['album_id'],
                    'album_name' => $final_row['album_name'],
                    'album_bangla_name' => $final_row['album_bangla_name'],
                    'album_details' => $final_row['album_details'],
                    'album_details_bangla' => $final_row['album_details_bangla'],
                    'release_date' => $final_row['release_date'],
                    'album_cover_image' => $final_row['album_cover_image'],
                    'songs' => !empty($album_data[$final_row['album_id']]) ? $album_data[$final_row['album_id']] : "",
                );
            }
            return $final_data;
        }
        return FALSE;
    }

    //Action to Get artist id wise only album list
    /**
     * @uses    :   To Get artist id wise only album list
     * @access  :   Public
     * @return  :   array()
     * @param   :   $artist_id, $limit, $offset = null, $sync_time = null
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-23
     */
    function get_artist_id_wise_only_album_list($artist_id, $limit, $offset = null, $sync_time = null) {

        $this->db->select('album_list.id AS album_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name, album_list.cover_image AS album_cover_image ');
        $this->db->from('songs_artist');
        $this->db->join('album_list', 'songs_artist.album_id = album_list.id', 'LEFT');
        $this->db->where('songs_artist.artist_id', $artist_id);
        $this->db->where('album_list.status', 1);
        if (!empty($sync_time)) {
            $this->db->where('album_list.mod_time > ', $sync_time);
        }
        $this->db->group_by('album_list.id');
        if (!empty($limit)) {
            $this->db->limit($limit, $offset);
        }
        $query = $this->db->get()->result_array();
        return $query;
    }

    //Action to Get Genre Id Wise Song list
    /**
     * @uses    :   To Get Genre Id Wise Song list
     * @access  :   Public
     * @return  :   array()
     * @param   :   $genre_id, $limit = null, $offset = null, $sync_time = null
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-30
     */
    function get_genre_id_wise_song_list($genre_id, $limit = null, $offset = null, $sync_time = null) {


        $this->db->select('song_genre_relation.song_id');
        $this->db->from('song_genre_relation');
        $this->db->where('song_genre_relation.genre_id', $genre_id);
        $this->db->order_by('song_genre_relation.song_id', 'DESC');
        if (!empty($limit)) {
            $this->db->limit($limit, $offset);
        }
        $genre_wise_song = $this->db->get()->result_array();

        if (!empty($genre_wise_song)) {

            foreach ($genre_wise_song as $genre_row) {
                $song_id_list[$genre_row['song_id']] = $genre_row['song_id'];
            }
            $genre_wise_song_id_list = array_keys($song_id_list);

            $this->db->select('song_sub_genre_relation.song_id, GROUP_CONCAT( IFNULL(song_sub_genre_relation.sub_genre_id, 0) ) sub_genre_id', FALSE);
            $this->db->from('song_sub_genre_relation');
            $this->db->where_in('song_sub_genre_relation.song_id', $genre_wise_song_id_list);
            $this->db->group_by('song_sub_genre_relation.song_id');
            $sub_genre_result = $this->db->get()->result_array();

            foreach ($sub_genre_result as $sub_genre_row) {
                $sub_genre_data[$sub_genre_row['song_id']]['sub_genre_id'] = $sub_genre_row['sub_genre_id'];
            }

            $this->db->select("song_list.id AS song_id, song_list.name AS song_name, song_list.name_bn AS song_bangla_name,
            song_list.details AS song_details, song_list.details_bn AS song_details_bangla, song_list.file_name, song_list.duration, song_list.cover_image,
            album_list.id AS album_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name,
            GROUP_CONCAT(royalty_holder_list.id) artist_id, GROUP_CONCAT(royalty_holder_list.name) artist_name, GROUP_CONCAT(royalty_holder_list.name_bn) artist_bangla_name", FALSE);

            $this->db->from('songs_artist');
            $this->db->join('song_list', 'song_list.id = songs_artist.song_id', 'LEFT');
            $this->db->join('album_list', 'album_list.id = songs_artist.album_id', 'LEFT');
            $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
            $this->db->where_in('songs_artist.song_id', $genre_wise_song_id_list);
            if (!empty($sync_time)) {
                $this->db->where('song_list.mod_time > ', $sync_time);
            }
            $this->db->group_by('songs_artist.song_id');
            $this->db->order_by('song_list.id', 'DESC');
            $song_list = $this->db->get()->result_array();

            foreach ($song_list as $song_row) {

                $song_data[$song_row['song_id']]['song_id'] = $song_row['song_id'];
                $song_data[$song_row['song_id']]['song_name'] = $song_row['song_name'];
                $song_data[$song_row['song_id']]['song_bangla_name'] = $song_row['song_bangla_name'];
                $song_data[$song_row['song_id']]['song_details'] = $song_row['song_details'];
                $song_data[$song_row['song_id']]['song_details_bangla'] = $song_row['song_details_bangla'];
                $song_data[$song_row['song_id']]['duration'] = $song_row['duration'];
                $song_data[$song_row['song_id']]['cover_image'] = $song_row['cover_image'];
                $song_data[$song_row['song_id']]['file_name'] = $song_row['file_name'];
                $song_data[$song_row['song_id']]['album_id'] = $song_row['album_id'];
                $song_data[$song_row['song_id']]['album_name'] = $song_row['album_name'];
                $song_data[$song_row['song_id']]['album_bangla_name'] = $song_row['album_bangla_name'];
                $song_data[$song_row['song_id']]['artist_id'] = $song_row['artist_id'];
                $song_data[$song_row['song_id']]['artist_name'] = $song_row['artist_name'];
                $song_data[$song_row['song_id']]['artist_bangla_name'] = $song_row['artist_bangla_name'];
            }

            foreach ($genre_wise_song as $final_row) {
                $final_data[] = array(
                    "sub_genre_id" => isset($sub_genre_data[$final_row['song_id']]['sub_genre_id']) ? $sub_genre_data[$final_row['song_id']]['sub_genre_id'] : "",
                    "song_id" => isset($song_data[$final_row['song_id']]['song_id']) ? $song_data[$final_row['song_id']]['song_id'] : "",
                    "song_name" => isset($song_data[$final_row['song_id']]['song_name']) ? $song_data[$final_row['song_id']]['song_name'] : "",
                    "song_bangla_name" => isset($song_data[$final_row['song_id']]['song_bangla_name']) ? $song_data[$final_row['song_id']]['song_bangla_name'] : "",
                    "song_details" => isset($song_data[$final_row['song_id']]['song_details']) ? $song_data[$final_row['song_id']]['song_details'] : "",
                    "song_details_bangla" => isset($song_data[$final_row['song_id']]['song_details_bangla']) ? $song_data[$final_row['song_id']]['song_details_bangla'] : "",
                    "duration" => isset($song_data[$final_row['song_id']]['duration']) ? $song_data[$final_row['song_id']]['duration'] : "",
                    "cover_image" => isset($song_data[$final_row['song_id']]['cover_image']) ? $song_data[$final_row['song_id']]['cover_image'] : "",
                    "file_name" => isset($song_data[$final_row['song_id']]['file_name']) ? $song_data[$final_row['song_id']]['file_name'] : "",
                    "album_id" => isset($song_data[$final_row['song_id']]['album_id']) ? $song_data[$final_row['song_id']]['album_id'] : "",
                    "album_name" => isset($song_data[$final_row['song_id']]['album_name']) ? $song_data[$final_row['song_id']]['album_name'] : "",
                    "album_bangla_name" => isset($song_data[$final_row['song_id']]['album_bangla_name']) ? $song_data[$final_row['song_id']]['album_bangla_name'] : "",
                    "artist_id" => isset($song_data[$final_row['song_id']]['artist_id']) ? $song_data[$final_row['song_id']]['artist_id'] : "",
                    "artist_name" => isset($song_data[$final_row['song_id']]['artist_name']) ? $song_data[$final_row['song_id']]['artist_name'] : "",
                    "artist_bangla_name" => isset($song_data[$final_row['song_id']]['artist_bangla_name']) ? $song_data[$final_row['song_id']]['artist_bangla_name'] : "",
                );
            }
            return $final_data;
        }
        return FALSE;
    }

    //Action to Get Sub Genre Id Wise Song list
    /**
     * @uses    :   To Get Sub Genre Id Wise Song list
     * @access  :   Public
     * @return  :   array()
     * @param   :   $sub_genre_id, $limit = null, $offset = null, $sync_time = null
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-30
     */
    function get_sub_genre_id_wise_song_list($sub_genre_id, $limit = null, $offset = null, $sync_time = null) {


        $this->db->select('song_sub_genre_relation.song_id');
        $this->db->from('song_sub_genre_relation');
        $this->db->where('song_sub_genre_relation.sub_genre_id', $sub_genre_id);
        $this->db->order_by('song_sub_genre_relation.song_id', 'DESC');
        if (!empty($limit)) {
            $this->db->limit($limit, $offset);
        }
        $sub_genre_wise_song = $this->db->get()->result_array();

        if (!empty($sub_genre_wise_song)) {

            foreach ($sub_genre_wise_song as $sub_genre_row) {
                $song_id_list[$sub_genre_row['song_id']] = $sub_genre_row['song_id'];
            }
            $sub_genre_wise_song_id_list = array_keys($song_id_list);

            $this->db->select("song_list.id AS song_id, song_list.name AS song_name, song_list.name_bn AS song_bangla_name,
            song_list.details AS song_details, song_list.details_bn AS song_details_bangla, song_list.file_name, song_list.duration, song_list.cover_image,
            album_list.id AS album_id, album_list.name AS album_name, album_list.name_bn AS album_bangla_name,
            GROUP_CONCAT(royalty_holder_list.id) artist_id, GROUP_CONCAT(royalty_holder_list.name) artist_name, GROUP_CONCAT(royalty_holder_list.name_bn) artist_bangla_name", FALSE);

            $this->db->from('songs_artist');
            $this->db->join('song_list', 'song_list.id = songs_artist.song_id', 'LEFT');
            $this->db->join('album_list', 'album_list.id = songs_artist.album_id', 'LEFT');
            $this->db->join('royalty_holder_list', 'royalty_holder_list.id = songs_artist.artist_id', 'LEFT');
            $this->db->where_in('songs_artist.song_id', $sub_genre_wise_song_id_list);
            if (!empty($sync_time)) {
                $this->db->where('song_list.mod_time > ', $sync_time);
            }
            $this->db->group_by('songs_artist.song_id');
            $this->db->order_by('song_list.id', 'DESC');
            $song_list = $this->db->get()->result_array();

            return $song_list;


//            $final_data = array();
//
//            foreach ($song_list as $song_row) {
//                $final_data[] = array(
//                    "song_id" => $song_row['song_id'],
//                    "song_name" => $song_row['song_name'],
//                    "song_bangla_name" => $song_row['song_bangla_name'],
//                    "song_details" => $song_row['song_details'],
//                    "song_details_bangla" => $song_row['song_details_bangla'],
//                    "duration" => $song_row['duration'],
//                    "cover_image" => $song_row['cover_image'],
//                    "file_name" => $song_row['file_name'],
//                    "album_id" => $song_row['album_id'],
//                    "album_name" => $song_row['album_name'],
//                    "album_bangla_name" => $song_row['album_bangla_name'],
//                    "artist_id" => $song_row['artist_id'],
//                    "artist_name" => $song_row['artist_name'],
//                    "artist_bangla_name" => $song_row['artist_bangla_name'],
//                );
//            }
//            return $final_data;
        }
        return FALSE;
    }

    //Action to get Different data as list
    /**
     * @uses    :   Get Different data as list such as (album, artist, song, genre, new_release_album)
     * @access  :   Public
     * @return  :   array()
     * @param   :   $list_type, $limit, $offset
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-30
     */
    function get_list_data($list_type, $limit = null, $offset = 0, $sync_time = null, $genre_id = null) {

        if ($list_type == "A" || $list_type == "NRA") {
            $from_table = "album_list";
            $select_field = " $from_table.id AS album_id, $from_table.name AS album_name, $from_table.name_bn AS album_bangla_name, $from_table.release_date, $from_table.cover_image ";
            $order_by = "$from_table.release_date DESC";
        } elseif ($list_type == "AR" || $list_type == "TAR") {
            if ($list_type == "TAR") {
                $this->db->where("royalty_holder_list.is_top_artist", 1);
            }
            $from_table = "royalty_holder_list";
            $select_field = " $from_table.id AS artist_id, $from_table.name AS artist_name, $from_table.name_bn AS artist_bangla_name, $from_table.cover_image ";
            $this->db->join('royalty_relation_type', 'royalty_relation_type.royalty_holder_id = royalty_holder_list.id', 'LEFT');
            $this->db->where("royalty_relation_type.role_id", 5);
            $order_by = "$from_table.name ASC";
        } elseif ($list_type == "S") {
            $from_table = "song_list";
            $select_field = " $from_table.id AS song_id, $from_table.name AS song_name, $from_table.name_bn AS song_bangla_name, $from_table.cover_image ";
            $order_by = "$from_table.id DESC";
        } elseif ($list_type == "G") {
            $from_table = "song_genre";
            $select_field = " $from_table.id AS genre_id, $from_table.name AS genre_name, $from_table.name_bn AS genre_bangla_name, $from_table.cover_image ";
            $order_by = "$from_table.id DESC";
        } elseif ($list_type == "SUBG") {
            $from_table = "song_sub_genre";
            $select_field = " $from_table.id AS sub_genre_id, $from_table.name AS sub_genre_name, $from_table.name_bn AS sub_genre_bangla_name, $from_table.cover_image ";
            if (!empty($genre_id)) {
                $select_field = " $from_table.genre_id, $from_table.id AS sub_genre_id, $from_table.name AS sub_genre_name, $from_table.name_bn AS sub_genre_bangla_name, $from_table.cover_image ";
                $this->db->where("$from_table.genre_id", $genre_id);
            }
            $order_by = "$from_table.id DESC";
        } else {
            return FALSE;
        }

        if (isset($from_table) && isset($select_field)) {
            $this->db->select(" $select_field ");
            $this->db->from("$from_table");
            $this->db->where("$from_table.status", 1);
            if (!empty($sync_time)) {
                $this->db->where("$from_table.mod_time >", $sync_time);
            }
            if (isset($order_by)) {
                $this->db->order_by("$order_by");
            }
            if (!empty($limit)) {
                $this->db->limit($limit, $offset);
            }
            $list = $this->db->get()->result_array();
            return $list;
        }
        return FALSE;
    }

}
