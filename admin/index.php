<?php include 'include/header.php'; ?>


<style>
    .content {

        padding: 20px;
    }

    .topbar {
        background: #fff;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }

    .card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .card h4 {
        margin-bottom: 15px;
    }
</style>


<div class="content">
    <div class="topbar">
        <h3>Welcome, Admin</h3>

    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <h4>👥 Total Users</h4>
                <p>
                    <?= getCout('users'); ?>
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <h4>🛠 Active Services</h4>
                <p>
                    <?= getCout('services'); ?>
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <h4>🌐 Social Media</h4>
                <p>
                    <?= getCout('social_media'); ?>
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <h4>📩 Total Enquiries</h4>
                <p>
                    <?= getCout('enquiries'); ?>
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <h4>📩 Today Enquiries</h4>
                <p>
                    <?php
                    $todayDate = date('Y-m-d');
                    $sql = "SELECT * FROM enquiries WHERE DATE(created_at) = '$todayDate'";
                    $result = mysqli_query($con, $sql);
                    $count = mysqli_num_rows($result);
                    echo $count;
                    ?>
                </p>
            </div>   
        </div>
        <div class="col-md-4">
            <div class="card">
                <h4>📩 Resolve Enquiries</h4>
                <p>
                    <?php
                    $todayDate = date('Y-m-d');
                    $sql = "SELECT * FROM enquiries WHERE status ='resolved'";
                    $result = mysqli_query($con, $sql);
                    $count = mysqli_num_rows($result);
                    echo $count;
                    ?>
                </p>
            </div>   
        </div>
        <div class="col-md-4">
            <div class="card">
                <h4>📩 Pending Enquiries</h4>
                <p>
                    <?php
                    $todayDate = date('Y-m-d');
                    $sql = "SELECT * FROM enquiries WHERE status ='pending'";
                    $result = mysqli_query($con, $sql);
                    $count = mysqli_num_rows($result);
                    echo $count;
                    ?>
                </p>
            </div>   
        </div>
        <div class="col-md-4">
            <div class="card">
                <h4>📩 Cancelled Enquiries</h4>
                <p>
                    <?php
                    $todayDate = date('Y-m-d');
                    $sql = "SELECT * FROM enquiries WHERE status ='cancelled'";
                    $result = mysqli_query($con, $sql);
                    $count = mysqli_num_rows($result);
                    echo $count;
                    ?>
                </p>
            </div>   
        </div>


    </div>

    <div class="card">
        <h4>📊 Recent Activities</h4>
        <ul>
            <li>New user registered</li>
            <li>Service updated</li>
            <li> Enquiry received</li>
        </ul>
    </div>
</div>

<?php include 'include/footer.php'; ?>