<?php

/**
 * MY_Controller Controller Class.
 * @pupose       MY_Controller control class
 *
 * @filesource   \app\core\MY_Controller.php
 * @package      Baajna
 * @subpackage   Baajna.controller.auths
 * @version      $Revision: 1 $
 * @author       $Author: Md. Rokibul Hasan $
 * @lastmodified $Date: 2017-04-12 $
 */
class MY_Controller extends CI_Controller {

    /**
     * __construct() method
     * Created by: Md. Rokibul Hasan
     * Purpose: overriding the default constructor for enabling global profiling, authentication and authorization
     */
    function __construct() {
        parent::__construct();

        //setting the characterset to utf-8 in header
        $this->output->set_header("Content-Type:text/html; charset=utf-8");
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate");
        $this->output->set_header("Cache-Control: post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");

        //loading language
        $language = 'english'; // english // bengali
        $this->config->set_item('my_language', $language);
        //$language = $this->config->item('my_language');
        $this->lang->load('label', $language);
        $this->lang->load('message', $language);

        //If profiling is enable in config.php file, enabling it in controller
        if (PROFILER) {
            $this->output->enable_profiler(TRUE);
        }

        $this->load->library('ion_auth');
        $is_logged_in = $this->ion_auth->is_logged_in();

        if (IS_AJAX) {
            if (!$is_logged_in) {
                redirect('Auth/login', 'refresh');
                exit();
            }
        } elseif ($is_logged_in) {
            if (!$this->is_super_admin()) {
                $controller = ucfirst(strtolower($this->router->fetch_class()));
                $action = $this->router->fetch_method();
                if (empty($action)) {
                    $action = 'index';
                }
                if ($controller == 'Pages') {
                    return TRUE;
                } else {
                    $this->load->model('Model_user_role', '', TRUE);
                    /* Action to check user has access in conroller and method */
                    $is_permitted = $this->Model_user_role->check_user_permission($this->get_role_id(), $controller, $action);
                    if ($is_permitted) {
                        return TRUE;
                    } else {
                        $access_denied_url = site_url('Pages/access_denied');
                        header('Location: ' . $access_denied_url);
                        exit();
                    }
                }
            }
        } else {
            $this->session->sess_destroy();
            redirect('/Auth/login');
        }
    }

    /**
     * current_date_or_sync_time() Method
     * @author  :   Md. Rokibul Hasan
     * @uses    :   Generate Current date in two format
     * @Date    :   2017-03-12
     */
    function get_current_date_or_sync_time($param = 0) {

        $timezone = "Asia/Dhaka";
        if (function_exists('date_default_timezone_set'))
            date_default_timezone_set($timezone);
        if ($param == 0) {
            return $today = date("Y-m-d H:i:s");
        } else {
            return $current_date = date("Y-m-d");
        }
    }

    /**
     * Action to Get Looged in users information
     * @author  :   Md. Rokibul Hasan
     * @uses    :   Get Looged in users information
     * @Date    :   2017-03-12
     */
    function get_user_info() {
        $user = $this->session->userdata('system.user');
        if (!empty($user)) {
            return $user;
        }
    }

    function get_module_info() {
        $module = $this->session->userdata('module_info');
        if (!empty($module)) {
            return $module;
        }
    }

    function is_super_admin() {
        $user = $this->session->userdata('system.user');
        if (!empty($user) && isset($user['is_super_admin'])) {
            return $user['is_super_admin'];
        }
    }

    /**
     * get_user_id() method
     * @author  :   Md. Rokibul Hasan
     * @uses    :   get the logged-in user's id
     * @Date    :   2017-03-12
     */
    function get_user_id() {
        $user = $this->session->userdata('system.user');
        if (!empty($user)) {
            return $user['user_id'];
        }
    }

    /**
     * get_login_name() method
     * @author  :   Md. Rokibul Hasan
     * @Purpose :   get the logged-in user's name
     * @return  :   String
     * @Date    :   2017-03-12
     * */
    function get_user_name() {
        $user = $this->session->userdata('system.user');
        if (!empty($user)) {
            return $user['name'];
        }
    }

    /**
     * get_role_id() method
     * @author  :   Md. Rokibul Hasan
     * @Purpose :   get the logged-in user's role id
     * @Date    :   2017-03-12
     */
    function get_role_id() {
        $module = $this->session->userdata('module_info');
        if (!empty($module)) {
            return $module['user_role_id'];
        }
    }

    /**
     * get_role_name() method
     * @author  :   Md. Rokibul Hasan
     * @Purpose :   get the logged-in user's role name
     * @Date    :   2017-03-12
     */
    function get_role_name() {
        $user = $this->session->userdata('system.user');
        if (!empty($user)) {
            return $user['user_role'];
        }
    }

}
