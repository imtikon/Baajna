<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Name:  Ion Auth
 *
 * Author: Ben Edmunds
 * ben.edmunds@gmail.com
 * @benedmunds
 *
 * Added Awesomeness: Phil Sturgeon
 *
 * Location: http://github.com/benedmunds/CodeIgniter-Ion-Auth
 *
 * Created:  10.01.2009
 *
 * Description:  Modified auth system based on redux_auth with extensive customization.  This is basically what Redux Auth 2 should be.
 * Original Author name has been kept but that does not mean that the method has not been modified.
 *
 * Requirements: PHP5 or above
 *
 */
class Ion_auth {

    public function __construct() {

        $this->CI = & get_instance();

        $this->CI->load->config('ion_auth', TRUE);
        $this->CI->load->library(array('email', 'session'));
        $this->CI->load->helper(array('cookie', 'url'));
        $this->CI->load->model('Model_user');
    }

    /**
     * Login user on the site. Return TRUE if login is successful
     * (user exists and activated, password is correct), otherwise FALSE.
     *
     * @param	string	(username or email or both depending on settings in config file)
     * @param	string
     * @param	bool
     * @return	bool
     */
    function login($login, $password, $remember) {
        if ((strlen($login) > 0) AND ( strlen($password) > 0)) {
            if ($user = $this->CI->Model_user->get_user_by_login($login)) { // User Found.. Now checking ok
                if ($this->__check_password($password, $user->password)) { //login and password ok
                    unset($user->password);
                    if (empty($user->royalty_holder_id)) {
                        if (isset($user->user_role_id)) {
                            if ($user->user_role_id == 1) {
                                $user_role = 'Super Admin';
                                $is_super_admin = 1;
                            } elseif ($user->user_role_id == 2) {
                                $user_role = 'Admin';
                                $is_admin = 1;
                            } elseif ($user->user_role_id == 3) {
                                $user_role = 'Support User';
                                $is_support_user = 1;
                            }
                        }
                        $session_data = array(
                            'system.user' =>
                            array(
                                'user_id' => $user->user_id,
                                'user_role' => isset($user_role) ? $user_role : "",
                                'user_role_id' => $user->user_role_id,
                                'is_super_admin' => isset($is_super_admin) ? $is_super_admin : "",
                                'is_admin' => isset($is_admin) ? $is_admin : "",
                                'is_support_user' => isset($is_support_user) ? $is_support_user : "",
                                'name' => $user->name,
                                'user_name' => $user->user_name,
                                'user_email' => $user->user_email,
                                'logged_in' => TRUE,
                            )
                        );
                    } else {
                        if (isset($user->royalty_holder_id)) {
                            $user_roles = $this->CI->Model_user->get_role_names(null, null, $user->royalty_holder_id);
                            $no_of_role = count($user_roles);
                            if ($no_of_role > 1) {
                                $session_data = array(
                                    'system.user' =>
                                    array(
                                        'user_id' => $user->user_id,
                                        'royalty_holder_id' => $user->royalty_holder_id,
                                        'user_role' => $user_roles,
                                        'name' => $user->name,
                                        'user_name' => $user->user_name,
                                        'user_email' => $user->user_email,
                                        'logged_in' => TRUE,
                                    )
                                );
                            } else {
                                $session_data = array(
                                    'system.user' =>
                                    array(
                                        'user_id' => $user->user_id,
                                        'royalty_holder_id' => $user->royalty_holder_id,
                                        'user_role' => $user_roles[0]['name'],
                                        'user_role_id' => $user_roles[0]['user_role_id'],
                                        'name' => $user->name,
                                        'user_name' => $user->user_name,
                                        'user_email' => $user->user_email,
                                        'logged_in' => TRUE,
                                    )
                                );
                            }
                        }
                    }
                    //echo "<pre>";print_r($session_data);die;
                    $this->CI->session->set_userdata($session_data);
                    /* remember me */
                    if ($remember) {
                        $this->create_autologin($session_data['system.user']['user_email'], $user->plain_text);
                    }

                    return TRUE;
                } else {              // fail - wrong password
                    return FALSE;
                }
            } else {               // fail - wrong user
                return FALSE;
            }
        }
        return FALSE;
    }

    /**
     * logout
     *
     * @return void
     * @author Mathew
     * */
    function logout() {
        // Clear authentication data from session in own responsibility
        $this->CI->session->unset_userdata('system.user');
        $this->CI->session->unset_userdata('module_info');
        //destroying the session
        $this->CI->session->sess_destroy();
        return TRUE;
    }

    /**
     * Clear user's autologin data
     *
     * @return	void
     */
    private function delete_autologin() {
        $this->CI->load->helper('cookie');
        if ($cookie = get_cookie($this->CI->config->item('autologin_cookie_name', 'auth'), TRUE)) {
            $data = unserialize($cookie);
            $this->CI->User_autologin->delete($data['user_id'], md5($data['key']));
            delete_cookie($this->CI->config->item('autologin_cookie_name', 'auth'));
        }
    }

    /**
     * logged_in
     *
     * @return bool
     * @author Mathew
     * */
    function is_logged_in() {
        $user = $this->CI->session->userdata('system.user');
        if (empty($user))
            return FALSE;
        else
            return TRUE;
    }

    /**
     * Get user_id
     *
     * @return	string
     */
    function get_user_id() {
        $user = $this->CI->session->userdata('system.user');
        if (empty($user))
            return FALSE;
        else
            return $user['user_id'];
    }

    /**
     * is_admin
     *
     * @return bool
     * @author Ben Edmunds
     * */
    public function is_admin($id = false) {
        $this->ion_auth_model->trigger_events('is_admin');

        $admin_group = $this->config->item('admin_group', 'ion_auth');

        return $this->in_group($admin_group, $id);
    }

    /**
     * Check User password is correct or not
     *
     * @param	int
     * @return	bool
     */
    function __check_password($password_front, $password_db) {
        if (md5($password_front) == $password_db)
            return TRUE;
        else
            return FALSE;
    }

    /**
     * Save data for user's autologin
     *
     * @param	int
     * @return	bool
     */
    function create_autologin($user_email, $user_password) {
        setcookie('remember_me', $user_email, time() + 60 * 60 * 24 * 100, "/");
        setcookie('remember_ps', $user_password, time() + 60 * 60 * 24 * 100, "/");
    }

}
