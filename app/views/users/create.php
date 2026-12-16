<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">THÊM MỚI NGƯỜI DÙNG</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=user-create">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" placeholder="Ví dụ: user2"
                           maxlength="50" value="<?= htmlspecialchars($old['username']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu (6-72 ký tự)</label>
                    <input type="password" name="password" class="form-control" maxlength="72" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vai trò</label>
                    <select name="role" class="form-select" required>
                        <option value="user" <?= ($old['role'] === 'user') ? 'selected' : '' ?>>user (chỉ xem)</option>
                        <option value="admin" <?= ($old['role'] === 'admin') ? 'selected' : '' ?>>admin (thêm, sửa, xóa)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Lưu tài khoản</button>
                <a href="index.php?action=users" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
