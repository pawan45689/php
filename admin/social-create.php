<?php include 'include/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">➕ Add Social Media Link</h4>
                <a href="social-media.php" class="btn btn-light btn-sm">⬅ Back</a>
            </div>

            <div class="card-body p-4">
                <form action="code.php" method="POST" autocomplete="off">
                    <div class="row g-3">

                        <!-- Platform Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Platform Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter platform name" required>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="status" class="form-check-input" id="statusCheck">
                                <label class="form-check-label fw-bold" for="statusCheck">Status</label>
                            </div>
                        </div>

                        <!-- URL -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">URL</label>
                            <input type="url" name="url" class="form-control" placeholder="Enter social link URL" required>
                        </div>

                        <!-- Save Button -->
                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button type="submit" name="savesocial" class="btn btn-success btn-lg">
                                💾 Save Social Link
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
