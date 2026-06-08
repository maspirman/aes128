<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?= Security::escape($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-4 files-page">
    <div class="col-lg-3 col-xl-3">
        <div class="card shadow-sm">
            <div class="card-header"><i class="fas fa-cloud-upload-alt me-2"></i>Upload File</div>
            <div class="card-body py-3">
                <form method="POST" action="<?= $config['base_url'] ?>/files/upload" enctype="multipart/form-data" id="uploadForm">
                    <?= CSRF::field() ?>
                    <div class="upload-zone upload-zone-compact" id="uploadZone">
                        <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                        <p class="small mb-1">Drag & drop atau klik</p>
                        <input type="file" name="file" id="fileInput" class="d-none" accept=".pdf,.docx,.xlsx,.jpg,.png,.zip">
                        <small class="text-muted d-block" style="font-size: 11px;">PDF, DOCX, XLSX, JPG, PNG, ZIP<br>Max 100 MB</small>
                    </div>
                    <div id="filePreview" class="mt-3 d-none">
                        <div class="d-flex align-items-center gap-2 p-2 bg-light rounded">
                            <i class="fas fa-file text-primary"></i>
                            <span id="fileName" class="flex-grow-1"></span>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="removeFile"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3" id="btnUpload" disabled>
                        <i class="fas fa-upload me-2"></i>Upload File
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-9 col-xl-9">
        <div class="card shadow-sm">
            <div class="card-header"><i class="fas fa-list me-2"></i>Daftar File</div>
            <div class="card-body p-0">
                <div class="table-responsive table-files-wrap">
                <table class="table table-hover datatable table-files mb-0">
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th class="col-nama">Nama File</th>
                            <th class="col-ukuran">Ukuran</th>
                            <th class="col-tipe">Tipe</th>
                            <th class="col-status">Status</th>
                            <th class="col-tanggal">Tanggal</th>
                            <th class="col-aksi">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($files as $file): ?>
                        <?php $ext = strtoupper(pathinfo($file['nama_asli'], PATHINFO_EXTENSION) ?: '-'); ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="col-nama" title="<?= Security::escape($file['nama_asli']) ?>">
                                <span class="file-name-text"><?= Security::escape($file['nama_asli']) ?></span>
                            </td>
                            <td class="col-ukuran"><?= Security::formatBytes((int)$file['ukuran']) ?></td>
                            <td class="col-tipe"><span class="badge bg-light text-dark border"><?= Security::escape($ext) ?></span></td>
                            <td class="col-status">
                                <?php
                                $badges = ['uploaded' => 'bg-info', 'encrypted' => 'bg-success', 'decrypted' => 'bg-warning text-dark'];
                                $labels = ['uploaded' => 'Uploaded', 'encrypted' => 'Terenkripsi', 'decrypted' => 'Terdekripsi'];
                                $statusBadge = $badges[$file['status']] ?? 'bg-secondary';
                                $statusLabel = $labels[$file['status']] ?? $file['status'];
                                ?>
                                <span class="badge <?= $statusBadge ?>"><?= $statusLabel ?></span>
                            </td>
                            <td class="col-tanggal"><small><?= Security::escape($file['created_at']) ?></small></td>
                            <td class="col-aksi text-nowrap">
                                <?php if ($file['status'] === 'encrypted'): ?>
                                <a href="<?= $config['base_url'] ?>/files/download?file_id=<?= $file['id'] ?>"
                                   class="btn btn-sm btn-outline-success" title="Download file terenkripsi">
                                    <i class="fas fa-download"></i>
                                </a>
                                <?php endif; ?>
                                <?php if (Session::userRole() === 'Admin'): ?>
                                <form method="POST" action="<?= $config['base_url'] ?>/files/delete" class="d-inline delete-form">
                                    <?= CSRF::field() ?>
                                    <input type="hidden" name="file_id" value="<?= $file['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <?php elseif ($file['status'] !== 'encrypted'): ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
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
