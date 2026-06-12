<?php
include "header.php";
?>

<script>
function signin(element)
{
    var phone = $("[name='phone']").val();

    if(phone == 0 || phone == '' || phone === undefined || phone.length < 9)
    {
        alert('Please enter a valid phone number');
        return;
    }

    var password = $("[name='password']").val();

    if(password == "" || password === undefined || password == 0)
    {
        alert("Please enter your password");
        return;
    }
    
    var pass_data = new FormData();
    pass_data.append('phone', phone);
    pass_data.append('password', password);
    
    $.ajax({
        type: "POST",
        url: "signin_crud.php",
        data: pass_data,
        contentType: false,
        processData: false,
        success: function(response) {
            response = JSON.parse(response.trim());
            if(response.status == "ok")
            {
                $("#response-msg").css({color: "#10b981"});
                $("#response-msg").text("Login successful! Redirecting...");    
                setTimeout(function(){ 
                    location.href = "index.php";
                }, 1000);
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

<!-- Centered Signin card -->
<div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 180px);">
    <div class="card p-4 p-md-5 text-center" style="max-width: 460px; width: 100%;">
        
        <div class="mb-4">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; background: rgba(99, 102, 241, 0.1); border-radius: 16px; border: 1px solid rgba(99, 102, 241, 0.2);">
                <i class="fas fa-shield-alt fa-2x text-primary" style="text-shadow: 0 0 10px rgba(99, 102, 241, 0.3);"></i>
            </div>
            <h3 class="fw-bold mb-1" style="color: var(--text-main);">Access Portal</h3>
            <p class="text-muted small">Sign in to manage your security environment</p>
        </div>
        
        <div class="text-start">
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                    <input type="text" name="phone" class="form-control" placeholder="Enter phone number">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Enter password">
                </div>
            </div>
            
            <button onclick="signin(this);" class="w-100 btn btn-primary py-3 mb-3">
                <i class="fas fa-sign-in-alt me-2"></i>Sign In
            </button>
            
            <div class="d-flex justify-content-between align-items-center mt-3 px-1">
                <a href="forget_password.php" class="small text-decoration-none">Forgot Password?</a>
                <a href="signup.php" class="small text-decoration-none fw-semibold">Create Account</a>
            </div>
            
            <div id="response-msg" class="mt-3 text-center fw-bold small"></div>
        </div>
    </div>
</div>

<?php
include "footer.php";
?>
