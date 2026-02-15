<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Aumenta Dadus Atleta</h4>
                <span class="ml-1">Formuláriu Atleta Karate Kushyn-ryu</span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Formuláriu Dadus Atleta</h4>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('atletalup/save') ?>" method="post" enctype="multipart/form-data">

                        
                        <div class="form-group">
                            <label for="naran_atleta">Naran Atleta</label>
                            <input type="text" name="naran_atleta" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="sexu">Sexu</label>
                            <select name="sexu" class="form-control" required>
                                <option value="M">Mane</option>
                                <option value="F">Feto</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="loron_moris">Loron Moris</label>
                            <input type="date" name="loron_moris" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="fatin_moris">Fatin Moris</label>
                            <input type="text" name="fatin_moris" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="tinan_hahu">Tinan Hahu</label>
                            <input type="number" name="tinan_hahu" class="form-control" min="1900" max="2099">
                        </div>

                        <div class="form-group">
                            <label for="munisipiu">Munisipiu</label>
                            <input type="text" name="munisipiu" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="kyu">Kyu</label>
                            <input type="text" name="kyu" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="foto">Foto</label>
                            <input type="file" name="foto" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="<?= base_url('atletalup') ?>" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
