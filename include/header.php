
<style>
    @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css");
    /* Base */
    .btn-floating:hover img {
        margin-bottom: -3px;
    }

    .btn-floating {
        position: fixed;
        right: 25px;
        overflow: hidden;
        width: 50px;
        height: 50px;
        border-radius: 100px;
        border: 0;
        z-index: 9999;
        color: white;
        transition: 0.2s;
    }

    .btn-floating:hover {
        width: auto;
        padding: 0 20px;
        cursor: pointer;
    }

    .btn-floating span {
        font-size: 16px;
        margin-left: 5px;
        transition: 0.2s;
        line-height: 0px;
        display: none;
    }

    .btn-floating:hover span {
        display: inline-block;
    }

    /* Phone */
    .btn-floating.phone {
        bottom: 85px;
        background-color: #760f10;
    }

    .btn-floating.phone:hover {
        background-color: #c03421;
    }

    /* WhatsApp */
    .btn-floating.whatsapp {
        background-color: #34af23;
        bottom: 25px;
    }

    .btn-floating.whatsapp:hover {
        background-color: #1f7a12;
    }
</style> 
<a href="tel:0012341234">
    <button class="btn-floating phone">
        <img src="https://i.imgur.com/FZuns9L.png" alt="Phone">
        <span>+91-9581553300</span>
    </button>
</a>

<a href="https://api.whatsapp.com/send?phone=+91-9581553300" target="_blank">
    <button class="btn-floating whatsapp">
        <img src="https://i.imgur.com/LBW2Lso.png" alt="WhatsApp">
        <span>+91-9581553300</span>
    </button>
</a>


<!-- <div class="sidemenu-wrapper d-none d-lg-block">
    <div class="sidemenu-content"><button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
        <div class="widget woocommerce widget_shopping_cart">
            <h3 class="widget_title">Shopping cart</h3>
            <div class="widget_shopping_cart_content">
                <ul class="woocommerce-mini-cart cart_list product_list_widget">
                    <li class="woocommerce-mini-cart-item mini_cart_item"><a href="#"
                            class="remove remove_from_cart_button"><i class="far fa-times"></i></a> <a href="#"><img
                                src="assets/img/product/product_thumb_1_1.jpg" alt="Cart Image">Plastic Book
                            Bags</a> <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span
                                    class="woocommerce-Price-currencySymbol">$</span>940.00</span></span></li>
                    <li class="woocommerce-mini-cart-item mini_cart_item"><a href="#"
                            class="remove remove_from_cart_button"><i class="far fa-times"></i></a> <a href="#"><img
                                src="assets/img/product/product_thumb_1_2.jpg" alt="Cart Image">The Genie Mind</a>
                        <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span
                                    class="woocommerce-Price-currencySymbol">$</span>899.00</span></span>
                    </li>
                    <li class="woocommerce-mini-cart-item mini_cart_item"><a href="#"
                            class="remove remove_from_cart_button"><i class="far fa-times"></i></a> <a href="#"><img
                                src="assets/img/product/product_thumb_1_3.jpg" alt="Cart Image">The Energy Book</a>
                        <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span
                                    class="woocommerce-Price-currencySymbol">$</span>756.00</span></span>
                    </li>
                    <li class="woocommerce-mini-cart-item mini_cart_item"><a href="#"
                            class="remove remove_from_cart_button"><i class="far fa-times"></i></a> <a href="#"><img
                                src="assets/img/product/product_thumb_1_4.jpg" alt="Cart Image">Pencil Bag</a> <span
                            class="quantity">1 × <span class="woocommerce-Price-amount amount"><span
                                    class="woocommerce-Price-currencySymbol">$</span>723.00</span></span></li>
                    <li class="woocommerce-mini-cart-item mini_cart_item"><a href="#"
                            class="remove remove_from_cart_button"><i class="far fa-times"></i></a> <a href="#"><img
                                src="assets/img/product/product_thumb_1_5.jpg" alt="Cart Image">Sharpner</a> <span
                            class="quantity">1 × <span class="woocommerce-Price-amount amount"><span
                                    class="woocommerce-Price-currencySymbol">$</span>1080.00</span></span></li>
                </ul>
                <p class="woocommerce-mini-cart__total total"><strong>Subtotal:</strong> <span
                        class="woocommerce-Price-amount amount"><span
                            class="woocommerce-Price-currencySymbol">$</span>4398.00</span></p>
                <p class="woocommerce-mini-cart__buttons buttons"><a href="javascript:void()" class="th-btn wc-forward">View
                        cart</a> <a href="javascript:void()" class="th-btn checkout wc-forward">Checkout</a></p>
            </div>
        </div>
    </div>
</div> -->
<!-- <div class="popup-search-box d-none d-lg-block"><button class="searchClose"><i class="fal fa-times"></i></button>
    <form action="#"><input type="text" placeholder="What are you looking for?"> <button type="submit"><i
                class="fal fa-search"></i></button></form>
</div> -->
<div class="th-menu-wrapper">
    <div class="th-menu-area text-center"><button class="th-menu-toggle"><i class="fal fa-times"></i></button>
        <div class="mobile-logo"><a href="index.php"><img src="./assets/img/new-images/logo.png" alt="Edura"></a></div>
        <div class="th-mobile-menu">
            <ul>
                <li><a href="index.php">Home</a></li>
                 <li class="menu-item-has-children"><a href="#">Our Results</a>
                    <ul class="sub-menu">
                        <li><a href="cbse-10th.php">CBSE 10th Results</a></li>
                         <li><a href="result.php">Our Results</a></li>
                    </ul>
                </li>
                <li class="menu-item-has-children"><a href="about-bomis.php#Why-BOMIS">Why BOMIS</a>
                    <ul class="sub-menu">
                        <li><a href="about-bomis.php#philosophy">Philosophy</a></li>
                        <li><a href="about-bomis.php#philosophy">Vision</a></li>
                        <li><a href="about-bomis.php#People">People</a></li>
                        <li><a href="management-team.php">Management Team</a></li>
                    </ul>
                </li>
                <li class="menu-item-has-children"><a href="campus-life.php">Campus Life</a>
                    <ul class="sub-menu">
                        <li><a href="campus-life.php#Boarding-Residential">Boarding &
                                Residential</a></li>
                        <li><a href="campus-life.php#Boarding-Residential">Food &
                                Dining</a></li>
                        <li><a href="campus-life.php#Boarding-Residential">Health &
                                Wellness</a></li>
                        <li><a href="campus-life.php#Boarding-Residential">Activities &
                                Clubs</a></li>
                        <li><a href="campus-life.php#Boarding-Residential">Personal
                                Development</a></li>
                        <li><a href="campus-life.php#Boarding-Residential">Study Hours &
                                Support</a></li>
                        <li><a href="campus-life.php#Boarding-Residential">Residential
                                Facilities</a></li>
                        <li><a href="campus-life.php#Day-Schooling">Day Schooling</a></li>
                        <li><a href="campus-life.php#Day-Schooling">Parent
                                Engagement</a></li>
                        <li><a href="campus-life.php#Day-Schooling">PTMs & Progress
                                Reports</a></li>
                        <li><a href="campus-life.php#Day-Schooling">Transportation</a></li>
                        <li><a href="campus-life.php#Day-Schooling">After-School
                                Support</a></li>
                        <li><a href="campus-life.php#Day-Schooling">Homework Assistance
                                Hours</a></li>
                        <li><a href="campus-life.php#Day-Schooling">Before/After School
                                Care</a></li>
                        <li><a href="campus-life.php#Day-Schooling">Activity Clubs </a></li>

                    </ul>
                </li>
                <li class="menu-item-has-children"><a href="academics-at-bomis.php">Academics</a>
                    <ul class="sub-menu">
                        <li><a href="co-curricular-activities.php">Co-Curricular</a></li>
                        <li><a href="curricular-extensions.php">Curricular Extensions</a>
                        </li>
                        <li><a href="extra-curricular-activities.php">Extra-Curricular</a></li>
                    </ul>
                </li>
                    
                <li class="menu-item-has-children"><a href="#">The FAIR Advantage</a>
                    <ul class="sub-menu">
                        <li><a href="the-Fair-advantage.php">FAIR Advantage</a></li>
                        <!-- <li><a href="methodology-approach.php">Methodology & Approach</a></li>
                        <li><a href="success-stories.php">Success Stories</a></li> -->
                    </ul>
                </li>
                <!-- <li class="menu-item-has-children"><a href="programs.php">Associations &
                        Tie‑ups</a>
                    <ul class="sub-menu">
                        <li><a href="programs.php">Programs</a></li>
                    </ul>
                </li> -->
                <li class="menu-item-has-children"><a href="achievements.php">Achievements</a>
                    <ul class="sub-menu">
                        <li><a href="achievements.php#Achievements-Accolades">Achievements &
                                Accolades</a></li>
                        <li><a href="achievements.php#Student-Awards">Student Awards</a></li>
                        <li><a href="achievements.php#School-Rankings-Media">School Rankings &
                                Media</a></li>
                    </ul>
                </li>
                <li><a href="gallery.php">Gallery</a></li>
                  <li><a href="careers.php">Careers</a></li>
                <li><a href="contact-us.php">Contact</a></li>
            </ul>
        </div>
    </div>
</div>
<header class="th-header header-layout1">
    <div class="header-top">
        <div class="container">
            <div class="row justify-content-center justify-content-lg-between align-items-center gy-2">
                <div class="col-auto d-none d-lg-block">
                    <div class="header-links">
                        <ul>
                            <li><i class="fa fa-phone" aria-hidden="true" style="margin-right: 4px;"></i><a href="tel:+91-9581553300">+91-9581553300</a></li>
                            <li class="d-none d-xl-inline-block"><i class="far fa-envelope"></i><a
                                    href="mailto:admin.wgl@birlaopenminds.com">admin.wgl@birlaopenminds.com</a>
                            </li>
                            <!-- <li><i class="far fa-clock"></i>Mon - Sat: 8:00 - 15:00</li> -->
                        </ul>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="header-links header-right">
                        <ul>
                            <li>
                                <div class="header-social"><span class="social-title">Follow Us:</span>
                                    <a href="https://www.facebook.com/BOMISWarangal" target="_blank"><i
                                            class="fab fa-facebook-f"></i></a>
                                    <!-- <a
                                        href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a> -->
                                    <a href="https://www.instagram.com/bomis.wgl?igsh=MWhpYWdodjFkcTI0eQ%3D%3D&utm_source=qr"
                                        target="_blank"><i class="fab fa-instagram"></i></a>
                                    <a href="https://www.linkedin.com/company/bomis-wgl" target="_blank"><i
                                            class="fab fa-linkedin-in"></i></a> <a
                                        href="https://youtube.com/@birlaopenmindsinternationa82?si=w-UtXRf2-jIMijkP"><i
                                            class="fab fa-youtube"></i></a>
                                </div>
                            </li>
                            <!-- <li class="d-none d-lg-inline-block">
                                
                            <i class="far fa-user"></i><a href="contact.html">Login
                                    / Register</a></li> -->
                            <li><a href="contact-us.php">Future Ready? </a></li>
                             <li><a href="fee-structure.php">Fee Structure</a></li>
                            <!-- <li><a href="javascript:void()">Contact Us</a></li> -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="sticky-wrapper">
        <div class="menu-area">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto">
                        <div class="header-logo"><a href="index.php"><img src="./assets/img/new-images/logo.png"
                                    alt="Edura"></a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="row">
                            <div class="col-auto">
                                <nav class="main-menu d-none d-lg-inline-block">
                                    <ul>
                                        <li><a href="index.php">Home</a></li>
                                        <li class="menu-item-has-children"><a href="about-bomis.php">About BOMIS</a>
                                            <ul class="sub-menu">
                                                <li><a href="about-bomis.php#Why-BOMIS">Why BOMIS</a></li>
                                                <li class="menu-item-has-children"><a
                                                        href="about-bomis.php#philosophy">Philosophy</a>
                                                    <ul class="sub-menu">
                                                        <li><a href="about-bomis.php#philosophy">Vision</a></li>
                                                        <li><a href="about-bomis.php#philosophy">Mission</a></li>
                                                        <li><a href="about-bomis.php#philosophy">Values</a></li>
                                                    </ul>
                                                </li>
                                                <li class="menu-item-has-children"><a
                                                        href="about-bomis.php#People">People</a>
                                                    <ul class="sub-menu">
                                                        <li><a href="management-team.php">Management Team</a></li>
                                                        <li><a href="faculty.php">Faculty</a></li>
                                                    </ul>
                                                </li>
                                                 <li><a href="careers.php">Careers</a></li>
                                            </ul>
                                        </li>

<li class="menu-item-has-children"><a
                                                href="javascript:void()">Our Results</a>
                                            <ul class="sub-menu">
                                                <!-- <li><a href="javascript:void()">Curricular</a></li> -->
                                                <li><a href="cbse-10th.php">CBSE 10th Results</a></li>
                                                <li><a href="result.php">Our Results</a></li>
                                            </ul>
                                        </li>
                                        <li class="menu-item-has-children"><a href="campus-life.php">Campus Life</a>
                                            <ul class="sub-menu">

                                                <li class="menu-item-has-children"><a
                                                        href="campus-life.php#Boarding-Residential">Boarding &
                                                        Residential</a>
                                                    <ul class="sub-menu">
                                                        <li><a href="campus-life.php#Boarding-Residential">Food &
                                                                Dining</a></li>
                                                        <li><a href="campus-life.php#Boarding-Residential">Health &
                                                                Wellness</a></li>
                                                        <li><a href="campus-life.php#Boarding-Residential">Activities &
                                                                Clubs</a></li>
                                                        <li><a href="campus-life.php#Boarding-Residential">Personal
                                                                Development</a></li>
                                                        <li><a href="campus-life.php#Boarding-Residential">Study Hours &
                                                                Support</a></li>
                                                        <li><a href="campus-life.php#Boarding-Residential">Residential
                                                                Facilities</a></li>

                                                    </ul>
                                                </li>
                                                
                                                <li class="menu-item-has-children"><a
                                                        href="campus-life.php#Day-Schooling">Day Schooling</a>
                                                    <ul class="sub-menu">
                                                        <li><a href="campus-life.php#Day-Schooling">Parent
                                                                Engagement</a></li>
                                                        <li><a href="campus-life.php#Day-Schooling">PTMs & Progress
                                                                Reports</a></li>
                                                        <li><a href="campus-life.php#Day-Schooling">Transportation</a>
                                                        </li>
                                                        <li><a href="campus-life.php#Day-Schooling">After-School
                                                                Support</a></li>
                                                        <li><a href="campus-life.php#Day-Schooling">Homework Assistance
                                                                Hours</a></li>
                                                        <li><a href="campus-life.php#Day-Schooling">Before/After School
                                                                Care</a></li>
                                                        <li><a href="campus-life.php#Day-Schooling">Activity Clubs </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="menu-item-has-children"><a
                                                href="academics-at-bomis.php">Academics</a>
                                            <ul class="sub-menu">
                                                <!-- <li><a href="javascript:void()">Curricular</a></li> -->
                                                <li><a href="co-curricular-activities.php">Co-Curricular</a></li>
                                                <li><a href="curricular-extensions.php">Curricular Extensions</a></li>
                                                <li><a href="extra-curricular-activities.php">Extra-Curricular</a></li>
                                                <!-- <li><a href="javascript:void()">CognoSpace</a></li>
                                                <li><a href="javascript:void()">Programme 1</a></li>
                                                <li><a href="javascript:void()">Programme 2</a></li> -->
                                            </ul>
                                        </li>
                                        <li class="menu-item-has-children"><a href="#">The FAIR Advantage</a>
                                            <ul class="sub-menu">
                                                <li><a href="the-Fair-advantage.php">FAIR Advantage</a></li>
                                                <!-- <li><a href="methodology-approach.php">Methodology & Approach</a></li>
                                                <li><a href="success-stories.php">Success Stories</a></li> -->
                                            </ul>
                                        </li>
                                        <!-- <li class="menu-item-has-children"><a href="programs.php">Associations &
                                                Tie‑ups</a>
                                            <ul class="sub-menu">
                                                <li><a href="programs.php">Programs</a></li>

                                            </ul>
                                        </li> -->
                                        <li class="menu-item-has-children"><a href="achievements.php">Achievements</a>
                                            <ul class="sub-menu">
                                                <li><a href="achievements.php#Achievements-Accolades">Achievements &
                                                        Accolades</a></li>
                                                <li><a href="achievements.php#Student-Awards">Student Awards</a></li>
                                                <li><a href="achievements.php#School-Rankings-Media">School Rankings &
                                                        Media</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="fee-structure.php">Fee Structure</a></li>
                                        <!-- <li><a href="gallery.php">Gallery</a></li>
                                        <li><a href="achievements.php"> Admissions</a></li> -->
                                        <!-- <li><a href="contact-us.php">Contact Us</a></li> -->
                                    </ul>
                                </nav><button type="button" class="th-menu-toggle d-block d-lg-none"><i class="bi bi-list" style="font-size: 28px;"></i></button>
                            </div>
                            <!-- <div class="col-auto d-none d-xl-block">
                                <div class="header-button">
                                    <a href="contact.html" class="th-btn ml-25">Contact Us <i
                                            class="fas fa-arrow-right ms-1"></i></a>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

