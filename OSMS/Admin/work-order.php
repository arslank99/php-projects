<?php
include"includes/header.php"; 
include "../database.php";
session_start();
if ($_SESSION['is_adminlogin']) {
 $aEmail = $_SESSION['aEmail'];
}else {
  header("location: adminlogin.php");
}
?>


<div class="col-sm-12 col-md-9">
    <style>
        .work-title {
            color: #333;
            font-weight: 700;
            border-bottom: 3px solid #dc3545;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .work-card {
            background: #fff;
            border: 1px solid #ddd;
            border-left: 5px solid #dc3545;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .work-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.13);
        }

        .work-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            border-bottom: 1px solid #eee;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .work-card-header h5 {
            color: #dc3545;
            font-weight: 700;
            margin: 0;
        }

        .work-info {
            background: #f5f5f5;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 10px;
            height: 100%;
            overflow-wrap: anywhere;
        }

        .work-info strong {
            display: block;
            color: #555;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .work-info span {
            color: #222;
            font-size: 14px;
        }

        .work-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .work-actions button {
            border: none;
            border-radius: 5px;
            padding: 9px 18px;
            color: white;
            cursor: pointer;
        }

        .view-btn {
            background: #dc3545;
        }

        .view-btn:hover {
            background: #b92332;
        }

        .delete-btn {
            background: #555;
        }

        .delete-btn:hover {
            background: #333;
        }

        .empty-work {
            background: #f5f5f5;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            color: #666;
        }
    </style>

    <?php
    // Delete Work Order
    if (isset($_POST['delete']) && isset($_POST['id'])) {
        $id = (int) $_POST['id'];

        $deleteSql = "DELETE FROM assign_work WHERE request_id = ?";
        $stmt = mysqli_prepare($conn, $deleteSql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            echo '<script>window.location.href="assign-work.php?closed=1";</script>';
            exit;
        } else {
            echo '<div class="alert alert-danger">Unable to Delete Work Order</div>';
        }
    }
    ?>

    <h1 class="text-center my-3 work-title">Work Orders</h1>

    <?php
    $sql = "SELECT * FROM assign_work ORDER BY request_id DESC";
    $result = mysqli_query($conn, $sql) or die("Connection Failed");

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $id = (int) $row['request_id'];
    ?>

    <div class="work-card">

        <div class="work-card-header">
            <h5>
                <i class="fas fa-clipboard-list"></i>
                Work Order #<?php echo $id; ?>
            </h5>
            <span class="badge badge-secondary">
                <?php echo htmlspecialchars($row['assign_date']); ?>
            </span>
        </div>

        <div class="row">

            <div class="col-sm-6 col-lg-4">
                <div class="work-info">
                    <strong>Request Info</strong>
                    <span><?php echo htmlspecialchars($row['request_info']); ?></span>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="work-info">
                    <strong>Customer Name</strong>
                    <span><?php echo htmlspecialchars($row['request_name']); ?></span>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="work-info">
                    <strong>Mobile</strong>
                    <span><?php echo htmlspecialchars($row['request_mobile']); ?></span>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="work-info">
                    <strong>Address 1</strong>
                    <span><?php echo htmlspecialchars($row['request_address1']); ?></span>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="work-info">
                    <strong>Address 2</strong>
                    <span><?php echo htmlspecialchars($row['request_address2']); ?></span>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="work-info">
                    <strong>City</strong>
                    <span><?php echo htmlspecialchars($row['request_city']); ?></span>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="work-info">
                    <strong>Technician</strong>
                    <span><?php echo htmlspecialchars($row['assign_technician']); ?></span>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="work-info">
                    <strong>Assigned Date</strong>
                    <span><?php echo htmlspecialchars($row['assign_date']); ?></span>
                </div>
            </div>

        </div>

        <div class="work-actions">

            <form action="assign-work.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <button class="view-btn" name="view" value="view" type="submit">
                    <i class="fas fa-eye"></i> View
                </button>
            </form>

            <form action="assign-work.php" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this Work Order?');">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <button class="delete-btn" name="delete" value="delete" type="submit">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>

        </div>

    </div>

    <?php
        }
    } else {
        echo '<div class="empty-work">
                <i class="fas fa-folder-open fa-2x"></i>
                <h5 class="mt-3">No Work Orders Found</h5>
              </div>';
    }
    ?>

</div>

<?php include"includes/footer.php";?>