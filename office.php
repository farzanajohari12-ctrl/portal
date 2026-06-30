<?php
  // Include header, sidebar, and define file
  include('header.php');
  include('sidebar.php');
  include 'define.php';

  // Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

  require_once "database/db.php";  // Require the database connection file
  $user = $_GET['user'];   // Get the 'user' parameter from the URL
  $msg_auth_sign="";  // Initialize variable for signature upload message

  // Save image signature
  if (isset($_POST['image'])) {
    $signature = $_POST['image'];
    $user = $_POST['user'];
    $signatureFileName = uniqid() . '.png';
    $signature = str_replace('data:image/png;base64,', '', $signature);
    $signature = str_replace(' ', '+', $signature);
    $data = base64_decode($signature);
    $file = 'signatures/' . $signatureFileName;

    // Save the image to the server
    if (file_put_contents($file, $data)) {
      // Image saved successfully in the folder
      $checkuserid = "SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user' LIMIT 1";
      $res_u = mysqli_query($link, $checkuserid);

      if (!$res_u) {
        die("Query failed: " . mysqli_error($link));
      }

      if (mysqli_num_rows($res_u) > 0) {
        $query = "UPDATE `form_return_asset` SET `sign_office` = '$signatureFileName', `date_sign_auth` = '$today' WHERE `form_return_asset_userid` = '$user'";
      } else {
        $query = "INSERT INTO `form_return_asset` (`form_return_asset_userid`, `sign_office`, `date_sign_auth`) VALUES ('$user', '$signatureFileName', '$today')";
      }

      $query_run = mysqli_query($link, $query);

      if (!$query_run) {
        // Error executing the SQL query
        echo "Error: " . mysqli_error($link);
      } else {
        // Query executed successfully
        $msg_auth_sign = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded !  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }

      // Close the database connection
      mysqli_close($link);
    } else {
      // Error saving the image to the folder
      echo "Error saving the signature image.";
    }
  } else {
    // Invalid request
    echo "Invalid request.";
    error_log("Error message: " . mysqli_error($link)); // Log the database error

  }
    
?>

  <main id="main" class="main">

    <!-- Start Page Title -->
    <div class="pagetitle">
      <h1>Asset Return Form</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="asset_return_form.php?user=<?php echo $_GET['user']; ?>">Asset Return Form</a></li>
          <li class="breadcrumb-item active">Office</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body pt-3">
              <!-- Close button linking to the previous page in history -->
              <a class="close" href="javascript:history.go(-1)"></a><h2 style="font-size: 20px;"><center><b>For Office Use Only</b></center></h2>
              <br>
          
              <div class="form-row">
                <div class="form-group mb-3">
                  <!-- Displaying the signature upload message if set -->
                  <?php echo isset($msg_auth_sign)?$msg_auth_sign:''; ?>
                  
                  <!-- Label for signature input -->
                  <label for="sign">Sign Here:</label>

                  <!-- Buttons for clearing and saving the signature -->
                  <button id="clearButton">Clear Signature</button>
                  <button id="saveButton">Save</button>
                  
                  <!-- Canvas for drawing the signature -->
                  <div id="canvasDiv">
                    <canvas id="signatureCanvas"></canvas>
                  </div>
                    
                </div>   
              </div>  

              <?php
                // Get the user ID from the URL
                $user = $_GET['user'];

                // Select user's signature from the database
                $select_sign = "SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user' LIMIT 1";
                $sql_sign = mysqli_query($link, $select_sign);
                $row_sign= mysqli_fetch_assoc($sql_sign);

                // Display the user's signature if it exists
                if($row_sign['sign_office']){

                  $img_sign = "signatures/" . $row_sign['sign_office'];
                }

              ?>
              <!-- Displaying user's signature -->
              Your Signature:
              <br>
              <div class="form-group mb-3">
                <img src="<?php echo $img_sign ?>" alt="" width="300px" length="300px">
                <br>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    
  </main><!-- End #main -->

<?php
  // Include footer file
  include('footer.php');
?>

<!-- signature by touch screen & mouse only -->
<!-- Include Hammer.js library in your HTML -->
<script src="assets/js/hammer/hammer.min.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    var canvasDiv = document.getElementById('canvasDiv');
    var canvas = document.getElementById('signatureCanvas');
    console.log(canvas);
    var context = canvas.getContext('2d');
    context.lineWidth = 2;
    context.strokeStyle = '#000';

    var isDrawing = false;

    // Functions to handle mouse and touch events
    function startDrawing(event) {
        isDrawing = true;
        context.beginPath();
        context.moveTo(event.clientX - canvas.getBoundingClientRect().left, event.clientY - canvas.getBoundingClientRect().top);
    }

    function continueDrawing(event) {
        if (isDrawing) {
            context.lineTo(event.clientX - canvas.getBoundingClientRect().left, event.clientY - canvas.getBoundingClientRect().top);
            context.stroke();
        }
    }

    function stopDrawing() {
        isDrawing = false;
        context.closePath();
    }

    // Mouse event listeners
    canvasDiv.addEventListener('mousedown', startDrawing);
    canvasDiv.addEventListener('mousemove', continueDrawing);
    canvasDiv.addEventListener('mouseup', stopDrawing);
    canvasDiv.addEventListener('mouseleave', stopDrawing);

    // Touch event listeners (for touch-enabled devices)
    canvasDiv.addEventListener('touchstart', function (e) {
        e.preventDefault();
        startDrawing(e.touches[0]);
    });
    canvasDiv.addEventListener('touchmove', function (e) {
        e.preventDefault();
        continueDrawing(e.touches[0]);
    });
    canvasDiv.addEventListener('touchend', stopDrawing);

      
  });
</script>

<!-- Clear signature -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    // Get a reference to the canvas element and its context
    var canvas = document.getElementById("signatureCanvas");
    console.log(canvas);

    var ctx = canvas.getContext("2d");
    console.log(ctx);

    // Function to clear the canvas
    function clearCanvas() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        console.log("Button Clicked"); // Log a message to the console
    }

    // Attach the clearCanvas function to the click event of the clearButton
    var clearButton = document.getElementById("clearButton");
    console.log(clearButton);

    clearButton.addEventListener("click", clearCanvas);

  });
</script>

<!-- Save signature -->
<script>
  $(document).ready(() => {
    $("#saveButton").click(function() {
      var mycanvas = document.getElementById('signatureCanvas');
      var img = mycanvas.toDataURL("image/png");

      // Get the user ID (or any user identifier) from the query string
      var userId = getParameterByName("user");

      // Send the image data and user information to the PHP script
      $.ajax({
          type: "POST",
          url: "office.php", // Replace with the actual path to your PHP script
          data: {
              image: img,
              user: userId // Include user information here
          },
          success: function(response) {
              // Handle the response from the server if needed
              
              swal("Signature saved successfully!", {
                icon: "success",
                }).then((result) => {
                location.reload();
                });
              
          },
          error: function() {
              // Handle errors here
              alert("Error saving signature.");
          }
      });
    });
  });

  // Function to get query parameter by name
  function getParameterByName(name) {
    var url = window.location.href;
    name = name.replace(/[\[\]]/g, "\\$&");
    var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
        results = regex.exec(url);
    if (!results) return null;
    if (!results[2]) return '';
    return decodeURIComponent(results[2].replace(/\+/g, " "));
  }
</script>