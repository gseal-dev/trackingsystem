<?php $__env->startSection('title', 'Admin History'); ?>

<?php $__env->startPush('head'); ?>
<style>
  .search-box {
    position: relative;
    max-width: 320px;
    width: 100%;
  }

  .search-box input {
    padding-left: 2.5rem;
    height: 44px;
  }

  .search-box i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
  }

  /* Reduce row height in history table */
  table.table-sm tbody tr {
    height: 3rem !important;
  }
  table.table-sm tbody td,
  table.table-sm tbody th {
    padding: 0.2rem 0.5rem !important;
    vertical-align: middle !important;
    line-height: 1.2 !important;
  }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="dashboard-shell">
  <div class="dashboard-container wide">
    <div class="page-card">
      <div class="page-card-header"><i class="bi bi-clock-history"></i> Document History</div>
      <div class="section-header">
        <div>
          <p class="text-muted">View document transaction history</p>
        </div>
      </div>

      <div class="table-toolbar" style="margin-bottom: 1.5rem;">
        <form method="GET" action="<?php echo e(route('admin.userManagement.history')); ?>" class="d-flex gap-2 flex-wrap align-items-center w-100">
          <div class="search-box flex-grow-1" style="max-width: 250px;">
            <i class="bi bi-search"></i>
            <input type="text" name="search" class="form-control" placeholder="Search history..." value="<?php echo e(request('search')); ?>">
          </div>
          <select name="year" class="form-select" style="width: 120px;" onchange="this.form.submit()">
            <option value="">All Years</option>
            <?php for($y = 2017; $y <= 2026; $y++): ?>
              <option value="<?php echo e($y); ?>" <?php echo e(request('year') == $y ? 'selected' : ''); ?>><?php echo e($y); ?></option>
            <?php endfor; ?>
          </select>
          <select name="month" class="form-select" style="width: 140px;" onchange="this.form.submit()">
            <option value="">All Months</option>
            <?php for($m = 1; $m <= 12; $m++): ?>
              <option value="<?php echo e($m); ?>" <?php echo e(request('month') == $m ? 'selected' : ''); ?>><?php echo e(date('F', mktime(0, 0, 0, $m, 1))); ?></option>
            <?php endfor; ?>
          </select>
          <select name="day" class="form-select" style="width: 110px;" onchange="this.form.submit()">
            <option value="">All Days</option>
            <?php for($d = 1; $d <= 31; $d++): ?>
              <option value="<?php echo e($d); ?>" <?php echo e(request('day') == $d ? 'selected' : ''); ?>>Day <?php echo e($d); ?></option>
            <?php endfor; ?>
          </select>
          <?php if(request('search') || request('year') || request('month') || request('day')): ?>
            <a href="<?php echo e(route('admin.userManagement.history')); ?>" class="btn btn-outline-secondary px-3 py-2" style="border-radius: 50px;">Reset</a>
          <?php endif; ?>
          <?php echo $__env->make('partials.per-page-select', ['paginator' => $histories, 'id' => 'history-per-page'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
      </div>

      <div class="border rounded-2 overflow-hidden" style="margin-top: 1rem;">
        <div class="table-responsive">
        <table class="table table-hover table-sm align-middle">
          <thead class="bg-light">
            <tr>
              <th class="border-0">Reference Number</th>
              <th class="border-0">From Office</th>
              <th class="border-0">Type</th>
              <th class="border-0">Subject</th>
              <th class="border-0">Action</th>
              <th class="border-0">User</th>
              <th class="border-0">Timestamp</th>
            </tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr>
                <td class="fw-bold"><?php echo e($history->document?->documentNo ?? '-'); ?></td>
                <td><?php echo e($history->document?->department?->depName ?? '-'); ?></td>
                <td><span class="badge bg-light text-dark border"><?php echo e($history->document?->documentType ?? '-'); ?></span></td>
                <td><?php echo e($history->document?->title ?? '-'); ?></td>
                <td><?php echo e($history->action ?? '-'); ?></td>
                <td>
                  <?php
                      $user = $history->user;
                      $name = '';
                      if ($user) {
                          $firstName = trim($user->firstName ?? '');
                          $lastName = trim($user->lastName ?? '');
                          if ($firstName || $lastName) {
                              $name = trim($firstName . ' ' . $lastName);
                          }
                          if (!$name) {
                              $name = $user->username ?? 'Unknown';
                          }
                      } else {
                          $name = 'Unknown';
                      }
                      echo e($name);
                  ?>
                </td>
                <td class="text-muted"><?php echo e($history->created_at->timezone(\App\Models\Document::DISPLAY_TIMEZONE)->format('F d, Y \\a\\t h:i A')); ?></td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  <i class="bi bi-folder-x display-4 mb-3 d-block"></i>
                  No history records found.
                </tr>
              <?php endif; ?>
          </tbody>
        </table>
        </div>
      </div>

      <?php echo $__env->make('partials.list-pager', ['paginator' => $histories, 'noun' => 'records'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DPWH\Desktop\DTS\trackingsystem\dts\resources\views/admin/UserManagement/history.blade.php ENDPATH**/ ?>