<?php
$pageTitle = '404 - Page Not Found | ' . getSetting('site_name', 'Tools');
include __DIR__ . '/header.php';
?>

<div style="
    min-height: calc(100vh - 68px);
    padding-top: 68px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f8fafc 0%, #e8f4fd 100%);
">
    <div style="text-align: center; padding: 40px 24px; max-width: 600px;">

        <!-- 404 Big Number -->
        <div style="
            font-size: 150px;
            font-weight: 900;
            line-height: 1;
            background: linear-gradient(135deg, #0e4f72, #25ABE1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            user-select: none;
        ">404</div>

        <!-- Icon -->
        <div style="
            width: 80px;
            height: 80px;
            background: rgba(37,171,225,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 36px;
            color: #25ABE1;
        ">
            <i class="bi bi-compass"></i>
        </div>

        <!-- Message -->
        <h1 style="
            font-size: 28px;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 12px;
        ">Page Not Found</h1>

        <p style="
            font-size: 16px;
            color: #6c757d;
            line-height: 1.7;
            margin-bottom: 32px;
        ">
            The page you are looking for doesn't exist or has been moved.<br>
            Let's get you back on track!
        </p>

        <!-- Buttons -->
        <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
            <a href="/" style="
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 14px 28px;
                background: #25ABE1;
                color: #fff;
                border-radius: 12px;
                text-decoration: none;
                font-size: 15px;
                font-weight: 700;
                transition: all 0.3s;
                box-shadow: 0 6px 20px rgba(37,171,225,0.35);
            " onmouseover="this.style.background='#0e4f72';this.style.transform='translateY(-2px)'"
               onmouseout="this.style.background='#25ABE1';this.style.transform='translateY(0)'">
                <i class="bi bi-house-fill"></i> Go to Homepage
            </a>

            <a href="javascript:history.back()" style="
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 14px 28px;
                background: #fff;
                color: #0e4f72;
                border-radius: 12px;
                text-decoration: none;
                font-size: 15px;
                font-weight: 700;
                border: 2px solid #0e4f72;
                transition: all 0.3s;
            " onmouseover="this.style.background='#0e4f72';this.style.color='#fff'"
               onmouseout="this.style.background='#fff';this.style.color='#0e4f72'">
                <i class="bi bi-arrow-left"></i> Go Back
            </a>
        </div>

        <!-- Popular Links -->
        <div style="margin-top: 48px;">
            <p style="font-size: 13px; color: #6c757d; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">
                Quick Links
            </p>
            <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                <a href="/" style="padding: 8px 16px; background: #fff; border: 1px solid #e9ecef; border-radius: 8px; text-decoration: none; color: #1a1a2e; font-size: 13px; font-weight: 500; transition: all 0.2s;"
                   onmouseover="this.style.borderColor='#25ABE1';this.style.color='#25ABE1'"
                   onmouseout="this.style.borderColor='#e9ecef';this.style.color='#1a1a2e'">
                    <i class="bi bi-house"></i> Home
                </a>
                <a href="/about" style="padding: 8px 16px; background: #fff; border: 1px solid #e9ecef; border-radius: 8px; text-decoration: none; color: #1a1a2e; font-size: 13px; font-weight: 500; transition: all 0.2s;"
                   onmouseover="this.style.borderColor='#25ABE1';this.style.color='#25ABE1'"
                   onmouseout="this.style.borderColor='#e9ecef';this.style.color='#1a1a2e'">
                    <i class="bi bi-info-circle"></i> About
                </a>
                <a href="/contact" style="padding: 8px 16px; background: #fff; border: 1px solid #e9ecef; border-radius: 8px; text-decoration: none; color: #1a1a2e; font-size: 13px; font-weight: 500; transition: all 0.2s;"
                   onmouseover="this.style.borderColor='#25ABE1';this.style.color='#25ABE1'"
                   onmouseout="this.style.borderColor='#e9ecef';this.style.color='#1a1a2e'">
                    <i class="bi bi-envelope"></i> Contact
                </a>
                <a href="/admin/dashboard" style="padding: 8px 16px; background: #fff; border: 1px solid #e9ecef; border-radius: 8px; text-decoration: none; color: #1a1a2e; font-size: 13px; font-weight: 500; transition: all 0.2s;"
                   onmouseover="this.style.borderColor='#25ABE1';this.style.color='#25ABE1'"
                   onmouseout="this.style.borderColor='#e9ecef';this.style.color='#1a1a2e'">
                    <i class="bi bi-grid-3x3-gap"></i> Dashboard
                </a>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>