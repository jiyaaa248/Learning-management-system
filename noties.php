<?php
include 'database.php';

$sql = "SELECT * FROM notices";
$result = $connection->query($sql);
?>

<h2>Notices</h2>
<ul>
<?php while($row = $result->fetch_assoc()) { ?>
    <li>
        <strong><?php echo $row['title']; ?></strong><br>
        <?php echo $row['content']; ?><br>
        Date: <?php echo $row['notice_date']; ?>
    </li><hr>
<?php } ?>
</ul>