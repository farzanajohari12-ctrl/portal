<!-- Basic Modal update-->
<div class="modal fade" id="basicModal<?php echo $row['p_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Application</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- General Form Elements -->
        <form method="post" action="process.php" enctype="multipart/form-data">

          <?php
            // Execute a SQL query to fetch data from the category table
            $query = "SELECT * FROM category WHERE c_name IS NOT NULL";
            $result = mysqli_query($link, $query);
          ?>

          <div class="row mb-3">
            <!-- Hidden input field to store the product ID -->
            <input type="hidden" name="p_id" id="p_id" value="<?php echo $row['p_id'] ?>" class="form-control" required>
            <label for="inputText" class="col-sm-3 col-form-label">Name <span class="required">*</span></label>
            <div class="col-sm-9">
              <!-- Input field for product name -->
              <input type="text" name="pname" id="pname" value="<?php echo $row['p_name'] ?>" class="form-control" required>
            </div>
          </div>
        
          <!-- Input field for product URL -->
          <div class="row mb-3">
            <label for="inputText" class="col-sm-3 col-form-label">URL <span class="required">*</span></label>
            <div class="col-sm-9">
            <input type="url" name="link" id="link" value="<?php echo $row['link'] ?>" class="form-control" required>
            </div>
          </div>

          <div class="row mb-3">
            <label for="inputText" class="col-sm-3 col-form-label">Current Photo <span class="required">*</span></label>
            <div class="col-sm-9">
              <!-- Display current product photo and store previous image name -->
              <?php
                $img = "./img/" . $row['p_img'];
              ?>
              <img src="<?php echo $img ?>" height="70px" width="70px" />
              <input type="hidden" name="previous" id="previous" value="<?php echo $row['p_img'] ?>" class="form-control">
            </div>
          </div>

          <!-- Input field for uploading a new product photo -->
          <div class="row mb-3">
            <label for="inputText" class="col-sm-3 col-form-label">New Photo</label>
            <div class="col-sm-9">
              <input type="file" name="uploadfile" id="uploadfile" value="<?php echo $row['p_img'] ?>" class="form-control">
            </div>
          </div>

          <div class="row mb-3">
            <label for="inputText" class="col-sm-3 col-form-label">Category <span class="required">*</span></label>
            <div class="col-sm-9">
              <!-- Dropdown menu for selecting product category -->
              <select name="category_id" id="category_id" class="form-control">
                <!-- Loop through the categories and generate options -->
                <?php foreach($result as $rows):?>
                <option value="<?php echo $rows['c_id']; ?>"<?php if($rows['c_id'] == $row['category_id']) echo 'selected="selected"'; ?>>
                <?php echo $rows['c_name']; ?></option>
                <?php endforeach;?>

              </select>
              
            </div>
          </div>

          <!-- Textarea for product description -->
          <div class="row mb-3">
            <label for="inputText" class="col-sm-3 col-form-label">Description</label>
            <div class="col-sm-9">
              <textarea id="desc" name="desc" class="form-control" name="desc" rows="3" cols="50"><?php echo $row['description'] ?></textarea>
            </div>
          </div>

          <!-- Modal footer with close and save changes buttons -->
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" name="update_product_list" class="btn btn-primary">Save changes</button>
          </div>

        </form><!-- End General Form Elements -->
    </div>
  </div>
</div>