<?php

/**
 * USER Model Class. 
 * @pupose          :   Manage USER information
 * 		
 * @filesource      :   application/models/Model_user.php
 * @package         :   Baajna
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-04-05
 */
Class Model_app_user extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    /**
     * Action To Generate User list
     * @uses    :   To Generate User list
     * @access  :   Public
     * @param   :   $limit, $offset, $status
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function get_list($limit, $offset, $cond = null) {

        if (isset($cond['status'])) {
            if ($cond['status'] == 1 || $cond['status'] == 0) {
                $this->db->where('app_user.status', $cond['status']);
            }
        }

        if (!empty($cond['user_email'])) {
            $this->db->like('app_user.user_email', $cond['user_email']);
        }

        if ($offset == -1 && $limit == -1) {
            $this->db->select("count(0) as num");
            $this->db->from('app_user');
            //$this->db->where('app_user.user_role_id', 2);
            return $this->db->get()->row()->num;
        } else {
            $this->db->select("app_user.id AS app_user_id, app_user.name AS full_name, app_user.user_name, app_user.user_email, app_user.device_name, app_user.device_id,  app_user.status ");
            $this->db->from('app_user');
            $this->db->order_by('app_user.id', 'DESC');
            $this->db->limit($limit, $offset);
            $result = $this->db->get()->result_array();
            return $result;
        }
        return FALSE;
    }

    /**
     * Action for Updating an App user Information
     *
     * @uses    :   To Updating an App user Information
     * @access  :   public
     * @param   :   array ($update_data, $user_id)
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function update_data($update_data, $user_id) {

        if (!empty($update_data) && !empty($user_id)) {
            return $this->db->update('app_user', $update_data, array('id' => $user_id));
        }
        return FALSE;
    }

    /**
     * Delete an App User information

     * @uses    :   To delete an App User information
     * @access  :   public
     * @return	:   boolean
     * @param   :   int $album_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-05
     */
    function delete($user_id) {

        if (!empty($user_id)) {
            return $this->db->delete('app_user', array('id' => $user_id));
        }
        return FALSE;
    }

    //Action to read single App user Info
    /**
     * @uses    :   To read single App user Info
     * @access  :   Public
     * @param   :   $album_id
     * @return  :   row()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-04-12
     */
    function read($user_id) {
        if (!empty($user_id)) {
            $this->db->select("app_user.id AS app_user_id, app_user.name AS full_name, app_user.user_name, app_user.user_email, app_user.status,");
            $this->db->from('app_user');
            $this->db->where('app_user.id', $user_id);
            $query_data = $this->db->get()->row();
            return $query_data;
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
     * @Date    :   2017-04-12
     */
    function get_app_user_list_auto_ajax($query) {
        if (!empty($query)) {
            $this->db
                    ->select('id,user_email')
                    ->from('users')
                    ->like('user_email', $query)
                    ->limit(10)
                    ->order_by('user_email', 'ASC')
                    ->group_by('user_email');
            $query = $this->db->get();
            return $query->result_array();
        }
        return FALSE;
    }

}
