<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH NGƯỜI DÙNG</h4>
        <a href="index.php?action=user-create" class="btn btn-success">+ Thêm người dùng</a>
    </div>
    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>
    <!-- Form tìm kiếm -->
    <form method="GET" action="index.php" class="row g-2 mb-3">
        <input type="hidden" name="action" value="users">
        <div class="col-md-6">
            <input type="text" name="keyword" class="form-control"
                   placeholder="Tìm theo tên đăng nhập hoặc vai trò (admin, user)..."
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <?php if ($keyword !== ''): ?>
                <a href="index.php?action=users" class="btn btn-secondary">Xóa bộ lọc</a>
            <?php endif; ?>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên đăng nhập</th>
                    <th>Vai trò</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($userList)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">Không có tài khoản nào phù hợp.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($userList as $u): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($u['username']) ?></strong>
                                <?php if ($u['username'] === $currentUsername): ?>
                                    <span class="text-muted">(bạn)</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?>"><?= htmlspecialchars($u['role']) ?></span>
                            </td>
                            <td class="text-center">
                                <a href="index.php?action=user-edit&id=<?= urlencode($u['username']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <?php if ($u['username'] !== $currentUsername): ?>
                                    <form method="POST" action="index.php?action=user-delete&id=<?= urlencode($u['username']) ?>"
                                          class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản này?')">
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
