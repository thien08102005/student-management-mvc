<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">CẬP NHẬT THÔNG TIN LỚP HỌC</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=class-edit&id=<?= urlencode($class['class_code']) ?>">
                <div class="mb-3">
                    <label class="form-label">Mã lớp (Chỉ xem)</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($class['class_code']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên lớp</label>
                    <input type="text" name="class_name" class="form-control" maxlength="100"
                           value="<?= htmlspecialchars($class['class_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ngành đào tạo</label>
                    <select name="major_code" class="form-select" required>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?= htmlspecialchars($m['major_code']) ?>" <?= ($class['major_code'] === $m['major_code']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['major_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
                <a href="index.php?action=classes" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
