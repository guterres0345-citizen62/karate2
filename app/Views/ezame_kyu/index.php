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
        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <a href="<?= base_url('ezame_kyu/add') ?>" class="btn btn-rounded btn-primary">
                <i class="fa fa-plus"> Aumenta</i>
            </a>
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
                            <th>Naran Atleta</th>
                            <th>Nivel Kyu</th>
                            <th>Loron Troka</th>
                            <th>Treinador</th>
                            <th>Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($ezame as $row): ?>
                        <tr>
                            <td><?= $row['naran_atleta'] ?></td> <!-- hasil join atleta -->
                            <td><?= $row['nivel_kyu'] ?></td>
                            <td><?= $row['loron_troka'] ?></td>
                            <td><?= $row['naran_treinador'] ?></td> <!-- hasil join treinador -->
                            <td>
                                <a href="<?= base_url('ezame_kyu/edit/' . $row['id_ezame']) ?>" class="btn btn-sm btn-primary">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="<?= base_url('ezame_kyu/delete/' . $row['id_ezame']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Ita hakarak hamoos dados ida ne\'e?');">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
