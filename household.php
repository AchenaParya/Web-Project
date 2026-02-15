<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table</title>
    <link rel="stylesheet" href="style1.css">
</head>

<body>
<?php
        require'db.php';
         $role = "household_chores";
        $result=mysqli_query($conn,"SELECT * FROM service_provider WHERE service= '$role' ");
    ?>
    <main class="table">

                <section class="table_header">
                    <h1>choose your service provider</h1>
                </section>
                <section class="table_body">
            <table>
                <thead>
                    <tr>
                        <th>ID No</th>
                        <th>Profile Photo</th>
                        <th>Name</th>
                        <th>Experience</th>
                        <th>Contact No</th>
                        <th></th>
                    
                    </tr>
                </thead>
                <?php
                    if($result){
                    while($row = mysqli_fetch_assoc($result)){  ?>
                <tbody>
                    <tr>
                        <td><?php echo $row["id"];?></td>
                        <td> <img src="./uploaded_files/<?php echo $row['photo']; ?>" alt="profile image"></td>
                        <td><?php echo $row["name"]; ?></td>
                        <td><?php echo $row["experience"]; ?></td>
                        <td><?php echo $row["number"]; ?></td>
                        <td>
                        <a href="./householdbook.php?id=<?php echo $row['id'];?>" style="background:green ; color:#eee; border-radius: 90px;" target="_blank">Book Now</a>
                        </td>
                    </tr>
                </tbody>
                <?php } } ?>
            </table>
        </section>
    </main>
</body>
</html>