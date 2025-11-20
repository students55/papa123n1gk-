<?php
session_start();

// 1. ตรวจสอบสิทธิ์ Admin (ยามเฝ้าหน้า)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: logi.php");
    exit();
}

// 2. เชื่อมต่อฐานข้อมูล
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "fitlife_db";
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

// 3. (ฟีเจอร์เสริม) ลบสมาชิก
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    // ป้องกันไม่ให้ลบตัวเอง!
    if ($delete_id != $_SESSION['user_id']) {
        $sql_delete = "DELETE FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql_delete);
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
    }
    // ลบเสร็จ ให้รีโหลดหน้าเดิม เพื่อเคลียร์ค่า URL
    header("Location: admin_manage_users.php");
    exit();
}

// 4. ดึงข้อมูลสมาชิกทั้งหมด
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการสมาชิก - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background-color: #222; color: #ddd; font-family: sans-serif; }
        .table { color: #ddd; }
        .table-dark { background-color: #333; }
        .btn-back { margin-bottom: 20px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4">
        <div class="container">
            <a class="navbar-brand" href="admin_page.php"><i class="fas fa-cogs me-2"></i>ADMIN PANEL</a>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-users me-2"></i>รายชื่อสมาชิกทั้งหมด</h2>
            <a href="admin_page.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> กลับหน้าหลัก</a>
        </div>

        <div class="card bg-dark border-secondary">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 text-center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>ชื่อ-นามสกุล (Full Name)</th>
                                <th>สถานะ (Role)</th>
                                <th>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td class="text-start ps-4"><?php echo htmlspecialchars($row['username']); ?></td>
                                        <td class="text-start"><?php echo htmlspecialchars($row['fullname']); ?></td>
                                        <td>
                                            <?php if($row['role'] == 'admin'): ?>
                                                <span class="badge bg-danger">Admin</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">User</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <!-- ปุ่มลบ (ซ่อนถ้าเป็นตัวเอง) -->
                                            <?php if($row['id'] != $_SESSION['user_id']): ?>
                                                <a href="admin_manage_users.php?delete_id=<?php echo $row['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบสมาชิกคนนี้? ข้อมูลทั้งหมดของเขาจะหายไป!');">
                                                    <i class="fas fa-trash"></i> ลบ
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">(ขณะใช้งาน)</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">ไม่พบข้อมูลสมาชิก</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```

---


<button class="btn btn-primary w-100 mt-3">ไปจัดการ</button>
```


<!-- เปลี่ยน button เป็น a และใส่ href -->
<a href="admin_manage_users.php" class="btn btn-primary w-100 mt-3">ไปจัดการ</a>