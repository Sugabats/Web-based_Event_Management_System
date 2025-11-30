<?php 
$utype   = isset($_SESSION['calendar_fd_user']['type']) ? $_SESSION['calendar_fd_user']['type'] : 'guest';
$records = getBookingRecords() ?: [];
?>

<table class="table table-bordered">
    <tr>
        <th style="width: 10px">#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Booking Date</th>
        <th style="width: 220px">Details</th>
        <th style="width: 220px">Food / Dessert</th>
        <th style="width: 140px">Guests</th>
        <th style="width: 100px">Status</th>
        <?php if ($utype == 'admin') { ?>
            <th>Action</th>
        <?php } ?>
    </tr>

    <?php 
    $idx = 1;
    foreach ($records as $rec):

        $stat = ($rec['status'] == "PENDING") ? 'warning' :
                (($rec['status'] == "APPROVED") ? 'success' : 'danger');
    ?>
    <tr>
        <td><?php echo $idx++; ?></td>

        <!-- USER NAME -->
        <td>
            <a href="<?php echo WEB_ROOT; ?>views/?v=USER&ID=<?php echo (int)$rec['user_id']; ?>">
                <?php echo strtoupper($rec['user_name']); ?>
            </a>
        </td>

        <td><?php echo htmlspecialchars($rec['user_email']); ?></td>
        <td><?php echo htmlspecialchars($rec['user_phone']); ?></td>

        <!-- BOOKING DATE -->
        <td><?php echo htmlspecialchars($rec['res_date']); ?></td>

        <!-- DETAILS -->
        <td>
            <b>Event:</b> <?php echo htmlspecialchars($rec['event_type']); ?><br>
            <b>Main Dish:</b> <?php echo htmlspecialchars($rec['main_dish']); ?><br>
            <b>Dessert:</b> <?php echo htmlspecialchars($rec['dessert']); ?><br>
            <b>Notes:</b> <?php echo nl2br(htmlspecialchars($rec['menu_notes'] ?? '')); ?><br>

            <b>MC / Host:</b>
            <?php
                $host = $rec['host_option'] ?? 'none';
                if ($host === 'mamays') {
                    echo 'Request Host';
                } elseif ($host === 'client') {
                    echo 'Provide Host';
                } else {
                    echo 'No Host';
                }
            ?>
            <br>

            <b>Estimated Food Cost:</b>
            ₱<?php echo number_format((float)($rec['food_total'] ?? 0), 2); ?><br>

            <b>Start:</b>
            <?php 
            if (!empty($rec['rtime'])) {
                echo date("g:i A", strtotime($rec['rtime']));
            } else {
                echo '-';
            }
            ?><br>

            <b>End:</b>
            <?php 
            if (!empty($rec['end_time'])) {
                echo date("g:i A", strtotime($rec['end_time']));
            } else {
                echo '-';
            }
            ?>
        </td>

        <!-- FOOD / DESSERT COLUMN -->
        <td>
            <?php
                $notes = $rec['menu_notes'] ?? '';
                if ($notes === '') {
                    echo '<i>No menu selected</i>';
                } else {
                    echo nl2br(htmlspecialchars($notes));
                }
            ?>
        </td>

        <!-- GUEST COUNT -->
        <td>
            <?php echo (int)$rec['count']; ?>
           <form action="<?php echo WEB_ROOT; ?>api/process.php?cmd=updateGuests" method="POST" style="margin-top:5px;">
                <input type="hidden" name="eventId" value="<?php echo (int)$rec['id']; ?>">
                <input type="number" class="form-control" name="guestCount" 
                       value="<?php echo (int)$rec['count']; ?>" required min="0">
                <button type="submit" class="btn btn-warning btn-sm" style="margin-top:3px;">Update</button>
            </form>
        </td>

        <!-- STATUS -->
        <td><span class="label label-<?php echo $stat; ?>"><?php echo $rec['status']; ?></span></td>

        <!-- ADMIN ACTION BUTTONS -->
        <?php if ($utype == 'admin') { ?>
        <td>
            <?php if ($rec['status'] == "PENDING") { ?>
                <a href="javascript:approve('<?php echo (int)$rec['user_id']; ?>');">Approve</a> /
                <a href="javascript:decline('<?php echo (int)$rec['user_id']; ?>');">Decline</a> /
                
            <?php } else { ?>
                <a href="javascript:deleteUser('<?php echo (int)$rec['user_id']; ?>');">Delete</a>
            <?php } ?>
        </td>
        <?php } ?>
    </tr>
    <?php endforeach; ?>
</table>

<script>
function approve(id) {
    if (confirm("Approve this reservation?")) {
        window.location = "<?php echo WEB_ROOT; ?>api/process.php?cmd=regConfirm&userId=" + id + "&action=approve";
    }
}

function decline(id) {
    if (confirm("Decline this reservation?")) {
        window.location = "<?php echo WEB_ROOT; ?>api/process.php?cmd=regConfirm&userId=" + id + "&action=deny";
    }
}

function deleteUser(id) {
    if (confirm("Delete this user and reservation?")) {
        window.location = "<?php echo WEB_ROOT; ?>api/process.php?cmd=delete&userId=" + id;
    }
}
</script>
