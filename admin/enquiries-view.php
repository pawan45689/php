<?php
include 'include/header.php';
if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $_SESSION['msg']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php unset($_SESSION['msg']);
endif;
// Fetch enquiry
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];
    $sql = "SELECT * FROM enquiries WHERE id = $id LIMIT 1";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        $enquiry = mysqli_fetch_assoc($result);
    } else {
        echo "<div class='alert alert-danger text-center my-5'>❌ Enquiry not found.</div>";
        include 'include/footer.php';
        exit;
    }
} else {
    echo "<div class='alert alert-warning text-center my-5'>⚠️ Invalid enquiry ID.</div>";
    include 'include/footer.php';
    exit;
}

// Status badges
function statusBadge($status) {
    switch($status) {
        case 'pending': return '<span class="badge bg-warning text-dark">Pending</span>';
        case 'resolved': return '<span class="badge bg-success">Resolved</span>';
        case 'cancelled': return '<span class="badge bg-secondary">Cancelled</span>';
        default: return '<span class="badge bg-info">Unknown</span>';
    }
}
?>

<div class="row justify-content-center my-5">
    <div class="col-md-8">
        <div class="card shadow-lg border-0 rounded-4">
            <!-- Header -->
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">📩 Enquiry Details</h4>
                <a href="enquiries.php" class="btn btn-light btn-sm">← Back to List</a>
            </div>

            <!-- Body -->
            <div class="card-body p-4">

                <div class="row mb-3">
                    <div class="col-4 fw-bold text-uppercase text-secondary">Full Name:</div>
                    <div class="col-8"><?= htmlspecialchars($enquiry['name']); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-4 fw-bold text-uppercase text-secondary">Email:</div>
                    <div class="col-8"><?= htmlspecialchars($enquiry['email']); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-4 fw-bold text-uppercase text-secondary">Phone:</div>
                    <div class="col-8"><?= htmlspecialchars($enquiry['phone']); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-4 fw-bold text-uppercase text-secondary">Service:</div>
                    <div class="col-8"><?= htmlspecialchars($enquiry['service']); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-4 fw-bold text-uppercase text-secondary">Message:</div>
                    <div class="col-8"><?= nl2br(htmlspecialchars($enquiry['message'])); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-4 fw-bold text-uppercase text-secondary">Status:</div>
                    <div class="col-8"><?= statusBadge($enquiry['status']); ?></div>
                </div>

                <div class="row mb-3">
                    <div class="col-4 fw-bold text-uppercase text-secondary">Created At:</div>
                    <div class="col-8"><?= date("d M Y, h:i A", strtotime($enquiry['created_at'])); ?></div>
                </div>

                <!-- Status Update Form -->
                <div class="row mb-3 align-items-center">
                    <div class="col-4 fw-bold text-uppercase text-secondary">Update Status:</div>
                    <div class="col-8">
                        <form action="code.php" method="POST" class="d-flex gap-2">
                            <input type="hidden" name="enquiry_id" value="<?= $enquiry['id']; ?>">
                            <select name="status" class="form-select" required>
                                <option value="pending" <?= $enquiry['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="resolved" <?= $enquiry['status'] === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                <option value="cancelled" <?= $enquiry['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="updateEnquirystatus" class="btn btn-success">Update</button>
                        </form>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <div class="card-footer d-flex justify-content-between bg-light">
                <a href="enquiries-delete.php?id=<?= $enquiry['id']; ?>"
                   onclick="return confirm('Are you sure you want to delete this enquiry?');"
                   class="btn btn-danger">
                   🗑 Delete
                </a>
                <span class="text-muted">ID: <?= $enquiry['id']; ?></span>
            </div>

        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
