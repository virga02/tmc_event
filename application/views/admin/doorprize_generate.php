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
                    <div class="col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <div class="card-title text-dark font-weight-bold">
                                            GENERATE<br>DOORPRIZE Kaizen Festival 38
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <a href="<?= base_url('admin/doorprize_genexcel'); ?>">
                                            <button class="btn btn-primary btn-block">GENERATE NOW</button>
                                        </a>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <form action="<?= base_url('admin/doorprize_upload'); ?>" method="post" enctype="multipart/form-data">
                                            <div class="input-group">
                                                <input type="file" name="file_excel" class="form-control" required>
                                                <div class="input-group-append">
                                                    <button type="submit" class="btn btn-success">UPLOAD EXCEL</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-md-6">
                                        <?php if($this->session->flashdata('msg')): ?>
                                            <div class="alert alert-info">
                                                <?= $this->session->flashdata('msg'); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <hr>
                                <p>Click "GENERATE NOW" to download the Excel template with all Doorprize data.<br>
                                   Or use "UPLOAD EXCEL" to import data directly into the database.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php $this->load->view('base/footer'); ?>
    </div>
</div>

<?php $this->load->view('base/base_js'); ?>
</body>
</html>
