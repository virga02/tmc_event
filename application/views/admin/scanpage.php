<!DOCTYPE html>
<html lang="en">
<?php $this->load->view('base/head'); ?>
<style>
  .bg{
 		background-color: #130f40 !important;
		background-size: cover;
  }

	.fade-in {
    animation: fade 1000ms infinite;
    -webkit-animation: fade 1000ms infinite;
	}

	@keyframes fade {
		from { opacity: 0.5; }
		50% { opacity: 0.8; }
		to { opacity: 0.5; }
	}                                                                                                                                                                                                                                  


</style>
<body class="bg-white">

	<!-- <?php $this->load->view('base/loader'); ?> -->

	<div class="connect-container align-content-stretch d-flex flex-wrap">
		<div class="page-container bg">

			<?php $this->load->view('base/sidebar'); ?>
			<?php $this->load->view('base/topbar'); ?>

			<div class="page-content">
				<div class="main-wrapper container">
					<div class="row">
						<div class="col-md-6">
							<div class="page-title">
								<h2 class="font-weight-bold text-white">SCAN IN.</h2>
								<p class="page-desc text-white">Toyota Manufacturing Club - Kaizen Festival 38</p>
							</div>
						</div>
						<div class="col-md-6 text-right">
							<img src="<?= base_url('assets/images/logo-group.png') ?>" class="img w-50">
						</div>						
					</div>

					<?php if (!empty($user_ticket_data)): ?>

						<div class="row">
							<div class="col-md-8 text-white d-none">
								<div class="card rounded bg-transparent" style="border:2px dotted white !important;">
									<div class="card-body">
										<h4 class="m-0">Stream : <button class="btn btn-primary rounded"><?= $user_ticket_data->stream_name ?></button></h4>
										<svg id="baffccff-d071-46d3-a2da-6ac5d48c985c" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1555 945" style="margin-top: 1em;"><defs><style>.f24a6ef9-6000-4698-b5ff-e72b2526a2b3{fill:#4834d4;opacity:0.5;}</style></defs><title>maps svg</title><image width="1555" height="945" xlink:href="<?= base_url('assets/images/scan/maps.png')?>"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR04'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="311.76" y="55.47" width="368" height="392" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR03'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="708.76" y="55.47" width="261" height="392" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR05'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="996.76" y="55.47" width="248" height="392" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR02'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="1012.76" y="530.47" width="245" height="342" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR08'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="438.76" y="532.54" width="126" height="339.83" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR09'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="582.76" y="531.54" width="120" height="339.83" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR06'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="726.76" y="530.54" width="119" height="339.83" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR07'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="869.76" y="529.54" width="118" height="339.83" rx="24.23"/>
										<path class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR01'){ echo "fade-in"; }else { echo "d-none"; } ?>" d="M1310.41,532.47h187.7a24.65,24.65,0,0,1,24.65,24.65V812.23a101.24,101.24,0,0,1-101.24,101.24H1378a92.29,92.29,0,0,1-92.29-92.29V557.12a24.65,24.65,0,0,1,24.65-24.65Z"/></svg>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="card bg-warning rounded" style="<?php if($guest_flag == 1){echo "background-color:#1dd1a1 !important;"; }?>">
									<div class="card-body text-center" style="height:25vh;">
									<?php if ($guest_flag == 0): ?>
										<div id="before-scanner">
											<p style="color: #130f40 !important; font-weight: bold !important;">Harap scan QRcode yang ada pada
												tiket anda</p>
											<img src="<?= base_url('assets/scanner2.gif'); ?>" class="img" width="50%">
										</div>
									<?php elseif($guest_flag == 1): ?>
										<div id="before-scanner">
												<div class="text-center" style="color: #fff !important; font-weight: bold !important;position:abSsolute; bottom:0px;left:0px;">
													Check In berhasil !
												</div>											
											<center>
												<lottie-player src="https://assets8.lottiefiles.com/packages/lf20_jbrw3hcz.json"  background="transparent"  speed="1"  style="width: 200px; height: 200px;"  loop  autoplay></lottie-player>
											</center>
										</div>									
									<?php endif; ?>									
									</div>
								</div>

								<div class="card rounded">
									<div class="card-body">
										<div class="row">
											<div class="col-md-12">
												<p class="btn btn-outline-primary btn-block rounded mt-2 mb-4"><i class="fa fa-clock" style="color: #130f40 !important;"></i> Waktu Kedatangan : <?= $user_ticket_data->jam ?></p>			
												
												<div class="row">
													<div class="col-md-2">
														<button class="btn btn-icon-only btn-sm btn-secondary rounded"><i class="fa fa-user" style="color: #130f40 !important;"></i></button>	
													</div>
													<div class="col-md-10">
														<h6>Nama :</h6>
														<h6><b><?= $user_ticket_data->guest_name ?></b></h6>
													</div>
												</div>

												<div class="row">
													<div class="col-md-2">
														<button class="btn btn-icon-only btn-sm btn-secondary rounded"><i class="fa fa-building" style="color: #130f40 !important;"></i></button>	
													</div>
													<div class="col-md-10">
														<h6>Asal Perusahaan :</h6>
														<h6><b><?= $user_ticket_data->company_name ?></b></h6>
													</div>
												</div>	
												
												<div class="row">
													<div class="col-md-2">
														<button class="btn btn-icon-only btn-sm btn-secondary rounded"><i class="fa fa-check" style="color: #130f40 !important;"></i></button>	
													</div>
													<div class="col-md-10">
														<h6>Circle / Group :</h6>
														<h6><b><?= $user_ticket_data->circle_name ?></b></h6>
													</div>
												</div>												
												
											</div>										
										</div>
									</div>
								</div>          
							</div>
						</div>
						
					<?php else: ?>

						<div class="row">
							<div class="col-md-8 text-white">
								<div class="card rounded bg-transparent" style="border:2px dotted white !important;">
									<div class="card-body">
										<h4 class="m-0">Stream : <button class="btn btn-primary rounded">...</button></h4>
										<svg id="baffccff-d071-46d3-a2da-6ac5d48c985c" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1555 945" style="margin-top: 1em;"><defs><style>.f24a6ef9-6000-4698-b5ff-e72b2526a2b3{fill:#4834d4;opacity:0.5;}</style></defs><title>maps svg</title><image width="1555" height="945" xlink:href="<?= base_url('assets/images/scan/maps.png')?>"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 d-none" x="311.76" y="55.47" width="368" height="392" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 d-none" x="708.76" y="55.47" width="261" height="392" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 d-none" x="996.76" y="55.47" width="248" height="392" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 d-none" x="1012.76" y="530.47" width="245" height="342" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 d-none" x="438.76" y="532.54" width="126" height="339.83" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 d-none" x="582.76" y="531.54" width="120" height="339.83" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 d-none" x="726.76" y="530.54" width="119" height="339.83" rx="24.23"/>
										<rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 d-none" x="869.76" y="529.54" width="118" height="339.83" rx="24.23"/>
										<path class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 d-none" d="M1310.41,532.47h187.7a24.65,24.65,0,0,1,24.65,24.65V812.23a101.24,101.24,0,0,1-101.24,101.24H1378a92.29,92.29,0,0,1-92.29-92.29V557.12a24.65,24.65,0,0,1,24.65-24.65Z"/></svg>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="card bg-warning rounded">
									<div class="card-body text-center" style="height:25vh;">
										<div id="before-scanner">
											<p style="color: #130f40 !important; font-weight: bold !important;">Harap scan QRcode yang ada pada
												tiket anda</p>
											<img src="<?= base_url('assets/scanner2.gif'); ?>" class="img" width="50%">
										</div>							
									</div>
								</div>

								<div class="card rounded">
									<div class="card-body">
										<div class="row">
											<div class="col-md-12">
												<p class="btn btn-outline-primary btn-block rounded mt-2 mb-4"><i class="fa fa-clock" style="color: #130f40 !important;"></i> Waktu Kedatangan : ...</p>			
												
												<div class="row">
													<div class="col-md-2">
														<button class="btn btn-icon-only btn-sm btn-secondary rounded"><i class="fa fa-user" style="color: #130f40 !important;"></i></button>	
													</div>
													<div class="col-md-10">
														<h6>Nama :</h6>
														<h6><b>...</b></h6>
													</div>
												</div>

												<div class="row">
													<div class="col-md-2">
														<button class="btn btn-icon-only btn-sm btn-secondary rounded"><i class="fa fa-building" style="color: #130f40 !important;"></i></button>	
													</div>
													<div class="col-md-10">
														<h6>Asal Perusahaan :</h6>
														<h6><b>...</b></h6>
													</div>
												</div>	
												
												<div class="row">
													<div class="col-md-2">
														<button class="btn btn-icon-only btn-sm btn-secondary rounded"><i class="fa fa-check" style="color: #130f40 !important;"></i></button>	
													</div>
													<div class="col-md-10">
														<h6>Circle / Group :</h6>
														<h6><b>...</b></h6>
													</div>
												</div>												
												
											</div>										
										</div>
									</div>
								</div>          
							</div>
						</div>

					<?php endif; ?>

				</div>
			</div>
     
      
        
			<?php $this->load->view('base/footer'); ?>
		</div>

	</div>

	<?php $this->load->view('base/base_js'); ?>
  <script src="<?= base_url(); ?>assets/js/onscan.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/md5.min.js"></script>
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

  <script>
    onScan.attachTo(document);
      // Register event listener
      document.addEventListener('scan', function(sScancode, iQuatity) {
            
				let text = sScancode.detail.scanCode;
				const ticket_information = text.split("httpstif17comeventregis");
				var ticket_data = ticket_information[1];

				if (ticket_data.length == 32) {

					swal({
							title: 'Check In',
							text: 'Mendaftarkan ticket anda...',
							icon: 'success',
							// timer: 2000,
							buttons: false,
							showConfirmButton: false
					});

					window.location = "<?= base_url('') ?>/admin/scanpage/" + ticket_data;

				}else{
					swal({
							title: 'Oops',
							text: 'Posisi ticket anda kurang tepat, lakukan scan ulang',
							icon: 'error',
							timer: 2000,
							buttons: false,
							showConfirmButton: false
					});
				}

      });   


      // <?php if ($barcode != NULL) { ?>
      //   window.setTimeout( function() {
      //       window.location= "<?= base_url() ?>admin/scanpage/" ;
      //   }, 10000 );
      // <?php } ?>      

 
  </script>	
 
</body>

</html>
