<?php
    include('db.php');
    include('functions.php');

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $fields = ['first_name', 'last_name'];

        validate($fields);

        $firstname = $_POST['first_name'];
        $lastname = $_POST['last_name'];

        $statement = $conn->prepare("insert into students(first_name, last_name) values(?, ?)");

        $statement->bind_param("ss", $firstname, $lastname);

        if($statement->execute()){
            header('location:index.php?insert_msg=Student added successfully');
        } else{
            echo "Error happened" . $statement->error;
        }

        $statement->close();
    }
?>