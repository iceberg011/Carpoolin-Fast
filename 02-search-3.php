<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Résultats de recherche</title>
  <meta content="Your Name" name="author">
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
    .price-with-promo {
      color: #1e87f0;
      font-weight: bold;
    }
    .original-price {
      text-decoration: line-through;
      color: #999;
    }
    .promo-badge {
      background-color: #f0506e;
      color: white;
      padding: 3px 8px;
      border-radius: 10px;
      font-size: 12px;
      margin-left: 10px;
    }
  </style>
</head>

<body class="page-search page-search--result">
    
  <!-- Loader -->
  <div id="page-preloader"><span class="spinner border-t_second_b border-t_prim_a"></span></div>
    
  <div class="page-wrapper">
    <header class="page-header page-header--search">
      <div class="uk-container uk-container-expand">
        <div class="page-header__inner">
          <div class="page-header__logo">
            <div class="logo"><a class="logo__link" href="index.html"><img class="logo__img" src="assets/img/logo.png" alt="GetRider"></a></div>
          </div>
          <div class="page-header__menu">
            <nav class="page-nav" data-uk-navbar="">
              <ul class="uk-navbar-nav">
                <li><a href="02-search-1.html"> <img src="assets/img/search.svg" data-uk-svg>Rechercher</a></li>
                <li><a href="07_typography.html"> <img src="assets/img/car.svg" data-uk-svg>Proposer</a></li>
                <li><a href="promotion-user.php"> <img src="assets/img/gift.svg" data-uk-svg>Promotions</a></li>
                <li><a href="partenaires_front.php"> <img src="assets/img/partners.svg" data-uk-svg>Partenaires</a></li>
              </ul>
            </nav>
          </div>
          <div class="page-header__phone">
            <a class="uk-button uk-button-danger" href="tel:3457008800"> <img src="assets/img/call.svg" alt="call" data-uk-svg><span>+345 700 8800</span></a>
          </div>
          <div class="page-header__btn"> 
            <a class="uk-button uk-button-danger" href="#offcanvas" data-uk-toggle data-uk-icon="menu"></a>
          </div>
        </div>
      </div>
    </header>
    
    <main class="page-main">
      <div class="main-search-grid uk-grid uk-child-width-1-2@xl uk-grid-match uk-grid-collapse" data-uk-grid>
        <div>
          <div class="main-search-section main-search-section--left">
            <div class="search-box">
              <div class="search-box__title">Où voulez-vous aller ?</div>
              <form action="#">
                <div class="search-form">
                  <div class="uk-grid uk-child-width-1-2@s uk-grid-collapse" data-uk-grid>
                    <div>
                      <div class="uk-inline uk-width-1-1">
                        <button class="uk-button uk-button-default" type="button">
                          <span><b>Lieu de départ</b> (Ville, Aéroport, etc.)</span>
                          <i class="fas fa-map-marker-alt"></i>
                        </button>
                        <div data-uk-drop="mode: click">
                          <div class="uk-card uk-card-body uk-card-default">
                            <div class="search-list-head"> 
                              <span>Ville, aéroport, adresse, hôtel</span>
                              <a href="#!"> <span>Ouvrir la carte </span><i class="fas fa-map-marker-alt"></i></a>
                            </div>
                            <ul class="search-list uk-list uk-list-divider">
                              <li><a href="#!"><img src="assets/img/ico-search-1.png" alt="icon"><span>Position actuelle</span></a></li>
                              <li><a href="#!"><img src="assets/img/ico-search-2.png" alt="icon"><span>Aéroport de Paris, FR</span></a></li>
                              <li><a href="#!"><img src="assets/img/ico-search-3.png" alt="icon"><span>Hôtel Sheraton, Paris</span></a></li>
                              <li><a href="#!"><img src="assets/img/ico-search-4.png" alt="icon"><span>Gare de Lyon, FR</span></a></li>
                              <li><a href="#!"><img src="assets/img/ico-search-5.png" alt="icon"><span>Lyon, FR</span></a></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div>
                      <input class="uk-input input-data js-data" type="text" placeholder="Date / Heure">
                    </div>
                    <div>
                      <div class="uk-inline uk-width-1-1">
                        <button class="uk-button uk-button-default" type="button">
                          <span><b>Lieu d'arrivée</b> (Votre destination)</span>
                          <i class="fas fa-map-marker-alt"></i>
                        </button>
                        <div data-uk-drop="mode: click">
                          <div class="uk-card uk-card-body uk-card-default">
                            <div class="search-list-head"> 
                              <span>Ville, aéroport, adresse, hôtel</span>
                              <a href="#!"> <span>Ouvrir la carte </span><i class="fas fa-map-marker-alt"></i></a>
                            </div>
                            <ul class="search-list uk-list uk-list-divider">
                              <li><a href="#!"><img src="assets/img/ico-search-1.png" alt="icon"><span>Position actuelle</span></a></li>
                              <li><a href="#!"><img src="assets/img/ico-search-2.png" alt="icon"><span>Aéroport de Paris, FR</span></a></li>
                              <li><a href="#!"><img src="assets/img/ico-search-3.png" alt="icon"><span>Hôtel Sheraton, Paris</span></a></li>
                              <li><a href="#!"><img src="assets/img/ico-search-4.png" alt="icon"><span>Gare de Lyon, FR</span></a></li>
                              <li><a href="#!"><img src="assets/img/ico-search-5.png" alt="icon"><span>Lyon, FR</span></a></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div> 
                      <input class="input-user uk-input" type="text" placeholder="Nombre de passager(s)">
                    </div>
                  </div>
                </div>
                <div class="search-form-btn"> 
                  <button class="uk-button uk-button-danger" type="submit">
                    <span class="uk-margin-small-right" data-uk-icon="search"></span>
                    <span>RECHERCHER</span>
                  </button>
                </div>
              </form>
            </div>
            <footer class="page-footer page-footer--search">
              <div class="page-footer__inner">
                <div class="page-footer__social">
                  <ul class="social">
                    <li><a href="#!"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="#!"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="#!"><i class="fab fa-instagram"></i></a></li>
                    <li><a href="#!"><i class="fab fa-youtube"></i></a></li>
                    <li><a href="#!"><i class="fas fa-rss"></i></a></li>
                  </ul>
                </div>
                <div class="page-footer__copy"> 
                  <span>© 2025 Tous droits réservés.</span>
                </div>
              </div>
            </footer>
          </div>
        </div>
        <div class="uk-background-muted">
          <div class="main-search-section">
            <div class="search-result">
              <div class="search-result__info"> 
                <span data-uk-icon="search"></span>
                <span>Paris → Lyon<br>Demain, 14:00 - 1 Passager</span>
              </div>
              <div class="search-result__col">
                <img src="assets/img/ico-car.png" alt="icon">
                <span>3 trajets disponibles.</span>
              </div>
              <div class="search-result__list">
                <!-- Voiture 1 avec promotion -->
                <div class="search-result-item">
                  <div class="search-result-item__car">
                    <img src="assets/img/search-car-1.png" alt="Tesla Model 3">
                  </div>
                  <div class="search-result-item__info">
                    <div class="user-box">
                      <div class="user-box__avatar">
                        <img src="assets/img/driver-1.png" alt="Jean D.">
                      </div>
                      <div class="user-box__info">
                        <div class="user-box__name">Jean D.</div>
                        <div class="user-box__rating">
                          <i class="fas fa-star"></i><b>4.9</b> <span>(45 avis)</span>
                        </div>
                      </div>
                    </div>
                    <ul class="list-info">
                      <li><img src="assets/img/driver-service-1.png" alt="Passagers"><span>2 passagers max</span></li>
                      <li><img src="assets/img/driver-service-2.png" alt="Animaux"><span>Animaux acceptés</span></li>
                      <li><img src="assets/img/driver-service-3.png" alt="Fumeur"><span>Non-fumeur</span></li>
                    </ul>
                  </div>
                  <div class="search-result-item__price">
                    <div class="price-box">
                      <div class="price-box__time">14:00</div>
                      <div class="price-box__price">
                        <div class="price-with-promo">45€ <span class="promo-badge">-10%</span></div>
                        <div class="original-price">50€</div>
                        <div class="col-user">Par passager</div>
                        <button class="uk-button uk-button-danger" onclick="applyPromotion(1, 10)">Réserver </button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Voiture 2 sans promotion -->
                <div class="search-result-item">
                  <div class="search-result-item__car">
                    <img src="assets/img/search-car-2.png" alt="Peugeot 308">
                  </div>
                  <div class="search-result-item__info">
                    <div class="user-box">
                      <div class="user-box__avatar">
                        <img src="assets/img/driver-2.png" alt="Marie L.">
                      </div>
                      <div class="user-box__info">
                        <div class="user-box__name">Marie L.</div>
                        <div class="user-box__rating">
                          <i class="fas fa-star"></i><b>4.7</b> <span>(32 avis)</span>
                        </div>
                      </div>
                    </div>
                    <ul class="list-info">
                      <li><img src="assets/img/driver-service-1.png" alt="Passagers"><span>3 passagers max</span></li>
                      <li><img src="assets/img/driver-service-2.png" alt="Animaux"><span>Animaux refusés</span></li>
                      <li><img src="assets/img/driver-service-3.png" alt="Fumeur"><span>Fumeur</span></li>
                    </ul>
                  </div>
                  <div class="search-result-item__price">
                    <div class="price-box">
                      <div class="price-box__time">14:30</div>
                      <div class="price-box__price">
                        <div class="current-price">35€</div>
                        <div class="col-user">Par passager</div>
                        <button class="uk-button uk-button-danger">Réserver</button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Voiture 3 avec promotion -->
                <div class="search-result-item">
                  <div class="search-result-item__car">
                    <img src="assets/img/search-car-3.png" alt="Mercedes Classe A">
                  </div>
                  <div class="search-result-item__info">
                    <div class="user-box">
                      <div class="user-box__avatar">
                        <img src="assets/img/driver-3.png" alt="Pierre M.">
                      </div>
                      <div class="user-box__info">
                        <div class="user-box__name">Pierre M.</div>
                        <div class="user-box__rating">
                          <i class="fas fa-star"></i><b>4.8</b> <span>(28 avis)</span>
                        </div>
                      </div>
                    </div>
                    <ul class="list-info">
                      <li><img src="assets/img/driver-service-1.png" alt="Passagers"><span>2 passagers max</span></li>
                      <li><img src="assets/img/driver-service-2.png" alt="Animaux"><span>Animaux acceptés</span></li>
                      <li><img src="assets/img/driver-service-3.png" alt="Fumeur"><span>Non-fumeur</span></li>
                    </ul>
                  </div>
                  <div class="search-result-item__price">
                    <div class="price-box">
                      <div class="price-box__time">15:00</div>
                      <div class="price-box__price">
                        <div class="price-with-promo">55€ <span class="promo-badge">-15%</span></div>
                        <div class="original-price">65€</div>
                        <div class="col-user">Par passager</div>
                        <button class="uk-button uk-button-danger" onclick="applyPromotion(3, 15)">Réserver avec promo</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Offcanvas Menu -->
      <div id="offcanvas" data-uk-offcanvas="overlay: true">
        <div class="uk-offcanvas-bar uk-flex uk-flex-column uk-flex-between">
          <button class="uk-offcanvas-close" type="button" data-uk-close=""></button>
          <div class="uk-margin">
            <div class="uk-margin-bottom">
              <div class="logo"><a class="logo__link" href="/"><img class="logo__img" src="assets/img/logo-white.png" alt="GetRider"></a></div>
            </div>
            <div class="uk-margin">
              <ul class="uk-nav uk-nav-default uk-nav-parent-icon" data-uk-nav>
                <li><a href="02-search-1.html"> <img src="assets/img/search.svg" data-uk-svg alt="search">Rechercher</a></li>
                <li><a href="07_typography.html"> <img src="assets/img/car.svg" data-uk-svg alt="car">Proposer</a></li>
                <li><a href="promotion-user.php"> <img src="assets/img/gift.svg" data-uk-svg alt="gift">Promotions</a></li>
                <li><a href="partenaires_front.php"> <img src="assets/img/partners.svg" data-uk-svg alt="partners">Partenaires</a></li>
              </ul>
            </div>
          </div>
          <div class="uk-margin">
            <a class="uk-button uk-button-danger uk-width-1-1" href="tel:3457008800"> 
              <img src="assets/img/call.svg" alt="call" data-uk-svg><span>+345 700 8800</span>
            </a>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- Modal pour l'application de promotion -->
  <div id="promo-modal" uk-modal>
    <div class="uk-modal-dialog uk-modal-body">
      <button class="uk-modal-close-default" type="button" uk-close></button>
      <h2 class="uk-modal-title">Appliquer une promotion</h2>
      <div id="promo-modal-content">
        <!-- Contenu dynamique -->
      </div>
      <p class="uk-text-right">
        <button class="uk-button uk-button-default uk-modal-close" type="button">Annuler</button>
        <button class="uk-button uk-button-primary" id="confirm-promo" type="button">Confirmer</button>
      </p>
    </div>
  </div>

  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/uikit.min.js"></script>
  <script src="assets/js/uikit-icons.min.js"></script>
  <script src="assets/js/datepicker.min.js"></script>
  <script src="assets/js/i18n/datepicker.fr.js"></script>
  <script src="assets/js/main.js"></script>
  <script>
    function applyPromotion(trajetId, discountPercent) {
      const originalPrice = trajetId === 1 ? 50 : 65;
      const discountedPrice = originalPrice * (1 - discountPercent/100);
      
      document.getElementById('promo-modal-content').innerHTML = `
        <p>Vous allez appliquer une réduction de ${discountPercent}% sur ce trajet.</p>
        <p>Prix original: <span class="original-price">${originalPrice}€</span></p>
        <p>Nouveau prix: <span class="price-with-promo">${discountedPrice.toFixed(2)}€</span></p>
        <div class="uk-alert-primary" uk-alert>
          <p>Cette promotion sera déduite de votre solde de points.</p>
        </div>
      `;
      
      document.getElementById('confirm-promo').onclick = function() {
        UIkit.modal.confirm('Confirmez-vous l\'application de cette promotion?').then(function() {
          window.location.href = `paiment-offre.php?trajet=${trajetId}&promo=${discountPercent}`;
        });
      };
      
      UIkit.modal('#promo-modal').show();
    }
  </script>
</body>
</html>