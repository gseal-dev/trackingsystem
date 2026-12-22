<?php $__env->startSection('title', 'Staff History'); ?>

<?php $__env->startPush('head'); ?>
<style>


  .staff-layout {
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 2rem;
    align-items: start;
  }

  .staff-sidebar {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    padding: 1.5rem;
    position: sticky;
    top: 2rem;
  }

  .staff-nav-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }

  .staff-nav-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    color: #4b5563;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s;
  }

  .staff-nav-link:hover {
    background: #f3f4f6;
    color: #111827;
  }

  .staff-nav-link.active {
    background: #001253;
    color: #fff;
  }


  .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    /* margin-bottom: 2rem; */
    flex-wrap: wrap;
    gap: 1rem;
  }

  .section-title {
    font-size: 1.875rem;
    font-weight: 800;
    letter-spacing: -0.025em;
    margin: 0;
  }

  .table-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    gap: 1rem;
    flex-wrap: wrap;
  }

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

  .actions-cell {
    display: flex;
    gap: 0.5rem;
  }

  .btn-action {
    width: 36px;
    height: 36px;
    padding: 0;
    display: grid;
    place-items: center;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    background: #fff;
    color: #4b5563;
    transition: all 0.2s;
  }

  .btn-action:hover {
    background: #f9fafb;
    border-color: #d1d5db;
    color: #111827;
  }

  .table th {
    text-transform: uppercase;
    font-size: 0.78rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    color: #646771;
  }

  @media (max-width: 1024px) {
    .staff-layout {
      grid-template-columns: 1fr;
    }
    .staff-sidebar {
      position: static;
    }
    .staff-nav-list {
      flex-direction: row;
      overflow-x: auto;
    }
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

        <div class="table-toolbar">
          <form method="GET" action="<?php echo e(route('staff.history')); ?>" class="d-flex gap-2 flex-wrap align-items-center w-100">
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
              <a href="<?php echo e(route('staff.history')); ?>" class="btn btn-outline-secondary px-3 py-2" style="border-radius: 50px;">Reset</a>
            <?php endif; ?>
            <?php echo $__env->make('partials.per-page-select', ['paginator' => $histories, 'id' => 'history-per-page'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </form>
        </div>

        <div class="border rounded-2 overflow-hidden">
          <div class="table-responsive">
          <table class="table table-hover table-sm align-middle">
            <thead class="bg-light">
              <tr>
                <th class="border-0">Reference Number</th>
                <th class="border-0">From Office</th>
                <th class="border-0">Type</th>
                <th class="border-0">Subject</th>
                <th class="border-0">Date</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td class="fw-bold"><?php echo e($history->document->documentNo ?? '-'); ?></td>
                  <td><?php echo e($history->document->department->depName ?? '-'); ?></td>
                  <td><span class="badge bg-light text-dark border"><?php echo e($history->document->documentType ?? '-'); ?></span></td>
                  <td><?php echo e($history->document->title ?? '-'); ?></td>
                  <td class="text-muted"><?php echo e($history->document?->documentDate ? \Carbon\Carbon::parse($history->document->documentDate)->format('F d, Y') : $history->created_at?->format('F d, Y')); ?></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="5" class="text-center py-5 text-muted">
                    <i class="bi bi-folder-x display-4 mb-3 d-block"></i>
                    No history records found.
                  </td>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DPWH\Desktop\DTS\trackingsystem\dts\resources\views/staff/history.blade.php ENDPATH**/ ?>