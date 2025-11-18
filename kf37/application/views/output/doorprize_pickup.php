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
	<link rel="icon" href="<?php echo base_url();?>assets/images/Logo KF36_HQ.png" type="image/png">
	<link href="https://fonts.googleapis.com/css?family=Lato:400,700,900&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet">
	<link href="<?= base_url();?>assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?= base_url();?>assets/plugins/font-awesome/css/all.min.css" rel="stylesheet">

	<!-- Theme Styles -->
	<link href="<?= base_url();?>assets/css/connect.min.css" rel="stylesheet">
	<link href="<?= base_url();?>assets/css/admin2.css" rel="stylesheet">
	<link href="<?= base_url();?>assets/css/dark_theme.css" rel="stylesheet">
	<link href="<?= base_url();?>assets/css/custom.css" rel="stylesheet">

	<style>

	.body{
		background: url('<?= base_url('assets/hero-bg.png')?>');
		/* background: url('<?= base_url('assets/bg-blue.svg')?>'); */
		background-repeat:np-repeat;
		background-size: 100% auto; 
		background-attachment: fixed;    
	}

	.rounded {
		border-radius: 1.75em !important;
	}    

	body{
		background-color: #DFE4EA;
		background: url('<?= base_url('assets/bg-nologo.png')?>');
		/* background: url('<?= base_url('assets/bg-blue.svg')?>'); */
		/* background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100%25' height='100%25' viewBox='0 0 1600 800'%3E%3Cg %3E%3Cpath fill='%23e3e7ec' d='M486 705.8c-109.3-21.8-223.4-32.2-335.3-19.4C99.5 692.1 49 703 0 719.8V800h843.8c-115.9-33.2-230.8-68.1-347.6-92.2C492.8 707.1 489.4 706.5 486 705.8z'/%3E%3Cpath fill='%23e6e9ef' d='M1600 0H0v719.8c49-16.8 99.5-27.8 150.7-33.5c111.9-12.7 226-2.4 335.3 19.4c3.4 0.7 6.8 1.4 10.2 2c116.8 24 231.7 59 347.6 92.2H1600V0z'/%3E%3Cpath fill='%23eaecf1' d='M478.4 581c3.2 0.8 6.4 1.7 9.5 2.5c196.2 52.5 388.7 133.5 593.5 176.6c174.2 36.6 349.5 29.2 518.6-10.2V0H0v574.9c52.3-17.6 106.5-27.7 161.1-30.9C268.4 537.4 375.7 554.2 478.4 581z'/%3E%3Cpath fill='%23edeff4' d='M0 0v429.4c55.6-18.4 113.5-27.3 171.4-27.7c102.8-0.8 203.2 22.7 299.3 54.5c3 1 5.9 2 8.9 3c183.6 62 365.7 146.1 562.4 192.1c186.7 43.7 376.3 34.4 557.9-12.6V0H0z'/%3E%3Cpath fill='%23F1F2F6' d='M181.8 259.4c98.2 6 191.9 35.2 281.3 72.1c2.8 1.1 5.5 2.3 8.3 3.4c171 71.6 342.7 158.5 531.3 207.7c198.8 51.8 403.4 40.8 597.3-14.8V0H0v283.2C59 263.6 120.6 255.7 181.8 259.4z'/%3E%3Cpath fill='%23f4f5f8' d='M1600 0H0v136.3c62.3-20.9 127.7-27.5 192.2-19.2c93.6 12.1 180.5 47.7 263.3 89.6c2.6 1.3 5.1 2.6 7.7 3.9c158.4 81.1 319.7 170.9 500.3 223.2c210.5 61 430.8 49 636.6-16.6V0z'/%3E%3Cpath fill='%23f7f7fa' d='M454.9 86.3C600.7 177 751.6 269.3 924.1 325c208.6 67.4 431.3 60.8 637.9-5.3c12.8-4.1 25.4-8.4 38.1-12.9V0H288.1c56 21.3 108.7 50.6 159.7 82C450.2 83.4 452.5 84.9 454.9 86.3z'/%3E%3Cpath fill='%23f9fafb' d='M1600 0H498c118.1 85.8 243.5 164.5 386.8 216.2c191.8 69.2 400 74.7 595 21.1c40.8-11.2 81.1-25.2 120.3-41.7V0z'/%3E%3Cpath fill='%23fcfcfd' d='M1397.5 154.8c47.2-10.6 93.6-25.3 138.6-43.8c21.7-8.9 43-18.8 63.9-29.5V0H643.4c62.9 41.7 129.7 78.2 202.1 107.4C1020.4 178.1 1214.2 196.1 1397.5 154.8z'/%3E%3Cpath fill='%23FFFFFF' d='M1315.3 72.4c75.3-12.6 148.9-37.1 216.8-72.4h-723C966.8 71 1144.7 101 1315.3 72.4z'/%3E%3C/g%3E%3C/svg%3E"); */
		background-attachment: fixed;
		background-size: cover;
	}

    .body-card-anim{
		background-color: #DFE4EA;
		background: url('<?= base_url('assets/bg-blue.svg')?>');
		/* background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100%25' height='100%25' viewBox='0 0 1600 800'%3E%3Cg %3E%3Cpath fill='%23e3e7ec' d='M486 705.8c-109.3-21.8-223.4-32.2-335.3-19.4C99.5 692.1 49 703 0 719.8V800h843.8c-115.9-33.2-230.8-68.1-347.6-92.2C492.8 707.1 489.4 706.5 486 705.8z'/%3E%3Cpath fill='%23e6e9ef' d='M1600 0H0v719.8c49-16.8 99.5-27.8 150.7-33.5c111.9-12.7 226-2.4 335.3 19.4c3.4 0.7 6.8 1.4 10.2 2c116.8 24 231.7 59 347.6 92.2H1600V0z'/%3E%3Cpath fill='%23eaecf1' d='M478.4 581c3.2 0.8 6.4 1.7 9.5 2.5c196.2 52.5 388.7 133.5 593.5 176.6c174.2 36.6 349.5 29.2 518.6-10.2V0H0v574.9c52.3-17.6 106.5-27.7 161.1-30.9C268.4 537.4 375.7 554.2 478.4 581z'/%3E%3Cpath fill='%23edeff4' d='M0 0v429.4c55.6-18.4 113.5-27.3 171.4-27.7c102.8-0.8 203.2 22.7 299.3 54.5c3 1 5.9 2 8.9 3c183.6 62 365.7 146.1 562.4 192.1c186.7 43.7 376.3 34.4 557.9-12.6V0H0z'/%3E%3Cpath fill='%23F1F2F6' d='M181.8 259.4c98.2 6 191.9 35.2 281.3 72.1c2.8 1.1 5.5 2.3 8.3 3.4c171 71.6 342.7 158.5 531.3 207.7c198.8 51.8 403.4 40.8 597.3-14.8V0H0v283.2C59 263.6 120.6 255.7 181.8 259.4z'/%3E%3Cpath fill='%23f4f5f8' d='M1600 0H0v136.3c62.3-20.9 127.7-27.5 192.2-19.2c93.6 12.1 180.5 47.7 263.3 89.6c2.6 1.3 5.1 2.6 7.7 3.9c158.4 81.1 319.7 170.9 500.3 223.2c210.5 61 430.8 49 636.6-16.6V0z'/%3E%3Cpath fill='%23f7f7fa' d='M454.9 86.3C600.7 177 751.6 269.3 924.1 325c208.6 67.4 431.3 60.8 637.9-5.3c12.8-4.1 25.4-8.4 38.1-12.9V0H288.1c56 21.3 108.7 50.6 159.7 82C450.2 83.4 452.5 84.9 454.9 86.3z'/%3E%3Cpath fill='%23f9fafb' d='M1600 0H498c118.1 85.8 243.5 164.5 386.8 216.2c191.8 69.2 400 74.7 595 21.1c40.8-11.2 81.1-25.2 120.3-41.7V0z'/%3E%3Cpath fill='%23fcfcfd' d='M1397.5 154.8c47.2-10.6 93.6-25.3 138.6-43.8c21.7-8.9 43-18.8 63.9-29.5V0H643.4c62.9 41.7 129.7 78.2 202.1 107.4C1020.4 178.1 1214.2 196.1 1397.5 154.8z'/%3E%3Cpath fill='%23FFFFFF' d='M1315.3 72.4c75.3-12.6 148.9-37.1 216.8-72.4h-723C966.8 71 1144.7 101 1315.3 72.4z'/%3E%3C/g%3E%3C/svg%3E"); */
		background-attachment: fixed;
		background-size: cover;
	}

	input, .form-control, .btn{
		border-radius:1.25em !important;
	}

	.card{
		/* box-shadow: none !important;
		background: transparent !important; */
		border: 0.5px solid #b2bec3 !important;
		border-radius:1.75em !important;
	}

	.logo-text{
		color: #222f3e !important;
		font-size:28px !important;
	}

    .info-winenr{
        color: black !important;
        padding:7px !important; 
        border-radius: .75em !important;"
    }

	</style>
</head>

<body class="auth-page sign-in">
	<!-- <div class='loader'>
		<div class='spinner-grow text-primary' role='status'>
			<span class='sr-only'>Loading...</span>
		</div>
	</div> --> 

	<div class="connect-container align-content-stretch d-flex flex-wrap">
		<div class="container-fluid">
			<div class="row justify-content-center">
				<div class="col-lg-4">
                    <div class="auth-form card body bg-light p-5" style="height:75% !important;">
                        <div class="row">

                            <div class="col-md-12 p-4">
                            <div class="logo-box">
                                    <a href="#" class="logo-images"><img src="<?php echo base_url();?>assets/images/KF36.png" class="img" style="width:100% !important;"></a><br>
                                </div>

                                <hr style="border-top: dotted 2px; opacity: 50%;">

                                <h5 class="font-weight-bold mt-4">Pickup<br>Doorprize</h5>
                                <p>Masukan kode yang tertera di dalam tiket anda untuk melakukan cek doorprize</p>

                                <form class="mt-4">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="ticket" placeholder="Code ticket" autofocus autocomplete="off">
                                    </div>


                                    <a class="btn btn-danger btn-block btn-add" style="background-color: #d63031 !important; color:white !important;">SUBMIT</a>
                                </form>
                            </div>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>


	<div class="modal fade" id="myModalAdd" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
          <div class="modal-content" style="border-radius:1.25em !important;">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalCenterTitle">Informasi Pemenang Doorprize</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form>
              <div class="modal-body">      
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group row d-none">
                      <label class="col-sm-3 col-form-label">Ticket</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control info-winenr" name="txt_ticket" value="89400404" readonly>
                      </div>
                    </div>                                        
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Perusahaan</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control info-winenr" name="txt_company" value="PAKOGROUP" readonly>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Nama Peserta</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control info-winenr" name="txt_name" value="ALI AL MANSYUR" readonly>
                      </div>
                    </div>
					<div class="form-group row">
                      <label class="col-sm-3 col-form-label">Status Peserta</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control info-winenr" name="txt_name" value="PESERTA" readonly>
                      </div>
                    </div>
					<hr>
					<p>Detail :</p>
					<div class="form-group row">
                      <label class="col-sm-3 col-form-label">Doorprize Item</label>
                      <div class="col-sm-9">
						<textarea class="form-control info-winenr"  cols="30" rows="5" readonly>MACBOOK M2 256GB"</textarea>
                      </div>
                    </div>
					<div class="form-group row">
                      <label class="col-sm-3 col-form-label">Attachment</label>
                      <div class="col-sm-9">
                        <input type="file" class="form-control info-winenr" name="txt_name">
                      </div>
                    </div>                                       
                  </div>
                </div>                                                                                                                            
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-danger rounded">Submit</button>
                <button type="button" class="btn btn-secondary rounded" data-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div> 


	<!-- Javascripts -->
	<script src="<?= base_url();?>assets/plugins/jquery/jquery-3.4.1.min.js"></script>
	<script src="<?= base_url();?>assets/plugins/bootstrap/popper.min.js"></script>
	<script src="<?= base_url();?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
	<script src="<?= base_url();?>assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js"></script>
	<script src="<?= base_url();?>assets/js/connect.min.js"></script>

	<script type="text/javascript">
		
		$(document).ready(function() {
			$('.btn-add').click(function(e){
				$('#myModalAdd').modal('show');        
			});   
		});

	</script>
</body>

</html>
