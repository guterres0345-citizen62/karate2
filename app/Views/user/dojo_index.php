<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Hi, welcome back!</h4>
                <span class="ml-1">Datatable Dojo</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Dadus Dojo</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="display" style="min-width: 845px">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Naran Dojo</th>
                            <th>Fatin Dojo</th>
                            <th>Naran Treinador</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dojo as $row): ?>
                        <tr>
                            <td><?= $row['id_dojo'] ?></td>
                            <td><?= $row['naran_dojo'] ?></td>
                            <td><?= $row['fatin_dojo'] ?></td>
                            <td><?= $row['naran_treinador'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
