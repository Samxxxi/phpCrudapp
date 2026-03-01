<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>display table</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

    <div class="container">
        <button class="btn btn-primary my-5"><a href="user.php" class="text-white text-decoration-none">Add user</a></button>
    <table class="table">
        <thead>

            <tr>
            <th scope="col">ID</th>
            <th scope="col">name</th>
            <th scope="col">email</th>
            <th scope="col">mobile</th>
            <th scope="col">password</th>
            <th scope="col">operation</th>
            </tr>

        </thead>
        <tbody>

            <?php
                include 'db.php';
                $sql = "SELECT * FROM `demodb`";
                $result = mysqli_query($conn, $sql);

                if($result){
                    while($row = mysqli_fetch_assoc($result)){
                        $id = $row['id'];
                        $name = $row['name'];
                        $email = $row['email'];
                        $mobile = $row['mobile'];
                        $password = $row['password'];

                        echo '<tr>
                                <th scope="row">'.$id.'</th>
                                <td>'.$name.'</td>
                                <td>'.$email.'</td>
                                <td>'.$mobile.'</td>
                                <td>'.$password.'</td>
                                <td>
                                    <button class="btn btn-primary"><a href="update.php?updateid='.$id.'" class="text-white text-decoration-none">Update</a></button>
                                    <button class="btn btn-danger"><a href="delete.php?deleteid='.$id.'" class="text-white text-decoration-none">Delete</a></button>
                                </td>
                            </tr>';
                    }
                }

            ?>

     
        </tbody>
    </table>

    </div>
    
</body>
</html>