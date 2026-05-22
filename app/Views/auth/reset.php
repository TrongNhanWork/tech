<section class="auth-page">
    <form class="auth-card" method="post" action="<?= url('reset-password') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <span class="eyebrow">New password</span>
        <h1>Đặt lại mật khẩu</h1>
        <label>Mật khẩu mới<input type="password" name="password" required minlength="6"></label>
        <label>Nhập lại mật khẩu<input type="password" name="password_confirmation" required minlength="6"></label>
        <button class="btn btn-primary" type="submit">Cập nhật mật khẩu</button>
    </form>
</section>
