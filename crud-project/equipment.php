<?php
$activePage = 'equipment';
include 'config.php';

$msg = '';
$msgType = '';

// ── CREATE ─────────────────────────────────────────
if (isset($_POST['create'])) {
    $name     = trim($_POST['name']);
    $category = trim($_POST['category']);
    $desc     = trim($_POST['description']);
    $qty      = (int)$_POST['quantity_total'];
    $cond     = $_POST['condition_status'];

    if ($name && $category && $qty > 0) {
        $stmt = $conn->prepare("INSERT INTO equipment 
            (name, category, description, quantity_total, quantity_available, condition_status)
            VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiss", $name, $category, $desc, $qty, $qty, $cond);
        if ($stmt->execute()) {
            $msg = '✅ Equipment added successfully!';
            $msgType = 'success';
        } else {
            $msg = '❌ Error: ' . $conn->error;
            $msgType = 'error';
        }
    } else {
        $msg = '⚠️ Please fill in all required fields.';
        $msgType = 'error';
    }
}

// ── UPDATE ─────────────────────────────────────────
if (isset($_POST['update'])) {
    $id       = (int)$_POST['id'];
    $name     = trim($_POST['name']);
    $category = trim($_POST['category']);
    $desc     = trim($_POST['description']);
    $qty      = (int)$_POST['quantity_total'];
    $avail    = (int)$_POST['quantity_available'];
    $cond     = $_POST['condition_status'];

    $stmt = $conn->prepare("UPDATE equipment 
        SET name=?, category=?, description=?, quantity_total=?, quantity_available=?, condition_status=?
        WHERE id=?");
    $stmt->bind_param("sssissi", $name, $category, $desc, $qty, $avail, $cond, $id);
    if ($stmt->execute()) {
        $msg = '✅ Equipment updated successfully!';
        $msgType = 'success';
    } else {
        $msg = '❌ Error: ' . $conn->error;
        $msgType = 'error';
    }
}

// ── DELETE ─────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($conn->query("DELETE FROM equipment WHERE id=$id")) {
        $msg = '✅ Equipment deleted.';
        $msgType = 'success';
    } else {
        $msg = '❌ Cannot delete: equipment may have borrow records.';
        $msgType = 'error';
    }
}

// ── EDIT PRE-FILL ──────────────────────────────────
$editRow = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $res = $conn->query("SELECT * FROM equipment WHERE id=$editId");
    $editRow = $res->fetch_assoc();
}

// ── SEARCH ─────────────────────────────────────────
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$searchParam = '%' . $search . '%';
$stmt = $conn->prepare("SELECT * FROM equipment WHERE name LIKE ? OR category LIKE ? ORDER BY created_at DESC");
$stmt->bind_param("ss", $searchParam, $searchParam);
$stmt->execute();
$equipment = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipment — EquipBorrow</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-header">
    <h1 class="page-title"><?= $editRow ? 'EDIT <span>EQUIPMENT</span>' : 'EQUIPMENT <span>MANAGEMENT</span>' ?></h1>
    <p class="page-subtitle">// Manage all borrowable equipment inventory</p>
</div>

<div class="container">

    <?php if ($msg): ?>
    <div class="alert alert-<?= $msgType ?>"><?= $msg ?></div>
    <?php endif; ?>

    <!-- Add / Edit Form -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><?= $editRow ? '✏️ EDIT EQUIPMENT' : '➕ ADD NEW EQUIPMENT' ?></span>
            <?php if ($editRow): ?>
                <a href="equipment.php" class="btn btn-secondary btn-sm">← Cancel Edit</a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <form method="POST">
                <?php if ($editRow): ?>
                    <input type="hidden" name="id" value="<?= $editRow['id'] ?>">
                <?php endif; ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Equipment Name *</label>
                        <input type="text" name="name" required
                            value="<?= $editRow ? htmlspecialchars($editRow['name']) : '' ?>"
                            placeholder="e.g. Canon DSLR Camera">
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <input type="text" name="category" required
                            value="<?= $editRow ? htmlspecialchars($editRow['category']) : '' ?>"
                            placeholder="e.g. Electronics, Photography">
                    </div>
                    <div class="form-group">
                        <label>Total Quantity *</label>
                        <input type="number" name="quantity_total" required min="1"
                            value="<?= $editRow ? $editRow['quantity_total'] : '1' ?>">
                    </div>
                    <?php if ($editRow): ?>
                    <div class="form-group">
                        <label>Available Quantity</label>
                        <input type="number" name="quantity_available" min="0"
                            value="<?= $editRow['quantity_available'] ?>">
                    </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label>Condition</label>
                        <select name="condition_status">
                            <?php foreach (['Good', 'Fair', 'Poor'] as $opt): ?>
                            <option value="<?= $opt ?>"
                                <?= ($editRow && $editRow['condition_status'] === $opt) ? 'selected' : '' ?>>
                                <?= $opt ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Description</label>
                        <textarea name="description"
                            placeholder="Optional description, specs, notes..."><?= $editRow ? htmlspecialchars($editRow['description']) : '' ?></textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" name="<?= $editRow ? 'update' : 'create' ?>" class="btn btn-primary">
                        <?= $editRow ? '💾 Update Equipment' : '➕ Add Equipment' ?>
                    </button>
                    <?php if (!$editRow): ?>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Equipment List -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">EQUIPMENT LIST</span>
            <div class="search-bar">
                <form method="GET" style="display:flex;gap:8px;">
                    <div class="search-input">
                        <span class="search-icon">🔍</span>
                        <input type="text" name="q" placeholder="Search equipment..."
                            value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <button type="submit" class="btn btn-secondary btn-sm">Search</button>
                    <?php if ($search): ?>
                    <a href="equipment.php" class="btn btn-secondary btn-sm">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        <div class="table-wrapper">
            <?php if ($equipment->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Equipment Name</th>
                        <th>Category</th>
                        <th>Total</th>
                        <th>Available</th>
                        <th>Condition</th>
                        <th>Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $equipment->fetch_assoc()): ?>
                    <tr>
                        <td class="id-cell"><?= $row['id'] ?></td>
                        <td class="name-cell"><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['category']) ?></td>
                        <td><?= $row['quantity_total'] ?></td>
                        <td><?= $row['quantity_available'] ?></td>
                        <td>
                            <?php
                            $cond = $row['condition_status'];
                            $cls = strtolower($cond);
                            echo "<span class='badge badge-$cls'>$cond</span>";
                            ?>
                        </td>
                        <td class="id-cell"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="equipment.php?edit=<?= $row['id'] ?>" class="btn btn-secondary btn-sm">✏️ Edit</a>
                                <a href="equipment.php?delete=<?= $row['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this equipment? This cannot be undone.')">
                                    🗑️ Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <p><?= $search ? 'No equipment matched your search.' : 'No equipment added yet.' ?></p>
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
