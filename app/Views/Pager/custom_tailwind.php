<?php
if (!isset($pager) || !$pager) return;

$group = $group ?? 'default';
$currentPage = $pager->getCurrentPage($group);
$lastPage = $pager->getPageCount($group);

$prevPage = $currentPage > 1 ? $currentPage - 1 : null;
$nextPage = $currentPage < $lastPage ? $currentPage + 1 : null;

$surroundCount = 1;
$start = max(1, $currentPage - $surroundCount);
$end = min($lastPage, $currentPage + $surroundCount);
?>

<nav role="navigation" aria-label="Navigasi Pagination"
     class="flex justify-center my-6 px-2 overflow-x-auto scrollbar-hide">
    <ul class="inline-flex flex-nowrap items-center gap-1 sm:gap-2 bg-white shadow-md rounded-xl border border-gray-200 px-1 py-1 text-xs sm:text-sm md:text-base">

        <!-- Tombol Pertama -->
        <li>
            <?php if ($currentPage > 1): ?>
                <a href="<?= $pager->getPageURI(1, $group) ?>"
                   class="flex items-center justify-center px-2 sm:px-3 py-2 bg-white text-[#2F3A8C] font-semibold rounded-l-lg border border-gray-200 
                          hover:bg-gradient-to-r hover:from-[#2F3A8C] hover:to-[#FF6A3D] hover:text-white transition-all duration-300">
                    <span class="block sm:hidden">&laquo;</span>
                    <span class="hidden sm:block">&laquo; Pertama</span>
                </a>
            <?php else: ?>
                <span class="flex items-center justify-center px-2 sm:px-3 py-2 bg-gray-100 text-gray-400 font-semibold rounded-l-lg border border-gray-200 cursor-not-allowed">
                    <span class="block sm:hidden">&laquo;</span>
                    <span class="hidden sm:block">&laquo; Pertama</span>
                </span>
            <?php endif; ?>
        </li>

        <!-- Tombol Sebelumnya -->
        <li>
            <?php if ($prevPage): ?>
                <a href="<?= $pager->getPageURI($prevPage, $group) ?>"
                   class="flex items-center justify-center px-2 sm:px-3 py-2 bg-white text-[#2F3A8C] font-semibold border border-gray-200 
                          hover:bg-gradient-to-r hover:from-[#2F3A8C] hover:to-[#FF6A3D] hover:text-white transition-all duration-300">
                    <span class="block sm:hidden">&lsaquo;</span>
                    <span class="hidden sm:block">&lsaquo; Sebelumnya</span>
                </a>
            <?php else: ?>
                <span class="flex items-center justify-center px-2 sm:px-3 py-2 bg-gray-100 text-gray-400 font-semibold border border-gray-200 cursor-not-allowed">
                    <span class="block sm:hidden">&lsaquo;</span>
                    <span class="hidden sm:block">&lsaquo; Sebelumnya</span>
                </span>
            <?php endif; ?>
        </li>

        <!-- Nomor Halaman (dinamis, responsive) -->
        <?php for ($i = $start; $i <= $end; $i++): ?>
            <li>
                <?php if ($i == $currentPage): ?>
                    <span class="flex items-center justify-center px-3 sm:px-4 py-2 bg-gradient-to-r from-[#2F3A8C] to-[#FF6A3D] text-white font-semibold 
                                 border border-gray-200 shadow-md rounded-md">
                        <?= $i ?>
                    </span>
                <?php else: ?>
                    <a href="<?= $pager->getPageURI($i, $group) ?>"
                       class="flex items-center justify-center px-3 sm:px-4 py-2 bg-white text-[#2F3A8C] font-semibold border border-gray-200 rounded-md 
                              hover:bg-gradient-to-r hover:from-[#2F3A8C] hover:to-[#FF6A3D] hover:text-white transition-all duration-300">
                        <?= $i ?>
                    </a>
                <?php endif; ?>
            </li>
        <?php endfor; ?>

        <!-- Tombol Selanjutnya -->
        <li>
            <?php if ($nextPage): ?>
                <a href="<?= $pager->getPageURI($nextPage, $group) ?>"
                   class="flex items-center justify-center px-2 sm:px-3 py-2 bg-white text-[#2F3A8C] font-semibold border border-gray-200 
                          hover:bg-gradient-to-r hover:from-[#2F3A8C] hover:to-[#FF6A3D] hover:text-white transition-all duration-300">
                    <span class="block sm:hidden">&rsaquo;</span>
                    <span class="hidden sm:block">Selanjutnya &rsaquo;</span>
                </a>
            <?php else: ?>
                <span class="flex items-center justify-center px-2 sm:px-3 py-2 bg-gray-100 text-gray-400 font-semibold border border-gray-200 cursor-not-allowed">
                    <span class="block sm:hidden">&rsaquo;</span>
                    <span class="hidden sm:block">Selanjutnya &rsaquo;</span>
                </span>
            <?php endif; ?>
        </li>

        <!-- Tombol Terakhir -->
        <li>
            <?php if ($currentPage < $lastPage): ?>
                <a href="<?= $pager->getPageURI($lastPage, $group) ?>"
                   class="flex items-center justify-center px-2 sm:px-3 py-2 bg-white text-[#2F3A8C] font-semibold rounded-r-lg border border-gray-200 
                          hover:bg-gradient-to-r hover:from-[#2F3A8C] hover:to-[#FF6A3D] hover:text-white transition-all duration-300">
                    <span class="block sm:hidden">&raquo;</span>
                    <span class="hidden sm:block">Terakhir &raquo;</span>
                </a>
            <?php else: ?>
                <span class="flex items-center justify-center px-2 sm:px-3 py-2 bg-gray-100 text-gray-400 font-semibold rounded-r-lg border border-gray-200 cursor-not-allowed">
                    <span class="block sm:hidden">&raquo;</span>
                    <span class="hidden sm:block">Terakhir &raquo;</span>
                </span>
            <?php endif; ?>
        </li>
    </ul>
</nav>

<style>
.scrollbar-hide::-webkit-scrollbar {
  display: none;
}
.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

@media (max-width: 480px) {
  nav ul {
    gap: 0.2rem !important;
    font-size: 10px !important;
  }
  nav a, nav span {
    padding: 6px 8px !important;
    border-radius: 6px !important;
  }
}

@media (max-width: 360px) {
  nav ul {
    gap: 0.15rem !important;
    font-size: 9px !important;
  }
  nav a, nav span {
    padding: 5px 6px !important;
  }
}
</style>
