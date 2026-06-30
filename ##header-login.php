<?php
  // Include the database connection file
  include 'database/db.php';
?>

<!DOCTYPE html>
<html lang="en" >

<head>
  <!-- Meta tags for character set and viewport -->
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <!-- Title and meta tags for description and keywords -->
  <title>ILSB-SSO</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

 <!-- Favicon and Apple Touch Icon -->
  <?php
    // Fetch the latest favicon from the database
    $img_sql = mysqli_query($link, "SELECT * FROM favicon ORDER BY f_id DESC LIMIT 1");
    if(mysqli_num_rows($img_sql) > 0){
      while($row = mysqli_fetch_array($img_sql)){

        $img = "img/favicon/" . $row['f_img'];
      
  ?>

    <link href="<?php echo $img ?>" rel="icon">
    <link href="<?php echo $img ?>" rel="apple-touch-icon">

  <?php
      }
    }
  ?>

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

</head>

<body>

  <main style="background-color:#0b1f48;">
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <!-- Start Logo -->
              <div class="d-flex justify-content-center py-4">
                <?php
                  // Fetch the latest logo from the database
                  $img_sql = mysqli_query($link, "SELECT * FROM logo ORDER BY logo_id DESC LIMIT 1");
                  if(mysqli_num_rows($img_sql) > 0){
                    while($row = mysqli_fetch_array($img_sql)){
                    
                      if($row['logo_img']){
                        $img = "img/logo/" . $row['logo_img'];
                      }else{
                        $img = "img/logo/default-img.png";
                      }
                  
                ?>
                <!-- Logo Image -->
                <a href="#" class="logo d-flex align-items-center w-auto">
                  <img src="<?php echo $img ?>" alt="" width="100px" length="300px">
                </a>
                <?php
                    }
                  }else{
                    echo "No Image Available";
                  }
                ?>
              </div><!-- End Logo -->