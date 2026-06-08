<?php
include 'database.php';

$sql = "SELECT * FROM assignments";
$result = $connection->query($sql);
?>

<h2>Assignments</h2>
<ul>
<?php while($row = $result->fetch_assoc()) { ?>
    <li>
        <strong><?php echo $row['title']; ?></strong><br>
        <?php echo $row['description']; ?><br>
        Due: <?php echo $row['due_date']; ?>
    </li><hr>
<?php } ?>
</ul>