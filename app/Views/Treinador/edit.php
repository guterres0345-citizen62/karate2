<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h4 class="card-title">Edit Treinador</h4>
    </div>
    <div class="card-body">
        <div class="basic-form">
            <form method="post" action="<?= base_url('treinador/update/' . $treinador['id_treinador']) ?>">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Naran Treinador</label>
                        <input type="text" class="form-control" 
                               name="naran_treinador" 
                               value="<?= $treinador['naran_treinador'] ?>" 
                               placeholder="Hatama Naran Treinador" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Sexu</label>
                        <select name="sexu" class="form-control" required>
                            <option value="Feto" <?= $treinador['sexu']=='Feto'?'selected':'' ?>>Feto</option>
                            <option value="Mane" <?= $treinador['sexu']=='Mane'?'selected':'' ?>>Mane</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Loron Moris</label>
                        <input type="date" class="form-control" 
                               name="loron_moris" 
                               value="<?= $treinador['loron_moris'] ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Kilo</label>
                        <input type="number" step="0.01" class="form-control" 
                               name="kg_kilo" 
                               value="<?= $treinador['kg_kilo'] ?>" 
                               placeholder="Hatama Kilo">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>No Telefone</label>
                        <input type="text" class="form-control" 
                               name="no_telefone" 
                               value="<?= $treinador['no_telefone'] ?>" 
                               placeholder="Hatama No Telefone">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Munisipiu</label>
                        <input type="text" class="form-control" 
                               name="munisipiu" 
                               value="<?= $treinador['munisipiu'] ?>" 
                               placeholder="Hatama Munisipiu">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Dojo</label>
                        <select name="id_dojo" class="form-control" required>
                            <option value="">-- Hili Dojo --</option>
                            <?php foreach($dojo as $d): ?>
                                <option value="<?= $d['id_dojo'] ?>" 
                                    <?= ($treinador['id_dojo'] == $d['id_dojo']) ? 'selected' : '' ?>>
                                    <?= $d['naran_dojo'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= base_url('treinador') ?>" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
