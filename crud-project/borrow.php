<?php
$activePage = 'borrow';
include 'config.php';

// Auto-mark overdue
$conn->query("UPDATE borrow_records SET status='Overdue' 
              WHERE status='Borrowed' AND return_date < CURDATE()");

$msg = '';
$msgType = '';

// ── CREATE BORROW RECORD ───────────────────────────
if (isset($_POST['create'])) {
    $borrowerName  = trim($_POST['borrower_name']);
    $borrowerId    = trim($_POST['borrower_id']);
    $equipmentId   = (int)$_POST['equipment_id'];
    $qtyBorrowed   = (int)$_POST['quantity_borrowed'];
    $borrowDate    = $_POST['borrow_date'];
    $returnDate    = $_POST['return_date'];
    $notes         = trim($_POST['notes']);

    // Check availability
    $eqRes = $conn->query("SELECT quantity_available FROM equipment WHERE id=$equipmentId");
    $eqRow = $eqRes->fetch_assoc();

    if (!$eqRow) {
        $msg = '❌ Equipment not found.';
        $msgType = 'error';
    } elseif ($eqRow['quantity_available'] < $qtyBorrowed) {
        $msg = "❌ Only {$eqRow['quantity_available']} unit(s) available.";
        $msgType = 'error';
    } else {
        $stmt = $conn->prepare("INSERT INTO borrow_records 
            (borrower_name, borrower_id, equipment_id, quantity_borrowed, borrow_date, return_date, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiisss", $borrowerName, $borrowerId, $equipmentId, $qtyBorrowed, $borrowDate, $returnDate, $notes);
        if ($stmt->execute()) {
            // Deduct from available
            $conn->query("UPDATE equipment 
                SET quantity_available = quantity_available - $qtyBorrowed 
                WHERE id=$equipmentId");
            $msg = '✅ Borrow record created!';
            $msgType = 'success';
        } else {
            $msg = '❌ Error: ' . $conn->error;
            $msgType = 'error';
        }
    }
}

// ── MARK AS RETURNED ──────────────────────────────
if (isset($_GET['return'])) {
    $id = (int)$_GET['return'];
    $rec = $conn->query("SELECT * FROM borrow_records WHERE id=$id")->fetch_assoc();
    if ($rec && $rec['status'] !== 'Returned') {
        $conn->query("UPDATE borrow_records SET status='Returned', actual_return_date=CURDATE() WHERE id=$id");
        $conn->query("UPDATE equipment SET quantity_available = quantity_available + {$rec['quantity_borrowed']} WHERE id={$rec['equipment_id']}");
        $msg = '✅ Marked as returned!';
        $msgType = 'success';
    }
}

// ── UPDATE RECORD ─────────────────────────────────
if (isset($_POST['update'])) {
    $id           = (int)$_POST['id'];
    $borrowerName = trim($_POST['borrower_name']);
    $borrowerId   = trim($_POST['borrower_id']);
    $borrowDate   = $_POST['borrow_date'];
    $returnDate   = $_POST['return_date'];
    $notes        = trim($_POST['notes']);
    $status       = $_POST['status'];

    $stmt = $conn->prepare("UPDATE borrow_records SET 
        borrower_name=?, borrower_id=?, borrow_date=?, return_date=?, notes=?, status=?
        WHERE id=?");
    $stmt->bind_param("ssssssi", $borrowerName, $borrowerId, $borrowDate, $returnDate, $notes, $status, $id);
    if ($stmt->execute()) {
        $msg = '✅ Record updated!';
        $msgType = 'success';
    } else {
        $msg = '❌ Error: ' . $conn->error;
        $msgType = 'error';
    }
}

// ── DELETE ────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $rec = $conn->query("SELECT * FROM borrow_records WHERE id=$id")->fetch_assoc();
    if ($rec) {
        // Restore availability if not returned
        if ($rec['status'] !== 'Returned') {
            $conn->query("UPDATE equipment SET quantity_available = quantity_available + {$rec['quantity_borrowed']} WHERE id={$rec['equipment_id']}");
        }
        $conn->query("DELETE FROM borrow_records WHERE id=$id");
        $msg = '✅ Record deleted.';
        $msgType = 'success';
    }
}

// ── EDIT PRE-FILL ─────────────────────────────────
$editRow = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $editRow = $conn->query("SELECT * FROM borrow_records WHERE id=$editId")->fetch_assoc();
}

// ── LOAD DATA ─────────────────────────────────────
$equipmentList = $conn->query("SELECT id, name, quantity_available FROM equipment ORDER BY name");

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$filterStatus = isset($_GET['status']) ? $_GET['status'] : '';

$whereClause = "WHERE 1=1";
$params = [];
$types = "";

if ($search) {
    $whereClause .= " AND (br.borrower_name LIKE ? OR br.borrower_id LIKE ? OR e.name LIKE ?)";
    $s = '%'.$search.'%';
    $params = array_merge($params, [$s, $s, $s]);
    $types .= "sss";
}
if ($filterStatus) {
    $whereClause .= " AND br.status = ?";
    $params[] = $filterStatus;
    $types .= "s";
}

$query = "SELECT br.*, e.name AS equipment_name FROM borrow_records br
          JOIN equipment e ON br.equipment_id = e.id
          $whereClause ORDER BY br.created_at DESC";

$stmt = $conn->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$records = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Records — EquipBorrow</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-header">
    <h1 class="page-title">BORROW <span>RECORDS</span></h1>
    <p class="page-subtitle">// Track all equipment borrow and return transactions</p>
</div>

<div class="container">

    <?php if ($msg): ?>
    <div class="alert alert-<?= $msgType ?>"><?= $msg ?></div>
    <?php endif; ?>

    <!-- Form -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><?= $editRow ? '✏️ EDIT RECORD' : '➕ NEW BORROW RECORD' ?></span>
            <?php if ($editRow): ?>
                <a href="borrow.php" class="btn btn-secondary btn-sm">← Cancel</a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <form method="POST">
                <?php if ($editRow): ?>
                    <input type="hidden" name="id" value="<?= $editRow['id'] ?>">
                <?php endif; ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Borrower Full Name *</label>
                        <input type="text" name="borrower_name" required
                            value="<?= $editRow ? htmlspecialchars($editRow['borrower_name']) : '' ?>"
                            placeholder="Juan Dela Cruz">
                    </div>
                    <div class="form-group">
                        <label>Student / Employee ID *</label>
                        <input type="text" name="borrower_id" required
                            value="<?= $editRow ? htmlspecialchars($editRow['borrower_id']) : '' ?>"
                            placeholder="e.g. 2023-00123">
                    </div>
                    <?php if (!$editRow): ?>
                    <div class="form-group">
                        <label>Equipment *</label>
                        <select name="equipment_id" required>
                            <option value="">-- Select Equipment --</option>
                            <?php while ($eq = $equipmentList->fetch_assoc()): ?>
                            <option value="<?= $eq['id'] ?>">
                                <?= htmlspecialchars($eq['name']) ?> (Available: <?= $eq['quantity_available'] ?>)
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Quantity to Borrow *</label>
                        <input type="number" name="quantity_borrowed" required min="1" value="1">
                    </div>
                    <?php else: ?>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <?php foreach (['Borrowed', 'Returned', 'Overdue'] as $opt): ?>
                            <option value="<?= $opt ?>" <?= $editRow['status'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label>Borrow Date *</label>
                        <input type="date" name="borrow_date" required
                            value="<?= $editRow ? $editRow['borrow_date'] : date('Y-m-d') ?>">
                    </div>
                    <div class="form-group">
                        <label>Expected Return Date *</label>
                        <input type="date" name="return_date" required
                            value="<?= $editRow ? $editRow['return_date'] : date('Y-m-d', strtotime('+3 days')) ?>">
                    </div>
                    <div class="form-group full">
                        <label>Notes</label>
                        <textarea name="notes" placeholder="Optional notes..."><?= $editRow ? htmlspecialchars($editRow['notes']) : '' ?></textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" name="<?= $editRow ? 'update' : 'create' ?>" class="btn btn-primary">
                        <?= $editRow ? '💾 Update Record' : '➕ Create Record' ?>
                    </button>
                    <?php if (!$editRow): ?>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Records Table -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">ALL BORROW RECORDS</span>
            <div class="search-bar">
                <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
                    <div class="search-input">
                        <span class="search-icon">🔍</span>
                        <input type="text" name="q" placeholder="Search records..."
                            value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <select name="status" style="width:auto;padding:8px 12px;">
                        <option value="">All Status</option>
                        <?php foreach (['Borrowed','Returned','Overdue'] as $s): ?>
                        <option value="<?= $s ?>" <?= $filterStatus === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
                    <?php if ($search || $filterStatus): ?>
                    <a href="borrow.php" class="btn btn-secondary btn-sm">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        <div class="table-wrapper">
            <?php if ($records->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Borrower</th>
                        <th>ID</th>
                        <th>Equipment</th>
                        <th>Qty</th>
                        <th>Borrow Date</th>
                        <th>Return Date</th>
                        <th>Actual Return</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $records->fetch_assoc()): ?>
                    <tr>
                        <td class="id-cell"><?= $row['id'] ?></td>
                        <td class="name-cell"><?= htmlspecialchars($row['borrower_name']) ?></td>
                        <td class="id-cell"><?= htmlspecialchars($row['borrower_id']) ?></td>
                        <td><?= htmlspecialchars($row['equipment_name']) ?></td>
                        <td><?= $row['quantity_borrowed'] ?></td>
                        <td><?= $row['borrow_date'] ?></td>
                        <td><?= $row['return_date'] ?></td>
                        <td><?= $row['actual_return_date'] ?? '—' ?></td>
                        <td>
                            <?php
                            $status = $row['status'];
                            $cls = strtolower($status);
                            echo "<span class='badge badge-$cls'>$status</span>";
                            ?>
                        </td>
                        <td>
                            <div class="action-btns">
                                <?php if ($row['status'] !== 'Returned'): ?>
                                <a href="borrow.php?return=<?= $row['id'] ?>"
                                    class="btn btn-success btn-sm"
                                    onclick="return confirm('Mark as returned?')">✔ Return</a>
                                <?php endif; ?>
                                <a href="borrow.php?edit=<?= $row['id'] ?>" class="btn btn-secondary btn-sm">✏️</a>
                                <a href="borrow.php?delete=<?= $row['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this record?')">🗑️</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <p>No records found.</p>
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
