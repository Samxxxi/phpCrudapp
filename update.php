<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    $id = $_GET['updateid'];

    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

            $sql = "UPDATE `demodb` SET name='$name', email='$email', mobile='$mobile', password='$password' WHERE id=$id";
            $result = mysqli_query($conn, $sql);

    if($result){
       echo header('location:display.php');
       exit();
    } else {
        die(mysqli_error($conn));
    }

}

?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>crud operations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    
    <div class="d-flex justify-content-center align-items-center">
        <h1>update page</h1>
    </div>
   
    <div class="container">

        <form method = "post">
           
            <div class="mb-3">
                <label>Name</label>
                <input type="text" class="form-control" placeholder="Enter name" name = "name" autocomplete="off">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" placeholder="Enter email" name = "email" autocomplete="off">
            </div>

            <div class="mb-3">
                <label>Mobile</label>
                <input type="text" class="form-control" placeholder="Enter mobile number" name = "mobile" autocomplete="off">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" class="form-control" placeholder="Enter password" name = "password" autocomplete="off">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
                
        </form>

    </div>




  </body>
</html>