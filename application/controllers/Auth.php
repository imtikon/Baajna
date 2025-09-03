<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Auth Controller Class.
 * @pupose          Manage user authentication
 *
 * @filesource      \app\controllers\Auth.php
 * @package         Baajna
 * @subpackage      baajna.controller.Auth
 * @version         $Revision: 1 $
 * @author          $Author: Md. Rokibul Hasan
 * @Date            2017-10-18
 */
class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('ion_auth');
        $this->load->Model('Model_user');
        $this->load->helper(array('url'));
    }

    // redirect if needed, otherwise display the user list
    public function index() {
        $this->login();
    }

    //Action To Login user on the site. Return TRUE if login is successful
    /**
     * @author  :   Md. Rokibul Hasan
     * @uses    :   Authentication
     * @access	:   public
     * @param   :   void
     * @return	:   void
     * @Date    :   2017-10-18
     */
    public function login() {

        if ($_POST) {
            $this->_prepare_validation();
            if ($this->form_validation->run() == true) {
                $user_email = $this->input->post('txt_email');
                $password = $this->input->post('txt_password');
                $remember = (bool) $this->input->post('remember_me');
                if ($this->ion_auth->login($user_email, $password, $remember)) {
                    //if the login is successful
                    redirect('Pages', 'refresh');
                }
            } else {
                // if the login was un-successful
                // redirect them back to the login page
                redirect('Auth/login', 'refresh');
            }
        }
        $this->load->view('auth/login');
    }

    //Action To Logout user from the site.
    /**
     * @author  :   Md. Rokibul Hasan
     * @uses    :   Authentication/Logout
     * @access	:   public
     * @param   :   void
     * @return	:   void
     * @Date    :   2017-10-18
     */
    public function logout() {
        // log the user out
        if ($this->ion_auth->logout()) {
            redirect('Auth/login', 'refresh');
        }
    }

    /**
     * Action for setting validation rules
     *
     * @uses    :   To set validation rules
     * @access  :   public
     * @param   :   void
     * @return  :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function _prepare_validation() {

        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="alert alert-danger alert-dismissible">', '</div>');

        $this->form_validation->set_rules('txt_email', 'User Email Address', 'trim');
        $this->form_validation->set_rules('txt_password', 'User Password', 'trim');
    }

}
