<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Edit Dojo</h4>
    </div>
    <div class="card-body">
        <div class="basic-form">
            <form method="post" action="<?= base_url('dojo/update/' . $dojo['id_dojo']) ?>">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>ID Dojo</label>
                        <input type="text" class="form-control" 
                               name="id_dojo" 
                               value="<?= $dojo['id_dojo'] ?>" 
                               readonly>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Naran Dojo</label>
                        <input type="text" class="form-control" 
                               name="naran_dojo" 
                               value="<?= $dojo['naran_dojo'] ?>" 
                               placeholder="Hatama Naran Dojo">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Fatin Dojo</label>
                        <input type="text" class="form-control" 
                               name="fatin_dojo" 
                               value="<?= $dojo['fatin_dojo'] ?>" 
                               placeholder="Hatama Fatin Dojo">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Naran Treinador</label>
                        <input type="text" class="form-control" 
                               name="naran_treinador" 
                               value="<?= $dojo['naran_treinador'] ?>" 
                               placeholder="Hatama Naran Treinador">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
