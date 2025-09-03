<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/*
  |--------------------------------------------------------------------------
  | Display Debug backtrace
  |--------------------------------------------------------------------------
  |
  | If set to TRUE, a backtrace will be displayed along with php errors. If
  | error_reporting is disabled, the backtrace will not display, regardless
  | of this setting
  |
 */
defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);

/*
  |--------------------------------------------------------------------------
  | File and Directory Modes
  |--------------------------------------------------------------------------
  |
  | These prefs are used when checking and setting modes when working
  | with the file system.  The defaults are fine on servers with proper
  | security, but you may wish (or even need) to change the values in
  | certain environments (Apache running a separate process for each
  | user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
  | always be used to set the mode correctly.
  |
 */
defined('FILE_READ_MODE') OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE') OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE') OR define('DIR_WRITE_MODE', 0755);

/*
  |--------------------------------------------------------------------------
  | File Stream Modes
  |--------------------------------------------------------------------------
  |
  | These modes are used when working with fopen()/popen()
  |
 */
defined('FOPEN_READ') OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE') OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE') OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE') OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE') OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE') OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT') OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT') OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
  |--------------------------------------------------------------------------
  | Exit Status Codes
  |--------------------------------------------------------------------------
  |
  | Used to indicate the conditions under which the script is exit()ing.
  | While there is no universal standard for error codes, there are some
  | broad conventions.  Three such conventions are mentioned below, for
  | those who wish to make use of them.  The CodeIgniter defaults were
  | chosen for the least overlap with these conventions, while still
  | leaving room for others to be defined in future versions and user
  | applications.
  |
  | The three main conventions used for determining exit status codes
  | are as follows:
  |
  |    Standard C/C++ Library (stdlibc):
  |       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
  |       (This link also contains other GNU-specific conventions)
  |    BSD sysexits.h:
  |       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
  |    Bash scripting:
  |       http://tldp.org/LDP/abs/html/exitcodes.html
  |
 */
defined('EXIT_SUCCESS') OR define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR') OR define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG') OR define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE') OR define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS') OR define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') OR define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT') OR define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE') OR define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN') OR define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX') OR define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code

if (isset($_SERVER['REMOTE_ADDR'])) {
    //If not from command line
    if (isset($_SERVER['REQUEST_URI'])) {
        $path = $_SERVER['REQUEST_URI'];
        $url_segment = explode("/", $path);
        $app = isset($url_segment[3]) ? $url_segment[3] : "";
        $version = isset($url_segment[4]) ? $url_segment[4] : "";
    }
}
define('APP', $app);
define('VERSION', $version);
// Define Ajax Request
define('IS_AJAX', isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest');

define('PROFILER', FALSE);
define('ROW_PER_PAGE', 10);

define('PROJECT_URL', 'http://localhost/baajna/');

/* * ******************START  Define Css Path *********************** */
$css_path = PROJECT_URL . "asset/css/";
define('CSS_PATH', $css_path);
/* * ******************END  Define Css Path *********************** */


/* * ******************Start  Define JAVASCRIPT Path ********************* */

$js_path = PROJECT_URL . "asset/js/";
define('JS_PATH', $js_path);

/* * ******************END  Define JAVASCRIPT Path *********************** */

$asset_path = PROJECT_URL . "asset/images/";
define('ASSET_PATH', $asset_path);

/* * ******************Start  Define CUSTOM MESSAGE ********************* */

$path = $_SERVER['REQUEST_URI'];
$url_segment = explode("/", $path);
$folder = isset($url_segment[3]) ? $url_segment[3] : "";
if ($folder == "Royalty_holder") {
    $folder = "Artist";
}
$mp3_path = './uploads/song_file/';
$encrypted_mp3_path = './uploads/downloads/';
$upload_path = './uploads/cover_images/' . strtolower($folder) . '/';
$get_image_path = 'uploads/cover_images/' . strtolower($folder) . '/';
$song_image_path = 'uploads/cover_images/song';
$get_mp3 = 'uploads/song_file/';

$breadcumb_1 = isset($url_segment[1]) ? $url_segment[1] : "";
$breadcumb_3 = isset($url_segment[3]) ? $url_segment[3] : "";

$breadcumb_4 = isset($url_segment[4]) ? $url_segment[4] : "";

define('BREADCUMB_1', $breadcumb_1);
define('BREADCUMB_3', $breadcumb_3);
define('BREADCUMB_4', $breadcumb_4);

define('GET_IMAGE_PATH', $get_image_path);
define('GET_MP3', $get_mp3);
define('SONG_IMAGE_PATH', $song_image_path);
define('IMAGE_UPLOAD_PATH', $upload_path);
define('MP3_UPLOAD_PATH', $mp3_path);
define('ENCRYPTED_MP3_UPLOAD_PATH', $encrypted_mp3_path);
define('WELCOME_MESSAGE', 'Welcome To Baajna');
define('ADD_MESSAGE', 'Data has been added successfully');
define('EDIT_MESSAGE', 'Data has been updated successfully');
define('DELETE_MESSAGE', 'Data has been deleted successfully');
define('DELETE_CONFIRMATION_MESSAGE', 'Are you sure want to delete this data?');
define('ACTIVE_CONFIRMATION_MESSAGE', 'Are you sure want to activate this data?');
define('INACTIVE_CONFIRMATION_MESSAGE', 'Are you sure want to inactivate this data?');
define('DEPENDENT_DATA_FOUND', 'Sorry! Information can\'t be deleted. Dependent data found.');
define('ACTIVE_MESSAGE', 'Data has been Activated successfully');
define('INACTIVE_MESSAGE', 'Data has been Inactivated successfully');
define('ERROR_MESSAGE', 'Sorry ! Something Went Wrong');

/********************END   Define CUSTOM MESSAGE ************************/



/* End of file constants.php */
/* Location: ./application/config/constants.php */