<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH NGƯỜI DÙNG</h4>
        <a href="index.php?action=user-create" class="btn btn-success">+ Thêm người dùng</a>
    </div>
    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <!-- Form tìm kiếm người dùng -->
    <form method="GET" action="index.php" class="row g-2 mb-3">
        <input type="hidden" name="action" value="users">
        <div class="col">
            <input type="text" name="keyword" class="form-control" placeholder="Nhập tên đăng nhập..." value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-auto">
            <select name="role" class="form-select">
                <option value="">-- Tất cả vai trò --</option>
                <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>admin</option>
                <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>user</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <a href="index.php?action=users" class="btn btn-outline-secondary">Xóa lọc</a>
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
                        <td colspan="3" class="text-center text-muted">Không tìm thấy người dùng nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($userList as $u): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($u['username']) ?></strong>
                                <?php if ($u['username'] === $_SESSION['user']['username']): ?>
                                    <span class="badge bg-secondary">Bạn</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>"><?= htmlspecialchars($u['role']) ?></span>
                            </td>
                            <td class="text-center">
                                <a href="index.php?action=user-edit&id=<?= urlencode($u['username']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <?php if ($u['username'] !== $_SESSION['user']['username']): ?>
                                    <a href="index.php?action=user-delete&id=<?= urlencode($u['username']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">Xóa</a>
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
