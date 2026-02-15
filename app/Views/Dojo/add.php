<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Form Dojo</h4>
    </div>
    <div class="card-body">
        <div class="basic-form">
            <form method="post" action="<?=base_url('dojo/store')?>">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>ID Dojo</label>
                        <input type="text" class="form-control" placeholder="Hatama ID Dojo" name="id_dojo">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Naran Dojo</label>
                        <input type="text" class="form-control" placeholder="Hatama Naran Dojo" name="naran_dojo">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Fatin Dojo</label>
                        <input type="text" class="form-control" placeholder="Hatama Fatin Dojo" name="fatin_dojo">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Naran Treinador</label>
                        <input type="text" class="form-control" placeholder="Hatama Naran Treinador" name="naran_treinador">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
            </form> 
        </div>
    </div>
</div>
<?= $this->endSection() ?>
