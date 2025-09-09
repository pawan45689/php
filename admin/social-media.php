<?php include 'include/header.php'; 

if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $_SESSION['msg']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php unset($_SESSION['msg']);
endif;?>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">🌐 Social Media Links</h4>
                <a href="social-create.php" class="btn btn-light btn-sm">➕ Add Social Link</a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="myTable"  class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">URL</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                             <?php
                            // Fetch user data from the database
                            $sql = "SELECT * FROM social_media";
                            $result = mysqli_query($con, $sql);

                            // Display user data in the table
                            if (mysqli_num_rows($result) > 0) {
                                foreach ($result as $row) {
                            ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo $row['url']; ?></td>
                                        <td><?php echo $row['status']; ?></td>

                                        <td>
                                            <a href="social-media-edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">✏ Edit</a>
                                            <a href="social-media-delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger">🗑 Delete</a>
                                        </td>
                                    </tr>


                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='6'>No users found.</td></tr>";
                            }
                            ?>


                           
                            <!-- More rows dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
