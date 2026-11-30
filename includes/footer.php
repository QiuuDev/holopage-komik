<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<footer class="site-footer">
    <div class="footer-content">
        
        <div class="footer-section">
            <h3 class="footer-heading">HOLOPAGE_</h3>
            <p style="color: #888; line-height: 1.6;">
                Platform baca komik digital dengan teknologi rendering futuristik. 
                Nikmati pengalaman membaca layaknya membaca di sebuah hologram.
            </p>
        </div>

        <div class="footer-section">
            <h3 class="footer-heading">DEV CONTACT</h3>
            <p style="color: #888; margin-bottom: 10px;">Ingin request fitur atau lapor bug?</p>
            
            <?php $devWa = getenv('DEVELOPER_WHATSAPP') ?: 'ISI_NOMOR_WHATSAPP_ANDA_DISINI'; ?>
            <a href="https://wa.me/<?php echo htmlspecialchars($devWa, ENT_QUOTES, 'UTF-8'); ?>?text=Halo%20Admin%20HoloPage,%20saya%20ingin%20bertanya..." target="_blank" class="btn-whatsapp">
                <i class="fab fa-whatsapp"></i> Chat Developer
            </a>
            
            <p style="color: #555; font-size: 0.8rem; margin-top: 10px;">
                Available: 09:00 - 17:00 WIB
            </p>
        </div>

        <div class="footer-section socials">
            <h3 class="footer-heading">FOLLOW US</h3>
            <div class="social-links">
                <a href="https://tiktok.com/@username_anda" target="_blank" class="social-icon tiktok">
                    <i class="fab fa-tiktok"></i>
                </a>
                <a href="https://instagram.com/username_anda" target="_blank" class="social-icon instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://facebook.com/username_anda" target="_blank" class="social-icon facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
            </div>
        </div>

    </div>

    <div class="copyright">
        &copy; <?php echo date('Y'); ?> HoloPage Project By The Boring People. Build with King PHP Native.
    </div>
</footer>
