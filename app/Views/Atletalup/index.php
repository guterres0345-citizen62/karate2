<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Hi, welcome back!</h4>
                <span class="ml-1">Datatable Atleta AseaGames</span>
                </div>
            </div>
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <a href="<?= base_url('atletalup/add') ?>" class="btn btn-rounded btn-primary">
                    <i class="fa fa-plus"></i> Aumenta
                </a>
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
                            <table id="example" class="display" style="min-width: 1000px">
                                <thead>
                                    <tr>
                                        <th>Foto</th>
                                        <th>Naran Atleta</th>
                                        <th>Sexu</th>
                                        <th>Loron Moris</th>
                                        <th>Fatin Moris</th>
                                        <th>Tinan Hahu</th>
                                        <th>Munisipiu</th>
                                        <th>Kyu</th>
                                        <th>Asaun</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php foreach ($atletalup as $row): ?>
                                    <tr>
                                        <td>
                                            <?php if ($row['foto']): ?>
                                                <img src="<?= base_url('uploads/atletalup/' . $row['foto']) ?>" width="60" class="img-thumbnail">
                                            <?php else: ?>
                                                <span class="text-muted">La iha foto</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $row['naran_atleta'] ?></td>
                                        <td><?= $row['sexu'] ?></td>
                                        <td><?= $row['loron_moris'] ?></td>
                                        <td><?= $row['fatin_moris'] ?></td>
                                        <td><?= $row['tinan_hahu'] ?></td>
                                        <td><?= $row['munisipiu'] ?></td>
                                        <td><?= $row['kyu'] ?></td>
                                        <td>
                                            <a href="<?= base_url('atletalup/edit/' . $row['id_atleta']) ?>" 
                                               class="btn btn-sm btn-primary" title="Edita">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            <a href="<?= base_url('atletalup/delete/' . $row['id_atleta']) ?>" 
                                               class="btn btn-sm btn-danger" title="Hamoos"
                                               onclick="return confirm('Ita hakarak hamoos dadus atleta ida ne\'e?');">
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
        </div>
    </div>
</div>

<?= $this->endSection() ?>
