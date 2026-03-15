    </main>

    <footer class="footer">
        <div class="newsletter">
            <div class="container">
                <div class="newsletter-content">
                    <h3>Đăng ký nhận tin</h3>
                    <p>Nhận thông tin về khóa học mới và ưu đãi đặc biệt</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                        @csrf
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Nhập email của bạn" required class="newsletter-input">
                            <button type="submit" class="newsletter-btn"><i class="fas fa-paper-plane"></i> Đăng ký</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="footer-content">
            <div class="footer-section">
                <h3>Về EDUKHAITRI</h3>
                <p>Nền tảng giáo dục trực tuyến hàng đầu, cung cấp các khóa học chất lượng cao.</p>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h3>Liên kết nhanh</h3>
                <ul>
                    <li><a href="{{ route('home') }}"><i class="fas fa-chevron-right"></i> Trang chủ</a></li>
                    <li><a href="{{ route('courses.index') }}"><i class="fas fa-chevron-right"></i> Khóa học</a></li>
                    <li><a href="#schedule" class="scroll-link"><i class="fas fa-chevron-right"></i> Lịch học</a></li>
                    <li><a href="#about" class="scroll-link"><i class="fas fa-chevron-right"></i> Giới thiệu</a></li>
                    <li><a href="{{ route('contact') }}"><i class="fas fa-chevron-right"></i> Liên hệ</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Hỗ trợ</h3>
                <ul>
                    <li><a href="{{ route('faq') }}"><i class="fas fa-chevron-right"></i> FAQ</a></li>
                    <li><a href="{{ route('privacy') }}"><i class="fas fa-chevron-right"></i> Chính sách bảo mật</a></li>
                    <li><a href="{{ route('terms') }}"><i class="fas fa-chevron-right"></i> Điều khoản sử dụng</a></li>
                    <li><a href="{{ route('payment-guide') }}"><i class="fas fa-chevron-right"></i> Hướng dẫn thanh toán</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Thông tin liên hệ</h3>
                <ul class="contact-info">
                    <li><i class="fas fa-map-marker-alt"></i> <span>123 Đường ABC, Quận 1, TP.HCM</span></li>
                    <li><i class="fas fa-phone-alt"></i> <span><a href="tel:+84123456789">(028) 1234 5678</a></span></li>
                    <li><i class="fas fa-envelope"></i> <span><a href="mailto:info@edukhaitri.com">info@edukhaitri.com</a></span></li>
                    <li><i class="fas fa-clock"></i> <span>Thứ 2 - Thứ 6: 8:00 - 17:00</span></li>
                </ul>
            </div>
        </div>

        <div class="partners">
            <div class="container">
                <div class="partners-grid">
                    <img src="{{ asset('images/partner1.png') }}" alt="Đối tác 1" loading="lazy">
                    <img src="{{ asset('images/partner2.png') }}" alt="Đối tác 2" loading="lazy">
                    <img src="{{ asset('images/partner3.png') }}" alt="Đối tác 3" loading="lazy">
                    <img src="{{ asset('images/partner4.png') }}" alt="Đối tác 4" loading="lazy">
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    <div class="copyright">
                        <p>&copy; {{ date('Y') }} EDUKHAITRI. Tất cả các quyền được bảo lưu.</p>
                    </div>
                    <div class="footer-links">
                        <a href="{{ route('sitemap') }}">Sitemap</a>
                        <span class="separator">|</span>
                        <a href="{{ route('privacy') }}">Privacy Policy</a>
                        <span class="separator">|</span>
                        <a href="{{ route('terms') }}">Terms of Use</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>

    <div class="cookie-consent" id="cookieConsent" style="display: none;">
        <div class="cookie-content">
            <p>Chúng tôi sử dụng cookies. <a href="{{ route('privacy') }}">Tìm hiểu thêm</a></p>
            <div class="cookie-buttons">
                <button class="btn btn-primary" id="acceptCookies">Chấp nhận</button>
                <button class="btn btn-outline" id="declineCookies">Từ chối</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>