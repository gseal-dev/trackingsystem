
<?php if($paginator->total() > 0): ?>
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
    <div class="text-muted small">Showing <?php echo e(number_format($paginator->firstItem())); ?>&ndash;<?php echo e(number_format($paginator->lastItem())); ?> of <?php echo e(number_format($paginator->total())); ?> <?php echo e($noun); ?></div>
    <?php echo e($paginator->onEachSide(1)->links('partials.pagination')); ?>

  </div>
<?php endif; ?>
<?php /**PATH C:\Users\DPWH\Desktop\DTS\trackingsystem\dts\resources\views/partials/list-pager.blade.php ENDPATH**/ ?>