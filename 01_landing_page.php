<?php 
session_start();
include 'assets/php/utilisateur/connection.php';

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Log errors to a file
ini_set('log_errors', 1);
ini_set('error_log', '../error_log.txt');

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST["email"]);
  $pass = trim($_POST["pass"]);

  try {
    $db = config::getConnexion();
    $query = $db->prepare("SELECT id_utilisateur, prenom, nom, email, mot_de_passe, telephone, type_utilisateur, profile_image FROM utilisateur WHERE email = :email");
    $query->execute(['email' => $email]);
    $user = $query->fetch();

    if ($user) {
      if ($user["mot_de_passe"] === $pass) {
        $_SESSION['user'] = [
          'id_utilisateur' => $user['id_utilisateur'],
          'prenom' => $user['prenom'],
          'nom' => $user['nom'],
          'email' => $user['email'],
          'telephone' => $user['telephone'],
          'type_utilisateur' => $user['type_utilisateur'],
          'profile_image' => $user['profile_image'] ?? 'assets/img/profile/default.jpg'
        ];

        error_log("User logged in: " . $email . ", Avatar: " . $_SESSION['user']['profile_image']);

        header("Location: profile.php");
        exit;
      } else {
        $erreur = "Incorrect password";
        error_log("Login failed for $email: Incorrect password");
      }
    } else {
      $erreur = "Email not found";
      error_log("Login failed: Email not found - $email");
    }
  } catch (Exception $e) {
    $erreur = "Error: " . $e->getMessage();
    error_log("Login error: " . $e->getMessage());
  }
}

if (!empty($erreur)) {
  echo "<p style='color: red; font-weight: bold;'>$erreur</p>";
}
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
  <meta charset="utf-8">
  <title>Home page</title>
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


    .custom-dropdown {
      background: #ffffff;
      color: #000000;
      border: 1px solid #dcdcdc;
      border-radius: 8px;
      min-width: 160px;
      padding: 10px 0;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .custom-dropdown a {
      color: #000 !important;
      font-weight: 500;
      padding: 10px 20px;
      display: block;
      transition: all 0.2s ease;
    }

    .custom-dropdown a.logout-link:hover {
      color: red !important;
      background-color: #fef2f2;
    }
    .page-header__user .uk-button-default {
      background: #fff;
      color: #000;
      border: 1px solid #ccc;
      font-weight: 500;
      border-radius: 6px;
    }
    .modal-footer {
      padding: 20px;
      border-top: 1px solid var(--light-gray);
      display: flex;
      justify-content: flex-end;
      gap: 10px;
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

        @media (max-width: 767px) {
            .page-header {
                padding: 15px;
            }
            .page-header__nav {
                display: none;
            }
            
            .trajets-table {
                display: block;
                overflow-x: auto;
            }
            
            .container {
                padding: 15px;
            }
            
            h1 {
                font-size: 28px;
            }
            
            .modal-content {
                width: 95%;
                margin: 10% auto;
            }
            
            #map {
                height: 300px;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
            }
        }
  </style>
</head>

<body class="page-home">
    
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
            <div class="page-header__phone"><a class="uk-button uk-button-danger" href="tel:21629052284"> <img src="assets/img/call.svg" alt="call" data-uk-svg><span>+216 29 052 222</span></a></div>






           <!--- <div class="page-header-sign"><a class="uk-button uk-button-danger" href="sign.php"><span>sign in/sign up</span></a></div>-->

               <!-- User Profile or Sign In -->
            <?php if ((isset($_SESSION['user']['prenom']) && isset($_SESSION['user']['nom']))): ?>
              <div class="page-header__user uk-inline">
                <button class="uk-button uk-button-default" type="button">
                  <img class="user-avatar" src="<?php echo htmlspecialchars($_SESSION['user']['profile_image'] ?? 'assets/img/profile/default.jpg'); ?>" alt="User Avatar">
                  <span class="user-name"><?php echo htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']); ?></span>
                </button>
                <div class="uk-dropdown custom-dropdown" uk-dropdown="mode: click; pos: bottom-left">
                  <ul class="uk-nav uk-dropdown-nav">
                    <li>
                      <?php 
                      if (!empty($erreur)) {
                        echo "<div class='error-msg'>$erreur</div>";
                      }
                      if (isset($_SESSION['user']['type_utilisateur']) && $_SESSION['user']['type_utilisateur'] === 'admin') {
                        echo '<div class="dashboard-link"><a href="dashboard/Dashboard.php" class="btn">Go to Dashboard</a></div>';
                      }
                      ?>
                    </li>
                    <li><a href="settings_dashboard.php">Settings</a></li>
                    <li><a href="sign-out.php" class="logout-link">Logout</a></li>
                  </ul>
                </div>
              </div>
            <?php else: ?>
              <div class="page-header-sign">
                <a class="uk-button uk-button-default" href="sign.php">
                  <span>Sign In / Sign Up</span>
                </a>
              </div>
            <?php endif; ?>











            <div class="page-header__btn"> <a class="uk-button uk-button-danger" href="#offcanvas" data-uk-toggle data-uk-icon="menu"></a></div>
          </div>
        </div>
      </div>
    </header>
    <main class="page-main">
      <div class="section-banner">
        <div class="section-banner__bg">
          <div class="uk-cover-container"><img src="assets/img/img-banner.jpg" alt="img-banner" data-uk-cover><canvas></canvas></div>
        </div>
        <div class="section-banner__content uk-text-center">
          <div class="uk-overlay uk-position-center-left uk-width-1-1">
            <div class="uk-container uk-width-1-1">
              <div class="section-banner__title"><span>Book for less today! Try GetRider</span>
                <h1 class="decor-top">Need to Travel? Get a lift<br> or Find a free seat</h1>
              </div>
              <div class="section-banner__btn"> <a class="uk-button uk-button-default" href="sign-up.php ">Get Started</a></div>
            </div>
          </div>
        </div>
      </div>
      <div class="section-popular-places">
        <div class="uk-container">
          <div class="popular-places">
            <div class="popular-places__head">
              <div class="popular-places__title">Where do you want a ride today?</div>
              <div class="popular-places__more"> <a href="02-search-3.php">More Popular Places </a></div>
            </div>
            <div class="popular-places__body">
              <div class="uk-grid uk-child-width-1-3@m" data-uk-grid>
                <div>
                  <div class="popular-places-item"><a class="popular-places-item__link" href="02-search-1.php"><span class="popular-places-item__title">London <small>to</small> Manchester</span><span class="popular-places-item__price">$5</span><span data-uk-icon="chevron-right"></span></a></div>
                </div>
                <div>
                  <div class="popular-places-item"><a class="popular-places-item__link" href="02-search-2.php"><span class="popular-places-item__title">Belarus <small>to</small> Russia</span><span class="popular-places-item__price">$10</span><span data-uk-icon="chevron-right"></span></a></div>
                </div>
                <div>
                  <div class="popular-places-item"><a class="popular-places-item__link" href="02-search-3.php"><span class="popular-places-item__title">Florida  <small>to</small>  Newyork</span><span class="popular-places-item__price">$8</span><span data-uk-icon="chevron-right"></span></a></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="section-steps">
        <div class="uk-section uk-container">
          <div class="section-title uk-text-center">
            <div class="uk-h2">How It Works</div>
          </div>
          <div class="section-content">
            <div data-uk-slider="finite: true">
              <div class="uk-position-relative" tabindex="-1">
                <ul class="uk-slider-items uk-grid uk-grid-large uk-child-width-1-1 uk-child-width-1-2@s uk-child-width-1-3@m">
                  <li>
                    <div class="step-item">
                      <div class="step-item__icon">
                        <div class="step-item__icon-box"> <img src="assets/img/step-1.png" alt="ico-step"></div>
                      </div>
                      <div class="step-item__title">Find Your Ride</div>
                      <div class="step-item__text">Eorem ipsum dolor sit amet elit edolore aliquaut enim nim veniam aliquip consequat</div>
                    </div>
                  </li>
                  <li>
                    <div class="step-item">
                      <div class="step-item__icon">
                        <div class="step-item__icon-box"> <img src="assets/img/step-2.png" alt="ico-step"></div>
                      </div>
                      <div class="step-item__title">Select & Book</div>
                      <div class="step-item__text">Eorem ipsum dolor sit amet elit edolore aliquaut enim nim veniam aliquip consequat</div>
                    </div>
                  </li>
                  <li>
                    <div class="step-item">
                      <div class="step-item__icon">
                        <div class="step-item__icon-box"> <img src="assets/img/step-3.png" alt="ico-step"></div>
                      </div>
                      <div class="step-item__title">Travel Together</div>
                      <div class="step-item__text">Eorem ipsum dolor sit amet elit edolore aliquaut enim nim veniam aliquip consequat</div>
                    </div>
                  </li>
                </ul>
              </div>
              <ul class="uk-slider-nav uk-dotnav uk-flex-center uk-margin-medium-top"></ul>
            </div>
          </div>
        </div>
      </div>
      <div class="section-best-drivers">
        <div class="uk-background-muted">
          <div class="uk-section uk-container">
            <div class="section-title uk-text-center">
              <div class="uk-h2">Our Best Drivers</div>
              <p>Eorem ipsum dolor sit amet consectetur adipisicing elit edolore magna<br> aliqua ut enim ad minim veniam quis aliquip consequat</p>
            </div>
            <div class="section-content">
              <div class="uk-grid uk-grid-medium uk-child-width-1-2@s uk-child-width-1-3@m" data-uk-grid>
                <div>
                  <div class="driver-card">
                    <div class="driver-card__media"><img src="assets/img/car-1.jpg" alt="car"></div>
                    <div class="driver-card__body">
                      <div class="driver-card__user"> <img src="assets/img/driver-1.png" alt="driver-pic"><span>Ben Strokes</span></div>
                      <div class="driver-card__info">
                        <div class="driver-card__date">Wed, 8 January<br> at 2:00 PM</div>
                        <div class="driver-card__price">For 1 Passenger <b>$19.50</b></div>
                      </div>
                      <div class="driver-card__services">
                        <ul>
                          <li><img src="assets/img/driver-service-1.png" alt="driver-service"><span>Max. 2 passengers in back seats</span></li>
                          <li><img src="assets/img/driver-service-2.png" alt="driver-service"><span>Pets are not allowed in the Car</span></li>
                          <li><img src="assets/img/driver-service-3.png" alt="driver-service"><span>Smoking is not allowed</span></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
                <div>
                  <div class="driver-card">
                    <div class="driver-card__media"><img src="assets/img/car-2.jpg" alt="car"></div>
                    <div class="driver-card__body">
                      <div class="driver-card__user"> <img src="assets/img/driver-2.png" alt="driver-pic"><span>Shane Michael</span></div>
                      <div class="driver-card__info">
                        <div class="driver-card__date">Wed, 8 January<br> at 2:00 PM</div>
                        <div class="driver-card__price">For 1 Passenger <b>$19.50</b></div>
                      </div>
                      <div class="driver-card__services">
                        <ul>
                          <li><img src="assets/img/driver-service-1.png" alt="driver-service"><span>Max. 2 passengers in back seats</span></li>
                          <li><img src="assets/img/driver-service-2.png" alt="driver-service"><span>Pets are not allowed in the Car</span></li>
                          <li><img src="assets/img/driver-service-3.png" alt="driver-service"><span>Smoking is not allowed</span></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
                <div>
                  <div class="driver-card">
                    <div class="driver-card__media"><img src="assets/img/car-3.jpg" alt="car"></div>
                    <div class="driver-card__body">
                      <div class="driver-card__user"> <img src="assets/img/driver-3.png" alt="driver-pic"><span>John Matthew</span></div>
                      <div class="driver-card__info">
                        <div class="driver-card__date">Wed, 8 January<br> at 2:00 PM</div>
                        <div class="driver-card__price">For 1 Passenger <b>$19.50</b></div>
                      </div>
                      <div class="driver-card__services">
                        <ul>
                          <li><img src="assets/img/driver-service-1.png" alt="driver-service"><span>Max. 2 passengers in back seats</span></li>
                          <li><img src="assets/img/driver-service-2.png" alt="driver-service"><span>Pets are not allowed in the Car</span></li>
                          <li><img src="assets/img/driver-service-3.png" alt="driver-service"><span>Smoking is not allowed</span></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
                <div>
                  <div class="driver-card">
                    <div class="driver-card__media"><img src="assets/img/car-4.jpg" alt="car"></div>
                    <div class="driver-card__body">
                      <div class="driver-card__user"> <img src="assets/img/driver-1.png" alt="driver-pic"><span>Ben Strokes</span></div>
                      <div class="driver-card__info">
                        <div class="driver-card__date">Wed, 8 January<br> at 2:00 PM</div>
                        <div class="driver-card__price">For 1 Passenger <b>$19.50</b></div>
                      </div>
                      <div class="driver-card__services">
                        <ul>
                          <li><img src="assets/img/driver-service-1.png" alt="driver-service"><span>Max. 2 passengers in back seats</span></li>
                          <li><img src="assets/img/driver-service-2.png" alt="driver-service"><span>Pets are not allowed in the Car</span></li>
                          <li><img src="assets/img/driver-service-3.png" alt="driver-service"><span>Smoking is not allowed</span></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
                <div>
                  <div class="driver-card">
                    <div class="driver-card__media"><img src="assets/img/car-5.jpg" alt="car"></div>
                    <div class="driver-card__body">
                      <div class="driver-card__user"> <img src="assets/img/driver-2.png" alt="driver-pic"><span>Shane Michael</span></div>
                      <div class="driver-card__info">
                        <div class="driver-card__date">Wed, 8 January<br> at 2:00 PM</div>
                        <div class="driver-card__price">For 1 Passenger <b>$19.50</b></div>
                      </div>
                      <div class="driver-card__services">
                        <ul>
                          <li><img src="assets/img/driver-service-1.png" alt="driver-service"><span>Max. 2 passengers in back seats</span></li>
                          <li><img src="assets/img/driver-service-2.png" alt="driver-service"><span>Pets are not allowed in the Car</span></li>
                          <li><img src="assets/img/driver-service-3.png" alt="driver-service"><span>Smoking is not allowed</span></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
                <div>
                  <div class="driver-card">
                    <div class="driver-card__media"><img src="assets/img/car-6.jpg" alt="car"></div>
                    <div class="driver-card__body">
                      <div class="driver-card__user"> <img src="assets/img/driver-3.png" alt="driver-pic"><span>John Matthew</span></div>
                      <div class="driver-card__info">
                        <div class="driver-card__date">Wed, 8 January<br> at 2:00 PM</div>
                        <div class="driver-card__price">For 1 Passenger <b>$19.50</b></div>
                      </div>
                      <div class="driver-card__services">
                        <ul>
                          <li><img src="assets/img/driver-service-1.png" alt="driver-service"><span>Max. 2 passengers in back seats</span></li>
                          <li><img src="assets/img/driver-service-2.png" alt="driver-service"><span>Pets are not allowed in the Car</span></li>
                          <li><img src="assets/img/driver-service-3.png" alt="driver-service"><span>Smoking is not allowed</span></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="section-about">
        <div class="section-about__img"><img src="assets/img/img-car.png" alt=""></div>
        <div class="uk-section uk-container">
          <div class="uk-grid uk-child-width-1-2@m" data-uk-grid>
            <div>
              <div class="section-title">
                <div class="uk-h2">About GetRider</div>
              </div>
              <div class="section-content">
                <ul class="about-list">
                  <li>
                    <div class="about-list-item">
                      <div class="about-list-item__icon"><img src="assets/img/about-1.svg" alt="ico-about" data-uk-svg></div>
                      <div class="about-list-item__desc">
                        <div class="about-list-item__title">Millions Of Journeys</div>
                        <div class="about-list-item__desc">Incididunt ut laboret dolore magna aliqua laboris nisialiquip ex lorem ipsum dolor eiusmod tempory incididunt sed ipsum loea ...</div>
                      </div>
                    </div>
                  </li>
                  <li>
                    <div class="about-list-item">
                      <div class="about-list-item__icon"><img src="assets/img/about-2.svg" alt="ico-about" data-uk-svg></div>
                      <div class="about-list-item__desc">
                        <div class="about-list-item__title">Largest Car Rider Service</div>
                        <div class="about-list-item__desc">Incididunt ut laboret dolore magna aliqua laboris nisialiquip ex lorem ipsum dolor eiusmod tempory incididunt sed ipsum loea ...</div>
                      </div>
                    </div>
                  </li>
                  <li>
                    <div class="about-list-item">
                      <div class="about-list-item__icon"><img src="assets/img/about-3.svg" alt="ico-about" data-uk-svg></div>
                      <div class="about-list-item__desc">
                        <div class="about-list-item__title">Simple & Smart Riding</div>
                        <div class="about-list-item__desc">Incididunt ut laboret dolore magna aliqua laboris nisialiquip ex lorem ipsum dolor eiusmod tempory incididunt sed ipsum loea ...</div>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
            <div class="uk-visible@m"></div>
          </div>
        </div>
      </div>
      <div class="section-location">
        <div class="uk-section uk-container">
          <div class="location">
            <div class="uk-grid uk-grid-small uk-child-width-1-2@m" data-uk-grid>
              <div>
                <div class="location__title">We Have Now <b>2000</b> Locations</div>
                <div class="location__text">Labore dolore magna aliqua ipsum veniam quis nostrud exercitation voluptate eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat. Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed eiusmod.</div>
                <div class="uk-grid uk-child-width-1-2" data-uk-grid>
                  <div>
                    <div class="location-contact-item">
                      <div class="location-contact-item__icon"><i class="fas fa-phone-alt"></i></div>
                      <div class="location-contact-item__desc">
                        <div class="location-contact-item__title">For Booking Rides</div>
                        <div class="location-contact-item__phone"><a href="tel:5804037961">(580) 403 7961</a></div>
                        <div class="location-contact-item__time">We are available 24/7</div>
                      </div>
                    </div>
                  </div>
                  <div>
                    <div class="location-contact-item">
                      <div class="location-contact-item__icon"><i class="fas fa-phone-alt"></i></div>
                      <div class="location-contact-item__desc">
                        <div class="location-contact-item__title">Got any questions?</div>
                        <div class="location-contact-item__phone"><a href="tel:4315292093">(431) 529 2093</a></div>
                        <div class="location-contact-item__time">We are available 24/7</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div>
                <div class="location__map"><img class="location__img" src="assets/img/img-location-map.png" alt="img-location-map">
                  <ul class="location__numbers">
                    <li><span>1470</span><span>Rental Cars Fleet</span></li>
                    <li><span>265</span><span>5 Star Reviews</span></li>
                    <li><span>308</span><span>Rental Awards</span></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="section-reviews">
        <div class="uk-section uk-container">
          <div class="section-title uk-text-center">
            <div class="uk-h2">Customer Reviews</div>
          </div>
          <div class="section-content">
            <div class="reviews-slider">
              <div data-uk-slideshow="max-height: 270; min-height: 250; animation: scale">
                <div class="reviews-slider__users">
                  <ul>
                    <li class="uk-animation-scale-up" data-uk-slideshow-item="0"><img class="uk-width-1-1" src="assets/img/img-reviews.jpg" alt="img-reviews"></li>
                    <li class="uk-animation-scale-up" data-uk-slideshow-item="1"><img class="uk-width-1-1" src="assets/img/img-reviews.jpg" alt="img-reviews"></li>
                    <li class="uk-animation-scale-up" data-uk-slideshow-item="2"><img class="uk-width-1-1" src="assets/img/img-reviews.jpg" alt="img-reviews"></li>
                  </ul>
                </div>
                <div class="reviews-slider__content">
                  <div class="reviews-slider__box">
                    <ul class="uk-slideshow-items">
                      <li>
                        <div class="reviews-slider-item">
                          <div class="reviews-slider-item__text">Norem ipsum dolor sit amet consectetur adipisicing elit quis nostrud exercita duis irure dolor rehenderit incidiun labore et dolore magna aliqua exercitation.</div>
                          <div class="reviews-slider-item__user">Donald James</div>
                        </div>
                      </li>
                      <li>
                        <div class="reviews-slider-item">
                          <div class="reviews-slider-item__text">Norem ipsum dolor sit amet consectetur adipisicing elit quis nostrud exercita duis irure dolor rehenderit incidiun labore et dolore magna aliqua exercitation.</div>
                          <div class="reviews-slider-item__user">Donald James</div>
                        </div>
                      </li>
                      <li>
                        <div class="reviews-slider-item">
                          <div class="reviews-slider-item__text">Norem ipsum dolor sit amet consectetur adipisicing elit quis nostrud exercita duis irure dolor rehenderit incidiun labore et dolore magna aliqua exercitation.</div>
                          <div class="reviews-slider-item__user">Donald James</div>
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="reviews-slider__dots">
                  <ul class="uk-slideshow-nav uk-dotnav uk-flex uk-flex-center"></ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="section-blog">
        <div class="uk-background-muted">
          <div class="uk-section uk-container">
            <div class="section-title uk-text-center">
              <div class="uk-h2">Latest From Blog</div>
              <p>Eorem ipsum dolor sit amet consectetur adipisicing elit edolore magna<br> aliqua ut enim ad minim veniam quis aliquip consequat</p>
            </div>
            <div class="section-content">
              <div data-uk-slider>
                <div class="uk-position-relative" tabindex="-1">
                  <ul class="uk-slider-items uk-grid uk-child-width-1-1 uk-child-width-1-2@s uk-child-width-1-3@m">
                    <li>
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
                            <div class="blog-card__more"><a class="uk-button uk-button-default" href="05_blog-post.php">Read more</a></div>
                          </div>
                        </div>
                      </div>
                    </li>
                    <li>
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
                            <div class="blog-card__more"><a class="uk-button uk-button-default" href="05_blog-post.php">Read more</a></div>
                          </div>
                        </div>
                      </div>
                    </li>
                    <li>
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
                            <div class="blog-card__more"><a class="uk-button uk-button-default" href="05_blog-post.php">Read more</a></div>
                          </div>
                        </div>
                      </div>
                    </li>
                      <li>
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
                            <div class="blog-card__more"><a class="uk-button uk-button-default" href="05_blog-post.php">Read more</a></div>
                          </div>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>
                <ul class="uk-slider-nav uk-dotnav uk-flex-center uk-margin-top"></ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="section-download">
        <div class="uk-section uk-container">
          <div class="download-box">
            <div class="download-box__img"><img src="assets/img/img-download.png" alt="img-download"></div>
            <div class="download-box__inner">
              <div class="download-box__title">Download Our App</div>
              <div class="download-box__text">Are you driving today and have a free seat to offer in<br> your car or you traveling and need a lift to destination,<br> <b>Let’s GetRider</b>.</div>
              <div class="download-box__btn"><a href="#!"><img src="assets/img/google.png" alt="google"></a><a href="#!"><img src="assets/img/apple.png" alt="apple"></a></div>
            </div>
          </div>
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
                        <li><a href="mes_trajets.php">Find a Ride</a></li>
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