<style>
:root {
    --footer-bg: rgba(6, 10, 22, 0.8);
    --footer-accent: #f97316;
    --footer-border: rgba(255, 255, 255, 0.08);
}

.site-footer {
    background: var(--footer-bg);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    color: #94a3b8;
    text-align: center;
    padding: 30px 15px;
    font-size: 13px;
    font-family: 'Manrope', sans-serif;
    border-top: 1px solid var(--footer-border);
    position: relative;
    margin-top: 60px;
}

/* Subtle orange top glow */
.site-footer::before {
    content: '';
    position: absolute;
    top: -1px;
    left: 50%;
    transform: translateX(-50%);
    width: 30%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--footer-accent), transparent);
}

.site-footer .footer-content {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.site-footer a {
    color: var(--footer-accent);
    font-weight: 700;
    text-decoration: none;
    transition: 0.3s;
    letter-spacing: 0.5px;
}

.site-footer a:hover {
    color: #fff;
    text-shadow: 0 0 10px rgba(249, 115, 22, 0.5);
}

.footer-links {
    margin-top: 5px;
    display: flex;
    justify-content: center;
    gap: 20px;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.footer-credit {
    opacity: 0.6;
    font-size: 11px;
}
</style>

<footer class="site-footer">
    <div class="footer-content">
        <div>
            &copy; <?= date('Y') ?> <strong>HyperloopX</strong>. 
            <span style="color: var(--footer-accent);">Network Status: Operational 🟢</span>
        </div>
        
        <div class="footer-links">
            <a href="#">Security Protocol</a>
            <a href="#">Terminal Map</a>
            <a href="#">Contact Control</a>
        </div>
        
        <div class="footer-credit">
            Biometric-ready and encrypted for high-speed transit.
        </div>
    </div>
</footer>

</body>
</html>