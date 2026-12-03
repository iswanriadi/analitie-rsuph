asd<?= $this->extend('layout/main'); ?>

<?= $this->section('content') ?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-12">
                <h1 class="m-0">Mapping Rawat Inap Gabung</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">

                <?= $this->include('pengolahan_data/mapping_ri_gabung/_datatable'); ?>
                <?= $this->include('pengolahan_data/mapping_ri_gabung/_form'); ?>

            </div>
        </div>
    </div>
</section>
<?= $this->endSection(); ?>

<?= $this->section('js'); ?>
<?= $this->include('component/filter/_script'); ?>
<?= $this->include('pengolahan_data/mapping_ri_gabung/script_datatable'); ?>
<?= $this->include('pengolahan_data/mapping_ri_gabung/script'); ?>
<?= $this->endSection(); ?>