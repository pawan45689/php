<?php include 'include/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">➕ Add New Service</h4>
                <a href="services.php" class="btn btn-light btn-sm">⬅ Back to Services</a>
            </div>

            <div class="card-body p-4">
                <form action="service-store.php" method="POST" enctype="multipart/form-data">

                    <div class="row g-3">
                        <!-- Service Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Service Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Service Name" required>
                        </div>

                        <!-- Small Description -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Small Description</label>
                            <input type="text" name="small_description" class="form-control" placeholder="Enter short description" required>
                        </div>

                        <!-- Long Description -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Long Description</label>
                            <textarea name="long_description" rows="5" class="form-control mySummernote" placeholder="Enter detailed description" required></textarea>
                        </div>

                        <!-- Service Image -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Service Image</label>
                            <input type="file" name="image" class="form-control" required>
                            <small class="text-muted">Upload an image (jpg, png, jpeg)</small>
                        </div>

                        <!-- Status -->
                         <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="status" class="form-check-input" id="statusCheck">
                                <label class="form-check-label fw-bold" for="statusCheck">Status</label>
                            </div>
                        </div>

                        <!-- SEO Section -->
                        <div class="col-md-12">
                            <h5 class="fw-bold text-primary border-bottom pb-2 mt-3">🔍 SEO Settings</h5>
                        </div>

                        <!-- SEO Title -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" placeholder="Enter SEO title">
                        </div>

                        <!-- Meta Description -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Meta Description</label>
                            <textarea name="meta_description" rows="2" class="form-control" placeholder="Enter meta description"></textarea>
                        </div>

                        <!-- Meta Keywords -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" placeholder="keyword1, keyword2, keyword3">
                        </div>

                        <!-- Submit -->
                        <div class="col-md-12 text-end">
                            <button type="submit" name="saveservice" class="btn btn-success btn-lg mt-3">
                                💾 Save Service
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>