<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    
<title>Booking | Moana Flow Miami</title>
    
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="dist/css/bootstrap.css">

<link href="dist/font-awesome/css/all.css" rel="stylesheet" type="text/css">

<link rel="icon" href="./dist/images/fav.png" />

<link href="dist/css/animate.css" rel="stylesheet">

<link href="dist/css/owl.carousel.css" rel="stylesheet">

<link href="dist/css/owl.theme.default.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
<script src="dist/js/jquery.3.4.1.min.js"></script>
    
<script src="dist/js/popper.js" type="text/javascript"></script>
    
<script src="dist/js/bootstrap.js" type="text/javascript"></script>

<script src="dist/js/owl.carousel.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>

<script src="./slick.js"></script>


<!-- Main Stylesheet -->

<link href="dist/style.css" rel="stylesheet" type="text/css" media="all">
    
<script src="dist/js/wow.min.js"></script>
<script>
new WOW().init();
</script>
</head>
<body>

<?php include 'inc/header.php'; ?>

<div class="inner_banner" style="background-image: url(./dist/images/booking-banner.jpg); margin-bottom: 100px;">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <div class="inner_banner-head">Book Your Experience</div>
                <p>Secure your spot on board in just a few steps.</p>
            </div>
        </div>
    </div>
</div>

<div class="container" style="margin-bottom: 100px;">
    <div class="booking_page">
        <div class="row">        
            <div class="col-md-12">
                <div class="contact_page-Right">
                    <div class="contact_page-Right-head" style="text-align: center; margin-bottom: 36px;">Booking Form</div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" id="firstname" class="form-input" placeholder=" ">
                                <label for="firstname" class="form-label">
                                    First Name
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" id="lastname" class="form-input" placeholder=" ">
                                <label for="lastname" class="form-label">
                                    Last Name
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="email" id="email" class="form-input" placeholder=" ">
                                <label for="email" class="form-label">
                                    Email
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" id="phonenumber" class="form-input" placeholder=" ">
                                <label for="phonenumber" class="form-label">
                                    Phone Number
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" id="nog" class="form-input" placeholder=" ">
                                <label for="nog" class="form-label">
                                    Number of Guests
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" id="occa" class="form-input" placeholder=" ">
                                <label for="occa" class="form-label">
                                    Occasion
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                        <div class="form-group">
                            <input type="date" id="phonenumber" class="form-input" placeholder=" ">
                            <label for="phonenumber" class="form-label" style="color: #000000;">
                                Select Date
                            </label>
                        </div>
                        </div>
                        <div class="col-md-6">
                            <div class="booking-select">
                                <select id="booking-date" name="booking-date">
                                    <option value="" selected disabled>Budget</option>
                                    <option value="200">$200</option>
                                    <option value="400">$400</option>
                                    <option value="600">$600</option>
                                    <option value="800">$800</option>
                                    <option value="1000">$1,000</option>
                                    <option value="1500">$1,500</option>
                                    <option value="2000">$2,000</option>
                                    <option value="2500">$2,500</option>
                                    <option value="3000">$3,000</option>
                                    <option value="3500">$3,500</option>
                                    <option value="4000">$4,000</option>
                                    <option value="4500">$4,500</option>
                                    <option value="5000">$5,000</option>
                                    <option value="6000">$6,000</option>
                                    <option value="7000">$7,000</option>
                                    <option value="8000">$8,000</option>
                                    <option value="9000">$9,000</option>
                                    <option value="10000">$10,000</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                        <div class="booking-select">
                            <select id="booking-date" name="booking-date">
                                <option value="" selected disabled>Preferred Boat</option>
                                <option value="2023-11-01">30’ Zen Luxe Boat</option>
                                <option value="2023-11-02">45’ Boho Chic Party Boat</option>
                                <option value="2023-11-03">50’ Cat Lux Party Cruiser</option>
                                <option value="2023-11-04">50’ Catamaran + Water Toys</option>
                                <option value="2023-11-05">60’ Catamaran + Water Toys</option>
                                <option value="2023-11-05">80’ Sols Yacht</option>
                            </select>
                        </div>
                    </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <textarea name="" id="message" class="form-input" rows="3" placeholder=" "></textarea>
                                <label for="message" class="form-label">
                                    Type message
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="booking_btn">
                        <button>Send Message</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="./dist/my-scr/booking-date.js"></script>




<?php include 'inc/footer.php'; ?>

</body>
</html>