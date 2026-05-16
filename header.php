<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/png" sizes="96x96" href="assets/1234.png" />
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="assets/css/styles.css" />
  <link rel="stylesheet" type="text/css" href="assets/css/slick.css" />
  <link rel="stylesheet" type="text/css" href="assets/css/slick-theme.css" />
  <title>kaizenfx</title>

  <style>
    /* ===== Sign In / Sign Up Buttons ===== */
    .head-extra-btn {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .new-menu {
      width: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 12px;
      flex-wrap: nowrap;
    }

    .btn-auth {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      border: 1px solid #ccc;
      border-radius: 25px;
      padding: 7px 14px;
      font-weight: 600;
      font-size: 15px;
      color: #1f1c1c;
      text-decoration: none;
      transition: 0.3s ease;
      white-space: nowrap;
      background-color: #fff;
    }

    .btn-auth:hover {
      background-color: orangered;
      color: #fff;
    }

    .btn-auth svg {
      vertical-align: middle;
    }

    /* ===========================
       MOBILE VIEW FIX FOR SCROLL
       =========================== */
    @media (max-width: 767px) {
      .navbar-collapse {
        max-height: 70vh; /* Limit dropdown height */
        overflow-y: auto; /* Allow vertical scrolling */
        background-color:#394d86
        padding-bottom: 10px;
      }

      .navbar-nav .nav-item .dropdown-menu {
        position: static !important;
        float: none;
        background-color: #f9f9f9;
        margin-top: 0;
        border: none;
        box-shadow: none;
      }

      .navbar-nav .nav-link {
        padding: 10px 15px;
        text-align: center;
        font-size: 16px;
      }

      .head-extra-btn {
        margin-top: 15px;
        flex-direction: column;
        gap: 10px;
      }

      .btn-auth {
        width: 80%;
        justify-content: center;
        font-size: 14px;
        padding: 10px 12px;
        border: 1px solid #999;
        margin-left: 100px;
      }

      .btn-auth:hover {
        background-color: orangered;
        color: #fff;
      }
    }

    /* Optional: prevent background scroll when mobile menu open */
    body.menu-open {
      overflow: hidden;
    }
  </style>
</head>

<body class="home">
  <!-- Header Start -->
  <header>
    <div class="header" id="myHeader">
      <!-- TradingView Widget BEGIN -->
      <div class="tradingview-widget-container">
        <div class="tradingview-widget-container__widget"></div>
        <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
          {
            "symbols": [
              { "description": "", "proName": "OANDA:EURUSD" },
              { "description": "", "proName": "OANDA:GBPUSD" },
              { "description": "", "proName": "OANDA:AUDUSD" },
              { "description": "", "proName": "OANDA:XAUUSD" },
              { "description": "", "proName": "COINBASE:ETHUSD" },
              { "description": "", "proName": "COINBASE:BTCUSD" }
            ],
            "showSymbolLogo": true,
            "colorTheme": "dark",
            "isTransparent": false,
            "displayMode": "regular",
            "locale": "en"
          }
        </script>
      </div>
      <!-- TradingView Widget END -->

      <div class="main-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <div class="container">
            <a class="navbar-brand" href="index.php" style="margin-top: 26px;">
<img src="assets/logo.jpeg" style="height: 120px;
    width: 220px;
    object-fit: contain;
    margin-top: -35px;">
            </a>
            <button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbarNav"
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <i class="fa fa-bars" aria-hidden="true"></i>
            </button>
<style>.nav-link {
  text-decoration: none !important; /* underline remove karega */
  border-bottom: none !important;   /* agar border se line aa rahi ho */
}

</style>

            <div class="navbar-collapse collapse" id="navbarNav">
              <ul class="navbar-nav ml-auto">
              <ul class="navbar-nav">
<ul class="navbar-nav">
 
  <li class="nav-item">
    <a class="nav-link" href="index.php">Home</a>
  </li>
</ul>

<style>
.navbar-nav .nav-item .nav-link {
  color:#ffffff !important;
  text-decoration: none !important;
  border: none !important;
  transition: color 0.3s ease;
}

.navbar-nav .nav-item .nav-link:hover {
  color: orange !important;
}

.navbar-nav .nav-item .nav-link.active {
  color: #000 !important;
}

.navbar-nav .nav-item .nav-link::after {
  display: none !important;
}
</style>

                <li class="nav-item"><a class="nav-link" href="trading.php">TRADING</a></li>
                <li class="nav-item"><a class="nav-link" href="platforms.php">PLATFORMS</a></li>
                <li class="nav-item"><a class="nav-link" href="pamm.php">PAMM</a></li>

                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown1" role="button" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">COPY TRADING</a>
                  <div class="dropdown-menu" aria-labelledby="navbarDropdown1">
                    <a class="dropdown-item" href="copy-trading-copier.php" style="background-color: #2a3d77;
    color: white;
}">Copier</a>
                    <a class="dropdown-item" href="master-account.php" style="background-color: #2a3d77;
    color: white;
}">Master Account</a>
                  </div>
                </li>

                <li class="nav-item"><a class="nav-link" href="ib.php">IB</a></li>

                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">Promotions</a>
                  <div class="dropdown-menu" aria-labelledby="navbarDropdown2">
                    <a class="dropdown-item" href="deposit-bonus.php" style="background-color: #2a3d77;color: white;">Deposit Bonus</a>
                    <a class="dropdown-item" href="monthly-reward.php" style="background-color: #2a3d77;color: white;">Monthly Reward</a>
                    <a class="dropdown-item" href="promotions-champion.php" style="background-color: #2a3d77;color: white;">Champion</a>
                  </div>
                </li>

                <li class="nav-item"><a class="nav-link" href="contact-us.php">CONTACTUS</a></li>
              </ul>

              <!-- Sign In / Sign Up Buttons -->
<!-- ====== Sign In / Sign Up Buttons ====== -->
<div class="auth-buttons">
  <!-- Sign In -->
  <a href="https://access.kaizenfx.in/login" class="btn-auth" style="color: #e42c2c;">
    Sign In
    <svg xmlns="http://www.w3.org/2000/svg" width="9.893" height="13.616" viewBox="0 0 9.893 13.616">
      <path fill="#1f1c1c"
        d="M12.984,13.361a.851.851,0,0,0,1.572.451l2.287-2.287a.851.851,0,1,0-1.2-1.2l-.954.954V4.851a.851.851,0,1,0-1.7,0v8.468q0,.012,0,.023Z"
        transform="translate(-7.2 -4)" />
      <path fill="#1f1c1c"
        d="M10.3,8.851A.851.851,0,0,0,8.724,8.4L6.437,10.687a.851.851,0,1,0,1.2,1.2l.954-.954v6.425a.851.851,0,0,0,1.7,0V8.893q0-.012,0-.023Z"
        transform="translate(-6.188 -4.596)" />
    </svg>
  </a>

  <!-- Sign Up -->
  <a href="https://access.kaizenfx.in/register" class="btn-auth" style="color: green;">
    Sign Up
    <svg xmlns="http://www.w3.org/2000/svg" width="9.893" height="13.616" viewBox="0 0 9.893 13.616">
      <path fill="#1f1c1c"
        d="M12.984,13.361a.851.851,0,0,0,1.572.451l2.287-2.287a.851.851,0,1,0-1.2-1.2l-.954.954V4.851a.851.851,0,1,0-1.7,0v8.468q0,.012,0,.023Z"
        transform="translate(-7.2 -4)" />
      <path fill="#1f1c1c"
        d="M10.3,8.851A.851.851,0,0,0,8.724,8.4L6.437,10.687a.851.851,0,1,0,1.2,1.2l.954-.954v6.425a.851.851,0,0,0,1.7,0V8.893q0-.012,0-.023Z"
        transform="translate(-6.188 -4.596)" />
    </svg>
  </a>
</div>

<style>
  /* Common Style */
  .auth-buttons {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
  }

  .btn-auth {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: 1px solid #ccc;
    border-radius: 25px;
    padding: 7px 14px;
    font-weight: 600;
    font-size: 15px;
    text-decoration: none;
    transition: 0.3s ease;
    background-color: #fff;
  }

  .btn-auth:hover {
    background-color: orangered;
    color: #fff !important;
  }

  /* ----------- MOBILE VIEW ----------- */
  @media (max-width: 767px) {
    .auth-buttons {
      flex-direction: column;
      align-items: flex-start;
      padding-left: 20px;
      margin-right: 107px;
      gap: 4px;
      margin-top: 5px;
    }

    .btn-auth {
      width: 50%;
      justify-content: flex-start;
      font-size: 14px;
      padding: 10px 12px;
      border: 1px solid #999;
    }
  }
</style>



            </div>
          </div>
        </nav>
      </div>
    </div>
  </header>
  <!-- Header End -->

  <script>
    // Prevent background scroll when menu is open
    $('.navbar-toggler').on('click', function () {
      $('body').toggleClass('menu-open');
    });
  </script>
</body>
</html>
