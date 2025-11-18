<!DOCTYPE html>
<html lang="en">
<?php $this->load->view('base/head'); ?>
<style>

  .progress{
    padding:3px !important;
  }

  .progress-bar{ 
    border-radius: 0.75em !important;
  }

  .layer{
    background-color:white;
    background-image: url('<?= base_url('assets/blank-ticket.png') ?>');
    background-size: cover !important;
    background-repeat: no-repeat;
    height: 525px !important;
    width: 250px !important;    
    margin:1.5em !important;
    margin-left:15% !important;
    /* margin-left:2em !important;
    margin-bottom:2em !important; */
  }              

  .info-ticket{
    margin-left:2em !important;
    line-height:1.5px !important;
  }

  .info-event{
    line-height:1.5px !important;
  }

</style>
<body class="bg-secondary">

	<div class="connect-container align-content-stretch d-flex flex-wrap">
		<div class="page-container" style="margin-top:-3.5em !important;">

			<?php $this->load->view('base/topbar_admin'); ?>

			<div class="page-content">
				<div class="main-wrapper container pl-0 pr-0">
					<div class="row">
						<div class="col-md-8">
							<div class="page-title">
								<h2 class="font-weight-bold text-white">Dashboard.</h2>
								<p class="page-desc text-white">Toyota Manufacturing Club - Kaizen Festival 38</p>
							</div>
						</div>
						<div class="col-md-4 text-right">
							<img src="<?= base_url('assets/images/KF36.png') ?>" class="img w-50">
						</div>	            
					</div>


          <div class="row">
						<div class="col-lg-12 col-md-12">

              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="card-title" style="color : #130f40;">DATA SCAN MAKAN<br>OBSERVER & TOP MANAGEMENT KF38</div>
                    </div>
                    <div class="col-md-12">

                      <ul class="nav nav-pills pb-4" id="myTab" role="tablist">
                        <li class="nav-item">
                          <a class="nav-link active" data-toggle="tab" href="#data1" role="tab" style="font-size:12px;">Baru</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" data-toggle="tab" href="#data2" role="tab" style="font-size:12px;">Riwayat</a>
                        </li>             
                      </ul> 

                      <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="data1" role="tabpanel" aria-labelledby="presence-tab">
                          <div class="table-responsive">
                            <table class="table table-striped datatables pickup">
                              <thead class="bg-primary">
                                <tr class="text-center text-white">
                                  <th class="text-white" scope="col">Nama Perusahaan</th>
                                  <th class="text-white" scope="col">OBS</th>
                                  <th class="text-white" scope="col">TOPM</th>
                                  <th class="text-white" scope="col">Total Register</th>
                                  <th class="text-white" scope="col">Total Hadir</th>
                                  <th class="text-white" scope="col">#</th>
                                </tr>
                              </thead>
                              <tbody>      
                                <?php $no=1; foreach ($list_data_2 as $key => $data):?>
                                  <tr>
                                    <td 
                                      data-key="<?= $data['company_id'];?>"
                                      data-company="<?= $data['company_name'];?>"
                                      data-present="<?= $data['is_present'];?>"
                                      ><?= $data['company_name'];?></td>
                                    <td class="text-center"><?= $data['ob'];?></td>
                                    <td class="text-center"><?= $data['tm'];?></td>
                                    <td class="text-center"><?= $data['is_regis'];?></td>
                                    <td class="text-center"><?= $data['is_present'];?></td>
                                    <td class="text-center"><?= $data['status_desc'];?></td>
                                  </tr>                          
                                <?php endforeach; ?>                                         
                              </tbody>
                            </table>
                          </div>
                        </div>
                        <div class="tab-pane fade show" id="data2" role="tabpanel" aria-labelledby="presence-tab">
                          <div class="table-responsive">
                            <table class="table table-striped datatables pickup">
                              <thead class="bg-primary">
                              <tr class="text-center text-white">
                                <th class="text-white" scope="col">Company Name</th>
                                <th class="text-white" scope="col">Total Hadir</th>
                                <th class="text-white" scope="col">PIC</th>
                              </tr>
                            </thead>
                            <tbody>      
                              <?php $no=1; foreach ($riwayat_2 as $key => $data):?>
                                <tr>
                                  <td class="text-center"><?= $data['company_name'];?></td>
                                  <td class="text-center"><?= $data['is_present'];?></td>
                                  <td class="text-center"><?= $data['pic'];?></td>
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

						</div>
					</div>


				</div>
			</div>

      <div class="modal fade" id="myModalDetail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
          <div class="modal-content" style="border-radius:1.75em !important;">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalCenterTitle">Detail Data</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>

            <form action="<?= base_url('admin/confirmlunch_2/'.$stream.'') ?>" method="POST">
              <div class="modal-body" style="height:75vh !important; overflow-y: scroll;"> 
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">ID</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control txt_id" name="txt_id" value="Loading ... " readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Perusahaan</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control txt_company" name="txt_company" value="Loading ... " readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Total Kehadiran</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control txt_present" name="txt_present"  readonly>
                  </div>
                </div>              
                <div class="modal-title">Daftar Kehadiran</div>
                <div class="table-responsive">
                  <table class="table table-striped datatables3" id="participant_table">
                    <thead class="bg-primary">
                      <tr class="text-center text-white">
                        <th class="text-white" scope="col">Nama</th>
                        <th class="text-white" scope="col">Kedatangan</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td colspan=3>Loading ... </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">PIC</label>
                  <div class="col-sm-9">
                    <select name="txt_pic" id="pic" class="form-control pic" required>

                    </select>
                  </div>
                </div> 

              </div>

              <!-- <a href="" class="url-confirm"> -->
                <div class="modal-footer">
                  <button type="submit" class="btn btn-block btn-primary rounded">Konfirmasi Data</button>
                </div>
              <!-- </a> -->

            </form>

          </div>
        </div>
      </div>          

			<?php $this->load->view('base/footer'); ?>
		</div>

	</div>

	<?php $this->load->view('base/base_js'); ?>
  <script src="<?= base_url('assets/'); ?>js/html2canvas.js"></script>
  <script type="text/javascript">
    $('.datatables tbody').on('click', 'tr td', function () {
			var key  = $(this).data('key');  
			var company = $(this).data('company');  
			var present = $(this).data('present');  

      $('.txt_id').val(key);
      $('.txt_company').val(company);
      $('.txt_present').val(present);

      // console.log(key);
      getModalDetail(key); 			
    });  

    $('.datatables3').dataTable({
      aLengthMenu: [
          [25, 50, 100, 200, "All"],
          [25, 50, 100, 200, "All"]
      ],
      iDisplayLength: 25,      
      lengthChange : false,
      searching: false,          
    });       

    function getModalDetail(param){
      var key = param;
      var url = "<?= base_url(); ?>admin/confirmlunch_2/" + key;
      $.ajax({ 
        type : "POST",
        url  : "<?php echo base_url('admin/fetch_detail_supproting')?>",
        dataType : "JSON",
        data : {key : key},  
        success: function(result){   
          console.log(result);       

          $('#pic').html('<option value="">Pilih salah satu</option>');
          $('#participant_table tbody').html('');
          for (var i = 0; i < result.length; i++) { 
            var guest_code      = result[i]['ticket_code'];
            var guest_name      = result[i]['guest_name'];
            var created_date    = result[i]['att1'];
            $('#participant_table tbody').append("<tr> <td>"+guest_name+"</td> <td class='text-center'><b>"+created_date+"</b></td> </tr>");
            $('#pic').append("<option value="+guest_code+">"+guest_name+"</option>");
          }       

          // $('.url-confirm').attr("href",url); 
          $('#myModalDetail').modal('show');  

        }
      });         
    }
    

  </script>	

</body>

</html>
