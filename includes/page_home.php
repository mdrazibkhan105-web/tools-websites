<?php
// ===== DYNAMIC SEO FROM ADMIN SETTINGS =====
$_homeMetaTitle = getSetting('home_meta_title', '');
$_homeMetaDesc  = getSetting('home_meta_description', '');

$pageTitle = !empty($_homeMetaTitle)
    ? htmlspecialchars($_homeMetaTitle)
    : getSetting('site_name', 'Tools') . ' - AI Tools Platform';

$pageDesc = !empty($_homeMetaDesc)
    ? htmlspecialchars($_homeMetaDesc)
    : getSetting('site_tagline', '');

include __DIR__ . '/header.php';

$db    = getDB();

// Hero section from hero_section table
$hero  = $db->query("SELECT * FROM hero_section WHERE is_active=1 LIMIT 1")->fetch_assoc();

// Tool cards — auto-add tool_type column if it does not exist (safe migration)
$colCheck = $db->query("SHOW COLUMNS FROM tool_cards LIKE 'tool_type'");
if ($colCheck && $colCheck->num_rows === 0) {
    $db->query("ALTER TABLE tool_cards ADD COLUMN tool_type VARCHAR(20) NOT NULL DEFAULT 'free'");
}
$cards = $db->query("SELECT * FROM tool_cards WHERE is_active=1 ORDER BY sort_order ASC")->fetch_all(MYSQLI_ASSOC);
// Ensure tool_type key exists in every row (safe fallback)
foreach ($cards as &$card) {
    if (!isset($card['tool_type'])) $card['tool_type'] = 'free';
}
unset($card);

// FAQs
$faqs  = $db->query("SELECT * FROM faqs WHERE is_active=1 ORDER BY sort_order ASC")->fetch_all(MYSQLI_ASSOC);

// ===== DYNAMIC SETTINGS from site_settings =====

// Hero subtitles (above and below main title)
$heroSubtitleTop    = getSetting('hero_subtitle_top',    'Powered by Artificial Intelligence');
$heroSubtitleBottom = getSetting('hero_subtitle_bottom', 'One Platform, Unlimited Possibilities');

// Hero stats — keys match what content_management.php saves
$stat1Num   = getSetting('hero_tools_count', '50+');
$stat1Label = getSetting('hero_tools_label', 'AI Tools');
$stat2Num   = getSetting('hero_users_count', '10K+');
$stat2Label = getSetting('hero_users_label', 'Users');
$stat3Num   = getSetting('hero_uptime_count', '99.9%');
$stat3Label = getSetting('hero_uptime_label', 'Uptime');

// Parse numeric part and suffix from a combined value e.g. "50+", "10K+", "99.9%"
function hpParseStat($val) {
    preg_match('/[\d.]+/', $val, $m);
    $num    = isset($m[0]) ? floatval($m[0]) : 0;
    $suffix = preg_replace('/[\d.]+/', '', $val);
    return ['num' => $num, 'suffix' => $suffix];
}
$p1 = hpParseStat($stat1Num);
$p2 = hpParseStat($stat2Num);
$p3 = hpParseStat($stat3Num);

// Button 1 — color, size, text, url
$btn1Text  = getSetting('hero_btn1_text',  'Explore Tools');
$btn1Url   = getSetting('hero_btn1_url',   '#tools');
$btn1Color = getSetting('hero_btn1_color', '#FBA504');
$btn1Size  = getSetting('hero_btn1_size',  'md');

// Button 2 — color, size, text, url
$btn2Text  = getSetting('hero_btn2_text',  'Learn More');
$btn2Url   = getSetting('hero_btn2_url',   '#about');
$btn2Color = getSetting('hero_btn2_color', 'rgba(255,255,255,0.09)');
$btn2Size  = getSetting('hero_btn2_size',  'md');

// Button size padding/font map
$btnSizeMap = [
    'sm' => ['padding' => '10px 22px', 'font' => '13px', 'radius' => '10px'],
    'md' => ['padding' => '14px 32px', 'font' => '15px', 'radius' => '12px'],
    'lg' => ['padding' => '18px 42px', 'font' => '17px', 'radius' => '14px'],
];
$b1s = $btnSizeMap[$btn1Size] ?? $btnSizeMap['md'];
$b2s = $btnSizeMap[$btn2Size] ?? $btnSizeMap['md'];

// Tools section
$toolsTitle = getSetting('tools_section_title', 'Powerful AI Tools for Freelancers');
$toolsDesc  = getSetting('tools_section_desc',  'Everything you need to supercharge your freelance workflow');

// FAQ section — title + desc + button fully dynamic
$faqTitle   = getSetting('faq_section_title', 'Frequently Asked Questions');
$faqDesc    = getSetting('faq_section_desc',  'Find quick answers to the most common questions about our platform, tools, and features.');
$faqBtnText = getSetting('faq_btn_text',      'Still have questions?');
$faqBtnLink = getSetting('faq_btn_link',      '/contact');
?>

<style>
/* ============================================================
   HOME PAGE — Full Styles
   Container: 1200px | Responsive: Desktop / Tablet / Mobile
   ============================================================ */
:root {
    --hp-brand:      #25ABE1;
    --hp-dark:       #0e4f72;
    --hp-accent:     #FBA504;
    --hp-white:      #ffffff;
    --hp-bg:         #f4f8fb;
    --hp-text:       #1a1a2e;
    --hp-muted:      #6c757d;
    --hp-border:     #e4eaf0;
    --hp-radius:     16px;
    --hp-shadow:     0 4px 24px rgba(14,79,114,0.08);
    --hp-transition: all 0.3s ease;
}

.hp-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ============================================================
   HERO SECTION
   ============================================================ */
.hp-hero {
    background: linear-gradient(135deg, #08283e 0%, #0e4f72 45%, #175f87 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 90px 0 70px;
}
.hp-hero::before {
    content: '';
    position: absolute; top: -150px; right: -100px;
    width: 550px; height: 550px;
    background: radial-gradient(circle, rgba(37,171,225,0.13) 0%, transparent 68%);
    border-radius: 50%;
    animation: hpBlobA 9s ease-in-out infinite;
    pointer-events: none;
}
.hp-hero::after {
    content: '';
    position: absolute; bottom: -120px; left: -80px;
    width: 450px; height: 450px;
    background: radial-gradient(circle, rgba(251,165,4,0.09) 0%, transparent 68%);
    border-radius: 50%;
    animation: hpBlobA 11s ease-in-out infinite reverse;
    pointer-events: none;
}
@keyframes hpBlobA {
    0%, 100% { transform: scale(1) translate(0,0); }
    50%       { transform: scale(1.18) translate(24px,-18px); }
}

.hp-hero-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 64px;
    align-items: center;
    position: relative;
    z-index: 2;
}

/* ===== LEFT COLUMN ===== */
.hp-hero-left { display: flex; flex-direction: column; }

/* Top subtitle badge */
.hp-hero-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(37,171,225,0.15);
    border: 1px solid rgba(37,171,225,0.32);
    color: #7dd8f5; font-size: 12px; font-weight: 800;
    padding: 7px 18px; border-radius: 50px;
    margin-bottom: 24px; width: fit-content;
    letter-spacing: 0.8px; text-transform: uppercase;
}
.hp-hero-badge i { color: var(--hp-accent); font-size: 14px; }

/* Main Title */
.hp-hero-title {
    font-size: clamp(30px, 4.2vw, 52px);
    font-weight: 900; color: #fff;
    line-height: 1.1; letter-spacing: -1px;
    margin-bottom: 18px;
}
.hp-hero-title .hp-accent-word {
    background: linear-gradient(135deg, var(--hp-accent) 0%, #ffcc55 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Bottom subtitle (below main title) */
.hp-hero-subtitle {
    font-size: clamp(14px, 1.6vw, 17px);
    color: rgba(255,255,255,0.65);
    font-weight: 600; margin-bottom: 14px;
    letter-spacing: 0.2px;
}

/* Description paragraph */
.hp-hero-desc {
    font-size: 15px; color: rgba(255,255,255,0.58);
    line-height: 1.85; margin-bottom: 34px; max-width: 480px;
}

/* Buttons */
.hp-hero-btns { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 46px; }

.hp-btn-primary {
    display: inline-flex; align-items: center; gap: 8px;
    color: #fff; font-weight: 700;
    text-decoration: none; transition: var(--hp-transition);
    white-space: nowrap;
}
.hp-btn-primary:hover {
    transform: translateY(-3px);
    filter: brightness(1.12);
    color: #fff;
}
.hp-btn-outline {
    display: inline-flex; align-items: center; gap: 8px;
    border: 1.5px solid rgba(255,255,255,0.28);
    color: #fff; font-weight: 600;
    text-decoration: none; transition: var(--hp-transition);
    white-space: nowrap;
}
.hp-btn-outline:hover {
    background: rgba(255,255,255,0.17) !important;
    border-color: rgba(255,255,255,0.52);
    transform: translateY(-3px); color: #fff;
}

/* Stats */
.hp-hero-stats {
    display: flex; gap: 36px; flex-wrap: wrap;
    padding-top: 34px;
    border-top: 1px solid rgba(255,255,255,0.1);
}
.hp-stat { display: flex; flex-direction: column; }
.hp-stat-num {
    font-size: clamp(22px, 2.8vw, 32px);
    font-weight: 900; color: #fff;
    line-height: 1; letter-spacing: -0.5px;
}
.hp-stat-label {
    font-size: 11px; color: rgba(255,255,255,0.5);
    font-weight: 700; margin-top: 5px;
    text-transform: uppercase; letter-spacing: 0.8px;
}

/* ===== RIGHT COLUMN — Orbit Visual ===== */
.hp-hero-right {
    display: flex; align-items: center; justify-content: center;
    position: relative;
}
.hp-visual-wrap {
    position: relative;
    width: 400px; height: 400px;
    display: flex; align-items: center; justify-content: center;
}

/* Glow behind gem */
.hp-glow-ring {
    position: absolute;
    width: 240px; height: 240px; border-radius: 50%;
    background: radial-gradient(circle, rgba(37,171,225,0.14) 0%, transparent 70%);
    animation: hpGlowPulse 3.5s ease-in-out infinite;
    z-index: 1;
}
@keyframes hpGlowPulse {
    0%, 100% { transform: scale(1); opacity: 0.7; }
    50%       { transform: scale(1.2); opacity: 1; }
}

/* Dashed orbit rings (decorative) */
.hp-orbit-ring {
    position: absolute; border-radius: 50%;
    border: 1.5px dashed rgba(37,171,225,0.18);
    pointer-events: none;
}
.hp-orbit-ring-1 { width: 340px; height: 340px; }
.hp-orbit-ring-2 { width: 260px; height: 260px; border-color: rgba(251,165,4,0.14); }

/* 360 Orbit track */
.hp-orbit-track {
    position: absolute;
    width: 340px; height: 340px;
    border-radius: 50%;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    animation: hpOrbitSpin 18s linear infinite;
    z-index: 4;
}
@keyframes hpOrbitSpin {
    0%   { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}

.hp-orbit-icon {
    position: absolute;
    width: 52px; height: 52px;
    background: rgba(255,255,255,0.08);
    border: 1.5px solid rgba(255,255,255,0.18);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
    backdrop-filter: blur(10px);
    animation: hpIconCounterSpin 18s linear infinite;
    transition: background 0.3s, border-color 0.3s;
    cursor: default;
}
@keyframes hpIconCounterSpin {
    0%   { transform: rotate(0deg); }
    100% { transform: rotate(-360deg); }
}
.hp-orbit-icon:hover { background: rgba(255,255,255,0.2); border-color: rgba(255,255,255,0.4); }

/* Icon positions on the 340px orbit circle */
.hp-orbit-icon:nth-child(1) { top: calc(50% - 196px); left: calc(50% - 26px); }
.hp-orbit-icon:nth-child(2) { top: calc(50% - 111px); left: calc(50% + 121px); }
.hp-orbit-icon:nth-child(3) { top: calc(50% + 59px);  left: calc(50% + 121px); }
.hp-orbit-icon:nth-child(4) { top: calc(50% + 144px); left: calc(50% - 26px); }
.hp-orbit-icon:nth-child(5) { top: calc(50% + 59px);  left: calc(50% - 173px); }
.hp-orbit-icon:nth-child(6) { top: calc(50% - 111px); left: calc(50% - 173px); }

.hp-orbit-icon:nth-child(1) { color: var(--hp-accent); }
.hp-orbit-icon:nth-child(2) { color: #f7768e; }
.hp-orbit-icon:nth-child(3) { color: #7dd8f5; }
.hp-orbit-icon:nth-child(4) { color: #9ece6a; }
.hp-orbit-icon:nth-child(5) { color: var(--hp-brand); }
.hp-orbit-icon:nth-child(6) { color: #bb9af7; }

.hp-orbit-icon[data-label]::after {
    content: attr(data-label);
    position: absolute; bottom: -28px; left: 50%;
    transform: translateX(-50%);
    background: rgba(10,20,40,0.85);
    color: #fff; font-size: 10px; font-weight: 700;
    padding: 3px 8px; border-radius: 6px;
    white-space: nowrap; pointer-events: none;
    opacity: 0; transition: opacity 0.2s;
}
.hp-orbit-icon:hover[data-label]::after { opacity: 1; }

/* Central gem */
.hp-gem-center {
    position: relative; z-index: 3;
    filter: drop-shadow(0 0 36px rgba(211,164,16,0.3));
    animation: hpGemFloat 6.5s ease-in-out infinite;
}
.hp-gem-center svg { width: 200px; height: 200px; }
@keyframes hpGemFloat {
    0%, 100% { transform: translateY(0px); }
    50%       { transform: translateY(-16px); }
}

/* ============================================================
   TOOLS SECTION
   ============================================================ */
.hp-tools { padding: 90px 0; background: var(--hp-bg); }
.hp-section-header { text-align: center; margin-bottom: 52px; }
.hp-section-badge {
    display: inline-block;
    background: rgba(37,171,225,0.1); color: var(--hp-brand);
    font-size: 11px; font-weight: 800;
    padding: 6px 18px; border-radius: 50px;
    border: 1px solid rgba(37,171,225,0.22);
    letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 14px;
}
.hp-section-title {
    font-size: clamp(24px, 3.2vw, 36px);
    font-weight: 900; color: var(--hp-text);
    letter-spacing: -0.5px; margin-bottom: 12px;
}
.hp-section-desc {
    font-size: 16px; color: var(--hp-muted);
    max-width: 540px; margin: 0 auto; line-height: 1.7;
}
.hp-tools-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
}
.hp-tool-card {
    background: var(--hp-white); border-radius: 18px;
    border: 1px solid var(--hp-border); overflow: hidden;
    display: flex; flex-direction: column;
    transition: var(--hp-transition);
    box-shadow: 0 2px 16px rgba(14,79,114,0.06);
    position: relative; /* needed for lock icon positioning */
}
.hp-tool-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(14,79,114,0.14);
    border-color: rgba(37,171,225,0.25);
}
/* Premium lock icon — top-right corner of tool card */
.hp-premium-lock {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    box-shadow: 0 2px 10px rgba(245,158,11,.45);
    z-index: 2;
    transition: transform 0.2s, box-shadow 0.2s;
}
.hp-tool-card:hover .hp-premium-lock {
    transform: scale(1.1);
    box-shadow: 0 4px 16px rgba(245,158,11,.55);
}
.hp-tool-icon-area {
    padding: 32px 24px 24px;
    display: flex; align-items: center; justify-content: center;
    background: var(--card-bg, #e8f6fd); min-height: 110px;
    transition: var(--hp-transition);
}
.hp-tool-icon-area i {
    font-size: 38px; color: var(--card-color, #25ABE1);
    transition: var(--hp-transition);
}
.hp-tool-card:hover .hp-tool-icon-area i { transform: scale(1.15) rotate(-5deg); }
.hp-tool-card-body { padding: 20px 20px 12px; flex: 1; }
.hp-tool-card-body h3 {
    font-size: 16px; font-weight: 800; color: var(--hp-text);
    margin-bottom: 8px; line-height: 1.3;
}
.hp-tool-card-body p { font-size: 13px; color: var(--hp-muted); line-height: 1.65; margin: 0; }
.hp-tool-btn {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    margin: 0; padding: 14px 16px;
    background: var(--card-color, #25ABE1); color: #fff;
    font-size: 14px; font-weight: 700;
    text-decoration: none; transition: var(--hp-transition);
    border-top: none;
    /* Rounded bottom corners only — matches card border-radius */
    border-radius: 0 0 18px 18px;
}
.hp-tool-btn:hover {
    background: var(--card-color-dark, #1a8fbf);
    color: #fff;
    filter: brightness(0.88);
}
.hp-tools-empty {
    grid-column: 1 / -1; text-align: center;
    padding: 60px 24px; color: var(--hp-muted); font-size: 15px;
}

/* ============================================================
   FAQ SECTION
   ============================================================ */
.hp-faq { padding: 90px 0; background: var(--hp-white); }
.hp-faq-grid {
    display: grid;
    grid-template-columns: 1fr 1.8fr;
    gap: 60px; align-items: start;
}
.hp-faq-left h2 {
    font-size: clamp(24px, 2.8vw, 34px);
    font-weight: 900; color: var(--hp-text);
    line-height: 1.2; margin-bottom: 16px; letter-spacing: -0.5px;
}
.hp-faq-left p {
    font-size: 15px; color: var(--hp-muted);
    line-height: 1.75; margin-bottom: 28px;
}
.hp-faq-cta {
    display: inline-flex; align-items: center; gap: 9px;
    background: linear-gradient(135deg, var(--hp-brand), #1d95ca);
    color: #fff; font-size: 14px; font-weight: 700;
    padding: 12px 22px; border-radius: 10px;
    text-decoration: none; transition: var(--hp-transition);
    box-shadow: 0 4px 16px rgba(37,171,225,0.3);
}
.hp-faq-cta:hover { transform: translateY(-3px); color: #fff; }
.hp-faq-list { display: flex; flex-direction: column; gap: 12px; }
.hp-faq-item {
    background: var(--hp-white); border: 1.5px solid var(--hp-border);
    border-radius: 14px; overflow: hidden; transition: var(--hp-transition);
}
.hp-faq-item.hp-open { border-color: var(--hp-brand); box-shadow: 0 4px 20px rgba(37,171,225,0.1); }
.hp-faq-q {
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 22px; cursor: pointer; gap: 16px;
    user-select: none; transition: background 0.2s;
}
.hp-faq-q:hover { background: #f7fbfe; }
.hp-faq-item.hp-open .hp-faq-q { background: #eef7ff; }
.hp-faq-q-text { font-size: 15px; font-weight: 700; color: var(--hp-text); flex: 1; line-height: 1.4; }
.hp-faq-item.hp-open .hp-faq-q-text { color: var(--hp-dark); }
.hp-faq-icon-btn {
    width: 30px; height: 30px; background: var(--hp-bg); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; color: var(--hp-muted);
    transition: var(--hp-transition); flex-shrink: 0;
}
.hp-faq-item.hp-open .hp-faq-icon-btn { background: var(--hp-brand); color: #fff; transform: rotate(180deg); }
.hp-faq-ans {
    display: none; padding: 0 22px 20px;
    font-size: 14px; color: var(--hp-muted);
    line-height: 1.85; border-top: 1px solid var(--hp-border);
}
.hp-faq-item.hp-open .hp-faq-ans { display: block; }

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width: 1024px) {
    .hp-hero-grid { grid-template-columns: 1fr; gap: 50px; text-align: center; }
    .hp-hero-right { order: -1; }
    .hp-hero-badge  { margin: 0 auto 24px; }
    .hp-hero-desc   { max-width: 100%; }
    .hp-hero-btns   { justify-content: center; }
    .hp-hero-stats  { justify-content: center; }
    .hp-hero-subtitle { text-align: center; }

    .hp-visual-wrap  { width: 320px; height: 320px; }
    .hp-orbit-ring-1 { width: 280px; height: 280px; }
    .hp-orbit-ring-2 { width: 210px; height: 210px; }
    .hp-orbit-track  { width: 280px; height: 280px; }
    .hp-gem-center svg { width: 160px; height: 160px; }
    .hp-glow-ring    { width: 190px; height: 190px; }

    .hp-orbit-icon:nth-child(1) { top: calc(50% - 166px); left: calc(50% - 26px); }
    .hp-orbit-icon:nth-child(2) { top: calc(50% - 96px);  left: calc(50% + 95px); }
    .hp-orbit-icon:nth-child(3) { top: calc(50% + 44px);  left: calc(50% + 95px); }
    .hp-orbit-icon:nth-child(4) { top: calc(50% + 114px); left: calc(50% - 26px); }
    .hp-orbit-icon:nth-child(5) { top: calc(50% + 44px);  left: calc(50% - 147px); }
    .hp-orbit-icon:nth-child(6) { top: calc(50% - 96px);  left: calc(50% - 147px); }

    .hp-tools-grid { grid-template-columns: repeat(2, 1fr); }
    .hp-faq-grid { grid-template-columns: 1fr; gap: 36px; }
    .hp-faq-left { text-align: center; }
    .hp-faq-cta  { margin: 0 auto; display: inline-flex; }
}
@media (max-width: 768px) {
    .hp-hero { padding: 70px 0 50px; min-height: auto; }
    .hp-visual-wrap  { width: 260px; height: 260px; }
    .hp-orbit-ring-1 { width: 230px; height: 230px; }
    .hp-orbit-ring-2 { width: 170px; height: 170px; }
    .hp-orbit-track  { width: 230px; height: 230px; }
    .hp-gem-center svg { width: 130px; height: 130px; }
    .hp-glow-ring { width: 160px; height: 160px; }
    .hp-orbit-icon { width: 40px; height: 40px; font-size: 16px; border-radius: 10px; }

    .hp-orbit-icon:nth-child(1) { top: calc(50% - 135px); left: calc(50% - 20px); }
    .hp-orbit-icon:nth-child(2) { top: calc(50% - 77px);  left: calc(50% + 78px); }
    .hp-orbit-icon:nth-child(3) { top: calc(50% + 37px);  left: calc(50% + 78px); }
    .hp-orbit-icon:nth-child(4) { top: calc(50% + 95px);  left: calc(50% - 20px); }
    .hp-orbit-icon:nth-child(5) { top: calc(50% + 37px);  left: calc(50% - 118px); }
    .hp-orbit-icon:nth-child(6) { top: calc(50% - 77px);  left: calc(50% - 118px); }

    .hp-hero-stats { gap: 20px; }
    .hp-tools { padding: 60px 0; }
    .hp-faq   { padding: 60px 0; }
}
@media (max-width: 480px) {
    .hp-container { padding: 0 16px; }
    .hp-hero-title { font-size: 28px; }
    .hp-hero-btns { flex-direction: column; align-items: center; }
    .hp-btn-primary, .hp-btn-outline { width: 100%; justify-content: center; }
    .hp-hero-stats { gap: 14px; justify-content: center; }
    .hp-stat { align-items: center; }
    .hp-tools-grid { grid-template-columns: 1fr; }
    .hp-faq-q { padding: 14px 16px; }
    .hp-faq-ans { padding: 0 16px 16px; }
}
</style>


<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section class="hp-hero" id="hero">
    <div class="hp-container">
        <div class="hp-hero-grid">

            <!-- LEFT: Text Content -->
            <div class="hp-hero-left">

                <!-- TOP SUBTITLE BADGE — dynamic: hero_subtitle_top -->
                <div class="hp-hero-badge">
                    <i class="bi bi-stars"></i>
                    <?= htmlspecialchars($heroSubtitleTop) ?>
                </div>

                <!-- MAIN TITLE — from hero_section table -->
                <h1 class="hp-hero-title">
                    <?php
                    $rawTitle = $hero['title'] ?? 'AI Tools Platform';
                    $words    = explode(' ', trim($rawTitle));
                    $last     = array_pop($words);
                    if (!empty($words)) {
                        echo htmlspecialchars(implode(' ', $words));
                        echo ' <span class="hp-accent-word">' . htmlspecialchars($last) . '</span>';
                    } else {
                        echo '<span class="hp-accent-word">' . htmlspecialchars($last) . '</span>';
                    }
                    ?>
                </h1>

                <!-- BOTTOM SUBTITLE — dynamic: hero_subtitle_bottom -->
                <?php if (!empty($heroSubtitleBottom)): ?>
                <p class="hp-hero-subtitle">
                    <?= htmlspecialchars($heroSubtitleBottom) ?>
                </p>
                <?php endif; ?>

                <!-- DESCRIPTION — from hero_section table -->
                <p class="hp-hero-desc">
                    <?= htmlspecialchars($hero['description'] ?? 'Access powerful AI-driven tools for image editing, content creation, SEO, and much more.') ?>
                </p>

                <!-- BUTTONS — color & size fully dynamic from site_settings -->
                <div class="hp-hero-btns">
                    <a href="<?= htmlspecialchars($btn1Url) ?>"
                       class="hp-btn-primary"
                       style="background:<?= htmlspecialchars($btn1Color) ?>;
                              padding:<?= $b1s['padding'] ?>;
                              font-size:<?= $b1s['font'] ?>;
                              border-radius:<?= $b1s['radius'] ?>;
                              box-shadow:0 6px 22px <?= htmlspecialchars($btn1Color) ?>55;">
                        <i class="bi bi-lightning-fill"></i>
                        <?= htmlspecialchars($btn1Text) ?>
                    </a>
                    <a href="<?= htmlspecialchars($btn2Url) ?>"
                       class="hp-btn-outline"
                       style="background:<?= htmlspecialchars($btn2Color) ?>;
                              padding:<?= $b2s['padding'] ?>;
                              font-size:<?= $b2s['font'] ?>;
                              border-radius:<?= $b2s['radius'] ?>;">
                        <i class="bi bi-info-circle"></i>
                        <?= htmlspecialchars($btn2Text) ?>
                    </a>
                </div>

                <!-- STATS — fully dynamic (hero_tools_count, hero_users_count, hero_uptime_count) -->
                <div class="hp-hero-stats">
                    <div class="hp-stat">
                        <span class="hp-stat-num"
                              data-target="<?= $p1['num'] ?>"
                              data-suffix="<?= htmlspecialchars($p1['suffix']) ?>">
                            0<?= htmlspecialchars($p1['suffix']) ?>
                        </span>
                        <span class="hp-stat-label"><?= htmlspecialchars($stat1Label) ?></span>
                    </div>
                    <div class="hp-stat">
                        <span class="hp-stat-num"
                              data-target="<?= $p2['num'] ?>"
                              data-suffix="<?= htmlspecialchars($p2['suffix']) ?>">
                            0<?= htmlspecialchars($p2['suffix']) ?>
                        </span>
                        <span class="hp-stat-label"><?= htmlspecialchars($stat2Label) ?></span>
                    </div>
                    <div class="hp-stat">
                        <span class="hp-stat-num"
                              data-target="<?= $p3['num'] ?>"
                              data-suffix="<?= htmlspecialchars($p3['suffix']) ?>">
                            0<?= htmlspecialchars($p3['suffix']) ?>
                        </span>
                        <span class="hp-stat-label"><?= htmlspecialchars($stat3Label) ?></span>
                    </div>
                </div>

            </div>
            <!-- End left -->

            <!-- ============================================================
                 RIGHT: AI Visual — ORIGINAL CODE-ONLY ANIMATED GEM
                 (Not an image — pure CSS + SVG coding)
                 ============================================================ -->
            <div class="hp-hero-right">
                <div class="hp-visual-wrap">

                    <!-- Decorative orbit rings -->
                    <div class="hp-orbit-ring hp-orbit-ring-1"></div>
                    <div class="hp-orbit-ring hp-orbit-ring-2"></div>

                    <!-- Glow pulse behind gem -->
                    <div class="hp-glow-ring"></div>

                    <!-- 6 orbiting tool icon squares -->
                    <div class="hp-orbit-track">
                        <div class="hp-orbit-icon" data-label="Image Tools">
                            <i class="bi bi-image-alt"></i>
                        </div>
                        <div class="hp-orbit-icon" data-label="Campaign">
                            <i class="bi bi-megaphone-fill"></i>
                        </div>
                        <div class="hp-orbit-icon" data-label="Code">
                            <i class="bi bi-code-slash"></i>
                        </div>
                        <div class="hp-orbit-icon" data-label="Writing">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div class="hp-orbit-icon" data-label="SEO">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div class="hp-orbit-icon" data-label="AI Generator">
                            <i class="bi bi-stars"></i>
                        </div>
                    </div>

                    <!-- ===== CENTRAL AI GEM — Pure SVG/CSS, no image file ===== -->
                    <div class="hp-gem-center">
                        <svg xmlns="http://www.w3.org/2000/svg" height="200" width="200" viewBox="0 0 200 200">
                            <defs>
                                <linearGradient y2="100%" x2="10%" y1="0%" x1="0%" id="hpGemGrad1">
                                    <stop style="stop-color:#0e4f72;stop-opacity:1" offset="20%"></stop>
                                    <stop style="stop-color:#1a6e9e;stop-opacity:1" offset="60%"></stop>
                                </linearGradient>
                                <linearGradient y2="100%" x2="0%" y1="-17%" x1="10%" id="hpGemGrad2">
                                    <stop style="stop-color:#d3a51000;stop-opacity:1" offset="20%"></stop>
                                    <stop style="stop-color:#d3a51054;stop-opacity:1" offset="100%" id="hpGemStop1"></stop>
                                </linearGradient>
                                <linearGradient y2="100%" x2="10%" y1="0%" x1="0%" id="hpGemGrad3">
                                    <stop style="stop-color:#d3a51000;stop-opacity:1" offset="20%"></stop>
                                    <stop style="stop-color:#d3a51054;stop-opacity:1" offset="100%" id="hpGemStop2"></stop>
                                </linearGradient>
                            </defs>
                            <g>
                                <polygon transform="rotate(45 100 100)" stroke-width="1" stroke="#FBA504"
                                         fill="none" points="70,70 148,50 130,130 50,150" id="hpBounce1"></polygon>
                                <polygon transform="rotate(45 100 100)" stroke-width="1" stroke="#25ABE1"
                                         fill="none" points="70,70 148,50 130,130 50,150" id="hpBounce2"></polygon>
                                <polygon transform="rotate(45 100 100)" stroke-width="2" stroke=""
                                         fill="#0d1827" points="70,70 150,50 130,130 50,150"></polygon>
                                <polygon stroke-width="2" stroke="" fill="url(#hpGemGrad1)"
                                         points="100,70 150,100 100,130 50,100"></polygon>
                                <polygon transform="translate(20, 31)" stroke-width="2" stroke=""
                                         fill="#FBA504" points="80,50 80,75 80,99 40,75"></polygon>
                                <polygon transform="translate(20, 31)" stroke-width="2" stroke=""
                                         fill="url(#hpGemGrad2)" points="40,-40 80,-40 80,99 40,75"></polygon>
                                <polygon transform="rotate(180 100 100) translate(20, 20)" stroke-width="2"
                                         stroke="" fill="#25ABE1" points="80,50 80,75 80,99 40,75"></polygon>
                                <polygon transform="rotate(0 100 100) translate(60, 20)" stroke-width="2"
                                         stroke="" fill="url(#hpGemGrad3)" points="40,-40 80,-40 80,85 40,110.2"></polygon>
                                <!-- Sparkle particles -->
                                <polygon transform="rotate(45 100 100) translate(80, 95)" stroke-width="2"
                                         stroke="" fill="#ffe4a1" points="5,0 5,5 0,5 0,0" id="hpParticle1"></polygon>
                                <polygon transform="rotate(45 100 100) translate(80, 55)" stroke-width="2"
                                         stroke="" fill="#7dd8f5" points="6,0 6,6 0,6 0,0" id="hpParticle2"></polygon>
                                <polygon transform="rotate(45 100 100) translate(70, 80)" stroke-width="2"
                                         stroke="" fill="#fff" points="2,0 2,2 0,2 0,0" id="hpParticle3"></polygon>
                                <!-- Base shadow polygons -->
                                <polygon stroke-width="2" stroke="" fill="#0e1c2f"
                                         points="29.5,99.8 100,142 100,172 29.5,130"></polygon>
                                <polygon transform="translate(50, 92)" stroke-width="2" stroke=""
                                         fill="#091420" points="50,50 120.5,8 120.5,35 50,80"></polygon>
                            </g>
                        </svg>
                    </div>
                    <!-- End gem -->

                </div>
            </div>
            <!-- End right -->

        </div>
    </div>
</section>

<!-- Gem SVG internal animations — ORIGINAL -->
<style>
@keyframes hpGemBounce1 {
    0%, 100% { translate: 0px 36px; }
    50%       { translate: 0px 46px; }
}
@keyframes hpGemBounce2 {
    0%, 100% { translate: 0px 46px; }
    50%       { translate: 0px 56px; }
}
@keyframes hpGemUmbral {
    0%   { stop-color: rgba(211,165,16,0.00); }
    50%  { stop-color: rgba(211,165,16,0.52); }
    100% { stop-color: rgba(211,165,16,0.00); }
}
@keyframes hpGemParticle {
    0%, 100% { translate: 0px 16px; }
    50%       { translate: 0px 6px; }
}
#hpParticle1, #hpParticle2, #hpParticle3 { animation: hpGemParticle 4s ease-in-out infinite; }
#hpGemStop1, #hpGemStop2 { animation: hpGemUmbral 4s infinite; }
#hpBounce1 { animation: hpGemBounce1 4s ease-in-out infinite; translate: 0px 36px; }
#hpBounce2 { animation: hpGemBounce2 4s ease-in-out infinite; translate: 0px 46px; animation-delay: 0.5s; }
</style>


<!-- ============================================================
     OUR TOOLS SECTION
     ============================================================ -->
<section class="hp-tools" id="tools">
    <div class="hp-container">
        <div class="hp-section-header">
            <div class="hp-section-badge">Our Tools</div>
            <h2 class="hp-section-title"><?= htmlspecialchars($toolsTitle) ?></h2>
            <p class="hp-section-desc"><?= htmlspecialchars($toolsDesc) ?></p>
        </div>
        <div class="hp-tools-grid">
            <?php if (empty($cards)): ?>
            <div class="hp-tools-empty">
                <i class="bi bi-grid-3x3-gap" style="font-size:48px;display:block;margin-bottom:12px;opacity:0.3;"></i>
                No tools added yet. Go to Dashboard &rarr; Tool Cards to add some.
            </div>
            <?php else: ?>
            <?php foreach ($cards as $card):
                $cc      = htmlspecialchars($card['color'] ?? '#25ABE1');
                $ccBg    = $cc . '1e';
                $isPremium = (($card['tool_type'] ?? 'free') === 'premium');
            ?>
            <div class="hp-tool-card<?= $isPremium ? ' hp-tool-card-premium' : '' ?>" style="--card-color:<?= $cc ?>;--card-bg:<?= $ccBg ?>;">
                <?php if ($isPremium): ?>
                <!-- Premium lock icon — top-right corner -->
                <div class="hp-premium-lock" title="Premium Tool">
                    <i class="bi bi-lock-fill"></i>
                </div>
                <?php endif; ?>
                <div class="hp-tool-icon-area">
                    <i class="bi <?= htmlspecialchars($card['icon'] ?? 'bi-tools') ?>"></i>
                </div>
                <div class="hp-tool-card-body">
                    <h3><?= htmlspecialchars($card['title']) ?></h3>
                    <p><?= htmlspecialchars($card['description'] ?? '') ?></p>
                </div>
                <a href="<?= htmlspecialchars($card['link'] ?? '#') ?>" class="hp-tool-btn">
                    Use Tool <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>


<!-- ============================================================
     FAQ SECTION — title, desc, button fully dynamic
     ============================================================ -->
<?php if (!empty($faqs)): ?>
<section class="hp-faq" id="faq">
    <div class="hp-container">
        <div class="hp-faq-grid">
            <div class="hp-faq-left">
                <div class="hp-section-badge" style="margin-bottom:16px;">FAQ</div>
                <!-- Dynamic: faq_section_title -->
                <h2><?= htmlspecialchars($faqTitle) ?></h2>
                <!-- Dynamic: faq_section_desc -->
                <p><?= htmlspecialchars($faqDesc) ?></p>
                <a href="<?= htmlspecialchars($faqBtnLink) ?>" class="hp-faq-cta">
                    <i class="bi bi-chat-dots-fill"></i>
                    <?= htmlspecialchars($faqBtnText) ?>
                </a>
            </div>
            <div class="hp-faq-list">
                <?php foreach ($faqs as $i => $faq): ?>
                <div class="hp-faq-item <?= $i === 0 ? 'hp-open' : '' ?>">
                    <div class="hp-faq-q" onclick="hpToggleFaq(this)">
                        <span class="hp-faq-q-text"><?= htmlspecialchars($faq['question']) ?></span>
                        <span class="hp-faq-icon-btn"><i class="bi bi-chevron-down"></i></span>
                    </div>
                    <div class="hp-faq-ans"><?= nl2br(htmlspecialchars($faq['answer'])) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>


<script>
// ===== COUNTER ANIMATION — reads data-target and data-suffix =====
(function () {
    function animateCounter(el) {
        var rawTarget = parseFloat(el.getAttribute('data-target')) || 0;
        var suffix    = el.getAttribute('data-suffix') || '';
        var duration  = 2200;
        var step      = rawTarget / (duration / 16);
        var current   = 0;
        var timer     = setInterval(function () {
            current += step;
            if (current >= rawTarget) { current = rawTarget; clearInterval(timer); }
            var display;
            if (rawTarget >= 1000) {
                display = (current / 1000).toFixed(1) + 'K';
            } else if (rawTarget % 1 !== 0) {
                display = current.toFixed(1);
            } else {
                display = Math.floor(current).toString();
            }
            el.textContent = display + suffix;
        }, 16);
    }
    var counters  = document.querySelectorAll('.hp-stat-num[data-target]');
    var triggered = false;
    var statsEl   = document.querySelector('.hp-hero-stats');
    if (!statsEl || !counters.length) return;
    var obs = new IntersectionObserver(function (entries) {
        if (triggered) return;
        entries.forEach(function (e) {
            if (e.isIntersecting) { triggered = true; counters.forEach(animateCounter); obs.disconnect(); }
        });
    }, { threshold: 0.5 });
    obs.observe(statsEl);
})();

// ===== FAQ ACCORDION =====
function hpToggleFaq(qEl) {
    var item   = qEl.closest('.hp-faq-item');
    var isOpen = item.classList.contains('hp-open');
    document.querySelectorAll('.hp-faq-item.hp-open').forEach(function (i) { i.classList.remove('hp-open'); });
    if (!isOpen) item.classList.add('hp-open');
}
</script>

<?php include __DIR__ . '/footer.php'; ?>