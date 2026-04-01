<?php
$activePage = 'index';
include 'config.php';

// ── Stats ──────────────────────────────────────────
$totalEquipment   = $conn->query("SELECT COUNT(*) AS c FROM equipment")->fetch_assoc()['c'];
$totalBorrowed    = $conn->query("SELECT COUNT(*) AS c FROM borrow_records WHERE status='Borrowed'")->fetch_assoc()['c'];
$totalReturned    = $conn->query("SELECT COUNT(*) AS c FROM borrow_records WHERE status='Returned'")->fetch_assoc()['c'];
$totalOverdue     = $conn->query("SELECT COUNT(*) AS c FROM borrow_records WHERE status='Overdue'")->fetch_assoc()['c'];

// Auto-update overdue status
$conn->query("UPDATE borrow_records SET status='Overdue' 
              WHERE status='Borrowed' AND return_date < CURDATE()");

// ── Recent borrow records ───────────────────────────
$recentRecords = $conn->query("
    SELECT br.*, e.name AS equipment_name 
    FROM borrow_records br
    JOIN equipment e ON br.equipment_id = e.id
    ORDER BY br.created_at DESC 
    LIMIT 8
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — EquipBorrow</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-header">
    <h1 class="page-title">EQUIP<span>BORROW</span> SYSTEM</h1>
    <p class="page-subtitle">// Equipment Borrowing Management — Dashboard Overview</p>
</div>

<div class="container">

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-info">
                <div class="stat-value"><?= $totalEquipment ?></div>
                <div class="stat-label">Total Equipment</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🔖</div>
            <div class="stat-info">
                <div class="stat-value"><?= $totalBorrowed ?></div>
                <div class="stat-label">Currently Borrowed</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-info">
                <div class="stat-value"><?= $totalReturned ?></div>
                <div class="stat-label">Returned</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⚠️</div>
            <div class="stat-info">
                <div class="stat-value"><?= $totalOverdue ?></div>
                <div class="stat-label">Overdue</div>
            </div>
        </div>
    </div>

    <!-- Recent Borrow Records -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">RECENT BORROW RECORDS</span>
            <a href="borrow.php" class="btn btn-primary btn-sm">+ New Borrow</a>
        </div>
        <div class="table-wrapper">
            <?php if ($recentRecords->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Borrower</th>
                        <th>ID No.</th>
                        <th>Equipment</th>
                        <th>Qty</th>
                        <th>Borrow Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $recentRecords->fetch_assoc()): ?>
                    <tr>
                        <td class="id-cell"><?= $row['id'] ?></td>
                        <td class="name-cell"><?= htmlspecialchars($row['borrower_name']) ?></td>
                        <td class="id-cell"><?= htmlspecialchars($row['borrower_id']) ?></td>
                        <td><?= htmlspecialchars($row['equipment_name']) ?></td>
                        <td><?= $row['quantity_borrowed'] ?></td>
                        <td><?= $row['borrow_date'] ?></td>
                        <td><?= $row['return_date'] ?></td>
                        <td>
                            <?php
                            $status = $row['status'];
                            $cls = strtolower($status);
                            echo "<span class='badge badge-$cls'>$status</span>";
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <p>No borrow records yet.</p>
                <a href="borrow.php" class="btn btn-primary">Create First Record</a>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<footer>
    <span>EquipBorrow</span> — Equipment Borrowing System &copy; <?= date('Y') ?> | ITEL 203
</footer>

</body>
</html>
