<?php

require 'login/config/conexion.php';

$db = new Database();
$con = $db->conectar();

$comando = $con->prepare("SELECT id_vacante, posicion, anos_experiencia, conocimientos,modalidad,zona_trabajo,horario,salario FROM vacantes");
$comando->execute();
$resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
     <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-47M7LZS0SR"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-47M7LZS0SR');
</script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-763092593"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-763092593');
</script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-47M7LZS0SR"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-47M7LZS0SR');
</script>
  <!-- Google tag (gtag.js) -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Construye tu futuro profesional en AIT. Descubre vacantes en TI, beneficios superiores, crecimiento, modalidad híbrida y una cultura centrada en la innovación. Postúlate hoy.">
    <!-- CSS -->
    <link rel="stylesheet" href="css/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="css/style.css">
    <!-- CSS -->
    <!-- js -->
    <script src="js/jquery-3.5.1.min.js" ></script>
    <script src="js/swiper-bundle.min.js"></script>
    <script src="js/popper.min.js"  ></script>
    <script src="js/bootstrap.min.js"  ></script>
    <link href="css/bootstrap.min.css"  rel="stylesheet">
    <script src="js/all.js"  data-auto-a11y="true"></script>
    <!-- JS -->
   
    <!-- GSAP -->
    <script src="js/ScrollMagic.js" ></script>
    <script src="js/animation.gsap.min.js"  ></script>
    <script src="js/gsap.js"   ></script>
    <script src="js/debug.addIndicators.min.js"></script>
    <script src="js/ScrollTrigger.min.js" ></script>
    <!-- GSAP -->
      <!-- CHATBOT -->
<script>window.$zoho=window.$zoho || {};$zoho.salesiq=$zoho.salesiq||{ready:function(){}}</script><script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siqf7d59e4c03be6ca7d81c2a23c443bffb" defer></script>
 
  <!-- CHATBOT -->
    <link rel="shortcut icon" href="imagenes/nav/favicon.ico">
<link rel="icon" type="image/png" href="imagenes/nav/favicon.ico">
    <title>Impulsa tu carrera TI en AIT | Vacantes, Beneficios y Crecimiento</title>
</head>
<style>
#carreras_page{
    color: var(--verde-ait) !important;
}
.banner{
    height: 80dvh;
    background-image: url('imagenes/carreras/banner1.svg');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    .contenido_banner{
        /* margin-top: 10%; */

    }
}
.banner2, .banner4 , .banner6 {
    background-image: url('imagenes/carreras/banner2.svg');
    background-repeat: no-repeat;
    background-position: top;
    background-size: contain;
}
.banner4{
    .boton_verde{
        width: 200px !important;
    }
}
.banner5{
    position: relative;
    align-items: center;
    height: 74dvh;
    margin-bottom: -1%;
    video{
        object-fit: cover;
    }
}
.img_persona{
    position: absolute;
    top: 35%;
    left: 36%;
    width: 30%;
    height: auto;
}
.banner3{
    background-image: linear-gradient(180deg,var(--azul-ait), var(--azul-claro));
}
/* SWIPER CUADRADO PEQUEÑO */
.mySwiper_vacantes{
    height: 54%;
    margin: 0 0 1rem 0;
    .swiper{
        width: 100%;
        height: 100%;
    }
    .swiper-slide {
        /* text-align: center; */
        font-size: 18px;
        display: flex;
        justify-content: center;
        align-items: baseline;
    }
    .swiper-slide .persona{
        width: 100%;
        height: auto;
        object-fit: contain;
    }
    .swiper-pagination{
        bottom: 0 !important;
    }
    .swiper-pagination-bullet{
        background: var(--verde-ait);
        width: 10px;
        height: 10px;
        opacity: 0.5;
    }
    .swiper-pagination-bullet-active {
        background-color: var(--verde-ait);
        width: 13px;
        height: 13px;
        opacity: 1;
    }

}
/* SWIPER CUADRADO PEQUEÑO */
.accordion-flush>.accordion-item>.accordion-collapse{
    border-radius: 30px !important;
}
.accordion{
    background-color: #E8EFF2 !important;
    border-radius: 30px !important;
    /* border: 1px solid #dee2e6; */
    --bs-accordion-bg: unset;

    .accordion-button {
        color: var(--azul-ait) !important;
        background-color: #E8EFF2 !important;
        font-family: ruda !important;
        font-weight: bold;
        border-radius: 30px !important;

    }
    .accordion-button:focus {
        box-shadow: none !important;
    }
    .accordion-collapse{
        background-color: #E8EFF2 !important;
        ul li{
            margin: 5px 0;
            padding: 1% 2%;
            border-radius: 15px;
            a{
                color: var(--azul-ait);
                font-family: sans;
                text-decoration: none;
                margin: 2% 0;
                
            }
        } 

    }
    .accordion-item{
        border-radius: 15px !important;
    }
    .accordion-button::after{
        content: "";
        background-image: url('imagenes/carreras/flecha.svg');
    }
}

.banner7{
    background-image: linear-gradient(180deg,var(--azul-claro), var(--azul-ait));
    position: relative;
    margin-bottom: -4%;
    .boton_verde{
        width: 200px !important; background-color: var(--verde-claro) !important
    }

}
.img_insignias{
    width: 100% !important;  
    height: 70px !important; 
    object-fit: contain !important;
}
.mySwiper_insignia{
    .swiper {
      width: 100%;
      height: 100%;
    }
    .swiper-wrapper{
    transition-timing-function : linear;
    }
    .swiper-slide {
      text-align: center;
      font-size: 18px;
      /* background: #444; */
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .swiper-slide img {
      display: block;
      width: 100%;
      height: 60px;
      object-fit: contain;
      border-radius: 20px;
    }
}
/* SSCROLL SECTIONS Y */
.scrolling-wrapper {
    display: flex;
    flex-direction: column; 
    flex-wrap: nowrap;
    overflow-y: auto; 
    max-height: 400px; 
    -webkit-mask-image: linear-gradient(to bottom, black 40%, transparent 100%);
    mask-image: linear-gradient(to bottom, black 40%, transparent 100%);
    -webkit-mask-repeat: no-repeat;
    mask-repeat: no-repeat;
    -webkit-mask-size: 100% 100%;
    mask-size: 100% 100%;

    color: #000; 
    .scrolling-card {
        flex: 0 0 auto;
    }
   
}
.scrolling-wrapper::-webkit-scrollbar {
  display: none; /* Chrome, Safari, Opera */
}
.div_equipo{
    .numero{
        font-size: 4rem;
        font-weight: biold;
        color: #ffffff;
        margin: 0;
    }
    h5{
        color: #ffffff;
    }
    p{
        color: #ffffff;
        font-weight: lighter;
    }
}
.texto_derecha{
    text-align: right;
}
.div_vacante{
    background-color: rgba(217, 217, 217, 0.3);
    border-radius: 10px;
    padding: 2% ;
    margin: 5px;
    align-content: center;
    p{
        margin: 0;
        color: var(--azul-ait);
        font-size: 18px;
    }
}
.div_conocimientos::-webkit-scrollbar-track{
	/* -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3); */
	border-radius: 15px;
	background-color:  rgba(255, 255, 255, 0.2);
}
.div_conocimientos::-webkit-scrollbar{
    width: 10px;
    height: 10px;
	border-radius: 15px;
	/* background-color:  rgba(255, 255, 255, 0.2); */
}
.div_conocimientos::-webkit-scrollbar-thumb{
    border-radius: 10px;
	/* -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,.3); */
	background-color: #f2f2f2;
}
.div_conocimientos span{
    font-weight: bold;
}
textarea{
    width: 100%;
    font-size: 18px;
    background-color: unset;
    border: none;
    line-height: 21px;
    height: 5rem !important;
    /* line-height: 1; */
    font-family: sans;
    color: var(--azul-ait);
}
textarea:focus, input:focus{
    outline: 0;
}
.div_corto{
    width: 48%;
}
/* SWIPER CUADRADO PEQUEÑO */
.mySwiper_cuadrado{
    height: 60%;
    .swiper{
        width: 100%;
        height: 100%;
    }
    .swiper-slide {
        text-align: justify;
        font-size: 1rem;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .swiper-pagination {
      bottom: 25% !important;
    }
    .swiper-pagination-bullet{
        background: var(--verde-ait);
        width: 10px;
        height: 10px;
        opacity: 0.5;
    }
    .swiper-pagination-bullet-active {
        background-color: var(--verde-ait);
        width: 13px;
        height: 13px;
        opacity: 1;
    }
    .numero{
        font-size: 5.2rem;
        font-family: ruda-bold;
        font-weight: bold;
        color: #ffffff;
        margin: 16px 0 0 0;
    }
    p{
        font-size: 18px;
        color:#ffffff !important;

    }
    h5{
        color: #ffffff !important;
        font-size: 1.5rem;

    }
    .row{
      width: 100%;
    }
}
/* SWIPER CUADRADO PEQUEÑO */
.center_movil{
  padding: 0 5% 0 0;
  text-align: left;
  text-align: -webkit-left;
  margin-bottom: 5%;
}
#img_carrera{
     transition: all 0.5s ease-in-out;
     border-radius: 0 15px 15px 0;
     -webkit-border-radius: 0 15px 15px 0;
     height: 100%;
     max-height: 100%;
     object-fit: contain;
     display: block;
}
.div_boton{
    position: absolute;
    bottom: 10%;
    left: 41%
}
ul li{
    color: var(--azul-ait);
}
li::marker {
  color:  var(--azul-ait);
}
.banner_adn{
    padding-bottom: 5%;
    background-color: var(--azul-ait);

}
/* estilos adn */
.mySwiper_adn{
    .swiper {
      width: 100%;
      height: 100%;
    }

    .swiper-slide {
      text-align: center;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .swiper-slide img {
      display: block;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
}
.div_adn{
    position: absolute;
    width: 29%;
    padding: 1%;
    height: 300px;
    z-index: 2;
    /* background-color: rgba(6, 39, 66, 0.6)!important; */
    top: -9%;
    text-align: center;
    .texto{
        line-height: 1;
        color: #ffffff;
        font-size: 16px;
    }
    .img_circulo{
        width: 60px;
        aspect-ratio: 1/1;
        object-fit: contain;
    }
    .espacio{
        height: 20px;
    }
    .indicador{
        width: 30px;
        aspect-ratio: 1/1;
        object-fit: contain;
    }
    .contenido_azul{
        background-color: rgba(29, 90, 125, 0.5)!important;
        border-radius: 15px;
        padding: 1rem;
    }
    
}
.adn1{
    left: 2%;
    top: 30%;
}
.adn2{
    left: 23%;
    opacity: 0;
    top: 30%;

}
.adn3{
    right: 26%;
    opacity: 0;
    top: 30%;


}
.adn4{
    right: 5%;
    opacity: 0;
    top: 30%;


}
/* estilos adn */
/* SSCROLL SECTIONS Y */
.center_movil{
    padding: 0 0 0 3%
}
.img_recursos{
    border-radius: 30px;
    transition: all 0.5s ease-in-out;
}
.flecha_gris{
    margin-left:55%
}
@media not all and (min-resolution: 0.001dpcm) {
    #img_carrera{
        height: 250px !important;
        object-fit: contain;
    }
}
@media (hover: hover) {
     .accordion-collapse{
        ul li:hover{
                background-color: var(--azul-claro);
                cursor: pointer;
                a{
                    color:#ffffff !important;
                }
            }
     }
    
}
@media (width > 1500px) {
    .img_persona {
        position: absolute;
        top: 23%;
        left: 41%;
        width: 23%;
        height: auto;
    }
    .div_boton{
        left: 45%;
    }
}
@media (width <= 999px) {
    
    .img_persona{
        position: unset;
    }
    .div_conocimientos{
        overflow-y:auto;
    }
    .banner2{
        text-align: center;
        text-align: -webkits-center;
    }
    .centrar_movil{
        justify-content: center;
    }
    .texto_derecha{
        text-align: center;
    }
    .centrar_texto_movil{
        text-align: center;
        text-align: -webkits-center;
    }
    .persona{
        width: 50%;
        margin-top: 20%;
        transition: all 0.5s ease-in-out;
    }
    .margen_descarga{
        margin-top: 15%;
    }
    .banner7{
        margin-bottom: -10%;
    }
    .mySwiper_cuadrado{
    /* height: 100%; */
    .numero{
      margin: 0;
    }
    .center_movil{
      align-content: center;
    }
  }
  
}

@media (width <= 768px) {
  
}
@media (width <= 600px) {
    .banner{
        align-items: unset;
        height: 60dvh;
        .contenido_banner{
            margin-top: 25%
        }
    }
    .banner2, .banner4 , .banner6 {
        background-image: url('imagenes/carreras/textura_movil.png');
        background-repeat: no-repeat;
        background-position: top;
        background-size: contain;
    }
    .boton_verde{
        width: 100%;
    }
    .mySwiper_cuadrado{
        margin-top: 10%;
        .swiper-slide{
            margin-bottom: 10%;
        }
        .numero{
            position: relative;
            margin-top: -40%;
        }
    }
    .img_persona{
        width: 100%;
    }
    .div_boton{
        bottom: unset;
        left: 5%;
        top: 40%;
        width: 90%;
    }
    .persona{
        margin-top: 35%;
    }
    .div_corto{
        width: 100%;
    }
    .flecha_gris{
        margin-left: 20%;
    }
    .persona{
        margin-top: 20%;
        width: 100%;
    }
    .banner5{
        height: 70dvh;
        video{
            height: inherit;
            object-fit: cover;
        }
    }
    .div_adn{
        width: 65%;
    }
    .adn1, .adn2{
        left: unset;
    }
    .adn3, .adn4{
        right: unset;
    }
     .margen_descarga{
        margin-top: 30%;
    }
     .banner7{
        margin-bottom: -17%;
        .boton_verde{
            width: 100% !important;
        }
    }
    .img_insignias{
        width: 100%;
        height: 60px;
        object-fit: contain;
    }
    .banner3{
        .boton_verde{
            width: 100%;
            left: 3%;
            position: relative;
        }
    }
    .banner4{
        .boton_verde{
            width: 100% !important;
        }
    }s
    .banner6{
        .boton_verde{
            width: 100%;
        }
    }
    #img_carrera{
        width: 400px;
        height: 230px;
        object-fit: cover;
    }


}
@media (width <= 500px) {
    /* .persona{
        margin-top: 65%;
    } */
    scrollmagic-pin-spacer{
        height: 300px;
    }
}
@media (height <= 700px) {
    /* .div_adn{
        width: 29%;
    } */
}

</style>
<body>
    <h1 style="display: none;">Impulsa tu Carrera TI con AIT</h1>
    <div class="container-fluid px-3" id="navegador"></div>
    <div class="container-fluid g-0">

        <div class="row g-0 justify-content-center banner">
            <!-- <img src="imagenes/carreras/banner1.svg" class="img-fluid img_banner" alt=""> -->

            <!-- <picture>
                <source srcset="" media="(max-width: 600px)">
            </picture> -->
            <div class="row g-0 justify-content-center contenido_banner ">
                <div class="col-lg-7" style="text-align: center;">
                    <h1 class="titulos_banner">Construye tu Futuro en AIT</h1>
                    <h5 style="color: #ffffff;" class="mt-5">Impulsa tu carrera en tecnología con oportunidades únicas y un equipo que está
                         transformando la industria TI</h5>
                </div>

            </div>
        </div>

        <div class="row g-0 justify-content-center banner2">
            <div class="col-lg-10 mt-5" style="position: relative;">

                <div class="row g-0 mt-5 justify-content-center" style="text-align: center;" >
                    <div class="col-10 col-md-10 col-lg-10">
                        <h1 style="color: var(--azul-ait) !important;">¿Por qué formar parte de AIT?</h1>
                        <h5 style="color: var(--azul-claro);">En AIT, no solo ofrecemos un empleo, 
                            sino una plataforma de crecimiento para potenciar tu talento y asegurar
                             tu desarrollo profesional.</h5>
                    </div>
                </div>
                <img src="imagenes/carreras/persona_ait.png" class="img_persona" alt="">
                <div class="row g-0 div_boton  justify-content-center" >
                        <div class="col-lg-auto">
                            <a href="nosotros.html">
                                <button type="button" class="btn boton_verde">Descubre más sobre AIT</button>
                            </a>
                        </div>
                </div>

                <div class="row g-0 centrar_movil my-3 my-lg-5">
                    <div class="col-10 col-md-10 col-lg-5 ">
                        <div class="row g-0">
                            <div class="col-lg-10">
                                <h5 style="color: var(--verde-ait);">Crecimiento y Desarrollo Profesional</h5>
                            </div>
                             <div class="col-lg-10">
                                    <ul class="list-unstyled">
                                        <li>Programas de formación y certificaciones.</li>
                                        <li>Oportunidades de crecimiento dentro de la empresa.</li>
                                    </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2"></div>
                    <div class="col-12 col-md-10 col-lg-5 texto_derecha">
                        <div class="row g-0 justify-content-end">
                            <div class="col-lg-12">
                                <h5 style="color: var(--verde-ait);">Flexibilidad y Bienestar</h5>
                            </div>
                             <div class="col-lg-11">
                                    <ul class="list-unstyled" style="list-style-position: inside;">
                                        <li>Modalidades híbridas y remotas disponibles.</li>
                                        <li>Acceso a programas de salud física y mental.</li>
                                    </ul>
                            </div>
                        </div>
                    </div>
                    
                </div>

                <div class="row g-0 centrar_movil mt-0 mt-lg-5">
                    <div class="col-11 col-md-10 col-lg-5">
                        <div class="row g-0">
                            <div class="col-lg-12">
                                <h5 style="color: var(--verde-ait);">Beneficios y Prestaciones Superiores</h5>
                            </div>
                             <div class="col-lg-10">
                                <p  style="color:var(--azul-ait);"> </p>
                                <ul class="list-unstyled">
                                    <li>Seguro de gastos médicos mayores.</li>
                                    <li>Prestaciones superiores a la ley.</li>
                                    <li>Convenios exclusivos y descuentos.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2"></div>
                    <div class="col-12 col-md-10 col-lg-5 texto_derecha" >
                        <div class="row g-0 justify-content-end">
                            <div class="col-lg-12">
                                <h5 style="color: var(--verde-ait);">Innovación y Cultura</h5>
                            </div>
                             <div class="col-lg-10">
                                    <ul class="list-unstyled" style="list-style-position: inside;">
                                        <li>Colabora con empresas líderes en TI.</li>
                                        <li>Ambiente inclusivo y de respeto.</li>
                                        <li>Registro REPSE cumplimiento normativo.</li>
                                    </ul>
                            </div>
                        </div>
                    </div>
                    
                </div>


                
            </div>
            
        </div>


        <div class="row g-0 mt-5 justify-content-center banner3">
            <div class="col-lg-12 my-5">
                <div class="row g-0 my-3 ">
                    <div class=" col-11 col-md-10 col-lg-5 ">
                       <img src="" id="img_carrera" class="img-fluid" alt="">
                    </div>
                    <!-- <div class="col-md-0 col-lg-1 order-lg-2"></div> -->
                    <div class=" col-10 col-md-10 col-lg-6 mt-3 mt-lg-0 ms-4   mx-lg-5">
                        <div class="row g-0">
                            <div class="col-lg-12">
                                <h2 style="color: #ffffff;">Tu próximo empleo en 4 sencillos pasos</h2>
                            </div>
                        </div>
                        <div class="row g-0">
                            <div class="swiper mySwiper_cuadrado">
                                  <div class="swiper-wrapper">
                                  <div class="swiper-slide">
                                      <div class="row g-0 justify-content-center mb-5">
                                          <div class="col-2 col-lg-1">
                                              <p class="numero">1</p>
                                          </div>
                                          <div class="col-10 col-lg-11 mt-0 mt-lg-4 center_movil">
                                              <h5 style="color: var(--azul-ait);">Encuentra tu vacante</h5>
                                              <p>Explora nuestras oportunidades y elige la que mejor se adapta a tu perfil.</p>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="swiper-slide">
                                      <div class="row g-0 justify-content-center mb-5">
                                          <div class="col-2 col-lg-1">
                                              <p class="numero">2</p>
                                          </div>
                                          <div class="col-10 col-lg-11 mt-0 mt-lg-4 center_movil">
                                              <h5 style="color: var(--azul-ait);">Envía tu CV  </h5>
                                              <p>Explora nuestras oportunidades y elige la que mejor se adapta a tu perfil.</p>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="swiper-slide">
                                      <div class="row g-0 justify-content-center mb-5">
                                          <div class="col-2 col-md-2 col-lg-1">
                                              <p class="numero">3</p>
                                          </div>
                                          <div class="col-10 col-md-10 col-lg-11 mt-0 mt-lg-4 center_movil">
                                              <h5 style="color: var(--azul-ait);">Validación de perfil</h5>
                                              <p>Nuestro equipo revisará tu información y te contactará si cumples con los requisitos.</p>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="swiper-slide">
                                      <div class="row g-0 justify-content-center mb-5">
                                          <div class="col-2 col-md-2 col-lg-1">
                                              <p class="numero">4</p>
                                          </div>
                                          <div class="col-10 col-md-10  col-lg-11 mt-0 mt-lg-4 center_movil">
                                              <h5 style="color: var(--azul-ait);">Proceso de entrevista</h5>
                                              <p >Participa en entrevistas técnicas y personales para evaluar tu ajuste con la vacante y la cultura de AIT y sus socios comerciales.</p>
                                          </div>
                                      </div>
                                  </div>

                                  </div>
                                  <div class="swiper-pagination"></div>
                            </div>
                             

                        </div>
                        <div class="row g-0 justify-content-center  centrar_texto_movil">
                            <div class="col-lg-auto">
                                <a href="mailto:Postulate@ait.mx">
                                    <button type="button" class="btn boton_verde" style="background-color: var(--verde-claro) !important">Postulate ahora</button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>


        <div class="row g-0 justify-content-center banner4" id="postulate">
            <div class="col-lg-10 my-5">
                <div class="row g-0 my-5  justify-content-center center_movil">
                    <div class="col-10 col-md-10 col-lg-6">
                        <div class="row g-0">
                            <h3 style="color: var(--azul-ait);">Explora nuestras vacantes</h3>
                            <p style="color: var(--azul-claro); margin: 0;">Encuentra oportunidades alineadas con tus 
                                habilidades y aspiraciones. </p>
                            <p style="color: var(--azul-claro);">Consulta las vacantes disponibles y aplica hoy mismo.</p>
                        </div>
                        <!-- Swiper -->
                            <div class="swiper mySwiper_vacantes">
                                <div class="swiper-wrapper">
                                    <?php
                                        if (isset($resultado)) {
                                            foreach ($resultado as $row){
                                               
                                    ?>
                                    <div class="swiper-slide">
                                        <div class="row g-0 w-100 justify-content-center">
                                            <div class="col-lg-12 div_vacante">
                                                <p><?php echo $row['posicion']; ?></p>
                                            </div>
                                            <div class="col-lg-12 div_vacante" style="cursor: pointer">
                                                 <a  name="conocimientos" value="<?php echo $row['id_vacante']; ?>" style="text-decoration: none;color: var(--azul-ait);">
                                                    Conocimientos requeridos
                                                 <img src="imagenes/carreras/flecha_gris.svg" width="10px" class="flecha_gris"  alt="">

                                                 </a>
                                            </div>
                                            <div class="row g-0 w-100 justify-content-between ">
                                                <div class=" div_vacante div_corto">
                                                    <p><?php echo $row['modalidad']; ?></p>
                                                </div>
                                                <div class=" div_vacante div_corto">
                                                    <p><?php echo $row['horario']; ?></p>
                                                </div>
                                            </div>
                                            <div class="row g-0 w-100 justify-content-between">
                                                <div class=" div_vacante div_corto">
                                                    <p><?php echo $row['anos_experiencia']; ?> </p>
                                                </div>
                                                <div class=" div_vacante div_corto">
                                                    <p><?php echo $row['salario']; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <?php }} ?>
                                   
                                </div>
                                <div class="swiper-pagination"></div>
                            </div>

                        <h5 style="color: var(--azul-ait);">¿No encuentras la vacante de acuerdo a tu perfil?</h5>
                        <p style="color: var(--azul-claro);"> Envíanos tu CV y ​​te contactaremos cuando haya una oportunidad que coincida con tu perfil.</p>
                        <div class="row g-0 mb-5 texto_derecha">
                            <div class="col-lg-auto">
                                <a href="https://ait.zohorecruit.com/jobs/Vacantes-AIT" target="_blank">
                                <button type="button" class="btn boton_verde" style="background-color: var(--azul-ait) !important; color: #ffffff !important; width: 100% !important">Descubre más vacantes</button>
                                </a> 
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-1"></div>
                    <div class="col-10 col-md-10 col-lg-5 centrar_texto_movil d-none d-md-block d-lg-block">
                        <!-- <img src="" class="img-fluid persona" alt=""> -->
                         <!-- Swiper -->
                            <div class="swiper mySwiper_vacantes" style="height: 90%">
                                <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <img src="imagenes/carreras/personas/vacantes.webp" class="persona" alt="">
                                </div>
                                <div class="swiper-slide">
                                    <img src="imagenes/carreras/personas/vacantes2.webp" class="persona" alt="">
                                </div>
                                <div class="swiper-slide">
                                    <img src="imagenes/carreras/personas/vacantes3.webp" class="persona" alt="">
                                </div>
                                <div class="swiper-slide">
                                    <img src="imagenes/carreras/personas/vacantes4.webp" class="persona" alt="">
                                </div>
                                <div class="swiper-slide">
                                    <img src="imagenes/carreras/personas/vacantes5.webp" class="persona" alt="">
                                </div>
                                <div class="swiper-slide">
                                    <img src="imagenes/carreras/personas/vacantes6.webp" class="persona" alt="">
                                </div>
                                <div class="swiper-slide">
                                    <img src="imagenes/carreras/personas/vacantes10.webp" class="persona" alt="">
                                </div>
                                <div class="swiper-slide">
                                    <img src="imagenes/carreras/personas/vacantes8.webp" class="persona" alt="">
                                </div>
                                <div class="swiper-slide">
                                    <img src="imagenes/carreras/personas/vacantes9.webp" class="persona" alt="">
                                </div>
                                </div>
                                <!-- <div class="swiper-pagination"></div> -->
                            </div>
                         <!-- swiper personas -->
                        <div class="row g-0 mt-3 mt-lg-0 justify-content-center">
                            <div  class="col-12 col-lg-auto">
                                <a href="mailto:postulate@ait.mx" target="_blank">
                                <button type="button" class="btn boton_verde boton_cv">Enviar CV</button>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>


        <div class="row g-0  justify-content-center  banner5">
           <video width="100%" height="100%" autoplay muted loop playsinline webkit-playsinline  >
                <source src="videos/video2.mp4" type="video/mp4">
                <source src="" type="video/ogg">
                Your browser does not support the video tag.
            </video>
            <div class="row g-0 justify-content-center contenido_banner ">
                <div class="col-10 col-lg-7" style="text-align: center;">
                    <h1 style="color: #ffffff;">Conoce AIT Desde Adentro</h1>
                    <h5 style="color: #ffffff;" class="mt-5">Cada colaborador es parte esencial de nuestra misión tecnológica.</h5>
                    <h5 style="color: #ffffff;"> Descubre más sobre: Nuestra cultura y valores.</h5>
                    <div class="row g-0 mt-5 justify-content-center">
                        <div class="col-lg-auto">
                            <a href="nosotros.html#equipoait">
                            <button type="button" class="btn boton_verde" style="background-color: var(--verde-claro) !important">Explora nuestra comunidad</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-0 justify-content-center banner_adn">
            <div class="row g-0 my-5 justify-content-center " >
                <div class="col-lg-10 my-3" >
                    
                </div>
                <div class="col-lg-12 my-5" id="trigger1"  >
                     <div class="row g-0 justify-content-center" id="pin"  style="position: relative; margin: -6% 0 0 0" >
                        <div class="row g-0 justify-content-center text-center">
                            <div class="col-lg-10 mb-5">
                                <h1 class="mb-3" style="color: var(--verde-claro);">Nuestra cultura y valores</h1>
                            </div>
                    </div>
                        <div class="div_adn adn1" >
                            <div class="row g-0 justify-content-center">
                                <img src="imagenes/nosotros/adn/positiva.svg" class="img_circulo" alt="">
                            </div>
                            <div class="espacio"></div>
                            <div class="row g-0 justify-content-center">
                                <div class="col-lg-12 mb-3">
                                        <img src="imagenes/nosotros/adn/bullet.svg" class="indicador" alt="">
                                </div>
                                <div class="col-lg-10 contenido_azul">
                                    <div class="row g-0 justify-content-center ">
                                        <h5 style="color: #ffffff; font-weight: bold;"> 
                                            Actitud Positiva <br> Siempre Sumar
                                        </h5>
                                    </div>
                                    <div class="row g-0 justify-content-center">
                                        <p class="texto" >Creemos en el poder de la colaboración y el optimismo.Nuestro objetivo es "sumar" en cada interacción con clientes, candidatos y colegas.</p>
                                       
                                    </div>
                                </div>
                                
                            </div>
                        </div> 

                        <div class="div_adn adn2">
                            <div class="row g-0 justify-content-center">
                                <img src="imagenes/nosotros/adn/respeto.svg" class="img_circulo" alt="">
                            </div>
                            <div class="espacio"></div>
                            <div class="row g-0 justify-content-center">
                                <div class="col-lg-12 mb-3">
                                        <img src="imagenes/nosotros/adn/bullet02.svg" class="indicador" alt="">
                                </div>
                                <div class="col-lg-10 contenido_azul">
                                    <div class="row g-0 justify-content-center ">
                                        <h5 style="color: #ffffff; font-weight: bold;"> 
                                            Respeto
                                        </h5>
                                    </div>
                                    <div class="row g-0 justify-content-center">
                                        <p class="texto">Valoramos la diversidad, la inclusión y el trato digno a todos en nuestra sociedad.</p>
                                    </div>
                                </div>
                                
                            </div>
                        </div> 

                        <div class="div_adn adn3">
                            <div class="row g-0 justify-content-center">
                                <img src="imagenes/nosotros/adn/mejora.svg" class="img_circulo" alt="">
                            </div>
                            <div class="espacio"></div>
                            <div class="row g-0 justify-content-center">
                                <div class="col-lg-12 mb-3">
                                        <img src="imagenes/nosotros/adn/bullet03.svg" class="indicador" alt="">
                                </div>
                                <div class="col-lg-10 contenido_azul">
                                    <div class="row g-0 justify-content-center ">
                                        <h5 style="color: #ffffff; font-weight: bold;"> 
                                            Mejora Continua <br> Ser Mejor Cada Día
                                        </h5>
                                    </div>
                                    <div class="row g-0 justify-content-center">
                                        <p class="texto">Nos impulsa el deseo constante de superarnos, mejorando nuestras habilidades, servicios y procesos para mantenernos a la vanguardia.</p>
                                    </div>
                                </div>
                                
                            </div>
                        </div> 

                        <div class="div_adn adn4">
                            <div class="row g-0 justify-content-center">
                                <img src="imagenes/nosotros/adn/excelencia.svg" class="img_circulo" alt="">
                            </div>
                            <div class="espacio"></div>
                            <div class="row g-0 justify-content-center">
                                <div class="col-lg-12 mb-3">
                                        <img src="imagenes/nosotros/adn/bullet04.svg" class="indicador" alt="">
                                </div>
                                <div class="col-lg-10 contenido_azul">
                                    <div class="row g-0 justify-content-center ">
                                        <h5 style="color: #ffffff; font-weight: bold;"> 
                                            Excelencia en el <br> Servicio al Cliente
                                        </h5>
                                    </div>
                                    <div class="row g-0 justify-content-center">
                                        <p class="texto">Nos esforzamos por brindar una experiencia excepcional, entendiendo las necesidades de nuestros clientes y superando sus expectativas.</p>
                                    </div>
                                </div>
                                <!-- <div class="col-lg-6"></div> -->

                                
                            </div>
                        </div> 


                        <!-- <img src="imagenes/nosotros/adn1.png" alt=""> -->
                         <!-- Swiper ADN-->
                        <div class="swiper mySwiper_adn">
                            <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="imagenes/nosotros/adn/adn-01.png" class="img-fluid " alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="imagenes/nosotros/adn/adn-02.png" class="img-fluid" alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="imagenes/nosotros/adn/adn-03.png" class="img-fluid" alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="imagenes/nosotros/adn/adn-04.png" class="img-fluid" alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="imagenes/nosotros/adn/adn-05.png" class="img-fluid" alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="imagenes/nosotros/adn/adn-06.png" class="img-fluid" alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="imagenes/nosotros/adn/adn-07.png" class="img-fluid" alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="imagenes/nosotros/adn/adn-08.png" class="img-fluid" alt="">
                            </div>
                            </div>
                            <!-- <div class="swiper-pagination"></div> -->
                        </div>
                         <!-- Swiper ADN-->

                    </div>
                </div>
             </div>

        </div>









        <div class="row g-0  justify-content-center banner6">
            <div class="col-10 col-lg-10 pt-5 py-lg-5">
                <div class="row g-0 mt-5" >
                    <div class="col-12 col-md-10 col-lg-7">
                        <h1 style="color: var(--verde-ait);">Prepárate para destacar</h1>
                        <p style="color: var(--azul-claro);">Sabemos que la búsqueda de empleo en tecnología es competitiva. Por eso, te ofrecemos recursos exclusivos para potenciar tu perfil profesional: </p>
                    </div>
                </div>
                <div class="row g-0 my-5 justify-content-center">
                    <div class="col-12 col-md-10 col-lg-6" style="height: 350px;">
                        <div class="row g-0">
                           <div class="accordion accordion-flush" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Ebooks
                                    </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                       <ul class="list-unstyled">
                                            <li onclick="ebooksDescarga(0);">
                                                <a href="#!" >Guia mejorar tu CV</a>
                                            </li>
                                            <li onclick="ebooksDescarga(1);">
                                                <a href="#!">Estrategias efectivas para dar retroalimentacion</a>
                                            </li>
                                            <li onclick="ebooksDescarga(2);">
                                                <a href="#!">Panorama 2025 Talento TI</a>
                                            </li>
                                            <li onclick="ebooksDescarga(3);">
                                                <a href="#!">Medir ROI</a>
                                            </li>
                                            <li onclick="ebooksDescarga(4);">
                                                <a href="#!">Tendencias TI 2025</a>
                                            </li>
                                       </ul>
                                    </div>
                                    </div>
                                </div>
                                <!-- <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Plantillas
                                    </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                       <ul class="list-unstyled">
                                            <li>
                                                <a href="#!">Plantillas</a>
                                            </li>
                                            <li>
                                                <a href="#!">Plantillas</a>
                                            </li>
                                            <li>
                                                <a href="#!">Plantillas</a>
                                            </li>
                                            <li>
                                                <a href="#!">Plantillas</a>
                                            </li>
                                            <li>
                                                <a href="#!">Plantillas</a>
                                            </li>
                                       </ul>
                                    </div>
                                    </div>
                                </div> -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Infografías
                                    </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <ul class="list-unstyled">
                                            <li  onclick="infografiaDescarga(0);">
                                                <a href="#!">Como crear objetivos comerciales</a>
                                            </li>
                                            <li onclick="infografiaDescarga(1);">
                                                <a href="#!">Tips para preparar una entrevista</a>
                                            </li>
                                            <li onclick="infografiaDescarga(2);">
                                                <a href="#!">11 Soluciones inteligentes para minimizar los costos TI</a>
                                            </li>
                                            <li onclick="infografiaDescarga(3);">
                                                <a href="#!">Errores comunes de DevSecOps</a>
                                            </li>
                                            <li onclick="infografiaDescarga(4);">
                                                <a href="#!">Por qué el staffing TI es la mejor opción para tu empresa</a>
                                            </li>
                                       </ul>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-1"></div>
                    <div class="col-12 col-md-10 col-lg-5  margen_descarga">
                        <img src="" class="img-fluid img_recursos" alt="">
                        <div class="row g-0 my-3 justify-content-center centrar_texto_movil ">
                            <div class="col-12 col-lg-auto">
                                <a href="" id="descarga_recursos" download>
                                    <button type="button" class="btn boton_verde">Descarga este contenido</button>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>


        <div class="row g-0 mt-0 mt-lg-5 justify-content-center banner7">
            <div class=" col-lg-10 mt-5 mb-3 ">
                <div class="row g-0  justify-content-center" style="text-align: center;" >
                    <div class="col-10 col-lg-10">
                        <!-- <h1 style="color: var(--verde-ait);">Reconocimientos e insignias</h1> -->
                        <h4 style="color:#ffffff; margin-top: 5%;">Nuestro compromiso con el talento TI ha sido reconocido en múltiples ocasiones, consolidándonos como un referente en el sector tecnológico.</h4>
                    </div>
                </div>
            </div>
            <div class="row g-0 my-3">
                <!-- Swiper automatico derecha a izquierda-->
                  <div class="swiper mySwiper_insignia">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="imagenes/nosotros/cer1.svg" class="img_insignias" alt="">
                        </div>
                        <div class="swiper-slide">
                            <img src="imagenes/nosotros/cer2.svg" class="img_insignias" alt="">
                            
                        </div>
                        <div class="swiper-slide">
                            <img src="imagenes/nosotros/cer3.svg" class="img_insignias" alt="">

                        </div>
                        <div class="swiper-slide">
                            <img src="imagenes/nosotros/cer4.svg" class="img_insignias" alt="">

                        </div>
                        <div class="swiper-slide">
                            <img src="imagenes/nosotros/cer5.svg" class="img_insignias" alt="">
                        </div>
                         <div class="swiper-slide">
                            <img src="imagenes/nosotros/cer6.svg" class="img_insignias" alt="">
                        </div>
                         <div class="swiper-slide">
                            <img src="imagenes/nosotros/cer7.svg" class="img_insignias" alt="">
                        </div>
                    </div>
                    
                </div>
                <!-- Swiper automatico -->
            </div>
            <div class="row g-0  justify-content-center" style="text-align: center;" >
                    <div class="col-10 col-lg-7">
                        <h4 style="color:#ffffff; margin-top: 5%;">En AIT, tu talento impulsa la transformación digital. Únete a un equipo innovador y lleva tu carrera al siguiente nivel.</>
                    </div>
            </div>
            <div class="row g-0 my-3 mb-5 justify-content-center centrar_texto_movil">
                <div class="col-10 col-lg-auto">
                    <a href="contacto.html#formulario">
                        <button type="button" class="btn boton_verde">Únete a AIT hoy</button>
                    </a>
                </div>
            </div>
        </div> 
       










        <div class="row g-0" id="descarga"></div>

    </div>
    <div class="container-fluid g-0" id="footer"></div>
    <!-- Modal CONOCIMIENTOS -->
    <div class="modal fade" id="exampleModalConocimientos" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable ">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title posicion" id="exampleModalLabel" style="color: var(--azul-ait);"></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
              <!-- <textarea readonly class="div_conocimientos" id="conocimientos"></textarea> -->
              <div class="div_conocimientos" id="conocimientos" >

              </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" style="background-color:var(--verde-ait); border-color: var(--verde-ait);" data-bs-dismiss="modal">Cerrar</button>
        </div>
        </div>
    </div>
    </div>

</body>

<script src="js/swiper_autoplay.js" ></script>
<script>
    $("#navegador").load("nav.html");
    $("#footer").load("footer.html");
    $("#descarga").load("descarga.html");
    
    // $(".persona").attr("src","imagenes/carreras/personas/vacantes.png");
        var swiper_vacantes = new Swiper(".mySwiper_vacantes", {
      slidesPerView: 1,
      spaceBetween: 30,
        loop: true,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
       autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
    });
    // const imagePaths = [
    //     "imagenes/carreras/personas/vacantes.png",
    //     "imagenes/carreras/personas/vacantes2.png",
    //     "imagenes/carreras/personas/vacantes3.png",
    //     "imagenes/carreras/personas/vacantes4.png",
    //     "imagenes/carreras/personas/vacantes5.png",
    //     "imagenes/carreras/personas/vacantes6.png",
    //     "imagenes/carreras/personas/vacantes8.png",
    //     "imagenes/carreras/personas/vacantes9.png",
    //     "imagenes/carreras/personas/vacantes10.png",
    // ];
    // swiper_vacantes.on('slideChangeTransitionEnd', function () {
    //     const randomIndex = Math.floor(Math.random() * imagePaths.length);
    //     const randomImage = imagePaths[randomIndex];
    //     $(".persona").attr("src", randomImage);
    // });




    // SWIPER
     const swiper_cuadrado = new Swiper(".mySwiper_cuadrado", {
      slidesPerView: 1,
      spaceBetween: 30,
        loop: true,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
       autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
    });
    $("#img_carrera").attr("src","imagenes/carreras/vacantes/busqueda.webp");
    const images = [
    "imagenes/carreras/vacantes/busqueda.webp",
    "imagenes/carreras/vacantes/cv.webp",
    "imagenes/carreras/vacantes/validacion.webp",
    "imagenes/carreras/vacantes/entrevista.webp"
    ];

    swiper_cuadrado.on('slideChangeTransitionStart', function () {
         const index = swiper_cuadrado.realIndex;
        // console.log("Slide:", index);
        
        if (images[index]) {
            $("#img_carrera").attr("src", images[index]);
        }
    });
    swiper_cuadrado.autoplay.stop();
    // Usamos IntersectionObserver
    const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
        swiper_cuadrado.autoplay.start();
        } else {
        swiper_cuadrado.autoplay.stop();
        }
    }); 
    }, {
    threshold: 0.5 // Empieza cuando el 50% del swiper está visible
    });

    // Observamos el swiper
    observer.observe(document.querySelector('.mySwiper_cuadrado'));
    // SWIPER AUTOMATICO DERECHA IZQUIERDA
    var swiper = new Swiper(".mySwiper_insignia", {
        // spaceBetween: 10,
        freeMode: true,
        loop: true,
        speed: 3000,
        // slidesPerView: 6,
        autoplay: {
            delay: 0,
            disableOnInteraction: false,
        },
         breakpoints: {
            0: { slidesPerView: 2, spaceBetween: 20 },
            600: { slidesPerView: 2, spaceBetween: 20 },
            999: { slidesPerView:6, spaceBetween: 10 },
            1300: { slidesPerView: 5, spaceBetween: 10 },
        },
      
    }); 
// SWIPER AUTOMATICO DERECHA IZQUIERDA



     var swiper_adn = new Swiper(".mySwiper_adn", {
        loop: true,
        speed: 2000,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        breakpoints: {
          700: {
            slidesPerView: 5.5,
            spaceBetween: 0,
          },
          768: {
            slidesPerView: 4.5,
            spaceBetween: 0,
          },
          1024: {
            slidesPerView: 4.5,
            spaceBetween: 0,
          },
        },
    });


     // ANIMACION ADN
     var anchoVentana = window.innerWidth;
    var altoVentana = window.innerHeight;

    window.offset = 0;

    if (altoVentana <= 700) {
        window.offset = 90;
    } else if (altoVentana <= 700) {
        window.offset = 107;
    } else if (anchoVentana <= 700) {
        window.offset = 200;
    } else {
        window.offset = 0;
    }
    console.log(window.offset);
    window.addEventListener('resize', function() {
        var anchoVentana = window.innerWidth;
        var altoVentana = window.innerHeight;

        if (altoVentana <= 700) {
            window.offset = 90;
        } else if (altoVentana <= 700) {
            window.offset = 107;
        } else if (anchoVentana <= 700) {
            window.offset = 200;
        } else {
            window.offset = 0;
        }

        console.log("Nuevo offset en resize:", window.offset);
    });
    var controller = new ScrollMagic.Controller();
    var tween= gsap.timeline();
    // var duracion= 100%;
    var tiempo = 2;
    tween.add(() => swiper_adn.slideNext());
    tween.add(TweenMax.to(".adn1", tiempo, { autoAlpha: 0 }));
    tween.add(() => swiper_adn.slideNext());
    tween.add(TweenMax.to(".adn2", tiempo, { autoAlpha: 1 }));
    tween.add({}, {duration: 4});// espera 2 segundos
    tween.add(() => swiper_adn.slideNext());
    tween.add(TweenMax.to(".adn2", tiempo, { autoAlpha: 0 }));
    tween.add(() => swiper_adn.slideNext());
    tween.add(TweenMax.to(".adn3", tiempo, { autoAlpha: 1 }));
    tween.add({}, {duration: 4});// espera 2 segundos
    tween.add(() => swiper_adn.slideNext());
    tween.add(TweenMax.to(".adn3", tiempo, { autoAlpha: 0 }));
    tween.add(() => swiper_adn.slideNext());
    tween.add(TweenMax.to(".adn4", tiempo, { autoAlpha: 1 }));
    tween.add({}, {duration: 4});// espera 2 segundos
    tween.add(() => swiper_adn.slideNext());
    var scene = new ScrollMagic.Scene({
        triggerElement: "#trigger1",
        duration: "150%", 
        offset: window.offset,
        triggerHook: 0.5
    })
    .setTween(tween)
    .setPin("#pin")   
    // .addIndicators() 
    .addTo(controller);
    // ANIMACION ADN

    //AJAX ver conocimientos
    $('[name="conocimientos"]').on('click', function(e){
        e.preventDefault();
        var parametros = {
                "id_vacante" : $(this).attr('value')
        };
        $.ajax({
                data:  parametros, //datos que se envian a traves de ajax
                url:   'login/conocimientos.php', //archivo que recibe la peticion
                type:  'post', //método de envio
                beforeSend: function () {
                        $("#respuesta").html("Procesando, espere por favor...");
                },
                success:  function (response) { //una vez que el archivo recibe el request lo procesa y lo devuelve
                        // $("#respuesta").html(response.toString());
                        try {
                            const row = JSON.parse(response);
                            $('.posicion').text(row['posicion']);
                            $('#conocimientos').text(row['conocimientos']);
                            $(".div_conocimientos").each(function() {
                                var str = $(this).text().trim(); // Obtener el texto
                                var lines = str.split(/\.\s*/); // Dividir por punto + espacio opcional
                                lines = lines.filter(line => line.trim().length > 0); // Eliminar líneas vacías

                                for (var i = 0; i < lines.length; i++) {
                                    lines[i] = ' <p style="color: var(--azul-ait);"><span style="color: green;">•</span>' + lines[i].trim() + '.</p>';
                                }

                                var finalStr = lines.join("");
                                $(this).html(finalStr); // Insertar nuevo HTML
                            });
                            $('#exampleModalConocimientos').modal('show');
                        } catch (error) {
                            console.error("Error al analizar JSON:", error);
                            // Manejo de errores aquí...
                        }
                        
                }
        });
    });

    // DESSCARGAR EBOOKS
    $(".img_recursos").attr("src", "imagenes/ebooks/cv.jpg");
    $("#descarga_recursos").attr("href", "imagenes/ebooks/240131_GuiaMejorarCV.pdf")

    function  ebooksDescarga(numero){
        const images = [
        "imagenes/ebooks/cv.jpg",
        "imagenes/ebooks/estrategia.jpg",
        "imagenes/ebooks/panorama2025.jpg",
        "imagenes/ebooks/roi.jpg",   
        "imagenes/ebooks/tendencias.jpg",   
        ];
        const links = [
        "imagenes/ebooks/240131_GuiaMejorarCV.pdf",
        "imagenes/ebooks/240821_Ebook_Estrategias_efectivas_para_dar_retroalimentacion.pdf",
        "imagenes/ebooks/AIT_Ebook_Panorama 2025 Talento TI_6.pd",
        "imagenes/ebooks/250218_MedirROI.pdf",  
        "imagenes/ebooks/241210_TendenciasTI2025.pdf",  
        ]
        $(".img_recursos").attr("src", images[numero]);
        $("#descarga_recursos").attr("href", links[numero])
    }  
    function infografiaDescarga(numero){
        const images = [
            "imagenes/infografias/portada-objetivos.jpg  ",
            "imagenes/infografias/portada-tips.jpg",
            "imagenes/infografias/portada-soluciones.jpg",
            "imagenes/infografias/portada-errores.jpg",   
            "imagenes/infografias/portada-staffing.jpg",   
        ];
        const links = [
        "imagenes/infografias/crear-objetivos-comerciales.jpg",
        "imagenes/infografias/tips-para-preparar-una-entrevista.jpg",
        "imagenes/infografias/11-soluciones.jpg",
        "imagenes/infografias/errores-comunes-devsecops.jpg",  
        "imagenes/infografias/staffing-ti-es-la-mejor-opcion.jpg",  
        ]
        $(".img_recursos").attr("src", images[numero]);
        $("#descarga_recursos").attr("href", links[numero])
    } 



    // DESSCARGAR EBOOKS

</script>
</html>