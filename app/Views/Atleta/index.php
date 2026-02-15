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
        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <a href="<?= base_url('atleta/add') ?>" class="btn btn-rounded btn-primary">
                <i class="fa fa-plus"> Aumenta</i>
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
                        <table id="example" class="display" style="min-width: 845px">
                            <thead>
                                <tr>
                                    <th>Naran Atleta</th>
                                    <th>Sexu</th>
                                    <th>Loron Moris</th>
                                    <th>Kilo (kg)</th>
                                    <th>No. Telefone</th>
                                    <th>Munisipiu</th>
                                    <th>Dojo</th>
                                    <th>Asaun</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($atleta as $row): ?>
                                <tr>
                                    <td><?= $row['naran_atleta'] ?></td>
                                    <td><?= $row['sexu'] ?></td>
                                    <td><?= $row['loron_moris'] ?></td>
                                    <td><?= $row['kg_kilo'] ?></td>
                                    <td><?= $row['no_telefone'] ?></td>
                                    <td><?= $row['munisipiu'] ?></td>
                                    <td><?= $row['naran_dojo'] ?></td> <!-- hasil join dojo -->
                                    <td>
                                        <a href="<?= base_url('atleta/edit/' . $row['id_atleta']) ?>" 
                                           class="btn btn-sm btn-primary" 
                                           data-toggle="tooltip" 
                                           title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="<?= base_url('atleta/delete/' . $row['id_atleta']) ?>" 
                                           class="btn btn-sm btn-danger" 
                                           data-toggle="tooltip" 
                                           title="Hapus"
                                           onclick="return confirm('Ita hakarak hamoos dados ida ne\'e?');">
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

<?= $this->endSection() ?>
