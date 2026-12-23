<?php
/**
 * Custom Meta Box: Lista de Equipamentos / Serviços (Eventos & Salas)
 * Usado na página "Eventos & Salas" dos Microsites (page-templates/page-hotel-eventos.php)
 *
 * Permite adicionar, editar, reordenar por arrasto (drag & drop) e remover
 * os pontos de Equipamentos / Serviços da sala sem necessidade de ACF Pro.
 *
 * @package Vila_Baleira
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Registar a Meta Box apenas em páginas com template Hotel — Eventos & Salas
 */
function vbl_add_hotel_eventos_metabox( $post_type, $post ) {
    if ( 'page' !== $post_type || ! ( $post instanceof WP_Post ) ) {
        return;
    }

    $template = get_post_meta( $post->ID, '_wp_page_template', true );
    if ( empty( $template ) ) {
        $template = get_page_template_slug( $post->ID );
    }

    if ( 'page-templates/page-hotel-eventos.php' === $template || strpos( (string) $template, 'page-hotel-eventos.php' ) !== false ) {
        add_meta_box(
            'vbl_hotel_eventos_equip_metabox',
            '🏛️ Equipamentos & Serviços da Sala (Lista)',
            'vbl_render_hotel_eventos_metabox',
            'page',
            'normal',
            'high'
        );
    }
}
add_action( 'add_meta_boxes', 'vbl_add_hotel_eventos_metabox', 10, 2 );

/**
 * 2. Enfileirar jQuery UI Sortable no Admin
 */
function vbl_hotel_eventos_admin_scripts( $hook ) {
    if ( 'post.php' === $hook || 'post-new.php' === $hook ) {
        wp_enqueue_script( 'jquery-ui-sortable' );
    }
}
add_action( 'admin_enqueue_scripts', 'vbl_hotel_eventos_admin_scripts' );

/**
 * 3. Valores padrão iniciais (mostrados no admin quando ainda não foi gravada lista personalizada)
 */
function vbl_get_default_hotel_eventos_equip() {
    return array(
        array(
            'title'       => 'CONSECTETUR AC VENENATIS EU EGESTAS',
            'description' => 'Sistemas integrados de projeção de alta definição e ecrãs motorizados de grandes dimensões.',
        ),
        array(
            'title'       => 'FERMENTUM TURPIS MALESUADA NEC',
            'description' => 'Soluções completas de sonorização profissional, microfones sem fios e controlo acústico.',
        ),
        array(
            'title'       => 'TINCIDUNT ADIPISCING AC PRAESENT',
            'description' => 'Ambientes climatizados individualmente, iluminação regulável e acessos diretos para cargas.',
        ),
        array(
            'title'       => 'PULVINAR SAGITTIS MALESUADA VELIT',
            'description' => 'Serviço personalizado de catering, coffee-breaks exclusivos e banquetes com gastronomia regional.',
        ),
    );
}

/**
 * 4. Renderizar o HTML da Meta Box
 */
function vbl_render_hotel_eventos_metabox( $post ) {
    wp_nonce_field( 'vbl_save_hotel_eventos_data', 'vbl_hotel_eventos_meta_nonce' );

    $post_id     = $post->ID;
    $has_saved   = metadata_exists( 'post', $post_id, 'vbl_hevent_equip_list' );
    $saved_items = get_post_meta( $post_id, 'vbl_hevent_equip_list', true );

    if ( $has_saved && is_array( $saved_items ) ) {
        $items = $saved_items;
    } else {
        $items = vbl_get_default_hotel_eventos_equip();
    }
    ?>
    <style>
        .vbl-hequip-alert {
            background: #f0f7f7;
            border-left: 4px solid #00b5b4;
            padding: 12px 16px;
            margin-bottom: 18px;
            border-radius: 4px;
            color: #0d5257;
            font-size: 13px;
            line-height: 1.5;
        }
        .vbl-hequip-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 18px;
        }
        .vbl-hequip-row {
            background: #fff;
            border: 1px solid #ccd0d4;
            border-radius: 6px;
            padding: 14px 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.03);
        }
        .vbl-hequip-row-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0f0f1;
        }
        .vbl-hequip-row-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .vbl-hequip-handle {
            cursor: grab;
            color: #787c82;
            font-size: 16px;
            line-height: 1;
            padding: 2px 6px;
            user-select: none;
        }
        .vbl-hequip-handle:active {
            cursor: grabbing;
        }
        .vbl-hequip-badge {
            background: #0d5257;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 3px;
            letter-spacing: 0.4px;
        }
        .vbl-hequip-fields {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .vbl-hequip-field label {
            display: block;
            font-weight: 600;
            font-size: 12px;
            color: #0d5257;
            margin-bottom: 4px;
        }
        .vbl-hequip-field input[type="text"],
        .vbl-hequip-field textarea {
            width: 100%;
            box-sizing: border-box;
        }
        .vbl-hequip-remove {
            color: #b32d2e !important;
            border-color: #b32d2e !important;
        }
        .vbl-hequip-remove:hover {
            background: #b32d2e !important;
            color: #fff !important;
        }
        .vbl-hequip-add {
            background: #00b5b4 !important;
            border-color: #009392 !important;
            color: #fff !important;
        }
        .vbl-hequip-add:hover {
            background: #009392 !important;
        }
        .vbl-hequip-placeholder {
            border: 2px dashed #00b5b4;
            background: #f0f7f7;
            height: 110px;
            border-radius: 6px;
        }
    </style>

    <input type="hidden" name="vbl_hevent_equip_submitted" value="1" />

    <div class="vbl-hequip-alert">
        <strong>Lista de Equipamentos / Serviços (lado direito da secção Planta &amp; Equipamentos):</strong><br>
        Edite os títulos e descrições abaixo, reordene arrastando pelo ícone <code>☰</code>, adicione novos itens ou remova os que não pretende apresentar. Clique em <strong>Atualizar</strong> para gravar.
    </div>

    <div id="vbl-hequip-list" class="vbl-hequip-list">
        <?php foreach ( $items as $index => $item ) :
            $title = isset( $item['title'] ) ? (string) $item['title'] : '';
            $desc  = isset( $item['description'] ) ? (string) $item['description'] : '';
        ?>
        <div class="vbl-hequip-row">
            <div class="vbl-hequip-row-header">
                <div class="vbl-hequip-row-left">
                    <span class="vbl-hequip-handle" title="Arrastar para reordenar">☰</span>
                    <span class="vbl-hequip-badge">Item #<span class="vbl-hequip-num"><?php echo (int) $index + 1; ?></span></span>
                </div>
                <button type="button" class="button button-small vbl-hequip-remove">✕ Remover</button>
            </div>
            <div class="vbl-hequip-fields">
                <div class="vbl-hequip-field">
                    <label>Título do Serviço / Equipamento</label>
                    <input type="text" name="vbl_hevent_equip_list[<?php echo esc_attr( $index ); ?>][title]" value="<?php echo esc_attr( $title ); ?>" placeholder="Ex: Audiovisuais &amp; Projeção" />
                </div>
                <div class="vbl-hequip-field">
                    <label>Descrição / Detalhe</label>
                    <textarea name="vbl_hevent_equip_list[<?php echo esc_attr( $index ); ?>][description]" rows="2" placeholder="Descrição detalhada do serviço ou equipamento..."><?php echo esc_textarea( $desc ); ?></textarea>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <button type="button" id="vbl-hequip-add" class="button vbl-hequip-add">+ Adicionar Equipamento / Serviço</button>

    <script type="text/template" id="vbl-hequip-template">
        <div class="vbl-hequip-row">
            <div class="vbl-hequip-row-header">
                <div class="vbl-hequip-row-left">
                    <span class="vbl-hequip-handle" title="Arrastar para reordenar">☰</span>
                    <span class="vbl-hequip-badge">Item #<span class="vbl-hequip-num">{{NUM}}</span></span>
                </div>
                <button type="button" class="button button-small vbl-hequip-remove">✕ Remover</button>
            </div>
            <div class="vbl-hequip-fields">
                <div class="vbl-hequip-field">
                    <label>Título do Serviço / Equipamento</label>
                    <input type="text" name="vbl_hevent_equip_list[{{INDEX}}][title]" value="" placeholder="Ex: Audiovisuais &amp; Projeção" />
                </div>
                <div class="vbl-hequip-field">
                    <label>Descrição / Detalhe</label>
                    <textarea name="vbl_hevent_equip_list[{{INDEX}}][description]" rows="2" placeholder="Descrição detalhada do serviço ou equipamento..."></textarea>
                </div>
            </div>
        </div>
    </script>

    <script>
    jQuery(document).ready(function($) {
        var $container = $('#vbl-hequip-list');
        var template = $('#vbl-hequip-template').html();

        function reindexRows() {
            $container.children('.vbl-hequip-row').each(function(idx) {
                var $row = $(this);
                $row.find('.vbl-hequip-num').text(idx + 1);
                $row.find('input, textarea').each(function() {
                    var name = $(this).attr('name');
                    if (name) {
                        $(this).attr('name', name.replace(/vbl_hevent_equip_list\[\d+\]/, 'vbl_hevent_equip_list[' + idx + ']'));
                    }
                });
            });
        }

        if ($.fn.sortable) {
            $container.sortable({
                handle: '.vbl-hequip-handle',
                axis: 'y',
                placeholder: 'vbl-hequip-placeholder',
                update: reindexRows
            });
        }

        $('#vbl-hequip-add').on('click', function() {
            var nextIdx = $container.children('.vbl-hequip-row').length;
            var html = template
                .replace(/\{\{INDEX\}\}/g, nextIdx)
                .replace(/\{\{NUM\}\}/g, nextIdx + 1);
            $container.append(html);
            reindexRows();
        });

        $container.on('click', '.vbl-hequip-remove', function() {
            if (!confirm('Tem a certeza que deseja remover este item?')) {
                return;
            }
            $(this).closest('.vbl-hequip-row').remove();
            reindexRows();
        });
    });
    </script>
    <?php
}

/**
 * 5. Guardar e Sanitizar Post Meta
 */
function vbl_save_hotel_eventos_metabox( $post_id ) {
    if ( ! isset( $_POST['vbl_hotel_eventos_meta_nonce'] ) || ! wp_verify_nonce( $_POST['vbl_hotel_eventos_meta_nonce'], 'vbl_save_hotel_eventos_data' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_page', $post_id ) ) {
        return;
    }

    if ( ! empty( $_POST['vbl_hevent_equip_submitted'] ) ) {
        $clean_items = array();

        if ( isset( $_POST['vbl_hevent_equip_list'] ) && is_array( $_POST['vbl_hevent_equip_list'] ) ) {
            foreach ( $_POST['vbl_hevent_equip_list'] as $row ) {
                $title = isset( $row['title'] ) ? sanitize_text_field( wp_unslash( $row['title'] ) ) : '';
                $desc  = isset( $row['description'] ) ? sanitize_textarea_field( wp_unslash( $row['description'] ) ) : '';

                if ( '' !== $title || '' !== $desc ) {
                    $clean_items[] = array(
                        'title'       => $title,
                        'description' => $desc,
                    );
                }
            }
        }

        update_post_meta( $post_id, 'vbl_hevent_equip_list', $clean_items );
        delete_post_meta( $post_id, '_vbl_hevent_equip_list' );
    }
}
add_action( 'save_post', 'vbl_save_hotel_eventos_metabox' );
