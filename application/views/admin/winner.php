<!DOCTYPE html>
<html lang="en">
<?php $this->load->view('base/head'); ?>
<style>
  .progress {
    padding: 3px !important;
  }

  .progress-bar {
    border-radius: 0.75em !important;
  }

  .layer {
    background-color: white;
    background-image: url('<?= base_url('assets/blank-ticket.png') ?>');
    background-size: cover !important;
    background-repeat: no-repeat;
    height: 525px !important;
    width: 250px !important;
    margin: 1.5em !important;
    margin-left: 15% !important;
    /* margin-left:2em !important;
    margin-bottom:2em !important; */
  }

  .info-ticket {
    margin-left: 2em !important;
    line-height: 1.5px !important;
  }

  .info-event {
    line-height: 1.5px !important;
  }
</style>

<body class="bg-secondary">

  <div class="connect-container align-content-stretch d-flex flex-wrap">
    <div class="page-container" style="margin-top:-3.5em !important;">

    <div class="page-header">
        <nav class="navbar navbar-expand container">
            <div class="logo-box"><a href="#" class="logo-text">KF38</a></div>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <ul class="navbar-nav">
                <li class="nav-item small-screens-sidebar-link">
                    <a href="#" class="nav-link"><i class="material-icons-outlined">menu</i></a>
                </li>
                <li class="nav-item nav-profile dropdown">
                    
                    
                </li>
                
            </ul>
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="#" class="nav-link">Tasks</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">Reports</a>
                    </li>
                </ul> -->
            </div>
            <div class="navbar-search">
                <form>
                    <div class="form-group">
                        <input type="text" name="search" id="nav-search" placeholder="Search...">
                    </div>
                </form>
            </div>
        </nav>
    </div>

      <div class="page-content">
        <div class="main-wrapper container pl-0 pr-0">
          <div class="row">
            <div class="col-md-8">
              <div class="page-title">
                <h2 class="font-weight-bold text-white">Pemenang Doorprize</h2>
                <p class="page-desc text-white">Toyota Manufacturing Club - Kaizen Festival 38</p>
              </div>
            </div>
            <div class="col-md-4 text-right">
              <img src="<?= base_url('assets/images/KF36.png') ?>" class="img w-50">
            </div>
          </div>

          <div class="row">
            <div class="col-lg-12 col-md-12">
              <div class="card rounded" style="min-height: 400px;">
                <div class="card-body rounded">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="card-title" style="color : #130f40;">DATA PEMENANG UNDIAN KF38</div>
                    </div>
                  </div>


                  <form action="" method="POST">
                    <input type="text" class="form-control text-center" placeholder="Masukan kode tiket" name="tiket">
                   
                    <center>
                    <input type="submit" class="btn btn-danger mt-3" value="Cek Kode Tiket" >
                    
                    </center>
                  </form>

                    <?php if (!empty($this->input->post())) { ?>

                    <?php if (!empty($cek_tiket)) { ?>
                        <div class="card mt-3 ">
                            <div class="card-body bg-success text-center"  style="border-radius: 10px;">
                                <h5>SELAMAT!</h5>
				<span><?= $cek_tiket['participant_name'] ?></span><br>
				<span><?= $cek_tiket['company'] ?></span><br>
                                <span>Tiket : <?= $cek_tiket['ticket_code'] ?></span><br>
                                <span>Anda memenangkan hadiah</span><br>
                                <span><b><?= $cek_tiket['prize'] ?></b></span>
                            </div>
                        </div>
                    <?php }else{ ?>
                        <div class="card mt-3">
                            <div class="card-body bg-danger text-center"  style="border-radius: 10px;color:#fff;">
                                <h5>Anda Belum Beruntung</h5>
                                <span>Coba lagi tahun depan!</span>
                            </div>
                        </div>
                    <?php } ?>

                    <?php } ?>
                  

                </div>
              </div>
            </div>
          </div>

        </div>
      </div>


      <div class="modal fade" id="myModalDetail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
          <div class="modal-content" style="border-radius:1.75em !important;">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalCenterTitle">Detail Data</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>

            <div class="modal-body">
              <div class="modal-title">Daftar Partisipan</div>
              <div class="table-responsive">
                <table class="table table-striped datatables" id="participant_table">
                  <thead class="bg-primary">
                    <tr class="text-center text-white">
                      <th class="text-white" scope="col">Tiket</th>
                      <th class="text-white" scope="col">Nama</th>
                      <th class="text-white" scope="col">Status</th>
                      <th class="text-white" scope="col">Circle</th>
                      <th class="text-white" scope="col">Tgl Regis</th>
                      <th class="text-white" scope="col">Check In</th>
                      <th class="text-white" scope="col">#</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>

          </div>
        </div>
      </div>

      <?php $this->load->view('base/footer'); ?>
    </div>

  </div>

  <?php $this->load->view('base/base_js'); ?>
  <script src="<?= base_url('assets/'); ?>js/html2canvas.js"></script>
  <script type="text/javascript">
    $('.datatables tbody').on('click', 'tr td .btn-detail', function () {
      var key = $(this).data('key');
      console.log(key);
      getModalDetail(key);
    });

    $('.datatables tbody').on('click', 'tr td .btn-manual-checkin', function () {
      var ticket_code = $(this).attr('ticket-code');
      var company_id = $(this).attr('id-company')

      console.log("ticket_code:" + ticket_code + " - id-company:" + company_id);
      manual_checkin(ticket_code, company_id);

    });

    function getModalDetail(param) {
      var key = param;
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('admin/fetch_detail_company') ?>",
        dataType: "JSON",
        data: { key: key },
        success: function (result) {
          console.log(result);

          // Clear the tbody
          $('#participant_table tbody').empty();

          // Append new rows
          for (var i = 0; i < result.length; i++) {
            var ticket_code = result[i]['ticket_code'];
            var guest_name = result[i]['guest_name'];
            var position = result[i]['position'];
            var circle_name = result[i]['circle_name'];
            var created_date = result[i]['att0'];
            var check_in = result[i]['att1'];

            var row = `
                    <tr>
                        <td>${ticket_code}</td>
                        <td>${guest_name}</td>
                        <td>${position}</td>
                        <td class='text-center'><b>${circle_name}</b></td>
                        <td class='text-center'><b>${created_date}</b></td>
                        <td>${check_in || ''}</td>
                        ${check_in === null
                ? `<td><button class='btn btn-sm btn-primary btn-manual-checkin' id-company='${key}' ticket-code='${ticket_code}'>CHECK IN</button></td>`
                : `<td></td>`
              }
                    </tr>
                `;
            $('#participant_table tbody').append(row);
          }

          // Show the modal
          $('#myModalDetail').modal('show');
        },
        error: function (xhr, status, error) {
          console.error("AJAX Error:", status, error);
        }
      });
    }
    
    function manual_checkin(p_id, id_company) {
      var v_id = p_id;
      var v_id_company = id_company;

      console.log('doing check in... v_id:' + v_id + ", v_id_company:" + v_id_company);

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('admin/manual_checkin') ?>",
        dataType: "JSON",
        data: { id: v_id },
        success: function (result) {
          console.log('Check-in successful, calling getModalDetail...');
          getModalDetail(v_id_company);
        },
        error: function (xhr, status, error) {
          console.error('AJAX error:', status, error);
        }
      });
    }

    $('#btn_download').click(function (e) {
      $('.layer').each(function (e) {
        var cur_id = $(this).attr('id');
        html2canvas(document.getElementById(cur_id),
          {
            allowTaint: true,
            useCORS: true,
            scale: 15,
            dpi: 300,
          }).then(function (canvas) {
            var anchorTag = document.createElement("a");
            document.body.appendChild(anchorTag);
            anchorTag.download = "TICKET#" + cur_id + ".png";
            anchorTag.href = canvas.toDataURL();
            anchorTag.target = '_blank';
            anchorTag.click();
          });
      });
    });

  </script>

</body>

</html>