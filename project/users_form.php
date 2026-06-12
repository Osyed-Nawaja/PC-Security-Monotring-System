<?php
include "header.php";

if ($_SESSION['user_type'] != 1) {
    if (file_exists('../index.php')) echo "<script>window.top.location.href = '../index.php';</script>";
    else if (file_exists('../../index.php')) echo "<script>window.top.location.href = '../../index.php';</script>";
    exit;
}
?>

<!-- Page Style - Enhanced Design -->
<style>
  :root {
    --primary-color: #3b82f6;
    --primary-hover: #2563eb;
    --secondary-color: #06b6d4;
    --dark-color: #0f172a;
    --light-bg: #f8fafc;
    --border-radius: 12px;
    --box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 10px 15px -3px rgba(0, 0, 0, 0.03);
    --box-shadow-hover: 0 10px 25px rgba(59, 130, 246, 0.12);
    --transition: all 0.3s ease;
  }

  body {
    background: #f8fafc !important;
    font-family: 'Plus Jakarta Sans', Tahoma, Geneva, Verdana, sans-serif;
    color: #334155;
    min-height: 100vh;
  }

  .form-container {
    background: #ffffff;
    border-radius: 30px;
    padding: 40px;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    border: 1px solid rgba(15, 23, 42, 0.08);
    position: relative;
    overflow: hidden;
    margin-top: 100px;
  }

  .form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--primary-color));
    animation: gradient 3s ease infinite;
  }

  @keyframes gradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  .form-container:hover {
    box-shadow: var(--box-shadow-hover);
    transform: translateY(-5px);
  }

  .form-title {
    color: #0f172a;
    font-weight: 700;
    text-align: center;
    margin-bottom: 35px;
    font-size: 2rem;
    position: relative;
    padding-bottom: 15px;
  }

  .form-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: var(--primary-color);
    border-radius: 2px;
  }

  .form-label {
    font-weight: 600;
    color: #334155;
    margin-bottom: 8px;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .form-control, .form-select {
    border: 1px solid #cbd5e1;
    border-radius: 15px;
    padding: 12px 18px;
    font-size: 1rem;
    transition: var(--transition);
    background-color: #ffffff;
    color: #0f172a;
  }

  .form-control:focus, .form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15);
    background-color: #ffffff;
    color: #0f172a;
    outline: none;
  }

  .form-control:hover, .form-select:hover {
    border-color: var(--primary-hover);
    background-color: #ffffff;
  }

  .input-group-text {
    border: 1px solid #cbd5e1;
    border-radius: 15px 0 0 15px;
    background: #f1f5f9;
    font-weight: 600;
    color: var(--secondary-color);
  }

  .btn-submit {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
    border: none;
    padding: 14px 40px;
    font-weight: 700;
    font-size: 1.2rem;
    border-radius: 50px;
    color: white;
    transition: var(--transition);
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);
    text-transform: uppercase;
    letter-spacing: 1px;
    width: auto;
    min-width: 250px;
  }

  .btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
    background: linear-gradient(135deg, var(--primary-hover), var(--primary-color));
  }

  .btn-submit:active {
    transform: translateY(-1px);
  }

  .btn-submit i {
    margin-right: 10px;
    font-size: 1.2rem;
  }

  .image-preview {
    max-width: 120px;
    max-height: 120px;
    border-radius: 15px;
    border: 4px solid var(--primary-color);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    transition: var(--transition);
    object-fit: cover;
  }

  .image-preview:hover {
    transform: scale(1.05);
    border-color: var(--primary-hover);
  }

  .image-container {
    background: #f8fafc;
    border-radius: 15px;
    padding: 20px;
    text-align: center;
    border: 2px dashed #cbd5e1;
  }

  .password-hint {
    font-size: 0.85rem;
    color: var(--primary-color);
    margin-top: 5px;
  }

  .alert-message {
    border-radius: 15px;
    padding: 15px 20px;
    margin-top: 20px;
    font-weight: 600;
    text-align: center;
    animation: slideIn 0.3s ease;
  }

  @keyframes slideIn {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .alert-success {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.2);
    color: #059669;
  }

  .alert-error {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
    color: #dc2626;
  }

  .table-form {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 15px;
  }

  .table-form td {
    padding: 10px 15px;
    border: none;
    background: transparent;
  }

  .table-form td:first-child {
    width: 25%;
    font-weight: 600;
    color: #334155;
    vertical-align: middle;
  }

  .table-form td:last-child {
    width: 75%;
  }

  .badge-role {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
    color: white;
    padding: 8px 15px;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 600;
    display: inline-block;
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    .form-container {
      padding: 20px;
    }
    
    .form-title {
      font-size: 1.5rem;
    }
    
    .table-form td {
      display: block;
      width: 100% !important;
    }
    
    .table-form td:first-child {
      margin-bottom: 5px;
    }
    
    .btn-submit {
      width: 100%;
    }
  }

  /* Loading Animation */
  .loading {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid rgba(255,255,255,.3);
    border-radius: 50%;
    border-top-color: white;
    animation: spin 1s ease-in-out infinite;
    margin-right: 10px;
  }

  @keyframes spin {
    to { transform: rotate(360deg); }
  }
</style>



<!-- Header Section -->
<div class="page-header text-center">
  <div class="container">

  </div>
</div>

<!-- Enhanced JavaScript -->
<script>
function run_controller(element, action) {
  // Get form values
  var first_name = $("[name='first_name']").val();
  var last_name = $("[name='last_name']").val();
  var address = $("[name='address']").val();
  var phone = $("[name='phone']").val();
  var user_type = $("[name='user_type']").val();
  var country_id = $("[name='country_id'] option:selected").val();

  // Validation
  if (first_name == '' || last_name == '' || first_name.length < 3 || last_name.length < 3) {
    showNotification('Please enter valid first and last names (minimum 3 characters).', 'error');
    return;
  }

  if (country_id == 0 || country_id == '' || country_id === undefined) {
    showNotification('Please select the residence country.', 'error');
    return;
  }

  var password = $("#password").val();

  // Show loading state
  var $btn = $(element);
  var originalText = $btn.html();
  $btn.html('<span class="loading"></span> Processing...').prop('disabled', true);

  var pass_data = new FormData();
  pass_data.append('action', action);
  pass_data.append('first_name', first_name);
  pass_data.append('last_name', last_name);
  pass_data.append('address', address);
  pass_data.append('phone', phone);
  pass_data.append('img', $("[name='img']")[0].files[0]);
  pass_data.append('user_type', user_type);
  pass_data.append('country_id', country_id);
  pass_data.append('password', password);

  if (action == 'edit_row') {
    var row_id = $("#row_id").val();
    if (row_id == 0 || row_id == '' || row_id === undefined) {
      showNotification('Error: missing record ID.', 'error');
      $btn.html(originalText).prop('disabled', false);
      return;
    }
    pass_data.append('row_id', row_id);
  }

  $.ajax({
    type: "POST",
    url: "users_crud.php",
    data: pass_data,
    contentType: false,
    processData: false,
    success: function (response) {
      response = JSON.parse(response.trim());

      if (response.status == "ok") {
        showNotification(response.contentMsg, 'success');
        setTimeout(function () {
          if (action == 'add_row') {
            window.history.back();
          } else {
            location.reload();
          }
        }, 2000);
      } else if (response.status == "error") {
        showNotification(response.contentMsg, 'error');
        $btn.html(originalText).prop('disabled', false);
      }
    },
    error: function() {
      showNotification('An error occurred. Please try again.', 'error');
      $btn.html(originalText).prop('disabled', false);
    }
  });
}

function showNotification(message, type) {
  var $response = $("#response-msg");
  $response.removeClass('alert-success alert-error').addClass('alert-message');
  
  if (type == 'success') {
    $response.addClass('alert-success');
    $response.html('<i class="fas fa-check-circle me-2"></i>' + message);
  } else {
    $response.addClass('alert-error');
    $response.html('<i class="fas fa-exclamation-circle me-2"></i>' + message);
  }
  
  $response.fadeIn();
  
  // Auto hide after 5 seconds for success messages
  if (type == 'success') {
    setTimeout(function() {
      $response.fadeOut();
    }, 5000);
  }
}

$(document).ready(function() {
  // Preview image before upload
  $("[name='img']").change(function() {
    if (this.files && this.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('.image-preview').attr('src', e.target.result);
      }
      reader.readAsDataURL(this.files[0]);
    }
  });
});
</script>

<?php
$action_function = "add_row";
$first_name = $last_name = $address = $phone = $img = "";
$country_id = 0;
$user_type = 2; // Default to Seller
$src = 'assets/img/empty.png';
$element_image = '';

if ($_GET['action'] == 'edit_row' || $_GET['action'] == 'view_data') {
  if (isset($_SERVER['HTTP_REFERER'])) {
    $row_id = intval($_GET['row_id']);
    $sql = "SELECT * FROM users WHERE users.id='$row_id'";
    $query = mysqli_query($connect, $sql);
    $row = mysqli_fetch_array($query);

    if ($row) {
      $first_name = htmlspecialchars($row['first_name']);
      $country_id = $row['country_id'];
      $user_type = $row['user_type'];
      $last_name = $row['last_name'];
      $address = $row['address'];
      $phone = $row['phone'];
      $img = htmlspecialchars($row['img']);
      $src = "uploads/$img";
      if (!file_exists($src) || is_dir($src)) {
        $src = 'assets/img/empty.png';
      }
    }
  } else {
    die('<div class="alert alert-error text-center">Invalid request.</div>');
  }
}

if ($_GET['action'] == 'edit_row') {
  $action_function = "edit_row";
}
?>

<!-- Form Section -->
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-10 col-xl-10">
      <div class="form-container">
        
        <h3 class="form-title">
          <i class="fas <?php echo ($action_function == 'edit_row') ? 'fa-edit' : 'fa-user-plus'; ?> me-2"></i>
          <?php echo ($action_function == 'edit_row') ? 'Edit User Profile' : 'Create New Account'; ?>
        </h3>

        <table class="table-form">
          <!-- Account Type -->
          <tr>
            <td><i class="fas fa-user-tag me-2" style="color: var(--primary-color);"></i> Account Type</td>
            <td>
              <select class="form-select" name="user_type" required>
                <option value="1" <?php if ($user_type == 1) echo "selected"; ?>>Admin</option>
                <option value="2" <?php if ($user_type == 2) echo "selected"; ?>>Participant</option>
              </select>
            </td>
          </tr>

          <!-- Fullname -->
          <tr>
            <td><i class="fas fa-user me-2" style="color: var(--primary-color);"></i> First Name</td>
            <td>
              <input type="text" name="first_name" class="form-control" required 
                     value="<?php echo $first_name; ?>" placeholder="Enter full name"/>
            </td>
          </tr>

          <!-- Last Name -->
          <tr>
            <td><i class="fas fa-building me-2" style="color: var(--primary-color);"></i> Last Name</td>
            <td>
              <input type="text" name="last_name" class="form-control" required 
                     value="<?php echo $last_name; ?>" placeholder="Enter business name"/>
            </td>
          </tr>

          <!-- Profile Image -->
          <tr>
            <td><i class="fas fa-camera me-2" style="color: var(--primary-color);"></i> Profile Image</td>
            <td>
              <div class="image-container">
                <img src="<?php echo $src; ?>" class="image-preview mb-3" alt="Profile Preview"/>
                <input type="file" name="img" class="form-control" accept="image/*"/>
                <input type="hidden" name="oldimg" value="<?php echo $img ?>" />
                <small class="password-hint"><i class="fas fa-info-circle"></i> Supported formats: JPG, PNG, GIF (Max 2MB)</small>
              </div>
            </td>
          </tr>

          <!-- Residence Country -->
          <tr>
            <td><i class="fas fa-globe me-2" style="color: var(--primary-color);"></i> Residence Country</td>
            <td>
              <select class="form-select" name="country_id" id="country_id" required>
                <option value="">🌍 Select country</option>
                <?php
                $query_country = mysqli_query($connect, "SELECT * FROM country WHERE archivedIt=0 ORDER BY name ASC");
                while ($row_country = mysqli_fetch_array($query_country)) {
                  $selected = ($country_id == $row_country['id']) ? "selected" : "";
                ?>
                  <option value="<?php echo $row_country['id']; ?>" <?php echo $selected; ?>>
                    <?php echo $row_country['name']; ?>
                  </option>
                <?php } ?>
              </select>
            </td>
          </tr>

          <!-- Address -->
          <tr>
            <td><i class="fas fa-map-marker-alt me-2" style="color: var(--primary-color);"></i> Address</td>
            <td>
              <input type="text" name="address" class="form-control" 
                     value="<?php echo $address; ?>" placeholder="Enter address"/>
            </td>
          </tr>

          <!-- Phone -->
          <tr>
            <td><i class="fas fa-phone me-2" style="color: var(--primary-color);"></i> Phone</td>
            <td>
              <input type="tel" name="phone" class="form-control" required 
                     value="<?php echo $phone; ?>" placeholder="Enter phone number"/>
            </td>
          </tr>

          <!-- Password -->
          <tr>
            <td><i class="fas fa-lock me-2" style="color: var(--primary-color);"></i> Password</td>
            <td>
              <input type="password" class="form-control" id="password" 
                     placeholder="<?php echo ($action_function == 'edit_row') ? 'Leave empty to keep current' : 'Enter password'; ?>" />
              <small class="password-hint">
                <i class="fas fa-info-circle"></i> 
                <?php echo ($action_function == 'edit_row') ? 'Leave empty to keep current password' : 'Minimum 6 characters'; ?>
              </small>
            </td>
          </tr>

          <!-- Submit Button -->
          <tr>
            <td colspan="2" class="text-center pt-4">
              <?php if ($action_function == "edit_row") { ?>
                <input type="hidden" id="row_id" value="<?php echo $row_id; ?>" />
                <button class="btn-submit" type="submit" onclick="run_controller(this,'edit_row');">
                  <i class="fas fa-save"></i> Save Changes
                </button>
              <?php } else { ?>
                <button class="btn-submit" type="submit" onclick="run_controller(this,'add_row');">
                  <i class="fas fa-user-plus"></i> Create Account
                </button>
              <?php } ?>
            </td>
          </tr>

          <!-- Response Message -->
          <tr>
            <td colspan="2" class="text-center">
              <div id="response-msg" style="display: none;"></div>
            </td>
          </tr>
        </table>

        <!-- Additional Info -->
        <?php if ($action_function == "edit_row") { ?>
        <div class="mt-4 p-3  text-center">
       
            <i class="fas fa-shield-alt me-1"></i>
            Editing user #<?php echo $row_id; ?> - Role: 
            <?php 
              $roles = ['', 'Admin', 'Seller', 'Buyer', 'Courier'];
              echo $roles[$user_type] ?? 'Unknown';
            ?>
       
        </div>
        <?php } ?>

      </div>
    </div>
  </div>
</div>

<!-- Font Awesome for icons (if not already included) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<?php
include "footer.php";
?>
