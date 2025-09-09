<?php include 'include/header.php';
if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $_SESSION['msg']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php unset($_SESSION['msg']);
endif; ?>
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">🛠️ Services</h4>
                <a href="services-create.php" class="btn btn-light btn-sm">➕ Add service</a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="myTable" class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">small description</th>
                                <th scope="col">image</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch user data from the database
                            $sql = "SELECT * FROM services";
                            $result = mysqli_query($con, $sql);

                            // Display user data in the table
                            if (mysqli_num_rows($result) > 0) {
                                foreach ($result as $row) {
                            ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo $row['small_description']; ?></td>
                                        <td>
                                            <img src="../assets/uploads/services/<?php echo $row['image']; ?>"
                                                alt="<?php echo $row['name']; ?>"
                                                width="80" height="80" class="img-thumbnail">
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 0): ?>
                                                <a href="service-store.php?id=<?= $row['id']; ?>&status=1" class="btn btn-sm btn-success">Active</a>
                                            <?php else: ?>
                                                <a href="service-store.php?id=<?= $row['id']; ?>&status=0" class="btn btn-sm btn-secondary">Inactive</a>
                                            <?php endif; ?>
                                        </td>


                                        <td>
                                            <a href="services-edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">✏ Edit</a>
                                            <a href="services-delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger">🗑 Delete</a>
                                        </td>
                                    </tr>


                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='6'>No users found.</td></tr>";
                            }
                            ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>