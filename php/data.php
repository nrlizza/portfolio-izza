<?php
include 'koneksi.php';

$result = pg_query($conn, "SELECT * FROM users ORDER BY id DESC");
$rows = [];
while ($row = pg_fetch_assoc($result)) {
    $rows[] = $row;
}
$total = count($rows);
?>

<?php
include 'koneksi.php';

// DELETE
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    pg_query($conn, "DELETE FROM users WHERE id=$id");
    header("Location: data.php");
    exit;
}
?>

<?php
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pesan = $_POST['pesan'];

    pg_query($conn, "UPDATE users SET nama='$nama', email='$email', pesan='$pesan' WHERE id=$id");
    header("Location: data.php");
    exit;
}
?>

<?php
$editData = null;

if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    $id = $_GET['id'];
    $resultEdit = pg_query($conn, "SELECT * FROM users WHERE id=$id");
    $editData = pg_fetch_assoc($resultEdit);
}
?>

<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<?php
$viewData = null;

if (isset($_GET['action']) && $_GET['action'] == 'view') {
    $id = $_GET['id'];
    $resultView = pg_query($conn, "SELECT * FROM users WHERE id=$id");
    $viewData = pg_fetch_assoc($resultView);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Data Pengguna</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-w: 240px;
            --purple-50: #EEEDFE;
            --purple-100: #CECBF6;
            --purple-600: #534AB7;
            --purple-800: #3C3489;
            --purple-900: #26215C;
            --pink-400: #D4537E;
            --pink-600: #993556;
            --bg: #F5F4FB;
            --surface: #ffffff;
            --border: rgba(83, 74, 183, 0.12);
            --text-primary: #1a1530;
            --text-muted: #6b6490;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--purple-900);
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-logo .logo-img {
            width: 34px;
            height: 34px;
            object-fit: contain;
            flex-shrink: 0;
            display: block;
        }

        .sidebar-logo .logo-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--purple-600), var(--pink-400));
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .sidebar-logo h2 {
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.01em;
            line-height: 1.15;
        }

        .sidebar-logo p {
            font-size: 11px;
            color: rgba(255,255,255,0.45);
            margin-top: 2px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.3);
            padding: 0 12px;
            margin: 16px 0 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            color: rgba(255,255,255,0.60);
            transition: background 0.15s, color 0.15s;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.90);
        }

        .nav-item.active {
            background: rgba(255,255,255,0.13);
            color: #ffffff;
        }

        .nav-item .nav-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .nav-item.active .nav-icon {
            background: linear-gradient(135deg, var(--purple-600), var(--pink-400));
        }

        .nav-badge {
            margin-left: auto;
            background: var(--pink-400);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
        }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* ── MAIN CONTENT ── */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        
        /* ── PAGE CONTENT ── */
        .content {
            padding: 32px;
            flex: 1;
        }

        /* Stats row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px 22px;
        }

        .stat-card .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 6px;
        }

        .stat-card .stat-value {
            font-size: 26px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        .stat-card .stat-icon {
            font-size: 20px;
            margin-bottom: 10px;
        }

        /* Section header */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .section-header h2 {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .section-header p {
            font-size: 12.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Edit form card */
        .edit-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 16px;
            box-shadow: 0 10px 26px rgba(38, 33, 92, 0.08);
        }

        .edit-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--purple-900);
            margin-bottom: 12px;
        }

        .edit-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .field-group.full {
            grid-column: 1 / -1;
        }

        .field-group label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .field-group input,
        .field-group textarea {
            width: 100%;
            border: 1px solid rgba(83, 74, 183, 0.2);
            border-radius: 10px;
            background: #ffffff;
            color: var(--text-primary);
            font-size: 13.5px;
            padding: 11px 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .field-group textarea {
            resize: vertical;
            min-height: 96px;
            line-height: 1.55;
        }

        .field-group input:focus,
        .field-group textarea:focus {
            outline: none;
            border-color: var(--purple-600);
            box-shadow: 0 0 0 3px rgba(83, 74, 183, 0.12);
        }

        .edit-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 14px;
            flex-wrap: wrap;
        }

        .btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
            background: linear-gradient(135deg, var(--purple-600), var(--pink-400));
            cursor: pointer;
            transition: opacity 0.15s, transform 0.12s;
        }

        .btn-save:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 600;
            color: var(--purple-800);
            background: var(--purple-50);
            border: 1px solid rgba(83, 74, 183, 0.2);
            text-decoration: none;
            transition: opacity 0.15s, transform 0.12s;
        }

        .btn-cancel:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Table card */
        .table-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        thead {
            background: #FAFAFE;
            border-bottom: 1px solid var(--border);
        }

        thead th {
            padding: 13px 18px;
            text-align: left;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid rgba(83, 74, 183, 0.06);
            transition: background 0.14s;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #FAFAFE;
        }

        tbody td {
            padding: 14px 18px;
            vertical-align: middle;
            color: #3a3260;
        }

        /* Number badge */
        .row-num {
            width: 28px; height: 28px;
            border-radius: 8px;
            background: var(--purple-50);
            color: var(--purple-800);
            font-size: 12px;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }

        /* Avatar */
        .avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--purple-600), var(--pink-400));
            color: white;
            font-size: 12px;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .name-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            font-size: 13.5px;
        }

        .email-text {
            color: var(--purple-600);
            font-size: 13px;
        }

        .pesan-text {
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.5;
            max-width: 260px;
            word-break: break-word;
        }

        /* Action buttons */
        .action-cell {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: opacity 0.15s, transform 0.12s;
        }

        .btn-action:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        .btn-edit {
            background: var(--purple-50);
            color: var(--purple-800);
            border: 1px solid rgba(83,74,183,0.18);
        }

        .btn-view {
            background: #EEF7FF;
            color: #2f5ea8;
            border: 1px solid rgba(47, 94, 168, 0.2);
        }

        .btn-delete {
            background: #FBEAF0;
            color: var(--pink-600);
            border: 1px solid rgba(153,53,86,0.18);
        }

        tr.is-selected {
            background: #f4f7ff;
        }

        tr.is-selected:hover {
            background: #eef4ff;
        }

        .view-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: 0 10px 24px rgba(38, 33, 92, 0.08);
        }

        .view-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .view-head h3 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }

        .view-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .view-item {
            background: #fafafe;
            border: 1px solid rgba(83, 74, 183, 0.1);
            border-radius: 12px;
            padding: 12px;
        }

        .view-item.full {
            grid-column: 1 / -1;
        }

        .view-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .view-value {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-primary);
            word-break: break-word;
            overflow-wrap: anywhere;
        }

        .view-message {
            font-size: 14px;
            line-height: 1.65;
            color: #3a3260;
            white-space: pre-wrap;
            word-break: break-word;
            overflow-wrap: anywhere;
        }

        .btn-view-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--purple-800);
            background: var(--purple-50);
            border: 1px solid rgba(83, 74, 183, 0.2);
            text-decoration: none;
            transition: opacity 0.15s, transform 0.12s;
        }

        .btn-view-back:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Empty state */
        .empty {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        .empty .empty-icon {
            font-size: 36px;
            margin-bottom: 10px;
        }

        /* Btn back */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            background: linear-gradient(135deg, var(--purple-600), var(--pink-400));
            color: #fff;
            border: none;
            transition: opacity 0.15s, transform 0.12s;
        }

        .btn-back:hover { opacity: 0.90; transform: translateY(-1px); }

        /* ── MOBILE TOGGLE ── */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: var(--text-primary);
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.25s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .content {
                padding: 20px 16px;
            }

            .sidebar-logo {
                padding: 22px 18px 16px;
            }

            .sidebar-logo .logo-img {
                width: 30px;
                height: 30px;
            }

            .topbar {
                padding: 0 16px;
            }

            .stats-row {
                grid-template-columns: 1fr 1fr;
            }

            .edit-grid {
                grid-template-columns: 1fr;
            }

            .view-grid {
                grid-template-columns: 1fr;
            }

            .view-head h3 {
                font-size: 18px;
            }

            thead th:nth-child(4),
            tbody td:nth-child(4) {
                display: none;
            }

            .overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.35);
                z-index: 99;
            }

            .overlay.show {
                display: block;
            }
        }
    </style>
</head>
<body>

<!-- Mobile overlay -->
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ── SIDEBAR ── -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
    <img src="../assets/logo-footer.png" alt="logo" class="logo-img">
    <h2>Nurul Izza</h2>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Main Menu</div>


        <a href="data.php" class="nav-item active">
            <div class="nav-icon">👥</div>
            Data User
            <span class="nav-badge"><?= $total ?></span>
        </a>

    </nav>

    <div class="sidebar-footer">
    <a href="logout.php" class="nav-item" onclick="return confirm('Yakin ingin logout?')">
        <div class="nav-icon">🚪</div>
        Logout
    </a>
    </div>
</aside>

<!-- ── MAIN ── -->
<div class="main">

    <!-- Content -->
    <div class="content">

        <!-- Stats -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon">📬</div>
                <div class="stat-label">Total Entries</div>
                <div class="stat-value"><?= $total ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-label">Today</div>
                <div class="stat-value"><?= date('d M') ?></div>
            </div>
        </div>

        <!-- Table section -->
        <div class="section-header">
            <div>
                <h2>User Messages</h2>
                <p>List of all messages received from the contact form</p>
            </div>
            <a href="../Pages/Contact.html" class="btn-back">➕ Add Data</a>
        </div>

        <?php if ($editData): ?>
        <div class="edit-card">
            <h3 class="edit-title">Edit Data User #<?= (int)$editData['id'] ?></h3>
            <form method="POST" action="">
                <input type="hidden" name="id" value="<?= (int)$editData['id'] ?>">

                <div class="edit-grid">
                    <div class="field-group">
                        <label for="nama">Nama</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="<?= htmlspecialchars($editData['nama']) ?>"
                            required
                        >
                    </div>

                    <div class="field-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= htmlspecialchars($editData['email']) ?>"
                            required
                        >
                    </div>

                    <div class="field-group full">
                        <label for="pesan">Message</label>
                        <textarea id="pesan" name="pesan" required><?= htmlspecialchars($editData['pesan']) ?></textarea>
                    </div>
                </div>

                <div class="edit-actions">
                    <button type="submit" name="update" class="btn-save">✨ Update Data</button>
                    <a href="data.php" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
        <?php endif; ?>
<?php if ($viewData): ?>
<div class="view-card">
    <div class="view-head">
        <h3>👁️ Detail Data User</h3>
        <a href="data.php" class="btn-view-back">⬅️ Kembali</a>
    </div>

    <div class="view-grid">
        <div class="view-item">
            <div class="view-label">Nama</div>
            <div class="view-value"><?= htmlspecialchars($viewData['nama']) ?></div>
        </div>
        <div class="view-item">
            <div class="view-label">Email</div>
            <div class="view-value"><?= htmlspecialchars($viewData['email']) ?></div>
        </div>
        <div class="view-item full">
            <div class="view-label">Pesan</div>
            <div class="view-message"><?= htmlspecialchars($viewData['pesan']) ?></div>
        </div>
    </div>
</div>
<?php endif; ?>

        <div class="table-card">
            <?php if ($total > 0): ?>
            <table>
                <thead>
                    <tr class="<?= ($viewData && (int)$viewData['id'] === (int)$row['id']) ? 'is-selected' : '' ?>">
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $i => $row): ?>
                    <tr>
                        <td><div class="row-num"><?= $i + 1 ?></div></td>
                        <td>
                            <div class="name-cell">
                                <div class="avatar"><?= strtoupper(substr($row['nama'], 0, 2)) ?></div>
                                <?= htmlspecialchars($row['nama']) ?>
                            </div>
                        </td>
                        <td><span class="email-text"><?= htmlspecialchars($row['email']) ?></span></td>
                        <td>
                            <div class="pesan-text" title="<?= htmlspecialchars($row['pesan']) ?>">
                                <?= htmlspecialchars($row['pesan']) ?>
                            </div>
                        </td>
                        <td>
                            <div class="action-cell">
                                <a class="btn-action btn-view" href="?action=view&id=<?= $row['id'] ?>">
                                    👁️ View
                                </a>
                                <a class="btn-action btn-edit" href="?action=edit&id=<?= $row['id'] ?>">
                                    ✏️ Edit
                                </a>
                                <a class="btn-action btn-delete" href="?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    🗑️ Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty">
                <div class="empty-icon">📭</div>
                <p>No data available.</p>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('overlay').classList.toggle('show');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('overlay').classList.remove('show');
}
</script>

</body>
</html>