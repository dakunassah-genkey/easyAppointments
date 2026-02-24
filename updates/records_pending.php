<?php extend('layouts/backend_layout'); ?>

<?php section('content'); ?>
<div class="container-fluid backend-page">
    <div class="row">
        <div class="col-md-12">
            <div class="page-header d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0"><i class="fas fa-list me-2"></i>Pending Book List</h3>
                <a href="<?= site_url('records/booked') ?>" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-archive me-1"></i> View Booked Archive
                </a>
            </div>

            <div class="card p-3 mb-4 shadow-sm border-0">
                <form action="<?= site_url('records') ?>" method="get" class="row g-2">
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" 
                                   value="<?= htmlspecialchars($search_val ?? '') ?>" 
                                   placeholder="Search by name, email, or reference...">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search me-1"></i> Search
                            </button>
                            <?php if (!empty($search_val)): ?>
                                <a href="<?= site_url('records') ?>" class="btn btn-outline-secondary">Clear</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
            
            <?php 
                $current_user_id = (int)session('user_id'); 
            ?>

            <?php if (empty($records)): ?>
                <div class="alert alert-info shadow-sm">
                    <i class="fas fa-info-circle me-2"></i> No pending records found.
                </div>
            <?php endif; ?>

            <?php foreach ($records as $index => $record): ?>
            <?php 
               $is_locked_by_other = ($record['status'] === 'locked' && $record['locked_by'] != $current_user_id);
               $is_locked_by_me = ($record['status'] === 'locked' && $record['locked_by'] == $current_user_id);
            ?>

            <div class="card mb-3 shadow-sm border-0 <?= $is_locked_by_other ? 'opacity-75' : '' ?>" data-record-id="<?= $record['id'] ?>">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="badge-container">
                            <span class="badge bg-info text-dark mb-2"><?= $record['reference'] ?></span>
                            
                            <?php if ($is_locked_by_other): ?>
                                <span class="lock-badge badge bg-danger ms-2"><i class="fas fa-lock me-1"></i> Being Booked by Others</span>
                            <?php elseif ($is_locked_by_me): ?>
                                <span class="lock-badge badge bg-warning text-dark ms-2"><i class="fas fa-user-edit me-1"></i> Locked by You</span>
                            <?php endif; ?>

                            <h5 class="mb-1"><?= $record['first_name'] . ' ' . $record['last_name'] ?></h5>
                            <p class="text-muted mb-0 small"><?= $record['email'] ?> | <?= $record['phone'] ?></p>
                        </div>

                        <div class="text-end">
                            <button class="btn btn-outline-secondary btn-sm me-2" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#details-<?= $index ?>">
                                <i class="fas fa-eye me-1"></i> View Details
                            </button>

                            <?php if ($is_locked_by_other): ?>
                                <button class="btn btn-booking btn-secondary btn-sm" disabled>
                                    <i class="fas fa-ban me-1"></i> Locked
                                </button>
                            <?php else: ?>
                                <a href="<?= site_url('records/lock_and_book/' . $record['id']) ?>" 
                                   class="btn btn-booking btn-sm <?= $is_locked_by_me ? 'btn-warning text-dark' : 'btn-primary' ?>">
                                    <i class="fas <?= $is_locked_by_me ? 'fa-arrow-right' : 'fa-calendar-plus' ?> me-1"></i> 
                                    <?= $is_locked_by_me ? 'Resume Booking' : 'Book Now' ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="collapse mt-3 pt-3 border-top" id="details-<?= $index ?>">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Address:</strong><br>
                                <small class="text-muted">
                                    <?= !empty($record['address']) ? $record['address'] : 'N/A' ?><br>
                                    <?= $record['city'] ?? '' ?> <?= $record['zip_code'] ?? '' ?>
                                </small>
                            </div>
                            <div class="col-md-8">
                                <strong>Internal Notes:</strong><br>
                                <p class="text-muted small mb-0">
                                    <?= !empty($record['notes']) ? $record['notes'] : 'No additional notes provided.' ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
(function() {
    // JavaScript polling remains the same to keep locks updated in real-time
    var checkReady = setInterval(function() {
        if (typeof jQuery !== 'undefined' && typeof $ !== 'undefined') {
            clearInterval(checkReady);
            initializeRecordsPage();
        }
    }, 100);

    function initializeRecordsPage() {
        function refreshLocks() {
            $.getJSON('<?= site_url("records/get_lock_statuses") ?>', function(data) {
                const me = data.current_user_id;
                $.each(data.records, function(i, record) {
                    const $card = $('[data-record-id="' + record.id + '"]');
                    if ($card.length === 0) return;
                    
                    const $btn = $card.find('.btn-booking');
                    const $badgeContainer = $card.find('.badge-container');
                    $badgeContainer.find('.lock-badge').remove();

                    if (record.status === 'locked') {
                        if (record.locked_by != me) {
                            $card.addClass('opacity-75');
                            $btn.attr('disabled', true).removeClass('btn-primary btn-warning').addClass('btn-secondary').html('<i class="fas fa-ban me-1"></i> Locked');
                            $badgeContainer.append('<span class="lock-badge badge bg-danger ms-2"><i class="fas fa-lock me-1"></i> Being Booked</span>');
                        } else {
                            $card.removeClass('opacity-75');
                            $btn.attr('disabled', false).attr('href', '<?= site_url("records/lock_and_book/") ?>' + record.id).removeClass('btn-primary btn-secondary').addClass('btn-warning text-dark').html('<i class="fas fa-arrow-right me-1"></i> Resume');
                            $badgeContainer.append('<span class="lock-badge badge bg-warning text-dark ms-2"><i class="fas fa-user-edit me-1"></i> Locked by You</span>');
                        }
                    } else if (record.status === 'pending') {
                        $card.removeClass('opacity-75');
                        $btn.attr('disabled', false).attr('href', '<?= site_url("records/lock_and_book/") ?>' + record.id).removeClass('btn-secondary btn-warning').addClass('btn-primary').html('<i class="fas fa-calendar-plus me-1"></i> Book Now');
                    }
                });
            });
        }
        setInterval(refreshLocks, 10000);
    }
})();
</script>
<?php end_section('content'); ?>