<!-- Basic Modal update-->
<div class="modal fade" id="basicModal<?php echo $row['group_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <!-- Modal Title -->
        <h5 class="modal-title">Edit Group</h5>
        
        <!-- Close Button -->
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- General Form Elements -->
        <form method="post" action="process.php">

          <div class="row mb-3">
            <!-- Hidden Input for Group ID -->
            <input type="hidden" name="group_id" id="group_id" value="<?php echo $row['group_id'] ?>" class="form-control" required>
          
            <label for="inputText" class="col-sm-3 col-form-label">Group Name <span class="required">*</span></label>
            <div class="col-sm-9">
              <!-- Group Name Input -->
              <input type="text" name="gname" id="gname" pattern="[a-zA-Z\s]+" title="Please enter on alphabets only." value="<?php echo $row['name'] ?>" class="form-control" required>
            </div>
          </div>
        
          <div class="row mb-3">
            <label for="inputDate" class="col-sm-3 col-form-label">Date <span class="required">*</span></label>
            <div class="col-sm-9">
              <!-- Date Input -->
              <input type="date" name="gdate" id="gdate" value="<?php echo $row['date'] ?>" class="form-control" required>
            </div>
          </div>

          <!-- Modal Footer with Close and Save Changes Buttons -->
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" name="update_group" class="btn btn-primary">Save changes</button>
          </div>

        </form><!-- End General Form Elements -->
    </div>
  </div>
</div>
<!-- End Basic Modal-->