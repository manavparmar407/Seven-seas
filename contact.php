<?php

include 'config.php';
session_start();

// page redirect
$usermail="";
$usermail=$_SESSION['usermail'];
if($usermail == true){
 
}else{
  header("location: index.php");
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/contact.css"> 
    <title>Seven Seas Party & Lawns</title>
    <!-- boot -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <!-- fontowesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <!-- sweet alert -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>

<body>
<nav>
    <div class="logo">
      <img class="sevenseas" src="./image/logo.png" alt="logo">
    </div>
    <ul>
      <li><a href="home.php">Home</a></li>
      <li><a href="secondsection.php">Halls</a></li>
      <li><a href="thirdsection.php">Facilites</a></li>
      <li><a href="contact.php">contact us</a></li>
      <a href="./logout.php"><button class="btn btn-danger">Logout</button></a>
    </ul>
  </nav>

    <div class="contact-form-container">
        
        <form action="" method="POST" class="contact-form">
           Address : Krishna plot, Radhe Street, Rajkot<br>
            Phone : +91 9512368740<br>
            E-mail : sevenseas@gmail.com<br><br>
            <h2>Contact Us</h2>
            <div class="form-group">
                <input type="text" name="Name" placeholder="Name" required>
            </div>
            <div class="form-group">
                <input type="email" name="Email" placeholder="Email Address" required>
            </div>
            <div class="form-group">
                <input type="text" name="phone" placeholder="Phone" required>
            </div>
            <div class="form-group">
                <input type="text" name="Subject" placeholder="Subject" required>
            </div>
            <div class="form-group">
                <textarea id="message" name="Message" placeholder="Message" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <button type="submit" name="querysend">Send</button>
            </div>
        </form>
    </div>
</body>
</html>



<?php    
 
if (isset($_POST['querysend'])) {
    $Name = $_POST['Name'];
    $Email = $_POST['Email'];
    $phone = $_POST['phone'];
    $Subject = $_POST['Subject'];            
    $Message = $_POST['Message'];

    if($Name == "" || $Email == "" || $phone == ""){
        echo "<script>swal({
            title: 'Fill the proper details',
            icon: 'error',
        });
        </script>";
    }
    else{
        $sta = "NotConfirm";
        $sql = "INSERT INTO contact(Name,Email,phone,Subject,Message) VALUES ('$Name','$Email','$phone','$Subject','$Message')";
        $result = mysqli_query($conn, $sql);

        
            if ($result) {
                echo "<script>swal({
                    title: 'Message send successfully',
                    icon: 'success',
                });
            </script>";
            } else {
                echo "<script>swal({
                        title: 'Something went wrong',
                        icon: 'error',
                    });
            </script>";
            }
    }
}
?>
