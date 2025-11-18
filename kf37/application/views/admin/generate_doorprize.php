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


          <div class="row">
						<div class="col-lg-12 col-md-12">

              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-8">
                      <div class="card-title" style="color : #130f40;">GENERATE<br>DOORPRIZE Kaizen Festival 38</div>
                    </div>
                    <div class="col-md-4 text-right">
                      <a href="<?= base_url('admin/generate_now');?>">
                        <button class="btn btn-primary text-center">GENERATE NOW</button>
                      </a>
                    </div>
                  </div>

                  <hr>

                  <div class="table-responsive">
                    <table class="table table-striped datatables">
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
                            <td><?= $value['guest_name'] ?></td>
                            <td><?= $value['guest_company'] ?></td>
                            <td><?= $value['doorprize'] ?></td>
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

      <div class="modal fade" id="myModalDetail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
          <div class="modal-content" style="border-radius:1.75em !important;">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalCenterTitle">Detail Data</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>

            <form action="<?= base_url('admin/confirmlunch_1/'.$stream.'') ?>" method="POST">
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
                  <label class="col-sm-3 col-form-label">Nama Circle</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control txt_circle" name="txt_circle" value="Loading ... " readonly>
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
    $('.datatables2 tbody').on('click', 'tr td', function () {
			var key     = $(this).data('key');  
			var circle  = $(this).data('circle');  
			var company = $(this).data('company');  
			var present = $(this).data('present');  
			var stream  = $(this).data('stream');  
      var pic     = $('.pic').val();

      $('.txt_id').val(key);
      $('.txt_company').val(company);
      $('.txt_circle').val(circle);
      $('.txt_present').val(present);

      getModalDetail(key,stream,pic); 			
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

    function getModalDetail(param,param2,pic){

      var key = param;
      var url = "<?= base_url(); ?>admin/confirmlunch_1/" + key + "/" + param2 + "/" + pic;
      $.ajax({ 
        type : "POST",
        url  : "<?php echo base_url('admin/fetch_detail_circle')?>",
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
