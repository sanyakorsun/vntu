<?php
header('Connection: close');
require_once __DIR__ . '/survey_handler.php';
$result = handleSurveyRequest();

// AJAX-запит: повертаємо лише JSON, без HTML
if ($result !== null && ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit;
}
$mainCss = file_exists(__DIR__ . '/style.css') ? file_get_contents(__DIR__ . '/style.css') : '';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Опитування — Світ спорту</title>
    <link rel="icon" href="data:,">
    <style>
        <?= $mainCss ?>

        .survey-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-width: 600px;
            margin: 20px auto;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .form-group label {
            font-weight: bold;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group select,
        .form-group textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
        }
        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .submit-btn {
            padding: 12px 20px;
            background-color: #1e3a8a;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
        }
        .submit-btn:hover {
            background-color: #1d4ed8;
        }
        .alert-success {
            padding: 15px;
            background-color: #dcfce7;
            border: 1px solid #16a34a;
            color: #14532d;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .alert-error {
            padding: 15px;
            background-color: #fee2e2;
            border: 1px solid #dc2626;
            color: #7f1d1d;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .admin-link-bar {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 10px;
}
.admin-btn {
    padding: 8px 14px;
    background-color: #334155;
    color: #ffffff;
    text-decoration: none;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 600;
    transition: background 0.2s;
}
.admin-btn:hover {
    background-color: #1e293b;
}
    </style>
</head>
<body>
    <header>
        <h1>Спорт</h1>
        <nav>
        <ul class="menu">
          <li><a href="index.html">Головна</a></li>
          <li><a href="football.html">Футбол</a></li>
          <li><a href="tennis.html">Теніс</a></li>
          <li><a href="f1.html">Формула-1</a></li>
          <li><a href="survey.php"  class="active">Опитування</a></li>
          <li><a href="jokes.html">Жарти</a></li>
          <li><a href="table.html">Таблиця</a></li>
          <li><a href="lab8.php">REST API</a></li>
          <li><a href="json.php">JSON</a></li>
          <li><a href="preview.php">Відповіді</a></li>
        </ul>
      </nav>
    </header>

    <main>
        <section>
            <div class="admin-link-bar">
    <a href="admin.php" class="admin-btn">Панель адміністратора</a>
</div>
            <h2>Анкета опитування вболівальників</h2>
            <p>Поділіться своїми спортивними вподобаннями, щоб ми могли покращити контент сайту.</p>

            <?php if ($result !== null): ?>
                <?php if ($result['success']): ?>
                    <div class="alert-success">
                        Дякуємо, <strong><?= $result['name'] ?></strong>! Вашу відповідь успішно збережено.<br>
                        <strong>Дата та час заповнення форми:</strong> <?= $result['submitted_at'] ?>
                    </div>
                <?php else: ?>
                    <div class="alert-error">
                        <?= htmlspecialchars($result['message'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div id="ajax-message" role="status"></div>

            <form id="survey-form" action="survey.php" method="POST" class="survey-form">
                <div class="form-group">
                    <label for="name">1. Ваше ім’я *</label>
                    <input type="text" id="name" name="name" required placeholder="Введіть ваше ім'я">
                </div>

                <div class="form-group">
                    <label for="email">2. Ваш Email *</label>
                    <input type="email" id="email" name="email" required placeholder="example@gmail.com">
                </div>

                <div class="form-group">
                    <label for="favorite_sport">3. Який вид спорту вам подобається найбільше? *</label>
                    <select id="favorite_sport" name="favorite_sport" required>
                        <option value="">-- Оберіть варіант --</option>
                        <option value="Футбол">Футбол</option>
                        <option value="Теніс">Теніс</option>
                        <option value="Формула-1">Формула-1</option>
                        <option value="Інший вид спорту">Інший вид спорту</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>4. Як часто ви дивитеся спортивні трансляції? *</label>
                    <div class="radio-group">
                        <label><input type="radio" name="watch_frequency" value="Щодня" required> Щодня</label>
                        <label><input type="radio" name="watch_frequency" value="Кілька разів на тиждень"> Кілька разів на тиждень</label>
                        <label><input type="radio" name="watch_frequency" value="Лише великі турніри та фінали"> Лише великі турніри та фінали</label>
                        <label><input type="radio" name="watch_frequency" value="Майже не дивлюся"> Майже не дивлюся</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="f1_driver">5. Хто ваш улюблений спортсмен або пілот Формули-1?</label>
                    <input type="text" id="f1_driver" name="f1_driver" placeholder="Наприклад: Макс Ферстаппен">
                </div>

                <div class="form-group">
                    <label for="comment">6. Які теми чи турніри варто додати на сайт?</label>
                    <textarea id="comment" name="comment" rows="3" placeholder="Ваші побажання..."></textarea>
                </div>

                <button type="submit" class="submit-btn">Надіслати відповідь</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Світ спорту. Усі права захищено.</p>
    </footer>
<script>
const form = document.getElementById('survey-form');
const box = document.getElementById('ajax-message');
const button = form.querySelector('.submit-btn');

function show(ok, text) {
    box.className = ok ? 'alert-success' : 'alert-error';
    box.textContent = text;
    box.scrollIntoView({ block: 'center' });
}

form.addEventListener('submit', function (event) {
    event.preventDefault(); // сторінка не перезавантажується
    button.disabled = true;

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'survey.php', true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.onreadystatechange = function () {
        if (xhr.readyState !== 4) return;
        button.disabled = false;
        try {
            const data = JSON.parse(xhr.responseText);
            if (data.success) {
                const name = new DOMParser().parseFromString(data.name, 'text/html').body.textContent;
                show(true, 'Дякуємо, ' + name + '! Дата та час заповнення форми: ' + data.submitted_at);
                form.reset();
            } else {
                show(false, data.message);
            }
        } catch (e) {
            show(false, 'Не вдалося надіслати відповідь. Спробуйте ще раз.');
        }
    };
    xhr.send(new FormData(form));
});
</script>
</body>
</html>