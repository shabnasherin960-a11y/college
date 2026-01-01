<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./asset/css/style.css">
    <link rel="stylesheet" href="./asset/css/mediaquery.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
        integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
   <?php
   include("header.php");
   ?>
    <div class="banner">
        <div class="owl-carousel owl-theme">
            <div class="item"><img src="./asset/image/abc" alt=""></div>
            <div class="item"><img src="./asset/image/campus2.jpg" alt=""></div>
            <div class="item"><img src="./asset/image/banner4" alt=""></div>
            <div class="item"><img src="./asset/image/images.jpg" alt=""></div>

        </div>
    </div>
    <div class="about">
        <h2>ABOUT US </h2>
        <p>Welcome to our University, a place of learning, innovation, and holistic development.
            We are committed to providing high-quality education that empowers students to achieve academic
            excellence,
            develop practical skills, and become responsible global citizens.

            Our university offers a wide range of undergraduate, postgraduate, and doctoral programs across various
            disciplines, supported by experienced faculty, modern infrastructure, and a vibrant campus environment.
            We
            believe in fostering curiosity, encouraging research, and nurturing talent through dynamic teaching
            methods
            and value-based education.

            With state-of-the-art laboratories, digital libraries, research centers, and active student clubs, we
            ensure
            that every learner has the resources needed to explore their interests and achieve their goals. Our
            strong
            industry connections, internship opportunities, and training programs prepare students for successful
            careers in a rapidly changing world.

            At the heart of our institution lies a commitment to innovation, inclusivity, and excellence. We strive
            to
            create a supportive community where students can grow academically, socially, and personally.</p>
    </div>

 <?php
 include("footer.php");
 ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
        integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>

        $('.owl-carousel').owlCarousel({
            loop: true,
            margin: 10,
            autoplay: true,
            autoplayTimeout: 1000,
            nav: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 3
                },
                1000: {
                    items: 1
                }
            }
        })
    </script>
    <script>
        $("#menu_bar").click(function() {
            $("#drop_down").toggle();
            
        })
    </script>
</body>

</html>