<?php

/**
 * USER ROLE Model Class. 
 * @pupose          :   Manage album information
 * 		
 * @filesource      :   application/models/Model_user_role.php
 * @package         :   Baajna
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
Class Model_user_role extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    /**
     * Generate User Role list
     * @uses    :   To Generate User Role list
     * @access  :   Public
     * @param   :   $limit = null, $offset = null, $current_role_id = null
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_list($limit = null, $offset = null, $current_role_id = null) {

        if ($current_role_id != null) {
            if ($current_role_id == 1) {
                $this->db->select("user_roles.id AS role_id, user_roles.name AS role_name, user_roles.parent_id, user_roles.status ");
                $this->db->from('user_roles');
                $query = $this->db->get()->result_array();
                return $query;
            }
            return FALSE;
        }
        if ($offset == -1 && $limit == -1) {
            $this->db->select("count(0) as num");
            $this->db->from('user_roles');
            $this->db->where('user_roles.id !=', 1);
            return $this->db->get()->row()->num;
        } else {
            $this->db->select(" user_roles.id AS role_id, user_roles.name AS role_name, user_roles.status, user_roles.parent_id ");
            $this->db->from('user_roles');
            $this->db->where('user_roles.parent_id IS NOT NULL');
            $this->db->limit($limit, $offset);
            $result = $this->db->get()->result_array();
            if (!empty($result)) {
                return $result;
            }
        }
        return FALSE;
    }

    /**
     * Action for adding a User role
     *
     * @uses    :   To add a User role
     * @access  :   public
     * @param   :   array() $insert_data
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function add_data($insert_data) {

        if (!empty($insert_data)) {
            return $this->db->insert('user_roles', $insert_data);
        } else {
            return FALSE;
        }
    }

    /**
     * Action for Updating a User role Information
     *
     * @uses    :   To Update a User role Information
     * @access  :   public
     * @param   :   array ($update_data, $role_id)
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function update_data($update_data, $role_id) {

        if (!empty($update_data) && !empty($role_id)) {
            return $this->db->update('user_roles', $update_data, array('id' => $role_id));
        }
        return FALSE;
    }

    /**
     * Delete a User role information

     * @uses    :   To delete a User role information
     * @access  :   public
     * @return	:   boolean
     * @param   :   int $role_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($role_id) {

        if (!empty($role_id)) {
            return $this->db->delete('user_roles', array('id' => $role_id));
        }
        return FALSE;
    }

    //Action to read single User role Info
    /**
     * @uses    :   To read single User role Info
     * @access  :   Public
     * @param   :   $role_id
     * @return  :   row()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function read($role_id) {
        if (!empty($role_id)) {
            $this->db->select(" user_roles.id AS role_id, user_roles.name AS role_name, user_roles.parent_id, user_roles.status ");
            $this->db->from('user_roles');
            $this->db->where('user_roles.id', $role_id);
            $query_data = $this->db->get()->row();
            return $query_data;
        }
        return FALSE;
    }

    //Action to Generate List of User role wise privileges
    /**
     * @uses    :   To Generate List of User role wise privileges
     * @access  :   Public
     * @param   :   $role_id
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_user_role_wise_privileges($role_id) {
        $this->db->where('role_id', $role_id);
        $q = $this->db->get('user_role_wise_privileges')->result();
        $data = array();
        foreach ($q as $r) {
            $data[$r->controller][$r->action] = 1;
        }
        return $data;
    }

    //Action to Save User role wise privileges
    /**
     * @uses    :   To Save User role wise privileges
     * @access  :   Public
     * @param   :   $data, $role_id
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function save_user_role_wise_privileges($data, $role_id) {

        if (!empty($data) && !empty($role_id)) {
            $role_wise_data = array();
            $i = 0;
            unset($data['submit']);
            foreach ($data as $controller => $rows1) {
                foreach ($rows1 as $function => $rows2) {
                    $role_wise_data[$i]['controller'] = ucfirst($controller);
                    $role_wise_data[$i]['action'] = $function;
                    $role_wise_data[$i]['role_id'] = $role_id;
                    $i++;
                }
            }
            $this->db->trans_start();
            $this->db->delete('user_role_wise_privileges', array('role_id' => $role_id));
            $this->db->insert_batch('user_role_wise_privileges', $role_wise_data);
            $this->db->trans_complete();
            return $this->db->trans_status();
        }
        return FALSE;
    }

    //Action to Check User has permission
    /**
     * @uses    :   To Check User has permission
     * @access  :   Public
     * @param   :   $role_id, $controller, $action
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function check_user_permission($role_id, $controller, $action) {
        $controller = ucfirst($controller);
        $this->db->select('COUNT(id) AS row');
        $this->db->from('user_role_wise_privileges');
        $this->db->where(array('role_id' => $role_id, 'controller' => $controller, 'action' => $action));
        $query = $this->db->get()->row();
        if (($query->row != 0) && ($query->row > 0)) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    //Action to Check User has permission to see Dashboard Data
    /**
     * @uses    :   To Check User has permission to see Dashboard Data
     * @access  :   Public
     * @param   :   array(), $role_id
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function is_authenticated_role($user_role_id, $user_role) {

        if ($user_role == "Admin" || $user_role == "Distributor" || $user_role == "Publisher" || $user_role == "Composer" || $user_role == "Artist") {
            return TRUE;
        }
        return FALSE;
    }

}
