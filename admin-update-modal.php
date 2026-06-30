
<!-- Basic Modal for updating admin information -->
<div class="modal fade" id="basicModal<?php echo $rowu['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <!-- Title for the modal -->
                <h5 class="modal-title">Edit Admin</h5>
                
                <!-- Close button for the modal -->
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Form for updating admin details -->
                <form method="post" action="process.php">

                    <!-- Input field for Username -->
                    <div class="row mb-3">
                        <label for="inputText" class="col-sm-3 col-form-label">Username <span class="required">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" pattern="[a-zd.]{1,15}" name="username" id="username" value="<?php echo $rowu['username'] ?>" class="form-control" required>
                        </div>
                    </div>

                    <!-- Input field for Email -->
                    <div class="row mb-3">
                        <label for="inputText" class="col-sm-3 col-form-label">Email Address (Company) <span class="required">*</span></label>
                        <div class="col-sm-9">
                            <input type="email" name="email" id="email" value="<?php echo $rowu['email'] ?>" class="form-control" required>
                        </div>
                    </div>

                    <!-- Hidden input fields for user ID and other details -->
                    <input type="hidden" name="user_id" id="user_id" value="<?php echo $rowu['id'] ?>" class="form-control" required>
                    <input type="hidden" name="user_id_r" id="user_id_r" value="<?php echo $rowu['form_userid'] ?>" class="form-control" required>
                        
                    <!-- Input field for First Name -->
                    <div class="row mb-3">
                        <label for="inputText" class="col-sm-3 col-form-label">First Name <span class="required">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="name" id="name" value="<?php echo $rowu['name'] ?>" class="form-control" required>
                        </div>
                    </div>

                    <!-- Input field for Last Name -->
                    <div class="row mb-3">
                        <label for="inputText" class="col-sm-3 col-form-label">Last Name <span class="required">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="lastname" id="lastname" value="<?php echo $rowu['lastname'] ?>" class="form-control" required>
                        </div>
                    </div>

                    <!-- Input field for Phone Number -->
                    <div class="row mb-3">
                        <label for="tel" class="col-sm-3 col-form-label">HP# <span class="required">*</span></label>
                        <div class="col-sm-9">
                            <input type="tel" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" class="form-control" value="<?php echo $rowu['phone'] ?>" id="tel" name="tel" required>
                        </div>
                    </div>

                    <!-- Textarea for Address -->
                    <div class="row mb-3">
                        <label for="Address" class="col-sm-3 col-form-label">Address <span class="required">*</span></label>
                        <div class="col-sm-9">
                            <textarea required id="address" class="form-control" name="address" cols="50" rows="3" style="text-transform: capitalize;"><?php echo $rowu['address'] ?></textarea>
                        </div>
                    </div>
                    
                    <!-- Modal footer with close and submit buttons -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <?php if($rowu['allow'] == "0"){
                            ?>
                            <button type="submit" name="update_admin" class="btn btn-primary">Save changes</button>
                            <?php
                        }else{
                            ?>
                            <button type="submit" name="update_admin_user" class="btn btn-primary">Save changes</button>
                            <?php
                        }
                        ?>
                    
                    </div>

                </form><!-- End General Form Elements -->
            </div>
        </div>
    </div>
</div>
<!-- End Basic Modal-->