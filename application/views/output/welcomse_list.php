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
			/* background: url('<?= base_url('assets/bg-blue-scan.svg')?>'); */
      background: url('<?= base_url('assets/bg-nologo.png')?>');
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
          transform: scale(1);
          box-shadow: 0 0 0 0 rgba(255,255,255,0.7);
        }
        70%{
          transform: scale(1.2);
          box-shadow: 0 0 0 12px rgba(255,255,255,0);
        }
        100%{
          transform: scale(1);
          box-shadow: 0 0 0 0 rgba(255,255,255,0);
        }
      }	 
      
    .sweet-alert{
			border-radius: 1.5em !important;
      color: black !important;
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
		border-radius:1.25em;
		border: 2px solid #4FAA53;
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
	</style>


</head>

<body>

	<div class="container-fluid">
		<div class="main-wrapper container">
			<div class="row" style="padding-top:3em; padding-bottom:3em;">
        <div class="col-md-4">
            <img src="<?= base_url('assets/images/KF36.png') ?>" class="img w-50">
          </div>
          <!-- <div class="col-md-4">
            <center>
              <lottie-player src="https://assets8.lottiefiles.com/packages/lf20_jbrw3hcz.json"  background="transparent"  speed="1"  style="width: 150px; height: 150px;" loop autoplay></lottie-player>
            </center>
          </div> -->
          <!-- <div class="col-md-8 text-right">
            <div class="page-title">
              <h2 class="font-weight-bold text-dark">SCAN IN.</h2>
              <p class="page-desc text-dark">Toyota Manufacturing Club - Kaizen Festival 38</p>
            </div>
          </div> -->
        </div>

        <div class="row justify-content-center">
          <div class="col-md-8 text-white">


            <h2 class="text-dark text-center" style="color:black !important;">
              <b>Welcome To</b><br>Kaizen Festival 38
            </h2>

            <div class="card rounded mt-4" style="border:5px solid #e74c3c !important;">
              <div class="card-body text-center">
                <h5 class="text-dark">
                  <div id="list">
                    <div>
                      <b><span class="pname">...</span></b><br>
                      <span class="pcompany">...</span>
                    </div>
                  </div>
                </h5>
              </div>
            </div>

              <!-- <div class="table-responsive mt-2">
                <table class="table bg-white datatables" id="table-dashboard">
                  <thead class="bg-primary">
                    <tr class="text-center text-white">
                      <th class="text-white" scope="col">Nama</th>
                      <th class="text-white" scope="col">Perusahaan</th>
                    </tr>
                  </thead>
                  <tbody>                                             
                  </tbody>
                </table>
              </div> -->
            
          </div>
        </div>

      </div>
    </div>
  </div>
		<!-- Javascripts -->
  <script src="<?= base_url();?>assets/plugins/jquery/jquery-3.4.1.min.js"></script>
  <script src="<?= base_url();?>assets/plugins/bootstrap/popper.min.js"></script>
  <script src="<?= base_url();?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
  <script src="<?= base_url();?>assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js"></script>
  <script src="<?= base_url();?>assets/js/connect.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/md5.min.js"></script>
  <script src="<?= base_url();?>assets/js/sweetalert.min.js"></script>
  <script src="<?= base_url();?>assets/plugins/DataTables/datatables.min.js"></script>
  <script src="<?= base_url();?>assets/plugins/DataTables/dataTables.buttons.min.js"></script>
  <script src="<?= base_url();?>assets/plugins/DataTables/jszip.min.js"></script>
  <script src="<?= base_url();?>assets/plugins/DataTables/pdfmake.min.js"></script>
  <script src="<?= base_url();?>assets/plugins/DataTables/jszip.min.js"></script>
  <script src="<?= base_url();?>assets/plugins/DataTables/buttons.html5.min.js"></script>
  <script src="<?= base_url();?>assets/plugins/DataTables/buttons.print.min.js"></script>		

  <script type="text/javascript">
    $(document).ready(function() {
      $('.datatables').dataTable({
        aLengthMenu: [
            [25, 50, 100, 200, "All"],
            [25, 50, 100, 200, "All"]
        ],
        iDisplayLength: 25,      
        lengthChange : false,
        searching: false,          
      });  
    });  
  </script>	  
  
  <script>
    $(document).ready(function() {

      // AJAX START
      (function doSomeRequest() {
        $.ajax({
          type : "POST",
          url  : "<?php echo base_url('scan/fetchDashboard')?>", 
          dataType : "JSON",
          success: function(result){
            console.log(result);
            // var planvsactual = result.planvsactual
            // var itime        = result.infodate
            // $('#total').html(result.monthly_planning); 

            var datas  = result.datalist;
            $('#list').html('');
            for (var i = 0; i < datas.length; i++) { 
              var id      = datas[i]['ticket_code'];
              var name    = datas[i]['guest_name'];
              var company = datas[i]['company_name'];
              var dtime   = datas[i]['att1'];
              // $('#table-dashboard tbody').append("<tr> <td>"+name+"</td> <td class='text-center'>"+company+"</b></td> </tr>")
              $('#list').append("<div class='mb-4'><b><span>"+name+"</span></b><br><span style='font-size:14px !important;'>"+company+"</span></div><hr style='border-top: dotted 2px; opacity: 10%;'>")
            }                                                                         
      
          },          
          complete: function() {
            setTimeout(doSomeRequest, 2000);          
          }   
        });        

      })();       
    });    
  </script>
</body>

</html>
