<?php 
include 'include/header.php'; 


// Fetch the existing settings
$settingsQuery = mysqli_query($con, "SELECT * FROM settings LIMIT 1");
$settings = mysqli_fetch_assoc($settingsQuery);
?>
<?php if (isset($_SESSION['msg'])): ?>
<script>
    alert("<?= addslashes($_SESSION['msg']); ?>");
</script>
<?php unset($_SESSION['msg']); ?>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">⚙ Website Settings</h4>
            </div>

            <div class="card-body p-4">
                <form action="code.php" method="POST">
                    <!-- Use ID if exists, else insert -->
                    <input type="hidden" name="settingsId" value="<?= $settings ? $settings['id'] : 'insert'; ?>">

                    <div class="row g-3">
                        <!-- Title -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Website Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter Website Title" 
                                value="<?= $settings ? htmlspecialchars($settings['title']) : ''; ?>" required>
                        </div>

                        <!-- Domain -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Domain / URL</label>
                            <input type="text" name="slug" class="form-control" placeholder="https://example.com" 
                                value="<?= $settings ? htmlspecialchars($settings['slug']) : ''; ?>" required>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="site_description" rows="3" class="form-control" placeholder="Enter Website Description"><?= $settings ? htmlspecialchars($settings['site_description']) : ''; ?></textarea>
                        </div>

                        <!-- SEO Settings -->
                        <div class="col-md-12">
                            <h5 class="fw-bold text-primary border-bottom pb-2 mt-3">🔍 SEO Settings</h5>
                        </div>

                        <!-- Meta Description -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Meta Description</label>
                            <textarea name="meta_description" rows="2" class="form-control" placeholder="Enter Meta Description"><?= $settings ? htmlspecialchars($settings['meta_description']) : ''; ?></textarea>
                        </div>

                        <!-- Meta Keywords -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" placeholder="keyword1, keyword2, keyword3" 
                                value="<?= $settings ? htmlspecialchars($settings['meta_keywords']) : ''; ?>">
                        </div>

                        <!-- Contact Settings -->
                        <div class="col-md-12">
                            <h5 class="fw-bold text-primary border-bottom pb-2 mt-3">📞 Contact Settings</h5>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email 1</label>
                            <input type="email" name="email1" class="form-control" placeholder="Enter Email 1" 
                                value="<?= $settings ? htmlspecialchars($settings['email1']) : ''; ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email 2</label>
                            <input type="email" name="email2" class="form-control" placeholder="Enter Email 2" 
                                value="<?= $settings ? htmlspecialchars($settings['email2']) : ''; ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Contact 1</label>
                            <input type="text" name="contact1" class="form-control" placeholder="Enter Contact Number 1" 
                                value="<?= $settings ? htmlspecialchars($settings['contact1']) : ''; ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Contact 2</label>
                            <input type="text" name="contact2" class="form-control" placeholder="Enter Contact Number 2" 
                                value="<?= $settings ? htmlspecialchars($settings['contact2']) : ''; ?>">
                        </div>

                        <!-- Address -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Address</label>
                            <textarea name="address" rows="2" class="form-control" placeholder="Enter Address"><?= $settings ? htmlspecialchars($settings['address']) : ''; ?></textarea>
                        </div>

                        <!-- Submit -->
                        <div class="col-md-12 text-end">
                            <button type="submit" name="savesettings" class="btn btn-success btn-lg mt-3">
                                💾 Save Settings
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
