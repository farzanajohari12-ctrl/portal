<!-- Basic Modal update-->
<div class="modal fade" id="basicModal<?php echo $rowu['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- General Form Elements -->
                <form method="post" action="process.php">

                    <div class="row mb-3">
                        <label for="inputText" class="col-sm-3 col-form-label">Username</label>
                        <div class="col-sm-9">
                            <input type="text" pattern="[a-zd.]{1,15}" name="username" id="username" value="<?php echo $rowu['username'] ?>" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <input type="hidden" name="user_id" id="user_id" value="<?php echo $rowu['id'] ?>" class="form-control" required>
                        
                        <label for="inputText" class="col-sm-3 col-form-label">First Name</label>
                        <div class="col-sm-9">
                            <input type="text" name="name" id="name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $rowu['name'] ?>" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="inputText" class="col-sm-3 col-form-label">Last Name</label>
                        <div class="col-sm-9">
                            <input type="text" name="lastname" id="lastname" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $rowu['lastname'] ?>" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="tel" class="col-sm-3 col-form-label">Mobile Number</label>
                        <div class="col-sm-9">
                            <input type="tel" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" class="form-control" value="<?php echo $rowu['phone'] ?>" id="tel" name="tel" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="tel" class="col-sm-3 col-form-label">Email</label>
                        <div class="col-sm-9">
                            <input type="email" class="form-control" value="<?php echo $rowu['email'] ?>" id="email" name="email" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="Address" class="col-sm-3 col-form-label">Address</label>
                        <div class="col-sm-9">
                            <textarea id="address" class="form-control" name="address" cols="50" rows="3" style="text-transform: capitalize;"><?php echo $rowu['address']; ?></textarea>
                        </div>
                    </div>
            
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="update_user" class="btn btn-primary">Save changes</button>
                    </div>

                </form><!-- End General Form Elements -->
            </div>
        </div>
    </div>
</div>
<!-- End Basic Modal-->