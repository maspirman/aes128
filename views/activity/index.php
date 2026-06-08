<div class="card shadow-sm">
    <div class="card-header"><i class="fas fa-clock-rotate-left me-2"></i>Riwayat Aktivitas Sistem</div>
    <div class="card-body">
        <table class="table table-hover datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Aktivitas</th>
                    <th>Keterangan</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($activities as $act): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><small><?= Security::escape($act['created_at']) ?></small></td>
                    <td>
                        <?= Security::escape($act['user_nama']) ?>
                        <br><small class="text-muted">@<?= Security::escape($act['username']) ?></small>
                    </td>
                    <td>
                        <?php
                        $actBadges = [
                            'Upload File' => 'bg-info',
                            'Enkripsi File' => 'bg-success',
                            'Dekripsi File' => 'bg-warning text-dark',
                            'Download File' => 'bg-primary',
                            'Manajemen User' => 'bg-dark',
                        ];
                        $badge = $actBadges[$act['aktivitas']] ?? 'bg-secondary';
                        ?>
                        <span class="badge <?= $badge ?>"><?= Security::escape($act['aktivitas']) ?></span>
                    </td>
                    <td><small><?= Security::escape($act['keterangan']) ?></small></td>
                    <td><code><?= Security::escape($act['ip_address']) ?></code></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
