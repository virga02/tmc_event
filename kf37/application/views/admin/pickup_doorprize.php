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
								<h2 class="font-weight-bold text-dark">Dashboard.</h2>
								<p class="page-desc text-dark">Toyota Manufacturing Club - Kaizen Festival 38</p>
							</div>
						</div>
						<div class="col-md-4 text-right">
							<img src="<?= base_url('assets/images/KF36.png') ?>" class="img w-50">
						</div>	            
					</div>


          <div class="row mt-4  ">
						<div class="col-lg-12 col-md-12">

              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="text-center h3" style="color : #130f40;"><b>PICKUP DOORPRIZE</b><br>EVENT Kaizen Festival 38</div>
                    </div>
                  </div>

                  <hr>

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
                              <th class="text-white" scope="col">No.</th>
                              <th class="text-white" scope="col">Ticket Code</th>
                              <th class="text-white" scope="col">Name Participant</th>
                              <th class="text-white" scope="col">Company</th>
                              <th class="text-white" scope="col">Doorprize</th>
                            </tr>
                          </thead>
                          <tbody>       
                            <?php $no=1; foreach ($datalist as $key => $value):?>
                              <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $value['guest_code'] ?></td>
                                <td
                                    data-data1="<?= $value['id'];?>"
                                    data-data2="<?= $value['guest_code'];?>"
                                    data-data3="<?= $value['guest_name'];?>"
                                    data-data4="<?= $value['guest_company'];?>"
                                    data-data5="<?= $value['doorprize'];?>"
                                ><?= $value['guest_name'] ?></td>
                                <td><?= $value['guest_company'] ?></td>
                                <td><?= $value['doorprize'] ?></td>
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
                              <th class="text-white" scope="col">No.</th>
                              <th class="text-white" scope="col">Ticket Code</th>
                              <th class="text-white" scope="col">Name Participant</th>
                              <th class="text-white" scope="col">Company</th>
                              <th class="text-white" scope="col">Doorprize</th>
                              <th class="text-white" scope="col">Pickup Time</th>
                            </tr>
                          </thead>
                          <tbody>       
                            <?php $no=1; foreach ($datalisthistory as $key => $value):?>
                              <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $value['guest_code'] ?></td>
                                <td><?= $value['guest_name'] ?></td>
                                <td><?= $value['guest_company'] ?></td>
                                <td><?= $value['doorprize'] ?></td>
                                <td><?= $value['pickup_time'] ?></td>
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

      <div class="modal fade" id="myModalDetail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
          <div class="modal-content" style="border-radius:1.75em !important;">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalCenterTitle">Detail Data</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>

            <form method="POST" enctype="multipart/form-data">
              <div class="modal-body"> 
                <div class="form-group row d-none">
                  <label class="col-sm-3 col-form-label">ID</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control txt_id val1 text-black" name="txt_id" value="Loading ... " readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Ticket Code</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control txt_company val2 text-black" name="txt_company" value="Loading ... " readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Name</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control txt_circle val3 text-black" name="txt_circle" value="Loading ... " readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Company</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control txt_present val4 text-black" name="txt_present"  readonly>
                  </div>
                </div> 
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Doorprize</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control txt_present val5 text-black" name="txt_present"  readonly>
                  </div>
                </div>    
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Attachment</label>
                  <div class="col-sm-9">
                  <input type="file" accept="image/*" onchange="loadFile(event)" class="form-control" name="attach" required>
                  <img id="output" class="img w-100 mt-2"/>
                  </div>
                </div>              
              </div>

              <!-- <a href="" class="url-confirm"> -->
                <div class="modal-footer">
                  <button type="submit" class="btn btn-block btn-primary rounded">Pickup</button>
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
    $('.pickup tbody').on('click', 'tr td', function () {
			var data1   = $(this).data('data1');  
			var data2   = $(this).data('data2');  
			var data3   = $(this).data('data3');  
			var data4   = $(this).data('data4');  
			var data5   = $(this).data('data5');  

      $('.val1').val(data1);
      $('.val2').val(data2);
      $('.val3').val(data3);
      $('.val4').val(data4);
      $('.val5').val(data5);

      $('#myModalDetail').modal('show');  		
    });  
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
