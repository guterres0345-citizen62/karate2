<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Hi, welcome back!</h4>
                <span class="ml-1">Datatable Ezame Kyu</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Dadus Ezame Kyu</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="display" style="min-width: 845px">
                    <thead>
                        <tr>
                            <th>No</th> 
                            <th>Naran Atleta</th>
                            <th>Nivel Kyu</th>
                            <th>Loron Troka</th>
                            <th>Treinador</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($ezame as $row): ?>
                        <tr>
                            <td><?= $row['id_ezame'] ?></td>
                            <td><?= $row['naran_atleta'] ?></td> <!-- hasil join atleta -->
                            <td><?= $row['nivel_kyu'] ?></td>
                            <td><?= $row['loron_troka'] ?></td>
                            <td><?= $row['naran_treinador'] ?></td> <!-- hasil join treinador -->
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
