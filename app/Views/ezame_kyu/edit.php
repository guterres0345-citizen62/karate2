<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h4 class="card-title">Edit Ezame Kyu</h4>
    </div>
    <div class="card-body">
        <div class="basic-form">
            <form method="post" action="<?= base_url('ezame_kyu/update/' . $ezame['id_ezame']) ?>">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Atleta</label>
                        <select name="id_atleta" class="form-control" required>
                            <option value="">-- Hili Atleta --</option>
                            <?php foreach($atleta as $a): ?>
                                <option value="<?= $a['id_atleta'] ?>" 
                                    <?= ($ezame['id_atleta'] == $a['id_atleta']) ? 'selected' : '' ?>>
                                    <?= $a['naran_atleta'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nivel Kyu</label>
                        <select name="nivel_kyu" class="form-control" required>
                            <option value="I"   <?= $ezame['nivel_kyu']=='I'?'selected':'' ?>>I</option>
                            <option value="II"  <?= $ezame['nivel_kyu']=='II'?'selected':'' ?>>II</option>
                            <option value="III" <?= $ezame['nivel_kyu']=='III'?'selected':'' ?>>III</option>
                            <option value="IV"  <?= $ezame['nivel_kyu']=='IV'?'selected':'' ?>>IV</option>
                            <option value="V"   <?= $ezame['nivel_kyu']=='V'?'selected':'' ?>>V</option>
                            <option value="VI"  <?= $ezame['nivel_kyu']=='VI'?'selected':'' ?>>VI</option>
                            <option value="VII" <?= $ezame['nivel_kyu']=='VII'?'selected':'' ?>>VII</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Loron Troka</label>
                        <input type="date" class="form-control" 
                               name="loron_troka" 
                               value="<?= $ezame['loron_troka'] ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Treinador</label>
                        <select name="id_treinador" class="form-control" required>
                            <option value="">-- Hili Treinador --</option>
                            <?php foreach($treinador as $t): ?>
                                <option value="<?= $t['id_treinador'] ?>" 
                                    <?= ($ezame['id_treinador'] == $t['id_treinador']) ? 'selected' : '' ?>>
                                    <?= $t['naran_treinador'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= base_url('ezame_kyu') ?>" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
