<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- The above 6 meta tags *must* come first in the head; any other head content must come *after* these tags -->
<!-- Title -->
<title>TMC - KF38</title>
<!-- Styles -->
<link rel="icon" href="<?php echo base_url();?>assets/images/Logo KF36_HQ.png" type="image/png">
<link href="https://fonts.googleapis.com/css?family=Lato:400,700,900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet">
<link href="<?= base_url();?>assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= base_url();?>assets/plugins/font-awesome/css/all.min.css" rel="stylesheet">  
<link href="<?= base_url();?>assets/plugins/treejs/themes/default/style.css" rel="stylesheet">  
<link href="<?= base_url();?>assets/plugins/DataTables/datatables.min.css" rel="stylesheet">
<link href="<?= base_url();?>assets/css/sweetalert.css" rel="stylesheet">
<!-- Theme Styles -->
<link href="<?= base_url();?>assets/css/connect.min.css?v=1.1" rel="stylesheet">
<link href="<?= base_url();?>assets/css/admin2.css?v=1.5" rel="stylesheet">
<link href="<?= base_url();?>assets/css/dark_theme.css" rel="stylesheet">
<link href="<?= base_url();?>assets/css/custom.css" rel="stylesheet">


<style>

	.page-container, page-content{
		background-color:#f0f1f3 !important;
	}
	
  .rounded {
    border-radius: 1.75em !important;
  }    

	.form-control{
		border-radius:1.75em !important;
		padding:8px 15px !important;
	}

	.white{
		background-color: #fff;
	}

	table.dataTable td, table.dataTable th {
			padding: 9px 15px!important;
	}	

	.dataTables_paginate, .datatables_filter{
		margin-right:15px !important;
	}

	.dataTables_info{
		margin-left:15px !important;
	}

	.dt-buttons{
		margin-left:0px;
		margin-bottom:10px;
	}

	.buttons-html5, .buttons-print{
		border-radius:10px;
		border: 1px solid #4FAA53;
		color: #2f4cdd;
		font-weight: bold;
		padding: 7px 15px;
		font-size: 12px;
		border-radius: 7px;
		line-height: 22px;
		border: none;
		-webkit-transition: all .2s ease-in-out;
		-moz-transition: all .2s ease-in-out;
		-o-transition: all .2s ease-in-out;
		transition: all .2s ease-in-out;
		position: relative;
		z-index: 1;                
	}		

	td {
		color : #130f40 !important;
		word-wrap: break-word;
	}		

  body.modal-open .page-content{
    -webkit-filter: blur(1px);
    -moz-filter: blur(1px);
    -o-filter: blur(1px);
    -ms-filter: blur(1px);
    filter: blur(1px);
  } 	
</style>

<style>

@font-face {
	font-family: 'Geomanist-Bold';
	src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-bold-webfont.eot');
	src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-bold-webfont.eot?#iefix') format('embedded-opentype'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-bold-webfont.woff2') format('woff2'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-bold-webfont.woff') format('woff'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-bold-webfont.ttf') format('truetype');
}

@font-face {
	font-family: 'Geomanist-Light';
	src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-light-webfont.eot');
	src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-light-webfont.eot?#iefix') format('embedded-opentype'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-light-webfont.woff2') format('woff2'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-light-webfont.woff') format('woff'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-light-webfont.ttf') format('truetype');
}
@font-face {
	font-family: 'Geomanist';
	src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-regular-webfont.eot');
	src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-regular-webfont.eot?#iefix') format('embedded-opentype'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-regular-webfont.woff2') format('woff2'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-regular-webfont.woff') format('woff'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-regular-webfont.ttf') format('truetype');
}

@font-face {
	font-family: 'Geomanist-Ultra';
	src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-ultra-webfont.eot');
	src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-ultra-webfont.eot?#iefix') format('embedded-opentype'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-ultra-webfont.woff2') format('woff2'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-ultra-webfont.woff') format('woff'),
			url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-ultra-webfont.ttf') format('truetype');
}

 
body {
	/* background-color: #DFE4EA; */
	background: url('<?= base_url('assets/bg-withlogo.png')?>');
	/* background-image: linear-gradient(-231deg, #1C3148 0%, #1C304		7 48%, #0F172D 87%); */
	background-attachment: fixed;
	background-size: cover;
	/* height: 100vh !important; */

	/* background-image:
	linear-gradient(75deg,
	rgba(1, 50, 32,2.0),
	rgba(19, 15, 64,0.75)), 
	url('<?= base_url('assets/bg-blue.png')?>') !important; */
	width: 100%;
}

.rounded {
	border-radius: 1.75em !important;
}

.fade-in {
	animation: fade 1000ms infinite;
	-webkit-animation: fade 1000ms infinite;
}

@keyframes fade {
	from {
		opacity: 0.8;
	}

	50% {
		opacity: 1;
	}

	to {
		opacity: 0.5;
	}
}

#app {
width: 100%;
height: 55%;
/* background: #212121; */
display: flex;
flex-direction: column;
justify-content: center;
align-items: center;
}

.doors {
display: flex;
}

.door {
/* background: #130f40; */ 
/* background: -webkit-linear-gradient(#63D471, #233329); */
background: linear-gradient(138deg, rgba(234, 32, 39,1.0) 36.7%, rgba(27, 20, 100,1.0) 84.4%, rgba(192, 57, 43,1.0) 119.7%);
color: white;
/* box-shadow: 0 0 3px 2px rgba(0, 0, 0, 0.4) inset; */
border-radius: 1.75em !important;
width: 150px;
height: 150px;
overflow: hidden;
margin: 1ch;
}

.boxes {
/* transform: translateY(0); */
color: white;
transition: transform 1s ease-in-out;
}

.numb, h1 {
display: flex;
justify-content: center;
align-items: center;
font-family: Geomanist-Ultra;
font-size: 7rem;
}

.head{
font-size: 3.5rem;
}

h1{
filter: blur(0.1rem);
}

h2{
font-size: 3.3rem;
}

.buttons {
margin: 1rem 0 2rem 0;
}

button {
cursor: pointer;
font-size: 1.2rem;
text-transform: uppercase;
margin: 0 0.2rem 0 0.2rem;
}

.anim-scale {
animation: scales 0.2s ease-in-out infinite alternate;
-webkit-animation: scales 0.2s ease-in-out infinite alternate;
}
@keyframes scales {
0% {
		transform: scale(1.0);
		-webkit-transform: scale(1.0);
}
100% {
		transform: scale(1.2);
		-webkit-transform: scale(1.2);
}
50% { 
	background: -webkit-linear-gradient(#607123, #95B54C);
	/* background-color: rgba(243, 156, 18, 0.5);  */
}
} 			

.pushable {
background: hsl(340deg 100% 32%);
border-radius: 12px;
border: none;
padding: 0;
cursor: pointer;
outline-offset: 4px;
}
.front {
display: block;
padding: 10px 20px;
border-radius: 12px;
font-size: 0.8rem;
background: hsl(345deg 100% 47%);
color: white;
transform: translateY(-6px);
}

.pushable:active .front {
transform: translateY(-2px);
}	

.btn-swch {
/* width: 85px !important; */
padding: 10px !important;
color: white;
}

.btn-active{
background: -webkit-linear-gradient(#63D471, #233329);
}

</style>


</head>