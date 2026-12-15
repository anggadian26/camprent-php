<?php

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function rupiah(float|int|string|null $amount): string
{
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}

function formatDate(?string $date): string
{
    if (empty($date)) {
        return '-';
    }
    return date('d M Y', strtotime($date));
}

function url(string $page, array $params = []): string
{
    $query = array_merge(['page' => $page], $params);
    return 'index.php?' . http_build_query($query);
}

function redirect(string $target): void
{
    header('Location: ' . $target);
    exit;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function renderView(string $viewPath, array $data = [], bool $useLayout = true): void
{
    extract($data);
    $fullPath = __DIR__ . '/../../views/' . $viewPath . '.php';
    if (!file_exists($fullPath)) {
        http_response_code(404);
        echo "View tidak ditemukan: " . e($viewPath);
        return;
    }

    if ($useLayout) {
        require __DIR__ . '/../../views/layouts/header.php';
        require __DIR__ . '/../../views/layouts/sidebar.php';
        require $fullPath;
        require __DIR__ . '/../../views/layouts/footer.php';
    } else {
        require $fullPath;
    }
}

function isActiveMenu(string $page): string
{
    $current = $_GET['page'] ?? 'dashboard';
    return $current === $page ? 'active' : '';
}
