<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h4>Lista Atleta Karate Kushyn-ryu</h4>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lup as $row): ?>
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
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
