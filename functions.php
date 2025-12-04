<?php 

function add_externalControl() 
{

wp_enqueue_style( "stylesheet", get_template_directory_uri() ."/assets/style.css", array(), "1.0", "all" );
wp_enqueue_script( "js", get_template_directory_uri() ."/assets/main.js", array(), "1.0", true );


}

add_action( "wp_enqueue_scripts","add_externalControl" );