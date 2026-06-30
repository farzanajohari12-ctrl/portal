<?php

  // Include the database connection file
  require_once 'database/db.php';

  // Retrieve the user ID from the session
  $id = $_SESSION["id"];

  // Construct the SQL query to select user information based on the user ID
  $sql ="SELECT * FROM user WHERE id='".$id."'";
  
  // Execute the SQL query
  $res = mysqli_query($link, $sql);

  // Fetch the first row from the result set as an associative array
  $row=mysqli_fetch_array($res);

  // Extract the 'role' value from the fetched row
  $role = $row["role"];
  
?>

<?php
  if($role=="1"){
?>

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; All Rights Reserved <script>document.write(new Date().getFullYear())</script>
      FRONIX SDN BHD | INTRA LOGYC SDN BHD
    </div>
  </footer><!-- End Footer -->

<?php
  }else{
    ?>
      <!-- ======= Footer ======= -->
      <footer id="footer" class="footer">
        <div class="copyright">
          INTRA LOGYC | SINGLE SIGN ON 
        </div>
      </footer><!-- End Footer -->

    <?php
  }
?>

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
  <script src="assets/js/custom-group.js"></script>
  <!-- <script src="assets/js/sweetalert.min.js"></script> -->

  <!-- Success update alert -->
  <!-- SweetAlert2 Library -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if(isset($_SESSION['status']) && $_SESSION['status'] != ''): ?>
        
        const statusMsg = "<?= $_SESSION['status']; ?>";
        const statusCode = "<?= $_SESSION['status_code']; ?>"; // success, error, warning, info

        Swal.fire({
            icon: statusCode,
            title: statusCode.charAt(0).toUpperCase() + statusCode.slice(1),
            text: statusMsg,
            confirmButtonColor: '#3085d6', // Matching the "Dark" button look from the UI
            confirmButtonText: 'OK',
            customClass: {
                popup: 'rounded-4', // Modern rounded corners
                confirmButton: 'px-4 py-2'
            },
            showClass: {
                popup: 'animate__animated animate__fadeInUp animate__faster'
            }
        });

        <?php 
            // Crucial: Clear the session so the alert doesn't pop up again on refresh
            unset($_SESSION['status']);
            unset($_SESSION['status_code']);
        ?>
    <?php endif; ?>
});
</script>

  <!-- Delete groups product -->
  <script src="https://code.jquery.com/jquery-3.6.1.js"></script>
  <script>
    function deletegroupproduct(gid)
    {
      var deleteid = gid;
      console.log(deleteid);

      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "POST",
            url: "process.php",
            data: {
              "delete_btn_set": 1,
              "delete_id": deleteid,
            },
            success: function (response) {
              swal("Data Deleted Successfully!", {
                icon: "success",
              }).then((result) => {
                location.reload();
              });
            }
          });
          
        }
      });
    }
  </script>

  <!-- Delete product user -->
  <script>
    function deleteproductuser(productid,uid)
    {
      var deleteid = productid;
      var deleteid1 = uid;
      console.log(deleteid);
      console.log(deleteid1);

      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "POST",
            url: "process.php",
            data: {
              "delete_btn_set_p": 1,
              "delete_id_p": deleteid,
              "delete_id_u": deleteid1,
            },
            success: function (response) {
              swal("Data Deleted Successfully!", {
                icon: "success",
              }).then((result) => {
                location.reload();
              });
            }
          });
          
        }
      });
    }
  </script>

  <!-- Delete product group -->
  <script>
    function deleteproductGroup(product)
    {
      var deleteid = product;
      console.log(deleteid);

      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "POST",
            url: "process.php",
            data: {
              "delete_btn_set_p_group": 1,
              "delete_id_p": deleteid,
            },
            success: function (response) {
              swal("Data Deleted Successfully!", {
                icon: "success",
              }).then((result) => {
                location.reload();
              });
            }
          });
          
        }
      });
    }
  </script>

  <!-- Delete product list/image -->
  <script>
    function deletelistproduct(pid)
    {
      var deleteid = pid;
      console.log(deleteid);

      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "POST",
            url: "process.php",
            data: {
              "delete_btn_set_p_img": 1,
              "delete_id_p_img": deleteid,
            },
            success: function (response) {
              swal("Data Deleted Successfully!", {
                icon: "success",
              }).then((result) => {
                location.reload();
              });
            }
          });
          
        }
      });
    }
  </script>

  <!-- Delete user -->
  <script>
    function deleteusers(uid)
    {
      var deleteid = uid;
      console.log(deleteid);

      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "POST",
            url: "process.php",
            data: {
              "delete_btn_set_user": 1,
              "delete_id_user": deleteid,
            },
            success: function (response) {
              swal("Data Deleted Successfully!", {
                icon: "success",
              }).then((result) => {
                location.reload();
              });
            }
          });
          
        }
      });
    }
  </script>

  <!-- Delete admin -->
  <script>
    function deleteadmin(id)
    {
      var deleteid = id;
      console.log(deleteid);

      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "POST",
            url: "process.php",
            data: {
              "delete_btn_set_admin": 1,
              "delete_id_admin": deleteid,
            },
            success: function (response) {
              swal("Data Deleted Successfully!", {
                icon: "success",
              }).then((result) => {
                location.reload();
              });
            }
          });
          
        }
      });
    }
  </script>

  <!-- Delete users from group -->
  <script>
    $(document).ready(function (){
      $('.delete_btn_ajax_user_group').click(function (e){
        e.preventDefault();

        var deleteid = $(this).closest("tr").find('.delete_id_value_user_group').val();
        // console.log(deleteid);
        swal({
          title: "Are you sure?",
          text: "Once deleted, you will not be able to recover this data!",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            $.ajax({
              type: "POST",
              url: "process.php",
              data: {
                "delete_btn_set_user_group": 1,
                "delete_id_user_group": deleteid,
              },
              success: function (response) {
                swal("Data Deleted Successfully!", {
                  icon: "success",
                }).then((result) => {
                  location.reload();
                });
              }
            });
            
          }
        }); 
      });
    });
  </script>

  <!-- Delete category -->
  <script>
    function deletecategory(cid)
    {
      var deleteid = cid;
      console.log(deleteid);

      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "POST",
            url: "process.php",
            data: {
              "delete_btn_set_c": 1,
              "delete_id_c": deleteid,
            },
            success: function (response) {
              swal("Data Deleted Successfully!", {
                icon: "success",
              }).then((result) => {
                location.reload();
              });
            }
          });
          
        }
      });
    }
  </script>

  <!-- Delete document -->
  <script>
    function deletedocument(eh_id)
    {
      //e.preventDefault();
      var deleteid = eh_id;
      console.log(deleteid);

      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "POST",
            url: "process.php",
            data: {
              "delete_btn_set_u": 1,
              "delete_id_u": deleteid,
            },
            success: function (response) {
              swal("Data Deleted Successfully!", {
                icon: "success",
              }).then((result) => {
                location.reload();
              });
            }
          });
          
        }
      });
    }
  </script>

  <!-- Delete email signature -->
  <script>
    function deleteemailsignature(es_id)
    {
      //e.preventDefault();
      var deleteid = es_id;
      console.log(deleteid);

      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "POST",
            url: "process.php",
            data: {
              "delete_btn_set_email_signature": 1,
              "delete_id_email_signature": deleteid,
            },
            success: function (response) {
              swal("Data Deleted Successfully!", {
                icon: "success",
              }).then((result) => {
                location.reload();
              });
            }
          });
          
        }
      });
    }
  </script>

  <!-- Delete asset return user list -->
  <script>
    $(document).ready(function (){
      $('.delete_btn_ajax_fr').click(function (e){
        e.preventDefault();

        var deleteid = $(this).closest("tr").find('.delete_id_value_fr').val();
        // console.log(deleteid);
        swal({
          title: "Are you sure?",
          text: "Once deleted, you will not be able to recover this data!",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            $.ajax({
              type: "POST",
              url: "process.php",
              data: {
                "delete_btn_set_fr": 1,
                "delete_id_fr": deleteid,
              },
              success: function (response) {
                swal("Data Deleted Successfully!", {
                  icon: "success",
                }).then((result) => {
                  location.reload();
                });
              }
            });
            
          }
        });
      });
    });
  </script>

  <!-- Min/max dashboard -->
  <script>
    $(document).ready(function () {
      $(".scorec").click(function () {
        var dataId = $(this).attr("data-id");
        var idData = $("#appSection-" + dataId);

        // Toggle between plus and minus classes
        if ($(this).hasClass("bi-plus")) {
          $(this).removeClass("bi-plus").addClass("bi-dash-circle");
        } else {
          $(this).removeClass("bi-dash-circle").addClass("bi-plus");
        }

        // Toggle the display of the content
        idData.toggle();
      });
    });
  </script>

  <!-- Function to direct link -->
  <script>
    function status_update_user(value,id){
      let url = "https://dev.intralogyc.com/portal.intralogyc/user.php";
      window.location.href= url+"?idU="+id+"&status="+value;
    }

    function status_update_admin(value,id){
      let url = "https://dev.intralogyc.com/portal.intralogyc/admin.php";
      window.location.href= url+"?idA="+id+"&status="+value;
    }

    function update_company(value,form_userid){
      let url = "https://dev.intralogyc.com/portal.intralogyc/user.php";
      window.location.href= url+"?idC="+form_userid+"&company="+value;
    }

    function update_user_approval(value,id){
      let url = "https://dev.intralogyc.com/portal.intralogyc/awaiting-approval.php";
      window.location.href= url+"?idCU="+id+"&user_approval="+value;
    }
  </script>

  <!-- Copy row success -->
  <script>
    $('#example').on('click', '.btn-packets', function() {

      var copy_application=$(this).data('consignmentid');

      $.ajax({
        type: "POST",
        url: "process.php",
        data: {
          copy_application: copy_application },
        success: function(msg) {
            swal("Data Copied Successfully !", {
            icon: "success",
          }).then((result) => {
            location.reload();
          });
        }
      })

    })
  </script>

  <!-- Calculate age -->
  <script type="text/javascript">
    function formatDate(date){
      var d = new Date(date),
      month = '' + (d.getMonth() + 1),
      day = '' + d.getDate(),
      year = d.getFullYear();

      if (month.length < 2) month = '0' + month;
      if (day.length < 2) day = '0' + day;

      return [year, month, day].join('-');

    }

    function getAge(dateString){
      var birthdate = new Date().getTime();
      if (typeof dateString === 'undefined' || dateString === null || (String(dateString) === 'NaN')){
      // variable is undefined or null value
      birthdate = new Date().getTime();
      }
      birthdate = new Date(dateString).getTime();
      var now = new Date().getTime();
      // now find the difference between now and the birthdate
      var n = (now - birthdate)/1000;
      if (n < 604800){ // less than a week
      var day_n = Math.floor(n/86400);
      if (typeof day_n === 'undefined' || day_n === null || (String(day_n) === 'NaN')){
      // variable is undefined or null
      return '';
      }else{
      return day_n + ' day' + (day_n > 1 ? 's' : '') + ' old';
      }
      } else if (n < 2629743){ // less than a month
      var week_n = Math.floor(n/604800);
      if (typeof week_n === 'undefined' || week_n === null || (String(week_n) === 'NaN')){
      return '';
      }else{
      return week_n + ' week' + (week_n > 1 ? 's' : '') + ' old';
      }
      } else if (n < 31562417){ // less than 24 months
      var month_n = Math.floor(n/2629743);
      if (typeof month_n === 'undefined' || month_n === null || (String(month_n) === 'NaN')){
      return '';
      }else{
      return month_n + ' month' + (month_n > 1 ? 's' : '') + ' old';
      }
      }else{
      var year_n = Math.floor(n/31556926);
      if (typeof year_n === 'undefined' || year_n === null || (String(year_n) === 'NaN')){
      return year_n = '';
      }else{
      return year_n + ' year' + (year_n > 1 ? 's' : '') + ' old';
      }
      }
    }

    function getAgeVal(pid){
      var birthdate = formatDate(document.getElementById("dob_f1").value);
      var count = document.getElementById("dob_f1").value.length;
      if (count=='10'){
      var age = getAge(birthdate);
      var str = age;
      var res = str.substring(0, 1);
      if (res =='-' || res =='0'){
      document.getElementById("dob_f1").value = "";
      document.getElementById("age_f1").value = "";
      $('#dob_f1').focus();
      return false;
      }else{
      document.getElementById("age_f1").value = age;
      }
      }else{
      document.getElementById("age_f1").value = "";
      return false;
      }
    }
  </script>

  <!-- Delete certificate -->
  <script>
    $(document).ready(function (){
      $('.deleteFileUpload').click(function (e){
        e.preventDefault();

        var deleteid = $(this).attr("data-id");
        console.log(deleteid);

        swal({
          title: "Are you sure?",
          text: "Once deleted, you will not be able to recover this data!",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            $.ajax({
              type: "POST",
              url: "process.php",
              data: {
                "delete_btn_set_certificate": 1,
                "delete_id_ct": deleteid,
              },
              success: function (response) {
                swal("Data Deleted Successfully!", {
                  icon: "success",
                }).then((result) => {
                  location.reload();
                });
              }
            });
            
          }
        }); 
      });
    });
  </script>

  <!-- Delete signature -->
  <script>
    function deletesignature(uid)
    {
      var deleteid = uid;
      console.log(deleteid);
      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "POST",
            url: "process.php",
            data: {
              "delete_btn_set_signature": 1,
              "delete_id_user": deleteid,
            },
            success: function (response) {
              swal("Data Deleted Successfully!", {
                icon: "success",
              }).then((result) => {
                location.reload();
              });
            }
          });
          
        }
      });
    }
  </script>

  <!-- Delete user group -->
  <script>
    function deleteusergroup(gid,uid)
    {
      var deleteid = gid;
      var deleteid1 = uid;
      console.log(deleteid);
      swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this data!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "POST",
            url: "process.php",
            data: {
              "delete_btn_set_gu": 1,
              "delete_id_gu": deleteid,
              "delete_id_u": deleteid1,
            },
            success: function (response) {
              swal("Data Deleted Successfully!", {
                icon: "success",
              }).then((result) => {
                location.reload();
              });
            }
          });
          
        }
      });
    }
  </script>

  <!-- Toggle switch -->
  <script>
    function toggleform1(user_id_f1, permission_f1)
    {
      var user_id_f1 = user_id_f1;
      var permission_f1 = permission_f1;
      console.log(user_id_f1);

      $.ajax({
        type: "POST",
        url: "process.php",
        data: {
          "btn_set_toggle_f1": 1,
          "user_id_f1": user_id_f1,
        },
        success: function (response) {
          if(permission_f1 == "1"){
            swal("Edited is OFF!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });
          }else {
            swal("Edited is ON!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });

          }
          
        }
      });     
    } 
  </script>

  <!-- Toggle form ptb -->
  <script>
    function toggleformptb(form_ptb_userid, ptbform_permission)
    {
      //e.preventDefault();
      var form_ptb_userid = form_ptb_userid;
      var ptbform_permission = ptbform_permission;
      console.log(form_ptb_userid);

      $.ajax({
        type: "POST",
        url: "process.php",
        data: {
          "btn_set_toggle_fptb": 1,
          "form_ptb_userid": form_ptb_userid,
        },
        success: function (response) {
          if(ptbform_permission == "1"){
            swal("Edited is OFF!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });
          }else {
            swal("Edited is ON!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });

          }
          
        }
      });     
    }
  </script>

  <!-- Toggle form 2 -->
  <script>
    function toggleform2(user_id_f2, permission_f2)
    {
      //e.preventDefault();
      var user_id_f2 = user_id_f2;
      var permission_f2 = permission_f2;
      console.log(user_id_f2);

      $.ajax({
        type: "POST",
        url: "process.php",
        data: {
          "btn_set_toggle_f2": 1,
          "user_id_f2": user_id_f2,
        },
        success: function (response) {
          if(permission_f2 == "1"){
            swal("Edited is OFF!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });
          }else {
            swal("Edited is ON!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });

          }
          
        }
      });               
    }
  </script>

  <!-- Toggle form 3 -->
  <script>
    function toggleform3(user_id_f3, permission_f3)
    {
      //e.preventDefault();
      var user_id_f3 = user_id_f3;
      var permission_f3 = permission_f3;
      console.log(user_id_f3);

      $.ajax({
        type: "POST",
        url: "process.php",
        data: {
          "btn_set_toggle_f3": 1,
          "user_id_f3": user_id_f3,
        },
        success: function (response) {
          if(permission_f3 == "1"){
            swal("Edited is OFF!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });
          }else {
            swal("Edited is ON!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });

          }
          
        }
      });       
    }
  </script>

  <!-- Toggle form return -->
  <script>
    function toggleformreturn(form_return_asset_userid, permission_return_asset)
    {
      //e.preventDefault();
      var form_return_asset_userid = form_return_asset_userid;
      var permission_return_asset = permission_return_asset;
      console.log(form_return_asset_userid);

      $.ajax({
        type: "POST",
        url: "process.php",
        data: {
          "btn_set_toggle_freturn": 1,
          "form_return_asset_userid": form_return_asset_userid,
        },
        success: function (response) {
          if(permission_return_asset == "1"){
            swal("Edited is OFF!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });
          }else {
            swal("Edited is ON!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });

          }
          
        }
      });      
    }
  </script>

  <!-- Toggle form rl -->
  <script>
    function toggleformrl(useridform_rl, permission_resign)
    {
      //e.preventDefault();
      var useridform_rl = useridform_rl;
      var permission_resign = permission_resign;
      console.log(useridform_rl);

      $.ajax({
        type: "POST",
        url: "process.php",
        data: {
          "btn_set_toggle_rl": 1,
          "useridform_rl": useridform_rl,
        },
        success: function (response) {
          if(permission_resign == "1"){
            swal("Edited is OFF!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });
          }else {
            swal("Edited is ON!", {
              icon: "success",
            }).then((result) => {
              location.reload();
            });

          }
          
        }
      });
    }
  </script>

</body>

</html>