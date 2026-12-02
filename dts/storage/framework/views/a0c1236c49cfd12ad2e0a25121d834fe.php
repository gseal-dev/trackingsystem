
<div class="ms-auto d-flex align-items-center gap-2">
  <label for="<?php echo e($id); ?>" class="small text-muted mb-0">Rows per page</label>
  <select name="per_page" id="<?php echo e($id); ?>" class="form-select" style="width: 90px;" onchange="this.form.submit()">
    <?php $__currentLoopData = \App\Support\Paging::PER_PAGE_OPTIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <option value="<?php echo e($n); ?>" <?php echo e($paginator->perPage() == $n ? 'selected' : ''); ?>><?php echo e($n); ?></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </select>
</div>
<?php /**PATH C:\Users\DPWH\Desktop\DTS\trackingsystem\dts\resources\views/partials/per-page-select.blade.php ENDPATH**/ ?>