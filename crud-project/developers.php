<?php
$activePage = 'developers';

// ── EDIT THESE WITH YOUR ACTUAL GROUP MEMBER DETAILS ──────────
$developers = [
    [
        'name'    => 'Sam Ceremonia',
        'role'    => 'Gym Lang',
        'initials'=> 'NA',
        'contrib' => 'Designed the database schema, developed the equipment management module (equipment.php), and implemented prepared statements for security.',
    ],
    [
        'name'    => 'Kenjie Corcega',
        'role'    => 'Backend Developer',
        'initials'=> 'M2',
        'contrib' => 'Built the borrow records system including CRUD operations, auto-overdue detection, and the return-marking functionality.',
    ],
    [
        'name'    => 'Clyde Errol Del Valle',
        'role'    => 'UI/UX & Deployment',
        'initials'=> 'M3',
        'contrib' => 'Created the CSS stylesheet, dashboard page, search and filter features, GitHub repository setup, and deployment via InfinityFree.',
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developers — EquipBorrow</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-header">
    <h1 class="page-title">MEET THE <span>DEVELOPERS</span></h1>
    <p class="page-subtitle">// The team behind EquipBorrow — ITEL 203 Group Performance Task #2</p>
</div>

<div class="container">

    <!-- Developer Cards -->
    <div class="dev-grid" style="margin-bottom:3rem;">
        <?php foreach ($developers as $dev): ?>
        <div class="dev-card">
            <div class="dev-avatar"><?= htmlspecialchars($dev['initials']) ?></div>
            <div class="dev-name"><?= htmlspecialchars($dev['name']) ?></div>
            <div class="dev-role"><?= htmlspecialchars($dev['role']) ?></div>
            <p class="dev-contrib"><?= htmlspecialchars($dev['contrib']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="section-divider"><span>PROJECT DETAILS</span></div>

    <div class="card">
        <div class="card-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:2rem;">
                <div>
                    <p style="font-size:0.7rem;font-family:var(--font-mono);color:var(--text-muted);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:6px;">Subject</p>
                    <p style="font-weight:600;color:var(--text);">ITEL 203 – Web Systems and Technologies</p>
                </div>
                <div>
                    <p style="font-size:0.7rem;font-family:var(--font-mono);color:var(--text-muted);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:6px;">Task</p>
                    <p style="font-weight:600;color:var(--text);">Group Performance Task #2 — PHP & MySQL CRUD</p>
                </div>
                <div>
                    <p style="font-size:0.7rem;font-family:var(--font-mono);color:var(--text-muted);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:6px;">System</p>
                    <p style="font-weight:600;color:var(--accent);">Equipment Borrowing System</p>
                </div>
                <div>
                    <p style="font-size:0.7rem;font-family:var(--font-mono);color:var(--text-muted);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:6px;">Section</p>
                    <p style="font-weight:600;color:var(--text);">— Information Technology 2B —</p>
                </div>
            </div>
        </div>
    </div>

</div>

<footer>
    <span>EquipBorrow</span> — Equipment Borrowing System &copy; <?= date('Y') ?> | ITEL 203
</footer>

</body>
</html>
