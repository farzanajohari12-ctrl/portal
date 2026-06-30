<?php
  // Include database connection, header file
  include '../database/db.php';
  include 'header-login.php';

  $today = date("d/m/Y"); 
  $user = $_GET['user'];
  $msg_app = "";
  $msg_app1 = "";

  // Check if the signature form is submitted
  if(isset($_POST['signaturesubmit'])){ 
    $signature = $_POST['signature']; // Retrieve signature data from the form
    $signatureFileName = uniqid().'.png'; // Generate a unique filename for the signature image

    // Remove the data URI prefix and handle spaces in the signature data
    $signature = str_replace('data:image/png;base64,', '', $signature);
    $signature = str_replace(' ', '+', $signature);

    // Decode the base64-encoded signature data
    $data = base64_decode($signature);
    $file = '../signatures/'.$signatureFileName;  // Specify the file path to save the signature image
    file_put_contents($file, $data);  // Save the decoded signature data to the file

    // Check if a signature record with status '2' exists for the user
    $checkuserid = "SELECT * FROM signature WHERE status='2' AND user_id_s='$user' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);
    if(mysqli_num_rows($res_u) > 0){
      // Update the existing signature record
      $query_run = mysqli_query($link, "UPDATE `signature` SET `signature_name` = '$signatureFileName', `status` = '2', `date_sign` = '$today' WHERE `user_id_s` = '$user' AND status='2'") or die(mysqli_error());

      if($query_run){
        $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      

      }else{
        $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Uploaded <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      
      }

    }else{
      // Insert a new signature record
      $sql = "INSERT INTO signature (signature_name, user_id_s, status, date_sign) VALUES ('$signatureFileName', '$user', '2', '$today')";
      $query_sql = mysqli_query($link, $sql);

      if($query_sql){
        $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        
      }else{
        $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Uploaded <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }

    }
  }

  if(isset($_POST['approval_by'])){
    // Get user ID from the form
    $user = $_POST['user'];

    // Issued by
    $ib_name_f2 = $link -> real_escape_string($_POST['ib_name_f2']);
    $ib_d_f2 = $link -> real_escape_string($_POST['ib_d_f2']);
    $ib_date_f2 = $_POST['ib_date_f2'];

    // Check if a signature record with status '3' exists for the user
    $checkuserid = "SELECT * FROM signature WHERE user_id_s='$user' AND status='3' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);
    if(mysqli_num_rows($res_u) > 0){

      // Update the existing signature record
      $query_run = mysqli_query($link, "UPDATE `signature` SET `status` = '3', `ib_name_f2` = '$ib_name_f2', `ib_d_f2` = '$ib_d_f2', `ib_date_f2` = '$ib_date_f2' WHERE `user_id_ap` = '$user' AND status='3'") or die(mysqli_error());

      if($query_run){
        $msg_app = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Data update successfully  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      

      }else{
        $msg_app = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed update ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      
      }


    }else{
      // Insert a new signature record
      $sql = "INSERT INTO signature (user_id_s, status, ib_name_f2, ib_d_f2, ib_date_f2) VALUES ('$user', '3', '$ib_name_f2', '$ib_d_f2', '$ib_date_f2')";
      $query_sql = mysqli_query($link, $sql);

      if($query_sql){
        $msg_app = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Data inserted successfully <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";

      }else{
        $msg_app = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Insert Data <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }

    }

  }

  if(isset($_POST['save_hr_approved'])){
    $user = $_POST['user']; // Get user ID from the form

    // Approved by
    // Sanitize and escape form input values
    $ap_name_f2 = $link -> real_escape_string($_POST['ap_name_f2']);
    $ap_d_f2 = $link -> real_escape_string($_POST['ap_d_f2']);
    $ap_date_f2 = $_POST['ap_date_f2'];
    $ap_remarks_f2 = $link -> real_escape_string($_POST['ap_remarks_f2']);

    // Check if a signature record with status '2' exists for the user
    $checkuserid = "SELECT * FROM signature WHERE user_id_s='$user' AND status='2' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);
    if(mysqli_num_rows($res_u) > 0){
      // Update the existing signature record
      $query_run = mysqli_query($link, "UPDATE `signature` SET `status` = '2', `ap_name_f2` = '$ap_name_f2', `ap_d_f2` = '$ap_d_f2', `ap_date_f2` = '$ap_date_f2', `ap_remarks_f2` = '$ap_remarks_f2' WHERE `user_id_s` = '$user' AND status='2'") or die(mysqli_error());

      if($query_run){
        $msg_app1 = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Data update successfully  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      
      }else{
        $msg_app1 = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed update ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    
      }

    }else{
      // Insert a new signature record
      $sql = "INSERT INTO signature (user_id_s, status, ap_name_f2, ap_d_f2, ap_date_f2, ap_remarks_f2) VALUES ('$user', '2', '$ap_name_f2', '$ap_d_f2', '$ap_date_f2', '$ap_remarks_f2')";
      $query_sql = mysqli_query($link, $sql);


      if($query_sql){
        $msg_app1 = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Data inserted successfully <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";

      }else{
        $msg_app1 = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Insert Data <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }

    }

  }

?>


              <div class="card">
                <div class="card-body card-register">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Asset Sign Off Agreement</h5>
                   
                  </div>
                  <br>

                  <form id="" class="mb-3" action="#" method="POST">
                    <!-- Display message -->
                    <?php echo $msg_app; ?>

                    <?php
                      $user = $_GET['user'];  // Get the 'user' parameter from the URL

                      // Select data from the 'signature' table for the specified user and status '3'
                      $select_app ="SELECT * FROM signature WHERE user_id_s='$user' AND status='3'";
                      $sql = mysqli_query($link, $select_app);
                      $row = mysqli_fetch_assoc($sql);   // Fetch the result as an associative array
                    ?>
                    <hr>
                    <h6><b>ISSUED BY</b></h6>

                    <!-- Hidden input value -->
                    <input type="hidden" class="form-control" value="<?php echo $user; ?>" id="user" name="user">
                
                    <div>
                      <div class="row  mb-3">
                        <label for="employee" class="col-sm-2 form-label">Name</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="ib_name_f2" value="<?php echo $row['ib_name_f2']; ?>" name="ib_name_f2" required>
                        </div>
                      </div>

                      <div class="row  mb-3">
                        <label for="phone" class="col-sm-2 form-label">Designation</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="ib_d_f2" value="<?php echo $row['ib_d_f2']; ?>" name="ib_d_f2">
                        </div>
                      </div>

                      <div class="row  mb-3">
                        <label for="phone" class="col-sm-2 form-label">Date</label>
                        <div class="col-sm-10">
                          <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" id="ib_date_f2" name="ib_date_f2">
                        </div>
                      </div>

                    
                    </div>
                    <br>
                    <button type="submit" name="approval_by" class="btn btn-primary btn_reg_new">Save</button>

                  </form>

                  <hr>

                  <h6><b>Approved By Manager / HR</b></h6>

                  <div class="form-row">
                    <div class="form-group mb-3">
                      <?php echo isset($msg)?$msg:''; ?>
                      <label for="sign">Sign Here</label>
                        
                      <!-- Display the signature canvas -->
                      <div id="canvasDiv"></div>
                      <br>

                      <!-- Buttons for clearing and saving the signature -->
                      <button type="button" class="btn btn-danger" id="reset-btn">Clear</button>
                      <button type="button" class="btn btn-success" id="btn-save">Save</button>
                      <br><br>
                    </div>

                    <?php
                      // Select signature data for the specified user and status '2'
                      $select_sign = "SELECT * FROM signature WHERE user_id_s='$user' AND status='2' LIMIT 1";
                      $sql_sign = mysqli_query($link, $select_sign);  
                      $row_sign= mysqli_fetch_assoc($sql_sign);  // Fetch the result as an associative array

                      // Build the path to the signature image
                      $img_sign = "../signatures/" . $row_sign['signature_name'];
                    ?>

                    Your Signature:
                    <br>
                    <div class="form-group mb-3">
                      <img src="<?php echo $img_sign ?>" alt="" width="300px" length="300px">
                    </div>
                    <br>

                    <form id="signatureform" action="" style="display:none" method="post">
                      <!-- Hidden input to store the signature data -->
                      <input type="hidden" id="signature" name="signature">

                      <!-- Hidden input to indicate the form submission for signature -->
                      <input type="hidden" name="signaturesubmit" value="1">
                    </form>

                    <form id="" class="mb-3" action="#" method="POST">
                      <?php echo $msg_app1; ?>

                      <?php
                        // Get the 'user' parameter from the URL or form data
                        $user = $_GET['user'];

                        // Select data from the 'signature' table for the specified user and status '2'
                        $select_app ="SELECT * FROM signature WHERE user_id_s='$user' AND status='2'";
                        $sql = mysqli_query($link, $select_app);
                        $row = mysqli_fetch_assoc($sql);  // Fetch the result as an associative array
                      ?>
                      <!-- Hidden input field to store the user ID -->
                      <input type="hidden" class="form-control" value="<?php echo $user; ?>" id="user" name="user">

                      <div>
                        <div class="row  mb-3">
                          <label for="employee" class="col-sm-2 form-label">Name</label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="ap_name_f2" name="ap_name_f2" value="<?php echo $row['ap_name_f2']; ?>">
                          </div>
                        </div>

                        <div class="row  mb-3">
                          <label for="phone" class="col-sm-2 form-label">Designation</label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="ap_d_f2" name="ap_d_f2" value="<?php echo $row['ap_d_f2']; ?>">
                          </div>
                        </div>

                        <div class="row  mb-3">
                          <label for="phone" class="col-sm-2 form-label">Date</label>
                          <div class="col-sm-10">
                            <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" id="ap_date_f2" name="ap_date_f2">
                          </div>
                        </div>
                        
                        <div class="row  mb-3">
                          <label for="phone" class="col-sm-2 form-label">Remarks</label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="ap_remarks_f2" name="ap_remarks_f2" value="<?php echo $row['ap_remarks_f2']; ?>">
                          </div>
                        </div>
                      </div>
                      <br><br>

                      <a href="asset_sign_off_agreement.php?user=<?php echo $user; ?>" class="btn btn-secondary btn_reg_new">Previous</a>
                      <button type="submit" style="width: 200px;" name="save_hr_approved" class="btn btn-primary btn_reg_new">Save</button>
                      <a href="submited_form.php?user=<?php echo $_GET['user'] ?>" class="btn btn-secondary btn_reg_new">Next</a>

                    </form>
                  </div>
                </div>
              </div>

              <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
                <!-- Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> -->
              </div>

            </div>
          </div>
        </div>
      </section>
    </div>
  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.min.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

  <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha256-pasqAKBDmFT4eHoN2ndd6lN370kFiGUFyTiUHWhU7k8=" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.min.js"></script>
  <script>
      $(document).ready(() => {
          var canvasDiv = document.getElementById('canvasDiv');
          var canvas = document.createElement('canvas');
          canvas.setAttribute('id', 'canvas');
          canvasDiv.appendChild(canvas);
          $("#canvas").attr('height', $("#canvasDiv").outerHeight());
          $("#canvas").attr('width', $("#canvasDiv").width());
          if (typeof G_vmlCanvasManager != 'undefined') {
              canvas = G_vmlCanvasManager.initElement(canvas);
          }
          
          context = canvas.getContext("2d");
          $('#canvas').mousedown(function(e) {
              var offset = $(this).offset()
              var mouseX = e.pageX - this.offsetLeft;
              var mouseY = e.pageY - this.offsetTop;

              paint = true;
              addClick(e.pageX - offset.left, e.pageY - offset.top);
              redraw();
          });

          $('#canvas').mousemove(function(e) {
              if (paint) {
                  var offset = $(this).offset()
                  //addClick(e.pageX - this.offsetLeft, e.pageY - this.offsetTop, true);
                  addClick(e.pageX - offset.left, e.pageY - offset.top, true);
                  console.log(e.pageX, offset.left, e.pageY, offset.top);
                  redraw();
              }
          });

          $('#canvas').mouseup(function(e) {
              paint = false;
          });

          $('#canvas').mouseleave(function(e) {
              paint = false;
          });

          var clickX = new Array();
          var clickY = new Array();
          var clickDrag = new Array();
          var paint;

          function addClick(x, y, dragging) {
              clickX.push(x);
              clickY.push(y);
              clickDrag.push(dragging);
          }

          $("#reset-btn").click(function() {
              context.clearRect(0, 0, window.innerWidth, window.innerWidth);
              clickX = [];
              clickY = [];
              clickDrag = [];
          });

          $(document).on('click', '#btn-save', function() {
              var mycanvas = document.getElementById('canvas');
              var img = mycanvas.toDataURL("image/png");
              anchor = $("#signature");
              anchor.val(img);
              $("#signatureform").submit();
          });

          var drawing = false;
          var mousePos = {
              x: 0,
              y: 0
          };
          var lastPos = mousePos;

          canvas.addEventListener("touchstart", function(e) {
              mousePos = getTouchPos(canvas, e);
              var touch = e.touches[0];
              var mouseEvent = new MouseEvent("mousedown", {
                  clientX: touch.clientX,
                  clientY: touch.clientY
              });
              canvas.dispatchEvent(mouseEvent);
          }, false);


          canvas.addEventListener("touchend", function(e) {
              var mouseEvent = new MouseEvent("mouseup", {});
              canvas.dispatchEvent(mouseEvent);
          }, false);


          canvas.addEventListener("touchmove", function(e) {

              var touch = e.touches[0];
              var offset = $('#canvas').offset();
              var mouseEvent = new MouseEvent("mousemove", {
                  clientX: touch.clientX,
                  clientY: touch.clientY
              });
              canvas.dispatchEvent(mouseEvent);
          }, false);



          // Get the position of a touch relative to the canvas
          function getTouchPos(canvasDiv, touchEvent) {
              var rect = canvasDiv.getBoundingClientRect();
              return {
                  x: touchEvent.touches[0].clientX - rect.left,
                  y: touchEvent.touches[0].clientY - rect.top
              };
          }


          var elem = document.getElementById("canvas");

          var defaultPrevent = function(e) {
              e.preventDefault();
          }
          elem.addEventListener("touchstart", defaultPrevent);
          elem.addEventListener("touchmove", defaultPrevent);


          function redraw() {
              //
              lastPos = mousePos;
              for (var i = 0; i < clickX.length; i++) {
                  context.beginPath();
                  if (clickDrag[i] && i) {
                      context.moveTo(clickX[i - 1], clickY[i - 1]);
                  } else {
                      context.moveTo(clickX[i] - 1, clickY[i]);
                  }
                  context.lineTo(clickX[i], clickY[i]);
                  context.closePath();
                  context.stroke();
              }
          }
      })

  </script>

</body>

</html>