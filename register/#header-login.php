<!DOCTYPE html>
<html lang="en" >

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>ILSB-SSO</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

 <!-- Favicons -->
  <?php
    // Query the 'favicon' table to get the most recent entry
    $img_sql = mysqli_query($link, "SELECT * FROM favicon ORDER BY f_id DESC LIMIT 1");

    // Check if there are rows in the result set
    if(mysqli_num_rows($img_sql) > 0){
      // Loop through the result set
      while($row = mysqli_fetch_array($img_sql)){
        // Construct the file path for the favicon image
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

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- jquery cdn -->
  <script src="assets/js/jquery.min.js"></script>

  <!-- jquery ui css cdn  -->
  <link type="text/css" href="assets/css/jquery-ui.css" rel="stylesheet">

  <!-- jquery ui js cdn  -->
  <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/south-street/jquery-ui.css" rel="stylesheet">

  <!-- signature library js -->
  <script src="assets/js/jquery.signature.min.js"></script>
  <script src="assets/js/jquery.signature.js"></script>

  <!-- signature library css -->
  <link rel="stylesheet" type="text/css" href="assets/css/jquery.signature.css">

  <!-- =======================================================
  * Template Name: NiceAdmin - v2.4.0
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

  <!-- signature css -->
  <style>
    #canvasDiv{
      position: relative;
      border: 2px dashed grey;
      height:60px;
      width: 300px;
    }
  </style>

</head>

<body>
  <main style="background-color:#0b1f48;">
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <?php
                  // Query the 'logo' table to get the most recent logo entry
                  $img_sql = mysqli_query($link, "SELECT * FROM logo ORDER BY logo_id DESC LIMIT 1");

                  // Check if there are rows in the result set
                  if(mysqli_num_rows($img_sql) > 0){
                    // Loop through the result set
                    while($row = mysqli_fetch_array($img_sql)){
                      // Check if the 'logo_img' column is not empty
                      if($row['logo_img']){
                        $img = "img/logo/" . $row['logo_img'];
                      }else{
                        $img = "img/logo/default-img.png";
                      }
                  
                ?>
                  <!-- Display the logo within an anchor tag -->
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