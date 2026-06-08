<?php
include 'database.php';

$sql = "SELECT * FROM materials";
$result = $connection->query($sql);
?>

<h2>Course Materials</h2>
<ul>
<?php while($row = $result->fetch_assoc()) { ?>
    <li>
        <strong><?php echo $row['title']; ?></strong><br>
        <a href="<?php echo $row['file_link']; ?>" target="_blank">Download</a>
    </li><hr>
<?php } ?>
</ul>