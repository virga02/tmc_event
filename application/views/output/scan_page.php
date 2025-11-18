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
  <link rel="icon" href="<?php echo base_url(); ?>assets/images/Logo KF36_HQ.png" type="image/png">
  <link href="https://fonts.googleapis.com/css?family=Lato:400,700,900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700&display=swap" rel="stylesheet">
  <link
    href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp"
    rel="stylesheet">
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
  </style>


</head>

<body>

 <div class="container-fluid">
  <div class="main-wrapper container">
    <div class="row py-3">
      <div class="col-12 d-flex justify-content-end align-items-center">

        <!-- Wrapper kanan -->
        <div class="text-right">

          <!-- Teks -->
          <h2 class="font-weight-bold text-white mb-1">SCAN IN.</h2>
          <p class="page-desc text-white mb-2">
            Toyota Manufacturing Club - Kaizen Festival 38
          </p>

          <!-- Gambar di bawah teks -->
          <img src="<?= base_url('assets/images/Logo KF36_HQ.png') ?>"
               style="width: 130px; height: auto; margin-top:10px;">
        </div>

      </div>
    </div>
  </div>
</div>

<!-- ==== KOTAK SCAN DI TENGAH ATAS ==== -->
<div class="d-flex justify-content-center" style="margin-top:-215px; margin-bottom:30px;">
  <div class="card rounded text-center"
    style="
      background-color:#130f40 !important; 
      border:4px solid #3742fa !important; 
      padding:0px;
      max-width:320px;
      width:100%;
    ">
    <div class="card-body p-3">
      
      <div class="d-flex justify-content-center">
        <video id="preview" width="270" height="180" class="rounded border border-light"></video>
      </div>
    </div>
  </div>
</div>

<div class="row justify-content-center mt-n3">
  <div class="col-md-6 text-white maps_1 d-flex justify-content-end">
    <div class="card rounded"
      style="
        background-color: #130f40 !important; 
        border: 4px solid #3742fa !important;
        width: 220%;
        height: 550px;
        overflow: hidden;
        margin-top: -25px;
        transform: translateX(-30px); /* geser card ke kanan */
      ">
      <div class="card-body text-center p-2">
        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
          style="width:85% !important; height:auto !important; display:block; margin-top:40px;margin-left:50px; margin-right:0;"
          viewBox="0 0 1590 1360">
          <defs>
            <style>
              .a7eb0cf4-5358-44e9-8e58-ee3471192a78 {
                fill: #8abe3f;
              }
            </style>
          </defs>
                <title>maps-design</title>
                <g id="bc972954-b7ba-4339-a503-084561905069" data-name="Layer 1">
                  <image width="1590" height="1360" xlink:href="<?= base_url('assets/images/maps/'); ?>base.png" />
                </g>
                <g id="b59638ad-ba42-4b25-8ba7-680ef1ab688a" data-name="Layer 2">
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s4 d-none"
                    d="M428.43,1754H787a0,0,0,0,1,0,0v360.15a0,0,0,0,1,0,0H460.58A32.15,32.15,0,0,1,428.43,2082V1754A0,0,0,0,1,428.43,1754Z"
                    transform="translate(1712.46 2850.46) rotate(180)" />
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s8 d-none"
                    d="M548.69,1295.83H638.8a0,0,0,0,1,0,0v309.55a0,0,0,0,1,0,0H519.11a0,0,0,0,1,0,0v-280A29.58,29.58,0,0,1,548.69,1295.83Z"
                    transform="translate(1654.91 1883.58) rotate(180)" />
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s5 d-none"
                    d="M799.31,1295.83h224a37.83,37.83,0,0,1,37.83,37.83V1599a6.42,6.42,0,0,1-6.42,6.42H821.1a25.45,25.45,0,0,1-25.45-25.45V1299.5A3.67,3.67,0,0,1,799.31,1295.83Z"
                    transform="translate(2353.82 1883.58) rotate(180)" />
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s3 d-none" x="131.07" y="1753.97" width="268.28"
                    height="360.15" transform="translate(1027.42 2850.46) rotate(180)" />
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s9 d-none" x="370.61" y="1295.83" width="117.93"
                    height="309.55" transform="translate(1356.14 1883.58) rotate(180)" />
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s6 d-none" x="220.19" y="1295.83" width="117.93"
                    height="309.55" transform="translate(1055.3 1883.58) rotate(180)" />
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s7 d-none" x="72.11" y="1295.83" width="117.93"
                    height="309.55" transform="translate(759.14 1883.58) rotate(180)" />
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s2 d-none" x="-164.66" y="1295.83" width="205.19"
                    height="309.55" transform="translate(372.87 1883.58) rotate(180)" />
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s1 d-none"
                    d="M-196.22,1605.38H-440V1288.7s135.58-98.81,243.81-2Z" transform="translate(497 -1017.63)" />
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s12 d-none" x="540.07" y="2000.97" width="170.28"
                    height="120.15" transform="translate(1027.42 2850.46) rotate(180)"></rect>
                    
                
                  <path class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s13"
                    d="M 0 0 V 6 V 18 H 36 V 7 L 0 -10" transform="translate(497 -1017.63)" />
                </g>

                <g id="bf88c4ff-d0ce-4594-871f-487706bf1e88" data-name="Layer 3">
                  <image width="1536" height="800" transform="translate(35.57 275.08)"
                    xlink:href="<?= base_url('assets/images/maps/'); ?>line-art.png" />
                </g>
              </svg>
            </div>
          </div>
        </div>
        <div class="col-md-5 text-white maps_2 d-none">
          <div class="card rounded" style="background-color: #130f40 !important; border:5px solid #3742fa !important;">
            <div class="card-body text-center p-4">
              <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                style="width:85% !important" viewBox="0 0 1590 1360">
                <defs>
                  <style>
                    .a7eb0cf4-5358-44e9-8e58-ee3471192a78 {
                      fill: #8abe3f;
                    }
                  </style>
                </defs>
                <title>maps-design</title>
                <g id="bc972954-b7ba-4339-a503-0845619050x9" data-name="Layer 11">
                  <image width="1590" height="1360" xlink:href="<?= base_url('assets/images/maps/'); ?>base_2.png" />
                </g>
                <g id="b59638ad-ba42-4b25-8ba7-680ef1ab68xa" data-name="Layer 22">

                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s10 d-none" x="250" y="1920.97" width="310.28"
                    height="160.15" transform="translate(1027.42 2850.46) rotate(180)"></rect>
                  <rect class="a7eb0cf4-5358-44e9-8e58-ee3471192a78 s11 d-none" x="-380" y="1920.97" width="310.28"
                    height="160.15" transform="translate(1027.42 2850.46) rotate(180)"></rect>
                </g>
              </svg>
            </div>
          </div>
        </div>
<div class="d-flex justify-content-center">
  <div class="card rounded" id="card-info"
       style="
         margin-top: -25px;        
         width: 580px;               
         transform: translateX(-20px); 
       ">
    <div class="card-body p-3">

      <!-- STREAM label -->
      <p class="btn btn-primary w-100 text-center i-stream mb-3" 
         style="font-weight: bold; font-size: 2rem;"> <!-- dari 1.5rem jadi 2rem -->
        STREAM :
      </p>

      <div class="row">
        <div class="col-md-12">

          <!-- Nama -->
          <div class="row mb-2">
            <div class="col-md-3">
              <button class="btn btn-icon-only btn-sm btn-secondary">
                <i class="fa fa-user" style="color: #130f40 !important; font-size: 1.2rem;"></i>
              </button>
            </div>
            <div class="col-md-9">
              <h6 style="font-size: 1.2rem;">Nama :</h6>
              <h6 class="i-name" style="font-size: 1.3rem;"><b>...</b></h6>
            </div>
          </div>

          <!-- Asal Perusahaan -->
          <div class="row mb-2">
            <div class="col-md-3">
              <button class="btn btn-icon-only btn-sm btn-secondary">
                <i class="fa fa-building" style="color: #130f40 !important; font-size: 1.2rem;"></i>
              </button>
            </div>
            <div class="col-md-9">
              <h6 style="font-size: 1.2rem;">Asal Perusahaan :</h6>
              <h6 class="i-company" style="font-size: 1.3rem;"><b>...</b></h6>
            </div>
          </div>

          <!-- Circle / Group -->
          <div class="row mb-2">
            <div class="col-md-3">
              <button class="btn btn-icon-only btn-sm btn-secondary">
                <i class="fa fa-check" style="color: #130f40 !important; font-size: 1.2rem;"></i>
              </button>
            </div>
            <div class="col-md-9">
              <h6 style="font-size: 1.2rem;">Circle / Group :</h6>
              <h6 class="i-circle" style="font-size: 1.3rem;"><b>...</b></h6>
            </div>
          </div>

          <!-- Urutan Presentasi -->
          <div class="row mb-2">
            <div class="col-md-3">
              <button class="btn btn-icon-only btn-sm btn-secondary">
                <i class="fa fa-check" style="color: #130f40 !important; font-size: 1.2rem;"></i>
              </button>
            </div>
            <div class="col-md-9">
              <h6 style="font-size: 1.2rem;">Urutan Presentasi :</h6>
              <h6 class="i-seq" style="font-size: 1.3rem;"><b>...</b></h6>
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


    Instascan.Camera.getCameras().then(function (cameras) {
      scanner.start(cameras[0]);
      if (cameras.length > 0) {
        $('[name="options"]').on('change', function () {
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
    }).catch(function (e) {
      console.error(e);
    });

    // SCAN QR
    scanner.addListener('scan', function (content) {
      $("#qrcode").val(content);
      reset_info_ticket();
      get_data_participant(content);
    });

    // SCAN BARCODE
    onScan.attachTo(document);
    document.addEventListener('scan', function (sScancode, iQuatity) {
      let tikcket = sScancode.detail.scanCode;
      reset_info_ticket();
      get_data_participant(tikcket);
    });

    // ENTRY MANUAL
    $('.btn-submit-manual').click(function () {
      var npk = $('#npk').val();
      reset_info_ticket();
      get_data_participant(npk);
    })



    function get_data_participant(ticket) {
      if (ticket.length > 1) {
        swal({
          title: 'Check In',
          text: 'Mendaftarkan ticket anda...',
          icon: 'success',
          // timer: 2000,
          buttons: false,
          showConfirmButton: false
        });

        // window.location = "<?= base_url('') ?>/scan/scanpage/" + ticket;

        $.ajax({
          type: "POST",
          url: "<?php echo base_url('scan/fetch_scan') ?>",
          dataType: "JSON",
          data: { key: ticket },
          success: function (result) {
            // console.log(result);

            var nama = result.ticket_data.guest_name;

            result.ticket_data.stream_name === null ? $('.i-stream').html(' <b>' + result.ticket_data.position + '</b>') : $('.i-stream').html('STREAM : <b>' + result.ticket_data.stream_name + '</b>');
            $('.i-name').html('<b>' + result.ticket_data.guest_name + '</b>');
            $('.i-company').html('<b>' + result.ticket_data.company_name + '</b>');
            $('.i-seq').html('<b>' + result.ticket_data.seq + '</b>');
            result.ticket_data.circle_name === null ? $('.i-circle').html('<b> </b>') : $('.i-circle').html('<b>' + result.ticket_data.circle_name + '</b>')
              ;


            // $('#card-info').addClass('pulse');

            var stream = result.ticket_data.stream_code;
            console.log(stream);
            if (stream == 'STR10') {
              $('.maps_2').removeClass('d-none');
              $('.maps_1').addClass('d-none');
            } else if (stream == 'STR11') {
              $('.maps_2').removeClass('d-none');
              $('.maps_1').addClass('d-none');
            } else {
              $('.maps_1').removeClass('d-none');
              $('.maps_2').addClass('d-none');
            }
            if (stream == 'STR01') {
              $('.s1').removeClass('d-none');
              $('.s1').addClass('fade-in');
            } else if (stream == 'STR02') {
              $('.s2').removeClass('d-none');
              $('.s2').addClass('fade-in');
            } else if (stream == 'STR03') {
              $('.s3').removeClass('d-none');
              $('.s3').addClass('fade-in');
            } else if (stream == 'STR04') {
              $('.s4').removeClass('d-none');
              $('.s4').addClass('fade-in');
            } else if (stream == 'STR05') {
              $('.s5').removeClass('d-none');
              $('.s5').addClass('fade-in');
            } else if (stream == 'STR06') {
              $('.s6').removeClass('d-none');
              $('.s6').addClass('fade-in');
            } else if (stream == 'STR07') {
              $('.s7').removeClass('d-none');
              $('.s7').addClass('fade-in');
            } else if (stream == 'STR08') {
              $('.s8').removeClass('d-none');
              $('.s8').addClass('fade-in');
            } else if (stream == 'STR09') {
              $('.s9').removeClass('d-none');
              $('.s9').addClass('fade-in');
            } else if (stream == 'STR10') {
              $('.s10').removeClass('d-none');
              $('.s10').addClass('fade-in');
            } else if (stream == 'STR11') {
              $('.s11').removeClass('d-none');
              $('.s11').addClass('fade-in');
            } else if (stream == 'STR12') {
              $('.s12').removeClass('d-none');
              $('.s12').addClass('fade-in');
            }
            

            if (result.flag == 1) {
              swal({
                title: 'Check Success',
                text: 'Selamat datang ' + nama + '',
                icon: 'success',
                timer: 3000,
                buttons: false,
                showConfirmButton: false
              }, function () {
                swal.close();
              });
            } else if (result.flag == 2) {
              swal({
                title: 'Check Warning',
                text: 'Helo, ' + nama + ' Tiket anda telah di scan sebelumnya.',
                icon: 'success',
                timer: 3000,
                buttons: false,
                showConfirmButton: false
              }, function () {
                swal.close();
              });
            } else {
              swal({
                title: 'Oops',
                text: 'Sepertinya Tiket anda tidak terdaftar',
                icon: 'error',
                timer: 3000,
                buttons: false,
                showConfirmButton: true
              });
            }

          }, error: function (xhr, status, error) {
            var err = eval("(" + xhr.responseText + ")");
            alert(err.Message);
          }
        });

        window.setTimeout(function () {
          reset_info_ticket();
        }, 7500);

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
      $('.i-name').html('...');
      $('.i-company').html('...');
      $('.i-circle').html('...');
      $('.i-seq').html('...');
      $('.i-stream').html('...');
      $('#card-info').removeClass('pulse');
      $('.maps_1').removeClass('d-none');
      $('.maps_2').addClass('d-none');
      $('.s1').addClass('d-none');
      $('.s2').addClass('d-none');
      $('.s3').addClass('d-none');
      $('.s4').addClass('d-none');
      $('.s5').addClass('d-none');
      $('.s6').addClass('d-none');
      $('.s7').addClass('d-none');
      $('.s8').addClass('d-none');
      $('.s9').addClass('d-none');
      $('.s10').addClass('d-none');
      $('.s11').addClass('d-none');
      $('.s12').addClass('d-none');
    }



  </script>
</body>

</html>