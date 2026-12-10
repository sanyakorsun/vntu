<?php
session_start();
require_once __DIR__ . '/db.php';

define('ADMIN_LOGIN', 'admin');
define('ADMIN_PASSWORD', '1234');

$loginError = '';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $login = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($login === ADMIN_LOGIN && $password === ADMIN_PASSWORD) {
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_user'] = $login;
        header('Location: admin.php');
        exit;
    } else {
        $loginError = 'Невірний логін або пароль.';
    }
}

$isAuthenticated = !empty($_SESSION['is_admin']);

if ($isAuthenticated) {
    $pdo = getDbConnection();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
        $deleteId = (int)$_POST['delete_id'];
        $stmt = $pdo->prepare('DELETE FROM survey_responses WHERE id = :id');
        $stmt->execute([':id' => $deleteId]);
        header('Location: admin.php?deleted=1');
        exit;
    }

    if (isset($_GET['action']) && $_GET['action'] === 'export') {
        $stmt = $pdo->query('SELECT * FROM survey_responses ORDER BY submitted_at DESC');
        $rows = $stmt->fetchAll();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="survey_export_' . date('Y-m-d_H-i') . '.csv"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($output, ['ID', 'Ім’я', 'Email', 'Улюблений спорт', 'Частота перегляду', 'Улюблений спортсмен/пілот', 'Коментар', 'Дата та час'], ';');

        foreach ($rows as $row) {
            fputcsv($output, [
                $row['id'],
                $row['respondent_name'],
                $row['respondent_email'],
                $row['favorite_sport'],
                $row['watch_frequency'],
                $row['f1_driver'],
                $row['comment'],
                $row['submitted_at']
            ], ';');
        }
        fclose($output);
        exit;
    }

    $stmt = $pdo->query('SELECT * FROM survey_responses ORDER BY submitted_at DESC');
    $responses = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Адмін-панель — Світ спорту</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f1f5f9;
    color: #1e293b;
}
header {
    background: linear-gradient(135deg, #0f172a, #1e3a8a);
    color: #ffffff;
    padding: 20px 0;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}
header h1 {
    margin: 0 0 12px 0;
    font-size: 2rem;
    color:white;
}
nav {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}
nav a {
    color: #e2e8f0;
    text-decoration: none;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 6px;
    transition: background 0.2s;
}
nav a:hover {
    background-color: rgba(255, 255, 255, 0.15);
    color: #ffffff;
}
main {
    max-width: 800px;
    margin: 30px auto;
    padding: 25px;
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}
footer {
    text-align: center;
    padding: 20px;
    color: #64748b;
    font-size: 0.9rem;
}
        .admin-container { max-width: 1100px; margin: 20px auto; padding: 20px; }
        .login-box { max-width: 400px; margin: 40px auto; padding: 25px; border: 1px solid #ccc; border-radius: 8px; background: #fff; }
        .login-box input { width: 100%; padding: 10px; margin: 8px 0 16px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn { padding: 9px 16px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 0.95rem; display: inline-block; }
        .btn-primary { background: #1e3a8a; color: #fff; }
        .btn-export { background: #15803d; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; padding: 6px 10px; font-size: 0.85rem; }
        .btn-logout { background: #4b5563; color: #fff; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        table { width: 100%; border-collapse: collapse; background: #fff; font-size: 0.92rem; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: top; }
        th { background-color: #1e3a8a; color: #fff; }
        tr:nth-child(even) { background-color: #f9fafb; }
        .error-msg { color: #dc2626; margin-bottom: 12px; font-weight: bold; }
        .success-msg { background: #dcfce7; color: #166534; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        h1{color: #fff;}
    </style>
</head>
<body>
    <header>
        <h1>Адміністрування</h1>
        <nav>
            <a href="index.html">На сайт</a>
            <a href="survey.php">До анкети</a>
        </nav>
    </header>

    <main class="admin-container">
        <?php if (!$isAuthenticated): ?>
            <div class="login-box">
                <h2>Вхід для адміністратора</h2>
                <?php if ($loginError !== ''): ?>
                    <div class="error-msg"><?= htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <form method="POST" action="admin.php">
                    <label for="username">Логін:</label>
                    <input type="text" id="username" name="username" required>

                    <label for="password">Пароль:</label>
                    <input type="password" id="password" name="password" required>

                    <button type="submit" name="login_submit" class="btn btn-primary" style="width: 100%;">Увійти</button>
                </form>
            </div>
        <?php else: ?>
            <div class="toolbar">
                <h2>Відповіді респондентів (<?= count($responses) ?>)</h2>
                <div>
                    <a href="admin.php?action=export" class="btn btn-export">Експортувати в CSV</a>
                    <a href="admin.php?action=logout" class="btn btn-logout">Вийти (<?= htmlspecialchars($_SESSION['admin_user']) ?>)</a>
                </div>
            </div>

            <?php if (isset($_GET['deleted'])): ?>
                <div class="success-msg">Запис успішно видалено з бази даних.</div>
            <?php endif; ?>

            <?php if (empty($responses)): ?>
                <p>База даних поки що порожня.</p>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Дата та час</th>
                                <th>Ім’я</th>
                                <th>Email</th>
                                <th>Вид спорту</th>
                                <th>Частота</th>
                                <th>Спортсмен / Пілот</th>
                                <th>Коментар</th>
                                <th>Дія</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($responses as $row): ?>
                                <tr>
                                    <td><?= (int)$row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['submitted_at']) ?></td>
                                    <td><?= htmlspecialchars($row['respondent_name']) ?></td>
                                    <td><?= htmlspecialchars($row['respondent_email']) ?></td>
                                    <td><?= htmlspecialchars($row['favorite_sport']) ?></td>
                                    <td><?= htmlspecialchars($row['watch_frequency']) ?></td>
                                    <td><?= htmlspecialchars($row['f1_driver']) ?></td>
                                    <td><?= htmlspecialchars($row['comment']) ?></td>
                                    <td>
                                        <form method="POST" action="admin.php" onsubmit="return confirm('Видалити цей запис?');">
                                            <input type="hidden" name="delete_id" value="<?= (int)$row['id'] ?>">
                                            <button type="submit" class="btn btn-danger">Видалити</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>