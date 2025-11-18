<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Kaizen Festival 2024">
	<!-- Title -->
	<title>TMIC - KF38</title>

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
    
    .pulse{
      animation: pulse_anim 1s ease infinite;
    }
      @keyframes pulse_anim{
        0%{
          transform: scale(0.5);
          box-shadow: 0 0 0 0 rgba(255,255,255,0.7);
        }
        70%{
          transform: scale(1);
          box-shadow: 0 0 0 12px rgba(255,255,255,0);
        }
        100%{
          transform: scale(0.5);
          box-shadow: 0 0 0 0 rgba(255,255,255,0);
        }
      }	    
	</style>


</head>

<body>

	<div class="container-fluid">
		<div class="main-wrapper container">
			<div class="row" style="padding-top:3em;">
        <div class="col-md-6 text-right">
					<img src="<?= base_url('assets/images/logo-group.png') ?>" class="img w-50">
				</div>
				<div class="col-md-6">
					<div class="page-title">
						<h2 class="font-weight-bold text-white">SCAN IN.</h2>
						<p class="page-desc text-white">Toyota Manufacturing Club - Kaizen Festival 38</p>
					</div>
				</div>
			</div>

      <?php if (!empty($user_ticket_data)): ?>

        <div class="row">
          <div class="col-md-8 text-white">
            <div class="card rounded bg-transparent">
              <div class="card-body">
                <h4 class="m-0 d-none">Stream : <button class="btn btn-primary rounded"><?= $user_ticket_data->stream_name ?></button></h4>
                <!-- <img src="<?= base_url('assets/maps-design.png');?>"> -->
                <!-- <svg id="baffccff-d071-46d3-a2da-6ac5d48c985c" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1555 945" style="margin-top: 1em;"><defs><style>.f24a6ef9-6000-4698-b5ff-e72b2526a2b3{fill:#4834d4;opacity:0.5;}</style></defs><title>maps svg</title><image width="1555" height="945" xlink:href="<?= base_url('assets/images/scan/maps.png')?>"/>
                <rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR04'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="311.76" y="55.47" width="368" height="392" rx="24.23"/>
                <rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR03'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="708.76" y="55.47" width="261" height="392" rx="24.23"/>
                <rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR05'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="996.76" y="55.47" width="248" height="392" rx="24.23"/>
                <rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR02'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="1012.76" y="530.47" width="245" height="342" rx="24.23"/>
                <rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR08'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="438.76" y="532.54" width="126" height="339.83" rx="24.23"/>
                <rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR09'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="582.76" y="531.54" width="120" height="339.83" rx="24.23"/>
                <rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR06'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="726.76" y="530.54" width="119" height="339.83" rx="24.23"/>
                <rect class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR07'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="869.76" y="529.54" width="118" height="339.83" rx="24.23"/>
                <path class="f24a6ef9-6000-4698-b5ff-e72b2526a2b3 <?php if($user_ticket_data->stream_code == 'STR01'){ echo "fade-in"; }else { echo "d-none"; } ?>" d="M1310.41,532.47h187.7a24.65,24.65,0,0,1,24.65,24.65V812.23a101.24,101.24,0,0,1-101.24,101.24H1378a92.29,92.29,0,0,1-92.29-92.29V557.12a24.65,24.65,0,0,1,24.65-24.65Z"/></svg> -->

                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="width:90% !important" viewBox="0 0 1590 1360"><defs><style>.a7eb0cf4-5358-44e9-8e58-ee3471192a78{fill:#8abe3f;}</style></defs><title>maps-design</title><g id="bc972954-b7ba-4339-a503-084561905069" data-name="Layer 1"><image width="1590" height="1360" xlink:href="<?= base_url('assets/images/maps/');?>base.png"/></g><g id="b59638ad-ba42-4b25-8ba7-680ef1ab688a" data-name="Layer 2">
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 <?php if($user_ticket_data->stream_code == 'STR04'){ echo "fade-in"; }else { echo "d-none"; } ?>" d="M428.43,1754H787a0,0,0,0,1,0,0v360.15a0,0,0,0,1,0,0H460.58A32.15,32.15,0,0,1,428.43,2082V1754A0,0,0,0,1,428.43,1754Z" transform="translate(1712.46 2850.46) rotate(180)"/> 
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 <?php if($user_ticket_data->stream_code == 'STR08'){ echo "fade-in"; }else { echo "d-none"; } ?>" d="M548.69,1295.83H638.8a0,0,0,0,1,0,0v309.55a0,0,0,0,1,0,0H519.11a0,0,0,0,1,0,0v-280A29.58,29.58,0,0,1,548.69,1295.83Z" transform="translate(1654.91 1883.58) rotate(180)"/>
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 <?php if($user_ticket_data->stream_code == 'STR05'){ echo "fade-in"; }else { echo "d-none"; } ?>" d="M799.31,1295.83h224a37.83,37.83,0,0,1,37.83,37.83V1599a6.42,6.42,0,0,1-6.42,6.42H821.1a25.45,25.45,0,0,1-25.45-25.45V1299.5A3.67,3.67,0,0,1,799.31,1295.83Z" transform="translate(2353.82 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 <?php if($user_ticket_data->stream_code == 'STR03'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="131.07" y="1753.97" width="268.28" height="360.15" transform="translate(1027.42 2850.46) rotate(180)"/>
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 <?php if($user_ticket_data->stream_code == 'STR10'){ echo "fade-in"; }else { echo "d-none"; } ?>" d="M-164.66,1754H98.93a0,0,0,0,1,0,0v327.82a32.33,32.33,0,0,1-32.33,32.33H-164.66a0,0,0,0,1,0,0V1754A0,0,0,0,1-164.66,1754Z" transform="translate(431.27 2850.46) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 <?php if($user_ticket_data->stream_code == 'STR09'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="370.61" y="1295.83" width="117.93" height="309.55" transform="translate(1356.14 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 <?php if($user_ticket_data->stream_code == 'STR06'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="220.19" y="1295.83" width="117.93" height="309.55" transform="translate(1055.3 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 <?php if($user_ticket_data->stream_code == 'STR07'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="72.11" y="1295.83" width="117.93" height="309.55" transform="translate(759.14 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 <?php if($user_ticket_data->stream_code == 'STR02'){ echo "fade-in"; }else { echo "d-none"; } ?>" x="-164.66" y="1295.83" width="205.19" height="309.55" transform="translate(372.87 1883.58) rotate(180)"/>
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 <?php if($user_ticket_data->stream_code == 'STR01'){ echo "fade-in"; }else { echo "d-none"; } ?>" d="M-196.22,1605.38H-440V1288.7s135.58-98.81,243.81-2Z" transform="translate(497 -1017.63)"/>
                  </g><g id="bf88c4ff-d0ce-4594-871f-487706bf1e88" data-name="Layer 3"><image width="1536" height="848" transform="translate(35.57 275.08)" xlink:href="<?= base_url('assets/images/maps/');?>line-art.png"/></g></svg>                
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card bg-warning rounded" style="background-color:#130f40 !important;">
              <div class="card-body text-center" style="height:33vh;">
              <?php if ($guest_flag == 0): ?>
                <div id="before-scanner">
                  <p style="color: #130f40 !important; font-weight: bold !important;">Harap scan QRcode yang ada pada
                    tiket anda</p>
                  <!-- <img src="<?= base_url('assets/scanner2.gif'); ?>" class="img" width="50%"> -->
                  <img src="<?= base_url('assets/images/qrcode/qrcode.png'); ?>" class="img" width="50%">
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
                    <p class="btn btn-primary btn-block rounded mt-2 mb-4">STREAM ANDA : <?= $user_ticket_data->stream_name ?></p>			
                    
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

        <?php elseif($guest_flag == 2): ?>

          <div class="row">
          <div class="col-md-8 text-white">
            <div class="card rounded bg-transparent">
              <div class="card-body">
                <h4 class="m-0 d-none">Stream : <button class="btn btn-primary rounded">...</button></h4>
                <!-- <img src="<?= base_url('assets/maps-design.png');?>" class="img" style="width:90% !important"> -->
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="width:90% !important" viewBox="0 0 1590 1360"><defs><style>.a7eb0cf4-5358-44e9-8e58-ee3471192a78{fill:#8abe3f;}</style></defs><title>maps-design</title><g id="bc972954-b7ba-4339-a503-084561905069" data-name="Layer 1"><image width="1590" height="1360" xlink:href="<?= base_url('assets/images/maps/');?>base.png"/></g><g id="b59638ad-ba42-4b25-8ba7-680ef1ab688a" data-name="Layer 2">
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" d="M428.43,1754H787a0,0,0,0,1,0,0v360.15a0,0,0,0,1,0,0H460.58A32.15,32.15,0,0,1,428.43,2082V1754A0,0,0,0,1,428.43,1754Z" transform="translate(1712.46 2850.46) rotate(180)"/> 
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" d="M548.69,1295.83H638.8a0,0,0,0,1,0,0v309.55a0,0,0,0,1,0,0H519.11a0,0,0,0,1,0,0v-280A29.58,29.58,0,0,1,548.69,1295.83Z" transform="translate(1654.91 1883.58) rotate(180)"/>
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" d="M799.31,1295.83h224a37.83,37.83,0,0,1,37.83,37.83V1599a6.42,6.42,0,0,1-6.42,6.42H821.1a25.45,25.45,0,0,1-25.45-25.45V1299.5A3.67,3.67,0,0,1,799.31,1295.83Z" transform="translate(2353.82 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" x="131.07" y="1753.97" width="268.28" height="360.15" transform="translate(1027.42 2850.46) rotate(180)"/>
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" d="M-164.66,1754H98.93a0,0,0,0,1,0,0v327.82a32.33,32.33,0,0,1-32.33,32.33H-164.66a0,0,0,0,1,0,0V1754A0,0,0,0,1-164.66,1754Z" transform="translate(431.27 2850.46) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" x="370.61" y="1295.83" width="117.93" height="309.55" transform="translate(1356.14 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" x="220.19" y="1295.83" width="117.93" height="309.55" transform="translate(1055.3 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" x="72.11" y="1295.83" width="117.93" height="309.55" transform="translate(759.14 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" x="-164.66" y="1295.83" width="205.19" height="309.55" transform="translate(372.87 1883.58) rotate(180)"/>
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" d="M-196.22,1605.38H-440V1288.7s135.58-98.81,243.81-2Z" transform="translate(497 -1017.63)"/>
                  </g><g id="bf88c4ff-d0ce-4594-871f-487706bf1e88" data-name="Layer 3"><image width="1536" height="848" transform="translate(35.57 275.08)" xlink:href="<?= base_url('assets/images/maps/');?>line-art.png"/></g></svg>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card bg-warning rounded pulse" style="background-color:#c23616 !important;">
              <div class="card-body text-center" style="height:33vh;">
                <div id="before-scanner">
                  <p style="color: #fff !important; font-weight: bold !important;">Tiket anda tidak terdaftar</p>
                  <!-- <img src="<?= base_url('assets/scanner2.gif'); ?>" class="img" width="50%"> -->
                  <img src="<?= base_url('assets/images/qrcode/qrcode.png'); ?>" class="img" width="45%">
                </div>							
              </div>
            </div>

            <div class="card rounded">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                    <p class="btn btn-primary btn-block rounded mt-2 mb-4" style="background-color:#c23616 !important;"> STREAM ANDA : </p>			
                    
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

        <?php else: ?>

        <div class="row">
          <div class="col-md-8 text-white">
            <div class="card rounded bg-transparent">
              <div class="card-body">
                <h4 class="m-0 d-none">Stream : <button class="btn btn-primary rounded">...</button></h4>
                <!-- <img src="<?= base_url('assets/maps-design.png');?>" class="img" style="width:90% !important"> -->
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="width:90% !important" viewBox="0 0 1590 1360"><defs><style>.a7eb0cf4-5358-44e9-8e58-ee3471192a78{fill:#8abe3f;}</style></defs><title>maps-design</title><g id="bc972954-b7ba-4339-a503-084561905069" data-name="Layer 1"><image width="1590" height="1360" xlink:href="<?= base_url('assets/images/maps/');?>base.png"/></g><g id="b59638ad-ba42-4b25-8ba7-680ef1ab688a" data-name="Layer 2">
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" d="M428.43,1754H787a0,0,0,0,1,0,0v360.15a0,0,0,0,1,0,0H460.58A32.15,32.15,0,0,1,428.43,2082V1754A0,0,0,0,1,428.43,1754Z" transform="translate(1712.46 2850.46) rotate(180)"/> 
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" d="M548.69,1295.83H638.8a0,0,0,0,1,0,0v309.55a0,0,0,0,1,0,0H519.11a0,0,0,0,1,0,0v-280A29.58,29.58,0,0,1,548.69,1295.83Z" transform="translate(1654.91 1883.58) rotate(180)"/>
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" d="M799.31,1295.83h224a37.83,37.83,0,0,1,37.83,37.83V1599a6.42,6.42,0,0,1-6.42,6.42H821.1a25.45,25.45,0,0,1-25.45-25.45V1299.5A3.67,3.67,0,0,1,799.31,1295.83Z" transform="translate(2353.82 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" x="131.07" y="1753.97" width="268.28" height="360.15" transform="translate(1027.42 2850.46) rotate(180)"/>
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" d="M-164.66,1754H98.93a0,0,0,0,1,0,0v327.82a32.33,32.33,0,0,1-32.33,32.33H-164.66a0,0,0,0,1,0,0V1754A0,0,0,0,1-164.66,1754Z" transform="translate(431.27 2850.46) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" x="370.61" y="1295.83" width="117.93" height="309.55" transform="translate(1356.14 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" x="220.19" y="1295.83" width="117.93" height="309.55" transform="translate(1055.3 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" x="72.11" y="1295.83" width="117.93" height="309.55" transform="translate(759.14 1883.58) rotate(180)"/>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" x="-164.66" y="1295.83" width="205.19" height="309.55" transform="translate(372.87 1883.58) rotate(180)"/>
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 d-none" d="M-196.22,1605.38H-440V1288.7s135.58-98.81,243.81-2Z" transform="translate(497 -1017.63)"/>
                  </g><g id="bf88c4ff-d0ce-4594-871f-487706bf1e88" data-name="Layer 3"><image width="1536" height="848" transform="translate(35.57 275.08)" xlink:href="<?= base_url('assets/images/maps/');?>line-art.png"/></g></svg>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card bg-warning rounded" style="background-color:#130f40 !important;">
              <div class="card-body text-center" style="height:33vh;">
                <div id="before-scanner">
                  <p style="color: #fff !important; font-weight: bold !important;">Harap scan QRcode yang ada pada
                    tiket anda</p>
                  <!-- <img src="<?= base_url('assets/scanner2.gif'); ?>" class="img" width="50%"> -->
                  <img src="<?= base_url('assets/images/qrcode/qrcode.png'); ?>" class="img" width="45%">
                </div>							
              </div>
            </div>

            <div class="card rounded">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                    <p class="btn btn-primary btn-block rounded mt-2 mb-4"> STREAM ANDA : </p>			
                    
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
		<!-- Javascripts -->
		<script src="<?= base_url();?>assets/plugins/jquery/jquery-3.4.1.min.js"></script>
		<script src="<?= base_url();?>assets/plugins/bootstrap/popper.min.js"></script>
		<script src="<?= base_url();?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
		<script src="<?= base_url();?>assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js"></script>
		<script src="<?= base_url();?>assets/js/connect.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/onscan.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/md5.min.js"></script>
    <script src="<?= base_url();?>assets/js/sweetalert.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

    <script>
      onScan.attachTo(document);
        // Register event listener
        document.addEventListener('scan', function(sScancode, iQuatity) {
              
          let text = sScancode.detail.scanCode;
          console.log(text);

          if (text.length > 20) {
            swal({
                title: 'Check In',
                text: 'Mendaftarkan ticket anda...',
                icon: 'success',
                // timer: 2000,
                buttons: false,
                showConfirmButton: false
            });

            window.location = "<?= base_url('') ?>/scan/scanpage/" + text;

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


        <?php if ($barcode != NULL) { ?>
          window.setTimeout( function() {
              window.location= "<?= base_url() ?>scan/scanpage/" ;
          }, 7500 );
        <?php } ?>      

  
    </script>	    
</body>

</html>
