<section class="auth-page reveal" style="background: radial-gradient(circle at top left, rgba(37,99,235,0.05), transparent 40%), radial-gradient(circle at bottom right, rgba(139,92,246,0.05), transparent 40%); min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 60px 20px;">
    <form class="auth-card" method="post" action="<?= url('register') ?>" style="width: 100%; max-width: 540px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid rgba(255, 255, 255, 0.5);">
        <?= csrf_field() ?>
        
        <div class="text-center" style="margin-bottom: 30px;">
            <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--text-main); margin-bottom: 8px;">Đăng ký tài khoản</h1>
            <p style="color: var(--text-muted); font-size: 0.95rem;">Tạo tài khoản TechZone để nhận nhiều ưu đãi mua sắm.</p>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="font-size: 0.9rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px; display: block;">Họ và tên *</label>
            <div style="position: relative;">
                <i class="fa-regular fa-user" style="position: absolute; left: 16px; top: 16px; color: var(--text-muted);"></i>
                <input type="text" name="name" required placeholder="Nguyễn Văn A" style="padding-left: 44px; height: 50px;">
            </div>
        </div>

        <div class="form-grid" style="gap: 16px; margin-bottom: 20px;">
            <div class="form-group">
                <label style="font-size: 0.9rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px; display: block;">Số điện thoại *</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-phone" style="position: absolute; left: 16px; top: 16px; color: var(--text-muted);"></i>
                    <input type="tel" name="phone" required placeholder="0901234567" style="padding-left: 44px; height: 50px;">
                </div>
            </div>

            <div class="form-group">
                <label style="font-size: 0.9rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px; display: block;">Email *</label>
                <div style="position: relative;">
                    <i class="fa-regular fa-envelope" style="position: absolute; left: 16px; top: 16px; color: var(--text-muted);"></i>
                    <input type="email" name="email" required placeholder="email@example.com" style="padding-left: 44px; height: 50px;">
                </div>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 30px;">
            <label style="font-size: 0.9rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px; display: block;">Mật khẩu *</label>
            <div style="position: relative;">
                <i class="fa-solid fa-lock" style="position: absolute; left: 16px; top: 16px; color: var(--text-muted);"></i>
                <input type="password" name="password" required placeholder="••••••••" style="padding-left: 44px; height: 50px;">
            </div>
        </div>

        <button class="btn btn-primary btn-block btn-lg" type="submit" style="height: 54px; font-size: 1.1rem; margin-bottom: 16px;">Tạo tài khoản ngay</button>
        
        <div class="text-center" style="font-size: 0.95rem; color: var(--text-muted);">
            Đã có tài khoản? <a href="<?= url('login') ?>" style="color: var(--primary); font-weight: 700;">Đăng nhập</a>
        </div>
    </form>
</section>
