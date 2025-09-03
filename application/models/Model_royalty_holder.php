<?php

/**
 * ROYALTY HOLDER Model Class.
 * @pupose          :   Manage artist information
 *
 * @filesource      :   application/models/Model_royalty_holder.php
 * @package         :   Baajna
 * @author          :   Md. Rokibul Hasan
 * @Date            :   2017-10-18
 */
Class Model_royalty_holder extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    /**
     * Generate Royalty holder list
     * @uses    :   To Generate Royalty holder list
     * @access  :   Public
     * @param   :   $limit, $offset, $cond = null
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_list($limit, $offset, $cond = null) {

        if (isset($cond['status'])) {
            if ($cond['status'] == 1 || $cond['status'] == 0) {
                $this->db->where('royalty_holder_list.status', $cond['status']);
            } elseif (($cond['status'] == 5) || ($cond['status'] == 6) || ($cond['status'] == 7)) {
                $this->db->join('royalty_relation_type', 'royalty_relation_type.royalty_holder_id = royalty_holder_list.id', 'LEFT');
                $this->db->where('royalty_relation_type.role_id', $cond['status']);
            }
        }

        if (!empty($cond['name'])) {
            $this->db->like('royalty_holder_list.name', $cond['name']);
        }

        if ($offset == -1 && $limit == -1) {
            $this->db->select("count(0) as num");
            $this->db->from('royalty_holder_list');
            return $this->db->get()->row()->num;
        }

        $this->db->select("royalty_holder_list.id AS royalty_holder_id, royalty_holder_list.name, royalty_holder_list.name_bn, royalty_holder_list.details,
        royalty_holder_list.royalty_role,
        royalty_holder_list.cover_image, royalty_holder_list.status");
        $this->db->from('royalty_holder_list');
        $this->db->order_by('royalty_holder_list.id', 'DESC');
        $this->db->limit($limit, $offset);
        $result = $this->db->get()->result_array();
        if (!empty($result)) {
            return $result;
        }
        return FALSE;
    }

    /**
     * Action for adding an Royalty holder
     *
     * @uses    :   To add an Royalty holder
     * @access  :   public
     * @param   :   array $insert_data, $relation_data = null, $royalty_holder_id = null
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function add_data($insert_data, $relation_data = null, $royalty_holder_id = null) {

        if (!empty($insert_data)) {
            return $this->db->insert('royalty_holder_list', $insert_data);
        } elseif (!empty($relation_data) && !empty($royalty_holder_id)) {
            return $this->db->insert_batch('royalty_relation_type', $relation_data);
        } else {
            return FALSE;
        }
    }

    /**
     * Action for Updating an Royalty holder Information
     *
     * @uses    :   To Update an Royalty holder Information
     * @access  :   public
     * @param   :   array ($update_data, $royalty_holder_id, $relation_data)
     * @return	:   boolean
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function update_data($update_data, $royalty_holder_id, $relation_data) {

        if (!empty($update_data)) {
            $this->db->trans_start();
            $this->db->update('royalty_holder_list', $update_data, array('id' => $royalty_holder_id));
            $this->db->delete('royalty_relation_type', array('royalty_holder_id' => $royalty_holder_id));
            $this->db->insert_batch('royalty_relation_type', $relation_data);
            $this->db->trans_complete();
            return $this->db->trans_status();
        }
        return FALSE;
    }

    /**
     * Delete an Royalty holder information

     * @uses    :   To delete an Royalty holder information
     * @access  :   public
     * @return	:   boolean
     * @param   :   int $royalty_holder_id
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function delete($royalty_holder_id) {

        if (!empty($royalty_holder_id)) {
            $this->db->trans_start();
            $this->db->delete('royalty_relation_type', array('royalty_holder_id' => $royalty_holder_id));
            $this->db->delete('royalty_holder_list', array('id' => $royalty_holder_id));
            $this->db->trans_complete();
            return $this->db->trans_status();
        }
        return FALSE;
    }

    //Action to read single artist Info
    /**
     * @uses    :   To read single artist Info
     * @access  :   Public
     * @param   :   $royalty_holder_id
     * @return  :   row()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function read($royalty_holder_id) {
        if (!empty($royalty_holder_id) && is_numeric($royalty_holder_id)) {
            $this->db->select("royalty_holder_list.id as royalty_holder_id, royalty_holder_list.name, royalty_holder_list.name_bn, royalty_holder_list.cover_image, royalty_holder_list.details, royalty_holder_list.royalty_role, royalty_holder_list.status ");
            $this->db->from('royalty_holder_list');
            $this->db->where('royalty_holder_list.id', $royalty_holder_id);
            $query_data = $this->db->get()->row();
            return $query_data;
        }
        return FALSE;
    }

    //Action to Get Role of Royalty holder for combo list
    /**
     * @uses    :   To Get Role of Royalty holder for combo list
     * @access  :   Public
     * @param   :   VOID
     * @return  :   VOID
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_role_of_royalty_holder_for_combo() {
        // This data fetches from user roles
        $this->db->select('id,name');
        $this->db->from('user_roles');
        $this->db->where('user_roles.parent_id', 4);
        $this->db->where('user_roles.status', 1);
        $query = $this->db->get()->result_array();
        return $query;
    }

    //Action to get Auto Suggestions For Royalty holder Name
    /**
     * @uses    :   To get Auto Suggestions For Royalty holder Name
     * @access  :   Public
     * @param   :   string($royalty_holder_name)
     * @return  :   array()
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function get_royalty_holder_list_auto($query) {
        if (!empty($query)) {
            $this->db
                    ->select('id,name')
                    ->from('royalty_holder_list')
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
