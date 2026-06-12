<?php
include "header.php";
?>

<script>
function signup(element)
{
    var first_name = $("[name='first_name']").val();
    var last_name = $("[name='last_name']").val();
    var address = $("[name='address']").val();
    var phone = $("[name='phone']").val();

    if(phone == 0 || phone == '' || phone === undefined || phone.length < 9)
    {
        alert('Please enter a valid phone number');
        return;
    }
    
    var country_id = $("[name='country_id'] option:selected").val();

    if(first_name == '' || last_name == '' || first_name.length < 3 || last_name.length < 3)
    {
        alert('Please enter valid first and last name');
        return;
    }

    if(country_id == 0 || country_id == '' || country_id === undefined)
    {
        alert('Please select a residence');
        return;
    }

    var password = $("[name='password']").val();
    var confirm_password = $("[name='confirm_password']").val();
    
    if(password != confirm_password)
    {
        alert("Passwords do not match");
        return;
    }
    
    var pass_data = new FormData();
    pass_data.append('first_name', first_name);
    pass_data.append('last_name', last_name);
    pass_data.append('address', address);
    pass_data.append('phone', phone);
    pass_data.append('img', $("[name='img']")[0].files[0]);
    pass_data.append('country_id', country_id);
    pass_data.append('password', password);

    $.ajax({
        type: "POST",
        url: "signup_crud.php",
        data: pass_data,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(response) {
            if(response.status == "ok")
            {
                $("#response-msg").css({color: "#10b981"});
                $("#response-msg").text(response.contentMsg);    
                setTimeout(function(){ 
                    location.href = "signin.php";
                }, 2000);
            }
            else if(response.status == "error")
            {
                $("#response-msg").css({color: "#ef4444"});
                $("#response-msg").text(response.contentMsg);    
            }
        }
    });
}
</script>

<div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 180px);">
    <div class="card p-4 p-md-5" style="max-width: 800px; width: 100%;">
        
        <div class="text-center mb-4">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; background: rgba(99, 102, 241, 0.1); border-radius: 16px; border: 1px solid rgba(99, 102, 241, 0.2);">
                <i class="fas fa-user-plus fa-2x text-primary" style="text-shadow: 0 0 10px rgba(99, 102, 241, 0.3);"></i>
            </div>
            <h3 class="fw-bold mb-1" style="color: var(--text-main);">Create Account</h3>
            <p class="text-muted small">Register to secure and monitor your endpoints</p>
        </div>

        <form action="#">
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">First Name<sup>*</sup></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="first_name" class="form-control" placeholder="John">
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Last Name<sup>*</sup></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="last_name" class="form-control" placeholder="Doe">
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Profile Picture</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-image"></i></span>
                        <input type="file" name="img" class="form-control">
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Country<sup>*</sup></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-globe"></i></span>
                        <select class="form-select" name="country_id" id="country_id">
                            <option value="">Select Country</option>
                            <?php
                            $query_country = mysqli_query($connect, "SELECT * FROM country ORDER BY id DESC ");
                            while ($row_country = mysqli_fetch_array($query_country)) {
                            ?>
                            <option value="<?php echo $row_country['id']; ?>">
                                <?php echo htmlspecialchars($row_country['name']); ?>
                            </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                        <input type="text" class="form-control" name="address" placeholder="Village / Street / Building Address">
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Phone<sup>*</sup></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                        <input type="tel" name="phone" class="form-control" placeholder="e.g. +966 50 123 4567">
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Password<sup>*</sup></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Create password">
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Confirm Password<sup>*</sup></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password">
                    </div>
                </div>

                <div class="col-12 text-center pt-3">
                    <button type="button" onclick="signup(this)" class="btn btn-primary w-100 py-3">
                        <i class="fas fa-user-plus me-2"></i>Sign Up
                    </button>
                </div>

                <div class="col-12 text-center mt-3">
                    <a href="signin.php" class="small text-decoration-none">Already have an account? Login</a>
                </div>

                <div id="response-msg" class="text-center mt-2 fw-bold small"></div>

            </div>
        </form>

    </div>
</div>

<?php
include "footer.php";
?>
