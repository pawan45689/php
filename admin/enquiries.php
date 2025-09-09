<?php include 'include/header.php'; ?>

<div class="container-fluid my-4">
  <div class="row">
    <div class="col-12">
      <div class="card shadow-lg border-0 rounded-3">

        <!-- Card Header with Row -->
        <div class="card-header bg-primary text-white py-3">
          <div class="row align-items-center">

            <!-- Left Column: Title -->
            <div class="col-md-5">
              <h4 class="mb-0 fw-bold">📩 Enquiries List</h4>
            </div>

            <!-- Right Column: Filter Form -->
            <div class="col-md-7">
              <form method="GET" action="">
                <div class="row g-2">

                  <!-- Date -->
                  <div class="col-md-4">
                    <input type="date" name="date" class="form-control form-control-sm shadow-sm"
                      value="<?= isset($_GET['date']) ? htmlspecialchars($_GET['date']) : date('Y-m-d') ?>">
                  </div>

                  <!-- Status -->
                  <div class="col-md-4">
                    <select name="status" class="form-select form-select-sm shadow-sm">
                      <option value="">Select Status</option>
                      <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                      <option value="resolved" <?= (isset($_GET['status']) && $_GET['status'] == 'resolved') ? 'selected' : '' ?>>Resolved</option>
                      <option value="cancelled" <?= (isset($_GET['status']) && $_GET['status'] == 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                  </div>

                  <!-- Buttons -->
                  <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-light flex-fill shadow-sm">Filter</button>
                    <a href="enquiries.php" class="btn btn-sm btn-danger flex-fill shadow-sm">Reset</a>
                  </div>

                </div>
              </form>
            </div>

          </div>
        </div>

        <!-- Card Body -->
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
              <thead class="table-dark">
                <tr>
                  <th>#ID</th>
                  <th>Full Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Service</th>
                  <th>Message</th>
                  <th>Created At</th>
                  <th>Status</th>
                  <th class="text-center">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                // --- FILTER LOGIC (FINAL) ---
                $date = !empty($_GET['date']) ? mysqli_real_escape_string($con, $_GET['date']) : '';
                $status = !empty($_GET['status']) ? mysqli_real_escape_string($con, $_GET['status']) : '';

                $sql = "SELECT * FROM enquiries WHERE 1";
                if ($date != '') $sql .= " AND DATE(created_at) = '$date'";
                if ($status != '') $sql .= " AND status = '$status'";
                $sql .= " ORDER BY id DESC";

                $result = mysqli_query($con, $sql);

                if (mysqli_num_rows($result) > 0) {
                  foreach ($result as $row) {
                ?>
                    <tr>
                      <td><?= $row['id']; ?></td>
                      <td><?= htmlspecialchars($row['name']); ?></td>
                      <td><?= htmlspecialchars($row['email']); ?></td>
                      <td><?= htmlspecialchars($row['phone']); ?></td>
                      <td><?= htmlspecialchars($row['service']); ?></td>
                      <td><?= htmlspecialchars($row['message']); ?></td>
                      <td><?= htmlspecialchars($row['created_at']); ?></td>
                      <td>
                        <span class="badge bg-<?php
                          echo $row['status'] == 'pending' ? 'warning' : ($row['status'] == 'resolved' ? 'success' : 'secondary');
                        ?>">
                          <?= ucfirst($row['status']); ?>
                        </span>
                      </td>
                      <td class="text-center">
                        <a href="enquiries-view.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info me-1">View</a>
                        <a href="enquiries-delete.php?id=<?= $row['id']; ?>"
                          onclick="return confirm('Are you sure you want to delete this enquiry?');"
                          class="btn btn-sm btn-danger">Delete</a>
                      </td>
                    </tr>
                <?php
                  }
                } else {
                  echo "<tr><td colspan='9' class='text-center text-muted'>No enquiries found.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<?php include 'include/footer.php'; ?>
