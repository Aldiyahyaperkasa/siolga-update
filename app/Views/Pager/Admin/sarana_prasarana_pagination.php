<?php
if (!isset($pager) || !$pager) return;

$group = $group ?? 'sarana_prasarana';

$currentPage = $pager->getCurrentPageNumber();
$totalPages  = $pager->getPageCount();
$surroundCount = 1;

function page_url_for($page, $groupName = 'sarana_prasarana') {
    $pageParam = 'page_' . $groupName;
    $qs = $_GET ?? [];
    if ($page === 1) {
        unset($qs[$pageParam]);
    } else {
        $qs[$pageParam] = $page;    
    }
    $base = current_url(); 
    $query = http_build_query($qs);
    return $base . ($query ? '?'.$query : '');
}
?>

<?php if ($totalPages > 1): ?>
<nav aria-label="Page navigation">
    <ul class="pagination pagination-sm justify-content-center mb-0">

        <!-- Pertama -->
        <li class="page-item <?= ($currentPage > 1) ? '' : 'disabled' ?>">
            <a class="page-link" href="<?= ($currentPage > 1) ? esc(page_url_for(1, $group)) : '#' ?>" tabindex="-1">
                <span class="icon">&laquo;&laquo;</span>
                <span class="text">Pertama</span>
            </a>
        </li>

        <!-- Sebelumnya -->
        <li class="page-item <?= ($currentPage > 1) ? '' : 'disabled' ?>">
            <a class="page-link" href="<?= ($currentPage > 1) ? esc(page_url_for($currentPage - 1, $group)) : '#' ?>" tabindex="-1">
                <span class="icon">&laquo;</span>
                <span class="text">Sebelumnya</span>
            </a>
        </li>

        <!-- Nomor halaman (surround) -->
        <?php
        $start = max(1, $currentPage - $surroundCount);
        $end   = min($totalPages, $currentPage + $surroundCount);

        for ($page = $start; $page <= $end; $page++):
            $isActive = ($page === $currentPage);
        ?>
            <li class="page-item <?= $isActive ? 'active' : '' ?>">
                <a class="page-link" href="<?= esc(page_url_for($page, $group)) ?>"><?= $page ?></a>
            </li>
        <?php endfor; ?>

        <!-- Selanjutnya -->
        <li class="page-item <?= ($currentPage < $totalPages) ? '' : 'disabled' ?>">
            <a class="page-link" href="<?= ($currentPage < $totalPages) ? esc(page_url_for($currentPage + 1, $group)) : '#' ?>">
                <span class="text">Selanjutnya</span>
                <span class="icon">&raquo;</span>
            </a>
        </li>

        <!-- Terakhir -->
        <li class="page-item <?= ($currentPage < $totalPages) ? '' : 'disabled' ?>">
            <a class="page-link" href="<?= ($currentPage < $totalPages) ? esc(page_url_for($totalPages, $group)) : '#' ?>">
                <span class="text">Terakhir</span>
                <span class="icon">&raquo;&raquo;</span>
            </a>
        </li>

    </ul>
</nav>
<?php endif; ?>

<style>
.pagination {
    --kutim-blue: #2F3A8C;
    --kutim-orange: #FF7F00;    
}

.pagination .page-link {
    color: var(--kutim-blue);
    font-weight: 600;
    border: 1px solid #ddd;
    background-color: #fff;
    margin: 0 4px;
    border-radius: 6px;
    transition: all 0.22s ease-in-out;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 10px;
    text-decoration: none;
}

.pagination .page-link:hover {
    background-color: var(--kutim-orange);
    color: #fff !important;
    border-color: var(--kutim-orange);
    transform: translateY(-2px);
}

.pagination .active .page-link {
    background-color: var(--kutim-blue);
    color: #fff !important;
    border-color: var(--kutim-blue);
    box-shadow: 0 6px 18px rgba(47,58,140,0.15);
    transform: scale(1.04);
}

.pagination .disabled .page-link {
    color: #9aa0ad !important;
    background-color: #f5f6f8 !important;
    border-color: #e9ecef !important;
    pointer-events: none;
    opacity: 0.85;
}

@media (max-width: 768px) {
    .pagination .text { display: none; }
    .pagination .icon { font-size: 14px; display: inline-block; }
    .pagination .page-link { padding: 6px 8px; min-width: 36px; justify-content: center; }
}

@media (max-width: 480px) {
    .pagination .page-link { font-size: 12px; padding: 4px 6px; border-radius: 4px; }
}
</style>
