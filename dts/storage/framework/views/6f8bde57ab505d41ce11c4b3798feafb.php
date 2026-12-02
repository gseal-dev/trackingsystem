<?php $__env->startSection('title', 'Staff Documents List'); ?>

<?php $__env->startPush('head'); ?>
<style>



  .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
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
    max-width: 400px;
    width: 100%;
  }

  .search-box input, .form-select {
    border-radius: 50px !important;
    border-color: #cbd5e1;
  }

  .search-box input {
    padding-left: 2.75rem;
    height: 48px;
  }

  .form-select {
    height: 48px;
    padding-left: 1.25rem;
  }

  .search-box i {
    position: absolute;
    left: 1.25rem;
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

  .btn-action.btn-delete:hover {
    background: #fee2e2;
    border-color: #fecaca;
    color: #dc2626;
  }

  .btn-create {
    background: #ea3a14;
    color: #fff;
    padding: 0.625rem 1.25rem;
    border-radius: 12px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.82rem;
    letter-spacing: 0.04em;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: background 0.2s;
  }

  .btn-create:hover {
    background: #1f2937;
    color: #fff;
  }

  .table th {
    text-transform: uppercase;
    font-size: 0.82rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    color: #374151;
    background-color: #f8fafc !important;
    padding: 0.5rem 1rem !important;
    border-bottom: 2px solid #e5e7eb !important;
  }

  .table td {
    padding: 0.2rem 1rem !important;
  }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="dashboard-shell">
  <div class="dashboard-container wide">
      <div class="page-card">
        <div class="page-card-header"><i class="bi bi-folder2-open"></i> Documents List</div>
        <div class="section-header">
          <div>
            <p class="text-muted">Manage and track all registered documents</p>
          </div>
          <div class="d-flex gap-2 align-items-center flex-wrap">
            <a href="<?php echo e(route('staff.documents.export', request()->only(['year', 'month', 'day', 'q']))); ?>" class="btn btn-outline-success fw-bold px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2" id="export-documents-btn" style="border-width: 2px;" title="Exports every document matching the current filters">
              <i class="bi bi-file-earmark-spreadsheet"></i>
              <span>Export Excel</span>
            </a>
          </div>
        </div>

        <div class="table-toolbar">
          <form method="GET" action="<?php echo e(route('staff.documents')); ?>" class="w-100">
            <div class="search-box w-100 mb-3" style="max-width: 100%;">
              <i class="bi bi-search"></i>
              <input type="text" id="staff-record-search" name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Search by reference number, subject, etc..." style="max-width: 100%;" autocomplete="off">
            </div>
            <div class="d-flex gap-2 flex-wrap align-items-center">
              <select name="year" class="form-select" style="width: 160px;" onchange="this.form.submit()">
                <option value="">Year: All</option>
                <?php for($y = 2017; $y <= 2026; $y++): ?>
                  <option value="<?php echo e($y); ?>" <?php echo e(request('year') == $y ? 'selected' : ''); ?>><?php echo e($y); ?></option>
                <?php endfor; ?>
              </select>
              <select name="month" class="form-select" style="width: 160px;" onchange="this.form.submit()">
                <option value="">Month: All</option>
                <?php for($m = 1; $m <= 12; $m++): ?>
                  <option value="<?php echo e($m); ?>" <?php echo e(request('month') == $m ? 'selected' : ''); ?>><?php echo e(date('F', mktime(0, 0, 0, $m, 1))); ?></option>
                <?php endfor; ?>
              </select>
              <select name="day" class="form-select" style="width: 140px;" onchange="this.form.submit()">
                <option value="">Day: All</option>
                <?php for($d = 1; $d <= 31; $d++): ?>
                  <option value="<?php echo e($d); ?>" <?php echo e(request('day') == $d ? 'selected' : ''); ?>>Day <?php echo e($d); ?></option>
                <?php endfor; ?>
              </select>
              <?php if(request('year') || request('month') || request('day') || request('q')): ?>
                <a href="<?php echo e(route('staff.documents')); ?>" class="btn btn-outline-secondary px-4 py-2" style="border-radius: 50px;">Reset</a>
              <?php endif; ?>
              <div class="ms-auto d-flex align-items-center gap-2">
                <label for="per-page" class="small text-muted mb-0">Rows per page</label>
                <select name="per_page" id="per-page" class="form-select" style="width: 90px;" onchange="this.form.submit()">
                  <?php $__currentLoopData = \App\Support\DocumentList::PER_PAGE_OPTIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($n); ?>" <?php echo e($documents->perPage() == $n ? 'selected' : ''); ?>><?php echo e($n); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>
          </form>
        </div>

        <p class="text-muted small fst-italic mb-3">*Project information, documents, and records are continuously being tracked. Thank you for your patience.*</p>

        <div class="mb-3" id="staff-docs-count" data-live-refresh>
          <div class="d-inline-flex align-items-center px-4 py-2 text-white fw-bold shadow-sm" style="background-color: #ea3a14; border-radius: 50px; font-size: 0.9rem;">
            <i class="bi bi-file-earmark-text-fill me-2"></i> <?php echo e(number_format($documents->total())); ?> Documents Found
          </div>
        </div>

        <div class="border rounded-2 overflow-hidden">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="bg-light">
                <tr>
                  <th>Reference Number</th>
                  <th>From Office</th>
                  <th>Type</th>
                  <th>Subject</th>
                  <th>Date</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
            <tbody id="staff-records-body" data-live-refresh>
              <?php $__empty_1 = true; $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td class="fw-bold"><?php echo e($document->documentNo); ?></td>
                  <td><?php echo e($document->department->depName ?? '-'); ?></td>
                  <td style="text-transform: uppercase;"><?php echo e($document->documentType); ?></td>
                  <td><?php echo e($document->title); ?></td>
                  <td class="text-muted"><?php echo e($document->documentDate ? \Carbon\Carbon::parse($document->documentDate)->format('F d, Y') : $document->created_at?->format('F d, Y')); ?></td>
                  <td>
                    <div class="actions-cell justify-content-end">
                      <button type="button" class="btn-action" title="View details" data-doc-view="<?php echo e(json_encode($document->viewData())); ?>">
                    <i class="bi bi-eye"></i>
                  </button>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="6" class="text-center py-5 text-muted">
                    <i class="bi bi-folder-x display-4 mb-3 d-block"></i>
                    No records found.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        </div>

        <div id="staff-docs-pager" data-live-refresh>
          <?php echo $__env->make('partials.documents-pager', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
      </div>
    </div>
  </div>

<?php echo $__env->make('partials.document-view-modal', ['canEdit' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('partials.document-edit-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  // Search runs on the server (it has to look through every page, not just the 25 rows on screen)
  (function () {
    const input = document.getElementById('staff-record-search');
    let timer = null;
    input.addEventListener('input', function () {
      clearTimeout(timer);
      timer = setTimeout(function () { input.form.submit(); }, 450);
    });
    if (input.value) {
      input.focus({ preventScroll: true });
      input.setSelectionRange(input.value.length, input.value.length);
    }
  })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DPWH\Desktop\DTS\trackingsystem\dts\resources\views/staff/documents.blade.php ENDPATH**/ ?>