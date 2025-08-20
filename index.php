<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="stylesheet.css" />
    <link rel="icon" href="favicon-32x32.png" type="image/png">
    <title>Travel Buddy</title>
</head>

<body>

        
        <script src = "index.js"></script>

        <!-- !-- Display messages based on the query parameter -->
        <?php if (isset($_GET['error'])): ?>
            <p style="color: black; text-align: center;">
            <?php 
                if ($_GET['error'] == 'password_mismatch') {
                    echo "Passwords do not match.";
                } elseif ($_GET['error'] == 'email_exists') {
                    echo "Email already exists.";
                } elseif ($_GET['error'] == 'invalid_credentials') {
                    echo "Invalid email or password.";
                } elseif ($_GET['error'] == 'email_not_found') {
                    echo "Email not found.";
                } elseif ($_GET['error'] == 'registration_failed') {
                    echo "Registration failed. Please try again.";
                }
            ?>
        </p>
    <?php elseif (isset($_GET['success'])): ?>
        <p style="color: black; text-align: center;">
            <?php 
                if ($_GET['success'] == 'registration_successful') {
                    echo "Registration successful!";
                } elseif ($_GET['success'] == 'login_successful') {
                    echo "Login successful!";
                }
            ?>
        </p>
    <?php endif; ?> 
    


        <!--===========Nav Bar=================-->
        <section class="nav-bar">
            <div class="logo">TRAVEL BUDDY</div>
            <ul class="menu">
                <li><a href = "bookingform.php"> Book Trips </a></li>
                <li><a href = "FamousPlaces.php"> Check Famous Places </a></li>
                <li><a href="blogg.php">blog</a></li>
                <li><a href="aboutUs.php">about us</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="signup.php">Sign up</a></li>
                <li><a href="logout.php">Logout</a></li>
                <li><a href="contactUs.php">contact us</a></li>
                <li><a href = "gemini.php"> Chat with gemini</a></li>
            </ul>
            </div>
        </section>
        <!--===============Banner================-->
        <section class="banner">
            <div class="banner-text-item">
                <div class="banner-heading">
                    <h1>Find where to go next!</h1>
                </div>
                <form id="bookingForm" class="form" method="POST" action="book.php">
                    <input type="text" list="mylist" name = "destination"placeholder="Next Destination?" required>
                    <datalist id="mylist">
                        <option>London</option>
                        <option>New York</option>
                        <option>Beijing</option>
                        <option>Delhi</option>
                        <option>Toronto</option>
                        <option>Nice</option>
                        <option>Paris</option>
                        <option>Tokyo</option>
                        <option>Zurich</option>
                        <option>Seoul</option>

                    </datalist>


                    <input type="date" name = "travel_date" class="date" required>
                    
                    <!-- drop down for preference -->
                    <select name="preference" class="preference">
                        <option value="fastest">Fastest</option>
                        <option value="cheapest">Cheapest</option>
                        <option value="expensive">Most Expensive</option>
                        <option value="Longest">Longest</option>
                    </select>
                    <button type = "Show Flights" class="book" onclick="handleBooking()">Show Flights</button>
                    <p class = "book"><a href = "book1.php" > show/book hotel </a></p>


                </form>
            </div>
            
        </section>
                

        <!--=========Services===============-->
        <section class="services">
    <div class="service-item">
        <a href="guides.php">
            <img src="https://media.licdn.com/dms/image/D4D12AQGIVzrZrxg0qw/article-cover_image-shrink_600_2000/0/1663858437845?e=2147483647&v=beta&t=heWMvr-mxJWFs3z95NsqayxzyLkNXgi11M8I6EtcY7c" alt="Local Guides">
            <h2>8000+ Our Local Guides</h2>
        </a>
    </div>
    <div class="service-item">
        <a href="trusted.php">
            <img src="https://png.pngtree.com/png-vector/20220427/ourlarge/pngtree-trust-badges-vector-flat-design-with-gold-color-png-image_4558061.png" alt="Trusted Tour Agency">
            <h2>100% Trusted Tour Agency</h2>
        </a>
    </div>
    <div class="service-item">
        <a href="expirience.php">
            <img src="https://img.freepik.com/premium-vector/experience-icon-concept_23785-2414.jpg" alt="Travel Experience">
            <h2>28+ Years of Travel Experience</h2>
        </a>
    </div>
    <div class="service-item">
        <a href="happy_travelers.php">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSmYEH6Hzvqr1Neb1xIqsXJ9N2oujwmxRTlkQ&s" alt="Happy Travelers">
            <h2>98% Our Travelers are Happy</h2>
        </a>
    </div>
</section>

        <!--==============Places===================-->
        <section class="places">
            <div class="places-text">
                <small>Most trending Packages</small>
                <h2>Best Places For A Tour</h2>
            </div>

            <div class="cards">
                <div class="card">
                    <div class="zoom-img">
                        <div class="img-card">
                            <img
                                src="https://cdn.britannica.com/20/20120-050-89764C76/Tiananmen-entryway-Imperial-City-China-Beijing.jpg">
                        </div>
                    </div>

                    <div class="text">
                        <span class="rating">⭐⭐⭐⭐⭐</span>
                        <h2>Beijing</h2>

                         <!-- Currency Dropdown -->
                <select id="currency1" onchange="convertCurrency(1870, 'cost1', this)">
                    <option value="usd">USD</option>
                    <option value="inr">INR</option>
                </select>


                        <p id="cost1">$1870 / Per Person</p>
                        <div class="card-box">
                            <p class="time">🕓 5 Days</p>
                            <p class="location">✈ China</p>
                        </div>
                    </div>

                </div>
                <div class="card">
                    <div class="zoom-img">
                        <div class="img-card">
                            <img src="https://res.cloudinary.com/dtljonz0f/image/upload/c_auto,ar_1.4,w_3840,g_auto/f_auto/q_90/v1/gc-v1/london-pass/pages/kis2idamlmdzsoelspg7?_a=BAVARSDW0">
                        </div>
                    </div>

                    <div class="text">
                        <span class="rating">⭐⭐⭐⭐⭐</span>
                        <h2>London</h2>

                        <!-- Currency Dropdown -->
                <select id="currency2" onchange="convertCurrency(1870, 'cost2', this)">
                    <option value="usd">USD</option>
                    <option value="inr">INR</option>
                </select>

                        <p id="cost2">$1550 / Per Person</p>
                        <div class="card-box">
                            <p class="time">🕓 5 Days</p>
                            <p class="location">✈ Southeast England
                            </p>
                        </div>
                    </div>

                </div>
                <div class="card">
                    <div class="zoom-img">
                        <div class="img-card">
                            <img src="https://www.mapsofindia.com/maps/rajasthan/images/rajasthan.jpg">
                        </div>
                    </div>

                    <div class="text">
                        <span class="rating">⭐⭐⭐⭐⭐</span>
                        <h2>Rajasthan</h2>

                        <!-- Currency Dropdown -->
                <select id="currency3" onchange="convertCurrency(1870, 'cost3', this)">
                    <option value="usd">USD</option>
                    <option value="inr">INR</option>
                </select>
                        <p id="cost3">$970 / Per Person</p>
                        <div class="card-box">
                            <p class="time">🕓 4 Days</p>
                            <p class="location">✈ North India</p>
                        </div>
                    </div>

                </div>
                <div class="card">
                    <div class="zoom-img">
                        <div class="img-card">
                            <img
                                src="https://japanspecialist.com/o/adaptive-media/image/472302/large/1_mt_fuji.jpg?t=1673014294450">
                        </div>
                    </div>

                    <div class="text">
                        <span class="rating">⭐⭐⭐⭐⭐</span>
                        <h2>Mount Fuji</h2>

                        <!-- Currency Dropdown -->
                <select id="currency4" onchange="convertCurrency(1870, 'cost4', this)">
                    <option value="usd">USD</option>
                    <option value="inr">INR</option>
                </select>

                        <p id="cost4">$1570 / Per Person</p>
                        <div class="card-box">
                            <p class="time">🕓 6 Days</p>
                            <p class="location">✈ Honshu Island, Japan</p>
                        </div>
                    </div>

                </div>
                <div class="card">
                    <div class="zoom-img">
                        <div class="img-card">
                            <img src="https://afar.brightspotcdn.com/dims4/default/4680505/2147483647/strip/true/crop/3298x1750+101+0/resize/1440x764!/quality/90/?url=https%3A%2F%2Fk3-prod-afar-media.s3.us-west-2.amazonaws.com%2Fbrightspot%2F0b%2Fa0%2F918cf0cd470ba0680e69a8683b76%2Ftravel-guides-kyoto-calin-stan-unsplash.jpg">
                        </div>
                    </div>

                    <div class="text">
                        <span class="rating">⭐⭐⭐⭐⭐</span>
                        <h2>Kyoto</h2>

                        <!-- Currency Dropdown -->
                <select id="currency5" onchange="convertCurrency(1870, 'cost5', this)">
                    <option value="usd">USD</option>
                    <option value="inr">INR</option>
                </select>

                        <p id="cost5">$2170 / Per Person</p>
                        <div class="card-box">
                            <p class="time">🕓 2 Days</p>
                            <p class="location">✈ Kansai, Japan</p>
                        </div>
                    </div>

                </div>
                <div class="card">
                    <div class="zoom-img">
                        <div class="img-card">
                            <img
                                src="https://destinationwellknown.com/wp-content/uploads/2022/10/berlin-city.jpg">
                        </div>
                    </div>

                    <div class="text">
                        <span class="rating">⭐⭐⭐⭐⭐</span>
                        <h2>Berlin</h2>

                        <!-- Currency Dropdown -->
                <select id="currency6" onchange="convertCurrency(1870, 'cost6', this)">
                    <option value="usd">USD</option>
                    <option value="inr">INR</option>
                </select>
                        <p id="cost6">$1870 / Per Person</p>
                        <div class="card-box">
                            <p class="time">🕓 3 Days</p>
                            <p class="location">✈ North East Germany</p>
                        </div>

                    </div>
                    
                </div>
                <div id="extra"><P><a href ="blogg.php"> view more</a></P></div>
            </div>
            
        </section>
        
        <!--===========About Us===============-->
        <section class="about">
            <div class="about-img">
                <img src="Screenshot 2024-09-30 204522.png">
            </div>
            <div class="about-text">
                <small>ABOUT US</small>
                <h2>WE ARE TRAVEL BUDDY</h2>
                <p>We are A group of Developers who are trying to make travelling more fun and economical. Travel Buddy as the name suggests
                    it is like a friend who is going to be with you when you travel...
                </p>
                
                <label><u> What we have Accomplished till now :-</u> </label>
                <label>A good user interface</label>
                <label>Happy Customers</label>
                <label>Trusted By Millions</label>
                <label>We are Reliable</label>
                <a href="aboutUs.php">ABOUT US</a>
            </div>
        </section>

       <!--===========Footer=================-->
<div class="footer">
    <div class="links">
        <h3>Quick Links</h3>
        <ul>
            <li><a href="https://www.gadgets360.com/deals">Offers & Discounts</a></li>
            <li><a href="https://www.coupondunia.in/">Get Coupon</a></li>
            <li><a href="contactUs.php">Contact Us</a></li>
            <li><a href="aboutUs.php">About</a></li>
        </ul>
    </div>
    <div class="links">
        <h3>New Products</h3>
        <ul>
            <li><a href="https://www.amazon.in/gp/browse.html?node=1953602031&ref_=nav_em_sbc_wfashion_clothing_0_2_11_2&discounts-widget=%2522%257B%255C%2522state%255C%2522%253A%257B%255C%2522refinementFilters%255C%2522%253A%257B%257D%257D%252C%255C%2522version%255C%2522%253A1%257D%2522">Woman Cloth/Merchandise</a></li>
            <li><a href="https://www.amazon.in/gp/browse.html?node=1968024031&ref_=nav_em_sbc_mfashion_clothing_0_2_10_2&discounts-widget=%2522%257B%255C%2522state%255C%2522%253A%257B%255C%2522refinementFilters%255C%2522%253A%257B%257D%257D%252C%255C%2522version%255C%2522%253A1%257D%2522">Fashion Accessories</a></li>
            <li><a href="https://www.amazon.in/gp/browse.html?node=2563504031&ref_=nav_em_sbc_mfashion_watches_0_2_10_8">Man Accessories</a></li>
            <li><a href="https://www.amazon.in/">On the go Shopping</a></li>
        </ul>
    </div>
    <div class="links">
        <h3>Support</h3>
        <ul>
            <li><a href="#">Frequently Asked Questions</a></li>
            <li><a href="contactus.php">Report a Payment Issue</a></li>
            <li><a href="privacy.php">Terms & Conditions</a></li>
            <li><a href="privacy.php">Privacy Policy</a></li>
        </ul>
    </div>
</div>



</html>
</body>

</html>