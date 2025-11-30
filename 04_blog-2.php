<!DOCTYPE html>
<html lang="zxx">

<head>
  <meta charset="utf-8">
  <title>Blog</title>
  <meta content="Chernyh Mihail" name="author">
  <meta content="GetRider" name="description">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="HandheldFriendly" content="true">
  <meta name="format-detection" content="telephone=no">
  <meta content="IE=edge" http-equiv="X-UA-Compatible">
  <link rel="stylesheet" href="assets/css/uikit.min.css">
  <link rel="stylesheet" href="assets/css/all.min.css">
  <link rel="stylesheet" href="assets/css/datepicker.min.css">
  <link rel="stylesheet" href="assets/css/main.css">
  <style>
    :root {
          --primary: #44d369;
          --primary-dark: #38b960;
          --secondary:rgb(27, 27, 27);
          --light: #f8f9fa;
          --dark: #212529;
          --gray: #6c757d;
          --light-gray: #e9ecef;
          --border-radius: 12px;
          --box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
          --transition: all 0.3s ease;
        }
  .page-footer {
            background-color: var(--secondary); 
            color: #fff; 
            padding: 50px 0 20px; 
            margin-top: 50px;
            font-family: 'Poppins', sans-serif;
        }
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .footer-grid {
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 30px; 
            margin-bottom: 30px;
        }
        .footer-column h4 {
            color: var(--primary); 
            margin-bottom: 15px; 
            font-size: 1.1rem;
        }
        .footer-column p {
            color: rgba(255,255,255,0.7); 
            line-height: 1.6; 
            font-size: 0.9rem;
        }
        .footer-column ul {
            list-style: none; 
            padding: 0; 
            line-height: 1.8;
        }
        .footer-column li {
            margin-bottom: 8px;
        }
        .footer-column a {
            color: rgba(255,255,255,0.7); 
            text-decoration: none; 
            font-size: 0.9rem;
            transition: var(--transition);
        }
        .footer-column a:hover {
            color: var(--primary);
        }
        .footer-social {
            margin-bottom: 15px;
        }
        .footer-social a {
            color: #fff; 
            margin-right: 10px; 
            font-size: 1.2rem;
            transition: var(--transition);
        }
        .footer-social a:hover {
            color: var(--primary);
        }
        .footer-newsletter input[type="email"] {
            padding: 8px 12px;
            border: none;
            border-radius: 4px 0 0 4px;
            flex: 1;
            font-size: 0.9rem;
        }
        .footer-newsletter button {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0 15px;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
            transition: var(--transition);
        }
        .footer-newsletter button:hover {
            background-color: var(--primary-dark);
        }
        .footer-copyright {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            text-align: center;
            color: rgba(255,255,255,0.5);
            font-size: 0.8rem;
        }
        .footer-copyright a {
            color: rgba(255,255,255,0.7); 
            text-decoration: none;
            transition: var(--transition);
        }
        .footer-copyright a:hover {
            color: var(--primary);
        }
      </style>
</head>

<body class="page-blog">
    
       <!-- Loader-->
      <div id="page-preloader"><span class="spinner border-t_second_b border-t_prim_a"></span></div>
      <!-- Loader end-->
    
    
  <div class="page-wrapper">
    <header class="page-header">
      <div class="page-header__scroll" data-uk-sticky>
        <div class="uk-container">
          <div class="page-header__inner">
            <div class="page-header__logo">
              <div class="logo"><a class="logo__link" href="index.html"><img class="logo__img" src="assets/img/logo.png" alt="GetRider"></a></div>
            </div>
            <div class="page-header__menu">
              <nav class="page-nav" data-uk-navbar="">
                <ul class="uk-navbar-nav">
                  <li><a href="mes_trajets.php"> <img src="assets/img/search.svg" data-uk-svg alt="search">Find a Ride</a>
                    <div class="uk-navbar-dropdown">
                      <ul class="uk-nav uk-navbar-dropdown-nav">
                        <li><a href="mes_trajets.php">Find a Ride</a></li>
                        <li><a href="02-search-2.php">Find a Ride Map</a></li>
                        <li><a href="02-search-3.php">Find a Ride Result</a></li>
                      </ul>
                    </div>
                  </li>
                  <li><a href="07_typography.php"> <img src="assets/img/car.svg" data-uk-svg alt="car">Offer a Ride</a></li>
                  <li><a href="03_blog-1.php"> <img src="assets/img/news-paper.svg" data-uk-svg alt="news-paper">News</a>
                    <div class="uk-navbar-dropdown">
                      <ul class="uk-nav uk-navbar-dropdown-nav">
                        <li><a href="03_blog-1.php">Blog list</a></li>
                        <li><a href="04_blog-2.php">Blog grid</a></li>
                        <li><a href="05_blog-post.php">Blog post</a></li>
                      </ul>
                    </div>
                  </li>
                  <li> <a href="06_contact.php"> <img src="assets/img/help2.svg" data-uk-svg alt="help2">Help</a></li>
                </ul>
              </nav>
            </div>
            <div class="page-header__phone"><a class="uk-button uk-button-danger" href="tel:3457008800"> <img src="assets/img/call.svg" alt="call" data-uk-svg><span>+345 700 8800</span></a></div>
            <div class="page-header__btn"> <a class="uk-button uk-button-danger" href="#offcanvas" data-uk-toggle data-uk-icon="menu"></a></div>
          </div>
        </div>
      </div>
    </header>
    <main class="page-main">
      <div class="section-banner">
        <div class="section-banner__bg">
          <div class="uk-cover-container"><img src="assets/img/img-banner-blog.jpg" alt="img-banner" data-uk-cover><canvas ></canvas></div>
        </div>
        <div class="section-banner__content">
          <div class="uk-overlay uk-position-center-left uk-width-1-1">
            <div class="uk-container uk-width-1-1">
              <div class="section-banner__title">
                <h1>Latest News</h1>
              </div>
              <div class="section-banner__text decor-bottom">Incididunt ut laboret dolore magna aliqua enim minim veniam<br> nostrud ullamco laboris nisi aliquip ex loea.</div>
            </div>
          </div>
        </div>
      </div>
      <div class="section-slider-blog">
        <div class="uk-container">
          <div class="slider-blog">
            <div data-uk-slideshow="max-height: 285; min-height: 275; animation: slide">
              <div class="uk-grid uk-grid-collapse" data-uk-grid>
                <div class="uk-width-2-3@m">
                  <div class="slider-blog__photos">
                    <ul>
                      <li class="uk-animation-fade" data-uk-slideshow-item="0"><img class="uk-width-1-1" src="assets/img/img-article-intro-1.jpg" alt="img-slider-blog"></li>
                      <li class="uk-animation-fade" data-uk-slideshow-item="1"><img class="uk-width-1-1" src="assets/img/img-article-intro-2.jpg" alt="img-slider-blog"></li>
                      <li class="uk-animation-fade" data-uk-slideshow-item="2"><img class="uk-width-1-1" src="assets/img/img-article-intro-3.jpg" alt="img-slider-blog"></li>
                    </ul>
                  </div>
                </div>
                <div class="uk-width-1-3@m">
                  <div class="slider-blog__content">
                    <div class="slider-blog__box">
                      <ul class="uk-slideshow-items">
                        <li>
                          <div class="blog-card">
                            <div class="blog-card__body">
                              <div class="blog-card__info">
                                <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                                <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                              </div>
                              <div class="blog-card__title"> <a href="05_blog-post.php">Making Car Rentals Easy & Secure</a></div>
                              <div class="blog-card__intro">
                                <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                              </div>
                              <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                            </div>
                          </div>
                        </li>
                        <li>
                          <div class="blog-card">
                            <div class="blog-card__body">
                              <div class="blog-card__info">
                                <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                                <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                              </div>
                              <div class="blog-card__title"> <a href="05_blog-post.php">Making Car Rentals Easy & Secure</a></div>
                              <div class="blog-card__intro">
                                <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                              </div>
                              <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                            </div>
                          </div>
                        </li>
                        <li>
                          <div class="blog-card">
                            <div class="blog-card__body">
                              <div class="blog-card__info">
                                <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                                <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                              </div>
                              <div class="blog-card__title"> <a href="05_blog-post.php">Making Car Rentals Easy & Secure</a></div>
                              <div class="blog-card__intro">
                                <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                              </div>
                              <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                            </div>
                          </div>
                        </li>
                      </ul>
                    </div>
                    <div class="slider-blog__dots">
                      <ul class="uk-slideshow-nav uk-dotnav uk-flex uk-flex-right"></ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="page-content">
        <div class="uk-section uk-container">
          <div class="uk-grid uk-child-width-1-3@m uk-child-width-1-2@s" data-uk-grid>
            <div>
              <div class="blog-card">
                <div class="blog-card__box">
                  <div class="blog-card__media"><a href="05_blog-post.php"><img src="assets/img/blog-thumb-1.jpg" alt="Making car rentals easy for customers" /></a>
                    <div class="blog-card__date"> <span>Jan</span><span>17</span></div>
                  </div>
                  <div class="blog-card__body">
                    <div class="blog-card__info">
                      <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                      <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                    </div>
                    <div class="blog-card__title"> <a href="05_blog-post.php">Making car rentals easy for customers</a></div>
                    <div class="blog-card__intro">
                      <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                    </div>
                    <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div class="blog-card">
                <div class="blog-card__box">
                  <div class="blog-card__media"><a href="05_blog-post.php"><img src="assets/img/blog-thumb-2.jpg" alt="Enjoy your family trips with full happiness" /></a>
                    <div class="blog-card__date"> <span>Jan</span><span>25</span></div>
                  </div>
                  <div class="blog-card__body">
                    <div class="blog-card__info">
                      <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                      <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                    </div>
                    <div class="blog-card__title"> <a href="05_blog-post.php">Enjoy your family trips with full happiness</a></div>
                    <div class="blog-card__intro">
                      <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                    </div>
                    <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div class="blog-card">
                <div class="blog-card__box">
                  <div class="blog-card__media"><a href="05_blog-post.php"><img src="assets/img/blog-thumb-3.jpg" alt="Quick hire with no-extra charges at all" /></a>
                    <div class="blog-card__date"> <span>Feb</span><span>10</span></div>
                  </div>
                  <div class="blog-card__body">
                    <div class="blog-card__info">
                      <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                      <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                    </div>
                    <div class="blog-card__title"> <a href="05_blog-post.php">Quick hire with no-extra charges at all</a></div>
                    <div class="blog-card__intro">
                      <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                    </div>
                    <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div class="blog-card">
                <div class="blog-card__box">
                  <div class="blog-card__media"><a href="05_blog-post.php"><img src="assets/img/blog-thumb-4.jpg" alt="Making car rentals easy for customers" /></a>
                    <div class="blog-card__date"> <span>Jan</span><span>17</span></div>
                  </div>
                  <div class="blog-card__body">
                    <div class="blog-card__info">
                      <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                      <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                    </div>
                    <div class="blog-card__title"> <a href="05_blog-post.php">Making car rentals easy for customers</a></div>
                    <div class="blog-card__intro">
                      <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                    </div>
                    <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div class="blog-card">
                <div class="blog-card__box">
                  <div class="blog-card__media"><a href="05_blog-post.php"><img src="assets/img/blog-thumb-5.jpg" alt="Enjoy your family trips with full happiness" /></a>
                    <div class="blog-card__date"> <span>Jan</span><span>25</span></div>
                  </div>
                  <div class="blog-card__body">
                    <div class="blog-card__info">
                      <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                      <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                    </div>
                    <div class="blog-card__title"> <a href="05_blog-post.php">Enjoy your family trips with full happiness</a></div>
                    <div class="blog-card__intro">
                      <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                    </div>
                    <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div class="blog-card">
                <div class="blog-card__box">
                  <div class="blog-card__media"><a href="05_blog-post.php"><img src="assets/img/blog-thumb-6.jpg" alt="Quick hire with no-extra charges at all" /></a>
                    <div class="blog-card__date"> <span>Feb</span><span>10</span></div>
                  </div>
                  <div class="blog-card__body">
                    <div class="blog-card__info">
                      <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                      <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                    </div>
                    <div class="blog-card__title"> <a href="05_blog-post.php">Quick hire with no-extra charges at all</a></div>
                    <div class="blog-card__intro">
                      <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                    </div>
                    <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div class="blog-card">
                <div class="blog-card__box">
                  <div class="blog-card__media"><a href="05_blog-post.php"><img src="assets/img/blog-thumb-7.jpg" alt="Making car rentals easy for customers" /></a>
                    <div class="blog-card__date"> <span>Jan</span><span>17</span></div>
                  </div>
                  <div class="blog-card__body">
                    <div class="blog-card__info">
                      <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                      <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                    </div>
                    <div class="blog-card__title"> <a href="05_blog-post.php">Making car rentals easy for customers</a></div>
                    <div class="blog-card__intro">
                      <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                    </div>
                    <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div class="blog-card">
                <div class="blog-card__box">
                  <div class="blog-card__media"><a href="05_blog-post.php"><img src="assets/img/blog-thumb-8.jpg" alt="Enjoy your family trips with full happiness" /></a>
                    <div class="blog-card__date"> <span>Jan</span><span>25</span></div>
                  </div>
                  <div class="blog-card__body">
                    <div class="blog-card__info">
                      <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                      <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                    </div>
                    <div class="blog-card__title"> <a href="05_blog-post.php">Enjoy your family trips with full happiness</a></div>
                    <div class="blog-card__intro">
                      <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                    </div>
                    <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div class="blog-card">
                <div class="blog-card__box">
                  <div class="blog-card__media"><a href="05_blog-post.php"><img src="assets/img/blog-thumb-9.jpg" alt="Quick hire with no-extra charges at all" /></a>
                    <div class="blog-card__date"> <span>Feb</span><span>10</span></div>
                  </div>
                  <div class="blog-card__body">
                    <div class="blog-card__info">
                      <div class="blog-card__author"> <i class="fas fa-user"></i>Stephen Moya</div>
                      <div class="blog-card__category"> <i class="fas fa-folder-open"></i>Car Hire</div>
                    </div>
                    <div class="blog-card__title"> <a href="05_blog-post.php">Quick hire with no-extra charges at all</a></div>
                    <div class="blog-card__intro">
                      <p>Incididunt ut labore et dolore magna aliqua laboris nisialiquip ex loea Lorem ipsum dolor eiusmod tempor incididunt ...</p>
                    </div>
                    <div class="blog-card__more"><a class="uk-button-link" href="05_blog-post.php">Read more</a></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <ul class="uk-pagination uk-flex-center uk-margin-large-top">
            <li class="uk-active"><a href="#">1</a></li>
            <li><a href="#">2</a></li>
            <li><a href="#">3</a></li>
          </ul>
        </div>
      </div>
    </main>


    
    <footer class="page-footer">
    <div class="footer-container">
            <div class="footer-grid">
                <!-- Column 1: About -->
                <div class="footer-column">
                    <h4>About GetRider</h4>
                    <p>
                        GetRider connects drivers and passengers for safe, affordable, and eco-friendly carpooling. 
                        Join our community to reduce costs and carbon footprints together.
                    </p>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="footer-column">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="mes_trajet.php">Find a Ride</a></li>
                        <li><a href="07_typography.php">Offer a Ride</a></li>
                        <li><a href="03_blog-1.php">News & Updates</a></li>
                        <li><a href="05_blog-post.php">Help Center</a></li>
                    </ul>
                </div>

                <!-- Column 3: Contact -->
                <div class="footer-column">
                    <h4>Contact Us</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> contact@getrider.com</li>
                        <li><i class="fas fa-phone-alt"></i> +216 53 631 750</li>
                        <li><i class="fas fa-map-marker-alt"></i> Tunis, Tunisia</li>
                    </ul>
                </div>

                <!-- Column 4: Social & Newsletter -->
                <div class="footer-column">
                    <h4>Stay Connected</h4>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                    <p>Subscribe to our newsletter for updates.</p>
                    <form class="footer-newsletter" style="display: flex;">
                        <input type="email" placeholder="Your Email">
                        <button type="submit"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>

            <!-- Copyright -->
            <div class="footer-copyright">
                <p>&copy; 2025 GetRider. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
            </div>
        </div>
    </footer>

  </div>
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/uikit.min.js"></script>
  <script src="assets/js/uikit-icons.min.js"></script>
  <script src="assets/js/datepicker.min.js"></script>
  <script src="assets/js/i18n/datepicker.en.js"></script>
  <script src="assets/js/main.js"></script>
</body>

</html>