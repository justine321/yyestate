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
        <h1 class="display-3 fw-normal yyestate-text-primary mb-3 animated slideInDown">Our Scholars</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a class=" yyestate-text-primary" href="#">Home</a></li>
                <li class="breadcrumb-item"><a class=" yyestate-text-primary" href="#">Pages</a></li>
                <li class="breadcrumb-item"><a class=" yyestate-text-primary" href="#">Programs</a></li>
                <li class="breadcrumb-item  yyestate-text-primary active" aria-current="page">Scholarship</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->



<div class="container-fluid bg-light overflow-hidden py-5 px-lg-0 yyestate-section">


    <div class="container px-lg-0">
        <div class="row">
            <div class="col-md-4 mb-5 col-sm-12">
                <div class="card pos-relative overflow-hidden yyestate-scholar rounded-3">
                    <img class="img-yyestate-scholars rounded-3" src="assetss/scholars/scholar1.png" style="object-fit: cover;" alt="yyestate-scholars">
                    <div class="scholars-description text-uppercase">
                        <p class="lorem"><span>32890</span> Miranday, Grace Gin Hilarion</p>
                        <p class="lorem">Licensure Examination for Professional Teachers - Secondary</p>
                        <p class="lorem">Held on March 17, 2024</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-5 col-sm-12">
                <div class="card pos-relative overflow-hidden yyestate-scholar  rounded-3">
                    <img class="img-yyestate-scholars rounded-3" src="assetss/scholars/scholar2.png" style="object-fit: cover;" alt="yyestate-scholars">
                    <div class="scholars-description text-uppercase">
                        <p class="lorem"><span>23034</span> Gomez, Jaymalou Calderon</p>
                        <p class="lorem">Licensure Examination for Professional Teachers - Secondary</p>
                        <p class="lorem">Held on March 17, 2024</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-5 col-sm-12 scholars">
                <div class="card pos-relative overflow-hidden yyestate-scholar  rounded-3">
                    <img class="img-yyestate-scholars rounded-3" src="assetss/scholars/scholar3.png" style="object-fit: cover;" alt="yyestate-scholars">
                    <div class="scholars-description text-uppercase">
                        <p class="lorem"><span>14682</span> Dadong, Marites Camarillo</p>
                        <p class="lorem">Licensure Examination for Professional Teachers - Secondary</p>
                        <p class="lorem">Held on March 17, 2024</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>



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