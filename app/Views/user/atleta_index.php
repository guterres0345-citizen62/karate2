<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Hi, welcome back!</h4>
                <span class="ml-1">Datatable Atleta</span>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Dadus Atleta</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="display" style="min-width: 845px">
                            <thead>
                                <tr>
                                     <th>No</th>
                                    <th>Naran Atleta</th>
                                    <th>Sexu</th>
                                    <th>Loron Moris</th>
                                    <th>Kilo (kg)</th>
                                    <th>No. Telefone</th>
                                    <th>Munisipiu</th>
                                    <th>Dojo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($atleta as $row): ?>
                                <tr>
                                  <td><?= $row['id_atleta'] ?></td>
                                    <td><?= $row['naran_atleta'] ?></td>
                                    <td><?= $row['sexu'] ?></td>
                                    <td><?= $row['loron_moris'] ?></td>
                                    <td><?= $row['kg_kilo'] ?></td>
                                    <td><?= $row['no_telefone'] ?></td>
                                    <td><?= $row['munisipiu'] ?></td>
                                    <td><?= $row['naran_dojo'] ?></td> <!-- hasil join dojo -->
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
