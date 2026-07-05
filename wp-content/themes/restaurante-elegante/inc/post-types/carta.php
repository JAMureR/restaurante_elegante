<?php
/**
 * Registro del Custom Post Type "Plato" y su taxonomía.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Registrar Custom Post Type "Plato" (nudo_plato).
 */
function nudo_register_post_type_plato() {
    $labels = array(
        'name'                  => _x( 'Platos', 'Post type general name', 'restaurante-elegante' ),
        'singular_name'         => _x( 'Plato', 'Post type singular name', 'restaurante-elegante' ),
        'menu_name'             => _x( 'Carta / Platos', 'Admin Menu text', 'restaurante-elegante' ),
        'name_admin_bar'        => _x( 'Plato', 'Add New on Toolbar', 'restaurante-elegante' ),
        'add_new'               => __( 'Añadir Nuevo', 'restaurante-elegante' ),
        'add_new_item'          => __( 'Añadir Nuevo Plato', 'restaurante-elegante' ),
        'new_item'              => __( 'Nuevo Plato', 'restaurante-elegante' ),
        'edit_item'             => __( 'Editar Plato', 'restaurante-elegante' ),
        'view_item'             => __( 'Ver Plato', 'restaurante-elegante' ),
        'all_items'             => __( 'Todos los Platos', 'restaurante-elegante' ),
        'search_items'          => __( 'Buscar Platos', 'restaurante-elegante' ),
        'not_found'             => __( 'No se encontraron platos.', 'restaurante-elegante' ),
        'not_found_in_trash'    => __( 'No se encontraron platos en la papelera.', 'restaurante-elegante' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'plato' ),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-food',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ), // Soporte para orden
    );

    register_post_type( 'nudo_plato', $args );
}
add_action( 'init', 'nudo_register_post_type_plato' );

/**
 * Registrar Taxonomía "Categoría de Carta" (categoria_carta).
 */
function nudo_register_taxonomy_categoria_carta() {
    $labels = array(
        'name'              => _x( 'Categorías de Carta', 'taxonomy general name', 'restaurante-elegante' ),
        'singular_name'     => _x( 'Categoría de Carta', 'taxonomy singular name', 'restaurante-elegante' ),
        'search_items'      => __( 'Buscar Categorías', 'restaurante-elegante' ),
        'all_items'         => __( 'Todas las Categorías', 'restaurante-elegante' ),
        'parent_item'       => __( 'Categoría Padre', 'restaurante-elegante' ),
        'parent_item_colon' => __( 'Categoría Padre:', 'restaurante-elegante' ),
        'edit_item'         => __( 'Editar Categoría', 'restaurante-elegante' ),
        'update_item'       => __( 'Actualizar Categoría', 'restaurante-elegante' ),
        'add_new_item'      => __( 'Añadir Nueva Categoría', 'restaurante-elegante' ),
        'new_item_name'     => __( 'Nombre de Nueva Categoría', 'restaurante-elegante' ),
        'menu_name'         => __( 'Categorías', 'restaurante-elegante' ),
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'categoria-carta' ),
    );

    register_taxonomy( 'categoria_carta', array( 'nudo_plato' ), $args );
}
add_action( 'init', 'nudo_register_taxonomy_categoria_carta' );

/**
 * Agregar Meta Boxes personalizados para Platos.
 */
function nudo_plato_add_meta_boxes() {
    add_meta_box(
        'nudo_plato_details',
        __( 'Detalles del Plato', 'restaurante-elegante' ),
        'nudo_plato_meta_box_callback',
        'nudo_plato',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'nudo_plato_add_meta_boxes' );

/**
 * Callback para renderizar los campos del Meta Box.
 */
function nudo_plato_meta_box_callback( $post ) {
    // Usar nonce para verificación de seguridad
    wp_nonce_field( 'nudo_plato_meta_save', 'nudo_plato_meta_nonce' );

    // Recuperar valores existentes
    $precio = get_post_meta( $post->ID, '_nudo_plato_precio', true );
    $destacado = get_post_meta( $post->ID, '_nudo_plato_destacado', true );
    $disponible = get_post_meta( $post->ID, '_nudo_plato_disponible', true );
    $alergenos_guardados = get_post_meta( $post->ID, '_nudo_plato_alergenos', true );
    if ( ! is_array( $alergenos_guardados ) ) {
        $alergenos_guardados = array();
    }

    // Por defecto, un plato recién creado está disponible
    if ( $disponible === '' ) {
        $disponible = 'yes';
    }

    // Lista de alérgenos disponibles
    $alergenos_disponibles = array(
        'gluten'       => __( 'Gluten', 'restaurante-elegante' ),
        'lactosa'      => __( 'Lactosa', 'restaurante-elegante' ),
        'frutos-secos' => __( 'Frutos Secos', 'restaurante-elegante' ),
        'marisco'      => __( 'Marisco', 'restaurante-elegante' ),
        'pescado'      => __( 'Pescado', 'restaurante-elegante' ),
        'huevo'        => __( 'Huevo', 'restaurante-elegante' ),
        'soja'         => __( 'Soja', 'restaurante-elegante' ),
    );
    ?>
    <p>
        <label for="nudo_plato_precio"><strong><?php _e( 'Precio (€)', 'restaurante-elegante' ); ?></strong></label><br>
        <input type="text" id="nudo_plato_precio" name="nudo_plato_precio" value="<?php echo esc_attr( $precio ); ?>" class="widefat" style="margin-top: 5px; max-width: 150px;" placeholder="Ej. 18.50">
    </p>

    <hr>

    <p>
        <label><strong><?php _e( 'Opciones de Visualización', 'restaurante-elegante' ); ?></strong></label><br>
        <label style="margin-right: 20px;">
            <input type="checkbox" name="nudo_plato_destacado" value="yes" <?php checked( $destacado, 'yes' ); ?>>
            <?php _e( 'Plato destacado (Se muestra en la Home)', 'restaurante-elegante' ); ?>
        </label>
        <br><br>
        <label>
            <input type="checkbox" name="nudo_plato_disponible" value="yes" <?php checked( $disponible, 'yes' ); ?>>
            <?php _e( 'Plato disponible en carta', 'restaurante-elegante' ); ?>
        </label>
    </p>

    <hr>

    <p>
        <strong><?php _e( 'Alérgenos', 'restaurante-elegante' ); ?></strong><br>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 5px;">
            <?php foreach ( $alergenos_disponibles as $key => $label ) : ?>
                <label>
                    <input type="checkbox" name="nudo_plato_alergenos[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $alergenos_guardados ) ); ?>>
                    <?php echo esc_html( $label ); ?>
                </label>
            <?php endforeach; ?>
        </div>
    </p>
    <?php
}

/**
 * Guardar los metadatos de los platos al guardar el post.
 */
function nudo_plato_save_meta_data( $post_id ) {
    // Validar nonce
    if ( ! isset( $_POST['nudo_plato_meta_nonce'] ) || ! wp_verify_nonce( $_POST['nudo_plato_meta_nonce'], 'nudo_plato_meta_save' ) ) {
        return;
    }

    // Evitar autoguardado de WordPress
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Verificar permisos del usuario
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Guardar Precio
    if ( isset( $_POST['nudo_plato_precio'] ) ) {
        $precio = sanitize_text_field( $_POST['nudo_plato_precio'] );
        update_post_meta( $post_id, '_nudo_plato_precio', $precio );
    }

    // Guardar Destacado
    $destacado = isset( $_POST['nudo_plato_destacado'] ) ? 'yes' : 'no';
    update_post_meta( $post_id, '_nudo_plato_destacado', $destacado );

    // Guardar Disponible
    $disponible = isset( $_POST['nudo_plato_disponible'] ) ? 'yes' : 'no';
    update_post_meta( $post_id, '_nudo_plato_disponible', $disponible );

    // Guardar Alérgenos
    if ( isset( $_POST['nudo_plato_alergenos'] ) && is_array( $_POST['nudo_plato_alergenos'] ) ) {
        $alergenos = array_map( 'sanitize_text_field', $_POST['nudo_plato_alergenos'] );
        update_post_meta( $post_id, '_nudo_plato_alergenos', $alergenos );
    } else {
        update_post_meta( $post_id, '_nudo_plato_alergenos', array() );
    }
}
add_action( 'save_post', 'nudo_plato_save_meta_data' );

/**
 * Modificar las columnas del listado de Platos en el panel de administración.
 */
function nudo_plato_edit_columns( $columns ) {
    $columns = array(
        'cb'         => '<input type="checkbox" />',
        'title'      => __( 'Plato', 'restaurante-elegante' ),
        'taxonomy-categoria_carta' => __( 'Categoría', 'restaurante-elegante' ),
        'precio'     => __( 'Precio', 'restaurante-elegante' ),
        'destacado'  => __( 'Destacado', 'restaurante-elegante' ),
        'disponible' => __( 'Disponible', 'restaurante-elegante' ),
        'menu_order' => __( 'Orden', 'restaurante-elegante' ),
    );
    return $columns;
}
add_filter( 'manage_nudo_plato_posts_columns', 'nudo_plato_edit_columns' );

/**
 * Completar las columnas personalizadas en el listado de Platos.
 */
function nudo_plato_custom_columns( $column, $post_id ) {
    switch ( $column ) {
        case 'precio':
            $precio = get_post_meta( $post_id, '_nudo_plato_precio', true );
            echo esc_html( $precio ? $precio . '€' : '—' );
            break;
        case 'destacado':
            $destacado = get_post_meta( $post_id, '_nudo_plato_destacado', true );
            echo esc_html( $destacado === 'yes' ? __( 'Sí', 'restaurante-elegante' ) : __( 'No', 'restaurante-elegante' ) );
            break;
        case 'disponible':
            $disponible = get_post_meta( $post_id, '_nudo_plato_disponible', true );
            echo esc_html( $disponible !== 'no' ? __( 'Sí', 'restaurante-elegante' ) : __( 'No (Oculto)', 'restaurante-elegante' ) );
            break;
        case 'menu_order':
            $post = get_post( $post_id );
            echo esc_html( $post->menu_order );
            break;
    }
}
add_action( 'manage_nudo_plato_posts_custom_column', 'nudo_plato_custom_columns', 10, 2 );

/**
 * Registrar las columnas ordenables.
 */
function nudo_plato_sortable_columns( $columns ) {
    $columns['menu_order'] = 'menu_order';
    return $columns;
}
add_filter( 'manage_edit-nudo_plato_sortable_columns', 'nudo_plato_sortable_columns' );

/**
 * Crear platos de prueba de forma automática si la base de datos está vacía.
 */
function nudo_crear_platos_de_prueba() {
    // Forzar la reconstrucción única para la carta tradicional (V3 para coincidir con la captura)
    $force_rebuild = get_option( 'nudo_force_rebuild_traditional_menu_v3' );
    if ( ! $force_rebuild ) {
        $platos_anteriores = get_posts( array(
            'post_type'      => 'nudo_plato',
            'posts_per_page' => -1,
            'post_status'    => 'any',
        ) );
        foreach ( $platos_anteriores as $p ) {
            wp_delete_post( $p->ID, true );
        }
        update_option( 'nudo_force_rebuild_traditional_menu_v3', 'yes' );
    } else {
        // Proceder con el check normal si ya se reconstruyó
        $platos_existentes = get_posts( array(
            'post_type'      => 'nudo_plato',
            'posts_per_page' => 1,
            'post_status'    => 'any',
        ) );

        if ( ! empty( $platos_existentes ) ) {
            return;
        }
    }

    // Crear categorías si no existen
    $categorias_demo = array(
        'Bebidas'   => 'bebidas',
        'Carnes'    => 'carnes',
        'Entrantes' => 'entrantes',
        'Postres'   => 'postres',
    );

    foreach ( $categorias_demo as $name => $slug ) {
        if ( ! term_exists( $slug, 'categoria_carta' ) ) {
            wp_insert_term( $name, 'categoria_carta', array( 'slug' => $slug ) );
        }
    }

    // Definición de platos demo (Carta tradicional y completa - Screenshot coincidente)
    $platos_demo = array(
        array(
            'title'       => 'Tinto de Verano de la Casa',
            'desc'        => 'Clásico tinto de verano elaborado con vino tempranillo de calidad, refresco de limón natural y rodajas de naranja y limón maceradas.',
            'category'    => 'bebidas',
            'price'       => '4.50',
            'alergenos'   => array(),
            'order'       => 1,
            'destacado'   => 'no',
        ),
        array(
            'title'       => 'Mojito Clásico Cubano',
            'desc'        => 'Ron blanco añejo, lima fresca machacada, hierbabuena fresca de nuestro huerto urbano, azúcar de caña integral y un toque de soda.',
            'category'    => 'bebidas',
            'price'       => '8.50',
            'alergenos'   => array(),
            'order'       => 2,
            'destacado'   => 'yes', // MÁS VENDIDO / Destacado
        ),
        array(
            'title'       => 'Solomillo de Ternera al Carbón',
            'desc'        => 'Corte premium de solomillo de ternera a la brasa, patatas panaderas y pimientos del padrón.',
            'category'    => 'carnes',
            'price'       => '24.00',
            'alergenos'   => array(),
            'order'       => 3,
            'destacado'   => 'yes',
        ),
        array(
            'title'       => 'Carrillada Ibérica en Salsa',
            'desc'        => 'Carrillada estofada al vino tinto de la tierra con puré de patatas trufado.',
            'category'    => 'carnes',
            'price'       => '18.00',
            'alergenos'   => array( 'lactosa' ),
            'order'       => 4,
            'destacado'   => 'no',
        ),
        array(
            'title'       => 'Croquetas Caseras de Jamón',
            'desc'        => 'Cremosas croquetas elaboradas con leche fresca de granja y jamón ibérico de bellota seleccionado (6 unidades).',
            'category'    => 'entrantes',
            'price'       => '14.00',
            'alergenos'   => array( 'gluten', 'lactosa' ),
            'order'       => 5,
            'destacado'   => 'yes',
        ),
        array(
            'title'       => 'Salmorejo Cordobés',
            'desc'        => 'Crema fría emulsionada con aceite de oliva virgen extra de Jaén, virutas de jamón ibérico y huevo cocido desmigado.',
            'category'    => 'entrantes',
            'price'       => '12.00',
            'alergenos'   => array( 'gluten', 'huevo' ),
            'order'       => 6,
            'destacado'   => 'no',
        ),
        array(
            'title'       => 'Torrija de Leche y Miel',
            'desc'        => 'Pan brioche artesano empapado en leche infusionada con cítricos y canela, caramelizada al momento con miel de la Sierra.',
            'category'    => 'postres',
            'price'       => '8.00',
            'alergenos'   => array( 'gluten', 'lactosa', 'huevo' ),
            'order'       => 7,
            'destacado'   => 'yes',
        ),
        array(
            'title'       => 'Flan Casero de Huevo',
            'desc'        => 'Receta tradicional con caramelo artesanal y un toque de vainilla de Madagascar.',
            'category'    => 'postres',
            'price'       => '7.00',
            'alergenos'   => array( 'huevo', 'lactosa' ),
            'order'       => 8,
            'destacado'   => 'no',
        ),
    );

    foreach ( $platos_demo as $item ) {
        // Insertar post
        $post_id = wp_insert_post( array(
            'post_title'   => $item['title'],
            'post_content' => $item['desc'],
            'post_status'  => 'publish',
            'post_type'    => 'nudo_plato',
            'menu_order'   => $item['order'],
        ) );

        if ( ! is_wp_error( $post_id ) ) {
            // Asignar categoría
            $term = get_term_by( 'slug', $item['category'], 'categoria_carta' );
            if ( $term ) {
                wp_set_object_terms( $post_id, $term->term_id, 'categoria_carta' );
            }

            // Asignar metadatos
            update_post_meta( $post_id, '_nudo_plato_precio', $item['price'] );
            update_post_meta( $post_id, '_nudo_plato_destacado', 'yes' );
            update_post_meta( $post_id, '_nudo_plato_disponible', 'yes' );
            update_post_meta( $post_id, '_nudo_plato_alergenos', $item['alergenos'] );
        }
    }

    // Crear la página de la carta si no existe
    $page_carta_exists = get_pages( array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'page-templates/page-carta.php',
        'number'     => 1,
    ) );

    if ( empty( $page_carta_exists ) ) {
        $page_by_path = get_page_by_path( 'carta' );
        if ( ! $page_by_path ) {
            $inserted_page_id = wp_insert_post( array(
                'post_title'    => __( 'Nuestra Carta', 'restaurante-elegante' ),
                'post_content'  => __( 'Descubre nuestra propuesta culinaria de alta cocina mediterránea.', 'restaurante-elegante' ),
                'post_status'   => 'publish',
                'post_type'     => 'page',
                'post_name'     => 'carta',
            ) );
            if ( ! is_wp_error( $inserted_page_id ) ) {
                update_post_meta( $inserted_page_id, '_wp_page_template', 'page-templates/page-carta.php' );
            }
        } else {
            update_post_meta( $page_by_path->ID, '_wp_page_template', 'page-templates/page-carta.php' );
        }
    }
}
add_action( 'after_switch_theme', 'nudo_crear_platos_de_prueba' );
add_action( 'admin_init', 'nudo_crear_platos_de_prueba' );
