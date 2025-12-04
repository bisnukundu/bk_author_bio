<?php
/**
 * Plugin Name: Bk Author Bio
 * Description: This plugin added some extra information field to add author bio like (Facebook, Youtube, Linkedin, etc... ).
 * Version:1.0.0
 * Author: Bisnu Kundu
 * Author URI: bisnukundu.netlify.app
 * 
 */
if(!defined('ABSPATH')){
    die("Go Back");
}


class bk_plugin_init{
    
        function __construct(){
            add_filter("user_contactmethods",[$this, "add_bio_field"]);
        }    


        function add_bio_field($methods){
            $methods['linkedin'] = __('Linkedin');
            $methods['facebook'] = __('Facebook');
            $methods['Youtube'] = __('Youtube');

            return $methods;
        }

}


new bk_plugin_init();