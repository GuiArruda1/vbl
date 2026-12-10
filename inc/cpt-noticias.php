<?php
/**
 * Custom Post Type: Notícias
 *
 * @package Vila_Baleira
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function vbl_register_post_types() {
    register_post_type( 'vbl_noticia', array(
        'labels'        => array(
            'name'               => __( 'Notícias', 'vila-baleira' ),
            'singular_name'      => __( 'Notícia', 'vila-baleira' ),
            'add_new'            => __( 'Adicionar Notícia', 'vila-baleira' ),
            'add_new_item'       => __( 'Adicionar Nova Notícia', 'vila-baleira' ),
            'edit_item'          => __( 'Editar Notícia', 'vila-baleira' ),
            'all_items'          => __( 'Todas as Notícias', 'vila-baleira' ),
            'view_item'          => __( 'Ver Notícia', 'vila-baleira' ),
            'search_items'       => __( 'Pesquisar Notícias', 'vila-baleira' ),
            'not_found'          => __( 'Nenhuma notícia encontrada.', 'vila-baleira' ),
        ),
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => array( 'slug' => 'noticia', 'with_front' => false ),
        'menu_icon'     => 'dashicons-megaphone',
        'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest'  => true,
    ) );
}
add_action( 'init', 'vbl_register_post_types' );

/**
 * Resolve Anterior / Seguinte navigation URLs and titles for a single Notícia
 * or the Modelo Notícia page template (Polylang-aware, circular loop, fallback to /noticias).
 */
function vbl_get_noticia_nav_links( $current_id = 0 ) {
    $current_id  = $current_id ? (int) $current_id : (int) get_the_ID();
    $archive_url = function_exists( 'vbl_resolve_url' ) ? vbl_resolve_url( '/noticias' ) : home_url( '/noticias' );

    $args = array(
        'post_type'        => 'vbl_noticia',
        'post_status'      => 'publish',
        'posts_per_page'   => -1,
        'orderby'          => 'date ID',
        'order'            => 'DESC',
        'fields'           => 'ids',
        'suppress_filters' => false,
    );

    if ( function_exists( 'pll_current_language' ) ) {
        $lang = pll_current_language( 'slug' );
        if ( ! empty( $lang ) ) {
            $args['lang'] = $lang;
        }
    }

    $ids   = get_posts( $args );
    $total = is_array( $ids ) ? count( $ids ) : 0;

    $prev_id = 0;
    $next_id = 0;

    if ( $total > 0 ) {
        $pos = array_search( $current_id, $ids, true );
        if ( false !== $pos ) {
            if ( $total > 1 ) {
                $prev_id = $ids[ ( $pos + 1 ) % $total ];
                $next_id = $ids[ ( $pos - 1 + $total ) % $total ];
            }
        } else {
            $prev_id = $ids[ $total > 1 ? 1 : 0 ];
            $next_id = $ids[0];
        }
    }

    $acf_prev_url = function_exists( 'vbl_field' ) ? trim( (string) vbl_field( 'vbl_noticia_nav_prev_url', $current_id, '' ) ) : '';
    $acf_next_url = function_exists( 'vbl_field' ) ? trim( (string) vbl_field( 'vbl_noticia_nav_next_url', $current_id, '' ) ) : '';

    $prev_url   = ( ! empty( $acf_prev_url ) && '#' !== $acf_prev_url ) ? $acf_prev_url : ( $prev_id ? get_permalink( $prev_id ) : $archive_url );
    $next_url   = ( ! empty( $acf_next_url ) && '#' !== $acf_next_url ) ? $acf_next_url : ( $next_id ? get_permalink( $next_id ) : $archive_url );
    $prev_title = $prev_id ? get_the_title( $prev_id ) : '';
    $next_title = $next_id ? get_the_title( $next_id ) : '';

    return array(
        'prev_url'   => $prev_url,
        'next_url'   => $next_url,
        'prev_title' => $prev_title,
        'next_title' => $next_title,
    );
}
