<?php
// Фотоальбом: перегляд, завантаження та видалення фотографій.
header('Content-Type: text/html; charset=utf-8');

$imgDir = 'images'; // каталог для зберігання зображень
$self = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : basename(__FILE__);
$isPost = isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST';
$errors = array();

// --- Завантаження нової фотографії -----------------------------------------
if ($isPost && isset($_POST['doUpload'])) {
    if (!is_dir($imgDir)) {
        // Створюємо каталог, якщо його ще немає.
        if (!mkdir($imgDir, 0777, true) && !is_dir($imgDir)) {
            $errors[] = 'Не вдалося створити каталог для зображень.';
        }
    }

    if (!isset($_FILES['file']) || !is_array($_FILES['file']) || !isset($_FILES['file']['error'])) {
        $errors[] = 'Файл не отримано.';
    } elseif ($_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Файл не обрано.';
    } elseif ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Помилка завантаження #' . (int) $_FILES['file']['error'] . '!';
    } else {
        $tmp = $_FILES['file']['tmp_name'];

        // getimagesize() повертає false, якщо файл не є зображенням.
        $info = @getimagesize($tmp);

        if ($info === false || !preg_match('{image/(.*)}is', $info['mime'], $p)) {
            $errors[] = 'Спроба додати файл неприпустимого формату!';
        } else {
            // Імʼя — поточний час у секундах, розширення — з MIME-типу.
            $ext = strtolower($p[1]);
            $name = $imgDir . '/' . time() . '.' . $ext;

            if (!move_uploaded_file($tmp, $name)) {
                $errors[] = 'Не вдалося зберегти файл.';
            }
        }
    }
}

// --- Видалення фотографії ---------------------------------------------------
if ($isPost && isset($_POST['doDelete'])) {
    $rawName = isset($_POST['image_name']) && is_string($_POST['image_name'])
        ? $_POST['image_name']
        : '';
    $name = basename($rawName); // відсікаємо будь-які шляхи

    if ($name === '' || $name === '.' || $name === '..') {
        $errors[] = 'Некоректне ім’я файлу.';
    } else {
        $path = $imgDir . DIRECTORY_SEPARATOR . $name;
        $realDir = realpath($imgDir);
        $realPath = realpath($path);

        if ($realDir === false || $realPath === false) {
            $errors[] = 'Файл не знайдено.';
        } elseif (strpos($realPath, $realDir . DIRECTORY_SEPARATOR) !== 0) {
            $errors[] = 'Некоректний шлях до файлу.';
        } elseif (!is_file($realPath)) {
            $errors[] = 'Файл не знайдено.';
        } elseif (!@unlink($realPath)) {
            $errors[] = 'Не вдалося видалити файл.';
        } else {
            // PRG: після успішного видалення перенаправляємо на альбом.
            header('Location: ' . $self);
            exit;
        }
    }
}

// --- Зчитуємо фотоальбом у масив -------------------------------------------
$photos = array();
$files = glob($imgDir . '/*');

if (is_array($files)) {
    foreach ($files as $path) {
        if (!is_file($path)) {
            continue;
        }

        $sz = @getimagesize($path); // розмір і MIME-тип
        if ($sz === false) {
            continue; // пропускаємо файли, що не є зображеннями
        }

        $tm = filemtime($path); // час додавання
        if ($tm === false) {
            continue;
        }

        // Вставляємо зображення в масив $photos.
        $photos[$tm] = array(
            'time' => $tm,          // час додавання
            'name' => basename($path), // імʼя файлу
            'url'  => $path,        // його URI
            'w'    => $sz[0],       // ширина зображення
            'h'    => $sz[1],       // його висота
            'wh'   => isset($sz[3]) ? $sz[3] : '', // "width=xxx height=yyy"
        );
    }
}

// Ключі масиву $photos — час у секундах, коли була додана
// та чи інша фотографія. Сортуємо масив: найновіші
// фотографії розташовуємо ближче до його початку.
krsort($photos);

$total = count($photos);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Фотоальбом</title>
    <style>
        :root {
            --paper: #f3eee6;
            --paper-soft: #faf7f2;
            --ink: #1b1917;
            --muted: #7a7167;
            --accent: #b4472c;
            --accent-dark: #96351f;
            --line: #ded5c8;
            --footer: #14120f;
            --radius: 8px;
            --sans: "Segoe UI", system-ui, -apple-system, Roboto, sans-serif;
            --mono: ui-monospace, "Cascadia Mono", "Segoe UI Mono", Consolas, monospace;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: var(--sans);
            background-color: var(--paper);
            background-image: radial-gradient(circle at 15% 0%, #faf6ef 0%, transparent 55%);
            color: var(--ink);
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* --- Шапка ------------------------------------------------------- */
        .site-header {
            border-bottom: 1px solid var(--line);
        }

        .header-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 16px;
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .wordmark {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .header-meta {
            font-family: var(--mono);
            font-size: 0.72rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--muted);
        }

        /* --- Вступ ------------------------------------------------------- */
        .intro {
            max-width: 720px;
            padding: clamp(40px, 7vw, 76px) 0 clamp(28px, 4vw, 44px);
        }

        .eyebrow {
            margin: 0 0 18px;
            font-family: var(--mono);
            font-size: 0.72rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--accent);
        }

        h1 {
            margin: 0;
            font-size: clamp(2.5rem, 7vw, 4.6rem);
            font-weight: 300;
            line-height: 0.98;
            letter-spacing: -0.035em;
        }

        .lede {
            margin: 18px 0 0;
            font-size: clamp(1rem, 1.4vw, 1.125rem);
            color: var(--muted);
        }

        /* --- Завантаження ----------------------------------------------- */
        .upload {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px 18px;
            margin: 0 0 clamp(36px, 5vw, 56px);
            padding: 18px 20px;
            border: 1px dashed var(--line);
            border-radius: 12px;
            background: rgba(250, 247, 242, 0.65);
        }

        .upload-label {
            flex: 0 0 auto;
            font-family: var(--mono);
            font-size: 0.72rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .upload input[type="file"] {
            flex: 1 1 260px;
            min-width: 0;
            font-family: var(--sans);
            font-size: 0.9rem;
            color: var(--muted);
        }

        .upload input[type="file"]::file-selector-button {
            margin-right: 12px;
            padding: 10px 16px;
            border: 1px solid var(--ink);
            border-radius: 999px;
            background: transparent;
            color: var(--ink);
            font-family: var(--sans);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .upload input[type="file"]::file-selector-button:hover {
            background: var(--ink);
            color: var(--paper-soft);
        }

        .upload button {
            margin-left: auto;
            padding: 12px 24px;
            border: 0;
            border-radius: 999px;
            background: var(--ink);
            color: var(--paper-soft);
            font-family: var(--sans);
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .upload button:hover {
            background: var(--accent);
        }

        /* --- Повідомлення ----------------------------------------------- */
        .message {
            margin: 0 0 18px;
            padding: 14px 18px;
            border-left: 3px solid var(--accent);
            border-radius: 0 8px 8px 0;
            background: #f7e7e1;
            color: #6f2a1b;
        }

        .message::before {
            content: "Помилка";
            display: block;
            margin-bottom: 4px;
            font-family: var(--mono);
            font-size: 0.68rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--accent-dark);
        }

        /* --- Порожній альбом -------------------------------------------- */
        .empty {
            padding: clamp(48px, 9vw, 96px) 24px;
            border: 1px dashed var(--line);
            border-radius: 12px;
            background: rgba(250, 247, 242, 0.65);
            text-align: center;
        }

        .empty-label {
            display: block;
            margin-bottom: 10px;
            font-family: var(--mono);
            font-size: 0.72rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--accent);
        }

        .empty p {
            margin: 0;
            color: var(--muted);
        }

        /* --- Галерея ---------------------------------------------------- */
        .gallery {
            column-count: 3;
            column-gap: clamp(20px, 2.4vw, 32px);
            counter-reset: frame;
        }

        .photo {
            break-inside: avoid;
            margin: 0 0 clamp(24px, 3vw, 36px);
            counter-increment: frame;
        }

        .photo img {
            display: block;
            width: 100%;
            height: auto;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #e7dfd3;
            transition: filter 0.25s ease;
        }

        .photo:hover img {
            filter: brightness(1.03) contrast(1.02);
        }

        .photo-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 14px;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid var(--line);
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .photo-index {
            color: var(--accent);
        }

        .photo-index::before {
            content: counter(frame, decimal-leading-zero);
        }

        .delete-form {
            margin: 0 0 0 auto;
        }

        .delete-form button {
            padding: 4px 0;
            border: 0;
            border-bottom: 1px solid transparent;
            background: none;
            color: var(--accent);
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            transition: border-color 0.15s ease, color 0.15s ease;
        }

        .delete-form button:hover {
            border-bottom-color: currentColor;
            color: var(--accent-dark);
        }

        /* --- Фокус і підвал --------------------------------------------- */
        button:focus-visible,
        input:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 3px;
        }

        .site-footer {
            margin-top: clamp(48px, 8vw, 96px);
            background: var(--footer);
            color: #cfc7ba;
        }

        .footer-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px 20px;
            padding-top: 28px;
            padding-bottom: 28px;
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .site-footer .wordmark {
            color: var(--paper);
        }

        /* --- Адаптивність ----------------------------------------------- */
        @media (max-width: 980px) {
            .gallery {
                column-count: 2;
            }
        }

        @media (max-width: 640px) {
            .gallery {
                column-count: 1;
            }

            .upload {
                flex-direction: column;
                align-items: stretch;
            }

            .upload button {
                width: 100%;
                margin-left: 0;
            }

            .delete-form {
                margin-left: 0;
            }

            .delete-form button {
                padding: 10px 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }

            .photo:hover img {
                filter: none;
            }
        }
    </style>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <span class="wordmark">Фотоальбом</span>
        <span class="header-meta">Фото · <?php echo (int) $total; ?></span>
    </div>
</header>

<main class="container">
    <section class="intro">
        <p class="eyebrow">Архів · фотоальбом</p>
        <h1>Фотоальбом</h1>
        <p class="lede">Найновіші кадри — першими.</p>
    </section>

    <?php foreach ($errors as $error): ?>
        <p class="message error" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endforeach; ?>

    <form class="upload" action="<?php echo htmlspecialchars($self, ENT_QUOTES, 'UTF-8'); ?>"
          method="POST" enctype="multipart/form-data">
        <label class="upload-label" for="file">Додати кадр</label>
        <input type="file" name="file" id="file">
        <button type="submit" name="doUpload" value="1">Завантажити</button>
    </form>

    <?php if (empty($photos)): ?>
        <div class="empty">
            <span class="empty-label">Порожній аркуш</span>
            <p>Фотографій поки немає. Завантажте перше зображення.</p>
        </div>
    <?php else: ?>
        <div class="gallery">
            <?php foreach ($photos as $img): ?>
                <?php $added = date('d.m.Y H:i', $img['time']); ?>
                <figure class="photo">
                    <img src="<?php echo htmlspecialchars($img['url'], ENT_QUOTES, 'UTF-8'); ?>"
                         <?php echo $img['wh']; ?>
                         alt="Додана <?php echo htmlspecialchars($added, ENT_QUOTES, 'UTF-8'); ?>">
                    <figcaption class="photo-meta">
                        <span class="photo-index" aria-hidden="true"></span>
                        <span class="photo-date"><?php echo htmlspecialchars($added, ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="photo-size"><?php echo (int) $img['w']; ?> × <?php echo (int) $img['h']; ?></span>
                        <form class="delete-form"
                              action="<?php echo htmlspecialchars($self, ENT_QUOTES, 'UTF-8'); ?>"
                              method="POST">
                            <input type="hidden" name="image_name"
                                   value="<?php echo htmlspecialchars($img['name'], ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" name="doDelete" value="1">Видалити</button>
                        </form>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <span class="wordmark">Фотоальбом</span>
        <span>Локальний архів · <?php echo (int) $total; ?> фото · <?php echo date('Y'); ?></span>
    </div>
</footer>
</body>
</html>
