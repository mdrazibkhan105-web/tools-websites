<?php
/**
 * page_locked.php
 * Deploy to: includes/page_locked.php
 *
 * Variables from page_dynamic.php:
 *   $pageTitle, $pageSlug, $sess
 */

$lockedTitle    = $pageTitle ?? 'This Page';
$lockedSlug     = $pageSlug  ?? '';
$lockedUserName = '';

if (!empty($sess['name']))               $lockedUserName = $sess['name'];
elseif (!empty($sess['user_name']))      $lockedUserName = $sess['user_name'];
elseif (!empty($_SESSION['name']))       $lockedUserName = $_SESSION['name'];
elseif (!empty($_SESSION['user_name'])) $lockedUserName = $_SESSION['user_name'];

include __DIR__ . '/header.php';
?>

<style>
/* ── CSS Variables ── */
:root {
    --lk-brand:   #25ABE1;
    --lk-navy:    #0e4f72;
    --lk-yellow:  #FBA504;
    --lk-yellow2: #e8940a;
    --lk-red:     #ef4444;
    --lk-text:    #0d1b2a;
    --lk-sub:     #4a6080;
    --lk-border:  #dce8f0;
    --lk-bg:      #eef5fb;
    --lk-white:   #ffffff;
}

.lk-page *,
.lk-page *::before,
.lk-page *::after { box-sizing: border-box; }

/* ── Page wrapper ── */
.lk-page {
    width: 100%;
    padding: 72px 20px 80px;
    background:
        radial-gradient(ellipse 70% 40% at 50% 0%, rgba(37,171,225,.09) 0%, transparent 65%),
        var(--lk-bg);
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    color: var(--lk-text);
}

.lk-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
}

/* ════════════════════════════
   DESKTOP — side by side
════════════════════════════ */
.lk-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 60px;
}

/* ── LEFT ── */
.lk-left {
    flex: 1 1 0;
    max-width: 560px;
}

/* Eyebrow badge */
.lk-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(251,165,4,.10);
    border: 1.5px solid rgba(251,165,4,.28);
    color: #8a5500;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    padding: 6px 16px;
    border-radius: 50px;
    margin-bottom: 20px;
}
.lk-eyebrow i { font-size: 13px; color: var(--lk-yellow); }

/* Heading */
.lk-heading {
    font-size: clamp(38px, 5vw, 68px);
    font-weight: 900;
    line-height: 1.06;
    letter-spacing: -2px;
    color: var(--lk-navy);
    margin-bottom: 20px;
}
/* "Tools" — site's yellow gradient */
.lk-heading .lk-hl {
    background: linear-gradient(90deg, var(--lk-yellow) 0%, var(--lk-yellow2) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Description */
.lk-desc {
    font-size: 16px;
    color: var(--lk-sub);
    line-height: 1.75;
    margin-bottom: 24px;
    max-width: 480px;
}
.lk-desc strong { color: var(--lk-navy); }

/* Page name card */
.lk-page-name-card {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: linear-gradient(135deg, #fff7e6, #fffbf0);
    border: 1.5px solid rgba(251,165,4,.28);
    border-radius: 14px;
    padding: 13px 20px;
    margin-bottom: 28px;
    box-shadow: 0 4px 16px rgba(251,165,4,.10);
    width: 100%;
}
.lk-pn-icon {
    width: 38px; height: 38px;
    border-radius: 10px;
    background: linear-gradient(135deg, var(--lk-yellow), var(--lk-yellow2));
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(251,165,4,.35);
}
.lk-pn-icon i { font-size: 17px; color: #fff; }
.lk-pn-label {
    font-size: 10px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .8px;
    color: var(--lk-yellow2); margin-bottom: 3px;
}
.lk-pn-value { font-size: 15px; font-weight: 800; color: var(--lk-navy); }

/* Reason list */
.lk-reasons {
    border-left: 3px solid var(--lk-brand);
    padding-left: 20px;
    margin-bottom: 36px;
}
.lk-reasons-title {
    font-size: 11px; font-weight: 800;
    text-transform: uppercase; letter-spacing: .8px;
    color: var(--lk-brand); margin-bottom: 13px;
}
.lk-reason {
    display: flex; align-items: flex-start;
    gap: 10px; font-size: 14px;
    color: var(--lk-sub); font-weight: 500;
    margin-bottom: 10px;
    opacity: 0;
    animation: lkSlide .4s ease forwards;
}
.lk-reason:nth-child(2){ animation-delay: .3s; }
.lk-reason:nth-child(3){ animation-delay: .45s; }
.lk-reason:nth-child(4){ animation-delay: .6s; }
@keyframes lkSlide {
    from { opacity:0; transform:translateX(-12px); }
    to   { opacity:1; transform:translateX(0); }
}
.lk-reason-dot {
    width: 20px; height: 20px; border-radius: 50%;
    background: rgba(37,171,225,.10);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; margin-top: 1px;
}
.lk-reason-dot i { font-size: 10px; color: var(--lk-brand); }

/* Buttons */
.lk-btns { display: flex; gap: 14px; flex-wrap: wrap; }
.lk-btn-primary {
    display: inline-flex; align-items: center; gap: 9px;
    padding: 14px 30px;
    background: linear-gradient(135deg, var(--lk-brand) 0%, var(--lk-navy) 100%);
    color: #fff; text-decoration: none; border-radius: 14px;
    font-size: 15px; font-weight: 700;
    transition: all .25s;
    box-shadow: 0 8px 24px rgba(37,171,225,.32);
}
.lk-btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 32px rgba(37,171,225,.44);
    color: #fff; text-decoration: none;
}
.lk-btn-secondary {
    display: inline-flex; align-items: center; gap: 9px;
    padding: 14px 22px;
    background: var(--lk-white); color: var(--lk-navy);
    text-decoration: none; border-radius: 14px;
    font-size: 15px; font-weight: 700;
    border: 2px solid var(--lk-border);
    transition: all .22s;
    box-shadow: 0 2px 10px rgba(0,0,0,.06);
}
.lk-btn-secondary:hover {
    background: var(--lk-navy); color: #fff;
    border-color: var(--lk-navy); text-decoration: none;
    transform: translateY(-2px);
}

/* ════════════════════════════
   RIGHT — Illustration
════════════════════════════ */
.lk-right {
    flex: 0 0 auto;
    display: flex; flex-direction: column; align-items: center;
}
.lk-illus-wrap {
    display: flex; flex-direction: column;
    align-items: center; gap: 24px;
}

/* Illustration container */
.lk-illus {
    position: relative;
    width: 380px; height: 380px;
    display: flex; align-items: center; justify-content: center;
}

/* ── Spinning rings ── */
.lk-ring {
    position: absolute; border-radius: 50%; border-style: solid;
}
.lk-ring-1 {
    width: 360px; height: 360px; border-width: 2px;
    border-top-color:    rgba(37,171,225,.55);
    border-right-color:  rgba(37,171,225,.20);
    border-bottom-color: rgba(37,171,225,.10);
    border-left-color:   rgba(37,171,225,.30);
    animation: lkSpin1 14s linear infinite;
}
.lk-ring-2 {
    width: 276px; height: 276px; border-width: 2px;
    border-top-color:    rgba(251,165,4,.60);
    border-right-color:  rgba(251,165,4,.20);
    border-bottom-color: rgba(251,165,4,.10);
    border-left-color:   rgba(251,165,4,.35);
    animation: lkSpin2 10s linear infinite;
}
.lk-ring-3 {
    width: 200px; height: 200px; border-width: 2px;
    border-top-color:    rgba(14,79,114,.55);
    border-right-color:  rgba(14,79,114,.20);
    border-bottom-color: rgba(14,79,114,.10);
    border-left-color:   rgba(14,79,114,.30);
    animation: lkSpin1 7s linear infinite;
}
@keyframes lkSpin1 { to { transform: rotate(360deg); } }
@keyframes lkSpin2 { to { transform: rotate(-360deg); } }

/* ── Orbiting icon technique:
   The TRACK wrapper spins around the center.
   The ICON inside counter-rotates to stay upright.
   A plain glowing dot sits on the opposite side (also counter-rotated to stay).
── */

/* --- Ring 1 orbit --- */
.lk-orbit-1 {
    position: absolute;
    width: 360px; height: 360px;
    border-radius: 50%;
    animation: lkSpin1 14s linear infinite;
    pointer-events: none;
}
/* Icon at top of ring-1 */
.lk-orbit-1 .orb-icon {
    position: absolute;
    top: -19px; left: calc(50% - 19px);
    width: 38px; height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #fff, #ffe8e8);
    border: 2px solid rgba(239,68,68,.22);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 14px rgba(239,68,68,.22);
    /* counter-rotate so icon stays upright */
    animation: lkSpin2 14s linear infinite;
}
.lk-orbit-1 .orb-icon i { font-size: 17px; color: var(--lk-red); }
/* Opposite dot at bottom of ring-1 */
.lk-orbit-1 .orb-dot {
    position: absolute;
    bottom: -6px; left: calc(50% - 6px);
    width: 12px; height: 12px;
    border-radius: 50%;
    background: var(--lk-red);
    box-shadow: 0 0 10px rgba(239,68,68,.7);
    /* counter-rotate to keep dot at bottom */
    animation: lkSpin2 14s linear infinite;
}

/* --- Ring 2 orbit (counter-clockwise ring) --- */
.lk-orbit-2 {
    position: absolute;
    width: 276px; height: 276px;
    border-radius: 50%;
    animation: lkSpin2 10s linear infinite;
    pointer-events: none;
}
.lk-orbit-2 .orb-icon {
    position: absolute;
    top: -19px; left: calc(50% - 19px);
    width: 38px; height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #fff, #fff8e6);
    border: 2px solid rgba(251,165,4,.25);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 14px rgba(251,165,4,.20);
    /* counter-rotate: opposite of ring-2 spin */
    animation: lkSpin1 10s linear infinite;
}
.lk-orbit-2 .orb-icon i { font-size: 17px; color: var(--lk-yellow2); }
.lk-orbit-2 .orb-dot {
    position: absolute;
    bottom: -6px; left: calc(50% - 6px);
    width: 12px; height: 12px;
    border-radius: 50%;
    background: var(--lk-yellow);
    box-shadow: 0 0 10px rgba(251,165,4,.7);
    animation: lkSpin1 10s linear infinite;
}

/* --- Ring 3 orbit --- */
.lk-orbit-3 {
    position: absolute;
    width: 200px; height: 200px;
    border-radius: 50%;
    animation: lkSpin1 7s linear infinite;
    pointer-events: none;
}
.lk-orbit-3 .orb-icon {
    position: absolute;
    top: -19px; left: calc(50% - 19px);
    width: 38px; height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #fff, #e8f4fd);
    border: 2px solid rgba(37,171,225,.22);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 14px rgba(37,171,225,.18);
    animation: lkSpin2 7s linear infinite;
}
.lk-orbit-3 .orb-icon i { font-size: 17px; color: var(--lk-brand); }
.lk-orbit-3 .orb-dot {
    position: absolute;
    bottom: -6px; left: calc(50% - 6px);
    width: 12px; height: 12px;
    border-radius: 50%;
    background: var(--lk-brand);
    box-shadow: 0 0 10px rgba(37,171,225,.7);
    animation: lkSpin2 7s linear infinite;
}

/* ── Center lock (no X badge) ── */
.lk-lock-wrap {
    position: relative; z-index: 4;
    display: flex; flex-direction: column; align-items: center;
}
.lk-lock-circle {
    width: 140px; height: 140px; border-radius: 50%;
    background: linear-gradient(135deg, #fff 0%, #fffbf0 100%);
    box-shadow:
        0 24px 64px rgba(14,79,114,.16),
        0 0 0 14px rgba(251,165,4,.07),
        0 0 0 28px rgba(251,165,4,.04),
        inset 0 2px 0 rgba(255,255,255,.9);
    display: flex; align-items: center; justify-content: center;
    animation: lkFloat 4s ease-in-out infinite;
}
@keyframes lkFloat {
    0%,100% { transform: translateY(0); }
    50%     { transform: translateY(-12px); }
}
.lk-lock-circle i {
    font-size: 62px;
    background: linear-gradient(135deg, var(--lk-yellow) 0%, var(--lk-yellow2) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* ── 3 Status chips below illustration ── */
.lk-chips {
    display: flex; gap: 10px;
    flex-wrap: wrap; justify-content: center;
}
.lk-chip {
    display: flex; align-items: center; gap: 8px;
    background: var(--lk-white);
    border: 1.5px solid var(--lk-border);
    border-radius: 12px;
    padding: 10px 16px;
    font-size: 12px; font-weight: 700; color: var(--lk-navy);
    box-shadow: 0 2px 10px rgba(0,0,0,.06);
}
.lk-chip-icon {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.lk-chip-icon i { font-size: 14px; }
.lk-ci-red    { background: rgba(239,68,68,.10); }
.lk-ci-red i  { color: var(--lk-red); }
.lk-ci-yellow    { background: rgba(251,165,4,.12); }
.lk-ci-yellow i  { color: var(--lk-yellow2); }
.lk-ci-blue      { background: rgba(37,171,225,.10); }
.lk-ci-blue i    { color: var(--lk-brand); }
.lk-chip-label small {
    display: block; font-size: 10px; font-weight: 600;
    color: var(--lk-sub); text-transform: uppercase; letter-spacing: .5px;
}

/* ════════════════════════════
   DIVIDER + QUICK LINKS
════════════════════════════ */
.lk-divider {
    border: none; border-top: 1.5px solid var(--lk-border);
    margin: 56px 0 28px;
}
.lk-links-section { text-align: center; }
.lk-links-label {
    font-size: 11px; font-weight: 800;
    text-transform: uppercase; letter-spacing: .8px;
    color: var(--lk-sub); margin-bottom: 12px;
}
.lk-links-row {
    display: flex; align-items: center;
    justify-content: center; gap: 10px; flex-wrap: wrap;
}
.lk-link {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 20px;
    background: var(--lk-white);
    border: 1.5px solid var(--lk-border);
    border-radius: 50px;
    font-size: 13px; font-weight: 600; color: var(--lk-navy);
    text-decoration: none; transition: all .2s;
    box-shadow: 0 1px 4px rgba(0,0,0,.05);
}
.lk-link:hover {
    background: var(--lk-brand); color: #fff;
    border-color: var(--lk-brand); text-decoration: none;
    transform: translateY(-2px);
}
.lk-link i { font-size: 14px; }

/* Footer note */
.lk-foot {
    margin-top: 24px; text-align: center;
    font-size: 13px; color: var(--lk-sub);
}
.lk-foot a { color: var(--lk-brand); font-weight: 600; text-decoration: none; }
.lk-foot a:hover { text-decoration: underline; }

/* ════════════════════════════
   TABLET  768px – 1024px
   Keep side-by-side, scale down
════════════════════════════ */
@media (min-width: 641px) and (max-width: 1024px) {
    .lk-inner { gap: 36px; align-items: flex-start; }
    .lk-left  { max-width: 100%; }

    .lk-illus     { width: 300px; height: 300px; }
    .lk-ring-1    { width: 284px; height: 284px; }
    .lk-ring-2    { width: 216px; height: 216px; }
    .lk-ring-3    { width: 156px; height: 156px; }
    .lk-orbit-1   { width: 284px; height: 284px; }
    .lk-orbit-2   { width: 216px; height: 216px; }
    .lk-orbit-3   { width: 156px; height: 156px; }
    .lk-lock-circle { width: 110px; height: 110px; }
    .lk-lock-circle i { font-size: 50px; }

    .lk-heading { font-size: clamp(30px, 4vw, 46px); letter-spacing: -1.5px; }
    .lk-desc    { font-size: 15px; max-width: 100%; }

    .lk-chips { gap: 8px; }
    .lk-chip  { padding: 8px 12px; font-size: 11px; }
    .lk-chip-icon { width: 24px; height: 24px; border-radius: 6px; }
    .lk-chip-icon i { font-size: 12px; }

    .lk-btn-primary  { font-size: 14px; padding: 12px 22px; }
    .lk-btn-secondary{ font-size: 14px; padding: 12px 18px; }
}

/* ════════════════════════════
   MOBILE  ≤ 640px
   Order:
   1. Eyebrow + Heading
   2. Illustration + animation
   3. 3 status chips
   4. Description
   5. Page name card
   6. Reasons (Why am I seeing this?)
   7. Buttons
   8. Quick Links
   9. Footer note
════════════════════════════ */
@media (max-width: 640px) {
    .lk-page { padding: 40px 16px 56px; }

    /* Stack: illustration first (reverse order) */
    .lk-inner {
        flex-direction: column;
        align-items: center;
        gap: 0;
        text-align: center;
    }
    /* Heading/eyebrow block stays on top (order 1) */
    .lk-left  { order: 1; width: 100%; max-width: 100%; }
    /* Illustration block comes second (order 2) */
    .lk-right { order: 2; width: 100%; margin-top: 24px; }

    /* Hide desktop-only elements inside lk-left */
    .lk-left .lk-desc,
    .lk-left .lk-page-name-card,
    .lk-left .lk-reasons,
    .lk-left .lk-btns { display: none; }

    /* Heading size */
    .lk-heading { font-size: clamp(30px, 9vw, 40px); letter-spacing: -1px; margin-bottom: 14px; }
    .lk-eyebrow { margin-bottom: 14px; }

    /* Illustration */
    .lk-illus   { width: 270px; height: 270px; }
    .lk-ring-1  { width: 256px; height: 256px; }
    .lk-ring-2  { width: 194px; height: 194px; }
    .lk-ring-3  { width: 140px; height: 140px; }
    .lk-orbit-1 { width: 256px; height: 256px; }
    .lk-orbit-2 { width: 194px; height: 194px; }
    .lk-orbit-3 { width: 140px; height: 140px; }
    .lk-lock-circle { width: 96px; height: 96px; }
    .lk-lock-circle i { font-size: 42px; }

    /* chips */
    .lk-chips { flex-wrap: nowrap; gap: 6px; }
    .lk-chip  { padding: 7px 10px; font-size: 11px; border-radius: 10px; flex: 1; min-width: 0; }
    .lk-chip-icon { width: 22px; height: 22px; border-radius: 6px; }
    .lk-chip-icon i { font-size: 11px; }

    /* Show mobile content block */
    .lk-mobile-content { display: flex !important; }

    /* Quick links smaller */
    .lk-link { padding: 8px 14px; font-size: 12px; }
}

/* ── Mobile-only content block ──
   Hidden on desktop/tablet, shown below illustration on mobile */
.lk-mobile-content {
    display: none;
    flex-direction: column;
    align-items: stretch;
    gap: 20px;
    width: 100%;
    max-width: 480px;
    margin: 22px auto 0;
    text-align: left;
}
/* desc inside mobile block */
.lk-mobile-content .mob-desc {
    font-size: 15px; color: var(--lk-sub);
    line-height: 1.72;
}
.lk-mobile-content .mob-desc strong { color: var(--lk-navy); }
/* page name card inside mobile block */
.lk-mobile-content .lk-page-name-card { width: 100%; margin-bottom: 0; }
/* reasons inside mobile block */
.lk-mobile-content .lk-reasons {
    border-left: 3px solid var(--lk-brand);
    padding-left: 16px; margin-bottom: 0;
}
/* buttons inside mobile block */
.lk-mobile-content .mob-btns {
    display: flex; flex-direction: column; gap: 12px;
}
.lk-mobile-content .mob-btns .lk-btn-primary,
.lk-mobile-content .mob-btns .lk-btn-secondary {
    width: 100%; justify-content: center;
    font-size: 14px; padding: 13px 20px;
}
</style>

<!-- ════════ PAGE ════════ -->
<div class="lk-page">
<div class="lk-container">

    <div class="lk-inner">

        <!-- ══ LEFT ══ -->
        <div class="lk-left">

            <div class="lk-eyebrow">
                <i class="bi bi-shield-lock-fill"></i>
                Access Restricted
            </div>

            <h1 class="lk-heading">
                Premium<br>
                <span class="lk-hl">Tools</span>
            </h1>

            <!-- Desktop/Tablet: visible -->
            <p class="lk-desc">
                Sorry, you don't have permission to access this tool.
                This content is available only to users with the required access level.
                Please contact your tools provider or ask your administrator to grant you access.
            </p>

            <div class="lk-page-name-card">
                <div class="lk-pn-icon"><i class="bi bi-lock-fill"></i></div>
                <div>
                    <div class="lk-pn-label">Restricted Page</div>
                    <div class="lk-pn-value"><?= htmlspecialchars($lockedTitle) ?></div>
                </div>
            </div>

            <div class="lk-reasons">
                <div class="lk-reasons-title">Why am I seeing this?</div>
                <div class="lk-reason">
                    <div class="lk-reason-dot"><i class="bi bi-info-lg"></i></div>
                    This tool is restricted to selected users or subscription plans only.
                </div>
                <div class="lk-reason">
                    <div class="lk-reason-dot"><i class="bi bi-info-lg"></i></div>
                    Your account has not been granted access to this tool yet.
                </div>
                <div class="lk-reason">
                    <div class="lk-reason-dot"><i class="bi bi-info-lg"></i></div>
                    Contact your tools provider to upgrade or request access.
                </div>
            </div>

            <div class="lk-btns">
                <a href="/" class="lk-btn-primary">
                    <i class="bi bi-house-fill"></i> Go to Homepage
                </a>
                <a href="/contact" class="lk-btn-secondary">
                    <i class="bi bi-envelope-fill"></i> Contact Us — Tools Provider
                </a>
            </div>

        </div><!-- /lk-left -->

        <!-- ══ RIGHT ══ -->
        <div class="lk-right">
        <div class="lk-illus-wrap">

            <!-- Illustration -->
            <div class="lk-illus">

                <!-- Spinning rings (border only) -->
                <div class="lk-ring lk-ring-1"></div>
                <div class="lk-ring lk-ring-2"></div>
                <div class="lk-ring lk-ring-3"></div>

                <!-- Ring 1 orbit: icon (top) stays upright + dot (bottom) -->
                <div class="lk-orbit-1">
                    <div class="orb-icon"><i class="bi bi-x-circle-fill"></i></div>
                    <div class="orb-dot"></div>
                </div>

                <!-- Ring 2 orbit: icon (top) stays upright + dot (bottom) -->
                <div class="lk-orbit-2">
                    <div class="orb-icon"><i class="bi bi-shield-exclamation"></i></div>
                    <div class="orb-dot"></div>
                </div>

                <!-- Ring 3 orbit: icon (top) stays upright + dot (bottom) -->
                <div class="lk-orbit-3">
                    <div class="orb-icon"><i class="bi bi-key-fill"></i></div>
                    <div class="orb-dot"></div>
                </div>

                <!-- Center lock — NO X badge -->
                <div class="lk-lock-wrap">
                    <div class="lk-lock-circle">
                        <i class="bi bi-lock-fill"></i>
                    </div>
                </div>

            </div><!-- /lk-illus -->

            <!-- 3 Status chips below illustration -->
            <div class="lk-chips">
                <div class="lk-chip">
                    <div class="lk-chip-icon lk-ci-red"><i class="bi bi-x-circle-fill"></i></div>
                    <div class="lk-chip-label">
                        <small>Status</small>
                        Access Denied
                    </div>
                </div>
                <div class="lk-chip">
                    <div class="lk-chip-icon lk-ci-yellow"><i class="bi bi-shield-exclamation"></i></div>
                    <div class="lk-chip-label">
                        <small>Required</small>
                        Permission
                    </div>
                </div>
                <div class="lk-chip">
                    <div class="lk-chip-icon lk-ci-blue"><i class="bi bi-key-fill"></i></div>
                    <div class="lk-chip-label">
                        <small>Action</small>
                        Request Access
                    </div>
                </div>
            </div>

        </div><!-- /lk-illus-wrap -->
        </div><!-- /lk-right -->

    </div><!-- /lk-inner -->

    <!-- ══ MOBILE-ONLY content block ══
         Order on mobile: desc → page name card → reasons → buttons -->
    <div class="lk-mobile-content">

        <p class="mob-desc">
            Sorry, you don't have permission to access this tool.
            This content is available only to users with the required access level.
            Please contact your tools provider or ask your administrator to grant you access.
        </p>

        <div class="lk-page-name-card">
            <div class="lk-pn-icon"><i class="bi bi-lock-fill"></i></div>
            <div>
                <div class="lk-pn-label">Restricted Page</div>
                <div class="lk-pn-value"><?= htmlspecialchars($lockedTitle) ?></div>
            </div>
        </div>

        <div class="lk-reasons">
            <div class="lk-reasons-title">Why am I seeing this?</div>
            <div class="lk-reason">
                <div class="lk-reason-dot"><i class="bi bi-info-lg"></i></div>
                This tool is restricted to selected users or plans only.
            </div>
            <div class="lk-reason">
                <div class="lk-reason-dot"><i class="bi bi-info-lg"></i></div>
                Your account has not been granted access to this tool yet.
            </div>
            <div class="lk-reason">
                <div class="lk-reason-dot"><i class="bi bi-info-lg"></i></div>
                Contact your tools provider to upgrade or request access.
            </div>
        </div>

        <div class="mob-btns">
            <a href="/" class="lk-btn-primary">
                <i class="bi bi-house-fill"></i> Go to Homepage
            </a>
            <a href="/contact" class="lk-btn-secondary">
                <i class="bi bi-envelope-fill"></i> Contact Us — Tools Provider
            </a>
        </div>

    </div><!-- /lk-mobile-content -->

    <!-- ══ DIVIDER + QUICK LINKS ══ -->
    <hr class="lk-divider">

    <div class="lk-links-section">
        <div class="lk-links-label">Quick Links</div>
        <div class="lk-links-row">
            <a href="/"                class="lk-link"><i class="bi bi-house"></i> Home</a>
            <a href="/about"           class="lk-link"><i class="bi bi-info-circle"></i> About</a>
            <a href="/contact"         class="lk-link"><i class="bi bi-envelope"></i> Contact</a>
            <a href="/admin/dashboard" class="lk-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
        </div>
    </div>

    <div class="lk-foot">
        <?php if ($lockedUserName): ?>
            Logged in as <strong><?= htmlspecialchars($lockedUserName) ?></strong>
            &mdash;
            <a href="/admin/profile">My Profile</a> &nbsp;|&nbsp;
            <a href="/admin/logout">Logout</a>
        <?php else: ?>
            <a href="/admin/login">Login</a> to access more tools
        <?php endif; ?>
    </div>

</div><!-- /lk-container -->
</div><!-- /lk-page -->

<?php include __DIR__ . '/footer.php'; ?>