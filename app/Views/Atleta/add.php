<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h4 class="card-title">Form Atleta</h4>
    </div>
    <div class="card-body">
        <div class="basic-form">
            <form method="post" action="<?= base_url('atleta/store') ?>">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Naran Atleta</label>
                        <input type="text" class="form-control" 
                               placeholder="Hatama Naran Atleta" 
                               name="naran_atleta" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Sexu</label>
                        <select name="sexu" class="form-control" required>
                            <option value="Mane">Mane</option>
                            <option value="Feto">Feto</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Loron Moris</label>
                        <input type="date" class="form-control" 
                               name="loron_moris" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Kilo (kg)</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="kg_kilo" 
                               placeholder="Hatama Kilo">
                    </div>
                    <div class="form-group col-md-6">
                        <label>No. Telefone</label>
                        <input type="text" class="form-control" 
                               name="no_telefone" 
                               placeholder="Hatama No Telefone">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Munisipiu</label>
                        <input type="text" class="form-control" 
                               name="munisipiu" 
                               placeholder="Hatama Munisipiu">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Dojo</label>
                        <select name="id_dojo" class="form-control" required>
                            <option value="">-- Pilih Dojo --</option>
                            <?php foreach($dojo as $d): ?>
                                <option value="<?= $d['id_dojo'] ?>">
                                    <?= $d['naran_dojo'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="<?= base_url('atleta') ?>" class="btn btn-secondary">Cancel</a>
            </form> 
        </div>
    </div>
</div>

<?= $this->endSection() ?>
