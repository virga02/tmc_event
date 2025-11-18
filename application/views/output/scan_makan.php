<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Kaizen Festival 2024">
	<!-- Title -->
	<title>TMC - KF38</title>

	<!-- Styles -->
  <link rel="icon" href="<?php echo base_url();?>assets/images/logo/Logo KF35.png" type="image/png">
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
		body {
			background-color: #DFE4EA;
			background: url('<?= base_url('assets/bg-blue.svg')?>');
			background-attachment: fixed;
			background-size: cover;
			height: 100vh !important;
		}

		.rounded {
			border-radius: 1.75em !important;
		}

    .fade-in {
      animation: fade 1000ms infinite;
      -webkit-animation: fade 1000ms infinite;
    }

    @keyframes fade {
      from { opacity: 0.8; }
      50% { opacity: 1; }
      to { opacity: 0.5; }
    }          
	</style>


</head>

<body>

	<div class="container-fluid">
		<div class="main-wrapper container">
			<div class="row" style="padding-top:3em;">
				<div class="col-md-6">
					<div class="page-title">
						<h2 class="font-weight-bold text-white">SCAN IN.</h2>
						<p class="page-desc text-white">Toyota Manufacturing Club - Kaizen Festival 38</p>
					</div>
				</div>
			</div>

      <div class="row">
        <video width="100%" id="preview"></video>
        <input type="text" class="form-control" id="qrcode" name="key" required onkeyup="f_scan(this.value)">
      </div>

		</div>
		<!-- Javascripts -->
		<script src="<?= base_url();?>assets/plugins/jquery/jquery-3.4.1.min.js"></script>
		<script src="<?= base_url();?>assets/plugins/bootstrap/popper.min.js"></script>
		<script src="<?= base_url();?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
		<script src="<?= base_url();?>assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js"></script>
		<script src="<?= base_url();?>assets/js/connect.min.js"></script>
    <script src="<?= base_url();?>assets/js/onscan.min.js"></script>
    <script src="<?= base_url();?>assets/js/md5.min.js"></script>
    <script src="<?= base_url();?>assets/plugins/instascan/instascan.min.js"></script>

    <script type="text/javascript">
		$(window).on('load', function () {
			
			let scanner = new Instascan.Scanner({
				video: document.getElementById('preview'),
				scanPeriod: 5,
				backgroundScan: true,
				continuous: true,
				mirror: false
			});

			scanner.addListener('scan', function (content) {
        $("#qrcode").val(content);
	
				// $("#qrcode").val(content);
				// var key = content;
				// $.ajax({
				// 	type: "POST",
				// 	url: "<?php echo base_url('digimon/search_data')?>",
				// 	data: {
				// 		key: key
				// 	},
				// 	dataType: "JSON",
				// 	success: function (result) {
				// 		$.unblockUI();   
				// 		// console.log(result);
				// 		var list = result.master;
				// 		$('#tablecheck tbody').html('')
				// 		if (result.checking == true) {
				// 			if (result.item != null) {
				// 				$('#code_equip').val(result.item.code_equip);
				// 				$('#group_equip').val(result.item.group_equip); 
				// 				$('#plant').val(result.item.plant);
				// 				$('#locate').val(result.item.locate);
				// 				$('#expired_date').val(result.item.expired_date);
				// 				$('#exampleModalCenter').modal('hide');
				// 				$('#modalEntry').modal('show');
				// 				for (var i = 0; i < list.length; i++) {               
				// 					var master_key 	= list[i]['id'];
				// 					var group_equip = list[i]['group_equip'];
				// 					var item_check  = list[i]['item_check'];                 					
				// 					$('#tablecheck tbody').append("<tr><td>"+ item_check +"</td><td class='text-center'><div class='form-group mb-0'><input type='hidden' name='key_master"+master_key+"' value='"+master_key+"' ><label class='radio-inline mr-3'><input type='radio' name='optradio"+master_key+"' value='OK' required> OK</label><label class='radio-inline mr-3'><input type='radio' name='optradio"+master_key+"' value='NG' required> NG</label></div></td></tr>");                
				// 				} 
				// 				// window.location= "<?= base_url() ?>digimon/scan_transaction?key=" + content;
				// 			} else {
				// 				$('#alert').html("<div class='alert alert-danger left-icon-big alert-dismissible fade show'><button type='button' class='close' data-dismiss='alert' aria-label='Close'><span><i class='mdi mdi-close'></i></span></button><div class='media'><div class='alert-left-icon-big'><span><i class='mdi mdi-alert'></i></span></div><div class='media-body'><h5 class='mt-1 mb-2'>Warning!</h5><p class='mb-0'>Ups, Data tidak di temukan</p></div></div></div");
				// 			}
				// 		}else{
				// 			$('#alert').html("<div class='alert alert-danger left-icon-big alert-dismissible fade show'><button type='button' class='close' data-dismiss='alert' aria-label='Close'><span><i class='mdi mdi-close'></i></span></button><div class='media'><div class='alert-left-icon-big'><span><i class='mdi mdi-alert'></i></span></div><div class='media-body'><h5 class='mt-1 mb-2'>Warning!</h5><p class='mb-0'>Ups, Item sudah di scan di bulan ini</p></div></div></div");
				// 		}
				// 	},
				// 	error: function (request, error) {
				// 		console.log(arguments);
				// 	}
				// });
			});

			Instascan.Camera.getCameras().then(function (cameras) {
				scanner.start(cameras[0]);
				// if (cameras.length > 0) {
				// 	scanner.start(cameras[1]);
				// } else {
				// 	scanner.start(cameras[1]);
				// 	// console.error('No cameras found');
				// }
			}).catch(function (e) {
				console.error();
			})

		});

	</script>   
</body>

</html>
