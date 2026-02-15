<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Hi, welcome back!</h4>
                <span class="ml-1">Datatable Partisipasaun</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Dadus Partisipasaun</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="display" style="min-width: 845px">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Naran Atleta</th>
                            <th>Competisaun</th>
                            <th>Treinador</th>
                            <th>Posisaun</th>
                            <th>Resultado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($participacao as $row): ?>
                        <tr>
                            <td><?= $row['id_partisipasaun'] ?></td>
                            <td><?= $row['naran_atleta'] ?></td> <!-- hasil join atleta -->
                            <td><?= $row['naran_competisaun'] ?></td> <!-- hasil join competisaun -->
                            <td><?= $row['naran_treinador'] ?></td> <!-- hasil join treinador -->
                            <td><?= $row['posisaun'] ?></td>
                            <td><?= $row['resultado'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
