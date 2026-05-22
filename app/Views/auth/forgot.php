<section class="auth-page">
    <form class="auth-card" method="post" action="<?= url('forgot-password') ?>">
        <?= csrf_field() ?>
        <span class="eyebrow">Password recovery</span>
        <h1>Quên mật khẩu</h1>
        <label>Email tai khoan<input type="email" name="email" required></label>
        <button class="btn btn-primary" type="submit">Tạo liên kết đặt lại</button>
        <?php if (!empty($_SESSION['last_reset_link'])): ?>
            <a class="btn btn-ghost" href="<?= e($_SESSION['last_reset_link']) ?>">Mở liên kết reset demo</a>
        <?php endif; ?>
    </form>
</section>
