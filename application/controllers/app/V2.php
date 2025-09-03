<?php

include APPPATH . 'core/REST_Controller.php';

class V2 extends REST_Controller {

    /**
     * Load All Basic Helper, Library & Model
     * @author  :   Md. Rokibul Hasan
     * @uses    :   To Load All Basic Helper, Library & Model
     * @access  :   public
     * @param   :   void
     * @return  :   void
     * */
    function __construct() {
        parent::__construct();
        header('Access-Control-Allow-Origin: *');
        header('Content-Type: application/json; charset=utf-8');
        $this->load->model('app_model/App_model_v2');
    }

    function index_get() {
        $this->response();
    }

    function index_post() {
        $this->response();
    }

    //Action to Login User Into App
    /**
     * @uses    :   To Login User Into App
     * @access  :   Public
     * @return  :   array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-10-18
     */
    function login_post() {

        $user_email = $this->post('user_email');
        $password = $this->post('password');
        $device_id = $this->post('device_id');
        $callback_message = array();

        if (!empty($user_email) && !empty($password) && !empty($device_id)) {

            $is_authenticated = $this->App_model_v2->is_authticated($user_email, md5($password));
            if (!empty($is_authenticated)) {
                $callback_message['status'] = 1;   // 1 means successfull
                $callback_message['message'] = "successfull";
                $callback_message['user_data'] = array('user_id' => $is_authenticated->id, 'user_email' => $is_authenticated->user_email);
            } else {
                $callback_message['status'] = 4;   // 4 means Invalid Email or Password
                $callback_message['message'] = "Invalid Email or Password";
            }
        } else {
            $callback_message['status'] = 0;   // 0 means Invalid or Incomplete Param
            $callback_message['message'] = "Invalid or Incomplete Parameter";
        }
        $this->response($callback_message);
    }

    //Action to Change User Password 
    /**
     * @uses    :   To Change User Password 
     * @access  :   Public
     * @return  :   array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-19
     */
    function change_password_post() {

        $user_email = $this->post('user_email');
        $old_password = $this->post('old_password');
        $new_password = $this->post('new_password');

        $callback_message = array();

        if ($user_email != "" && $old_password != "" && $new_password != "") {
            $check_valid_credential = $this->App_model_v2->simple_read('users', (array('user_email' => $user_email, 'password' => md5($old_password))), 'id');
            if (!empty($check_valid_credential)) {
                $data['password'] = md5($new_password);
                $data['plain_text'] = $new_password;
                $data['modified_date'] = $this->get_current_date_or_sync_time();
                $data['modified_by'] = 2;
                $change_password = $this->App_model_v2->change_user_password($data, $user_email);
                if ($change_password) {
                    $subject = "Baajna Account Password Changed Successfully";
                    $text = 'You have Successfully Changed your password at ' . date("F j, Y, g:i a") . '';
                    $applied_text = "Thank You For Using Baajna";
                    $email = $this->sendMail($user_email, $subject, $text, null, $applied_text);
                    if ($email) {
                        $callback_message['message'] = 1;   // 1 means successfull
                        $callback_message['status'] = "Password has been changed successfully";
                    } else {
                        $callback_message['message'] = 4;
                        $callback_message['user_data'] = "Email Sent Failed";
                    }
                }
            } else {
                $callback_message['message'] = 2;   // 2 means Invalid Email or Password
                $callback_message['status'] = "Invalid Email or Password";
            }
        } else {
            $callback_message['message'] = 0;   // 0 means Invalid or Incomplete Param
            $callback_message['status'] = "Invalid or Incomplete Parameter";
        }
        echo json_encode($callback_message, JSON_PRETTY_PRINT);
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
    function forget_password_post() {

        $user_email = $this->post('email');
        $device_id = $this->post('device_id');
        $callback_message = array();

        if (!empty($user_email) && !empty($device_id)) {
            $check_valid_credential = $this->App_model_v2->simple_read('users', (array('user_email' => $user_email)), 'id');
            if (!empty($check_valid_credential)) {

                $length = 10;
                $numbers = substr(number_format(time() * mt_rand(), 0, '', ''), 0, $length);

                $bytes = openssl_random_pseudo_bytes(3);
                $pin = bin2hex($bytes);

                $data['user_id'] = $check_valid_credential->id;
                $data['email'] = $user_email;
                $data['rand_numbers'] = $numbers;

                $update_users_data['plain_text'] = $pin;
                $update_users_data['password'] = md5($pin);
                $update_users_data['modified_date'] = $this->get_current_date_or_sync_time();
                $update_users_data['modified_by'] = 2;

                $check_user_has_previous_entries = $this->App_model_v2->simple_read('forgote_password', (array('user_id' => $data['user_id'])), 'id');
                if (empty($check_user_has_previous_entries)) {
                    $result = $this->App_model_v2->insert_or_update_forget_password_data($data, $update_users_data, $data['email'], $action = 1); //1 refers to insert into forget password and update Users password
                } else {
                    $update_data['rand_numbers'] = $numbers;
                    $result = $this->App_model_v2->insert_or_update_forget_password_data($update_data, $update_users_data, $data['email']);
                }
                if ($result) {
                    $subject = "Baajna Account Password Reset";
                    $text = "You have requested for a password at &nbsp;" . date("F j, Y, g:i a") . ".Please log in with the following temporary password and change it to a password of your choice as soon as possible.";
                    $applied_text = $pin;
                    $email = $this->sendMail($data['email'], $subject, $text, null, $applied_text);
                    if ($email) {
                        $callback_message['message'] = 1;   // 1 means successfull
                        $callback_message['user_data'] = "A new Password has been sent to Your Email";
                    } else {
                        $callback_message['message'] = 0;
                        $callback_message['user_data'] = "Email Not Sent";
                    }
                }
            } else {
                $callback_message['message'] = 3;
                $callback_message['user_data'] = "Invalid User";
            }
        } else {
            $callback_message['message'] = 4;
            $callback_message['user_data'] = "Invalid or Incomplete Parameter";
        }
        echo json_encode($callback_message, JSON_PRETTY_PRINT);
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
    function create_user_post() {

        $data = array();
        $data['user_email'] = $this->post('user_email');
        $data['user_name'] = $data['user_email'];
        $data['password'] = md5($this->post('password'));
        $data['plain_text'] = $this->post('password');
        $data['device_id'] = $this->post('device_id');
        $data['registration_type'] = $this->post('registration_type');
        $data['device_name'] = $this->post('device_name');
        $data['created_date'] = $this->get_current_date_or_sync_time($param = 1);
        //$data['token'] = sha1($this->post('user_email'));

        if (!empty($data['registration_type'])) {
            if ($data['registration_type'] == 1) {
                if (!empty($data['device_id'])) {
                    $check_user_exist = $this->App_model_v2->simple_read('app_user', (array('device_id' => $data['device_id'])), 'id');
                    if (empty($check_user_exist)) {
                        $data['created_date'] = $this->get_current_date_or_sync_time($param = 1);
                        $create_user = $this->App_model_v2->signup($data);
                        if (!empty($create_user)) {
                            $callback_message['status'] = 1;
                            $callback_message['user_status'] = 0;
                            $callback_message['user_id'] = $create_user->id;
                        }
                    } else {
                        $callback_message['status'] = 1;
                        $callback_message['user_status'] = 0;
                        $callback_message['user_id'] = $check_user_exist->id;
                    }
                }
            }
        }

        $callback_message = array();

        if (!empty($data['user_email']) && !empty($data['password'])) {
            $check_user_exist = $this->App_model_v2->simple_read('app_user', (array('user_email' => $data['user_email'])), 'id');
            if (!empty($check_user_exist)) {
                $callback_message['status'] = 3;
                $callback_message['message'] = "This Email is already being Registered";
            } else {
                $create_user = $this->App_model_v2->signup($data);
                if ($create_user) {
                    /*
                      $subject = "Verify Your baajna Email Addres";
                      $text = "Thanks for registering an account with Baajna! Before we get started, we'll need to verify your email. Please Click The button address Verify Email for Verify Your Email Address";
                      $verify_link = base_url() . 'index.php/api/verify?token=' . sha1($email);
                      $applied_text = "Verify Email";
                      $this->sendMail($data['user_email'], $subject, $text, $verify_link);
                     */
                    $callback_message['status'] = 1;
                    $callback_message['message'] = "User Registered Successfully";
                }
            }
        } else {
            $callback_message['status'] = 0;
            $callback_message['message'] = "Invalid Param";
        }
        echo json_encode($callback_message);
    }

    //Action to Verify User Email account
    /**
     * @uses    :   To Verify User Email account
     * @access  :   Public
     * @return  :   boolean
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-07-23
     */
    function verify() {
        $data['token'] = $this->input->get('token');
        $callback_message = array();
        if (!empty($data)) {
            $check_token_exist = $this->App_model_v2->simple_read('users', (array('token' => $data['token'])), 'id');
            if ($check_token_exist) {
                $data['activated'] = 1;
                $activate_user = $this->App_model_v2->activate_user($data);
                if ($activate_user) {
                    redirect();
                }
            }
        }
    }

    //Action to Send E-Mail on different Purpose
    /**
     * @uses    :   To Send E-Mail on different Purpose
     * @access  :   Public
     * @return  :   boolean
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-07-23
     */
    function sendMail($email, $subject, $text, $verify_link = null, $applied_text = null) {

        $config = Array(
            'protocol' => 'smtp',
            'smtp_host' => 'ssl://smtp.googlemail.com',
            'smtp_port' => 465,
            'smtp_user' => 'baajna2017@gmail.com',
            'smtp_pass' => 'baajna005599',
            'mailtype' => 'html',
            'charset' => 'iso-8859-1'
        );

        $headline = "Welcome to Baajna Music App";

        $this->load->library('email', $config);
        $this->email->set_newline("\r\n");
        $this->email->from('baajna2017@gmail.com'); // change it to yours
        $this->email->to($email); // change it to yours
        $this->email->subject($subject);
        $this->email->message($this->message($headline, $text, $verify_link, $applied_text));
        if ($this->email->send()) {
            return TRUE;
        } else {
            echo $this->email->print_debugger();
        }
    }

    //Email Template for different Purpose
    /**
     * @uses    :   Email Template for different Purpose
     * @access  :   Public
     * @return  :   boolean
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-07-23
     */
    function message($headline, $text, $verify_link = null, $applied_text = null) {

        $message = ' 
        
        <head>
            <title></title>
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
            <style type="text/css">
                #outlook a { padding: 0; }
                .ReadMsgBody { width: 100%; }
                .ExternalClass { width: 100%; }
                .ExternalClass * { line-height:100%; }
                body { margin: 0; padding: 0; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
                table, td { border-collapse:collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
                img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }
                p { display: block; margin: 13px 0; }
            </style>
            <style type="text/css">
                @media only screen and (max-width:480px) {
                    @-ms-viewport { width:320px; }
                    @viewport { width:320px; }
                }
            </style>
            <link href="https://fonts.googleapis.com/css?family=Ubuntu:300,400,500,700" rel="stylesheet" type="text/css">
            <style type="text/css">

                @import url(https://fonts.googleapis.com/css?family=Ubuntu:300,400,500,700);

            </style>
            <style type="text/css">
                @media only screen and (min-width:480px) {
                    .mj-column-per-100, * [aria-labelledby="mj-column-per-100"] { width:100%!important; }
                }
            </style>
        </head>

        <body style="background: #F9F9F9; padding-top:40px;">
        <div style="background-color:#F9F9F9;">
        <style type="text/css">
            html, body, * {
                -webkit-text-size-adjust: none;
                text-size-adjust: none;
            }
            a {
                color:#1EB0F4;
                text-decoration:none;
            }
            a:hover {
                text-decoration:underline;
            }
        </style>
        
        <div style="margin:0px auto;max-width:640px;background:transparent; min-height: 20px;"></div>
        
            <div style="max-width:640px;margin:0 auto;box-shadow:0px 1px 5px rgba(0,0,0,0.1);border-radius:4px;overflow:hidden;">
                <div style="margin:0px auto;max-width:640px;background:#ffffff;">
                    <div style="margin:0px auto;max-width:640px;background:transparent; min-height: 20px;"></div>
                    <div style="cursor:auto;color:#00A3AD;font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;font-size:36px;font-weight:600;line-height:36px;text-align:center; padding-top:20px;">' . $headline . '</div>
                    
                        <table role="presentation" cellpadding="0" cellspacing="0" style="font-size:0px;width:100%;background:#ffffff;" align="center" border="0">
                            <tbody>
                                <tr>
                                    <td style="text-align:center;vertical-align:top;direction:ltr;font-size:0px;padding:40px 70px;">
                                        <div aria-labelledby="mj-column-per-100" class="mj-column-per-100 outlook-group-fix" style="vertical-align:top;display:inline-block;direction:ltr;font-size:13px;text-align:left;width:100%;">
                                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                                <tbody>
                                                    <tr>
                                                        <td style="word-break:break-word;font-size:0px;padding:0px 0px 20px;" align="left">
                                                            <div style="cursor:auto;color:#737F8D;font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;font-size:16px;line-height:24px;text-align:left;">
                                                                <p align="center">
                                                                    <img src="baajna.com.bd/asset/images/logo.png" title="Baajna" width="80" style="height: 80px;">
                                                                </p>
                                                                <p> ' . $text . ' </p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="word-break:break-word;font-size:0px;padding:10px 25px;" align="center">
                                                            <table role="presentation" cellpadding="0" cellspacing="0" style="border-collapse:separate;" align="center" border="0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="border:none;border-radius:3px;color:white;cursor:auto;padding:15px 19px;" align="center" valign="middle" bgcolor="#7289DA">
                                                                            <a href="' . $verify_link . '" style="text-decoration:none;line-height:100%;background:#7289DA;color:white;font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:15px;font-weight:normal;text-transform:none;margin:0px;" target="_blank">
                                                                                ' . $applied_text . '
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div style="margin:0px auto;max-width:640px;background:transparent;">
                    <table role="presentation" cellpadding="0" cellspacing="0" style="font-size:0px;width:100%;background:transparent;" align="center" border="0">
                        <tbody>
                            <tr>
                                <td style="text-align:center;vertical-align:top;direction:ltr;font-size:0px;padding:20px 0px;">
                                    <div aria-labelledby="mj-column-per-100" class="mj-column-per-100 outlook-group-fix" style="vertical-align:top;display:inline-block;direction:ltr;font-size:13px;text-align:left;width:100%;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                            <tbody>
                                                <tr>
                                                    <td style="word-break:break-word;font-size:0px;padding:0px;" align="center">
                                                        <div style="cursor:auto;color:#99AAB5;font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;font-size:12px;line-height:24px;text-align:center;">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="word-break:break-word;font-size:0px;padding:0px;" align="center">
                                                        <div style="cursor:auto;color:#99AAB5;font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;font-size:12px;line-height:24px;text-align:center;">
                                                            &copy;' . date('Y') . '&nbsp;Baajna
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </body>';
        return $message;
    }

    //Action to Add subscription
    /**
     * @uses    :   To Add subscription
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-03-12
     */
    function subscription_post() {

        $user_id = $this->post('user_id');
        $amount = $this->post('amount');
        $subscription_plan = $this->post('subscription_plan');
        $callback_message = array();

        if (!empty($user_id) && !empty($subscription_plan)) {
            $is_already_subscribed = $this->App_model_v2->simple_read('subscription', (array('user_id' => $user_id)), 'id,user_id,status,subscription_plan,subscription_date');
            if (empty($is_already_subscribed)) {
                $data['user_id'] = $user_id;
                $data['subscription_plan'] = $subscription_plan;
                if ($subscription_plan == 1) {
                    $data['payment_store'] = 0;
                }
                $data['subscription_date'] = $this->get_current_date_or_sync_time(1);
                $data['status'] = 1;
                if ($this->App_model_v2->add_subscription($data)) {
                    $subcribed_id = $this->App_model_v2->simple_read('subscription', (array('user_id' => $user_id)), 'id');
                    if (isset($subcribed_id->id)) {
                        $details_data['subscription_id'] = $subcribed_id->id;
                        $details_data['subscription_plan'] = $subscription_plan;
                        $details_data['amount'] = $amount;
                        $details_data['start_date'] = $this->get_current_date_or_sync_time(1);
                        $details_data['end_date'] = date('Y-m-d', strtotime($details_data['start_date'] . ' + 30 days'));

                        if ($subscription_plan == 1) {
                            $details_data['payment_store'] = 0;
                            $details_data['end_date'] = date('Y-m-d', strtotime($details_data['start_date'] . ' + 30 days'));
                        }
                        if ($this->App_model_v2->add_subscription_details($details_data)) {
                            $callback_message['status'] = 1;
                            $callback_message['message'] = 'Successfully Subscribed';
                            $callback_message['token'] = sha1(uniqid());
                        }
                    }
                }
            } elseif (!empty($is_already_subscribed)) {
                $subscription_status = $this->App_model_v2->simple_read('subscription', (array('user_id' => $user_id)), 'id,user_id,status,subscription_plan');
                if (isset($subscription_status->status) && ($subscription_status->status == 0)) {
                    $update_data['subscription_plan'] = $subscription_plan;
                    $update_data['subscription_date'] = $this->get_current_date_or_sync_time(1);
                    $update_data['status'] = 1;
                    $update_subscription = $this->App_model_v2->add_subscription(null, $update_data, $user_id);
                    if ($update_subscription) {
                        $subcribed_id = $this->App_model_v2->simple_read('subscription', (array('user_id' => $user_id)), 'id,subscription_plan');
                        if (isset($subcribed_id->id)) {
                            $details_data['subscription_id'] = $subcribed_id->id;
                            $details_data['subscription_plan'] = $subcribed_id->subscription_plan;
                            $details_data['amount'] = $amount;
                            $details_data['start_date'] = $this->get_current_date_or_sync_time(1);
                            $details_data['end_date'] = date('Y-m-d', strtotime($details_data['start_date'] . ' + 30 days'));

                            if ($subcribed_id->subscription_plan == 1) {
                                $details_data['payment_store'] = 0;
                                $details_data['end_date'] = date('Y-m-d', strtotime($details_data['start_date'] . ' + 30 days'));
                            }
                            if ($this->App_model_v2->add_subscription_details($details_data)) {
                                $callback_message['status'] = 1;
                                $callback_message['message'] = 'Successfully Subscribed';
                                $callback_message['token'] = sha1(uniqid());
                            }
                        }
                    }
                } elseif (isset($subscription_status->status) && ($subscription_status->status == 1)) {
                    $callback_message['status'] = 3;
                    $callback_message['message'] = 'You are a subscribed User and Your Subscription Plan is active';
                }
            }
        } else {
            $callback_message['status'] = 4;
            $callback_message['message'] = 'Invalid Param';
        }
        $this->response($callback_message);
    }

    //Action to Check user is subscribed or Subscription plan is over or not 
    /**
     * @uses    :   To Check user is subscribed or Subscription plan is over or not 
     * @access  :   Public
     * @return  :   void
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-03-12
     */
    function subscription_status() {

        $user_id = $this->post('user_id');
        $is_subscription_valid = $this->post('is_subscription_valid');
        $callback_message = array();
        if (!empty($user_id) && !empty($is_subscription_valid)) {

            $is_subscribed = $this->App_model_v2->simple_read('subscription', (array('user_id' => $user_id)), 'id');
            if (!empty($is_subscribed)) {
                $today_date = $this->get_current_date_or_sync_time(1);
                $valid_subscription = $this->App_model_v2->simple_read('subscription_details', (array('subscription_id' => $is_subscribed->id)), 'id,end_date');
                if (!empty($valid_subscription)) {
                    if (strtotime($today_date) <= strtotime($valid_subscription->end_date)) {
                        $callback_message['status'] = 1; // 1 means Subscription Plan is active
                        $callback_message['message'] = 'You are a subscribed User and Your Subscription Plan is active till ' . date("M jS, Y", strtotime($valid_subscription->end_date)) . '';
                    } else {
                        $callback_message['status'] = 3; // 3 means Subscription Plan is Over
                        $callback_message['message'] = 'You Subscription Plan over in ' . date("M jS, Y", strtotime($valid_subscription->end_date)) . '';
                    }
                } else {
                    $callback_message['status'] = 0;
                    $callback_message['message'] = 'Subscription Details not found';
                }
            } else {
                $callback_message['status'] = 0; // 0 means not suscribed User
                $callback_message['message'] = 'You are not a Subscribed User';
            }
        } else {
            $callback_message['status'] = 4;
            $callback_message['message'] = 'Invalid Param';
        }
        $this->response($callback_message);
    }

    //Action to Generate Data for Baajna Home Page
    /**
     * @uses    :   To Generate Data for Baajna Home Page
     * @access  :   Public
     * @return  :   array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-19
     */
    function download_post() {

        $user_id = $this->post('user_id');
        $song_id = $this->post('song_id');
        $download_from = $this->post('download_from');
        $callback_message['status'] = 0;
        if (!empty($user_id) && !empty($song_id)) {
            $song_details = $this->App_model_v2->simple_read('song_list', (array('id' => $song_id)), 'id, encrypt_file');
            if (!empty($song_details)) {

                $download_data = array(
                    'song_id' => $song_id,
                    'user_id' => $user_id,
                    'download_from' => $download_from,
                    'mod_time' => $this->get_current_date_or_sync_time($param = 0)
                );

                $get_stream_history = $this->App_model_v2->simple_read('song_stream_history', (array('song_id' => $song_id)), '*');
                $type = 0;
                if (!empty($get_stream_history)) {
                    $type = 1;
                    $stream_history = array(
                        'song_id' => $song_id,
                        'no_of_download' => $get_stream_history->no_of_download + 1,
                        'total_stream' => $get_stream_history->total_stream + 1,
                        'mod_time' => $this->get_current_date_or_sync_time($param = 0)
                    );
                } else {
                    $stream_history = array(
                        'song_id' => $song_id,
                        'no_of_download' => 1,
                        'total_stream' => 1,
                        'mod_time' => $this->get_current_date_or_sync_time($param = 0)
                    );
                }

                $insert_download_data = $this->App_model_v2->insert_listen_or_download_history($download_data, $table = "download_history", $stream_history, $type);

                $download_mp3 = base_url() . 'uploads/downloads/' . $song_details->encrypt_file;
                $callback_message['status'] = 1;
                $callback_message['song'] = $download_mp3;
            }
        } else {
            $callback_message['status'] = 4;
            $callback_message['message'] = 'Invalid Param';
        }
        $this->response($callback_message);
    }

    function listen_post() {

        $user_id = $this->post('user_id');
        $song_id = $this->post('song_id');
        $download_from = $this->post('listen_from');
        $callback_message['status'] = 0;
        if (!empty($user_id) && !empty($song_id)) {
            $song_details = $this->App_model_v2->simple_read('song_list', (array('id' => $song_id)), 'id');
            if (!empty($song_details)) {

                $listen_data = array(
                    'song_id' => $song_id,
                    'user_id' => $user_id,
                    'listen_from' => $download_from,
                    'mod_time' => $this->get_current_date_or_sync_time($param = 0)
                );

                $get_stream_history = $this->App_model_v2->simple_read('song_stream_history', (array('song_id' => $song_id)), '*');
                $type = 0;
                if (!empty($get_stream_history)) {
                    $type = 1;
                    $stream_history = array(
                        'song_id' => $song_id,
                        'no_of_listen' => $get_stream_history->no_of_listen + 1,
                        'total_stream' => $get_stream_history->total_stream + 1,
                        'mod_time' => $this->get_current_date_or_sync_time($param = 0)
                    );
                } else {
                    $stream_history = array(
                        'song_id' => $song_id,
                        'no_of_listen' => 1,
                        'total_stream' => 1,
                        'mod_time' => $this->get_current_date_or_sync_time($param = 0)
                    );
                }

                $insert_listen_data = $this->App_model_v2->insert_listen_or_download_history($listen_data, $table = "listen_history", $stream_history, $type);

                if ($insert_listen_data) {
                    $callback_message['status'] = 1;
                    $callback_message['message'] = "Listen History Inserted Successfully";
                }
            }
        } else {
            $callback_message['status'] = 4;
            $callback_message['message'] = 'Invalid Param';
        }
        $this->response($callback_message);
    }

    //Action to Generate Data for Baajna Home Page
    /**
     * @uses    :   To Generate Data for Baajna Home Page
     * @access  :   Public
     * @return  :   array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-19
     */
    function baajna_home_post() {

        $sync_time = $this->post('sync_time');
        $home_data = array();
        $home_data['status'] = 0;
        $trending_song_list = "";
        $top_artist_list = "";
        $new_release_album = "";
        $genre_list = "";
        $trending_song_list = $this->App_model_v2->get_new_and_trending_song_list($sync_time);
        $top_artist_list = $this->App_model_v2->get_list_data($type = "TAR", $limit = 10, $offset = null, $sync_time);
        $new_release_album = $this->App_model_v2->get_list_data($type = "NRA", $limit = 10, $offset = null, $sync_time);
        $genre_list = $this->App_model_v2->get_list_data($type = "G", $limit = null, $offset = null, $sync_time);

        if (!empty($trending_song_list) || !empty($top_artist_list) || !empty($new_release_album) || !empty($genre_list)) {
            $home_data['status'] = 1;
        }
        $home_data['new_and_trending_song'] = $trending_song_list;
        $home_data['top_artist_list'] = $top_artist_list;
        $home_data['new_release_album'] = $new_release_album;
        $home_data['genre_list'] = $genre_list;
        $home_data['last_sync_time'] = $this->get_current_date_or_sync_time($param = 0);
        $this->response($home_data);
    }

    //Action to Generate artist id wise top songs or top album or both list
    /**
     * @uses    :   To Generate artist id wise top songs or top album or both list
     * @access  :   Public
     * @return  :   array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-19
     */
    function artist_id_wise_top_song_or_album_or_both_list_post() {

        $artist_id = $this->post('artist_id');
        $type = $this->post('type');  // [-1 means both list] [1 means top song list] [2 means top album list]
        $limit = $this->post('limit');
        $sync_time = $this->post('sync_time');
        $callback_message = array();
        $callback_message['status'] = 0;

        if (!empty($artist_id) && !empty($type)) {

            if ($type == -1) {
                $post_limit = !empty($limit) ? $limit : 10;
                $artist_id_wise_top_song_list = $this->App_model_v2->get_artist_id_wise_top_song_list($artist_id, $post_limit, $sync_time);
                $artist_id_wise_top_album_list = $this->App_model_v2->get_artist_id_wise_top_album_list($artist_id, $limit = 4, $sync_time);
                if (!empty($artist_id_wise_top_song_list)) {
                    $callback_message['status'] = 1;
                    $callback_message['artist_id_wise_top_song_list'] = $artist_id_wise_top_song_list;
                }
                if (!empty($artist_id_wise_top_album_list)) {
                    $callback_message['status'] = 1;
                    $callback_message['artist_id_wise_top_album_list'] = $artist_id_wise_top_album_list;
                }
            }

            if ($type == 1) {
                $artist_id_wise_top_song_list = $this->App_model_v2->get_artist_id_wise_top_song_list($artist_id, $limit, $sync_time);
                if (!empty($artist_id_wise_top_song_list)) {
                    $callback_message['status'] = 1;
                    $callback_message['artist_id_wise_top_song_list'] = $artist_id_wise_top_song_list;
                }
            }

            if ($type == 2) {
                $artist_id_wise_top_album_list = $this->App_model_v2->get_artist_id_wise_top_album_list($artist_id, $limit, $sync_time);
                if (!empty($artist_id_wise_top_album_list)) {
                    $callback_message['status'] = 1;
                    $callback_message['artist_id_wise_top_album_list'] = $artist_id_wise_top_album_list;
                }
            }
            $callback_message['last_sync_time'] = $this->get_current_date_or_sync_time($param = 0);
        } else {
            $callback_message['status'] = 4;
            $callback_message['message'] = "Invalid Parameter";
        }
        $this->response($callback_message);
    }

    //Action to Get album list with all song Information purpose wise
    /**
     * @uses    :   Get album list with all song Information purpose wise
     * @access  :   Public
     * @return  :   array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-23
     */
    function album_list_with_song_info_post() {

        $limit = $this->post('limit');
        $offset = !empty($this->post('offset')) ? $this->post('offset') : 0;
        $album_type = $this->post('album_type'); // 1 defines normal album // 2 defines virtual album
        $is_new_release = $this->post('is_new_release'); // any value in is_new_release means only new release album
        $sync_time = $this->post('sync_time');
        $callback_message = array();
        $callback_message['status'] = 0;
        $album_with_song_info = $this->App_model_v2->get_album_list_with_song_info($limit, $offset, $album_type, $is_new_release, $sync_time);
        if (!empty($album_with_song_info)) {
            if (!empty($is_new_release)) {
                $callback_message['purpose'] = "new_release_album";
            }
            $callback_message['status'] = 1;
            $callback_message['album_list_with_song_info'] = $album_with_song_info;
        }
        $this->response($callback_message);
    }

    //Action to Get Song List By Album id OR Artist id OR Genre Id Wise
    /**
     * @uses    :   Get Song List By Album id OR Artist id OR Genre Id Wise
     * @access  :   Public
     * @return  :   array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-30
     */
    function purpose_wise_song_list_post() {

        $artist_id = $this->post('artist_id');
        // 1 defines artist id wise only song list only 
        // 2 defines artist id wise album list with song info   
        //  3 defines artist id wise only album data
        $artist_data_type = $this->post('artist_data_type');
        $album_id = $this->post('album_id');
        $genre_id = $this->post('genre_id');
        $sub_genre_id = $this->post('sub_genre_id');
        $limit = $this->post('limit');
        $post_offset = $this->post('offset');
        $sync_time = $this->post('sync_time');
        $offset = !empty($post_offset) ? $post_offset : 0;
        $callback_message['status'] = 0;

        if (!empty($artist_id) && !empty($artist_data_type)) {

            if ($artist_data_type == 1) {
                $artist_id_wise_song_list = $this->App_model_v2->get_artist_id_wise_song_list($artist_id, $limit, $offset, $sync_time);
                if (!empty($artist_id_wise_song_list)) {
                    $callback_message['status'] = 1;
                    $callback_message['artist_id_wise_song_list'] = $artist_id_wise_song_list;
                }
            }

            if ($artist_data_type == 2) {
                $artist_id_wise_album_list_with_song_info = $this->App_model_v2->get_artist_id_wise_album_list_with_song_info($artist_id, $limit, $offset, $sync_time);
                if (!empty($artist_id_wise_album_list_with_song_info)) {
                    $callback_message['status'] = 1;
                    $callback_message['artist_id_wise_album_list_with_song_info'] = $artist_id_wise_album_list_with_song_info;
                }
            }

            if ($artist_data_type == 3) {
                $artist_id_wise_only_album_list = $this->App_model_v2->get_artist_id_wise_only_album_list($artist_id, $limit, $offset, $sync_time);
                if (!empty($artist_id_wise_only_album_list)) {
                    $callback_message['status'] = 1;
                    $callback_message['artist_id_wise_only_album_list'] = $artist_id_wise_only_album_list;
                }
            }
        }

        if (!empty($album_id)) {
            $album_id_wise_song_list = $this->App_model_v2->get_album_id_wise_song_list($album_id, $limit, $offset, $sync_time);
            if (!empty($album_id_wise_song_list)) {
                $callback_message['status'] = 1;
                $callback_message['album_id_wise_song_list'] = $album_id_wise_song_list;
            }
        }
        if (!empty($genre_id)) {
            $genre_id_wise_song_list = $this->App_model_v2->get_genre_id_wise_song_list($genre_id, $limit, $offset, $sync_time);
            if (!empty($genre_id_wise_song_list)) {
                $callback_message['status'] = 1;
                $callback_message['genre_id_wise_song_list'] = $genre_id_wise_song_list;
            }
        }
        if (!empty($sub_genre_id)) {
            $sub_genre_id_wise_song_list = $this->App_model_v2->get_sub_genre_id_wise_song_list($sub_genre_id, $limit, $offset, $sync_time);
            if (!empty($sub_genre_id_wise_song_list)) {
                $callback_message['status'] = 1;
                $callback_message['sub_genre_id_wise_song_list'] = $sub_genre_id_wise_song_list;
            }
        }
        if ($callback_message['status'] == 1) {
            $callback_message['last_sync_time'] = $this->get_current_date_or_sync_time($param = 0);
        }
        $this->response($callback_message);
    }

    //Action to get Different data as list
    /**
     * @uses    :   Get Different data as list such as (album, artist, song, genre, new_release_album)
     * @access  :   Public
     * @return  :   array()
     * @param   :   void
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-05-30
     */
    function list_data_post() {
        $list_type = $this->post('type');
        $genre_id = $this->post('genre_id');
        $limit = $this->post('limit');
        $offset = $this->post('offset');
        $sync_time = $this->post('sync_time');
        $callback_message['status'] = 0;
        if (!empty($list_type)) {
            if (($list_type == "A") || ($list_type == "AR") || ($list_type == "S") || ($list_type == "G") || ($list_type == "SUBG") || ($list_type == "NRA") || ($list_type == "TAR")) {
                $result = $this->App_model_v2->get_list_data($list_type, $limit, $offset, $sync_time, $genre_id);
                if (!empty($result)) {
                    $callback_message['status'] = 1;
                    $callback_message['list_data'] = $result;
                    $callback_message['last_sync_time'] = $this->get_current_date_or_sync_time($param = 0);
                }
            } else {
                $callback_message['status'] = 4;
                $callback_message['message'] = "Invalid Parameter";
            }
        }
        $this->response($callback_message);
    }

}
