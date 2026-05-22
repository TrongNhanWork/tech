<section class="auth-page reveal" style="background: radial-gradient(circle at top left, rgba(37,99,235,0.05), transparent 40%), radial-gradient(circle at bottom right, rgba(139,92,246,0.05), transparent 40%); min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 60px 20px;">
    <form class="auth-card" method="post" action="<?= url('login') ?>" style="width: 100%; max-width: 480px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid rgba(255, 255, 255, 0.5);">
        <?= csrf_field() ?>
        
        <div class="text-center" style="margin-bottom: 30px;">
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; margin-bottom: 16px; box-shadow: 0 10px 20px rgba(37,99,235,0.2);">
                <i class="fa-solid fa-microchip"></i>
            </div>
            <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--text-main); margin-bottom: 8px;">Đăng nhập TechZone</h1>
            <p style="color: var(--text-muted); font-size: 0.95rem;">Chào mừng bạn quay trở lại!</p>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="font-size: 0.9rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px; display: block;">Email</label>
            <div style="position: relative;">
                <i class="fa-regular fa-envelope" style="position: absolute; left: 16px; top: 16px; color: var(--text-muted);"></i>
                <input type="email" name="email" required placeholder="admin@techzone.local" style="padding-left: 44px; height: 50px;">
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <label style="font-size: 0.9rem; font-weight: 700; color: var(--text-main); margin: 0;">Mật khẩu</label>
                <a href="<?= url('forgot-password') ?>" style="font-size: 0.85rem; color: var(--primary); font-weight: 600;">Quên mật khẩu?</a>
            </div>
            <div style="position: relative;">
                <i class="fa-solid fa-lock" style="position: absolute; left: 16px; top: 16px; color: var(--text-muted);"></i>
                <input type="password" name="password" required placeholder="••••••••" style="padding-left: 44px; height: 50px;">
            </div>
        </div>

        <div style="margin-bottom: 30px;">
            <label class="check" style="font-size: 0.9rem; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="remember" value="1" style="width: 18px; height: 18px; accent-color: var(--primary); cursor: pointer;"> 
                Ghi nhớ đăng nhập
            </label>
        </div>

        <button class="btn btn-primary btn-block btn-lg" type="submit" style="height: 54px; font-size: 1.1rem; margin-bottom: 16px;">Đăng nhập hệ thống</button>
        
        <div class="text-center" style="font-size: 0.95rem; color: var(--text-muted);">
            Chưa có tài khoản? <a href="<?= url('register') ?>" style="color: var(--primary); font-weight: 700;">Tạo tài khoản ngay</a>
        </div>
    </form>
</section>
