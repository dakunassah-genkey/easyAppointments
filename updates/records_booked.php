<?php extend('layouts/backend_layout'); ?>

<?php section('content'); ?>
<div class="container-fluid backend-page">
    <div class="row">
        <div class="col-md-12">
            <div class="page-header d-flex justify-content-between align-items-center mb-3">
                <h3><i class="fas fa-check-double me-2 text-success"></i>Booked Records Archive</h3>
                <div class="header-actions">
                    <a href="<?= site_url('records') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to Pending
                    </a>
                </div>
            </div>

            <div class="card p-3 mb-3 shadow-sm border-0">
                <form action="<?= site_url('records/booked') ?>" method="get" class="row g-2">
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" 
                                   value="<?= htmlspecialchars($search_val ?? '') ?>" 
                                   placeholder="Search by name, email, or service...">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            <?php if (!empty($search_val)): ?>
                                <a href="<?= site_url('records/booked') ?>" class="btn btn-outline-secondary">Clear</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive card p-3 shadow-sm border-0">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Reference</th>
                            <th>Customer</th>
                            <th>Service Info</th>
                            <th>Appointment Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($booked_items)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-archive d-block mb-2" style="font-size: 2rem; opacity: 0.3;"></i>
                                    No records found matching your criteria.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($booked_items as $item): ?>
                            <tr>
                                <td><code class="text-primary fw-bold"><?= $item['reference'] ?></code></td>
                                <td>
                                    <div class="fw-bold"><?= $item['first_name'] . ' ' . $item['last_name'] ?></div>
                                    <small class="text-muted"><?= $item['email'] ?></small>
                                </td>
                                <td>
                                    <span class="badge badge-outline-secondary text-dark border">
                                        <?= $item['service_name'] ?? 'General Service' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="text-nowrap">
                                        <i class="far fa-calendar-alt me-1 text-primary"></i> 
                                        <?= !empty($item['start_datetime']) ? date('M d, Y - H:i', strtotime($item['start_datetime'])) : 'N/A' ?>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <a href="<?= site_url('calendar/index/' . $item['hash']) ?>" 
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit in Calendar">
                                            <i class="fas fa-calendar-check me-1"></i> Edit
                                        </a>

                                        <a href="<?= site_url('records/delete_and_reset/' . $item['appointment_id']) ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Are you sure? This will DELETE the appointment from the calendar and move the record back to the Book List.')">
                                            <i class="fas fa-undo me-1"></i> Reset
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php end_section('content'); ?>