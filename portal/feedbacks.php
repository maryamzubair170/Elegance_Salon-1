<?php
include("includes/header.php");

$result = mysqli_query($conn, "SELECT * FROM feedback");
?>



<!-- USERS TABLE -->
<div class="card">
    <div class="card-top">
        <h3>ALL FEEDBACKS</h3>
    </div>

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>FIRST NAME</th>
                    <th>LAST NAME</th>
                    <th>EMAIL</th>
                    <th>ROLE</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rowId = 1;
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $rowId++; ?></td>
                        <td><strong><?php echo $row['user_firstname']; ?></strong></td>
                        <td><?php echo $row['user_lastname']; ?></td>
                        <td><?php echo $row['user_email']; ?></td>
                        <td><span class="qty-badge"><?php echo $row['user_role']; ?></span></td>
                        <td>
                            <div class="action-btns" style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <a href="users.php?edit=<?php echo $row['user_id']; ?>" class="btn-gold">EDIT</a>
                                <a href="users.php?delete=<?php echo $row['user_id']; ?>" class="btn-del"
                                   onclick="return confirm('Delete this user?');">DELETE</a>
                            </div>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:24px; color:#7a705e;">
                            No users found.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>




<?php
include("includes/footer.php");
?>