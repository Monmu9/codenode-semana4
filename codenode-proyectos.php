
<?php
/**
 * Plugin Name: Codenode Proyectos
 * Description: Plugin para gestionar proyectos con CPT y API
 * Version: 1.0
 * Author: Montse
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Seguridad: evita acceso directo



function codenode_registrar_proyecto() {
    register_post_type( 'proyecto', array(
        'labels' => array(
            'name'              => 'Proyectos',
            'singular_name'     => 'Proyecto',
            'add_new_item'      => 'Añadir nuevo proyecto',
            'edit_item'         => 'Editar proyecto',
        ),
        'public'        => true,
        'has_archive'   => true,
        'show_in_rest'  => true,
        'supports'      => array( 'title', 'editor', 'thumbnail'),
    ));
}
add_action( 'init', 'codenode_registrar_proyecto');




function codenode_acf_en_rest( $response, $post, $request ) { 
//esta función recibe 3 cosas: $response: la respuesta del JSON, $post: el proyecto concreto y $request: la infromacion sobre la petición

    if ( $post->post_type === 'proyecto' ) { //solo hace esto si el contenido es de tipo proyecto
        $response->data['acf'] = get_fields( $post->ID ); 
        //get fields: le dice a ACF "dame todos los campos de este proyecto" 
        //response-data: mete los datos dentro del json q va a devolver
    }
    return $response;
}
add_filter( 'rest_prepare_proyecto', 'codenode_acf_en_rest', 10, 3 );



function codenode_script_proyectos() { //defino la función
    if ( is_page( 'proyectos-codenode' ) ) { //solo si es la pagina de proyectos, si no estas en proyectos no carga nada
        wp_enqueue_script( //añado el archivo JS en Wordpress, que nunca se hace con etiqueta <script>
            'codenode_proyectos',
            get_template_directory_uri() . '/js/proyectos.js', //la ruta del archivo y devuelve la URL de mi tema
            array(),
            '1.0', //versión del script
            true //que lo cargue al final del <body> en vez de en el <head>
        );
    }
}
add_action( 'wp_enqueue_scripts', 'codenode_script_proyectos' );
//le dice que cuando vaya a cargar los scripts de la pagina, primero ejectue mi función

//RESUMEN: "Si estoy en la página 'proyectos-codenode', carga el archivo proyectos.js de mi tema."