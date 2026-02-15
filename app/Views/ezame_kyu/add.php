<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h4 class="card-title">Form Ezame Kyu</h4>
    </div>
    <div class="card-body">
        <div class="basic-form">
            <form method="post" action="<?= base_url('ezame_kyu/store') ?>">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Atleta</label>
                        <select name="id_atleta" class="form-control" required>
                            <option value="">-- Hili Atleta --</option>
                            <?php foreach($atleta as $a): ?>
                                <option value="<?= $a['id_atleta'] ?>">
                                    <?= $a['naran_atleta'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nivel Kyu</label>
                        <select name="nivel_kyu" class="form-control" required>
                            <option value="I">I</option>
                            <option value="II">II</option>
                            <option value="III">III</option>
                            <option value="IV">IV</option>
                            <option value="V">V</option>
                            <option value="VI">VI</option>
                            <option value="VII">VII</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Loron Troka</label>
                        <input type="date" class="form-control" 
                               name="loron_troka" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Treinador</label>
                        <select name="id_treinador" class="form-control" required>
                            <option value="">-- Hili Treinador --</option>
                            <?php foreach($treinador as $t): ?>
                                <option value="<?= $t['id_treinador'] ?>">
                                    <?= $t['naran_treinador'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="<?= base_url('ezame_kyu') ?>" class="btn btn-secondary">Cancel</a>
            </form> 
        </div>
    </div>
</div>

<?= $this->endSection() ?>
