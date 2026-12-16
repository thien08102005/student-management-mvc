<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">CẬP NHẬT TÀI KHOẢN</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=user-edit&id=<?= urlencode($user['username']) ?>">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập (Chỉ xem)</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vai trò</label>
                    <select name="role" class="form-select" <?= $isSelf ? 'disabled' : '' ?>>
                        <option value="user" <?= ($user['role'] === 'user') ? 'selected' : '' ?>>user (chỉ xem)</option>
                        <option value="admin" <?= ($user['role'] === 'admin') ? 'selected' : '' ?>>admin (thêm, sửa, xóa)</option>
                    </select>
                    <?php if ($isSelf): ?>
                        <div class="form-text">Bạn không thể đổi vai trò của chính mình.</div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới (để trống nếu không đổi)</label>
                    <input type="password" name="password" class="form-control" maxlength="72">
                </div>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
                <a href="index.php?action=users" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
