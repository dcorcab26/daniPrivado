<?php

/**

* seccion Sobre nosotros - Equipo

*/
 
 
defined('ABSPATH') || exit;
 
$lActivado = true;
 
    

if ($lActivado) {
 
    //sq_equipo_sn();

    sq_equipo_sn_slick();
 
}
 
function sq_equipo_sn() {

    ?>
 
    <section class="section-equipo">
<div class="wrap">
<div class="title-equipo">
<h3><?php echo wpml_field("ACF_titulo_seccion_equipo");?></h3>
</div>
</div>
<div class="swiffy-slider slider-item-show5 slider-item-reveal slider-nav-outside-expand slider-nav-visible">
<div class="overlayizq"></div>
<div class="slider-container">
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
<a class="slider-nav" style="display:flex;"></a>
<a class="slider-nav slider-nav-next fr-rotate" style="display:flex;"></a>
</div>
</div>
</section>
<?php

}
 
function sq_equipo_sn_slick() {

    ?>
 
    <section class="section-equipo">
<div class="wrap">
<div  class="title-equipo">
<h3><?php echo wpml_field("ACF_titulo_seccion_equipo");?></h3>
</div>
</div>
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

<!-- Nuevo slider-->
<!--<div class="wrap">
<div class="title-equipo">-->
<!--<h3><?php echo wpml_field("ACF_titulo_seccion_equipo_2");?></h3>-->
<!--</div>
</div>
<div class="slick sq-relative">
<div class="overlayizq"></div>
<div id="slick_slider2" class="slider-container slick_slider">
<?php

                    $WebC_Query=listarequipo2_query();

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
<a id="slider-prev-2" class="slider-nav" style="display:flex;"></a>
<a id="slider-next-2" class="slider-nav slider-nav-next fr-rotate" style="display:flex;"></a>
</div>
</div>-->
<!--Fin del slider-->

</section>       
<script>

        var slick_directivos = jQuery(document);

        var slick_directivos__JM = {};

        slick_directivos__JM.Inicializar = function ($) {

            $('#slick_slider').slick({

                //centerMode: true,

                //centerPadding: '180px',

                slidesToShow: 2,

                prevArrow: $('#slider-prev'),

                nextArrow: $('#slider-next'),

                responsive: [

                    {

                    breakpoint: 1400,

                        settings: {

                            //centerPadding: '0px',

                        }

                    },

                    {

                    breakpoint: 1024,

                        settings: {

                            slidesToShow: 1,

                            //centerPadding: '180px',

                        }

                    },

                    {

                    breakpoint: 768,

                        settings: {

                            slidesToShow: 1,

                            //centerPadding: '0px',

                        }

                    }

                ]

            });

        };


        slick_directivos.ready(slick_directivos__JM.Inicializar);
</script>
 
	<script>

        var slick_equipo_2 = jQuery(document);

        var slick_equipo_2__JM = {};

        slick_equipo_2__JM.Inicializar = function ($) {

            $('#slick_slider2').slick({

                centerMode: true,

                centerPadding: '180px',

                slidesToShow: 3,

                prevArrow: $('#slider-prev-2'),

                nextArrow: $('#slider-next-2'),

                responsive: [

                    {

                    breakpoint: 1400,

                        settings: {

                            centerPadding: '0px',

                        }

                    },

                    {

                    breakpoint: 1024,

                        settings: {

                            slidesToShow: 1,

                            centerPadding: '180px',

                        }

                    },

                    {

                    breakpoint: 768,

                        settings: {

                            slidesToShow: 1,

                            centerPadding: '0px',

                        }

                    }

                ]

            });

        };


        slick_equipo_2.ready(slick_equipo_2__JM.Inicializar);
</script>
 
    <?php

}
 
function listarequipo_query(){
 
    $args = array(

    'post_type'     => 'equipo',

    'posts_per_page'   => -1,

    'nivel' => 'equipo',

    'orderby' => 'date',

    'order'   => 'DESC'

    );
 
    // query

    $the_query = new WP_Query( $args );
 
    return $the_query;

}
 
function listarequipo2_query(){
 
    $args = array(

    'post_type'     => 'equipo',

    'posts_per_page'   => -1,

    'nivel' => 'consejo administrativo',

    'orderby' => 'date',

    'order'   => 'DESC'

    );
 
    // query

    $the_query = new WP_Query( $args );
 
    return $the_query;

}
 
function post_equipo() {

    ?>
 
    <div class="member-equipo">
<div class="img-equipo">
<?php the_post_thumbnail("full"); ?>
</div>
<div class="datos-equipo">
<?php /*<a href="<?php echo get_the_permalink(); ?>"><h3><?php the_title(); ?></h3></a>*/ ?>
<a ><h3><?php the_title(); ?></h3></a>
<h4><?php echo wpml_field("ACF_cargo_miembro_equipo");?></h4>
<p><?php echo wpml_field("ACF_descripcion_equipo");?></p>
</div>
</div>
 
    <?php

}
 
juan (2).css
franni (1).css
 
.instal-list, .indus-list{

	margin-top:50px;margin-left:0;

}
 
.instal-list li, .indus-list li{

	padding:22px 0 ;border-top: 1px solid #ABBDC3;text-align:left!important;

}
 
.instal-list li span, .indus-list li span{

	    font: normal normal bold 24px / 26px Expose;

    color: #003B4A;

}
 
.seccion-inds-inst .wrap .sq-flex .titulo-inst, .seccion-inds-inst .wrap .grid-industria .titulo-indus{

	margin-top:150px;

}
 
}

.seccion-inds-inst {

    margin-top: 180px;

    margin-bottom: 250px;

}
 
.seccion-inds-inst .wrap{

	margin-bottom: 200px;

}
 
.section-socio-futuro{

	margin-top:100px;

	margin-bottom:100px;padding:20px;

}
 
.section-socio-futuro .titulo-socio{

	max-width:600px;width:600px;

}
 
.section-socio-futuro .titulo-socio h2{

	font: normal normal bold 64px / 64px Expose;

    color: #173A48;margin:20px 0 ;

}
 
.section-socio-futuro .titulo-socio h2 span{

	color: #00CE7C;

}
 
.section-socio-futuro .wrap{

	display:flex;

	flex-direction:row;

	flex-wrap:wrap;

	border-top:5px solid #00CE7C;padding-top:80px

}
 
.section-socio-futuro .detail-list{margin:20px;

	min-width:600px;width:600px;

}
 
.section-socio-futuro .detail-list li{

	padding:12px 0 ;text-align:left!important;

}
 
 
.section-socio-futuro .detail-list li::before {content: "•"; color: #00CE7C;

  display: inline-block; width: 1em;

  margin-left: -1em;vertical-align:top;}
 
.section-socio-futuro .detail-list li span{

	    font: normal normal normal 20px / 24px Expose;

    color: #003B4A;

}
 
 
 
@media screen and (max-width: 1025px) {

	.section-socio-futuro .titulo-socio{

		width:100%;

	}

	.section-socio-futuro .wrap{

		padding:0;

	}

	.section-socio-futuro .detail-list{

		min-width:100%;

	}

	.section-socio-futuro .titulo-socio h2{

	font: normal normal bold 64px / 64px Expose;

    color: #173A48;margin:80px 0 30px 0 ;

}


	.section-socio-futuro .detail-list{margin:0 20px 50px 20px ;}

  .seccion-inds-inst {

    margin-top: 50px;

    margin-bottom: 50px;

  }

	.seccion-inds-inst .wrap .sq-flex .titulo-inst, .seccion-inds-inst .wrap .grid-industria .titulo-indus{

	margin-top:0px;

}


.seccion-inds-inst .wrap{

	margin-bottom: 0px;

}

	.section-historia .img-mv img{min-width:280px;}

		.section-historia .img-mv {  padding:0 20px;      display: -webkit-box;

        display: -ms-flexbox;

        display: flex;

        -webkit-box-pack: center;

        -ms-flex-pack: center;

        justify-content: flex-start;

        flex-direction: row;

        flex-wrap: nowrap;

        align-content: flex-start;

        align-items: flex-start;}

}
 
@media screen and (max-width: 767px) {

 
.section-socio-futuro .detail-list li span{


	    font: normal normal normal 20px / 24px Expose;

    color: #003B4A;

}

	.section-socio-futuro .detail-list li {

	  padding-right:20px;

}


}
 
 
@media screen and (max-width: 360px) {

	.section-socio-futuro .titulo-socio h2{

		font: normal normal bold 34px / 34px Expose;}
 
.section-socio-futuro .detail-list li span{


	    font: normal normal normal 18px / 20px Expose;

    color: #003B4A;

}

}
 
.single-postne .wrap .img-dest img{

}

#primary > section > div.wrap > div.img-dest > img{

	height: 40em !important;

}
 
.section-equipo .slick .slider-container .member-equipo .img-equipo img{

	object-position: top;

}
 
/*Estilos de slider -sobre nosotros-*/
 
#slick_slider2 > div > div > div, #slick_slider > div > div > div{

	padding-left: 15px;

}
 
#slick_slider2 > div > div > div > div > div, #slick_slider > div > div > div > div > div{

	-webkit-box-shadow: none; 

    box-shadow: none;

}

#slick_slider2 > div > div > div> div > div > div.datos-equipo, #slick_slider > div > div > div> div > div > div.datos-equipo{

	border: 1px solid #ececec;

	border-bottom-left-radius: 12px;

	border-bottom-right-radius: 12px;

	padding-top: 25px;

	/*height: 205px;*/

}

#slick_slider2 > div > div > div > div > div > div.datos-equipo > h4, #slick_slider > div > div > div > div > div > div.datos-equipo > h4{

	font-size: 20px !important

}
 
#slick_slider2 > div > div > div > div > div > div.datos-equipo > a > h3, #slick_slider > div > div > div > div > div > div.datos-equipo > a > h3{

	font-size: 30px !important;

}
 
@media (min-width: 1026px) {

.section-gobierno-c .slider-gcsn  .slider_btn{

	top: 50em

}

}
 
 
@media screen and (max-width: 769px) {

    .WebC_menu_pc_popup .WebC_MPP_content .MPP_content_menu {

        padding-top: 95px !important;

	}

}
 
	

/**/

#certificados_div{

		grid-template-columns: repeat(6, 1fr);

	}
 
@media screen and (max-width: 767px) {

    #certificados_div{

        grid-template-columns: 1fr;

    }

}

	/*Fondo certificados*/

	.fondo-certificado img {

    width: auto !important;

}
 
#certificados_div_padre{

	max-width: none !important;

	padding: 2em !important;

}
 
 
/*Ampliar imagen blog*/
 
#primary > section.cab-blog > div.wrap > div.listar-post-ppal > div > div.colizq > img{

	height:100% !important;

}
 
/*Proyectos*/

.listado-orden{

	align-items: center;

}
 
 
.sq-filtro > select{

	border: 0 !important;

	font-weight: 800;

	border-bottom: 1px solid !important;

  border-radius: 2px;

	width: 9em;

	appearance: base-select;

&::picker-icon {

    display: flex;

    align-items: center;

		color: #32d17e;
 
			

		}

  }
 
 
.filtrado-proyectos{

	display: flex;

  column-gap: 1em;

	align-items: center;

	border-right: 1px solid #32d17e;;

  padding-right: 1em;

}
 
.boton-filtro-proyecto{

	background: #32d17e;

  color: white;

  padding: 10px 15px;

  border-radius: 25px;

  cursor: pointer;

	border:0;

}
 
.boton-filtro-proyecto:hover{

	background-color: #003d4c;

}
 
/*Proyecto single*/

.cuadros_descriptivos{

	display:flex;

	justify-content:space-between;

	border-top: 1px solid #999;

	border-bottom: 1px solid #999;

	border-left: 1px solid #999;

}

.cuadros_descriptivos__item{

	width: 100%;

	text-align: left;

	padding: 2em;

	border-right: 1px solid #999;

}

.cabecera-proyecto{

	margin-bottom: 0px !important;

}
 
.cuadros_descriptivos__item p{

	font-size: 1.2em !important;

	color: #033b4a;

}
 
.entrada_proyectos{

	display: grid;

	padding-left:1em;

	padding-right:1em;

	grid-template-columns: repeat(4, 1fr);

	gap: 5em;

}
 
.sede_proyectos{

	grid-column: 1/2;

}
 
.descripicon_corta_proyectos{

	grid-column: 2/4;

}
 
/*formulario-cont-proyectos*/
 
.formulario_contacto{

	background-color: #033b4a;

	margin-top:5em;

	padding-bottom:2em;

	padding-top: 2em;
 
}
 
.formulario-cont-proyectos > div.formcontact.sq-pc{

	  display: block;

    width: 85%;

    margin: 0 auto;

}
 
.formulario-cont-proyectos > div.contact-forne.cont-esc > div.grid-asumens > div.asunto.sq-flex > div.rgpd-es > p:nth-child(2) > span > span > span > label > span > a{

	color:white;

}
 
.formulario-cont-proyectos input:not([type="checkbox"]):not([type="submit"]), .formulario-cont-proyectos textarea{

	background-color: transparent;

    border: none;

    border-bottom: 1px solid white;

    color: white;

	  width: 100%;

}
 
.formulario-cont-proyectos  div.contact-forne.cont-esc > div.grid-asumens{

	display: grid;

    grid-template-columns: auto auto;

}
 
.formulario-cont-proyectos div.contact-forne.cont-esc > div.grid-asumens > div.asunto.sq-flex{

	flex-direction: column;

}
 
.formulario_contacto h5{

    color: white;

    font-size: 4em;

    margin-top: 0;

    text-align: center;

    font-family: 'Expose';

}
 
.formulario-cont-proyectos{

		width: 80%;

    margin: 0 auto;

    background-color: rgba(4, 4, 4, .2);

    border-radius: 10px;

	  padding-top: 1.5em;

    padding-bottom: 1.5em;

}
 
.formulario-cont-proyectos div.contact-forne.cont-esc > div.flex-btn > p{

	text-align: center;

}
 
.formulario-cont-proyectos div.contact-forne.cont-esc > div.sq-grid-3, .formulario-cont-proyectos div.contact-forne.cont-esc > div.sq-grid-2, .formulario-cont-proyectos div.contact-forne.cont-esc > div.grid-asumens{

	column-gap: 1em;

}
 
.formulario-cont-proyectos div.contact-forne.cont-esc > div.grid-asumens > div.asunto.sq-flex > div.rgpd-es > p:nth-child(2) > span > span > span > label > span > a{

	color: white;

}
 
/*Cambios proyecto*/

.single-section{

	padding-bottom: 0 !important;

}
 
/*Talento*/
 
.p-talento{

	color: #173A48 !important;

	font: normal normal bold 64px / 64px Expose !important;

}
 
.span-talento{

}
 
 
/*Nuestro servicios*/
 
.p-subtitle-nuestros-servicios, .h1-title-nuestros-servicios{

	max-width: fit-content !important;

}
 
.h1-title-nuestros-servicios{

	color: #32d17e !important;

	padding-bottom: 0.5em !important;

}
 
#primary > section.section-sectores > div > div > div.img-sectores > img{

	object-position: center !important;

}
 
 
/*Proyectos*/

.entrada_proyectos{

	margin-top: 5em;

}
 
.sede_proyectos{

	padding-left: .5em;

  border-left: 1px solid #62ca83;

  margin-top: 1em;

  border-radius: 10px;

  background-color: #f9f9f9;

}
 
.sede_proyectos p:first-child{

	color: #32d17e;

	font-weight: bold;

}
 
.descripicon_corta_proyectos p:first-child{

	font-weight: bold;

}
 
 
.sede_proyectos p, .descripicon_corta_proyectos p{

	color: black;

}
 
 
.single-section{

	margin-top: 0px;

}
 