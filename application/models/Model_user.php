<?php

/**
 * USER Model Class. 
 * @pupose          :   Manage USER information
 * 		
 * @filesource      :   application/models/Model_user.php
 * @package         :   Baajna
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
Class Model_user extends MY_Model {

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
     * @Date    :   2017-10-18
     */
    function get_list($limit, $offset, $cond = null) {

        if ($offset == -1 && $limit == -1) {
            $this->db->select("count(0) as num");
            $this->db->from('users');
            return $this->db->get()->row()->num;
        } else {
            $where = "users.user_role_id != 1 OR users.user_role_id IS NULL";
            $this->db->select("users.id AS user_id, users.royalty_holder_id, users.user_role_id, users.name AS full_name, users.user_name, users.user_email, users.status ");
            $this->db->from('users');
            $this->db->where($where);
            $this->db->limit($limit, $offset);
            $result = $this->db->get()->result_array();
            if (!empty($result)) {
                foreach ($result as $key => $user_row) {
                    if (!empty($user_row['royalty_holder_id'])) {
                        $role_name = $this->get_role_names(null, $user_row['royalty_holder_id']);
                    } else {
                        $role_name = $this->get_role_names($user_row['user_role_id'], null);
                    }
                    $final_array[$key]['user_id'] = $user_row['user_id'];
                    $final_array[$key]['user_role'] = isset($role_name) ? $role_name : "";
                    $final_array[$key]['name'] = $user_row['full_name'];
                    $final_array[$key]['user_name'] = $user_row['user_name'];
                    $final_array[$key]['user_email'] = $user_row['user_email'];
                    $final_array[$key]['status'] = $user_row['status'];
                }
            }
            return $final_array;
        }
        return FALSE;
    }

    /**
     * Action for adding an Album
     *
     * @uses    :   To add an Album
     * @access  :   public
     * @param   :   array $insert_data
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function add_data($insert_data) {

        if (!empty($insert_data)) {
            return $this->db->insert('users', $insert_data);
        } else {
            return FALSE;
        }
    }

    /**
     * Action for Updating a USER Information
     *
     * @uses    :   To Update a USER Information
     * @access  :   public
     * @param   :   array ($update_data, $user_id)
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function update_data($update_data, $user_id) {

        if (!empty($update_data) && !empty($user_id)) {
            return $this->db->update('users', $update_data, array('id' => $user_id));
        }
        return FALSE;
    }

    /**
     * Delete a User information

     * @uses    :   To delete a User information
     * @access  :   public
     * @return	:   boolean
     * @param   :   int $user_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($user_id) {

        if (!empty($user_id)) {
            return $this->db->delete('users', array('id' => $user_id));
        }
        return FALSE;
    }

    //Action to read single user Info
    /**
     * @uses    :   To read single user Info
     * @access  :   Public
     * @param   :   $user_id
     * @return  :   row()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function read($user_id) {
        if (!empty($user_id)) {
            $this->db->select("users.id AS user_id, users.royalty_holder_id, users.user_role_id, users.name AS full_name, users.user_name, users.user_email, users.status ");
            $this->db->from('users');
            $this->db->where('users.id', $user_id);
            $query_data = $this->db->get()->row();
            return $query_data;
        }
        return FALSE;
    }

    //Action to Generate User role list for user combo
    /**
     * @uses    :   To Generate User role list for user combo
     * @access  :   Public
     * @param   :   void
     * @return  :   row()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_user_role_list_for_combo() {
        $this->db->select("user_roles.id AS role_id, user_roles.name AS role_name");
        $this->db->from('user_roles');
        $this->db->where('user_roles.id !=', 1);
        $this->db->where('user_roles.status', 1);
        $query_data = $this->db->get()->result_array();
        if (!empty($query_data)) {
            return $query_data;
        }
        return FALSE;
    }

    /**
     * Gets the record  by login
     * @author  :   Md. Rokibul Hasan
     * @uses    :   To get the record by login
     * @access  :   public
     * @param   :   $user_email
     * @return  :   boolean
     */
    function get_user_by_login($user_email) {

        $this->db->select('users.id AS user_id, users.royalty_holder_id, users.user_role_id, users.name, users.user_name, users.password, users.user_email');
        $this->db->from('users');
        $this->db->where(array('users.user_email' => $user_email, 'users.status' => 1));
        $query = $this->db->get();
        if ($query->num_rows() == 1) {
            return $query->row();
        }
        return false;
    }

    //Action to Generate user role names or royalty holder role name or user roles
    /**
     * @uses    :   To Generate user role names or royalty holder role name or user roles
     * @access  :   Public
     * @param   :   $user_role_id = null, $royalty_holder_id = null, $id_from_auth = null
     * @return  :   row() || array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_role_names($user_role_id = null, $royalty_holder_id = null, $id_from_auth = null) {

        if (!empty($id_from_auth) && is_numeric($id_from_auth)) {
            $this->db->select(' user_roles.name, user_roles.parent_id, royalty_relation_type.role_id AS user_role_id ');
            $this->db->where('royalty_relation_type.royalty_holder_id ', $id_from_auth);
        } else {
            $this->db->select("GROUP_CONCAT(user_roles.name) AS role_name");
        }

        if (!empty($royalty_holder_id) || !empty($id_from_auth)) {
            $this->db->join('royalty_relation_type', 'royalty_relation_type.role_id = user_roles.id', 'LEFT');
        }

        if (!empty($user_role_id)) {
            $this->db->where('user_roles.id ', $user_role_id);
        }

        if (!empty($royalty_holder_id)) {
            $this->db->where('royalty_relation_type.royalty_holder_id ', $royalty_holder_id);
            $this->db->group_by('royalty_relation_type.royalty_holder_id');
        }

        $this->db->from('user_roles');
        $this->db->where('user_roles.status', 1);
        $query = $this->db->get();

        if (!empty($id_from_auth)) {
            return $query->result_array();
        } else {
            return $query->row()->role_name;
        }
    }

    //Action to Generate combo for user add by user creation type
    /**
     * @uses    :   To Generate combo for user add by user creation type
     * @access  :   Public
     * @param   :   $user_type
     * @return  :   row() || array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_user_role_by_type($user_type) {

        if ($user_type == 1) {
            $parent_id = array(1, 2);
            $this->db->select(' user_roles.id, user_roles.name ');
            $this->db->from('user_roles');
            $this->db->where_in('user_roles.parent_id', $parent_id);
            $this->db->where('user_roles.status', 1);
            $query = $this->db->get()->result_array();
            return $query;
        } elseif ($user_type == 2) { // if $user_type == 2 royalty holder list will be generated
            $this->db->select("royalty_holder_list.id, royalty_holder_list.name");
            $this->db->from('royalty_holder_list');
            $this->db->where('royalty_holder_list.status', 1);
            $this->db->order_by('royalty_holder_list.name', 'ASC');
            $query = $this->db->get()->result_array();
            return $query;
        } else {
            return FALSE;
        }
    }

}
