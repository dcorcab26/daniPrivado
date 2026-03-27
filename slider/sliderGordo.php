<?php
/**
* seccion Sobre nosotros - Gobierno Corporativo
*/
 
 
defined('ABSPATH') || exit;
 
$lActivado = true;
 
    
if ($lActivado) {
 
    sq_gobierno_c();
 
}
 
function sq_gobierno_c() {
    $img_gcppal = wpml_field("ACF_img_ppal_gc");
    ?>
 
    <section class="section-gobierno-c">
<div class="wrap">
<div class="txt-gc">
<h2><?php echo wpml_field("ACF_titulo_g_c");?></h2>
<?php echo wp_get_attachment_image($img_gcppal['id'], 'full' ); ?>
<p><?php echo wpml_field("ACF_parrafo_g_c");?></p>
</div>
</div>
<div class="slider-gcsn swiffy-slider slider-item-reveal slider-nav-outside-expand slider-nav-visible">
<div class="overizq"></div>
<div class="contenedor-sli-gc slider-container">
<?php
 
                    $WebC_Query=listargc_query();
                    if( $WebC_Query->have_posts() ):
 
                        while( $WebC_Query->have_posts() ) : $WebC_Query->the_post();
                                post_equipogc();
                        endwhile;
 
                    endif;
 
                    wp_reset_query();
                ?>
</div>
<div class="overder"></div>
<div class="slider_btn sq-flex wrap">
<a class="slider-nav" style="display:flex;"></a>
<a class="slider-nav slider-nav-next fr-rotate" style="display:flex;"></a>
</div>
</div>
</section>
 
    <?php
    FN_centrar_slide();
}
 
function listargc_query(){
 
    $args = array(
    'post_type'     => 'equipo',
    'posts_per_page'   => -1,
    'nivel' => 'gobierno-corporativo',
    'meta_key'       => 'ACF_EQUIP_orden',
    'orderby'        => 'meta_value',
    'order'          => 'ASC'
    );
 
    // query
    $the_query = new WP_Query( $args );
 
    return $the_query;
}
 
function post_equipogc() {
    ?>
 
    <div class="member-equipogc sq-flex">
<div class="img-equipogc">
<?php the_post_thumbnail("full"); ?>
</div>
<div class="datos-equipogc">
<?php /*<a href="<?php echo get_the_permalink(); ?>"><h3><?php the_title(); ?></h3></a>*/ ?>
<a ><h3><?php the_title(); ?></h3></a>
<h4><?php echo wpml_field("ACF_cargo_miembro_equipo");?></h4>
<p><?php echo wpml_field("ACF_descripcion_equipo");?></p>
</div>
</div>
 
    <?php
}
 
function FN_centrar_slide() {
    ?>
<script>
        var slider_gobierno_corporativo = jQuery(document);
        var slider_gobierno_corporativo__JM = {};
        slider_gobierno_corporativo__JM.Inicializar = function ($) {
 
            var sliderElement = document.querySelector('.section-gobierno-c .swiffy-slider');
            var slideIndex = 1; // el índice de los slides comienza en cero
            swiffyslider.slideTo(sliderElement, slideIndex);
        };

        slider_gobierno_corporativo.ready(slider_gobierno_corporativo__JM.Inicializar);
</script>
<?php
}