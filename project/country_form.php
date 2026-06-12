<?php
include "header.php";

if ($_SESSION['user_type'] != 1) {
    if (file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
    else if (file_exists('../../index.php')) echo "<script> window.top.location.href = '../../index.php';</script>";
    exit;
}
?>

<!-- Page Header -->
<div class="container-fluid py-5"></div>

<!-- Main Content -->
<div class="container-fluid py-5" dir="ltr">

<?php
$name = "";
$action_function = "new";

if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'update_form') {
    if (isset($_SERVER['HTTP_REFERER'])) {
        $action_function = "update";
        $country_id = $_GET['country_id'];
        $sql = "SELECT * FROM country WHERE id = $country_id";
        $query = mysqli_query($connect, $sql);
        $row = mysqli_fetch_array($query);
        $name = htmlspecialchars($row['name']);
    } else {
        die("Invalid request");
    }
}
?>

<style>
.country-card {
    max-width: 600px;
    margin: auto;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.08);
    padding: 30px;
}

.country-card h4 {
    text-align: center;
    font-weight: 700;
    margin-bottom: 30px;
    color: #e67e22; /* برتقالي */
}

.country-card input.form-control {
    border-radius: 10px;
    padding: 12px;
    font-size: 1rem;
}

.main-btn {
    background: linear-gradient(45deg, #ff8c42, #1a1a1a); /* برتقالي → أسود */
    color: #fff;
    font-weight: bold;
    padding: 10px 35px;
    border-radius: 30px;
    border: none;
    transition: 0.3s;
    font-size: 1rem;
}

.main-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}
</style>
<br>
<div class="country-card">
    <form method="POST" action="country_crud.php" enctype="multipart/form-data">
        <h4>
            <?php echo ($action_function == "update") ? "Update Country" : "Add Country"; ?>
        </h4>

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Country Name</label>
            <input type="text" id="name" name="name" class="form-control form-control-lg" 
                   placeholder="Enter country name" required 
                   value="<?php echo $name; ?>">
        </div>

        <?php if ($action_function == "update") { ?>
            <input type="hidden" name="country_id" value="<?php echo $country_id; ?>">
        <?php } ?>

        <div class="text-center mt-4">
            <input type="submit" 
                   name="_SAVE_UPDATE_BTN_" 
                   class="main-btn" 
                   value="<?php echo ($action_function == "update") ? "Update" : "Save"; ?>">
        </div>
    </form>
</div>

</div>

<?php
include "footer.php";
?>
