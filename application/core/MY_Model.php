<?php

/**
 * My Model Class.
 * @pupose       Model Control Class
 *
 * @filesource   \app\core\MY_Model.php
 * @package      Baajna
 * @subpackage   Baajna.controller.auths
 * @version      $Revision: 1 $
 * @author       $Author: Md. Rokibul Hasan $
 * @lastmodified $Date: 2017-04-12 $
 */
class MY_Model extends CI_Model {

    var $new_id = '';

    function __construct() {
        // Call the Model constructor
        parent::__construct();
    }

    //Generate the next id based on the current id
    function get_new_id($table_name, $id) {
        $this->db->select_max($id);
        $query = $this->db->get($table_name);
        $max_id = $query->row();
        if (isset($max_id->{$id}) && empty($max_id->{$id})) {
            $new_id = 1;
        } else {
            $new_id = $max_id->{$id} + 1;
        }
        return $new_id;
    }

    // Unauthorized Access Check
    function is_authenticated($table_name, $id) {
        if (is_numeric($id)) {
            $this->db->where("$table_name.id", $id);
        }
        $query = $this->db->get($table_name);
        $result = $query->row();
        return $result;
    }

    //Generate the next id based on the current id
    function get_max_value($table_name, $id) {
        $this->db->select_max($id);
        $query = $this->db->get($table_name);
        $max_id = $query->row();
        if (isset($max_id->{$id}) && empty($max_id->{$id})) {
            return FALSE;
        } else {
            return $max_id->{$id};
        }
    }

    /**
     * @name is_dependent
     * @uses example: is_dependency_found('projects',  array('group_id' => $project_id));
     * @param $table_name = name of the dependent table, $cond = associative array()
     * @purpose Check wether the data to be deleted is dependent on others.
     * @updatedBy Sheikh Imtiaz Hossain
     * @lastDate
     */
    function is_dependency_found($table_name, $cond = '') {
        if (is_array($cond)) {
            $this->db->where($cond);
            $this->db->from($table_name);
            $childs = $this->db->count_all_results();
            if ($childs > 0) {
                return TRUE;
            }
        }
        return FALSE;
    }

    /**
     * Array to Object
     * src:  http://blog.cnizz.com/2008/04/08/convert-php-object-to-an-array/
     */
    function __object_to_Array($object) {
        $array = array();
        foreach ($object as $member => $data) {
            $array[$member] = $data;
        }
        return $array;
    }

    function set_foreign_key_check($bool = TRUE) {
        $bool = ($bool) ? 1 : 0;
        $this->db->query("SET FOREIGN_KEY_CHECKS = $bool;");
    }

    function is_date($value) {
        $date_array = explode('-', $value);
        if (!isset($date_array[0]) && empty($date_array[0])) {
            return false;
        } elseif (!isset($date_array[1]) && empty($date_array[1])) {
            return false;
        } elseif (!isset($date_array[2]) && empty($date_array[2])) {
            return false;
        }
        if (!is_numeric($date_array[0]) || !is_numeric($date_array[1]) || !is_numeric($date_array[2])) {
            return false;
        }
        return checkdate($date_array[1], $date_array[2], $date_array[0]);
    }

    //Action to get specific row of a table
    /**
     * @uses    :   To get specific row of a table
     * @access  :   Public
     * @return  :   row
     * @param   :   $table_name, $condition, $column_name
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-07-05
     */
    function simple_read($table_name, $condition, $column_name = "*", $get_format = null) {
        if ($table_name == '' || $condition == '') {
            return false;
        }
        if (empty($get_format)) {
            return $this->db->select($column_name)->where($condition)->get_where($table_name)->row();
        } elseif ($get_format == 1) {
            return $this->db->select($column_name)->where($condition)->get_where($table_name)->result_array();
        } elseif ($get_format == 2) {
            return $this->db->select($column_name)->where($condition)->get_where($table_name)->result();
        }
    }

}
