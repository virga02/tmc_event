
<script src="<?= base_url();?>assets/plugins/jquery/jquery-3.4.1.min.js"></script>
<script src="<?= base_url();?>assets/plugins/bootstrap/popper.min.js"></script>
<script src="<?= base_url();?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="<?= base_url();?>assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<script src="<?= base_url();?>assets/plugins/treejs/jstree.min.js"></script>
<script src="<?= base_url();?>assets/js/connect.min.js"></script>
<script src="<?= base_url();?>assets/plugins/DataTables/datatables.min.js"></script>
<script src="<?= base_url();?>assets/plugins/DataTables/dataTables.buttons.min.js"></script>
<script src="<?= base_url();?>assets/plugins/DataTables/jszip.min.js"></script>
<script src="<?= base_url();?>assets/plugins/DataTables/pdfmake.min.js"></script>
<script src="<?= base_url();?>assets/plugins/DataTables/jszip.min.js"></script>
<script src="<?= base_url();?>assets/plugins/DataTables/buttons.html5.min.js"></script>
<script src="<?= base_url();?>assets/plugins/DataTables/buttons.print.min.js"></script>		
<script src="<?= base_url();?>assets/js/sweetalert.min.js"></script>

<script type="text/javascript">
  $(document).ready(function(){
    <?php if($this->session->flashdata('success') != null ) { ?>
      swal("Success","<?php echo $this->session->flashdata('success') ?>","success");
    <?php }else if($this->session->flashdata('error') != null) { ?>
      swal("Error","<?php echo $this->session->flashdata('error') ?>","warning");
    <?php } ?>
  });
</script>   

<script type="text/javascript">

  $(document).ready(function() {
    "use strict";

    $('.datatables').dataTable({
      aLengthMenu: [
          [25, 50, 100, 200, "All"],
          [25, 50, 100, 200, "All"]
      ],
      iDisplayLength: 25,      
      lengthChange : false,
      searching: true,
      dom: 'Bfrtip',
      buttons: [
        'csv', 'excel', 'print' 
      ],            
    });  
    
    $('.datatables2').dataTable({
      aLengthMenu: [
          [25, 50, 100, 200, "All"],
          [25, 50, 100, 200, "All"]
      ],
      iDisplayLength: 25,      
      lengthChange : false,
      searching: true,          
    });  
   
    
    $('.fullscreen').click(function(e){
      parent.toggleFullScreen();
    });  
    
    function toggleFullScreen() {
      if (!document.fullscreenElement &&    // alternative standard method
          !document.mozFullScreenElement && !document.webkitFullscreenElement && !document.msFullscreenElement ) {  // current working methods
        if (document.documentElement.requestFullscreen) {
          document.documentElement.requestFullscreen();
        } else if (document.documentElement.msRequestFullscreen) {
          document.documentElement.msRequestFullscreen();
        } else if (document.documentElement.mozRequestFullScreen) {
          document.documentElement.mozRequestFullScreen();
        } else if (document.documentElement.webkitRequestFullscreen) {
          document.documentElement.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
        }
      } else {
        if (document.exitFullscreen) {
          document.exitFullscreen();
        } else if (document.msExitFullscreen) {
          document.msExitFullscreen();
        } else if (document.mozCancelFullScreen) {
          document.mozCancelFullScreen();
        } else if (document.webkitExitFullscreen) {
          document.webkitExitFullscreen();
        }
      }
    }	    
  });


</script>   
