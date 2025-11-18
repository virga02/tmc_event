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
  <link rel="icon" href="<?php echo base_url(); ?>assets/images/Logo KF36_HQ.png" type="image/png">
  <link href="https://fonts.googleapis.com/css?family=Lato:400,700,900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet">
  <link href="<?= base_url(); ?>assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url(); ?>assets/plugins/font-awesome/css/all.min.css" rel="stylesheet">
  <link href="<?= base_url(); ?>assets/plugins/treejs/themes/default/style.css" rel="stylesheet">
  <link href="<?= base_url(); ?>assets/plugins/DataTables/datatables.min.css" rel="stylesheet">
  <link href="<?= base_url(); ?>assets/css/sweetalert.css" rel="stylesheet">
  <!-- Theme Styles -->
  <link href="<?= base_url(); ?>assets/css/connect.min.css?v=1.1" rel="stylesheet">
  <link href="<?= base_url(); ?>assets/css/admin2.css?v=1.5" rel="stylesheet">
  <link href="<?= base_url(); ?>assets/css/dark_theme.css" rel="stylesheet">
  <link href="<?= base_url(); ?>assets/css/custom.css" rel="stylesheet">

  <style>
    body {
      background-color: #DFE4EA;
      /* background: url('<?= base_url('assets/bg-blue-scan.svg') ?>'); */
      background: url('<?= base_url('assets/bg-nologo.png') ?>');
      background-attachment: fixed;
      background-size: cover;
      height: 100vh !important;
    }

    .rounded {
      border-radius: 1.5em !important;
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

    .pulse {
      animation: pulse_anim 1s ease infinite;
    }

    @keyframes pulse_anim {
      0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
      }

      70% {
        transform: scale(1.2);
        box-shadow: 0 0 0 12px rgba(255, 255, 255, 0);
      }

      100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
      }
    }

    .sweet-alert {
      border-radius: 1.5em !important;
      color: black !important;
    }

    .border-primary {
      border: 5px solid #3742fa !important;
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
        <div class="col-md-8 text-right">
          <div class="page-title">
            <h2 class="font-weight-bold text-dark">SCAN IN.</h2>
            <p class="page-desc text-dark">Toyota Manufacturing Club - Kaizen Festival 38</p>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-5">
          <div class="card rounded" style="background-color:#130f40 !important; height:65vh !important;">
            <div class="card-body text-center">
              <div>
                <h1 style="color: #fff !important; font-weight: bold !important;"><b>SCAN</b></h1>
                <p style="color: #fff !important; font-weight: bold !important;">Harap scan QRcode yang ada pada
                  tiket anda<br>dan arahan pada layar ini.</p>
              </div>
              <video id="preview" width="100%" height="100%" style="margin-top:-4em !important;"></video>
            </div>
          </div>
        </div>
        <div class="col-md-7">
          <div class="card rounded" id="card-info" style="height:65vh !important;">
            <div class="card-body">

              Informasi Doorprize :

              <div class="row">
                <div class="col-md-12 mt-2">
                  <div class="card shadow rounded">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-2">
                          <img src="<?= base_url('assets/user.png') ?>" class="img w-100">
                        </div>
                        <div class="col-md-10">
                          <span class="h4">
                            <b>Ticket / Name</b>
                            <br>
                          </span>
                          <span class="i-name"></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-12 mt-2">
                  <div class="card shadow rounded">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-2">
                          <img src="<?= base_url('assets/company.png') ?>" class="img w-100">
                        </div>
                        <div class="col-md-10">
                          <span class="h4">
                            <b>Company</b>
                            <br>
                          </span>
                          <span class="i-company"></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-12 mt-2">
                  <div class="card shadow rounded p-doorprize">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-2">
                          <img src="<?= base_url('assets/gift.png') ?>" class="img w-100">
                        </div>
                        <div class="col-md-10">
                          <span class="h4">
                            <b>Doorprize</b>
                            <br>
                          </span>
                          <span class="i-doorprize"></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
  <!-- Javascripts -->
  <script src="<?= base_url(); ?>assets/plugins/jquery/jquery-3.4.1.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/bootstrap/popper.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
  <script src="<?= base_url(); ?>assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/connect.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/md5.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/sweetalert.min.js"></script>
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
  <script src="<?= base_url(); ?>assets/js/instascan/instascan.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/onscan.min.js"></script>


  <script type="text/javascript">
    reset_info_ticket();

    let scanner = new Instascan.Scanner({
      video: document.getElementById('preview')
    });


    Instascan.Camera.getCameras().then(function(cameras) {
      scanner.start(cameras[0]);
      if (cameras.length > 0) {
        $('[name="options"]').on('change', function() {
          if ($(this).val() == 1) {
            if (cameras[0] != "") {
              scanner.start(cameras[0]);
            } else {
              alert('No Front camera found!');
            }
          } else if ($(this).val() == 2) {
            if (cameras[1] != "") {
              scanner.start(cameras[1]);
            } else {
              alert('No Back camera found!');
            }
          }
        });
      } else {
        console.error('No cameras found.');
        alert('No cameras found.');
      }
    }).catch(function(e) {
      console.error(e);
    });

    // SCAN QR
    scanner.addListener('scan', function(content) {
      $("#qrcode").val(content);
      console.log(content);
      reset_info_ticket();
      get_data_participant(content);
    });

    // SCAN BARCODE
    onScan.attachTo(document);
    document.addEventListener('scan', function(sScancode, iQuatity) {
      let tikcket = sScancode.detail.scanCode;
      reset_info_ticket();
      get_data_participant(tikcket);
    });

    // ENTRY MANUAL
    $('.btn-submit-manual').click(function() {
      var npk = $('#npk').val();
      reset_info_ticket();
      get_data_participant(npk);
    })



    function get_data_participant(ticket) {

      if (ticket.length > 20) {
        swal({
          title: 'Waiting a moment',
          text: 'System sedang melakukan pengecekan ticket anda...',
          icon: 'success',
          // timer: 2000,
          buttons: false,
          showConfirmButton: false
        });

        // window.location = "<?= base_url('') ?>/scan/scanpage/" + ticket;

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('scan/fetch_scan_doorprize') ?>",
          dataType: "JSON",
          data: {
            key: ticket
          },
          success: function(result) {
            console.log(result);

            var nama = result.ticket_data.guest_name;

            console.log(result.flag)
            console.log(nama)
            console.log(result.ticket_data.stream_name)


            if (result.flag == 1) {

              $('.p-doorprize').addClass('pulse');
              $('.p-doorprize').addClass('border-primary');


              $('.i-name').html('<b>' + result.ticket_data.guest_code + '/' + result.ticket_data.guest_name + '</b>');
              $('.i-company').html('<b>' + result.ticket_data.guest_company + '</b>');
              $('.i-doorprize').html('<b>' + result.ticket_data.doorprize + '</b>');

              swal({
                title: 'Yeeeeah !!',
                text: 'Selamat ' + result.ticket_data.guest_name + ' Kamu mendapatkan doorprize !!',
                icon: 'success',
                timer: 3000,
                buttons: false,
                showConfirmButton: false
              }, function() {
                swal.close();
              });
            } else {

              $('.p-doorprize').removeClass('pulse');
              $('.p-doorprize').removeClass('border-primary');

              $('.i-name').html('...');
              $('.i-company').html('...');
              $('.i-doorprize').html('...');

              swal({
                title: 'Oops',
                text: 'Kamu belum beruntung, tetap semangat !!',
                icon: 'error',
                timer: 3000,
                buttons: false,
                showConfirmButton: true
              });
            }

          },
          error: function(xhr, status, error) {
            var err = eval("(" + xhr.responseText + ")");
            alert(err.Message);
          }
        });

        window.setTimeout(function() {
          reset_info_ticket();
        }, 8500);

      } else {
        swal({
          title: 'Oops',
          text: 'Posisi ticket anda kurang tepat, lakukan scan ulang',
          icon: 'error',
          timer: 2000,
          buttons: false,
          showConfirmButton: false
        });
      }

    }


    function reset_info_ticket() {
      $('.p-doorprize').removeClass('pulse');
      $('.p-doorprize').removeClass('border-primary');
      $('.i-name').html('...');
      $('.i-company').html('...');
      $('.i-doorprize').html('...');
    }
  </script>
</body>

</html>