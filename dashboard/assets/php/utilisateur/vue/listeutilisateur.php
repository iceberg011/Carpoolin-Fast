<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management</title>
    <style>
        :root {
            --primary-color: #2e7d32;
            --primary-hover: #1b5e20;
            --danger-color: #f44336;
            --success-color: #4caf50;
            --warning-color: #fbc02d;
            --bg-color: #121212;
            --card-bg: #1e1e1e;
            --text-color: #f1f1f1;
            --hover-bg: #2b2b2b;
            --border-color: #333;
            --table-head-bg: #1e1e1e;
            --link-bg: rgba(255, 255, 255, 0.1);
            --link-hover: rgba(255, 255, 255, 0.2);
            --button-text: white;
            --shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            --border-radius: 12px;
            --transition-speed: 0.3s;
        }

        body[data-theme="light"] {
            --bg-color: #f5f5f5;
            --card-bg: #ffffff;
            --text-color: #212121;
            --hover-bg: #f0f0f0;
            --border-color: #ccc;
            --table-head-bg: #eeeeee;
            --link-bg: rgba(0, 0, 0, 0.05);
            --link-hover: rgba(0, 0, 0, 0.1);
            --button-text: #212121;
            --shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: background-color var(--transition-speed), color var(--transition-speed);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
        }

        .main-card {
            background-color: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin: 40px auto;
            width: 90%;
            max-width: 1200px;
            overflow: hidden;
        }

        .header {
            background-color: var(--success-color);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 22px;
            font-weight: bold;
        }

        .header a {
            background-color: var(--link-bg);
            color: var(--button-text);
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: normal;
            transition: background var(--transition-speed);
        }

        .header a:hover {
            background-color: var(--link-hover);
        }

        #search {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background-color: var(--card-bg);
            color: var(--text-color);
            margin-right: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: var(--text-color);
        }

        thead {
            background-color: var(--table-head-bg);
            border-bottom: 3px solid var(--warning-color);
        }

        th, td {
            padding: 16px;
            text-align: left;
            font-size: 15px;
        }

        tr {
            border-bottom: 1px solid var(--border-color);
        }

        tr:hover {
            background-color: var(--hover-bg);
        }

        .actions a {
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            margin-right: 6px;
            display: inline-block;
        }

        .modif {
            background-color: var(--success-color);
        }

        .modif:hover {
            background-color: #388e3c;
        }

        .suppr {
            background-color: var(--danger-color);
        }

        .suppr:hover {
            background-color: #d32f2f;
        }

        .pagination {
            display: flex;
            justify-content: flex-end;
            padding: 20px 30px;
            gap: 8px;
        }

        .pagination a {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            color: var(--text-color);
            background-color: transparent;
            border: 1px solid var(--border-color);
        }

        .pagination a.active {
            font-weight: bold;
            background-color: var(--hover-bg);
            color: var(--success-color);
        }

        .pagination a:hover {
            background-color: var(--hover-bg);
        }

        .dialog {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .dialog-content {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: var(--shadow);
            width: 300px;
        }

        .dialog-content p {
            margin: 0 0 20px;
            font-size: 18px;
            color: var(--text-color);
        }

        .dialog-content button {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin: 0 8px;
            transition: background-color var(--transition-speed);
        }

        .dialog-content .confirm-btn {
            background-color: var(--danger-color);
            color: white;
        }

        .dialog-content .confirm-btn:hover {
            background-color: #d32f2f;
        }

        .dialog-content .cancel-btn {
            background-color: var(--border-color);
            color: var(--button-text);
        }

        .dialog-content .cancel-btn:hover {
            background-color: var(--hover-bg);
        }

        .blur-background {
            filter: blur(5px);
            pointer-events: none;
        }

        .success-notification {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: var(--success-color);
            padding: 20px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            z-index: 1100;
            text-align: center;
        }

        .success-notification .done-icon {
            font-size: 40px;
            color: white;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            border-radius: 8px;
            color: white;
            z-index: 1000;
        }

        .notification.success {
            background-color: var(--success-color);
        }

        .notification.error {
            background-color: var(--danger-color);
        }
    </style>
</head>
<body>
<div class="main-card">
    <div class="header">
        <?php
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        echo "👤 User Management - Page " . $page;
        ?>
        <div>
        <input type="text" id="search" name="search" placeholder="🔍 Search" value="<?php echo htmlspecialchars($search); ?>">
            <a href="add.php">➕ New</a>
        </div>
    </div>

    <?php
    include_once '../controller/utilisateurP.php';
    $pc = new utilisateurP();

    $utilisateursParPage =15;
    $offset = ($page - 1) * $utilisateursParPage;

    if (!empty($search)) {
        $liste = $pc->searchUsers($search);
        $totalUtilisateurs = count($liste);
        $totalPages = ceil($totalUtilisateurs / $utilisateursParPage);
        $liste = array_slice($liste, $offset, $utilisateursParPage);
    } else {
        $totalUtilisateurs = $pc->countUtilisateurs();
        $totalPages = ceil($totalUtilisateurs / $utilisateursParPage);
        $liste = $pc->listeutilisateurAvecLimite($utilisateursParPage, $offset);
    }
    ?>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Type</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Registration Date</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($liste as $p): ?>
            <tr>
                <td><?php echo htmlspecialchars($p['id_utilisateur']); ?></td>
                <td><?php echo htmlspecialchars($p['nom'] . ' ' . $p['prenom']); ?></td>
                <td><?php echo htmlspecialchars($p['type_utilisateur']); ?></td>
                <td><?php echo htmlspecialchars($p['email']); ?></td>
                <td><?php echo htmlspecialchars($p['telephone']); ?></td>
                <td><?php echo htmlspecialchars($p['date_inscription']); ?></td>
                <td class="actions">
                    <a class="modif" href="modifier.php?id=<?php echo $p['id_utilisateur']; ?>">✏️ Edit</a>
                    <a class="suppr" href="#" onclick="showConfirmDialog(<?php echo $p['id_utilisateur']; ?>, <?php echo $page; ?>)">🗑 Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">«</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">»</a>
        <?php endif; ?>
    </div>
</div>

<div id="confirmDialog" class="dialog">
    <div class="dialog-content">
        <p>Are you sure you want to delete this user?</p>
        <button class="confirm-btn" onclick="confirmDelete()">Yes</button>
        <button class="cancel-btn" onclick="hideConfirmDialog()">No</button>
    </div>
</div>

<div id="successNotification" class="success-notification">
    <span class="done-icon">✔</span>
</div>

<script>
    let deleteId = null;
    let currentPage = null;

    function showConfirmDialog(id, page) {
        deleteId = id;
        currentPage = page;
        document.getElementById('confirmDialog').style.display = 'flex';
        document.querySelector('.main-card').classList.add('blur-background');
    }

    function hideConfirmDialog() {
        document.getElementById('confirmDialog').style.display = 'none';
        document.querySelector('.main-card').classList.remove('blur-background');
        deleteId = null;
        currentPage = null;
    }

    function confirmDelete() {
        if (deleteId !== null && currentPage !== null) {
            window.location.href = `delete.php?id=${deleteId}&page=${currentPage}`;
        }
    }

    // Search when Enter key is pressed
    document.getElementById('search').addEventListener('keypress', function (event) {
        if (event.key === 'Enter') {
            const searchTerm = this.value.trim();
            window.location.href = `?page=1&search=${encodeURIComponent(searchTerm)}`;
        }
    });

    window.addEventListener('DOMContentLoaded', () => {
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.body.setAttribute('data-theme', savedTheme);

        if (window.parent !== window) {
            window.parent.postMessage({ type: 'getTheme' }, '*');
        }
    });

    window.addEventListener('message', (event) => {
        if (event.data.theme) {
            document.body.setAttribute('data-theme', event.data.theme);
            localStorage.setItem('theme', event.data.theme);
        }
    });

    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        document.addEventListener('DOMContentLoaded', () => {
            const successNotification = document.getElementById('successNotification');
            successNotification.style.display = 'block';
            setTimeout(() => {
                successNotification.style.display = 'none';
                window.history.replaceState({}, document.title, `?page=${<?php echo $page; ?>}`);
            }, 1000);
        });
    <?php endif; ?>


    /*let deleteId = null;
    let currentPage = null;

    function showConfirmDialog(id, page) {
        deleteId = id;
        currentPage = page;
        document.getElementById('confirmDialog').style.display = 'flex';
        document.querySelector('.main-card').classList.add('blur-background');
    }

    function hideConfirmDialog() {
        document.getElementById('confirmDialog').style.display = 'none';
        document.querySelector('.main-card').classList.remove('blur-background');
        deleteId = null;
        currentPage = null;
    }

    function confirmDelete() {
        if (deleteId !== null && currentPage !== null) {
            window.location.href = `delete.php?id=${deleteId}&page=${currentPage}`;
        }
    }

    document.getElementById('search').addEventListener('input', function () {
        const searchTerm = this.value.trim();
        window.location.href = `?page=1&search=${encodeURIComponent(searchTerm)}`;
    });

    window.addEventListener('DOMContentLoaded', () => {
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.body.setAttribute('data-theme', savedTheme);

        if (window.parent !== window) {
            window.parent.postMessage({ type: 'getTheme' }, '*');
        }
    });

    window.addEventListener('message', (event) => {
        if (event.data.theme) {
            document.body.setAttribute('data-theme', event.data.theme);
            localStorage.setItem('theme', event.data.theme);
        }
    });

    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        document.addEventListener('DOMContentLoaded', () => {
            const successNotification = document.getElementById('successNotification');
            successNotification.style.display = 'block';
            setTimeout(() => {
                successNotification.style.display = 'none';
                window.history.replaceState({}, document.title, `?page=${<?php echo $page; ?>}`);
            }, 1000);
        });
    <?php endif; ?>*/
</script>
</body>
</html>