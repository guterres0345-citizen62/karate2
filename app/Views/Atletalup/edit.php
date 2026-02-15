<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Edita Dadus Atleta</h4>
                <span class="ml-1">Formuláriu Edita Atleta Karate Kushyn-ryu</span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Formuláriu Edita Dadus Atleta</h4>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('atletalup/update/' . $atletalup['id_atleta']) ?>" method="post" enctype="multipart/form-data">
                        
                        <div class="form-group">
                            <label for="naran_atleta">Naran Atleta</label>
                            <input type="text" name="naran_atleta" class="form-control" value="<?= $atletalup['naran_atleta'] ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="sexu">Sexu</label>
                            <select name="sexu" class="form-control" required>
                                <option value="M" <?= $atletalup['sexu'] == 'M' ? 'selected' : '' ?>>Mane</option>
                                <option value="F" <?= $atletalup['sexu'] == 'F' ? 'selected' : '' ?>>Feto</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="loron_moris">Loron Moris</label>
                            <input type="date" name="loron_moris" class="form-control" value="<?= $atletalup['loron_moris'] ?>">
                        </div>

                        <div class="form-group">
                            <label for="fatin_moris">Fatin Moris</label>
                            <input type="text" name="fatin_moris" class="form-control" value="<?= $atletalup['fatin_moris'] ?>">
                        </div>

                        <div class="form-group">
                            <label for="tinan_hahu">Tinan Hahu</label>
                            <input type="number" name="tinan_hahu" class="form-control" value="<?= $atletalup['tinan_hahu'] ?>" min="1900" max="2099">
                        </div>

                        <div class="form-group">
                            <label for="munisipiu">Munisipiu</label>
                            <input type="text" name="munisipiu" class="form-control" value="<?= $atletalup['munisipiu'] ?>">
                        </div>

                        <div class="form-group">
                            <label for="kyu">Kyu</label>
                            <input type="text" name="kyu" class="form-control" value="<?= $atletalup['kyu'] ?>">
                        </div>

                        <div class="form-group">
                            <label for="foto">Foto</label><br>
                            <?php if ($atletalup['foto']): ?>
                                <img src="<?= base_url('uploads/atletalup/' . $atletalup['foto']) ?>" width="80" class="img-thumbnail mb-2">
                            <?php endif; ?>
                            <input type="file" name="foto" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="<?= base_url('atletalup') ?>" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
