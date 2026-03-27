<div class="slick sq-relative">
<div class="overlayizq"></div>
<div id="slick_slider" class="slider-container slick_slider">
<?php
 
                    $WebC_Query=listarequipo_query();
                    if( $WebC_Query->have_posts() ):
 
                        while( $WebC_Query->have_posts() ) : $WebC_Query->the_post();
                                post_equipo();
                        endwhile;
 
                    endif;
 
                    wp_reset_query();
                ?>
</div>
<div class="overlarder"></div>
<div class="slider_btn sq-flex wrap">
<a id="slider-prev" class="slider-nav" style="display:flex;"></a>
<a id="slider-next" class="slider-nav slider-nav-next fr-rotate" style="display:flex;"></a>
</div>
</div>
 
 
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