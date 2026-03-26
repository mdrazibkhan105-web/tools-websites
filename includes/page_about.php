<?php
// ===== ABOUT PAGE =====
$pageTitle = getSetting('about_meta_title', getSetting('site_name', 'Tools') . ' - About Us');
$pageDesc  = getSetting('about_meta_desc', getSetting('site_tagline', ''));

include __DIR__ . '/header.php';

$db       = getDB();
$siteName = getSetting('site_name', 'AI Tools Platform');

// ===== Hero =====
$aboutHeroTitle = getSetting('about_hero_title', 'The AI Tools Platform Built for Freelancers');
$aboutHeroDesc  = getSetting('about_hero_desc',  'We believe every freelancer deserves access to professional-grade AI tools — fast, reliable, and purpose-built for real-world creative and technical work.');

// ===== 4 Hero Stat Cards — fully dynamic =====
function abParseStat($val) {
    $val = trim($val);
    // Handle "X/Y" format like "24/7" — animate the first number, keep "/Y" as suffix
    if (preg_match('/^(\d+\.?\d*)(\/\w+)$/', $val, $m)) {
        return ['num' => floatval($m[1]), 'suffix' => $m[2], 'raw' => $val, 'static' => false];
    }
    preg_match('/[\d.]+/', $val, $m);
    $num    = isset($m[0]) ? floatval($m[0]) : 0;
    $suffix = preg_replace('/[\d.]+/', '', $val);
    return ['num' => $num, 'suffix' => $suffix, 'raw' => $val, 'static' => false];
}

$abStats = [];
$defaults = [
    ['num' => '50+',   'label' => 'AI Tools',    'icon' => 'bi-grid-3x3-gap-fill', 'color' => '#FBA504'],
    ['num' => '10000+','label' => 'Users',        'icon' => 'bi-people-fill',        'color' => '#7dd8f5'],
    ['num' => '99.9%', 'label' => 'Uptime',       'icon' => 'bi-bar-chart-fill',     'color' => '#9ece6a'],
    ['num' => '24/7',  'label' => 'Support',      'icon' => 'bi-headset',            'color' => '#bb9af7'],
];
for ($i = 1; $i <= 4; $i++) {
    $d = $defaults[$i-1];
    $rawNum = getSetting('about_stat'.$i.'_num',   $d['num']);
    $parsed = abParseStat($rawNum);
    $abStats[] = [
        'num'    => $rawNum,
        'target' => $parsed['num'],
        'suffix' => $parsed['suffix'],
        'static' => $parsed['static'],
        'label'  => getSetting('about_stat'.$i.'_label', $d['label']),
        'icon'   => getSetting('about_stat'.$i.'_icon',  $d['icon']),
        'color'  => getSetting('about_stat'.$i.'_color', $d['color']),
    ];
}

// ===== Mission Section =====
$missionTitle = getSetting('about_mission_title', 'We Make AI Tools Accessible to Everyone');
$missionDesc  = getSetting('about_mission_desc',  '');
$missionImg   = getSetting('about_mission_image', '/public/images/our-mission.png');

// Mission floating icons — read from site_settings (JSON array)
$missionIconsRaw = getSetting('about_mission_icons', '');
$missionIcons    = [];
if (!empty($missionIconsRaw)) {
    $decoded = json_decode($missionIconsRaw, true);
    if (is_array($decoded)) $missionIcons = $decoded;
}
// Default 6 icons if none saved
if (empty($missionIcons)) {
    $missionIcons = [
        ['icon' => 'bi-image-alt',      'bg' => '#25ABE1', 'size' => '20', 'pos' => 'top-left',    'label' => 'Image Tools'],
        ['icon' => 'bi-pencil-square',  'bg' => '#FBA504', 'size' => '20', 'pos' => 'top-center',   'label' => 'AI Writing'],
        ['icon' => 'bi-graph-up-arrow', 'bg' => '#bb9af7', 'size' => '20', 'pos' => 'top-right',    'label' => 'SEO'],
        ['icon' => 'bi-calculator-fill','bg' => '#f7768e', 'size' => '20', 'pos' => 'bottom-left',  'label' => 'Calculator'],
        ['icon' => 'bi-stars',          'bg' => '#9ece6a', 'size' => '20', 'pos' => 'bottom-center','label' => 'AI Generator'],
        ['icon' => 'bi-code-slash',     'bg' => '#0e4f72', 'size' => '20', 'pos' => 'bottom-right', 'label' => 'Code'],
    ];
}

// Map position label -> CSS top/left/bottom/right values
function abIconPosCss($pos) {
    $map = [
        'top-left'     => 'top:-18px; left:-18px;',
        'top-center'   => 'top:-18px; left:50%; transform:translateX(-50%);',
        'top-right'    => 'top:-18px; right:-18px;',
        'bottom-left'  => 'bottom:-18px; left:-18px;',
        'bottom-center'=> 'bottom:-18px; left:50%; transform:translateX(-50%);',
        'bottom-right' => 'bottom:-18px; right:-18px;',
    ];
    return $map[$pos] ?? 'top:-18px; left:-18px;';
}

// ===== Tools Overview =====
$ovTitle       = getSetting('about_ov_title',     'Everything We Offer');
$ovSubtitle    = getSetting('about_ov_subtitle',  '');
$ovWhatTitle   = getSetting('about_ov_what_title','What Is Tools Platform?');
$ovLongDesc    = getSetting('about_ov_long_desc', '');

// Active Tools panel title — dynamic from admin
$activeToolsTitle = getSetting('about_ov_active_tools_title', 'Active Tools');

// Live tool cards
$toolCards = $db->query("SELECT * FROM tool_cards WHERE is_active=1 ORDER BY sort_order ASC")->fetch_all(MYSQLI_ASSOC);
$toolCount = count($toolCards);
?>

<style>
/* ============================================================
   ABOUT PAGE — Full Styles
   Container: 1200px | Responsive: Desktop / Tablet / Mobile
   ============================================================ */
:root {
    --ab-brand:      #25ABE1;
    --ab-dark:       #0e4f72;
    --ab-accent:     #FBA504;
    --ab-white:      #ffffff;
    --ab-bg:         #f4f8fb;
    --ab-text:       #1a1a2e;
    --ab-muted:      #6c757d;
    --ab-border:     #e4eaf0;
    --ab-radius:     16px;
    --ab-shadow:     0 4px 24px rgba(14,79,114,0.08);
    --ab-transition: all 0.3s ease;
}

.ab-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ============================================================
   HERO SECTION
   ============================================================ */
.ab-hero {
    background: linear-gradient(135deg, #08283e 0%, #0e4f72 45%, #175f87 100%);
    padding: 80px 0 70px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.ab-hero::before {
    content: '';
    position: absolute; top: -100px; right: -80px;
    width: 420px; height: 420px;
    background: radial-gradient(circle, rgba(37,171,225,0.12) 0%, transparent 68%);
    border-radius: 50%; pointer-events: none;
}
.ab-hero-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(37,171,225,0.15);
    border: 1px solid rgba(37,171,225,0.32);
    color: #7dd8f5; font-size: 12px; font-weight: 800;
    padding: 7px 18px; border-radius: 50px;
    margin-bottom: 24px;
    letter-spacing: 0.8px; text-transform: uppercase;
}
.ab-hero-badge i { color: var(--ab-accent); }

/* ===== BREADCRUMB ===== */
.ab-breadcrumb {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 600;
    flex-wrap: wrap;
}
.ab-breadcrumb a {
    color: rgba(255,255,255,0.55);
    text-decoration: none;
    transition: color 0.2s;
    display: flex;
    align-items: center;
    gap: 5px;
}
.ab-breadcrumb a:hover { color: #FBA504; }
.ab-breadcrumb-sep {
    color: rgba(255,255,255,0.3);
    font-size: 10px;
}
.ab-breadcrumb-current {
    color: #FBA504;
    font-weight: 700;
}

.ab-hero-title {
    font-size: clamp(28px, 4vw, 48px);
    font-weight: 900; color: #fff;
    line-height: 1.1; letter-spacing: -1px;
    margin-bottom: 16px;
}
.ab-hero-title .ab-accent {
    background: linear-gradient(135deg, var(--ab-accent), #ffcc55);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
}
.ab-hero-subtitle {
    font-size: clamp(15px, 1.8vw, 18px);
    color: rgba(255,255,255,0.68);
    max-width: 580px; margin: 0 auto 36px;
    line-height: 1.75;
}

/* Hero Stats Strip */
.ab-hero-stats {
    display: flex;
    align-items: stretch;
    justify-content: center;
    flex-wrap: nowrap;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 16px;
    overflow: hidden;
    max-width: 700px;
    margin: 8px auto 0;
    background: rgba(255,255,255,0.04);
    backdrop-filter: blur(8px);
}
.ab-hero-stat {
    flex: 1;
    padding: 20px 16px;
    text-align: center;
    border-right: 1px solid rgba(255,255,255,0.1);
    transition: background 0.2s;
}
.ab-hero-stat:last-child { border-right: none; }
.ab-hero-stat:hover { background: rgba(255,255,255,0.06); }
.ab-hero-stat-num {
    display: block;
    font-size: clamp(22px, 3vw, 30px);
    font-weight: 900; color: #fff;
    line-height: 1; letter-spacing: -0.5px;
}
.ab-hero-stat-label {
    display: block;
    font-size: 11px; font-weight: 700;
    color: rgba(255,255,255,0.5);
    text-transform: uppercase; letter-spacing: 0.7px;
    margin-top: 6px;
}
.ab-hero-stat-icon {
    display: block; font-size: 16px;
    margin-bottom: 8px; opacity: 0.75;
}

/* ============================================================
   OUR MISSION SECTION
   ============================================================ */
.ab-mission {
    padding: 90px 0 80px;
    background: var(--ab-white);
}
.ab-mission-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 70px;
    align-items: center;
}
.ab-mission-badge {
    display: inline-block;
    background: rgba(37,171,225,0.1);
    color: var(--ab-brand);
    font-size: 11px; font-weight: 800;
    padding: 6px 18px; border-radius: 50px;
    border: 1px solid rgba(37,171,225,0.22);
    letter-spacing: 1.5px; text-transform: uppercase;
    margin-bottom: 18px;
}
.ab-mission-title {
    font-size: clamp(24px, 3vw, 36px);
    font-weight: 900; color: var(--ab-text);
    line-height: 1.15; letter-spacing: -0.5px;
    margin-bottom: 20px;
}
.ab-mission-title span { color: var(--ab-brand); }
.ab-mission-desc {
    font-size: 15px; color: var(--ab-muted);
    line-height: 1.85; margin-bottom: 16px;
}
.ab-mission-desc:last-child { margin-bottom: 0; }

/* Right: image + floating icons */
.ab-mission-illus {
    position: relative;
    display: flex; align-items: center; justify-content: center;
}
.ab-illus-wrap {
    position: relative;
    width: 100%; max-width: 460px;
    background: linear-gradient(135deg, #eef7ff 0%, #e0f2fb 60%, #f4f8fb 100%);
    border-radius: 28px;
    border: 1px solid rgba(37,171,225,0.18);
    padding: 28px;
    box-shadow: 0 16px 56px rgba(14,79,114,0.12), 0 4px 16px rgba(37,171,225,0.08);
    overflow: visible;
}
.ab-illus-wrap::before {
    content: '';
    position: absolute; top: -50px; right: -50px;
    width: 220px; height: 220px;
    background: radial-gradient(circle, rgba(37,171,225,0.1) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.ab-illus-wrap::after {
    content: '';
    position: absolute; bottom: -40px; left: -40px;
    width: 180px; height: 180px;
    background: radial-gradient(circle, rgba(251,165,4,0.08) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none; z-index: 0;
}
.ab-illus-img {
    width: 100%; height: auto;
    display: block; border-radius: 18px;
    position: relative; z-index: 1;
    filter: drop-shadow(0 8px 24px rgba(14,79,114,0.12));
}

/* Badges */
.ab-illus-badge {
    position: absolute; top: -14px; right: 16px;
    background: var(--ab-dark); color: #fff;
    font-size: 11px; font-weight: 800;
    padding: 7px 16px; border-radius: 50px; z-index: 10;
    box-shadow: 0 4px 14px rgba(14,79,114,0.35);
    white-space: nowrap;
}
.ab-illus-badge-bot {
    position: absolute; bottom: -14px; left: 16px;
    background: var(--ab-accent); color: #fff;
    font-size: 11px; font-weight: 800;
    padding: 7px 16px; border-radius: 50px; z-index: 10;
    box-shadow: 0 4px 14px rgba(251,165,4,0.38);
    white-space: nowrap;
    animation: abBadgeFloat 3s ease-in-out infinite;
}
@keyframes abBadgeFloat {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-5px); }
}

/* Floating icons around mission image */
.ab-float-icon {
    position: absolute;
    width: 46px; height: 46px;
    border-radius: 13px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(255,255,255,0.92);
    border: 1.5px solid rgba(37,171,225,0.2);
    box-shadow: 0 6px 20px rgba(14,79,114,0.12);
    z-index: 10;
    transition: transform 0.3s, box-shadow 0.3s;
    color: #25ABE1;
}
.ab-float-icon:hover {
    transform: scale(1.15) !important;
    box-shadow: 0 10px 28px rgba(14,79,114,0.2);
}
/* Tooltip on hover */
.ab-float-icon[data-label]::after {
    content: attr(data-label);
    position: absolute; bottom: calc(100% + 6px); left: 50%;
    transform: translateX(-50%);
    background: rgba(10,20,40,0.88); color: #fff;
    font-size: 10px; font-weight: 700;
    padding: 4px 8px; border-radius: 6px;
    white-space: nowrap; pointer-events: none;
    opacity: 0; transition: opacity 0.2s; z-index: 20;
}
.ab-float-icon:hover[data-label]::after { opacity: 1; }

/* Individual float animations */
@keyframes abFloat1 {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-8px); }
}
@keyframes abFloat2 {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-10px); }
}
@keyframes abFloat1Center {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    50%       { transform: translateX(-50%) translateY(-8px); }
}
@keyframes abFloat2Center {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    50%       { transform: translateX(-50%) translateY(-10px); }
}

/* ============================================================
   FEATURE CARDS
   ============================================================ */
.ab-features { padding: 0 0 80px; background: var(--ab-white); }
.ab-features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.ab-feat-card {
    text-align: center; padding: 36px 28px;
    background: var(--ab-white); border-radius: var(--ab-radius);
    box-shadow: var(--ab-shadow); border: 1px solid var(--ab-border);
    transition: var(--ab-transition);
}
.ab-feat-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(14,79,114,0.12); border-color: rgba(37,171,225,0.25); }
.ab-feat-icon { font-size: 42px; margin-bottom: 16px; display: block; line-height: 1; }
.ab-feat-card h3 { font-size: 17px; font-weight: 800; color: var(--ab-text); margin-bottom: 10px; }
.ab-feat-card p { font-size: 14px; color: var(--ab-muted); line-height: 1.7; margin: 0; }

/* ============================================================
   TOOLS OVERVIEW SECTION
   ============================================================ */
.ab-tools-overview {
    padding: 90px 0;
    background: linear-gradient(180deg, var(--ab-bg) 0%, #eaf4fb 100%);
    position: relative; overflow: hidden;
}
.ab-ov-header { text-align: center; margin-bottom: 56px; }
.ab-ov-badge {
    display: inline-block;
    background: rgba(37,171,225,0.1); color: var(--ab-brand);
    font-size: 11px; font-weight: 800;
    padding: 6px 18px; border-radius: 50px;
    border: 1px solid rgba(37,171,225,0.22);
    letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 14px;
}
.ab-ov-title {
    font-size: clamp(24px, 3.2vw, 38px);
    font-weight: 900; color: var(--ab-text);
    letter-spacing: -0.5px; margin-bottom: 12px;
}
.ab-ov-title span { color: var(--ab-brand); }
.ab-ov-subtitle {
    font-size: 16px; color: var(--ab-muted);
    max-width: 560px; margin: 0 auto; line-height: 1.7;
}

.ab-ov-body {
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    gap: 60px; align-items: start;
}

/* Left text column */
.ab-ov-what-title {
    font-size: clamp(20px, 2.2vw, 26px);
    font-weight: 900; color: var(--ab-text);
    margin-bottom: 18px; letter-spacing: -0.3px;
}
.ab-ov-long-desc {
    font-size: 15px; color: var(--ab-muted);
    line-height: 1.85;
}
.ab-ov-long-desc p { margin-bottom: 14px; }
.ab-ov-long-desc ul { padding-left: 20px; margin-bottom: 14px; }
.ab-ov-long-desc li { margin-bottom: 6px; }
.ab-ov-long-desc strong { color: var(--ab-text); }

/* Right tool cards column */
.ab-ov-tools-col {
    position: relative;
}

/* ===== ACTIVE TOOLS HEADER — dynamic title + live count ===== */
.ab-active-tools-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--ab-border);
}
.ab-active-tools-title {
    font-size: 13px;
    font-weight: 800;
    color: var(--ab-muted);
    text-transform: uppercase;
    letter-spacing: 1.2px;
}
.ab-active-tools-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--ab-brand);
    color: #fff;
    font-size: 11px;
    font-weight: 900;
    padding: 2px 10px;
    border-radius: 50px;
    min-width: 28px;
    line-height: 1.6;
}

.ab-ov-tools-scroll {
    display: flex; flex-direction: column; gap: 10px;
}

.ab-ov-tool-row {
    display: flex; align-items: center; gap: 14px;
    padding: 12px 18px;
    background: var(--ab-white); border-radius: 12px;
    border: 1px solid var(--ab-border);
    text-decoration: none; transition: var(--ab-transition);
}
.ab-ov-tool-row:hover {
    border-color: var(--tool-color, var(--ab-brand));
    box-shadow: 0 4px 16px rgba(37,171,225,0.1);
    transform: translateX(4px);
}
.ab-ov-tool-icon {
    width: 40px; height: 40px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 19px; flex-shrink: 0;
    background: var(--tool-bg, rgba(37,171,225,0.1));
    color: var(--tool-color, var(--ab-brand));
    transition: var(--ab-transition);
}
.ab-ov-tool-row:hover .ab-ov-tool-icon { transform: scale(1.1); }
.ab-ov-tool-info { flex: 1; }
.ab-ov-tool-info strong { display: block; font-size: 14px; font-weight: 800; color: var(--ab-text); margin-bottom: 2px; }
.ab-ov-tool-info span { font-size: 12px; color: var(--ab-muted); line-height: 1.5; }
.ab-ov-tool-arrow { color: var(--ab-muted); font-size: 16px; transition: var(--ab-transition); }
.ab-ov-tool-row:hover .ab-ov-tool-arrow { color: var(--tool-color, var(--ab-brand)); transform: translateX(4px); }
.ab-ov-no-tools {
    padding: 32px; text-align: center;
    color: var(--ab-muted); font-size: 14px;
    background: var(--ab-white); border-radius: 14px;
    border: 1px dashed var(--ab-border);
}

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width: 1024px) {
    .ab-mission-grid { grid-template-columns: 1fr; gap: 56px; }
    .ab-mission-illus { justify-content: center; }
    .ab-illus-wrap    { max-width: 420px; }
    .ab-features-grid { grid-template-columns: repeat(3, 1fr); }
    .ab-ov-body       { grid-template-columns: 1fr; gap: 40px; }
}
@media (max-width: 768px) {
    .ab-hero           { padding: 48px 0 44px; }
    .ab-mission        { padding: 60px 0 60px; }
    .ab-features       { padding: 0 0 60px; }
    .ab-tools-overview { padding: 60px 0; }
    .ab-features-grid  { grid-template-columns: 1fr; gap: 16px; }
    .ab-illus-wrap     { max-width: 340px; padding: 20px; }
    .ab-float-icon     { width: 38px; height: 38px; font-size: 16px; }
    .ab-hero-stats     { flex-wrap: wrap; border-radius: 12px; }
    .ab-hero-stat      { min-width: 44%; padding: 16px 10px; border-bottom: 1px solid rgba(255,255,255,0.08); }
}
@media (max-width: 480px) {
    .ab-container      { padding: 0 16px; }
    .ab-hero-title     { font-size: 26px; }
    .ab-hero-subtitle  { font-size: 14px; }
    .ab-hero-stat      { min-width: 48%; }
    .ab-ov-tools-scroll{ gap: 8px; }
}
</style>


<!-- ============================================================
     HERO SECTION — dynamic title, desc, 4 stat counters
     ============================================================ -->
<section class="ab-hero">
    <div class="ab-container">

        <!-- Breadcrumb -->
        <nav class="ab-breadcrumb" aria-label="Breadcrumb">
            <a href="/"><i class="bi bi-house-fill"></i> Home</a>
            <i class="bi bi-chevron-right ab-breadcrumb-sep"></i>
            <span class="ab-breadcrumb-current">About Us</span>
        </nav>

        <div class="ab-hero-badge">
            <i class="bi bi-stars"></i>
            About <?= htmlspecialchars($siteName) ?>
        </div>

        <!-- Dynamic: about_hero_title -->
        <h1 class="ab-hero-title">
            <?php
            $words = explode(' ', trim($aboutHeroTitle));
            $last  = array_pop($words);
            if (!empty($words)) {
                echo htmlspecialchars(implode(' ', $words));
                echo ' <span class="ab-accent">' . htmlspecialchars($last) . '</span>';
            } else {
                echo '<span class="ab-accent">' . htmlspecialchars($last) . '</span>';
            }
            ?>
        </h1>

        <!-- Dynamic: about_hero_desc -->
        <p class="ab-hero-subtitle">
            <?= htmlspecialchars($aboutHeroDesc) ?>
        </p>

        <!-- Dynamic 4 stat counters — from about_stat1..4 in site_settings -->
        <div class="ab-hero-stats">
            <?php foreach ($abStats as $st): ?>
            <div class="ab-hero-stat">
                <i class="bi <?= htmlspecialchars($st['icon']) ?> ab-hero-stat-icon"
                   style="color:<?= htmlspecialchars($st['color']) ?>;"></i>
                <!-- All values animate: numeric counts up, suffix shown after -->
                <span class="ab-hero-stat-num"
                      data-target="<?= $st['target'] ?>"
                      data-suffix="<?= htmlspecialchars($st['suffix']) ?>">
                    0<?= htmlspecialchars($st['suffix']) ?>
                </span>
                <span class="ab-hero-stat-label">
                    <?= htmlspecialchars($st['label']) ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>


<!-- ============================================================
     OUR MISSION SECTION — title, desc, image + dynamic icons
     ============================================================ -->
<section class="ab-mission">
    <div class="ab-container">
        <div class="ab-mission-grid">

            <!-- LEFT: Text — dynamic from site_settings -->
            <div class="ab-mission-text">
                <div class="ab-mission-badge">Our Mission</div>
                <h2 class="ab-mission-title">
                    <?php
                    // Highlight last 2 words in brand color
                    $mWords = explode(' ', trim($missionTitle));
                    if (count($mWords) > 3) {
                        $tail   = array_splice($mWords, -2);
                        echo htmlspecialchars(implode(' ', $mWords));
                        echo ' <span>' . htmlspecialchars(implode(' ', $tail)) . '</span>';
                    } else {
                        echo htmlspecialchars($missionTitle);
                    }
                    ?>
                </h2>
                <?php if (!empty($missionDesc)): ?>
                    <?php foreach (explode("\n\n", $missionDesc) as $para): ?>
                    <p class="ab-mission-desc"><?= nl2br(htmlspecialchars(trim($para))) ?></p>
                    <?php endforeach; ?>
                <?php else: ?>
                <p class="ab-mission-desc">
                    <?= htmlspecialchars($siteName) ?> was built with a single goal:
                    to put professional-grade AI tools in the hands of every freelancer,
                    creator, and small business owner — without the complexity or
                    enterprise price tag.
                </p>
                <p class="ab-mission-desc">
                    Whether you need to convert images, generate SEO-optimized content,
                    analyze text, build with AI code assistance, or run advanced
                    calculations — our platform delivers it all from one dashboard.
                </p>
                <p class="ab-mission-desc">
                    Our commitment is simple: fast, reliable, and purpose-built
                    tools that help you do more in less time.
                </p>
                <?php endif; ?>
            </div>

            <!-- RIGHT: Mission image + floating icons (fully dynamic from admin) -->
            <div class="ab-mission-illus">
                <div class="ab-illus-wrap">

                    <!-- Floating label badges -->
                    <div class="ab-illus-badge">
                        <i class="bi bi-stars" style="margin-right:5px;color:#FBA504;"></i>
                        AI-Powered
                    </div>
                    <div class="ab-illus-badge-bot">
                        <i class="bi bi-lightning-fill" style="margin-right:5px;"></i>
                        <?= $toolCount ?>+ Tools
                    </div>

                    <!-- ===== DYNAMIC FLOATING ICONS from admin Mission Icon System ===== -->
                    <?php
                    $floatAnimMap = [
                        'top-left'     => 'animation:abFloat1 3.5s ease-in-out infinite;',
                        'top-center'   => 'animation:abFloat1Center 4s ease-in-out infinite;',
                        'top-right'    => 'animation:abFloat1 4.5s ease-in-out infinite reverse;',
                        'bottom-left'  => 'animation:abFloat2 3.8s ease-in-out infinite reverse;',
                        'bottom-center'=> 'animation:abFloat2Center 4.2s ease-in-out infinite;',
                        'bottom-right' => 'animation:abFloat2 3.6s ease-in-out infinite;',
                    ];
                    foreach ($missionIcons as $mi):
                        $posCss  = abIconPosCss($mi['pos'] ?? 'top-left');
                        $animCss = $floatAnimMap[$mi['pos'] ?? 'top-left'] ?? '';
                        $bgColor = $mi['bg']   ?? '#25ABE1';
                        $iconFs  = ($mi['size'] ?? '20') . 'px';
                        $iconCls = $mi['icon']  ?? 'bi-tools';
                        $label   = $mi['label'] ?? '';
                    ?>
                    <div class="ab-float-icon"
                         data-label="<?= htmlspecialchars($label) ?>"
                         style="<?= $posCss ?>
                                <?= $animCss ?>
                                background:<?= htmlspecialchars($bgColor) ?>22;
                                border-color:<?= htmlspecialchars($bgColor) ?>44;
                                color:<?= htmlspecialchars($bgColor) ?>;
                                font-size:<?= htmlspecialchars($iconFs) ?>;">
                        <i class="bi <?= htmlspecialchars($iconCls) ?>"></i>
                    </div>
                    <?php endforeach; ?>

                    <!-- Mission image -->
                    <img src="<?= htmlspecialchars($missionImg) ?>"
                         alt="Our Mission"
                         class="ab-illus-img"
                         loading="lazy"
                         onerror="this.style.display='none'">

                </div>
            </div>
            <!-- End right -->

        </div>
    </div>
</section>


<!-- ============================================================
     FEATURE CARDS
     ============================================================ -->
<section class="ab-features">
    <div class="ab-container">
        <div class="ab-features-grid">
            <div class="ab-feat-card">
                <span class="ab-feat-icon">⚡</span>
                <h3>Fast &amp; Reliable</h3>
                <p>99.9% uptime with lightning-fast AI processing — your tools are always ready when you need them.</p>
            </div>
            <div class="ab-feat-card">
                <span class="ab-feat-icon">🔒</span>
                <h3>Secure</h3>
                <p>Enterprise-grade security protecting your data with encryption, safe sessions, and IP management.</p>
            </div>
            <div class="ab-feat-card">
                <span class="ab-feat-icon">🎯</span>
                <h3>Purpose-Built</h3>
                <p>Designed specifically for freelancer and professional workflows — not a generic toolkit.</p>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     TOOLS OVERVIEW SECTION
     ============================================================ -->
<section class="ab-tools-overview" id="tools-overview">
    <div class="ab-container">

        <div class="ab-ov-header">
            <div class="ab-ov-badge">Tools Overview</div>
            <!-- Dynamic: about_ov_title -->
            <h2 class="ab-ov-title"><?= htmlspecialchars($ovTitle) ?></h2>
            <?php if (!empty($ovSubtitle)): ?>
            <p class="ab-ov-subtitle">
                <?= htmlspecialchars($ovSubtitle) ?>
            </p>
            <?php else: ?>
            <p class="ab-ov-subtitle">
                A complete overview of all the AI-powered tools available on
                <?= htmlspecialchars($siteName) ?> — built to save you time and amplify your results.
            </p>
            <?php endif; ?>
        </div>

        <div class="ab-ov-body">

            <!-- LEFT: What is + long description -->
            <div>
                <!-- Dynamic: about_ov_what_title -->
                <h3 class="ab-ov-what-title"><?= htmlspecialchars($ovWhatTitle) ?></h3>
                <div class="ab-ov-long-desc">
                    <?php if (!empty($ovLongDesc)): ?>
                        <?= $ovLongDesc /* HTML allowed */ ?>
                    <?php else: ?>
                    <p>
                        <?= htmlspecialchars($siteName) ?> is a comprehensive AI-powered platform
                        tailored for freelancers, digital marketers, content creators, and small
                        business owners. Everything is accessible from one clean dashboard.
                    </p>
                    <ul>
                        <li><strong>Image Tools</strong> — Convert, resize, compress, and enhance images with AI.</li>
                        <li><strong>Writing Tools</strong> — Generate blog posts, emails, and ad copy instantly.</li>
                        <li><strong>SEO Optimizer</strong> — Analyze keywords and optimize content for search engines.</li>
                        <li><strong>Code Assistant</strong> — AI-powered code generation and debugging help.</li>
                        <li><strong>Art Generator</strong> — Create unique visuals from text prompts.</li>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>

            <!-- RIGHT: Active Tools panel — dynamic title + live count badge -->
            <div class="ab-ov-tools-col">

                <!-- ACTIVE TOOLS HEADER — title dynamic from admin, count from DB -->
                <div class="ab-active-tools-header">
                    <!-- Dynamic title: about_ov_active_tools_title -->
                    <span class="ab-active-tools-title">
                        <?= htmlspecialchars($activeToolsTitle) ?>
                    </span>
                    <!-- Dynamic count: actual number of active tool_cards -->
                    <span class="ab-active-tools-count">
                        <?= $toolCount ?>
                    </span>
                </div>

                <!-- Tool rows -->
                <div class="ab-ov-tools-scroll">
                    <?php if (!empty($toolCards)): ?>
                    <?php foreach ($toolCards as $tc):
                        $tc_color = htmlspecialchars($tc['color'] ?? '#25ABE1');
                        $tc_bg    = $tc_color . '18';
                    ?>
                    <a href="<?= htmlspecialchars($tc['link'] ?? '#') ?>"
                       class="ab-ov-tool-row"
                       style="--tool-color:<?= $tc_color ?>;--tool-bg:<?= $tc_bg ?>;">
                        <div class="ab-ov-tool-icon">
                            <i class="bi <?= htmlspecialchars($tc['icon'] ?? 'bi-tools') ?>"></i>
                        </div>
                        <div class="ab-ov-tool-info">
                            <strong><?= htmlspecialchars($tc['title']) ?></strong>
                            <span><?= htmlspecialchars(
                                strlen($tc['description'] ?? '') > 65
                                    ? substr($tc['description'], 0, 65) . '…'
                                    : ($tc['description'] ?? '')
                            ) ?></span>
                        </div>
                        <i class="bi bi-arrow-right ab-ov-tool-arrow"></i>
                    </a>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <div class="ab-ov-no-tools">
                        <i class="bi bi-grid-3x3-gap" style="font-size:36px;display:block;margin-bottom:10px;opacity:0.3;"></i>
                        No tools added yet. Go to Dashboard &rarr; Tool Cards.
                    </div>
                    <?php endif; ?>
                </div>

            </div>
            <!-- End right tools column -->

        </div>
    </div>
</section>


<script>
// ===== ABOUT PAGE — HERO STAT COUNTER ANIMATION =====
(function () {
    function animateCounter(el) {
        var rawTarget = parseFloat(el.getAttribute('data-target')) || 0;
        var suffix    = el.getAttribute('data-suffix') || '';
        var duration  = 2000;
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
    var counters  = document.querySelectorAll('.ab-hero-stat-num[data-target]');
    var triggered = false;
    var statsEl   = document.querySelector('.ab-hero-stats');
    if (!statsEl || !counters.length) return;
    var obs = new IntersectionObserver(function (entries) {
        if (triggered) return;
        entries.forEach(function (e) {
            if (e.isIntersecting) {
                triggered = true;
                counters.forEach(animateCounter);
                obs.disconnect();
            }
        });
    }, { threshold: 0.4 });
    obs.observe(statsEl);
})();
</script>

<?php include __DIR__ . '/footer.php'; ?>