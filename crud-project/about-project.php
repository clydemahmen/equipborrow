<?php
$activePage = 'about';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Project — EquipBorrow</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-header">
    <h1 class="page-title">ABOUT THE <span>PROJECT</span></h1>
    <p class="page-subtitle">// ITEL 203 — Group Performance Task #2</p>
</div>

<div class="container">

    <!-- Project Overview -->
    <div class="card" style="margin-bottom:2rem;">
        <div class="card-header">
            <span class="card-title">📌 PROJECT OVERVIEW</span>
        </div>
        <div class="card-body">
            <p style="font-size:1rem;line-height:1.8;color:var(--text-muted);max-width:800px;">
                <strong style="color:var(--accent);">EquipBorrow</strong> is a web-based Equipment Borrowing System
                developed for <strong style="color:var(--text);">ITEL 203 – Web Systems and Technologies</strong>.
                It allows institutions to efficiently manage the borrowing and returning of equipment,
                track availability in real time, and maintain organized records of all transactions.
            </p>
            <br>
            <p style="font-size:0.9rem;line-height:1.7;color:var(--text-muted);">
                The system was built using <strong style="color:var(--text);">PHP and MySQL</strong>, implementing
                full CRUD operations (Create, Read, Update, Delete) on two main data entities:
                Equipment and Borrow Records. The interface is designed with a modern dark aesthetic
                using custom CSS and Google Fonts for a professional user experience.
            </p>
        </div>
    </div>

    <div class="section-divider"><span>SYSTEM FEATURES</span></div>

    <!-- Features Grid -->
    <div class="about-grid" style="margin-bottom:2.5rem;">
        <div class="feature-card">
            <div class="feature-icon">📦</div>
            <div class="feature-title">Equipment Management</div>
            <p class="feature-desc">Add, edit, delete, and search equipment. Track total and available quantities with condition status (Good, Fair, Poor).</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🔖</div>
            <div class="feature-title">Borrow & Return Tracking</div>
            <p class="feature-desc">Create borrow records linked to equipment. One-click return marking automatically restores equipment availability.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">⚠️</div>
            <div class="feature-title">Auto Overdue Detection</div>
            <p class="feature-desc">The system automatically marks records as Overdue when the expected return date has passed.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🔍</div>
            <div class="feature-title">Search & Filter</div>
            <p class="feature-desc">Search equipment by name or category. Filter borrow records by status (Borrowed, Returned, Overdue). <em style="color:var(--accent);">+5 Bonus</em></p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <div class="feature-title">Dashboard Overview</div>
            <p class="feature-desc">Real-time stats showing total equipment, currently borrowed, returned, and overdue counts at a glance.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🛡️</div>
            <div class="feature-title">Input Validation</div>
            <p class="feature-desc">Server-side validation on all forms, including availability checks before allowing a borrow record to be created.</p>
        </div>
    </div>

    <div class="section-divider"><span>TECHNOLOGIES USED</span></div>

    <div class="card" style="margin-bottom:2rem;">
        <div class="card-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;">
                <div>
                    <p style="font-size:0.75rem;font-family:var(--font-mono);color:var(--text-muted);letter-spacing:1px;margin-bottom:10px;text-transform:uppercase;">Backend</p>
                    <div class="tech-stack">
                        <span class="tech-chip">PHP 8</span>
                        <span class="tech-chip">MySQL</span>
                        <span class="tech-chip">mysqli</span>
                        <span class="tech-chip">Prepared Statements</span>
                    </div>
                </div>
                <div>
                    <p style="font-size:0.75rem;font-family:var(--font-mono);color:var(--text-muted);letter-spacing:1px;margin-bottom:10px;text-transform:uppercase;">Frontend</p>
                    <div class="tech-stack">
                        <span class="tech-chip">HTML5</span>
                        <span class="tech-chip">CSS3</span>
                        <span class="tech-chip">Custom CSS</span>
                        <span class="tech-chip">Google Fonts</span>
                    </div>
                </div>
                <div>
                    <p style="font-size:0.75rem;font-family:var(--font-mono);color:var(--text-muted);letter-spacing:1px;margin-bottom:10px;text-transform:uppercase;">Tools & Platform</p>
                    <div class="tech-stack">
                        <span class="tech-chip">XAMPP</span>
                        <span class="tech-chip">phpMyAdmin</span>
                        <span class="tech-chip">VS Code</span>
                        <span class="tech-chip">GitHub</span>
                        <span class="tech-chip">InfinityFree</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-divider"><span>FILE STRUCTURE</span></div>

    <div class="card">
        <div class="card-body">
            <pre style="font-family:var(--font-mono);font-size:0.82rem;color:var(--text-muted);line-height:1.9;">
<span style="color:var(--accent);">crud-project/</span>
├── <span style="color:var(--text);">config.php</span>         — Database connection
├── <span style="color:var(--text);">navbar.php</span>         — Shared navigation component
├── <span style="color:var(--text);">index.php</span>          — Dashboard (stats + recent records)
├── <span style="color:var(--text);">equipment.php</span>      — Equipment CRUD + Search
├── <span style="color:var(--text);">borrow.php</span>         — Borrow Records CRUD + Filter
├── <span style="color:var(--text);">about-project.php</span>  — This page
├── <span style="color:var(--text);">developers.php</span>     — Team information
├── <span style="color:var(--text);">database.sql</span>       — SQL schema + sample data
└── <span style="color:var(--accent2);">assets/</span>
    └── <span style="color:var(--text);">styles.css</span>     — Global stylesheet
            </pre>
        </div>
    </div>

</div>

<footer>
    <span>EquipBorrow</span> — Equipment Borrowing System &copy; <?= date('Y') ?> | ITEL 203
</footer>

</body>
</html>
