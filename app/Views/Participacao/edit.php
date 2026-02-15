<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h4 class="card-title">Edit Partisipasaun</h4>
    </div>
    <div class="card-body">
        <div class="basic-form">
            <form method="post" action="<?= base_url('participacao/update/' . $participacao['id_partisipasaun']) ?>">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Atleta</label>
                        <select name="id_atleta" class="form-control" required>
                            <option value="">-- Hili Atleta --</option>
                            <?php foreach($atleta as $a): ?>
                                <option value="<?= $a['id_atleta'] ?>" 
                                    <?= ($participacao['id_atleta'] == $a['id_atleta']) ? 'selected' : '' ?>>
                                    <?= $a['naran_atleta'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Competisaun</label>
                        <select name="id_competisaun" class="form-control" required>
                            <option value="">-- Hili Competisaun --</option>
                            <?php foreach($competisaun as $c): ?>
                                <option value="<?= $c['id_competisaun'] ?>" 
                                    <?= ($participacao['id_competisaun'] == $c['id_competisaun']) ? 'selected' : '' ?>>
                                    <?= $c['naran_competisaun'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Treinador</label>
                        <select name="id_treinador" class="form-control" required>
                            <option value="">-- Hili Treinador --</option>
                            <?php foreach($treinador as $t): ?>
                                <option value="<?= $t['id_treinador'] ?>" 
                                    <?= ($participacao['id_treinador'] == $t['id_treinador']) ? 'selected' : '' ?>>
                                    <?= $t['naran_treinador'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Posisaun</label>
                        <select name="posisaun" class="form-control" required>
                            <option value="Kumite" <?= $participacao['posisaun']=='Kumite'?'selected':'' ?>>Kumite</option>
                            <option value="Kata" <?= $participacao['posisaun']=='Kata'?'selected':'' ?>>Kata</option>
                            <option value="Treinador" <?= $participacao['posisaun']=='Treinador'?'selected':'' ?>>Treinador</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Resultado</label>
                        <select name="resultado" class="form-control" required>
                            <option value="OsanMean" <?= $participacao['resultado']=='OsanMean'?'selected':'' ?>>Osan Mean</option>
                            <option value="OsanMutin" <?= $participacao['resultado']=='OsanMutin'?'selected':'' ?>>Osan Mutin</option>
                            <option value="OsanMetan" <?= $participacao['resultado']=='OsanMetan'?'selected':'' ?>>Osan Metan</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= base_url('participacao') ?>" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
