<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
				<title>JetsNet</title>
        <!-- Load Favicon-->
				<link href="<?=base_url()?>assets/img/360.ico" rel="icon" type="image/x-icon" />
				<link href="<?=base_url()?>assets/img/favicon-32x32.png" rel="icon" type="image/png" sizes="32x32" />
				<link href="<?=base_url()?>assets/img/favicon-180x180.png" rel="apple-touch-icon" sizes="180x180" />
        <!-- Load Material Icons from Google Fonts-->
        <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet" />
        <!-- Roboto and Roboto Mono fonts from Google Fonts-->
        <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Mono:400,500" rel="stylesheet" />
        <!-- Load main stylesheet-->
        <link href="<?=base_url('');?>assets/css/styles.css" rel="stylesheet" />
        <link href="<?=base_url('');?>assets/css/select2.min.css" rel="stylesheet" />
    </head>
    
<style>
td {
 font-size:14px;
  }
th
  {
    font-size:14px;
  }
.kotak 
{/* 
  border-left: 10px solid #F7AF2E;
  border-right: 10px solid #F7AF2E; */
  padding: 8px;
  width:400px;
  height:50px;
  border-bottom: 5px solid #000010;
  text-align:center;
  text-transform: capitalize;
}
.pr 
{
  position: fixed;
  width: 100%;
  height: 100%;
  z-index: 9999;
  background-color:rgba(0,0,0, 0.5);
}
.pr .load_ing1 
{
  position: absolute;
  left: 50%;
  top: 50%;
  transform: translate(-50%,-50%);
  font: 14px arial;
}		
.load_er1 
{
  margin: auto;
  border: 5px solid #EAF0F6;
  border-radius: 50%;
  border-top:  5px solid #009E9B;
  width: 50px;
  height: 50px;
  animation: spinner 1s linear infinite;
  position: absolute;
	background-color: linear-gradient(to right, #000046, #000046);
}

@keyframes spinner 
{
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
</style>
<body id="page-top">

	<div class="pr">
  <div class="load_ing1">
 <div class="load_er1">

  </div>
  </div>
</div>
  </div>
</div>

  <script src="<?=base_url('assets/');?>vendor/jquery/jquery.min.js"></script>
<script>


//window.onbeforeunload = function () {
//$(".pr").fadeOut("slow");
//}
window.onload = function() {
  $(".pr").fadeOut("slow");

$("a").click(function() {
  var href = $(this).attr('href');
if(href) {
  if (href!="#" && href!="" && href !="javascript:;" && href !="#page-top") {
           $(".pr").fadeIn("slow");
           //alert("ok");
           }
           }
        });      
        
}

        

$(document).ready(function() {
$(".pr").fadeOut("slow");


});


</script>
