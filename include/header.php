<?php
if (!file_exists($_SERVER['DOCUMENT_ROOT'].'/include/config.php')) {
    header("Location: /install");
}else{
    require 'config.php';
}
?>
<?php  
if (isset($_GET['code'])) {
    $id = $_GET['code'];
}
$result = mysqli_query($ketnoi,"SELECT * FROM `cards` WHERE `code` = '".$id."' ORDER BY id desc limit 0, 1");
    $row = mysqli_fetch_assoc($result);
{
?>
<!DOCTYPE html>
<html>
<head>
        <meta http-equiv="Content-Type" content="text/html" charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
        <meta http-equiv="content-language" content="vi" />
        <meta name="robots" content="index, follow'" />
        <meta name="description" content="[ <?=$row['username' ];?> ] BH <?=format_cash($row['money']);?> VND Tại Checkgdvmmo.com" />
        <meta name="keywords" content="<?=$row[ 'username' ];?> ] BH <?=format_cash($row['money']);?> VND Tại Checkgdvmmo.com" />
        <meta property="og:type" content="<?=$row[ 'username' ];?> ] BH <?=format_cash($row['money']);?> VND Tại Checkgdvmmo.com" />
        <meta property="og:url" content="https://<?=$_SERVER['HTTP_HOST']?>" />
        <meta property="og:image" content="<?=$row['image'];?>">
        <meta property="og:description" content="[ <?=$row[ 'username' ];?> ] BH <?=format_cash($row['money']);?> VND Tại Checkgdvmmo.com" />
        <meta property="og:site_name" content="[ <?=$row[ 'username' ];?> ] BH <?=format_cash($row['money']);?> VND Tại Checkgdvmmo.com" />
        <meta property="article:section" content="[ <?=$row[ 'username' ];?> ] BH <?=format_cash($row['money']);?> VND Tại Checkgdvmmo.com" />
        <meta property="article:tag" content="[ <?=$row[ 'username' ];?> ] BH <?=format_cash($row['money']);?> VND Tại Checkgdvmmo.com" />
       <link rel="icon" href="https://i.imgur.com/9UCrfwC.png" />
        <link rel="apple-touch-icon" href="https://i.imgur.com/9UCrfwC.png" />
        
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet" />

        <link rel="stylesheet" href="/assets/default/plugins/bootstrap/bootstrap.min.css" />
        <link rel="stylesheet" href="/assets/default/plugins/swiper/swiper-bundle.min.css" />
        <link rel="stylesheet" href="/assets/default/plugins/select2/css/select2.min.css" />
        <link rel="stylesheet" href="/assets/default/plugins/fancybox/fancybox.min.css" />
        <link rel="stylesheet" href="/assets/default/fonts/fontawesome/css/all.min.css" />
        <link rel="stylesheet" href="/assets/default/css/base.css?<?=time();?>" />
        <link rel="stylesheet" href="/assets/default/css/style.css?<?=time();?>" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css"><link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="icon" href="/assets/default/images/Picsart_22-10-16_07-31-12-867.png
">  
         <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
         <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

        
        <script type="text/javascript" src="/assets/default/plugins/jquery.min.js"></script>
        <script type="text/javascript" src="/assets/default/plugins/bootstrap/bootstrap.bundle.min.js"></script>
        <script type="text/javascript" src="/assets/default/plugins/swiper/swiper-bundle.min.js"></script>
        <script type="text/javascript" src="/assets/default/plugins/select2/js/select2.min.js"></script>
        <script type="text/javascript" src="/assets/default/plugins/fancybox/fancybox.min.js"></script>
        <script type="text/javascript" src="/assets/default/plugins/swal/sweetalert2.all.min.js"></script>
        <script type="text/javascript" src="/assets/default/plugins/cookie/cookie.min.js"></script>
        <script type="text/javascript" src="/assets/default/js/app.js?<?=time();?>"></script>
        <script type="text/javascript" src="/assets/default/js/script.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/iconify-icon@2.0.0/dist/iconify-icon.min.js"></script>
    <script>
        function onloadCallback() {
            grecaptcha.ready(function() {
                grecaptcha
                    .execute("", {
                        action: "homepage",
                    })
                    .then(function(token) {
                        $(".recaptcha_token").val(token);
                    });
            });
        }

        function HideModal() {
            Cookies.set("Hide", "TRUE", {
                expires: 1
            });
            $("#global-modal").modal("hide");
        }
        $(document).ready(function() {
            if (!Cookies.get("Hide")) {
                $("#global-modal").modal("show");
            }
            $("#dropfile").click(function(event) {
                $("#uploadfile").trigger("click");
            });
        });
    </script>
    <style>
            :root {
    --gray-theme: #F8FAFC;
    --gray-theme-900: #F4F4F5;
    --gray-theme-800: #e1e1e1;
    --gray-theme-700: #dadada;
    --gray-theme-600: #b7b7b7;
    --gray-theme-500: #adadad;
    --gray-theme-400: #969696;
    --gray-theme-300: #7c7c7c;
    --gray-theme-200: #696969;
    --gray-theme-100: #595959;
    --dark-color: #232323;
    --transition: .3s all ease-in-out;
    --font-theme: 'Open Sans', sans-serif; 
    --primary-color: <?=$site['color'];?>;
    --primary-hover: <?=$site['sdcolor'];?>;
    --dvtg: <?=$concac['color_dvtg'];?>;
    --ditme: <?=$concac['color_phitg_atm'];?>;
}
        </style> 
</head>
<style>
	#snowflakeContainer{position:absolute;left:0px;top:0px;}
	.snowflake{padding-left:15px;font-size:14px;line-height:24px;position:fixed;color:#ebebeb;user-select:none;z-index:1000;-moz-user-select:none;-ms-user-select:none;-khtml-user-select:none;-webkit-user-select:none;-webkit-touch-callout:none;}
	.snowflake:hover {cursor:default}
</style>
<div id='snowflakeContainer'>
<p class='snowflake'>❄</p>
</div>
<script style='text/javascript'>
	//<![CDATA[
	var requestAnimationFrame=window.requestAnimationFrame||window.mozRequestAnimationFrame||window.webkitRequestAnimationFrame||window.msRequestAnimationFrame;var transforms=["transform","msTransform","webkitTransform","mozTransform","oTransform"];var transformProperty=getSupportedPropertyName(transforms);var snowflakes=[];var browserWidth;var browserHeight;var numberOfSnowflakes=9;var resetPosition=false;function setup(){window.addEventListener("DOMContentLoaded",generateSnowflakes,false);window.addEventListener("resize",setResetFlag,false)}setup();function getSupportedPropertyName(b){for(var a=0;a<b.length;a++){if(typeof document.body.style[b[a]]!="undefined"){return b[a]}}return null}function Snowflake(b,a,d,e,c){this.element=b;this.radius=a;this.speed=d;this.xPos=e;this.yPos=c;this.counter=0;this.sign=Math.random()<0.5?1:-1;this.element.style.opacity=0.5+Math.random();this.element.style.fontSize=4+Math.random()*12+"px"}Snowflake.prototype.update=function(){this.counter+=this.speed/5000;this.xPos+=this.sign*this.speed*Math.cos(this.counter)/40;this.yPos+=Math.sin(this.counter)/40+this.speed/30;setTranslate3DTransform(this.element,Math.round(this.xPos),Math.round(this.yPos));if(this.yPos>browserHeight){this.yPos=-50}};function setTranslate3DTransform(a,c,b){var d="translate3d("+c+"px, "+b+"px, 0)";a.style[transformProperty]=d}function generateSnowflakes(){var b=document.querySelector(".snowflake");var h=b.parentNode;browserWidth=document.documentElement.clientWidth;browserHeight=document.documentElement.clientHeight;for(var d=0;d<numberOfSnowflakes;d++){var j=b.cloneNode(true);h.appendChild(j);var e=getPosition(50,browserWidth);var a=getPosition(50,browserHeight);var c=5+Math.random()*40;var g=4+Math.random()*10;var f=new Snowflake(j,g,c,e,a);snowflakes.push(f)}h.removeChild(b);moveSnowflakes()}function moveSnowflakes(){for(var b=0;b<snowflakes.length;b++){var a=snowflakes[b];a.update()}if(resetPosition){browserWidth=document.documentElement.clientWidth;browserHeight=document.documentElement.clientHeight;for(var b=0;b<snowflakes.length;b++){var a=snowflakes[b];a.xPos=getPosition(50,browserWidth);a.yPos=getPosition(50,browserHeight)}resetPosition=false}requestAnimationFrame(moveSnowflakes)}function getPosition(b,a){return Math.round(-1*b+Math.random()*(a+2*b))}function setResetFlag(a){resetPosition=true};
	//]]>
</script>
<?php } ?>