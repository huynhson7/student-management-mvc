<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH NGÀNH ĐÀO TẠO</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=major-create" class="btn btn-success">+ Thêm ngành</a>
        <?php endif; ?>
    </div>
    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <!-- Form tìm kiếm ngành -->
    <form method="GET" action="index.php" class="row g-2 mb-3">
        <input type="hidden" name="action" value="majors">
        <div class="col">
            <input type="text" name="keyword" class="form-control" placeholder="Nhập mã ngành hoặc tên ngành..." value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <a href="index.php?action=majors" class="btn btn-outline-secondary">Xóa lọc</a>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã ngành</th>
                    <th>Tên ngành</th>
                    <th class="text-center">Số lớp</th>
                    <th class="text-center">Số SV</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($majorList)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">Không tìm thấy ngành nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($majorList as $m): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($m['major_code']) ?></strong></td>
                            <td><?= htmlspecialchars($m['major_name']) ?></td>
                            <td class="text-center"><?= (int) $m['total_classes'] ?></td>
                            <td class="text-center"><?= (int) $m['total_students'] ?></td>
                            <td class="text-center">
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="index.php?action=major-edit&id=<?= urlencode($m['major_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <a href="index.php?action=major-delete&id=<?= urlencode($m['major_code']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa ngành này?')">Xóa</a>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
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
