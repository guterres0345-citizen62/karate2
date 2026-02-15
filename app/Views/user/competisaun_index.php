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
                        <th>No</th>
                        <th>Naran Competisaun</th>
                        <th>Loron Competisaun</th>
                        <th>Fatin Competisaun</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($competisaun as $row): ?>
                    <tr>
                        <td><?= $row['id_competisaun'] ?></td>
                        <td><?= $row['naran_competisaun'] ?></td>
                        <td><?= $row['loron_competisaun'] ?></td>
                        <td><?= $row['fatin_competisaun'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<?= $this->endSection() ?>
