<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 * CodeIgniter
 *
 * An open source application development framework for PHP 5.1.6 or newer
 *
 * @package     CodeIgniter
 * @author      ExpressionEngine Dev Team
 * @copyright   Copyright (c) 2008 - 2011, EllisLab, Inc.
 * @license     http://codeigniter.com/user_guide/license.html
 * @link        http://codeigniter.com
 * @since       Version 1.0
 * @filesource
 */
// ------------------------------------------------------------------------

/**
 * Pagination Class
 *
 * @package     CodeIgniter
 * @subpackage  Libraries
 * @category    Pagination
 * @author      ExpressionEngine Dev Team
 * @link        http://codeigniter.com/user_guide/libraries/pagination.html
 */

/**
 * Pagination Class Bootstrap Integration
 *
 * @package     CodeIgniter-Bootstrap
 * @subpackage  Libraries
 * @category    Pagination-Bootstrap
 * @copyright   Copyright (c) 2013, Draco-003.com
 * @author      draco003
 * @link        http://draco-003.com/blog/
 */
class MY_Pagination extends CI_Pagination {

    // declare the disabled class open tags from bootstrap
    var $prev_tag_open_disabled = '<li class="previous disabled">';
    var $next_tag_open_disabled = '<li class="next disabled">';

    /**
     * Constructor
     *
     * @access  public
     * @param   array   initialization parameters
     */
    public function __construct() {
        parent::__construct();
        // bootstrap pagination styling
//        $config_style['full_tag_open'] = '<div class="box-footer clearfix"><ul class="pagination pagination-md no-margin pull-right">';
//        $config_style['full_tag_close'] = '</ul></div>';
        $config_style['full_tag_open'] = '<ul class="pagination pagination-md no-margin pull-right">';
        $config_style['full_tag_close'] = '</ul>';
        $config_style['first_tag_open'] = '<li>';
        $config_style['first_tag_close'] = '</li>';
        $config_style['last_tag_open'] = '<li>';
        $config_style['last_tag_close'] = '</li>';
        $config_style['prev_link'] = 'Previous';
        $config_style['prev_tag_open'] = '<li class="previous">';
        $config_style['prev_tag_close'] = '</li>';
        $config_style['next_link'] = 'Next';
        $config_style['next_tag_open'] = '<li>';
        $config_style['next_tag_close'] = '</li>';
        $config_style['num_tag_open'] = '<li>';
        $config_style['num_tag_close'] = '</li>';
        $config_style['cur_tag_open'] = '<li class="active"><a href="#">';
        $config_style['cur_tag_close'] = '</li>';
        // init these vars
        $this->initialize($config_style);
    }

}

// END Pagination Class
 
/* End of file MY_Pagination.php */
/* Location: ./application/libraries/MY_Pagination.php */