<html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- The above 6 meta tags *must* come first in the head; any other head content must come *after* these tags -->
	<!-- Title -->
	<title>TMC - KF38</title>
	<!-- Styles -->
	<link rel="icon" href="<?php echo base_url();?>assets/images/logo/Logo KF35.png" type="image/png">
	<link href="https://fonts.googleapis.com/css?family=Lato:400,700,900&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp"
		rel="stylesheet">
	<link href="<?= base_url();?>assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?= base_url();?>assets/plugins/font-awesome/css/all.min.css" rel="stylesheet">
	<link href="<?= base_url();?>assets/plugins/treejs/themes/default/style.css" rel="stylesheet">
	<link href="<?= base_url();?>assets/css/connect.min.css?v=1.1" rel="stylesheet">
	<link href="<?= base_url();?>assets/css/admin2.css?v=1.1" rel="stylesheet">

	<style>
  .bg-anim{
    background: url('<?= base_url('assets/bg-blue.svg')?>');
    background-repeat:np-repeat;
    background-size: 100% auto; 
    background-attachment: fixed;    
  }
  
  .progress{
    padding:3px !important;
  }

  .progress-bar{ 
    border-radius: 0.75em !important;
  }

  .layer{
    background-color:white;
    background-image: url('<?= base_url('assets/blank-ticket.png') ?>');
    background-size: cover !important;
    background-repeat: no-repeat;
    height: 525px !important;
    width: 250px !important;    
    margin:1.5em !important;
    /* margin-left:2em !important;
    margin-bottom:2em !important; */
  }              

  .info-ticket{
    margin-left:2em !important;
    line-height:1.5px !important;
  }

  .info-event{
    line-height:1.5px !important;
  }

</style>

</head>

<body>

	<img src="<?= base_url('assets/blank-ticket.png') ?>" width="50%">

	<div class="layer justify-content-center align-items-center">
		<div>
			<div style="height:100px"></div>
			<p class="info-ticket text-white p-name">...</p>
			<p class="info-ticket text-white p-company">...</p>
			<p class="info-ticket text-white p-circle">...</p>
			<h6 class="text-center text-white">Stream : <span class="font-weight-bold p-stream">...</span></h6>
			<div style="height:40px"></div>
			<div class="text-center">
				<p class="info-event">Integrity Convention Center</p>
				<p class="info-event">10 Desember 2022</p>                    
				<img class="img-fluid p-qrcode"/>  
				<!-- https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=https://tmc.kaizen-festival.com/event/generate_ticket/ -->
				<p class="info-event p-ticket">UNIQUE CODE : <b>...</b></p>                    
			</div>
		</div>
	</div>    	

</body>

</html>
