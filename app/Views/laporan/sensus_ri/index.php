<?= $this->extend('layout/main'); ?>

<?= $this->section('content') ?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-12">
                <h1 class="m-0">Sensus Rawat Inap</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <?= $this->include('laporan/sensus_ri/_datatable'); ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection(); ?>

<?= $this->section('js'); ?>
<?= $this->include('component/filter/_script'); ?>
<?= $this->include('laporan/sensus_ri/script_datatable'); ?>
<?= $this->include('laporan/sensus_ri/script_download'); ?>
<?= $this->endSection(); ?>