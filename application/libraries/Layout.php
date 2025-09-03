<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Layout library extension Class.
 * @pupose	    Extends Layout library
 * 		
 * @filesource   \app\libraries\layout.php	
 * @package      mobioapp 
 * @subpackage   mobioapp.controller.auths
 * @version      $Revision: 1 $
 * @author       $Author: Sheikh Imtiaz Hossain $	
 * @lastmodified $Date: 2013-06-12 $	 	
 * @source  	http://www.scottnelle.com/41/extending-codeigniters-validation-library/ , http://net.tutsplus.com/tutorials/php/6-codeigniter-hacks-for-the-masters/
 */
class Layout {

    var $obj;
    var $layout;
    var $app_layout_path = 'layouts/';
    var $content_var = 'content_for_layout';

    function __construct($layout = "default") {
        $this->obj = & get_instance();
        $this->layout = $layout;
    }

    function setLayout($layout) {
        $this->layout = $layout;
    }

    function view($view, $data = null, $return = false) {
        $loadedData = array();
        $loadedData[$this->content_var] = $this->obj->load->view($view, $data, true);

        if ($return) {
            $output = $this->obj->load->view($this->app_layout_path . $this->layout, $loadedData, true);
            return $output;
        } else {
            $this->obj->load->view($this->app_layout_path . $this->layout, $loadedData, false);
        }
    }

}
