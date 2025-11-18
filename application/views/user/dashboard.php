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
    background-image: url('<?= base_url('assets/blank-ticket-new.png') ?>') !important;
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

      <?php $this->load->view('base/topbar'); ?>

      <div class="page-content">
        <div class="main-wrapper container">
          <div class="row">
            <div class="col-md-8">
              <div class="page-title">
                <h2 class="font-weight-bold text-white">Dashboard</h2>
                <p class="page-desc text-white">Toyota Manufacturing Club - Kaizen Festival 38</p>
              </div>
            </div>
            <div class="col-md-4 text-right">
              <img src="<?php echo base_url(); ?>assets/images/KF36.png" class="img w-50">
            </div>
          </div>

          <div class="row mt-2">
            <div class="col-lg-12 col-md-12">
              <div class="card card-rounded shadow body">
                <div class="card-body">

                  <div class="row">
                    <div class="col-md-6">
                      <div class="card-title" style="color : #130f40;">DATA PESERTA KF38</div>
                    </div>
                    <div class="col-md-6 text-right">
                      <?php if ($dashboard_info->available_ticket != 0):
                      ?>
                        <button class="btn btn-xs btn-danger btn-add rounded" style="background-color: #d63031 !important; color:white !important;"><i class="fa fa-plus"></i> Tambah Data</button>
                      <?php else:
                      ?>
                        <button class="btn btn-xs btn-danger rounded" disabled><i class="fa fa-plus"></i> Kouta Habis</button>
                      <?php endif;
                      ?>
                    </div>
                  </div>

                  <div class="alert alert-warning" role="alert">
                    Anda hanya dapat mendaftarkan member sesuai qouta yang tersedia
                  </div>

                  <div class="row">
                    <div class="col-md-3">
                      <div class="card card-transparent stats-card">
                        <div class="card-body">
                          <div class="stats-info">
                            <h1 class="text-dark"><b><?= $dashboard_info->qouta
                                                      ?></b></h1>
                            <p class="stats-text text-dark">Total kouta</p>
                          </div>
                          <div class="stats-icon change-success">
                            <i class="material-icons">people_alt</i>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-9">
                      <span class="h5">Progres<br>Registrasi : <?= "(" . $dashboard_info->registered . "/" . $dashboard_info->qouta . ")";
                                                                ?></span>
                      <div class="progress text-right mt-4" style="height: 25px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: <?= $dashboard_info->percent_registed
                                                                                                                                          ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?= $dashboard_info->percent_registed
                                                                                                                                                                                                          ?> %</div>
                      </div>
                    </div>
                  </div>


                </div>
              </div>
              <div class="card card-rounded noshadow">
                <div class="card-body">

                  <div class="table-responsive">
                    <table class="table table-striped datatables">
                      <thead class="bg-danger" style="background-color:#d63031 !important;">
                        <tr class="text-center text-white">
                          <th class="text-white" scope="col">No.</th>
                          <th class="text-white" scope="col">Tiket</th>
                          <th class="text-white" scope="col">Nama</th>
                          <th class="text-white" scope="col">Status</th>
                          <th class="text-white" scope="col">Circle</th>
                          <!-- <th class="text-white" scope="col">Stream</th> -->
                          <th class="text-white" scope="col">Email</th>
                          <th class="text-white" scope="col">Hadir</th>
                          <th class="text-white" scope="col"></th>
                          <th class="text-white" scope="col"></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php $no = 1;
                        foreach ($list_participant as $key => $data): ?>
                          <tr class="text-center">
                            <td><?= $no++; ?></td>
                            <td><?= $data['ticket_code']; ?></td>
                            <td><?= $data['guest_name']; ?></td>
                            <td><?= $data['position']; ?></td>
                            <td><?= $data['circle_name']; ?></td>
                            <!-- <td><?= $data['stream_name']; ?></td> -->
                            <td><?= $data['guest_mail']; ?></td>
                            <?php if(!empty($data['att1'])){ ?>
                              <td><span class="badge badge-success">sudah</span></td>
                            <?php }else{ ?>
                              <td><span class="badge badge-warning">belum</span></td>
                             <?php } ?>
                            <td width="50">
                              <button class="btn btn-primary btn-xs btn-block btn-detail" data-key="<?= $data['id']; ?>">Detail</button>
                            </td>
                            <td width="50">
                              <a href="<?= base_url('users/delparticipant/' . $data['id'] . ''); ?>">
                                <button class="btn btn-danger btn-xs btn-block">Batal</button>
                              </a>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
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
              <h5 class="modal-title" id="exampleModalCenterTitle">Tambah Data</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
           <form id="formAddParticipant" method="POST" action="<?= base_url('users/register_new_participant'); ?>">
              <div class="modal-body">
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group row d-none">
                      <label class="col-sm-3 col-form-label">Code</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control" name="txt_code" value="<?= $sess['company_id'] ?>" id="company_id" readonly>
                      </div>
                    </div>
                    <div class="form-group row d-none">
                      <label class="col-sm-3 col-form-label">Ticket</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control" name="txt_ticket" value="<?= $current_ticket ?>" readonly>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Perusahaan</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control" name="txt_company" value="<?= $sess['company_name'] ?>" readonly>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Nama Peserta</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control" name="txt_name" onfocus="this.removeAttribute('readonly');" autofocus required>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Status</label>
                      <div class="col-sm-9">
                        <select class="form-control" name="opt_status" id="opt_status" style="width:100%; border-radius: 1.75em !important;" required>
                          <optgroup label="Pilih status anda dalam acara KF 37">
                            <option value=" ">Pilih salah satu</option>
                            <?php foreach ($list_position as $key => $value): ?>
                              <option value="<?= $value['position_name']; ?>"><?= $value['position_name']; ?></option>
                            <?php endforeach; ?>
                          </optgroup>
                        </select>
                      </div>
                    </div>
                    <div class="d-none" id="addons_opt">
                      <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Kategori</label>
                        <div class="col-sm-9">
                          <select class="form-control" name="opt_cat" id="opt_cat" style="width:100%; border-radius: 1.75em !important;">
                            <optgroup label="Pilih kategori circle">
                              <option value=" ">Pilih salah satu</option>
                              <?php foreach ($list_group_circle as $key => $value1): ?>
                                <option value="<?= $value1['circle_group']; ?>"><?= $value1['circle_group']; ?></option>
                              <?php endforeach; ?>
                            </optgroup>
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Nama Circle</label>
                        <div class="col-sm-9">
                          <select class="form-control" name="opt_circle" id="opt_circle" style="width:100%; border-radius: 1.75em !important;">
                            <optgroup label="Pilih nama circle anda">
                            </optgroup>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="d-none" id="addons_opt1">
                      <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Kategori</label>
                        <div class="col-sm-9">
                          <select class="form-control" name="opt_cat1" id="opt_cat1" style="width:100%; border-radius: 1.75em !important;">
                            <optgroup label="Pilih kategori circle">
                              <option value=" ">Pilih salah satu</option>
                              <option value="Manager">Manager</option>
                              <option value="Non Manager">Non Manager</option>
                            </optgroup>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">No. Whatsapp</label>
                      <div class="col-sm-9">
                        <input type="number" class="form-control" name="txt_phone" onfocus="this.removeAttribute('readonly');" autofocus required>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Email</label>
                      <div class="col-sm-9">
                        <input type="email" class="form-control" name="txt_mail" onfocus="this.removeAttribute('readonly');" autofocus required>
                        <small class="text-danger">*** Pastikan Anda Menyimpan Data dengan Benar Karena Tiket akan di kirimkan via email yang terdaftar Sudah Tidak Dapat Dibatalkan</small>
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
    </div>


    <div class="modal fade" id="myModalDetail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:1.75em !important;">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalCenterTitle">Detail Data</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>

          <div class="modal-body">
            <div class="row">

              <style>
                .body-bg {
                  /* background: url('<?= base_url('assets/hero-bg.png') ?>'); */
                  background: url('<?= base_url('assets/bg-blue.svg') ?>');
                  background-repeat: np-repeat;
                  background-size: 100% auto;
                  background-attachment: fixed;
                }

                /* Main Ticket Style */
                .ticketContainer {
                  display: flex;
                  flex-direction: column;
                  align-items: center;
                }

                .ticket {
                  /* animation: bouncingCard 0.6s ease-out infinite alternate; */
                  background-color: white;
                  color: darkslategray;
                  border-radius: 12px;
                }

                .ticketShadow {
                  /* animation: bouncingShadow 0.6s ease-out infinite alternate; */
                  margin-top: 4px;
                  width: 95%;
                  height: 12px;
                  border-radius: 50%;
                  background-color: rgba(0, 0, 0, 0.4);
                  filter: blur(12px);
                }

                /* Ticket Content */
                .ticketTitle {
                  font-size: 1.5rem;
                  font-weight: 700;
                  padding: 12px 16px 4px;
                }

                hr {
                  width: 90%;
                  border: 1px solid #efefef;
                }

                .ticketDetail {
                  font-size: 1rem;
                  font-weight: 500;
                  padding: 4px 16px;
                }

                .ticketSubDetail {
                  /* display: flex; */
                  /* justify-content: space-between; */
                  font-size: 1rem;
                  /* padding: 16px; */
                  padding-bottom: 20px;
                }

                /* Ticket Ripper */
                .ticketRip {
                  display: flex;
                  justify-content: space-between;
                  align-items: center;
                }

                .circleLeft {
                  width: 12px;
                  height: 24px;
                  background-color: rgba(19, 15, 64, 1.0);
                  border-radius: 0 12px 12px 0;
                }

                .ripLine {
                  width: 100%;
                  border-top: 3px solid #B7B5E4;
                  border-top-style: dashed;
                }

                .circleRight {
                  width: 12px;
                  height: 24px;
                  background-color: rgba(19, 15, 64, 1.0);
                  border-radius: 12px 0 0 12px;
                }
              </style>

              <div class="col-md-5 capture body-bg" id="1">
                <div class="ticketContainer mt-4 p-4">
                  <div class="ticket">
                    <div class="logo-box">
                      <a href="#" class="logo-text">
                        <img src="<?php echo base_url(); ?>assets/images/KF36.png" class="img w-100">
                      </a>
                    </div>
                    <hr>
                    <div class="ticketDetail">
                      <div>Name : &ensp; <span class="p-name"></span></div>
                      <div>Company : &nbsp; <span class="p-company"></span></div>
                      <div>Status : &emsp; <span class="p-circle"></span></div>
                    </div>
                    <div class="ticketRip">
                      <div class="circleLeft"></div>
                      <div class="ripLine"></div>
                      <div class="circleRight"></div>
                    </div>
                    <div class="ticketSubDetail text-center mt-2">
                      <div class="text-center">
                        <p class="info-event">Integrity Convention Center</p>
                        <p class="info-event">30 November 2024</p>
                        <img class="img-fluid p-qrcode" />
                        <p class="info-event p-ticket btn btn-primary">Kode Unik :<b>...</b></p>
                      </div>
                    </div>
                  </div>
                  <div class="ticketShadow"></div>
                </div>
                <!-- <div class="bg-primary justify-content-center align-items-center">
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
                        <p class="info-event p-ticket mt-2">Kode Unik :<b>...</b></p>                    
                      </div>
                    </div>
                  </div>                  -->
              </div>

              <div class="col-md-7">
                <div class="card rounded">
                  <div class="card-body rounded">
                    <div class="card-title">Informasi Registrasi</div>
                    <div class="alert alert-danger" role="alert">
                      Harap Unduh & Simpan tiket ini ! anda di wajibkan membawa dan memperlihatkan tiket ini selama acara berlangsung
                    </div>
                    <h4 class="p-name"><b>...</b></h4>
                    <h6 class="p-company">...</h6>
                    <h6 class="p-circle">...</h6>
                    <h6 class="p-stream">...</h6>
                    <h6 class="p-phone">...</h6>
                    <h6 class="p-email">...</h6>
                    <hr style="border-top:2.5px dotted black;">
                    <h6 class="p-register-date">...</h6>
                  </div>
                </div>
                <div class="card rounded">
                  <div class="card-body rounded">
                    <button class="btn btn-primary rounded btn-block" id="btn_download"><i class="fa fa-download"></i> Unduh tiket anda</button>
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

  <?php $this->load->view('base/base_js'); ?>

<script>
document.getElementById('formAddParticipant').addEventListener('submit', function(e) {
    const confirmMsg = "Apakah Anda Yakin Data Benar ?\nKarena Data Yang Sudah Tersimpan Akan Terkirim ke Email dan Tidak Akan Bisa Dibatalkan.";
    if (!confirm(confirmMsg)) {
        e.preventDefault(); // batalkan submit jika user klik Cancel
    }
});
</script>
  <script src="<?= base_url('assets/'); ?>js/html2canvas.js"></script>
  <script type="text/javascript">
    $(document).ready(function() {

      $('.btn-add').click(function(e) {
        $('#myModalAdd').modal('show');
      });

      $('#opt_status').change(function() {
        var key = $(this).val();
        console.log('Selected value: ', key); // Debugging
        if (key == 'Peserta Circle') {
          $('#addons_opt').removeClass('d-none');
          $('#addons_opt1').addClass('d-none');
        } else if (key == 'Observer') {
          $('#addons_opt').addClass('d-none');
          $('#addons_opt1').removeClass('d-none');
        } else {
          $('#addons_opt').addClass('d-none');
          $('#addons_opt1').addClass('d-none');
        }
      });

      $('#opt_cat').change(function() {
        var key = $(this).val();
        var company = $('#company_id').val();
        // console.log(key);
        // console.log(company);                
        $.ajax({
          type: "POST",
          url: "<?= base_url('users/fetch_circle_company') ?>",
          dataType: "JSON",
          data: {
            key: key,
            company: company
          },
          success: function(data) {
            console.log(data);
            var html = '';
            var i;
            var html = '<option value=" ">Pilih salah satu</option>';
            for (i = 0; i < data.length; i++) {
              html += '<option value=' + data[i].id + '>' + data[i].circle_name + '</option>';
            }
            $('#opt_circle').html(html);
          }
        });
      });

    });

    $('.datatables tbody').on('click', 'tr td .btn-detail', function() {
      var key = $(this).data('key');
      console.log(key);
      getModalDetail(key);
    });

    function getModalDetail(param) {
      var key = param;
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('users/fetch_detail_registration') ?>",
        dataType: "JSON",
        data: {
          key: key
        },
        success: function(result) {
          console.log(result);
          $('.p-name').html(result.guest_name);
          $('.p-company').html(result.company_name);
          $('.p-circle').html(result.position);
          $('.p-stream').html(result.stream_name);
          // $('.p-qrcode').attr("src", "https://qrcode.tec-it.com/API/QRCode?data=" + result.ticket_encypt + "&backcolor=%23ffffff&size=small&quietzone=1&errorcorrection=H");
          $('.p-qrcode').attr("src", "<?= base_url('assets/images/qrcode/') ?>" + result.ticket_encypt + ".png");
          $('.p-ticket').html("Kode Unik : " + result.ticket_code);
          $('.p-phone').html(result.guest_phone);
          $('.p-email').html(result.guest_mail);
          $('.p-register-date').html("Tanggal Registrasi :" + result.att0);
          $('#myModalDetail').modal('show');
        }
      });
    }

    $('#btn_download').click(function(e) {
      $('.capture').each(function(e) {
        var cur_id = $(this).attr('id');
        html2canvas(document.getElementById(cur_id), {
          allowTaint: true,
          useCORS: true,
          scale: 15,
          dpi: 300,
        }).then(function(canvas) {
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