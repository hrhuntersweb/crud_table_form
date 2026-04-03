<?php
$sql = "DELETE FROM MyGuests WHERE id=3";
$statement = $conn->prepare($sql);

if ($statement->execute()) {
    header('location:index.php?delete_msg=Student removed successfully');
} else {
    echo "Error happened" . $statement->error;
}
