<?php
// navbar.php - Shared navigation component
// Usage: include 'navbar.php'; — set $activePage before including
// e.g. $activePage = 'index';
if (!isset($activePage)) $activePage = '';
?>
<nav class="navbar">
    <a href="index.php" class="navbar-brand">
        <div class="brand-icon">🏷️</div>
        <span class="brand-name">EQUIP<span>BORROW</span></span>
    </a>
    <ul class="nav-links">
        <li><a href="index.php" class="<?= $activePage === 'index' ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="equipment.php" class="<?= $activePage === 'equipment' ? 'active' : '' ?>">Equipment</a></li>
        <li><a href="borrow.php" class="<?= $activePage === 'borrow' ? 'active' : '' ?>">Borrow Records</a></li>
        <li><a href="about-project.php" class="<?= $activePage === 'about' ? 'active' : '' ?>">About</a></li>
        <li><a href="developers.php" class="<?= $activePage === 'developers' ? 'active' : '' ?>">Developers</a></li>
    </ul>
</nav>
