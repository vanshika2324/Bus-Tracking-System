<?php
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function clean_input($value)
{
    return trim((string) $value);
}

function is_valid_url($url)
{
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

function redirect($path)
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function show_flash()
{
    if (empty($_SESSION['flash'])) {
        return;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    ?>
    <div class="alert alert-<?php echo e($flash['type']); ?> alert-dismissible fade show" role="alert">
        <?php echo e($flash['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php
}
?>
