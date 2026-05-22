<section class="page-title-section section-padding reveal">
    <div class="container text-center">
        <span class="sub-heading">Tài khoản</span>
        <h1 class="section-title">Thông tin cá nhân</h1>
    </div>
</section>

<section class="section-padding reveal">
    <div class="container" style="max-width: 800px;">
        <!-- Profile Update Form -->
        <div class="auth-card" style="max-width: 100%; margin-bottom: 32px;">
            <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-user" style="color: var(--primary);"></i> Cập nhật thông tin
            </h3>

            <form method="post" action="<?= url('account/profile') ?>">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Họ tên *</label>
                        <input type="text" name="name" required value="<?= e($user['name'] ?? '') ?>" placeholder="Nhập họ tên...">
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại</label>
                        <input type="tel" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="0901234567">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?= e($user['email'] ?? '') ?>" disabled style="opacity: 0.6; cursor: not-allowed;">
                        <small style="color: var(--text-muted); font-size: 0.82rem;">Email không thể thay đổi.</small>
                    </div>
                    <div class="form-group">
                        <label>Vai trò</label>
                        <input type="text" value="<?= e($user['role_name'] ?? 'Khách hàng') ?>" disabled style="opacity: 0.6; cursor: not-allowed;">
                    </div>
                </div>
                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Lưu thay đổi
                    </button>
                    <a href="<?= url('account/orders') ?>" class="btn btn-ghost">
                        <i class="fa-solid fa-receipt"></i> Xem đơn hàng
                    </a>
                </div>
            </form>
        </div>

        <!-- Change Password Form -->
        <div class="auth-card" style="max-width: 100%;">
            <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-lock" style="color: var(--primary);"></i> Đổi mật khẩu
            </h3>

            <form method="post" action="<?= url('account/change-password') ?>">
                <?= csrf_field() ?>
                <div style="display: grid; gap: 16px;">
                    <div class="form-group">
                        <label>Mật khẩu hiện tại *</label>
                        <input type="password" name="current_password" required placeholder="Nhập mật khẩu hiện tại...">
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Mật khẩu mới * (tối thiểu 6 ký tự)</label>
                            <input type="password" name="new_password" required minlength="6" placeholder="Nhập mật khẩu mới...">
                        </div>
                        <div class="form-group">
                            <label>Xác nhận mật khẩu mới *</label>
                            <input type="password" name="new_password_confirmation" required minlength="6" placeholder="Nhập lại mật khẩu mới...">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-outline" style="margin-top: 20px;">
                    <i class="fa-solid fa-key"></i> Đổi mật khẩu
                </button>
            </form>
        </div>

        <!-- Account Info -->
        <div style="margin-top: 24px; padding: 16px 20px; background: var(--bg-hover); border-radius: var(--radius-md); display: flex; gap: 16px; align-items: center;">
            <i class="fa-solid fa-circle-info" style="color: var(--text-muted); font-size: 1.2rem;"></i>
            <div style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">
                <strong style="color: var(--text-main);">Ngày tạo tài khoản:</strong> <?= e($user['created_at'] ?? '') ?>
            </div>
        </div>
    </div>
</section>
