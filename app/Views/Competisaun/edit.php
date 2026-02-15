<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Edit Competisaun</h4>
    </div>
    <div class="card-body">
        <div class="basic-form">
            <form method="post" action="<?= base_url('competisaun/update/' . $competisaun['id_competisaun']) ?>">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Naran Competisaun</label>
                        <input type="text" class="form-control" 
                               name="naran_competisaun" 
                               value="<?= $competisaun['naran_competisaun'] ?>" 
                               placeholder="Hatama Naran Competisaun">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Loron Competisaun</label>
                        <input type="date" class="form-control" 
                               name="loron_competisaun" 
                               value="<?= $competisaun['loron_competisaun'] ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Fatin Competisaun</label>
                        <input type="text" class="form-control" 
                               name="fatin_competisaun" 
                               value="<?= $competisaun['fatin_competisaun'] ?>" 
                               placeholder="Hatama Fatin Competisaun">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
