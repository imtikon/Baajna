<?php
/**
 * File Handaling helper
 *
 * @package		Baajna
 * @Purpose             To handle file (mp3 file, image)
 * @author		Md. Rokibul Hasan
 * @Date                2017-08-07	 
 */
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

    //Action to Upload MP3 File
    /**
     * @uses    :   To Upload MP3 File
     * @access  :   Public
     * @return  :   void
     * @param   :   $imgName
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-08-07
     */

    function upload_mp3($mp3_file)
    {
        $CI = & get_instance();
        
        $config['upload_path'] = MP3_UPLOAD_PATH;
        $config['allowed_types'] = '*';
        $config['remove_spaces'] = TRUE;
        $config['encrypt_name'] = TRUE;
        
        $CI->load->library('upload', $config);
        $CI->upload->initialize($config);
        
        if ($CI->upload->do_upload('file_name')) {
            $upload_data = $CI->upload->data();
            return $mp3 = $upload_data['file_name'];
        }else{
            return FALSE;
        }
    }
    
    
    //Action to Upload MP3 File
    /**
     * @uses    :   To Upload MP3 File
     * @access  :   Public
     * @return  :   void
     * @param   :   $imgName
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-08-07
     */

    function upload_encrypted_mp3($encrypted_mp3_file)
    {
        $CI = & get_instance();
        
        $config['upload_path'] = ENCRYPTED_MP3_UPLOAD_PATH;
        $config['allowed_types'] = '*';
        $config['remove_spaces'] = TRUE;
        $config['encrypt_name'] = TRUE;
        
        $CI->load->library('upload', $config);
        $CI->upload->initialize($config);
        
        if ($CI->upload->do_upload('encrypt_file')) {
            $upload_data = $CI->upload->data();
            return $encrypted_mp3 = $upload_data['file_name'];
        }else{
            return FALSE;
        }
    }




    //Action to Upload Image
    /**
     * @uses    :   To Upload Image
     * @access  :   Public
     * @return  :   void
     * @param   :   $imgName
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-08-07
     */

     function upload_image($upload_image)
     {
        $CI = & get_instance();
        
        $config['upload_path'] = IMAGE_UPLOAD_PATH;
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['remove_spaces'] = TRUE;
        $config['encrypt_name'] = TRUE;
        $CI->load->library('upload', $config);
        $CI->upload->initialize($config);
        
        if ($CI->upload->do_upload('cover_image')) {
            $upload_data = $CI->upload->data();
            return $image = $upload_data['file_name'];
        }else{
            return FALSE;
        }
     }

     

    //Action to Resize Image
    /**
     * @uses    :   To Resize Image
     * @access  :   Public
     * @return  :   void
     * @param   :   $imgName
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-08-07
     */
    function resize_image($imgName) {

        $CI = & get_instance();
        $CI->load->library('image_lib'); // load library 

        $config2['image_library'] = 'gd2';
        $config2['source_image'] = IMAGE_UPLOAD_PATH . $imgName;
        $config2['new_image'] = IMAGE_UPLOAD_PATH . 'thumbs/' . $imgName;
        $config2['maintain_ratio'] = TRUE;
        $config2['width'] = 100;
        $config2['height'] = 100;
        $CI->image_lib->initialize($config2);
        $CI->image_lib->resize();
        $CI->image_lib->clear();

        $config2['image_library'] = 'gd2';
        $config2['source_image'] = IMAGE_UPLOAD_PATH . $imgName;
        $config2['new_image'] = IMAGE_UPLOAD_PATH . 'size_200_200/' . $imgName;
        $config2['maintain_ratio'] = TRUE;
        $config2['width'] = 200;
        $config2['height'] = 200;
        $CI->image_lib->initialize($config2);
        $CI->image_lib->resize();
        $CI->image_lib->clear();

        $config2['image_library'] = 'gd2';
        $config2['source_image'] = IMAGE_UPLOAD_PATH . $imgName;
        $config2['new_image'] = IMAGE_UPLOAD_PATH . 'android/' . $imgName;
        $config2['maintain_ratio'] = TRUE;
        $config2['width'] = 500;
        $config2['height'] = 500;
        $CI->image_lib->initialize($config2);
        $CI->image_lib->resize();
        $CI->image_lib->clear();

        $config2['image_library'] = 'gd2';
        $config2['source_image'] = IMAGE_UPLOAD_PATH . $imgName;
        $config2['new_image'] = IMAGE_UPLOAD_PATH . 'iphone/' . $imgName;
        $config2['maintain_ratio'] = TRUE;
        $config2['width'] = 650;
        $config2['height'] = 650;
        $CI->image_lib->initialize($config2);
        $CI->image_lib->resize();
        $CI->image_lib->clear();
    }
    
    
    //Action to Unlink Image
    /**
     * @uses    :   To Unlink Image on update or delete
     * @access  :   Public
     * @return  :   void
     * @param   :   $image
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-08-07
     */
    function unlink_image($image)
    {
          
        $cover_img = IMAGE_UPLOAD_PATH . $image;
        if (is_file($cover_img)) {
            unlink($cover_img);
        }
        $android_img = IMAGE_UPLOAD_PATH . 'android/' . $image;
        if (is_file($android_img)) {
            unlink($android_img);
        }
        $iphone_img = IMAGE_UPLOAD_PATH . 'iphone/' . $image;
        if (is_file($iphone_img)) {
            unlink($iphone_img);
        }

        $size_200_200 = IMAGE_UPLOAD_PATH . 'size_200_200/' . $image;
        if (is_file($size_200_200)) {
            unlink($size_200_200);
        }

        $thumb_img = IMAGE_UPLOAD_PATH . 'thumbs/' . $image;
        if (is_file($thumb_img)) {
            unlink($thumb_img);
        }
        
    }
    
    
    //Action to Unlink Audio
    /**
     * @uses    :   To Unlink Audio on update or delete
     * @access  :   Public
     * @return  :   void
     * @param   :   $image
     * @author  :   Md. Rokibul Hasan
     * @Date    :   2017-08-07
     */
    function unlink_mp3($file, $action = null)
    {
        if(!empty($file))
        {
            $mp3_file = MP3_UPLOAD_PATH . $file;
            if (is_file($mp3_file)) {
                unlink($mp3_file);
            }
        }
        
        if(!empty($file) && $action == 1)
        {
            $encrypted_mp3_file = ENCRYPTED_MP3_UPLOAD_PATH . $file;
            if (is_file($encrypted_mp3_file)) {
                unlink($encrypted_mp3_file);
            }
        }
          
    }
