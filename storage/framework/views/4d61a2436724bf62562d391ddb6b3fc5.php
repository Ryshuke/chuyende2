<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Portfolio - <?php echo $__env->yieldContent('title'); ?></title>
</head>
<body>

<header>
    <h2>Portfolio Cá Nhân</h2>
    <nav>
        <a href="<?php echo e(route('portfolio.home')); ?>">Trang chủ</a> |
        <a href="<?php echo e(route('portfolio.projects')); ?>">Dự án</a> |
        <a href="<?php echo e(route('portfolio.contact')); ?>">Liên hệ</a>
    </nav>
    <hr>
</header>

<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<hr>
<footer>
    <p>© 2026 - Portfolio cá nhân</p>
</footer>

</body>
</html>
<?php /**PATH C:\Users\ADMIN\portfolio\resources\views/layouts/app.blade.php ENDPATH**/ ?>