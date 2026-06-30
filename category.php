<?php
  // Including the header, sidebar, and database connection files
  include('header.php');
  include('sidebar.php');
  include_once 'database/db.php';

  //Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

?>
  <main id="main" class="main">

    <!-- Start Page Title -->
    <div class="pagetitle">
      <h1>List of Categories</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">List of Categories</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section>
      <!-- Category List -->
      <div class="col-12">
        <div class="card recent-sales overflow-auto">
          <div class="card-body">
            <h5 class="card-title">List of Categories</span></h5>

            <div style="text-align: right;">
              <!-- "Add Category" button that triggers a modal with the ID "category" -->
              <a href="#category" type="button" class="btn btn-primary"><i class="bi bi-plus"></i>Add Category</a>
            </div>

            <!-- Table for displaying category data -->
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <!-- Table headers -->
                  <th scope="col">No</th>
                  <th scope="col">Name</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  // Fetching categories from the database
                  $ctg = mysqli_query($link, "SELECT * FROM category WHERE c_name IS NOT NULL");
                  $count = 0;

                  if(mysqli_num_rows($ctg) > 0){
                    while($row = mysqli_fetch_array($ctg)){
                      $count++;
                      
                    
                ?>
                <tr id="<?php echo $row['c_id'] ?>">
                  <!-- Displaying category information in each row -->
                  <th scope="row"><?php echo $count; ?></th>
                  <td><?php echo $row['c_name'] ?></td>
                  <td>
                    <!-- Edit and delete buttons with hidden form field -->
                    <a class="btn btn-success font-button" data-bs-toggle="modal" title="edit" data-bs-target="#basicModal<?php echo $row['c_id'] ?>" href="#"><i class="bi bi-pencil-square font-button"></i></a>
                    <input type="hidden" class="delete_id_value_c_img" value="<?php echo $row['c_id']; ?>">
                    <a href="javascript:void(0)" onClick="deletecategory(<?php echo $row['c_id']; ?>)" type="button" class="btn btn-danger font-button delete_btn_ajax_c_img"><i class="bi bi-trash"></i></a>
                  </td>
                </tr>
                
                <!-- Include the category update modal -->
                <?php include('category-update-modal.php'); ?>

                <?php
                    }
                  }else{
                    echo "0 results";
                  }
                ?>
                
              </tbody>

              
            </table>
          </div>
        </div>
      </div><!-- End Category List -->
    </section>

    <!-- Create new Category -->
    <section class="section">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title" id="category">Add Category</h5>

            <!-- General Form Elements -->
            <form method="post" action="process.php" enctype="multipart/form-data">

              <!-- First input field for entering the category name -->
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Category Name <span class="required">*</span></label>
                <div class="col-sm-10">
                  <!-- Input field for the category name with pattern restriction -->
                  <input type="text" name="c_name" id="c_name" pattern="[a-zA-Z\s]+" title="Please enter on alphabets only." class="form-control" required>
                </div>
              </div>

              <!-- Second row with a button for submitting the form -->
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label"></label>
                <div class="col-sm-10">
                  <!-- Submit button to save changes, with the name "add-category" -->
                  <button type="submit" class="btn btn-primary" name="add-category">Save Changes </button>
                </div>
              </div>

            </form><!-- End General Form Elements -->

          </div>
        </div>
      </div>
    </section>


  </main><!-- End #main -->

<?php
  // Including the footer to display footer content
  include('footer.php');
?>

