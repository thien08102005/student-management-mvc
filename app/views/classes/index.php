<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH LỚP HỌC</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=class-create" class="btn btn-success">+ Thêm lớp</a>
        <?php endif; ?>
    </div>
    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>
    <!-- Form tìm kiếm -->
    <form method="GET" action="index.php" class="row g-2 mb-3">
        <input type="hidden" name="action" value="classes">
        <div class="col-md-6">
            <input type="text" name="keyword" class="form-control"
                   placeholder="Tìm theo mã lớp, tên lớp hoặc ngành..."
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <?php if ($keyword !== ''): ?>
                <a href="index.php?action=classes" class="btn btn-secondary">Xóa bộ lọc</a>
            <?php endif; ?>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Ngành đào tạo</th>
                    <th class="text-center">Số sinh viên</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($classList)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">Không có lớp nào phù hợp.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($classList as $c): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($c['class_code']) ?></strong></td>
                            <td><?= htmlspecialchars($c['class_name']) ?></td>
                            <td><?= htmlspecialchars($c['major_name']) ?></td>
                            <td class="text-center"><span class="badge bg-secondary"><?= (int) $c['student_count'] ?></span></td>
                            <td class="text-center">
                                <a href="index.php?action=students&class_code=<?= urlencode($c['class_code']) ?>" class="btn btn-info btn-sm">Xem SV</a>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="index.php?action=class-edit&id=<?= urlencode($c['class_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <form method="POST" action="index.php?action=class-delete&id=<?= urlencode($c['class_code']) ?>"
                                          class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa lớp này?')">
                                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
