<?php include('header.php')?>
<div class="form-container">
    <h2>Create User</h2>

    <form action="insert.php" method="POST">
        
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" placeholder="Enter first name" required>
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" placeholder="Enter last name" required>
        </div>

        <button type="submit" class="btn-submit">Save</button>

    </form>
</div>
<?php include('footer.php')?>