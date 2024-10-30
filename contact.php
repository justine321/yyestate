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
        <h1 class="display-3 fw-normal yyestate-text-primary mb-3 animated slideInDown">Contact</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a class="yyestate-text-primary" href="#">Home</a></li>
                <li class="breadcrumb-item"><a class="yyestate-text-primary" href="#">Pages</a></li>
                <li class="breadcrumb-item yyestate-text-primary active" aria-current="page">Contact</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->


<!-- Contact Start -->
<div class="container-fluid bg-light overflow-hidden px-lg-0">
    <div class="container contact px-lg-0">
        <div class="row g-0 mx-lg-0">
            <div class="col-lg-6 contact-text py-5 wow fadeIn" data-wow-delay="0.5s">
                <div class="p-lg-5 ps-lg-0">
                    <div class=" text-start">
                        <h1 class="display-5 fw-normal yyestate-text-primary mb-4">Contact Us</h1>
                    </div>
                    <p class="mb-4">The contact form is currently inactive.</p>
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" placeholder="Your Name">
                                    <label for="name">Your Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" placeholder="Your Email">
                                    <label for="email">Your Email</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject" placeholder="Subject">
                                    <label for="subject">Subject</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Leave a message here" id="message" style="height: 100px"></textarea>
                                    <label for="message">Message</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6 pe-lg-0" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <iframe class="position-absolute w-100 h-100" style="object-fit: cover;"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3924.970566419985!2d123.92746067983818!3d10.344238540685982!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a99858f4f229bd%3A0x3db3003c13aafa5f!2sClotilde%20Commercial%20Center%2C%20M.%20L.%20Quezon%20Ave%2C%20Mandaue%20City%2C%20Cebu!5e0!3m2!1sen!2sph!4v1723616735506!5m2!1sen!2sph"
                        frameborder="0" allowfullscreen="" aria-hidden="false"
                        tabindex="0"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->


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
    $('a#contacts').addClass('active');
</script>
<?php
//end of body
require_once 'includes/footer.php';
?>