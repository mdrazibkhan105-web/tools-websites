<?php
$sess        = requireLogin();
$pageTitle   = 'Tools Management';
$currentPath = 'tools-management';
$db          = getDB();

// Redirect administrator if they try to access this user-only page
if ($sess['role'] === 'administrator') {
    header('Location: /admin/dashboard');
    exit;
}

$uid = (int)$sess['user_id'];

// Auto-add tool_type column if it does not exist (safe fallback)
$colCheck = $db->query("SHOW COLUMNS FROM tool_cards LIKE 'tool_type'");
if ($colCheck && $colCheck->num_rows === 0) {
    $db->query("ALTER TABLE tool_cards ADD COLUMN tool_type VARCHAR(20) NOT NULL DEFAULT 'free'");
}

// Fetch active tool cards from database
$cardsQuery = $db->query("SELECT * FROM tool_cards WHERE is_active=1 ORDER BY sort_order ASC, id ASC");
$cards = [];
if ($cardsQuery) {
    $cards = $cardsQuery->fetch_all(MYSQLI_ASSOC);
}

// Fetch user's permitted pages (Access Tools)
$permittedQuery = $db->query("
    SELECT p.slug 
    FROM user_page_permissions upp 
    JOIN pages p ON upp.page_id = p.id 
    WHERE upp.user_id = $uid AND p.page_type = 'tools' AND p.is_active = 1
");
$permittedSlugs = [];
if ($permittedQuery) {
    while ($row = $permittedQuery->fetch_assoc()) {
        // Safe trim to avoid null passing error
        $permittedSlugs[] = trim($row['slug'] ?? '', '/'); 
    }
}

// Process cards to assign tool_type and access status
$allCount     = count($cards);
$accessCount  = 0;
$freeCount    = 0;
$premiumCount = 0;

foreach ($cards as &$card) {
    if (!isset($card['tool_type'])) $card['tool_type'] = 'free';
    
    // Safely parse URL to prevent "trim(): Passing null" error in PHP 8.1+
    $rawLink   = $card['link'] ?? '';
    $parsedUrl = parse_url($rawLink);
    $urlPath   = (is_array($parsedUrl) && isset($parsedUrl['path'])) ? $parsedUrl['path'] : '';
    $toolSlug  = trim($urlPath, '/');
    
    // Check if user has access based on the tool's link matching the permitted page slug
    $hasAccess = in_array($toolSlug, $permittedSlugs);
    $card['has_access'] = $hasAccess ? 1 : 0;
    
    if ($hasAccess) $accessCount++;
    if ($card['tool_type'] === 'free') $freeCount++;
    if ($card['tool_type'] === 'premium') $premiumCount++;
}
unset($card);

include __DIR__ . '/../includes/admin_header.php';
?>

<style>
/* ============================================================
   TOOLS MANAGEMENT — USER VIEW
   Matches Frontend Home Page "Our Tools" Design Exactly
   Responsive: Desktop / Tablet / Mobile
   ============================================================ */

/* Page Header Override for precise spacing and alignment */
.page-header { 
    display: block !important; 
    margin-bottom: 28px !important; 
}
.page-header h1 { 
    font-size: 24px; 
    font-weight: 900; 
    color: var(--sub); 
    display: flex; 
    align-items: center; 
    gap: 10px; 
    margin: 0 0 10px 0 !important; /* Forces a 10px gap below the title */
    line-height: 1; 
}
.page-header .breadcrumb { 
    display: flex; 
    align-items: center; 
    gap: 6px; 
    font-size: 12.5px; 
    color: var(--text-muted); 
    margin: 0 !important; 
}
.page-header .breadcrumb a { 
    color: var(--brand); 
    text-decoration: none; 
}

/* ============================================================
   TABBED STAT CARDS
   ============================================================ */
.tm-stats-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 12px;
    margin-bottom: 24px;
}
.tm-stat-card {
    background: #fff;
    border: 1px solid #e4eaf0;
    border-radius: 12px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 14px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 1px 4px rgba(0,0,0,0.03);
    position: relative;
    overflow: hidden;
}
.tm-stat-card.no-click { cursor: default; }

/* Active Card Indicator (Top border) */
.tm-stat-card::after {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: var(--sc-color, #25ABE1); border-radius: 12px 12px 0 0;
    opacity: 0; transition: opacity 0.2s ease;
}
.tm-stat-card:not(.no-click):hover, 
.tm-stat-card.active {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    border-color: var(--sc-color, #25ABE1);
}
.tm-stat-card:not(.no-click):hover::after, 
.tm-stat-card.active::after {
    opacity: 1;
}

/* Icon Box */
.tm-stat-icon {
    width: 42px; height: 42px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
/* Typography */
.tm-stat-info { display: flex; flex-direction: column; }
.tm-stat-val { font-size: 20px; font-weight: 900; line-height: 1; margin-bottom: 4px; color: var(--sc-color, #25ABE1); }
.tm-stat-label { font-size: 10px; font-weight: 800; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; }

/* ============================================================
   TOOLS GRID & CARD DESIGN
   ============================================================ */
.tm-tools-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
}

.tm-tool-card {
    background: #fff;
    border-radius: 18px;
    border: 1px solid #e4eaf0;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
    box-shadow: 0 2px 16px rgba(14,79,114,0.06);
    position: relative;
}
.tm-tool-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(14,79,114,0.14);
    border-color: rgba(37,171,225,0.25);
}

/* Premium Lock Icon (Top Right) */
.tm-premium-lock {
    position: absolute; top: 10px; right: 10px;
    width: 28px; height: 28px; border-radius: 50%;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff; display: flex; align-items: center; justify-content: center;
    font-size: 12px; box-shadow: 0 2px 8px rgba(245,158,11,.4);
    z-index: 2; transition: transform 0.2s;
}
.tm-tool-card:hover .tm-premium-lock { transform: scale(1.1); }

/* Access Key Icon (Top Left) */
.tm-access-key {
    position: absolute; top: 10px; left: 10px;
    width: 28px; height: 28px; border-radius: 50%;
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff; display: flex; align-items: center; justify-content: center;
    font-size: 13px; box-shadow: 0 2px 8px rgba(16,185,129,.4);
    z-index: 2; transition: transform 0.2s;
}
.tm-tool-card:hover .tm-access-key { transform: scale(1.1) rotate(-10deg); }

/* Icon Area */
.tm-tool-icon-area {
    padding: 32px 24px 24px;
    display: flex; align-items: center; justify-content: center;
    background: var(--card-bg, #e8f6fd); min-height: 110px;
    transition: all 0.3s ease;
}
.tm-tool-icon-area i {
    font-size: 38px; color: var(--card-color, #25ABE1);
    transition: all 0.3s ease;
}
.tm-tool-card:hover .tm-tool-icon-area i { transform: scale(1.15) rotate(-5deg); }

/* Card Body */
.tm-tool-card-body { padding: 20px 20px 12px; flex: 1; }
.tm-tool-card-body h3 { font-size: 16px; font-weight: 800; color: #1a1a2e; margin-bottom: 8px; line-height: 1.3; }
.tm-tool-card-body p { font-size: 13px; color: #6c757d; line-height: 1.65; margin: 0; }

/* Tool Button */
.tm-tool-btn {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    margin: 0; padding: 14px 16px;
    background: var(--card-color, #25ABE1); color: #fff;
    font-size: 14px; font-weight: 700; text-decoration: none;
    transition: all 0.3s ease; border-top: none; border-radius: 0 0 18px 18px;
}
.tm-tool-btn:hover { color: #fff; filter: brightness(0.88); }

/* Empty State */
.tm-tools-empty {
    grid-column: 1 / -1; text-align: center; padding: 60px 24px;
    color: #6c757d; font-size: 15px; display: none;
}

/* ============================================================
   PAGINATION
   ============================================================ */
.tm-pagination {
    display: flex; align-items: center; justify-content: center; gap: 6px;
    margin-top: 30px; padding-top: 20px; border-top: 1px solid #e4eaf0;
    flex-wrap: wrap; display: none; /* Hidden by default, shown via JS */
}
.tm-page-btn {
    width: 36px; height: 36px; border-radius: 9px; border: 1.5px solid #e4eaf0;
    background: #fff; font-size: 13px; font-weight: 700; cursor: pointer;
    color: #1a1a2e; display: flex; align-items: center; justify-content: center;
    transition: all 0.2s;
}
.tm-page-btn:hover { border-color: var(--brand); color: var(--brand); background: #e8f6fd; }
.tm-page-btn.active { background: var(--brand); color: #fff; border-color: var(--brand); }
.tm-page-btn:disabled { opacity: 0.4; cursor: default; pointer-events: none; }

/* Responsive Breakpoints */
@media (max-width: 1200px) {
    .tm-stats-grid { grid-template-columns: repeat(3, 1fr); }
    .tm-tools-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 991px) {
    .tm-tools-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 767px) {
    .tm-stats-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
    /* Mobile: Tabs 2 per row, Page list spans full width */
    .tm-stats-grid { 
        grid-template-columns: repeat(2, 1fr); 
        gap: 8px;
    }
    /* Make the 5th card (Page List) span both columns so it looks neat */
    .tm-stats-grid > .no-click {
        grid-column: span 2;
    }
    
    .tm-stat-card { padding: 12px 14px; gap: 10px; }
    .tm-stat-icon { width: 36px; height: 36px; font-size: 16px; }
    .tm-stat-val { font-size: 16px; }
    .tm-stat-label { font-size: 9px; }

    /* Mobile: Tools Grid 1 per row */
    .tm-tools-grid { grid-template-columns: 1fr; }
}
</style>

<div class="page-header">
    <h1><i class="bi bi-grid-3x3-gap-fill" style="color:var(--brand);"></i> Tools Management</h1>
    <div class="breadcrumb">
        <a href="/admin/dashboard">Dashboard</a>
        <i class="bi bi-chevron-right"></i> 
        <span>Tools Management</span>
    </div>
</div>

<!-- TOP STAT CARDS (TABS) -->
<div class="tm-stats-grid">
    <div class="tm-stat-card active" style="--sc-color:#25ABE1;" onclick="tmFilter('all', this)">
        <div class="tm-stat-icon" style="background:#e8f6fd;color:#25ABE1;"><i class="bi bi-grid-3x3-gap-fill"></i></div>
        <div class="tm-stat-info">
            <div class="tm-stat-val"><?= $allCount ?></div>
            <div class="tm-stat-label">All Tools</div>
        </div>
    </div>
    
    <div class="tm-stat-card" style="--sc-color:#10b981;" onclick="tmFilter('access', this)">
        <div class="tm-stat-icon" style="background:#dcfce7;color:#10b981;"><i class="bi bi-key-fill"></i></div>
        <div class="tm-stat-info">
            <div class="tm-stat-val"><?= $accessCount ?></div>
            <div class="tm-stat-label">Access Tools</div>
        </div>
    </div>
    
    <div class="tm-stat-card" style="--sc-color:#FBA504;" onclick="tmFilter('free', this)">
        <div class="tm-stat-icon" style="background:#fff4e0;color:#FBA504;"><i class="bi bi-gift-fill"></i></div>
        <div class="tm-stat-info">
            <div class="tm-stat-val"><?= $freeCount ?></div>
            <div class="tm-stat-label">Free Tools</div>
        </div>
    </div>
    
    <div class="tm-stat-card" style="--sc-color:#8b5cf6;" onclick="tmFilter('premium', this)">
        <div class="tm-stat-icon" style="background:#f5f3ff;color:#8b5cf6;"><i class="bi bi-star-fill"></i></div>
        <div class="tm-stat-info">
            <div class="tm-stat-val"><?= $premiumCount ?></div>
            <div class="tm-stat-label">Premium Tools</div>
        </div>
    </div>
    
    <div class="tm-stat-card no-click" style="--sc-color:#6c757d;">
        <div class="tm-stat-icon" style="background:#f4f7fb;color:#6c757d;"><i class="bi bi-list-ol"></i></div>
        <div class="tm-stat-info">
            <div class="tm-stat-val" style="color:#1a1a2e;"><span id="tmCurrentPage">1</span>/<span id="tmTotalPages">1</span></div>
            <div class="tm-stat-label">Page List</div>
        </div>
    </div>
</div>

<!-- TOOLS GRID -->
<div class="tm-tools-grid" id="tmToolsGrid">
    <div class="tm-tools-empty" id="tmEmptyState">
        <i class="bi bi-grid-3x3-gap" style="font-size:48px;display:block;margin-bottom:12px;opacity:0.3;"></i>
        No tools found in this category.
    </div>

    <?php foreach ($cards as $card):
        $cc        = htmlspecialchars($card['color'] ?? '#25ABE1');
        $ccBg      = $cc . '1e'; // ~12% opacity hex for background
        $toolType  = $card['tool_type'];
        $hasAccess = $card['has_access'];
    ?>
    <div class="tm-tool-card" 
         data-type="<?= htmlspecialchars($toolType) ?>" 
         data-access="<?= $hasAccess ?>" 
         style="--card-color:<?= $cc ?>;--card-bg:<?= $ccBg ?>;">
        
        <!-- Access Key Icon (Top Left) -->
        <?php if ($hasAccess): ?>
        <div class="tm-access-key" title="You have access">
            <i class="bi bi-key-fill"></i>
        </div>
        <?php endif; ?>

        <!-- Premium Lock Icon (Top Right) -->
        <?php if ($toolType === 'premium'): ?>
        <div class="tm-premium-lock" title="Premium Tool">
            <i class="bi bi-lock-fill"></i>
        </div>
        <?php endif; ?>

        <div class="tm-tool-icon-area">
            <i class="bi <?= htmlspecialchars($card['icon'] ?? 'bi-tools') ?>"></i>
        </div>
        <div class="tm-tool-card-body">
            <h3><?= htmlspecialchars($card['title']) ?></h3>
            <p><?= htmlspecialchars($card['description'] ?? '') ?></p>
        </div>
        
        <!-- target="_blank" guarantees link opens in a new tab -->
        <a href="<?= htmlspecialchars($card['link'] ?? '#') ?>" class="tm-tool-btn" target="_blank" rel="noopener noreferrer">
            Use Tool <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<!-- PAGINATION WRAPPER -->
<div class="tm-pagination" id="tmPagination"></div>

<script>
// ============================================================
// FILTERING & PAGINATION LOGIC (16 Cards per page)
// ============================================================
var ITEMS_PER_PAGE = 16;
var currentPage    = 1;
var currentFilter  = 'all';
var allCards       = Array.from(document.querySelectorAll('.tm-tool-card'));

function tmFilter(filter, clickedCard) {
    // UI Update for Tabs
    document.querySelectorAll('.tm-stat-card:not(.no-click)').forEach(function(c){
        c.classList.remove('active');
    });
    if (clickedCard) clickedCard.classList.add('active');

    currentFilter = filter;
    currentPage   = 1;
    tmRender();
}

function tmRender() {
    var visibleCards = [];

    // Filter Logic
    allCards.forEach(function(card) {
        var type   = card.getAttribute('data-type');
        var access = card.getAttribute('data-access');
        var show   = false;

        if (currentFilter === 'all')     show = true;
        if (currentFilter === 'free')    show = (type === 'free');
        if (currentFilter === 'premium') show = (type === 'premium');
        if (currentFilter === 'access')  show = (access === '1');

        if (show) visibleCards.push(card);
        card.style.display = 'none'; // Hide all initially
    });

    // Empty State
    document.getElementById('tmEmptyState').style.display = (visibleCards.length === 0) ? 'block' : 'none';

    // Pagination Logic
    var totalPages = Math.max(1, Math.ceil(visibleCards.length / ITEMS_PER_PAGE));
    if (currentPage > totalPages) currentPage = totalPages;

    var start = (currentPage - 1) * ITEMS_PER_PAGE;
    var end   = start + ITEMS_PER_PAGE;

    // Show only cards for the current page
    visibleCards.forEach(function(card, index) {
        if (index >= start && index < end) {
            card.style.display = 'flex';
        }
    });

    // Update Page List Card
    document.getElementById('tmCurrentPage').textContent = currentPage;
    document.getElementById('tmTotalPages').textContent  = totalPages;

    // Render Pagination Buttons
    tmRenderPaginationButtons(totalPages);
}

function tmRenderPaginationButtons(totalPages) {
    var pagContainer = document.getElementById('tmPagination');
    if (totalPages <= 1) {
        pagContainer.style.display = 'none';
        return;
    }
    
    pagContainer.style.display = 'flex';
    var html = '';

    // Prev Button
    html += '<button class="tm-page-btn" onclick="tmGoPage('+(currentPage-1)+')" '+(currentPage===1?'disabled':'')+'><i class="bi bi-chevron-left"></i></button>';

    // Page Numbers
    for (var i = 1; i <= totalPages; i++) {
        html += '<button class="tm-page-btn '+(i===currentPage?'active':'')+'" onclick="tmGoPage('+i+')">'+i+'</button>';
    }

    // Next Button
    html += '<button class="tm-page-btn" onclick="tmGoPage('+(currentPage+1)+')" '+(currentPage===totalPages?'disabled':'')+'><i class="bi bi-chevron-right"></i></button>';

    pagContainer.innerHTML = html;
}

function tmGoPage(page) {
    currentPage = page;
    tmRender();
    window.scrollTo({ top: 0, behavior: 'smooth' }); // Scroll to top smoothly
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    tmRender();
});
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>