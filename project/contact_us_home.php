<?php
include "header.php";

?>

<!-- Single Page Header start -->
<div class="container-fluid py-5">
</div>
<!-- Single Page Header End -->

<!-- About Start -->
<div class="container-fluid contact py-5">
    <div class="container py-5">
        <div class="p-5 bg-light rounded">
            <div class="row g-4">
                <div class="col-12">
                    <div class="text-center mx-auto" style="max-width: 700px;">
                        <h1 class="text-primary">Contact Us</h1>
                        <p class="mb-4">Feel free to reach out to our team.</p>
                    </div>
                </div>

                <div class="row g-4 justify-content-center w-100 m-0">
                    <?php
                    $sql="SELECT * FROM contact_us WHERE 1 ORDER BY id DESC";
                    $query = mysqli_query($connect, $sql);
                    while ($row = mysqli_fetch_array($query)) 
                    {
                        $photo = $row['photo'] ? "uploads/" . htmlspecialchars($row['photo']) : "";
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 text-center border-0 shadow-sm p-4 contact-card" style="border-radius: 20px; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                            <div class="card-img-top mt-3 mb-2">
                                <?php if($photo){ ?>
                                    <img src="<?php echo $photo; ?>" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; box-shadow: 0 8px 20px rgba(0,0,0,0.12); border: 4px solid #fff;" class="mx-auto">
                                <?php } else { ?>
                                    <div class="mx-auto bg-light text-primary d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border-radius: 50%; box-shadow: 0 8px 20px rgba(0,0,0,0.08); border: 4px solid #fff;">
                                        <i class="fas fa-user fa-3x"></i>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="card-body">
                                <h4 class="card-title text-dark mb-3 fw-bold"><?php echo $row['topic'];?></h4>
                                <div class="card-text text-muted" style="font-size: 1.05rem; line-height: 1.6;">
                                    <?php echo $row['description'];?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    }
                    ?>
                </div>
                
                <style>
                    .contact-card:hover {
                        transform: translateY(-10px);
                        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
                    }
                </style>
            </div>
        </div>
    </div>
</div>

<?php
include "footer.php";
?>

