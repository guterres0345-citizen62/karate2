<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Hi, welcome back!</h4>
                <span class="ml-1">Datatable Competisaun</span>
            </div>
        </div>
        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <a href="<?=base_url('competisaun/add')?>" class="btn btn-rounded btn-primary">
                <i class="fa fa-plus"> Aumenta</i>
            </a>
        </div>
    </div>
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Dadus Competisaun</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="example" class="display" style="min-width: 845px">
                <thead>
                    <tr>
                        <th>Naran Competisaun</th>
                        <th>Loron Competisaun</th>
                        <th>Fatin Competisaun</th>
                        <th>Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($competisaun as $row): ?>
                    <tr>
                        <td><?= $row['naran_competisaun'] ?></td>
                        <td><?= $row['loron_competisaun'] ?></td>
                        <td><?= $row['fatin_competisaun'] ?></td>
                        <td>
                            <a href="<?= base_url('competisaun/edit/' . $row['id_competisaun']) ?>" class="btn btn-sm btn-primary">
                                <i class="fa fa-edit"></i>
                            </a>
                            <a href="<?= base_url('competisaun/delete/' . $row['id_competisaun']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Ita hakarak hamoos dados ida ne\'e?');">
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
