<div class="tz-contact-page">
    <section class="contact-hero">
        <div class="contact-container">
            <nav class="contact-breadcrumb">
                <a href="<?= url('/') ?>">Trang chủ</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>Liên hệ</span>
            </nav>
            <div class="contact-hero-content">
                <span class="contact-eyebrow">TechZone Support Center</span>
                <h1>Liên hệ với TechZone</h1>
                <p>Chúng tôi luôn sẵn sàng hỗ trợ bạn trong quá trình mua sắm và sử dụng sản phẩm.</p>
            </div>
        </div>
    </section>

    <section class="contact-quick-section reveal">
        <div class="contact-container contact-quick-grid">
            <article class="contact-info-card">
                <i class="fa-solid fa-phone-volume"></i>
                <h3>Hotline</h3>
                <p>1900 1234</p>
                <span>Tư vấn mua hàng 8:00 - 21:00</span>
            </article>
            <article class="contact-info-card">
                <i class="fa-regular fa-envelope"></i>
                <h3>Email hỗ trợ</h3>
                <p>support@techzone.vn</p>
                <span>Phản hồi trong giờ làm việc</span>
            </article>
            <article class="contact-info-card">
                <i class="fa-solid fa-location-dot"></i>
                <h3>Địa chỉ cửa hàng</h3>
                <p>123 Đường Công Nghệ</p>
                <span>Quận 1, TP.HCM</span>
            </article>
            <article class="contact-info-card">
                <i class="fa-regular fa-clock"></i>
                <h3>Thời gian làm việc</h3>
                <p>8:00 - 21:00</p>
                <span>Tất cả các ngày trong tuần</span>
            </article>
        </div>
    </section>

    <section class="contact-main-section">
        <div class="contact-container contact-layout">
            <form class="contact-form-card" action="<?= url('contact') ?>" method="post" data-contact-form novalidate>
                <?= csrf_field() ?>
                <div class="contact-form-head">
                    <span>Gửi yêu cầu</span>
                    <h2>TechZone có thể hỗ trợ gì cho bạn?</h2>
                    <p>Điền thông tin bên dưới, đội ngũ chăm sóc khách hàng sẽ liên hệ lại sớm nhất.</p>
                </div>

                <div class="contact-form-grid">
                    <label>Họ và tên
                        <input type="text" name="name" required placeholder="Nguyễn Văn A">
                    </label>
                    <label>Email
                        <input type="email" name="email" required placeholder="email@example.com">
                    </label>
                    <label>Số điện thoại
                        <input type="tel" name="phone" required placeholder="0901234567">
                    </label>
                    <label>Chủ đề
                        <select name="subject" required>
                            <option value="">Chọn chủ đề cần hỗ trợ</option>
                            <option value="Tư vấn mua hàng">Tư vấn mua hàng</option>
                            <option value="Hỗ trợ bảo hành">Hỗ trợ bảo hành</option>
                            <option value="Kiểm tra đơn hàng">Kiểm tra đơn hàng</option>
                            <option value="Tư vấn build PC">Tư vấn build PC</option>
                            <option value="Góp ý dịch vụ">Góp ý dịch vụ</option>
                        </select>
                    </label>
                </div>

                <label>Nội dung
                    <textarea name="message" required placeholder="Mô tả nhu cầu hoặc vấn đề bạn đang gặp phải..."></textarea>
                </label>

                <button class="contact-submit" type="submit">
                    <i class="fa-regular fa-paper-plane"></i>
                    Gửi liên hệ
                </button>
            </form>

            <aside class="contact-side">
                <div class="contact-store-box">
                    <div class="contact-online"><span></span> Online - Sẵn sàng hỗ trợ</div>
                    <h3>Showroom TechZone</h3>
                    <p>Trải nghiệm trực tiếp laptop, màn hình, linh kiện PC và phụ kiện gaming chính hãng.</p>
                    <ul>
                        <li><i class="fa-solid fa-location-dot"></i> 123 Đường Công Nghệ, Quận 1, TP.HCM</li>
                        <li><i class="fa-solid fa-phone"></i> 1900 1234</li>
                        <li><i class="fa-solid fa-envelope"></i> support@techzone.vn</li>
                    </ul>
                </div>

                <div class="contact-support-box">
                    <h3>Hỗ trợ nhanh</h3>
                    <p>Cần tư vấn gấp về cấu hình, đơn hàng hoặc bảo hành?</p>
                    <a href="tel:19001234" class="contact-hotline-btn"><i class="fa-solid fa-headset"></i> Gọi ngay 1900 1234</a>
                    <button class="contact-chat-btn" type="button" data-contact-chat><i class="fa-regular fa-comments"></i> Chat với nhân viên</button>
                </div>

                <div class="contact-social-box">
                    <h3>Kết nối với chúng tôi</h3>
                    <div>
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-youtube"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="contact-map-section">
        <div class="contact-container">
            <div class="contact-map-card">
                <iframe title="Bản đồ TechZone" loading="lazy" src="https://maps.google.com/maps?q=Quan%201%20Ho%20Chi%20Minh%20City&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
            </div>
        </div>
    </section>

    <section class="contact-faq-section">
        <div class="contact-container">
            <div class="contact-section-head">
                <span>Câu hỏi thường gặp</span>
                <h2>Thông tin hỗ trợ nhanh</h2>
            </div>

            <div class="contact-faq-list" data-contact-faq>
                <article class="contact-faq-item is-open">
                    <button type="button">Bao lâu sẽ phản hồi liên hệ?<i class="fa-solid fa-chevron-down"></i></button>
                    <p>Thông thường TechZone phản hồi trong vòng 2-4 giờ làm việc. Các yêu cầu gửi ngoài giờ sẽ được xử lý vào đầu ca tiếp theo.</p>
                </article>
                <article class="contact-faq-item">
                    <button type="button">Tôi có thể đổi trả sản phẩm ở đâu?<i class="fa-solid fa-chevron-down"></i></button>
                    <p>Bạn có thể đổi trả tại showroom TechZone hoặc gửi sản phẩm về trung tâm bảo hành theo hướng dẫn từ nhân viên CSKH.</p>
                </article>
                <article class="contact-faq-item">
                    <button type="button">Làm sao kiểm tra bảo hành?<i class="fa-solid fa-chevron-down"></i></button>
                    <p>Vào trang tra cứu bảo hành, nhập mã bảo hành hoặc serial sản phẩm để xem trạng thái và thời hạn bảo hành.</p>
                </article>
                <article class="contact-faq-item">
                    <button type="button">Có hỗ trợ tư vấn build PC không?<i class="fa-solid fa-chevron-down"></i></button>
                    <p>Có. TechZone hỗ trợ chọn linh kiện theo ngân sách, mục đích sử dụng và kiểm tra tương thích cơ bản trước khi đặt hàng.</p>
                </article>
            </div>
        </div>
    </section>
</div>
