<?php
// footer.php
$anio_actual = date('Y');
?>

<style>
    /* ==========================================
       FOOTER REDISEÑADO - MODO OSCURO (PREDETERMINADO)
       ========================================== */
    .main-footer {
        margin-left: 280px;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        color: #94a3b8;
        padding: 20px 40px;
        font-size: 13px;
        transition: margin-left 0.3s ease, background-color 0.3s ease, border-color 0.3s ease;
    }

    .footer-container {
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .footer-left {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .footer-brand {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        font-size: 15px;
        color: #ffffff;
        letter-spacing: 0.5px;
    }

    .version-badge {
        font-size: 10px;
        font-weight: 600;
        color: #a5b4fc;
        background: rgba(99, 102, 241, 0.15);
        border: 1px solid rgba(99, 102, 241, 0.3);
        padding: 2px 8px;
        border-radius: 20px;
    }

    .footer-divider {
        width: 4px;
        height: 4px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
    }

    .footer-copyright {
        color: #64748b;
        font-size: 12px;
    }

    .footer-right {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    /* Indicador con pulso de luz */
    .system-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(52, 211, 153, 0.08);
        border: 1px solid rgba(52, 211, 153, 0.2);
        padding: 5px 12px;
        border-radius: 30px;
        color: #34d399;
        font-size: 11px;
        font-weight: 600;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        background-color: #34d399;
        border-radius: 50%;
        position: relative;
    }

    .status-dot::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background-color: #34d399;
        border-radius: 50%;
        animation: pulseDot 2s infinite ease-in-out;
    }

    @keyframes pulseDot {
        0% { transform: scale(1); opacity: 0.8; }
        100% { transform: scale(2.8); opacity: 0; }
    }

    .footer-nav {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .footer-link {
        color: #94a3b8;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .footer-link i {
        font-size: 13px;
        color: #6366f1;
        transition: transform 0.2s ease;
    }

    .footer-link:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.05);
    }

    .footer-link:hover i {
        transform: translateY(-1px);
    }

    /* ==========================================
       REGLAS MODO CLARO (body.light-mode)
       ========================================== */
    body.light-mode .main-footer {
        background: rgba(255, 255, 255, 0.8) !important;
        border-top-color: #e2e8f0 !important;
        color: #64748b !important;
    }

    body.light-mode .footer-brand {
        color: #0f172a !important;
    }

    body.light-mode .version-badge {
        color: #4f46e5 !important;
        background: rgba(99, 102, 241, 0.08) !important;
        border-color: rgba(99, 102, 241, 0.2) !important;
    }

    body.light-mode .footer-divider {
        background: #cbd5e1 !important;
    }

    body.light-mode .footer-copyright {
        color: #64748b !important;
    }

    body.light-mode .footer-link {
        color: #475569 !important;
    }

    body.light-mode .footer-link:hover {
        color: #4f46e5 !important;
        background: rgba(99, 102, 241, 0.08) !important;
    }

    /* ==========================================
       RESPONSIVE
       ========================================== */
    @media (max-width: 900px) {
        .main-footer {
            margin-left: 80px;
            padding: 20px 15px;
        }

        .footer-container {
            flex-direction: column;
            justify-content: center;
            text-align: center;
            gap: 12px;
        }

        .footer-left, .footer-right {
            justify-content: center;
        }

        .footer-divider {
            display: none;
        }
    }
</style>

<footer class="main-footer">
    <div class="footer-container">
        <div class="footer-left">
            <div class="footer-brand">
                SAGA <span class="version-badge">v1.0</span>
            </div>
            <span class="footer-divider"></span>
            <p class="footer-copyright">
                &copy; <?= $anio_actual ?> Sistema Administrativo & Gestión Académica.
            </p>
        </div>

        <div class="footer-right">
            <div class="system-status">
                <span class="status-dot"></span>
                <span>Sistema Activo</span>
            </div>
            <nav class="footer-nav">
                <a href="#" class="footer-link">
                    <i class="fa-solid fa-headset"></i>
                    <span>Soporte</span>
                </a>
                <a href="#" class="footer-link">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Privacidad</span>
                </a>
            </nav>
        </div>
    </div>
</footer>