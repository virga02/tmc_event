<!DOCTYPE html>
<html lang="en">
<?php $this->load->view('base/head'); ?>

<body class="bg-secondary">

  <div class="connect-container align-content-stretch d-flex flex-wrap">
    <div class="page-container" style="margin-top:-3.5em !important;">
      <?php $this->load->view('base/topbar_admin'); ?>

      <div class="page-content">
        <div class="main-wrapper container pl-0 pr-0">

          <div class="row">
            <div class="col-md-8">
              <div class="page-title">
                <h2 class="font-weight-bold text-white">Master Circle</h2>
                <p class="page-desc text-white">Toyota Manufacturing Club - Kaizen Festival 38</p>
              </div>
            </div>
            <div class="col-md-4 text-right">
              <img src="<?= base_url('assets/images/KF36.png') ?>" class="img w-50">
            </div>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <div class="card rounded">
                <div class="card-body rounded">
                  <div class="row mb-3">
                    <div class="col-md-6">
                      <div class="card-title" style="color : #130f40;">Data Circle</div>
                    </div>
                    <div class="col-md-6 text-right">
                      <button class="btn btn-primary rounded" data-toggle="modal" data-target="#modalAddCircle">
                        + Tambah Circle
                      </button>
                    </div>
                  </div>

                  <div class="table-responsive">
                    <table class="table table-striped datatables">
                      <thead class="bg-primary">
                        <tr class="text-center text-white">
                          <th>No</th>
                          <th>Group</th>
                          <th>Company</th>
                          <th>Circle Name</th>
                          <th>Stream Code</th>
                          <th>Created</th>
                          <th>Seq</th>
                          <th>#</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php $no = 1; foreach ($circle_list as $row): ?>
                          <tr class="text-center">
                            <td><?= $no++ ?></td>
                            <td><?= $row['circle_group'] ?></td>
                            <td><?= $row['company_name'] ?></td>
                            <td><?= $row['circle_name'] ?></td>
                            <td><?= $row['stream_code'] ?></td>
                            <td><?= $row['created_date'] ?></td>
                            <td><?= $row['seq'] ?></td>
                            <td>
                              <a href="<?= base_url('admin/circle_delete/'.$row['id']) ?>" 
                                 class="btn btn-sm btn-danger rounded"
                                 onclick="return confirm('Hapus data ini?')">
                                 Hapus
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

      <!-- MODAL TAMBAH -->
      <div class="modal fade" id="modalAddCircle" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
          <div class="modal-content rounded">
            <div class="modal-header">
              <h5 class="modal-title">Tambah Circle Baru</h5>
              <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form method="post" action="<?= base_url('admin/circle_store') ?>">
              <div class="modal-body">
                <div class="form-group">
  <label>Circle Group</label>
  <select name="circle_group" class="form-control" required>
    <option value="">-- Pilih Circle Group --</option>
    <?php foreach ($category_list as $cat): ?>
      <option value="<?= $cat['category']; ?>"><?= $cat['category']; ?></option>
    <?php endforeach; ?>
  </select>
</div>

            <div class="form-group">
  <label>Company</label>
  <select name="company_id" id="company_id" class="form-control" required>
    <option value="">-- Pilih Company --</option>
    <?php foreach ($company_list as $c): ?>
      <option value="<?= $c['code_initial']; ?>" data-name="<?= $c['company_name']; ?>">
        <?= $c['company_name']; ?>
      </option>
    <?php endforeach; ?>
  </select>
</div>

<div class="form-group">
  <label>Company Name</label>
  <input type="text" name="company_name" id="company_name" class="form-control" readonly>
</div>

                <div class="form-group">
                  <label>Circle Name</label>
                  <input type="text" name="circle_name" class="form-control" required>
                </div>
      <div class="form-group">
  <label>Stream</label>
  <select name="stream_code" id="stream_code" class="form-control" required>
    <option value="">-- Pilih Stream --</option>
    <?php foreach ($stream_list as $s): ?>
      <option value="<?= $s['stream_code']; ?>"><?= $s['stream_name']; ?></option>
    <?php endforeach; ?>
  </select>
</div>

                <div class="form-group">
                  <label>Seq</label>
                  <input type="number" name="seq" class="form-control">
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <?php $this->load->view('base/footer'); ?>
    </div>
  </div>

  <?php $this->load->view('base/base_js'); ?>
  <script>
    $(document).ready(function(){
      $('.datatables').DataTable();
    });
  </script>
  <script>
$(document).ready(function(){
  // Saat dropdown company berubah
  $('#company_id').change(function(){
    var selectedOption = $(this).find('option:selected');
    var companyName = selectedOption.data('name') || '';
    $('#company_name').val(companyName);
  });
});
</script>

</body>
</html>
