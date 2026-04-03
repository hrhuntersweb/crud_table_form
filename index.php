<?php include('header.php');
include('db.php');

    $sql = "select * from students";
    $result = $conn->query($sql);

    $students = $result->fetch_all(MYSQLI_ASSOC);
?>

<div class="container">
    <div class="header">
        <h2>All students</h2>
        <a class="btn-create" href="create.php">+ Create User</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach($students as $student){ ?>

            <tr>
                <td><?= $student['id'] ?></td>
                <td><?= $student['first_name'] ?></td>
                <td><?= $student['last_name'] ?></td>
                <td class="actions">
                    <button class="btn-edit">Edit</button>
                    <button class="btn-delete">Delete</button>
                </td>
            </tr>

            <?php } ?>
           
        </tbody>
    </table>

    <?php
        if(isset($_GET['insert_msg'])){
            echo "<h6>".$_GET['insert_msg']."</h6>";
        }
    ?>
</div>

<?php include('footer.php');?>