<!-- Modal for editing category information with dynamic ID -->
<div class="modal fade" id="basicModal<?php echo $row['c_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <!-- Modal title for editing category -->
        <h5 class="modal-title">Edit Category</h5>
        
        <!-- Close button for the modal -->
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

      </div>
      <div class="modal-body">
        <!-- General Form Elements for updating category information -->
        <form method="post" action="process.php" enctype="multipart/form-data">

          <?php
            // Fetching existing category information from the database
            $query = "SELECT * FROM category WHERE c_name IS NOT NULL";
            $result = mysqli_query($link, $query);
          ?>

          <div class="row mb-3">
            
            <!-- Row for the hidden input field to store the category ID -->
            <input type="hidden" name="c_id" id="c_id" value="<?php echo $row['c_id'] ?>" class="form-control" required>
          
            <!-- Label and input field for updating the category name -->
            <label for="inputText" class="col-sm-3 col-form-label">Category Name <span class="required">*</span></label>
            <div class="col-sm-9">
              <input type="text" name="c_name" id="c_name" pattern="[a-zA-Z\s]+" title="Please enter on alphabets only."  value="<?php echo $row['c_name'] ?>" class="form-control" required>
            </div>

          </div>

          <!-- Modal footer with close and save changes buttons -->
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" name="update_category" class="btn btn-primary">Save changes</button>
          </div>

        </form><!-- End General Form Elements -->
    </div>
  </div>
</div>
<!-- End Basic Modal-->