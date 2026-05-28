<?php
// main header
require_once 'includes/header.php';
?>

<?php
// navigation bar
require_once 'includes/navigation-bar.php';
?>


<!-- Page Header Start -->
<div class="container-fluid page-header">
    <div class="container py-5">
        <h1 class="display-3 fw-normal yyestate-text-primary mb-3 animated slideInDown">Awards</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a class=" yyestate-text-primary" href="#">Home</a></li>
                <li class="breadcrumb-item"><a class=" yyestate-text-primary" href="#">Pages</a></li>
                <li class="breadcrumb-item"><a class=" yyestate-text-primary" href="#">Programs</a></li>
                <li class="breadcrumb-item  yyestate-text-primary active" aria-current="page">Awards</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->


<!--	Affiliates   Start -->
<div class="container-fluid bg-light overflow-hidden py-5 px-lg-0 yyestate-section">
    <div class="container px-lg-0">
        <div class=" row d-flex g-0 mx-lg-0 flex-row-reverse">
            <div class="col-lg-6 yyestate-business-parent-1" style="min-height: 400px;" data-wow-delay="0.3s">
                <div class="position-relative yyestate-business-parent-1 h-100">
                    <img class="pos-absolute img-fluid w-100 h-100 yyestate-section-banner" data-wow-delay="0.5s" src="assetss/award/Bill and the Consul general.jpg" style="object-fit: cover;" alt="">
                </div>
            </div>
            <div class="col-lg-6 py-5 wow fadeIn" data-wow-delay="0.4s">
                <div class="p-lg-5 pe-lg-0">
                    <div class="text-start">
                        <h1 class="mb-4 display-4 fw-normal yyestate-text-primary">Affiliates </h1>
                    </div>
                    <div class="row g-4 mb-4 pb-2">
                        <hr class="yyestate-text-primary">
                        <p class="fw-medium  mb-4 pb-2 yyestate-text-gold text-start">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                        </p>
                    </div>
                    <a href="" class="btn btn-primary py-3 px-5 d-none">Explore More</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Affiliates   End -->


<!-- Partners Start -->
<div class="container-fluid bg-light overflow-hidden py-5 px-lg-0 yyestate-section">
    <div class="container px-lg-0">
        <div class=" row g-0 mx-lg-0">
            <div class="col-lg-6 yyestate-business-parent-1" style="min-height: 400px;" data-wow-delay="0.3s">
                <div class="position-relative yyestate-business-parent-1 h-100">
                    <img class="pos-absolute img-fluid w-100 h-100 yyestate-section-banner" src="assetss/award/PCGS Award.png" style="object-fit: cover;" alt="">
                </div>
            </div>
            <div class="col-lg-6 py-5 wow fadeIn" data-wow-delay="0.4s">
                <div class="p-lg-5 pe-lg-0">
                    <div class="text-start">
                        <h1 class="mb-4 display-4 fw-normal yyestate-text-primary">PCGS Award</h1>
                    </div>
                    <div class="row g-4 mb-4 pb-2">
                        <hr class="yyestate-text-primary">
                        <p class="fw-medium  mb-4 pb-2 yyestate-text-gold text-start">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                        </p>
                    </div>
                    <a href="" class="btn btn-primary py-3 px-5 d-none">Explore More</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Partners End -->


<?php
//footer display
require_once 'includes/footer-1.php';
?>

<?php
// back to top button
require_once 'includes/back-to-top.php';
?>

<?php
//script source
require_once 'includes/template-js.php';
?>
<script>
    $('a#navbarDropdown').addClass('active');
</script>
<?php
//end of body
require_once 'includes/footer.php';
?>