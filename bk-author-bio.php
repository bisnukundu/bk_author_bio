<?php

/**
 * Plugin Name: Bk Author Bio
 * Description: This plugin added some extra information field to add author bio like (Facebook, Youtube, Linkedin, etc... ) in user profile.
 * Version:1.0.0
 * Author: Bisnu Kundu
 * Author URI: bisnukundu.netlify.app
 * 
 */
if (!defined('ABSPATH')) {
    die("Go Back");
}


class bk_plugin_init
{

    function __construct()
    {
        add_filter("user_contactmethods", [$this, "add_bio_field"]);
        add_filter("the_content", [$this, "add_user_bio_in_post"]);
    }


    function add_bio_field($methods)
    {
        $methods['linkedin'] = __('Linkedin');
        $methods['facebook'] = __('Facebook');
        $methods['Youtube'] = __('Youtube');

        return $methods;
    }

    function add_user_bio_in_post($content)
    {
        global $post;
        $user_id = $post->post_author;

        $user_linkedin = get_user_meta($user_id, 'linkedin', true);
        $user_facebook = get_user_meta($user_id, 'facebook', true);
        $user_youtube = get_user_meta($user_id, 'Youtube', true);

        ob_start(); ?>
        <div>
            <p><a href="<?php echo $user_facebook; ?>">Facebook</a></p>
            <p><a href="<?php echo $user_linkedin; ?>">Linkedin</a></p>
            <p><a href="<?php echo $user_youtube; ?>">Youtube</a></p>
        </div>
<?php $show_data = ob_get_clean();

        $content .= $show_data;
        return $content;
    }
}


new bk_plugin_init();
