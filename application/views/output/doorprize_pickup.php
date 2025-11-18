<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Kaizen Festival 2024">

  <title>TMC - KF38</title>

  <link rel="icon" href="<?= base_url();?>assets/images/Logo KF36_HQ.png" type="image/png">
  <link href="https://fonts.googleapis.com/css?family=Lato:400,700,900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700&display=swap" rel="stylesheet">
  <link href="<?= base_url();?>assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url();?>assets/plugins/font-awesome/css/all.min.css" rel="stylesheet">
  <link href="<?= base_url();?>assets/css/connect.min.css" rel="stylesheet">
  <link href="<?= base_url();?>assets/css/admin2.css" rel="stylesheet">
  <link href="<?= base_url();?>assets/css/dark_theme.css" rel="stylesheet">
  <link href="<?= base_url();?>assets/css/custom.css" rel="stylesheet">

  <style>
    body {
        background-color: #DFE4EA;
        background: url('<?= base_url('assets/bg-nologo.png')?>');
        background-size: cover;
        background-attachment: fixed;
    }

    input, .form-control, .btn {
        border-radius:1.25em !important;
    }

    .card {
        border: 0.5px solid #b2bec3 !important;
        border-radius:1.75em !important;
    }

    .info-winenr {
        color:black !important;
        padding:7px !important;
        border-radius:.75em !important;
    }
  </style>
</head>


<body class="auth-page sign-in">

<div class="connect-container align-content-stretch d-flex flex-wrap">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-lg-4">

        <div class="auth-form card body bg-light p-5">
          <div class="row">
            <div class="col-md-12 p-4">

              <div class="logo-box mb-3">
                <img src="<?= base_url();?>assets/images/KF36.png" style="width:100%;">
              </div>

              <hr style="border-top: dotted 2px; opacity: 50%;">

           <h5 class="font-weight-bold mt-4">Pickup<br>Doorprize</h5>
<p>Masukan kode yang tertera di tiket anda untuk melakukan cek doorprize</p>

<!-- FLASHDATA SUCCESS -->
<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success text-center rounded">
        <?= $this->session->flashdata('success') ?>
    </div>
<?php endif; ?>

<!-- FLASHDATA ERROR -->
<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger text-center rounded">
        <?= $this->session->flashdata('error') ?>
    </div>

              <?php endif; ?>

              <!-- FORM INPUT TICKET -->
              <form class="mt-4" method="GET" action="<?= base_url('scan/getdoorprize') ?>">
                <div class="form-group">
                  <input type="text" class="form-control" name="ticket" placeholder="Code ticket" autofocus autocomplete="off">
                </div>

                <button class="btn btn-danger btn-block" style="background:#d63031 !important;">
                  SUBMIT
                </button>
              </form>

            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>


<!-- ================================
     MODAL WINNER DETAIL
================================ -->
<!-- ================================
     MODAL WINNER DETAIL (FIXED)
================================ -->
<div class="modal fade" id="myModalAdd" tabindex="-1">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content" style="border-radius:1.25em !important;">

      <form method="POST" action="<?= base_url('scan/save_attachment') ?>" enctype="multipart/form-data">

        <div class="modal-header">
          <h5 class="modal-title">Informasi Pemenang Doorprize</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>

        <div class="modal-body">

          <input type="hidden" name="winner_id" value="<?= isset($winner) ? $winner->id : '' ?>">
          <input type="hidden" name="ticket" value="<?= isset($winner) ? $winner->guest_code : '' ?>">

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Perusahaan</label>
            <div class="col-sm-9">
              <input type="text" class="form-control info-winenr" readonly
                     value="<?= isset($winner) ? $winner->company_name : '' ?>">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Peserta</label>
            <div class="col-sm-9">
              <input type="text" class="form-control info-winenr" readonly
                     value="<?= isset($winner) ? $winner->guest_name : '' ?>">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Status Peserta</label>
            <div class="col-sm-9">
              <input type="text" class="form-control info-winenr" readonly
                     value="<?= isset($winner) ? $winner->position : '' ?>">
            </div>
          </div>

          <hr>
          <p>Detail :</p>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Doorprize Item</label>
            <div class="col-sm-9">
              <textarea class="form-control info-winenr" rows="5" readonly>
<?= isset($winner) ? $winner->doorprize_item : '' ?>
              </textarea>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Attachment</label>
            <div class="col-sm-9">
              <input type="file" accept="image/*" onchange="loadFile(event)" class="form-control" name="attach">
              <img id="output" class="img w-100 mt-2"/>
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



<!-- JS -->
<script src="<?= base_url();?>assets/plugins/jquery/jquery-3.4.1.min.js"></script>
<script src="<?= base_url();?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>

<script>
<?php if (isset($winner)): ?>
$(document).ready(function(){
    let modal = $('#myModalAdd');

    modal.on('shown.bs.modal', function () {
        modal.removeAttr('aria-hidden');
    });

    modal.modal({
        backdrop: 'static',
        keyboard: true
    });
});
<?php endif; ?>


</script>
 <script>
    var loadFile = function(event) {
      var output = document.getElementById('output');
      output.src = URL.createObjectURL(event.target.files[0]);
      output.onload = function() {
        URL.revokeObjectURL(output.src) // free memory
      }
    };
  </script>
</body>
</html>
