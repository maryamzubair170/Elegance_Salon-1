<?php
include("includes/header.php");

$about_res = mysqli_query($conn, "SELECT * FROM about_us LIMIT 1");
$about = mysqli_fetch_assoc($about_res);

$team_res = mysqli_query($conn, "SELECT * FROM team_members");
?>

<!-- Hero Start -->
<div class="container-fluid bg-light page-header py-5 mb-5">
    <div class="container text-center py-5">
        <h1 class="display-1 animated slideInLeft">ABOUT US</h1>
        <nav aria-label="breadcrumb"></nav>
    </div>
</div>
<!-- Hero End -->

<!-- About Start -->
<?php if ($about) { ?>
<div class="container-fluid py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                <img class="img-fluid mb-3" src="<?php echo $about['about_image']; ?>" alt="">
                <div class="d-flex align-items-center bg-light">
                    <div class="btn-square flex-shrink-0 bg-primary" style="width: 100px; height: 100px;">
                        <i class="fa fa-phone fa-2x text-dark"></i>
                    </div>
                    <div class="px-3">
                        <h3><?php echo $about['phone_number']; ?></h3>
                        <span><?php echo $about['consultation_text']; ?></span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                <p class="font-dancing-script text-primary"><?php echo $about['heading']; ?></p>
                <h1 class="mb-5"><?php echo $about['subheading']; ?></h1>
                <p class="mb-4"><?php echo $about['description']; ?></p>

                <div class="row g-3 mb-5">
                    <div class="col-sm-6">
                        <div class="bg-light text-center p-4">
                            <i class="fas fa-calendar-alt fa-4x text-primary"></i>
                            <h1 class="display-5" data-toggle="counter-up"><?php echo $about['years_experience']; ?></h1>
                            <p class="text-dark text-uppercase mb-0">Years experience</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="bg-light text-center p-4">
                            <i class="fas fa-users fa-4x text-primary"></i>
                            <h1 class="display-5" data-toggle="counter-up"><?php echo $about['happy_customers']; ?></h1>
                            <p class="text-dark text-uppercase mb-0">Happy Customers</p>
                        </div>
                    </div>
                </div>

                <a class="btn btn-primary text-uppercase px-5 py-3" href="<?php echo $about['button_link']; ?>"><?php echo $about['button_text']; ?></a>
            </div>
        </div>
    </div>
</div>
<?php } ?>
<!-- About End -->

<!-- Team Start -->
<div class="container-fluid overflow-hidden py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.2s">
            <h1 class="font-dancing-script text-primary">Team Members</h1>
            <h1 class="mb-5">Our Experienced Specialists</h1>
        </div>
        <div class="row g-4 team">
            <?php while ($member = mysqli_fetch_assoc($team_res)) { ?>
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                    <div class="team-item position-relative overflow-hidden">
                        <img class="img-fluid w-100" src="<?php echo $member['image']; ?>" alt="">
                        <div class="team-overlay">
                            <p class="text-primary mb-1"><?php echo $member['role']; ?></p>
                            <h4><?php echo $member['name']; ?></h4>
                            <div class="d-flex justify-content-center">
                                <a class="btn btn-dark btn-sm-square border-2 me-3" href="<?php echo $member['facebook_url']; ?>"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-dark btn-sm-square border-2 me-3" href="<?php echo $member['instagram_url']; ?>"><i class="fab fa-instagram"></i></a>
                                <a class="btn btn-dark btn-sm-square border-2" href="<?php echo $member['linkedin_url']; ?>"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<!-- Team End -->

<?php
include("includes/footer.php");
?>