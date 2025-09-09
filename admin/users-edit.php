<?php
include 'include/header.php';


if (isset($_GET['id'])) {
    $user_id = (int)$_GET['id']; // cast to int for safety

    $result = mysqli_query($con, "SELECT * FROM users WHERE id = $user_id");
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
    } else {
        echo "<div class='alert alert-danger'>User not found!</div>";
        exit;
    }
} else {
    echo "<div class='alert alert-danger'>No User ID provided!</div>";
    exit;
}
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">✏️ Edit User</h4>
                <a href="users.php" class="btn btn-light btn-sm">⬅ Back</a>
            </div>

            <div class="card-body p-4">
                <form action="code.php" method="POST" autocomplete="off">
                    <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter full name" value="<?= htmlspecialchars($user['name']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phone</label>
                            <input type="text" name="phone" class="form-control" placeholder="Enter phone number" value="<?= htmlspecialchars($user['phone']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email" value="<?= htmlspecialchars($user['email']); ?>" autocomplete="off" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter new password (leave blank to keep old)">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Select Role</label>
                            <select name="role" class="form-select">
                                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                <option value="user" <?= $user['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                            </select>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="is_ban" class="form-check-input" id="banUser" <?= $user['is_ban'] ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="banUser">Is Ban</label>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center justify-content-end">
                            <button type="submit" name="updateuser" class="btn btn-success btn-lg mt-4">
                                💾 Update User
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>