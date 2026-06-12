<?php
include "header.php";
session_start();

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

// Fetch current user data
$sql = "SELECT * FROM users WHERE id = {$_SESSION['user_id']}";
$query = mysqli_query($connect, $sql);
$row = mysqli_fetch_array($query);
?>

    <style>
        :root {
            --primary: #3b82f6;
            --secondary: #06b6d4;
            --success: #10b981;
            --light: #ffffff;
            --dark: #0f172a;
            --accent: #8b5cf6;
            --gray: #64748b;
            --border-radius: 16px;
            
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 10px 15px -3px rgba(0, 0, 0, 0.03);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: #f8fafc !important;
            color: #334155;
            line-height: 1.6;
            min-height: 100vh;
        }

        .account-container {
            max-width: 1200px;
            margin: 120px auto 40px auto;
            padding: 2rem;
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: var(--gray);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .account-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
        }

        @media (max-width: 992px) {
            .account-content {
                grid-template-columns: 1fr;
            }
        }

        .profile-card {
            background: #ffffff;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
            height: fit-content;
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
        }

        .profile-header {
            background: #f8fafc;
            color: #0f172a;
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }

        .profile-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #0f172a;
        }

        .profile-img-container {
            width: 180px;
            height: 180px;
            margin: 20px auto;
            position: relative;
            border-radius: 50%;
            border: 5px solid #f1f5f9;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            background: #f1f5f9;
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .profile-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            color: var(--gray);
        }

        .profile-img-placeholder i {
            font-size: 4rem;
        }

        .profile-upload {
            padding: 0 1.5rem 1.5rem;
            text-align: center;
        }

        .profile-upload label {
            display: inline-block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #0f172a;
        }

        .form-card {
            background: #ffffff;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        .form-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
        }

        .form-header {
            background: #f8fafc;
            color: #0f172a;
            padding: 1.5rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }

        .form-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #0f172a;
        }

        .form-header h2 i {
            color: var(--primary);
        }

        .form-body {
            padding: 2rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: flex;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #334155;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label i {
            color: var(--primary);
            width: 20px;
        }

        .required::after {
            content: " *";
            color: #ef4444;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 1rem;
            transition: var(--transition);
            background: #ffffff;
            color: #0f172a;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 10px;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            width: 100%;
            margin-top: 1rem;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);
        }

        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(59, 130, 246, 0.4);
            background: linear-gradient(135deg, var(--secondary), var(--primary));
        }

        .btn-save:active {
            transform: translateY(-1px);
        }

        .btn-save:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .response-msg {
            padding: 1rem;
            border-radius: 10px;
            margin-top: 1.5rem;
            text-align: center;
            font-weight: 500;
            display: none;
        }

        .success-msg {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .error-msg {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .input-with-icon .form-control {
            padding-left: 3rem;
        }

        .location-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #cbd5e1, transparent);
            margin: 1.5rem 0;
        }

        .password-note {
            font-size: 0.875rem;
            color: var(--gray);
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="account-container">
        <div class="page-header">

        </div>

        <div class="account-content">
            <!-- Profile Picture Section -->
            <div class="profile-card">
                <div class="profile-header">
                    <h2>Profile Picture</h2>
                </div>
                <div class="profile-img-container">
                    <?php if (!empty($row['img'])) { ?>
                        <img src="uploads/<?php echo $row['img']; ?>" class="profile-img" alt="Profile Picture">
                    <?php } else { ?>
                        <div class="profile-img-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php } ?>
                </div>
                <div class="profile-upload">
                    <label for="img-upload"><i class="fas fa-camera"></i> Update Profile Picture</label>
                    <input id="img-upload" name="img" type="file" class="form-control" accept="image/*">
                </div>
            </div>

            <!-- Account Info Form -->
            <div class="form-card">
                <div class="form-header">
                    <h2><i class="fas fa-user-edit"></i> Personal Information</h2>
                </div>
                <div class="form-body">
                    <div class="form-grid">
                        <!-- Name Fields -->
                        <div class="form-group">
                            <label class="form-label required">
                                <i class="fas fa-user"></i> First Name
                            </label>
                            <input name="first_name" type="text" class="form-control" value="<?php echo $row['first_name']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label required">
                                <i class="fas fa-signature"></i> Last Name
                            </label>
                            <input name="last_name" type="text" class="form-control" value="<?php echo $row['last_name']; ?>" required>
                        </div>

                        <!-- Country Selection -->
                        <div class="form-group full-width">
                            <label class="form-label required">
                                <i class="fas fa-map-marker-alt"></i> Country
                            </label>
                            <select name="country_id" class="form-control" required>
                                <option value="">Select Country</option>
                                <?php
                                $query_country = mysqli_query($connect, "SELECT * FROM country ORDER BY id DESC");
                                while ($row_country = mysqli_fetch_array($query_country)) {
                                    $selected = ($row['country_id'] == $row_country['id']) ? "selected" : "";
                                    echo "<option value='{$row_country['id']}' $selected>{$row_country['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Address -->
                        <div class="form-group full-width">
                            <label class="form-label">
                                <i class="fas fa-home"></i> Address
                            </label>
                            <input name="address" type="text" class="form-control" placeholder="Street, Building, Apartment" value="<?php echo $row['address']; ?>">
                        </div>



                        <!-- Phone -->
                        <div class="form-group full-width">
                            <label class="form-label required">
                                <i class="fas fa-phone"></i> Phone Number (Username)
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-mobile-alt"></i>
                                <input name="phone" type="tel" class="form-control" value="<?php echo $row['phone']; ?>" required>
                            </div>
                        </div>



                        <!-- Password -->
                        <div class="form-group full-width">
                            <label class="form-label">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-key"></i>
                                <input name="password" type="password" class="form-control" autocomplete="new-password" placeholder="Leave blank to keep current password">
                            </div>
                            <p class="password-note">Enter new password to change it</p>
                        </div>
                    </div>
                    <div class="form-item mt-5">



                    <!-- Save Button -->
                    <button type="button" class="btn-save" onclick="save_info(this);">
                        <i class="fas fa-save"></i> Save Changes
                    </button>

                    <!-- Response Message -->
                    <div id="response-msg" class="response-msg"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function save_info(element) {
        // Get input values
        var first_name = $("[name='first_name']").val();
        var last_name = $("[name='last_name']").val();
        var address = $("[name='address']").val();

        var phone = $("[name='phone']").val();
        var country_id = $("[name='country_id'] option:selected").val();
        var password = $("[name='password']").val();


  
        // Validation
        if (!phone || phone.length < 9) {
            alert('Please enter a valid phone number');
            return;
        }
        if (!first_name || !last_name || first_name.length < 3 || last_name.length < 3) {
            alert('Please enter valid first and last names');
            return;
        }
        if (!country_id) {
            alert('Please select a city');
            return;
        }

        // FormData
        var formData = new FormData();
        formData.append('first_name', first_name);
        formData.append('last_name', last_name);
        formData.append('address', address);

        formData.append('phone', phone);
        formData.append('country_id', country_id);
        formData.append('password', password);

        if ($("[name='img']")[0].files[0]) {
            formData.append('img', $("[name='img']")[0].files[0]);
        }

        // Show loading state
        $(element).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        $(element).prop('disabled', true);

        // Hide previous messages
        $("#response-msg").hide();

        // AJAX request
        $.ajax({
            type: "POST",
            url: "my_account_crud.php",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                response = JSON.parse(response.trim());
                if (response.status === "ok") {
                    $("#response-msg").removeClass('error-msg').addClass('success-msg').text(response.contentMsg).show();
                    setTimeout(function() { location.reload(); }, 2000);
                } else if (response.status === "error") {
                    $("#response-msg").removeClass('success-msg').addClass('error-msg').text(response.contentMsg).show();
                }
                
                // Reset button state
                $(element).html('<i class="fas fa-save"></i> Save Changes');
                $(element).prop('disabled', false);
            },
            error: function() {
                $("#response-msg").removeClass('success-msg').addClass('error-msg').text('An error occurred while saving data').show();
                
                // Reset button state
                $(element).html('<i class="fas fa-save"></i> Save Changes');
                $(element).prop('disabled', false);
            }
        });
    }

    // Add some interactive effects
    $(document).ready(function() {
        // Add focus effect to form controls
        $('.form-control').on('focus', function() {
            $(this).parent().css('transform', 'translateY(-2px)');
        }).on('blur', function() {
            $(this).parent().css('transform', 'translateY(0)');
        });

        // Profile image preview
        $('input[name="img"]').on('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function(e) {
                    $('.profile-img-container').html('<img src="' + e.target.result + '" class="profile-img" alt="Profile Picture">');
                }
                
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    });
    </script>
</div>
    <?php include "footer.php"; ?>


