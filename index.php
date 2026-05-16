
<?php  include('header.php');  ?> 


<style>
  


.group:after {
  content: "";
  display: table;
  clear: both;

}

.grid-1-5 {
  border: 2px solid #5d4e65;
  min-height: 400px;
  padding: 1.25em;
  position: relative;
  text-align: center;
  transition: all .2s ease-in-out;
}
@media screen and (min-width: 700px) {
  .grid-1-5 {
    float: left;
    width: 50%;
  }
  .grid-1-5:nth-child(odd) {
    clear: left;
  }
}
@media screen and (min-width: 800px) {
  .grid-1-5 {
    width: 33.3333333%;
  }
  .grid-1-5:nth-child(3n+1) {
    clear: left;
  }
  .grid-1-5:nth-child(odd) {
    clear: none;
  }
}
@media screen and (min-width: 1120px) {
  .grid-1-5 {
    width: 20%;
  }
  .grid-1-5:nth-child(odd), .grid-1-5:nth-child(3n+1) {
    clear: none;
  }
}

.grid-1-5:hover {
  background-color: #53455b;
  *zoom: 1;
  filter: progid:DXImageTransform.Microsoft.gradient(gradientType=0, startColorstr='#FF53455B', endColorstr='#FF201D22');
  background-image: url('data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4gPHN2ZyB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJncmFkIiBncmFkaWVudFVuaXRzPSJvYmplY3RCb3VuZGluZ0JveCIgeDE9IjAuNSIgeTE9IjAuMCIgeDI9IjAuNSIgeTI9IjEuMCI+PHN0b3Agb2Zmc2V0PSIwJSIgc3RvcC1jb2xvcj0iIzUzNDU1YiIvPjxzdG9wIG9mZnNldD0iMTAwJSIgc3RvcC1jb2xvcj0iIzIwMWQyMiIvPjwvbGluZWFyR3JhZGllbnQ+PC9kZWZzPjxyZWN0IHg9IjAiIHk9IjAiIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjZ3JhZCkiIC8+PC9zdmc+IA==');
  background-size: 100%;
  background-image: -webkit-gradient(linear, 50% 0%, 50% 100%, color-stop(0%, #53455b), color-stop(100%, #201d22));
  background-image: -moz-linear-gradient(top, #53455b 0%, #201d22 100%);
  background-image: -webkit-linear-gradient(top, #53455b 0%, #201d22 100%);
  background-image: linear-gradient(to bottom, #53455b 0%, #201d22 100%);
  border-top: 2px solid #ec7a37;
  border-bottom: 2px solid #ff4f69;
  box-shadow: 0px 0px 10px 0px #323232;
  transform: scale(1.025);
  z-index: 2;
}
.grid-1-5:hover:before, .grid-1-5:hover:after {
  content: "";

  position: absolute;
  background-color: #f67d35;
  *zoom: 1;
  filter: progid:DXImageTransform.Microsoft.gradient(gradientType=0, startColorstr='#FFF67D35', endColorstr='#FFFF4F68');
  background-image: url('data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4gPHN2ZyB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJncmFkIiBncmFkaWVudFVuaXRzPSJvYmplY3RCb3VuZGluZ0JveCIgeDE9IjAuNSIgeTE9IjAuMCIgeDI9IjAuNSIgeTI9IjEuMCI+PHN0b3Agb2Zmc2V0PSIwJSIgc3RvcC1jb2xvcj0iI2Y2N2QzNSIvPjxzdG9wIG9mZnNldD0iMTAwJSIgc3RvcC1jb2xvcj0iI2ZmNGY2OCIvPjwvbGluZWFyR3JhZGllbnQ+PC9kZWZzPjxyZWN0IHg9IjAiIHk9IjAiIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjZ3JhZCkiIC8+PC9zdmc+IA==');

  background-size: 100%;
  background-image: -webkit-gradient(linear, 50% 0%, 50% 100%, color-stop(0%, #f67d35), color-stop(100%, #ff4f68));
  background-image: -moz-linear-gradient(top, #f67d35 0%, #ff4f68 100%);
  background-image: -webkit-linear-gradient(top, #f67d35 0%, #ff4f68 100%);
  background-image: linear-gradient(to bottom, #f67d35 0%, #ff4f68 100%);
  top: -2px;
  bottom: -2px;
  width: 2px;
}
.grid-1-5:hover:before {
  left: -2px;
}
.grid-1-5:hover:after {
  right: -2px;
}
.grid-1-5:hover .button {
  background-color: #ee7a36;
  *zoom: 1;

  filter: progid:DXImageTransform.Microsoft.gradient(gradientType=1, startColorstr='#FFEE7A36', endColorstr='#FFEB495D');
  background-image: url('data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4gPHN2ZyB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJncmFkIiBncmFkaWVudFVuaXRzPSJvYmplY3RCb3VuZGluZ0JveCIgeDE9IjAuMCIgeTE9IjAuNSIgeDI9IjEuMCIgeTI9IjAuNSI+PHN0b3Agb2Zmc2V0PSIwJSIgc3RvcC1jb2xvcj0iI2VlN2EzNiIvPjxzdG9wIG9mZnNldD0iMTAwJSIgc3RvcC1jb2xvcj0iI2ViNDk1ZCIvPjwvbGluZWFyR3JhZGllbnQ+PC9kZWZzPjxyZWN0IHg9IjAiIHk9IjAiIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjZ3JhZCkiIC8+PC9zdmc+IA==');
  background-size: 100%;
  background-image: -webkit-gradient(linear, 0% 50%, 100% 50%, color-stop(0%, #ee7a36), color-stop(100%, #eb495d));
  background-image: -moz-linear-gradient(left, #ee7a36 0%, #eb495d 100%);
  background-image: -webkit-linear-gradient(left, #ee7a36 0%, #eb495d 100%);
  background-image: linear-gradient(to right, #ee7a36 0%, #eb495d 100%);
}

/*h2, h3, p, ul {
  margin: 0;
}

h2 {
  font-size: 1em;
  font-weight: 400;
  margin: 0 0 0.5em;
}

h3 {
  font-size: 1.5em;
  letter-spacing: 0.0625em;
  margin: 0 0 0.3333333333333333em;
}

p {
  font-size: 0.875em;
}

p, ul {
  margin: 0 0 1.5em;
}

ul {
  color: #796583;
  font-size: 0.75em;
  list-style-type: none;
  padding: 0;
}
ul li {
  margin: 0 0 0.8333333333333333em;
}*/

.button {
  background-color: #9c83aa;
  border-radius: 20px;
  color: #fff;
  font-size: 1em;
  font-weight: 700;
  padding: 0.75em 1.5em;
  position: absolute;
  bottom: 1.25em;
  left: 50%;
  margin-left: -60px;
  text-decoration: none;
  width: 120px;
}

.uppercase, .button, h2 {
  text-transform: uppercase;
}

sup, .small {
  font-size: 0.6125em;
}

</style>
      <div class="main">
        <div>
          <!-- <section class="trad_plat">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-1"></div>
                            <div class="col-lg-10">
                                <div class="trade_txt">
                                    <h4>EXPERIENCE TRADING ON THE ROBUST  TRADING PLATFORM</h4>
                                    <p> is a powerful trading platform that includes features including Market Depth, separate accounts for placing orders, tools for fundamental analysis such as economic calendar and much more</p>
                                </div>
                            </div>
                            <div class="col-lg-1"></div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                
                            </div>
                        </div>
                    </div>
                </section>
                <section class="cap_market">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="assets/images/Homepage/Security image.svg" alt="">
                        </div>
                    </div>
                </section> -->

          <section id="finacial-52">
            <div class="container">
              <div class="row">
                <div class="col-12 col-md-7 col-lg-7 col-xl-7 pr-0">
                  <div class="instrument">
                    <div class="trade-inst">
                      <div class="trade-bst">
                        <h5>TRADE ON THE BEST</h5>
                      </div>
                      <div class="title_trad_inst">
                        <h1>FINANCIAL INSTRUMENTS</h1>
                      </div>
                      <div class="positv-range">
                        <p class="text-white">
                          You can trade positively when you trade with Kaizenfx. Get a wide range of financial markets
                          to trade on and get a chance to expand your trading
                          portfolio.
                        </p>
                      </div>
                      <div class="btn-home-tp-101">
                        <div class="home-trade-btn-now">
                          <a href="https://access.kaizenfx.in/register"><span>TRADE NOW</span></a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-12 col-md-5 col-lg-5 col-xl-5">
                  <div class="mob">
                    <div class="mobile-img">
                      <img src="assets/images/Homepage/Mobile.svg" alt="" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <section class="trad_plat">
            <div class="container">
              <div class="row">
                <div class="col-lg-1"></div>
                <div class="col-lg-10">
                  <div class="trade_txt">
                    <h4 class="text-white">
                      EXPERIENCE TRADING ON THE ROBUST  TRADING PLATFORM
                    </h4>
                    <p class="text-white">
                       is a powerful trading platform that includes features
                      including Market Depth, separate accounts for placing
                      orders, tools for fundamental analysis such as economic
                      calendar and much more.
                    </p>
                  </div>
                </div>
                <div class="col-lg-1"></div>
              </div>
              <div class="row trades">
                <div class="col-lg-12">
                  <div class="trading-assets hero-widget">
                    <!-- TradingView Widget BEGIN -->

                    <div class="tradingview-widget-container">
                      <div class="tradingview-widget-container__widget"></div>
                      <div class="tradingview-widget-copyright">
                        <a
                          href="https://www.tradingview.com/markets/currencies/forex-cross-rates/"
                          rel="noopener"
                          target="_blank"
                        ></a>
                      </div>
                      <script
                        type="text/javascript"
                        src="s3.tradingview.com/external-embedding/embed-widget-forex-cross-rates.js"
                        async
                      >
                        {
                            "width": "100%",
                                "height": "100%",
                                    "currencies": [
                                        "EUR",
                                        "USD",
                                        "JPY",
                                        "GBP",
                                        "CHF",
                                        "AUD",
                                        "CAD",
                                        "NZD",
                                        "CNY"
                                    ],
                                        "isTransparent": false,
                                            "colorTheme": "dark",
                                                "locale": "en"
                        }
                      </script>
                    </div>

                    <!-- TradingView Widget END -->
                  </div>
                </div>
              </div>
            </div>
          </section>

          <section id="security_tree">
            <div class="container-fluid">
              <div class="row">
                <div class="col-12 col-md-12 col-lg-6 col-xl-6">
                  <div class="tree-lap-img">
                    <img
                      src="assets/images/Homepage/Security%20imagee.jpeg"
                      alt=""
                    />
                  </div>
                </div>
                <div class="col-12 col-md-12 col-lg-6 col-xl-6">
                  <div class="security_tech_edit">
                    <div class="secure-offer">
                      <p>EXCEPTIONAL HIGH TECH SECURITY OFFERED BY</p>
                    </div>
                    <div class="Demo-mark-txt">
                      <h4>Kaizenfx</h4>
                    </div>
                    <div class="secure-high">
                      <p class="text-white">
                        We highly comply with safety regulations in order to
                        provide the unbeatable trading experience to our
                        clients.
                      </p>
                    </div>
                  </div>
                  <div class="secure_system_item">
                    <div class="back-secure1">
                      <img src="assets/images/Homepage/01.svg" alt="" />
                      <p>
                        Backend <br />
                        Security
                      </p>
                    </div>
                    <div class="back-secure2">
                      <img src="assets/images/Homepage/02.svg" alt="" />
                      <p>Anti-Fraud <br />System</p>
                    </div>
                    <div class="back-secure3">
                      <img src="assets/images/Homepage/03.svg" alt="" />
                      <p>
                        DDoS <br />
                        Protection
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <section id="offer_bst">
            <div class="container">
              <div class="row">
                <div class="offer-head">
                  <div class="offr-small-line">
                    <p>Key Features</p>
                    <h1>WHAT WE OFFER</h1>
                  </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 col-xl-2">
                  <div class="triangle">
                    <a href="#">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="97"
                        height="112"
                        viewBox="0 0 97 112"
                      >
                        <g
                          id="Group_88592"
                          data-name="Group 88592"
                          transform="translate(16497 9075)"
                        >
                          <path
                            id="Polygon_1"
                            data-name="Polygon 1"
                            d="M46.474,16.5a11,11,0,0,1,19.053,0l36.948,64A11,11,0,0,1,92.948,97h-73.9A11,11,0,0,1,9.526,80.5Z"
                            transform="translate(-16400 -9075) rotate(90)"
                            fill="#fff"
                          />
                          <g id="cash" transform="translate(-16485.137 -9034)">
                            <path
                              id="Path_431114"
                              data-name="Path 431114"
                              d="M34.4,28.357H4.616a1.241,1.241,0,0,1,0-2.482H34.4a1.241,1.241,0,0,1,0,2.482Z"
                              transform="translate(-0.893 -2.297)"
                            />
                            <path
                              id="Path_431115"
                              data-name="Path 431115"
                              d="M31.685,31.732H6.866a1.241,1.241,0,0,1,0-2.482H31.685a1.241,1.241,0,0,1,0,2.482Z"
                              transform="translate(-0.66 -1.949)"
                            />
                            <path
                              id="Path_431116"
                              data-name="Path 431116"
                              d="M2.366,19.125H1.125v3.723A2.482,2.482,0,0,0,3.607,25.33H7.33V24.089a4.969,4.969,0,0,0-4.964-4.964Z"
                              transform="translate(-1.125 -2.992)"
                            />
                            <path
                              id="Path_431117"
                              data-name="Path 431117"
                              d="M37.113,18.151h1.241V13.187H37.113a7.455,7.455,0,0,1-7.446-7.446V4.5H9.812V5.741a7.455,7.455,0,0,1-7.446,7.446H1.125v4.964H2.366A7.455,7.455,0,0,1,9.812,25.6v1.241H29.667V25.6a7.455,7.455,0,0,1,7.446-7.446ZM19.74,23.115a7.446,7.446,0,1,1,7.446-7.446A7.446,7.446,0,0,1,19.74,23.115Z"
                              transform="translate(-1.125 -4.5)"
                            />
                            <path
                              id="Path_431118"
                              data-name="Path 431118"
                              d="M23.428,15.089a4.964,4.964,0,1,1-4.964-4.964,4.964,4.964,0,0,1,4.964,4.964Z"
                              transform="translate(0.15 -3.92)"
                            />
                            <path
                              id="Path_431119"
                              data-name="Path 431119"
                              d="M29.25,24.089V25.33h3.723a2.482,2.482,0,0,0,2.482-2.482V19.125H34.214a4.969,4.969,0,0,0-4.964,4.964Z"
                              transform="translate(1.773 -2.992)"
                            />
                            <path
                              id="Path_431120"
                              data-name="Path 431120"
                              d="M34.214,10.7h1.241V6.982A2.482,2.482,0,0,0,32.973,4.5H29.25V5.741A4.969,4.969,0,0,0,34.214,10.7Z"
                              transform="translate(1.773 -4.5)"
                            />
                            <path
                              id="Path_431121"
                              data-name="Path 431121"
                              d="M7.33,5.741V4.5H3.607A2.482,2.482,0,0,0,1.125,6.982V10.7H2.366A4.969,4.969,0,0,0,7.33,5.741Z"
                              transform="translate(-1.125 -4.5)"
                            />
                          </g>
                        </g>
                      </svg>

                      <p>
                        Funds <br />
                        Security
                      </p>
                    </a>
                  </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 col-xl-2">
                  <div class="triangle">
                    <a href="#">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="97"
                        height="112"
                        viewBox="0 0 97 112"
                      >
                        <g
                          id="Group_88593"
                          data-name="Group 88593"
                          transform="translate(16233 9075)"
                        >
                          <path
                            id="Polygon_1"
                            data-name="Polygon 1"
                            d="M46.474,16.5a11,11,0,0,1,19.053,0l36.948,64A11,11,0,0,1,92.948,97h-73.9A11,11,0,0,1,9.526,80.5Z"
                            transform="translate(-16136 -9075) rotate(90)"
                            fill="#fff"
                          />
                          <g
                            id="shield-fill-check"
                            transform="translate(-16217.916 -9037)"
                          >
                            <path
                              id="Path_431126"
                              data-name="Path 431126"
                              d="M19.009,1.125a32.205,32.205,0,0,0-6.751,1.26q-3.349.9-6.653,1.956A3.49,3.49,0,0,0,3.2,7.183C1.822,17.255,5.012,24.72,8.881,29.658a26.861,26.861,0,0,0,5.8,5.52A16.709,16.709,0,0,0,17.1,36.585a4.986,4.986,0,0,0,1.91.54,4.971,4.971,0,0,0,1.91-.54,16.709,16.709,0,0,0,2.417-1.407,26.859,26.859,0,0,0,5.8-5.52c3.867-4.939,7.056-12.4,5.681-22.476a3.49,3.49,0,0,0-2.407-2.842q-3.3-1.057-6.653-1.956A32.2,32.2,0,0,0,19.009,1.125Zm6.849,15.249a1.2,1.2,0,1,0-1.7-1.7l-6.35,6.353-2.751-2.753a1.2,1.2,0,0,0-1.7,1.7l3.6,3.6a1.2,1.2,0,0,0,1.7,0Z"
                              transform="translate(-2.872 -1.125)"
                              fill-rule="evenodd"
                            />
                          </g>
                        </g>
                      </svg>

                      <p>
                        Quality <br />
                        Assurance
                      </p>
                    </a>
                  </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 col-xl-2">
                  <div class="triangle">
                    <a href="#">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="97"
                        height="112"
                        viewBox="0 0 97 112"
                      >
                        <g
                          id="Group_95670"
                          data-name="Group 95670"
                          transform="translate(15831 9356)"
                        >
                          <path
                            id="Polygon_1"
                            data-name="Polygon 1"
                            d="M46.474,16.5a11,11,0,0,1,19.053,0l36.948,64A11,11,0,0,1,92.948,97h-73.9A11,11,0,0,1,9.526,80.5Z"
                            transform="translate(-15734 -9356) rotate(90)"
                            fill="#fff"
                          />
                          <g
                            id="accounts-alt"
                            transform="translate(-15816 -9315)"
                          >
                            <path
                              id="accounts-alt-2"
                              data-name="accounts-alt"
                              d="M28.708,17.427A4.918,4.918,0,0,1,23.784,12.5a4.9,4.9,0,0,1,1.44-3.531,4.827,4.827,0,0,1,6.968,0,4.9,4.9,0,0,1,1.44,3.531,4.918,4.918,0,0,1-4.924,4.924ZM13.889,15.476a5.77,5.77,0,0,1-4.228-1.765A5.762,5.762,0,0,1,7.9,9.483,5.62,5.62,0,0,1,9.662,5.3a5.848,5.848,0,0,1,4.228-1.719A5.68,5.68,0,0,1,18.07,5.3a5.7,5.7,0,0,1,1.719,4.181,5.838,5.838,0,0,1-1.719,4.228A5.611,5.611,0,0,1,13.889,15.476Zm14.865,5.946a19.484,19.484,0,0,1,7.154,1.486q3.763,1.486,3.763,3.9v4.46H17.838V26.81q0-2.416,3.763-3.9a19.484,19.484,0,0,1,7.154-1.486ZM13.844,19.378a23.76,23.76,0,0,1,4.738.557q-4.738,2.6-4.738,6.876v4.46H0V26.346q0-2.137,2.555-3.81A17.825,17.825,0,0,1,8.222,20.12a24.413,24.413,0,0,1,5.621-.744Z"
                              transform="translate(0 -3.583)"
                            />
                          </g>
                        </g>
                      </svg>

                      <p>
                        Segregated <br />
                        Accounts
                      </p>
                    </a>
                  </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 col-xl-2">
                  <div class="triangle">
                    <a href="#">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="98"
                        height="112"
                        viewBox="0 0 98 112"
                      >
                        <g
                          id="Group_88595"
                          data-name="Group 88595"
                          transform="translate(15736 9075)"
                        >
                          <path
                            id="Polygon_1"
                            data-name="Polygon 1"
                            d="M46.449,16.714a11,11,0,0,1,19.1,0L102.6,81.542A11,11,0,0,1,93.045,98H18.955A11,11,0,0,1,9.4,81.542Z"
                            transform="translate(-15637.999 -9075) rotate(90)"
                            fill="#fff"
                          />
                          <g id="draft" transform="translate(-15718.969 -9034)">
                            <path
                              id="draft-2"
                              data-name="draft"
                              d="M28.063,29.9H1.9A1.783,1.783,0,0,1,.57,29.348a1.82,1.82,0,0,1-.54-1.314V20.558a1.806,1.806,0,0,1,.54-1.329,1.806,1.806,0,0,1,1.329-.54H5.637a2.66,2.66,0,0,1,1.124.249,1.441,1.441,0,0,1,.745.686l.979,2.935.89,2.672a1.241,1.241,0,0,0,.7.759,3.879,3.879,0,0,0,1.314.175h7.271a3.494,3.494,0,0,0,1.27-.175,1.269,1.269,0,0,0,.657-.759q1.489-4.5,1.869-5.606.38-.935,1.869-.935h3.738a1.819,1.819,0,0,1,1.314.54,1.783,1.783,0,0,1,.555,1.329v7.475a1.819,1.819,0,0,1-.54,1.314,1.783,1.783,0,0,1-1.329.555Zm-8.877-7.1a2.366,2.366,0,0,1-.949,1.051,2.653,2.653,0,0,1-1.446.438H13.258a2.715,2.715,0,0,1-1.46-.438,2.353,2.353,0,0,1-.964-1.051L8.761,16.82H1.9V1.869A1.806,1.806,0,0,1,2.439.54,1.806,1.806,0,0,1,3.767,0H26.194a1.806,1.806,0,0,1,1.329.54,1.806,1.806,0,0,1,.54,1.329V16.82H21.2ZM6.571,13.082h3.738a.935.935,0,0,0,0-1.869H6.571a.935.935,0,0,0,0,1.869Zm7.475-7.475H6.571A.929.929,0,0,0,5.914,7.2a.9.9,0,0,0,.657.278h7.475A.929.929,0,0,0,14.7,5.884a.9.9,0,0,0-.657-.278Zm9.344,0H17.784A.929.929,0,0,0,17.128,7.2a.9.9,0,0,0,.657.278h5.606a.929.929,0,0,0,.657-1.591.9.9,0,0,0-.657-.278Zm.935,6.541a.948.948,0,0,0-.935-.935H14.046a.935.935,0,0,0,0,1.869h9.344a.948.948,0,0,0,.935-.935Z"
                              transform="translate(-0.03)"
                            />
                          </g>
                        </g>
                      </svg>

                      <p>
                        Instant <br />
                        Withdrawal
                      </p>
                    </a>
                  </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 col-xl-2">
                  <div class="triangle">
                    <a href="#">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="97"
                        height="112"
                        viewBox="0 0 97 112"
                      >
                        <g
                          id="Group_88596"
                          data-name="Group 88596"
                          transform="translate(15477 9075)"
                        >
                          <path
                            id="Polygon_1"
                            data-name="Polygon 1"
                            d="M46.474,16.5a11,11,0,0,1,19.053,0l36.948,64A11,11,0,0,1,92.948,97h-73.9A11,11,0,0,1,9.526,80.5Z"
                            transform="translate(-15380 -9075) rotate(90)"
                            fill="#fff"
                          />
                          <g id="like" transform="translate(-15463.642 -9036)">
                            <path
                              id="like-2"
                              data-name="like"
                              d="M31.2,20.8h-2.08a2.012,2.012,0,0,1,1.479.6,1.986,1.986,0,0,1,.6,1.463,2.051,2.051,0,0,1-.6,1.479,1.981,1.981,0,0,1-1.479.618,2.012,2.012,0,0,1,1.479.6,1.986,1.986,0,0,1,.6,1.463,2.051,2.051,0,0,1-.6,1.479,1.981,1.981,0,0,1-1.479.618h-2.08a2.08,2.08,0,1,1,0,4.16H10.4a17.021,17.021,0,0,1-4.16-1.04A17.021,17.021,0,0,0,2.08,31.2a2.127,2.127,0,0,1-1.495-.536A1.989,1.989,0,0,1,0,29.123V20.8a6.729,6.729,0,0,1,.6-2.567q.6-1.43,1.349-1.561a.189.189,0,0,1,.13-.032,12.412,12.412,0,0,0,3.412-.472,12.81,12.81,0,0,0,2.779-1.1,14.837,14.837,0,0,0,2.1-1.43,12.473,12.473,0,0,0,1.43-1.317,7.6,7.6,0,0,0,.682-.877A14.691,14.691,0,0,1,14.317,9.28q1.186-1.186,2.1-2.015a9.186,9.186,0,0,0,1.609-1.95,4.148,4.148,0,0,0,.7-2.194V2.08A1.985,1.985,0,0,1,19.339.6a2.08,2.08,0,0,1,2.925,0,1.981,1.981,0,0,1,.618,1.479v4.16a8.025,8.025,0,0,1-.325,2.421,4.377,4.377,0,0,1-.715,1.479,6.076,6.076,0,0,0-.715,1.057,2.656,2.656,0,0,0-.325,1.284,1.6,1.6,0,0,0,.325,1.008,1.946,1.946,0,0,0,.78.618,6,6,0,0,0,.91.309,3.3,3.3,0,0,0,.78.114l.325.032A15.572,15.572,0,0,1,30.5,15.847q2.779,1.284,2.778,2.875a2.027,2.027,0,0,1-.6,1.463A1.983,1.983,0,0,1,31.2,20.8Z"
                            />
                          </g>
                        </g>
                      </svg>

                      <p>Reliability</p>
                    </a>
                  </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 col-xl-2">
                  <div class="triangle">
                    <a href="#">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="97"
                        height="112"
                        viewBox="0 0 97 112"
                      >
                        <g
                          id="Group_88597"
                          data-name="Group 88597"
                          transform="translate(15211 9075)"
                        >
                          <path
                            id="Polygon_1"
                            data-name="Polygon 1"
                            d="M46.474,16.5a11,11,0,0,1,19.053,0l36.948,64A11,11,0,0,1,92.948,97h-73.9A11,11,0,0,1,9.526,80.5Z"
                            transform="translate(-15114 -9075) rotate(90)"
                            fill="#fff"
                          />
                          <g
                            id="headset"
                            transform="translate(-15193.821 -9035)"
                          >
                            <path
                              id="Path_431122"
                              data-name="Path 431122"
                              d="M16.913,2.069A10.344,10.344,0,0,0,6.569,12.413v9.31H4.5v-9.31a12.413,12.413,0,1,1,24.827,0v9.31H27.258v-9.31A10.344,10.344,0,0,0,16.913,2.069Z"
                              transform="translate(-4.5)"
                              fill-rule="evenodd"
                            />
                            <path
                              id="Path_431123"
                              data-name="Path 431123"
                              d="M23.12,17.819a2.069,2.069,0,0,1,2.069-2.069h4.138v8.276a2.069,2.069,0,0,1-2.069,2.069H25.189a2.069,2.069,0,0,1-2.069-2.069Zm-12.413,0A2.069,2.069,0,0,0,8.638,15.75H4.5v8.276a2.069,2.069,0,0,0,2.069,2.069H8.638a2.069,2.069,0,0,0,2.069-2.069Z"
                              transform="translate(-4.5 -1.268)"
                            />
                            <path
                              id="Path_431124"
                              data-name="Path 431124"
                              d="M29.288,19.125a1.034,1.034,0,0,1,1.034,1.034v6.207a5.172,5.172,0,0,1-5.172,5.172H17.909a1.034,1.034,0,1,1,0-2.069h7.241a3.1,3.1,0,0,0,3.1-3.1V20.159A1.034,1.034,0,0,1,29.288,19.125Z"
                              transform="translate(-5.496 -1.539)"
                              fill-rule="evenodd"
                            />
                            <path
                              id="Path_431125"
                              data-name="Path 431125"
                              d="M14.625,31.319a2.069,2.069,0,0,1,2.069-2.069h2.069a2.069,2.069,0,1,1,0,4.138H16.694A2.069,2.069,0,0,1,14.625,31.319Z"
                              transform="translate(-5.315 -2.354)"
                            />
                          </g>
                        </g>
                      </svg>

                      <p>
                        Client <br />
                        Support
                      </p>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </section>
         <!--  <section id="our-round">
            <div class="container">
              <div class="row">
                <div class="col-lg-5 col-md-12 round-clr-01">
                  <div class="get-about-63">
                    <div class="about-5102">
                      <h6>GET TO KNOW ABOUT</h6>
                    </div>
                    <div class="our-price">
                      <h2>ALL OUR PRICES</h2>
                    </div>
                    <div class="supr-comp">
                      <p>
                        We offer super competitive spreads and commissions
                        throughout all asset classes, and as the volume rises,
                        you can hands-on and get even good rates. On a range of
                        instruments, kaizenfx uses various liquidity
                        providers and pricing sources to offer you with low
                        spreads and efficient quotes.
                      </p>
                    </div>
                    <div class="look-brok">
                      <p>
                        Look into our competitive spreads, commissions and swap
                        offered and trade confidently with the trustworthy
                        brokerage firm.
                      </p>
                    </div>
                  </div>
                </div>
                <div class="col-lg-7 col-md-12 mobile-price">
                  <section class="price-mobs-sli slider">
                    <div>
                      <div class="price-mob price-one text-center">
                        <img src="assets/images/Homepage/Group%2095156.svg" />
                        <a class="buy_btn_one" href="#">BUY NOW</a>
                      </div>
                    </div>
                    <div>
                      <div class="price-mob price-two text-center">
                        <img src="assets/images/Homepage/Group%2095157.svg" />
                        <a class="buy_btn_two" href="#">BUY NOW</a>
                      </div>
                    </div>
                    <div>
                      <div class="price-mob price-three text-center">
                        <img src="assets/images/Homepage/Group%2095158.svg" />
                        <a class="buy_btn_three" href="#">BUY NOW</a>
                      </div>
                    </div>
                  </section>
                </div>
                <div class="col-lg-7 col-md-12 round-clr-02">
                  <div class="circle-image-shape circle-image-price-desktop">
                    <div class="cent-round-img">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink"
                        width="301.709"
                        height="734.022"
                        viewBox="0 0 301.709 734.022"
                      >
                        <defs>
                          <filter
                            id="Path_106921"
                            x="0"
                            y="0"
                            width="301.709"
                            height="734.022"
                            filterUnits="userSpaceOnUse"
                          >
                            <feOffset dy="15" input="SourceAlpha" />
                            <feGaussianBlur stdDeviation="12.5" result="blur" />
                            <feFlood flood-opacity="0.161" />
                            <feComposite operator="in" in2="blur" />
                            <feComposite in="SourceGraphic" />
                          </filter>
                          <linearGradient
                            id="linear-gradient"
                            y1="0.5"
                            x2="1"
                            y2="0.5"
                            gradientUnits="objectBoundingBox"
                          >
                            <stop offset="0" stop-color="#0d1a3d" />
                            <stop offset="0.079" stop-color="#364a80" />
                            <stop offset="0.921" stop-color="#354981" />
                            <stop offset="1" stop-color="#0d1a3d" />
                          </linearGradient>
                          <radialGradient
                            id="radial-gradient"
                            cx="0.5"
                            cy="0.5"
                            r="0.5"
                            gradientUnits="objectBoundingBox"
                          >
                            <stop offset="0" stop-color="#20346e" />
                            <stop offset="1" stop-color="#24366a" />
                          </radialGradient>
                          <radialGradient
                            id="radial-gradient-2"
                            cx="0.5"
                            cy="0.5"
                            r="0.5"
                            gradientUnits="objectBoundingBox"
                          >
                            <stop offset="0" stop-color="#113cad" />
                            <stop offset="0.852" stop-color="#0f2c76" />
                            <stop offset="1" stop-color="#0d1b3f" />
                          </radialGradient>
                          <filter
                            id="Path_106923"
                            x="67.814"
                            y="52.4"
                            width="166.936"
                            height="166.938"
                            filterUnits="userSpaceOnUse"
                          >
                            <feOffset input="SourceAlpha" />
                            <feGaussianBlur stdDeviation="3" result="blur-2" />
                            <feFlood flood-opacity="0.161" />
                            <feComposite operator="in" in2="blur-2" />
                            <feComposite in="SourceGraphic" />
                          </filter>
                        </defs>
                        <g
                          id="Group_95156"
                          data-name="Group 95156"
                          transform="translate(27.215 22.5)"
                        >
                          <g
                            id="Group_95146"
                            data-name="Group 95146"
                            transform="translate(10.285)"
                          >
                            <g
                              transform="matrix(1, 0, 0, 1, -37.5, -22.5)"
                              filter="url(#Path_106921)"
                            >
                              <path
                                id="Path_106921-2"
                                data-name="Path 106921"
                                d="M247.044,154.07c-21.641-30.444-53.616-47.9-87.725-47.9-22.715,0-44.632,7.718-63.384,22.32-31.291,24.368-49.971,64.869-49.971,108.341v397.7c0,36.785,13.564,72.067,37.215,96.8,20.884,21.837,47.926,33.862,76.14,33.862,23.47,0,45.992-8.2,65.127-23.706,30.2-24.474,48.228-64.457,48.228-106.955v-397.7C272.675,206.715,263.574,177.325,247.044,154.07Z"
                                transform="translate(-8.47 -83.67)"
                                fill="#ffd653"
                              />
                            </g>
                            <path
                              id="Path_106922"
                              data-name="Path 106922"
                              d="M155.908,754.909h0c-27.532,0-52.622-12.082-71.525-31.913-21.476-22.531-34.963-55.06-34.963-91.234v-399c0-42.506,18.624-79.983,46.95-102.114,16.995-13.278,37.484-21.032,59.538-21.032h0c33.218,0,62.883,17.589,82.412,45.154,15.047,21.237,24.076,48.4,24.076,77.993v399c0,41.681-17.907,78.528-45.312,100.809C199.775,746.645,178.676,754.909,155.908,754.909Z"
                              transform="translate(-42.554 -102.753)"
                              fill="#fff"
                            />
                          </g>
                          <path
                            id="Path_106924"
                            data-name="Path 106924"
                            d="M281.054,263.333H48.064a7.4,7.4,0,0,1-7.405-7.4V216.941a7.4,7.4,0,0,1,7.405-7.4h232.99a7.4,7.4,0,0,1,7.4,7.4v38.988a7.4,7.4,0,0,1-7.4,7.4Z"
                            transform="translate(-40.659 -4.089)"
                            fill="url(#linear-gradient)"
                          />
                          <rect
                            id="Rectangle_7181"
                            data-name="Rectangle 7181"
                            width="219.327"
                            height="7.297"
                            transform="translate(14.237 259.244)"
                            fill="#a0a0a0"
                          />
                          <g
                            id="Group_95148"
                            data-name="Group 95148"
                            transform="translate(41.658 30.961)"
                          >
                            <ellipse
                              id="Ellipse_998"
                              data-name="Ellipse 998"
                              cx="82.409"
                              cy="82.409"
                              rx="82.409"
                              ry="82.409"
                              transform="translate(0)"
                              fill="url(#radial-gradient)"
                            />
                            <ellipse
                              id="Ellipse_999"
                              data-name="Ellipse 999"
                              cx="74.468"
                              cy="74.468"
                              rx="74.468"
                              ry="74.468"
                              transform="translate(7.94 7.94)"
                              fill="url(#radial-gradient-2)"
                            />
                            <g
                              transform="matrix(1, 0, 0, 1, -68.87, -53.46)"
                              filter="url(#Path_106923)"
                            >
                              <path
                                id="Path_106923-2"
                                data-name="Path 106923"
                                d="M140,125.709a74.469,74.469,0,1,0,74.468,74.47A74.469,74.469,0,0,0,140,125.709Zm0,140.853a66.384,66.384,0,1,1,66.385-66.383A66.384,66.384,0,0,1,140,266.562Z"
                                transform="translate(11.28 -64.31)"
                                fill="#fff"
                              />
                            </g>
                          </g>
                          <g
                            id="Group_95152"
                            data-name="Group 95152"
                            transform="translate(33.211 67.764)"
                          >
                            <g
                              id="Group_95145"
                              data-name="Group 95145"
                              transform="translate(0 217.197)"
                            >
                              <text
                                id="Available_Base_Currencies_USD_EUR_GBP_Spreads_From_1.6_pips_Max_Leverage_1:500_Min._Lots_0.01_Commission_Zero_commissions_Swap-Free_Islamic_Account_Option"
                                data-name="Available Base Currencies
USD, EUR, GBP

Spreads From
1.6 pips

Max Leverage
1:500

Min. Lots
0.01

Commission
Zero commissions

Swap-Free Islamic Account Option"
                                transform="translate(88 11)"
                                fill="#1a1818"
                                font-size="10"
                                font-family="Poppins-SemiBold, Poppins"
                                font-weight="600"
                              >
                                <tspan x="-66.58" y="0">
                                  Available Base Currencies
                                </tspan>
                                <tspan x="-34.49" y="14">USD, EUR, GBP</tspan>
                                <tspan x="0" y="28"></tspan>
                                <tspan x="-35.335" y="42">Spreads From</tspan>
                                <tspan x="-18.395" y="56">1.6 pips</tspan>
                                <tspan x="0" y="70"></tspan>
                                <tspan x="-35.12" y="84">Max Leverage</tspan>
                                <tspan x="-12.805" y="98">1:500</tspan>
                                <tspan x="0" y="112"></tspan>
                                <tspan x="-21.83" y="126">Min. Lots</tspan>
                                <tspan x="-9.57" y="140">0.01</tspan>
                                <tspan x="0" y="154"></tspan>
                                <tspan x="-32.235" y="168">Commission</tspan>
                                <tspan x="-46.495" y="182">
                                  Zero commissions
                                </tspan>
                                <tspan x="0" y="196"></tspan>
                                <tspan x="-101.385" y="210">
                                  Swap-Free Islamic Account Option
                                </tspan>
                              </text>
                              <path
                                id="check"
                                d="M7.81,12.62,6,14.43l5.43,5.43,9.05-9.05L18.67,9l-7.24,7.24Z"
                                transform="translate(77.259 226.57)"
                                fill="#ff0045"
                                fill-rule="evenodd"
                              />
                            </g>
                            <g
                              id="Group_95147"
                              data-name="Group 95147"
                              transform="translate(47.059)"
                            >
                              <g
                                id="Group_33329"
                                data-name="Group 33329"
                                transform="translate(10.86)"
                              >
                                <text
                                  id="_1"
                                  data-name="$1"
                                  transform="translate(32 59)"
                                  fill="#fff"
                                  font-size="60"
                                  font-family="Jubilat-Bold, Jubilat"
                                  font-weight="700"
                                  letter-spacing="0.1em"
                                >
                                  <tspan x="-32.46" y="0">$1</tspan>
                                </text>
                              </g>
                              <text
                                id="Minimum_Deposit"
                                data-name="Minimum Deposit"
                                transform="translate(42.861 79.5)"
                                fill="#fff"
                                font-size="10"
                                font-family="Poppins-SemiBold, Poppins"
                                font-weight="600"
                              >
                                <tspan x="-44.86" y="0">Minimum Deposit</tspan>
                              </text>
                            </g>
                            <text
                              id="CENT"
                              transform="translate(86.672 172.144)"
                              fill="#fff"
                              font-size="27"
                              font-family="Poppins-SemiBold, Poppins"
                              font-weight="600"
                              letter-spacing="0.1em"
                            >
                              <tspan x="-39.312" y="0">CENT</tspan>
                            </text>
                          </g>
                        </g>
                      </svg>

                      <a class="buy_btn" href="#">BUY NOW</a>
                    </div>
                    <div class="cent-round-img classis-cent">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink"
                        width="352.445"
                        height="829.188"
                        viewBox="0 0 352.445 829.188"
                      >
                        <defs>
                          <filter
                            id="Path_106916"
                            x="0"
                            y="0"
                            width="352.445"
                            height="829.188"
                            filterUnits="userSpaceOnUse"
                          >
                            <feOffset dy="25" input="SourceAlpha" />
                            <feGaussianBlur stdDeviation="15" result="blur" />
                            <feFlood flood-opacity="0.537" />
                            <feComposite operator="in" in2="blur" />
                            <feComposite in="SourceGraphic" />
                          </filter>
                          <linearGradient
                            id="linear-gradient"
                            y1="0.5"
                            x2="1"
                            y2="0.5"
                            gradientUnits="objectBoundingBox"
                          >
                            <stop offset="0" stop-color="#dba700" />
                            <stop offset="0.153" stop-color="#142555" />
                            <stop offset="0.488" stop-color="#142555" />
                            <stop offset="0.828" stop-color="#142555" />
                            <stop offset="1" stop-color="#dea900" />
                          </linearGradient>
                          <filter
                            id="Path_106918"
                            x="80.801"
                            y="55.966"
                            width="190.412"
                            height="190.412"
                            filterUnits="userSpaceOnUse"
                          >
                            <feOffset input="SourceAlpha" />
                            <feGaussianBlur stdDeviation="3" result="blur-2" />
                            <feFlood flood-opacity="0.161" />
                            <feComposite operator="in" in2="blur-2" />
                            <feComposite in="SourceGraphic" />
                          </filter>
                          <linearGradient
                            id="linear-gradient-2"
                            y1="0.5"
                            x2="1"
                            y2="0.5"
                            gradientUnits="objectBoundingBox"
                          >
                            <stop offset="0" stop-color="#b58a00" />
                            <stop offset="0.123" stop-color="#142555" />
                            <stop offset="0.906" stop-color="#142555" />
                            <stop offset="1" stop-color="#ac8300" />
                          </linearGradient>
                          <filter
                            id="Path_106919"
                            x="23.58"
                            y="251.832"
                            width="304.857"
                            height="80.275"
                            filterUnits="userSpaceOnUse"
                          >
                            <feOffset dy="3" input="SourceAlpha" />
                            <feGaussianBlur stdDeviation="3" result="blur-3" />
                            <feFlood flood-opacity="0.161" />
                            <feComposite operator="in" in2="blur-3" />
                            <feComposite in="SourceGraphic" />
                          </filter>
                        </defs>
                        <g
                          id="Group_95157"
                          data-name="Group 95157"
                          transform="translate(32.58 20)"
                        >
                          <g
                            id="Group_95151"
                            data-name="Group 95151"
                            transform="translate(12.42)"
                          >
                            <g
                              transform="matrix(1, 0, 0, 1, -45, -20)"
                              filter="url(#Path_106916)"
                            >
                              <path
                                id="Path_106916-2"
                                data-name="Path 106916"
                                d="M416.748,137.224C391.7,103.076,354.682,83.494,315.2,83.494c-26.294,0-51.668,8.657-73.375,25.034C205.6,135.859,183.975,181.29,183.975,230.05V676.126c0,41.262,15.7,80.835,43.082,108.577,24.175,24.492,55.478,37.979,88.14,37.979,27.171,0,53.24-9.194,75.392-26.588,34.958-27.451,55.83-72.3,55.83-119.969V230.05C446.419,196.275,435.884,163.308,416.748,137.224Z"
                                transform="translate(-138.97 -63.49)"
                                fill="#142555"
                              />
                            </g>
                            <path
                              id="Path_106917"
                              data-name="Path 106917"
                              d="M311.247,810.783h0c-31.871,0-60.918-13.542-82.8-35.769-24.861-25.254-40.473-61.715-40.473-102.263V225.526c0-47.646,21.558-89.653,54.349-114.458C262,96.184,285.716,87.494,311.247,87.494h0c38.453,0,72.795,19.713,95.4,50.608,17.418,23.805,27.87,54.247,27.87,87.423V672.751c0,46.72-20.729,88.02-52.453,113C362.029,801.521,337.6,810.783,311.247,810.783Z"
                              transform="translate(-180.024 -79.544)"
                              fill="#fff"
                            />
                          </g>
                          <path
                            id="Path_106942"
                            data-name="Path 106942"
                            d="M95.4,0A95.4,95.4,0,1,1,0,95.4,95.4,95.4,0,0,1,95.4,0Z"
                            transform="translate(48.029 35.774)"
                            fill="#142555"
                          />
                          <ellipse
                            id="Ellipse_992"
                            data-name="Ellipse 992"
                            cx="86.206"
                            cy="86.206"
                            rx="86.206"
                            ry="86.206"
                            transform="translate(57.222 44.965)"
                            fill="#142555"
                          />
                          <g
                            transform="matrix(1, 0, 0, 1, -32.58, -20)"
                            filter="url(#Path_106918)"
                          >
                            <path
                              id="Path_106918-2"
                              data-name="Path 106918"
                              d="M292.831,106.119a86.206,86.206,0,1,0,86.206,86.206A86.206,86.206,0,0,0,292.831,106.119Zm0,163.053a76.848,76.848,0,1,1,76.849-76.847A76.848,76.848,0,0,1,292.831,269.172Z"
                              transform="translate(-116.82 -41.15)"
                              fill="#142555"
                            />
                          </g>
                          <g
                            transform="matrix(1, 0, 0, 1, -32.58, -20)"
                            filter="url(#Path_106919)"
                          >
                            <path
                              id="Path_106919-2"
                              data-name="Path 106919"
                              d="M456.119,265.435H186.4a8.571,8.571,0,0,1-8.572-8.572V211.732a8.569,8.569,0,0,1,8.572-8.572H456.119a8.574,8.574,0,0,1,8.572,8.572v45.131a8.574,8.574,0,0,1-8.572,8.572Z"
                              transform="translate(-145.25 54.67)"
                              fill="url(#linear-gradient-2)"
                            />
                          </g>
                          <rect
                            id="Rectangle_7180"
                            data-name="Rectangle 7180"
                            width="253.898"
                            height="8.447"
                            transform="translate(16.48 300.106)"
                            fill="#a0a0a0"
                          />
                          <g
                            id="Group_95145"
                            data-name="Group 95145"
                            transform="translate(39.57 319.763)"
                          >
                            <text
                              id="Available_Base_Currencies_USD_EUR_GBP_Spreads_From_1.6_pips_Max_Leverage_1:500_Min._Lots_0.01_Commission_Zero_commissions_Swap-Free_Islamic_Account_Option"
                              data-name="Available Base Currencies
USD, EUR, GBP

Spreads From
1.6 pips

Max Leverage
1:500

Min. Lots
0.01

Commission
Zero commissions

Swap-Free Islamic Account Option"
                              transform="translate(97 12)"
                              fill="#1a1818"
                              font-size="11"
                              font-family="Poppins-SemiBold, Poppins"
                              font-weight="600"
                            >
                              <tspan x="-73.238" y="0">
                                Available Base Currencies
                              </tspan>
                              <tspan x="-37.939" y="16">USD, EUR, GBP</tspan>
                              <tspan x="0" y="32"></tspan>
                              <tspan x="-38.868" y="48">Spreads From</tspan>
                              <tspan x="-20.234" y="64">1.6 pips</tspan>
                              <tspan x="0" y="80"></tspan>
                              <tspan x="-38.632" y="96">Max Leverage</tspan>
                              <tspan x="-14.086" y="112">1:500</tspan>
                              <tspan x="0" y="128"></tspan>
                              <tspan x="-24.013" y="144">Min. Lots</tspan>
                              <tspan x="-10.527" y="160">0.01</tspan>
                              <tspan x="0" y="176"></tspan>
                              <tspan x="-35.458" y="192">Commission</tspan>
                              <tspan x="-51.145" y="208">
                                Zero commissions
                              </tspan>
                              <tspan x="0" y="224"></tspan>
                              <tspan x="-97.223" y="240">
                                Swap-Free Islamic Account Option
                              </tspan>
                            </text>
                            <path
                              id="check"
                              d="M7.975,12.949,6,14.924l5.924,5.924L21.8,10.975,19.822,9l-7.9,7.9Z"
                              transform="translate(89.874 256.274)"
                              fill="#ff0045"
                              fill-rule="evenodd"
                            />
                          </g>
                          <g
                            id="Group_95147"
                            data-name="Group 95147"
                            transform="translate(73.959 90.603)"
                          >
                            <g
                              id="Group_33329"
                              data-name="Group 33329"
                              transform="translate(0.001)"
                            >
                              <text
                                id="_100"
                                data-name="$100"
                                transform="translate(69 59)"
                                fill="#fff"
                                font-size="60"
                                font-family="Jubilat-Bold, Jubilat"
                                font-weight="700"
                              >
                                <tspan x="-69.06" y="0">$100</tspan>
                              </text>
                            </g>
                            <text
                              id="Minimum_Deposit"
                              data-name="Minimum Deposit"
                              transform="translate(69 80.5)"
                              fill="#fff"
                              font-size="12"
                              font-family="Poppins-SemiBold, Poppins"
                              font-weight="600"
                            >
                              <tspan x="-53.832" y="0">Minimum Deposit</tspan>
                            </text>
                          </g>
                          <text
                            id="CLASSIC"
                            transform="translate(137.935 276.345)"
                            fill="#fff"
                            font-size="29"
                            font-family="Poppins-SemiBold, Poppins"
                            font-weight="600"
                            letter-spacing="0.1em"
                          >
                            <tspan x="-69.701" y="0">CLASSIC</tspan>
                          </text>
                        </g>
                      </svg>

                      <a class="buy_btn1" href="#">BUY NOW</a>
                    </div>
                    <div class="cent-round-img">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink"
                        width="301.711"
                        height="734.022"
                        viewBox="0 0 301.711 734.022"
                      >
                        <defs>
                          <filter
                            id="Path_106921"
                            x="0"
                            y="0"
                            width="301.711"
                            height="734.022"
                            filterUnits="userSpaceOnUse"
                          >
                            <feOffset dy="15" input="SourceAlpha" />
                            <feGaussianBlur stdDeviation="12.5" result="blur" />
                            <feFlood flood-opacity="0.161" />
                            <feComposite operator="in" in2="blur" />
                            <feComposite in="SourceGraphic" />
                          </filter>
                          <radialGradient
                            id="radial-gradient"
                            cx="0.5"
                            cy="0.5"
                            r="0.5"
                            gradientUnits="objectBoundingBox"
                          >
                            <stop offset="0" stop-color="#20346e" />
                            <stop offset="1" stop-color="#24366a" />
                          </radialGradient>
                          <radialGradient
                            id="radial-gradient-2"
                            cx="0.5"
                            cy="0.5"
                            r="0.5"
                            gradientUnits="objectBoundingBox"
                          >
                            <stop offset="0" stop-color="#113cad" />
                            <stop offset="0.852" stop-color="#0f2c76" />
                            <stop offset="1" stop-color="#0d1b3f" />
                          </radialGradient>
                          <filter
                            id="Path_106923"
                            x="67.389"
                            y="52.343"
                            width="166.936"
                            height="166.938"
                            filterUnits="userSpaceOnUse"
                          >
                            <feOffset input="SourceAlpha" />
                            <feGaussianBlur stdDeviation="3" result="blur-2" />
                            <feFlood flood-opacity="0.161" />
                            <feComposite operator="in" in2="blur-2" />
                            <feComposite in="SourceGraphic" />
                          </filter>
                          <linearGradient
                            id="linear-gradient"
                            y1="0.5"
                            x2="1"
                            y2="0.5"
                            gradientUnits="objectBoundingBox"
                          >
                            <stop offset="0" stop-color="#0d1a3d" />
                            <stop offset="0.079" stop-color="#364a80" />
                            <stop offset="0.921" stop-color="#354981" />
                            <stop offset="1" stop-color="#0d1a3d" />
                          </linearGradient>
                        </defs>
                        <g
                          id="Group_95158"
                          data-name="Group 95158"
                          transform="translate(26.955 22.5)"
                        >
                          <g
                            id="Group_95150"
                            data-name="Group 95150"
                            transform="translate(10.545)"
                          >
                            <g
                              transform="matrix(1, 0, 0, 1, -37.5, -22.5)"
                              filter="url(#Path_106921)"
                            >
                              <path
                                id="Path_106921-2"
                                data-name="Path 106921"
                                d="M247.045,154.07c-21.642-30.444-53.616-47.905-87.725-47.905-22.715,0-44.633,7.718-63.384,22.32-31.291,24.368-49.971,64.869-49.971,108.341v397.7c0,36.785,13.564,72.067,37.215,96.8,20.884,21.837,47.926,33.862,76.14,33.862,23.47,0,45.992-8.2,65.127-23.706,30.2-24.474,48.228-64.457,48.228-106.955v-397.7C272.675,206.715,263.575,177.325,247.045,154.07Z"
                                transform="translate(-8.46 -83.67)"
                                fill="#ffd653"
                              />
                            </g>
                            <path
                              id="Path_106922"
                              data-name="Path 106922"
                              d="M155.908,754.909h0c-27.532,0-52.622-12.082-71.525-31.913-21.477-22.531-34.964-55.06-34.964-91.234v-399c0-42.506,18.625-79.983,46.95-102.114,16.995-13.278,37.484-21.032,59.539-21.032h0c33.218,0,62.883,17.589,82.412,45.154,15.047,21.237,24.076,48.4,24.076,77.993v399c0,41.681-17.907,78.528-45.312,100.809C199.776,746.645,178.677,754.909,155.908,754.909Z"
                              transform="translate(-42.554 -102.753)"
                              fill="#fff"
                            />
                          </g>
                          <ellipse
                            id="Ellipse_998"
                            data-name="Ellipse 998"
                            cx="82.409"
                            cy="82.409"
                            rx="82.409"
                            ry="82.409"
                            transform="translate(41.492 30.903)"
                            fill="url(#radial-gradient)"
                          />
                          <ellipse
                            id="Ellipse_999"
                            data-name="Ellipse 999"
                            cx="74.468"
                            cy="74.468"
                            rx="74.468"
                            ry="74.468"
                            transform="translate(49.431 38.843)"
                            fill="url(#radial-gradient-2)"
                          />
                          <g
                            transform="matrix(1, 0, 0, 1, -26.96, -22.5)"
                            filter="url(#Path_106923)"
                          >
                            <path
                              id="Path_106923-2"
                              data-name="Path 106923"
                              d="M140,125.709a74.469,74.469,0,1,0,74.468,74.47A74.469,74.469,0,0,0,140,125.709Zm0,140.853a66.384,66.384,0,1,1,66.385-66.383A66.384,66.384,0,0,1,140,266.562Z"
                              transform="translate(10.86 -64.37)"
                              fill="#fff"
                            />
                          </g>
                          <path
                            id="Path_106924"
                            data-name="Path 106924"
                            d="M281.054,263.333H48.064a7.4,7.4,0,0,1-7.405-7.4V216.941a7.4,7.4,0,0,1,7.405-7.4h232.99a7.4,7.4,0,0,1,7.4,7.4v38.988a7.4,7.4,0,0,1-7.4,7.4Z"
                            transform="translate(-40.659 -4.089)"
                            fill="url(#linear-gradient)"
                          />
                          <rect
                            id="Rectangle_7181"
                            data-name="Rectangle 7181"
                            width="219.327"
                            height="7.297"
                            transform="translate(14.237 259.244)"
                            fill="#a0a0a0"
                          />
                          <g
                            id="Group_95154"
                            data-name="Group 95154"
                            transform="translate(34.266 79.227)"
                          >
                            <g
                              id="Group_95145"
                              data-name="Group 95145"
                              transform="translate(0 205.734)"
                            >
                              <text
                                id="Available_Base_Currencies_USD_EUR_GBP_Spreads_From_0.2_-_0.4_pips_Max_Leverage_1:500_Min._Lots_0.01_Commission_Commission_charged_Swap-Free_Islamic_Account_Option"
                                data-name="Available Base Currencies
USD, EUR, GBP

Spreads From
0.2 - 0.4 pips

Max Leverage
1:500

Min. Lots
0.01

Commission
Commission charged

Swap-Free Islamic Account Option"
                                transform="translate(88 11)"
                                fill="#1a1818"
                                font-size="10"
                                font-family="Poppins-SemiBold, Poppins"
                                font-weight="600"
                              >
                                <tspan x="-66.58" y="0">
                                  Available Base Currencies
                                </tspan>
                                <tspan x="-34.49" y="14">USD, EUR, GBP</tspan>
                                <tspan x="0" y="28"></tspan>
                                <tspan x="-35.335" y="42">Spreads From</tspan>
                                <tspan x="-32.615" y="56">0.2 - 0.4 pips</tspan>
                                <tspan x="0" y="70"></tspan>
                                <tspan x="-35.12" y="84">Max Leverage</tspan>
                                <tspan x="-12.805" y="98">1:500</tspan>
                                <tspan x="0" y="112"></tspan>
                                <tspan x="-21.83" y="126">Min. Lots</tspan>
                                <tspan x="-9.57" y="140">0.01</tspan>
                                <tspan x="0" y="154"></tspan>
                                <tspan x="-32.235" y="168">Commission</tspan>
                                <tspan x="-55.015" y="182">
                                  Commission charged
                                </tspan>
                                <tspan x="0" y="196"></tspan>
                                <tspan x="-102.385" y="210">
                                  Swap-Free Islamic Account Option
                                </tspan>
                              </text>
                              <path
                                id="check"
                                d="M7.81,12.62,6,14.43l5.43,5.43,9.05-9.05L18.67,9l-7.24,7.24Z"
                                transform="translate(77.259 221.57)"
                                fill="#ff0045"
                                fill-rule="evenodd"
                              />
                            </g>
                            <g
                              id="Group_95147"
                              data-name="Group 95147"
                              transform="translate(34.992)"
                            >
                              <g
                                id="Group_33329"
                                data-name="Group 33329"
                                transform="translate(0.001)"
                              >
                                <text
                                  id="_100"
                                  data-name="$100"
                                  transform="translate(55 47)"
                                  fill="#fff"
                                  font-size="48"
                                  font-family="Jubilat-Bold, Jubilat"
                                  font-weight="700"
                                >
                                  <tspan x="-55.248" y="0">$100</tspan>
                                </text>
                              </g>
                              <text
                                id="Minimum_Deposit"
                                data-name="Minimum Deposit"
                                transform="translate(55 73)"
                                fill="#fff"
                                font-size="11"
                                font-family="Poppins-SemiBold, Poppins"
                                font-weight="600"
                              >
                                <tspan x="-49.346" y="0">Minimum Deposit</tspan>
                              </text>
                            </g>
                            <text
                              id="CENT"
                              transform="translate(86.672 160.68)"
                              fill="#fff"
                              font-size="27"
                              font-family="Poppins-SemiBold, Poppins"
                              font-weight="600"
                              letter-spacing="0.1em"
                            >
                              <tspan x="-39.312" y="0">CENT</tspan>
                            </text>
                          </g>
                        </g>
                      </svg>

                      <a class="buy_btn2" href="#">BUY NOW</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
 -->









<section id="our-round">
            <div class="container">
              <div class="row">
                <div class="col-lg-12 col-md-12">
                  <div class="get-about-63">
                   <div class="about-5102" style="text-align: center;">
  <h6>GET TO KNOW ABOUT</h6>
</div>

<div class="our-price" style="text-align: center; margin-top: 10px;">
  <h2>All Our Account Types</h2>
</div>


</div>
</div>
</div>
</div>
</section>

  <div class="container group" style="color: white; display: flex; justify-content: center; text-align: center; gap: 30px; flex-wrap: wrap;">
  <div class="grid-1-5">
    <h2>CLASSIC</h2>
    <hr style="border: none; border-top: 2px solid white; margin: 20px 0;"> 
    <h3><span class="uppercase">50$ to 1000$</span></h3>
    <p>Leverage 500</p>
    <ul style="list-style: none; padding: 0;">
      <li>Min. Lots 0.01</li> 
      <li>No Commissions</li>
      <li>Spreads From 0.2 Pips</li>
    </ul>
    <a href="https://access.kaizenfx.in/register" class="button">Sign Up</a>
  </div>

  <div class="grid-1-5">
    <h2>GOLD</h2>
    <hr style="border: none; border-top: 2px solid white; margin: 20px 0;"> 
    <h3><span class="uppercase">1000$ to 3000$</span></h3>
    <p>Leverage 500</p>
    <ul style="list-style: none; padding: 0;">
      <li>Min. Lots 0.01</li> 
      <li>No Commissions</li>
      <li>Spreads From 0.2 Pips</li>
    </ul>   
    <a href="https://access.kaizenfx.in/register" class="button">Sign Up</a> 
  </div>

  <div class="grid-1-5">
    <h2>PLATINUM</h2>
    <hr style="border: none; border-top: 2px solid white; margin: 20px 0;"> 
    <h3><span class="uppercase">3000$ to 10000$</span></h3>
    <p>Leverage 500</p>
    <ul style="list-style: none; padding: 0;">
      <li>Min. Lots 0.01</li> 
      <li>No Commissions</li>
      <li>Spreads From 0.2 Pips</li>
    </ul> 
    <a href="https://access.kaizenfx.in/register" class="button">Sign Up</a>   
  </div>
</div>

<!--    <div class="grid-1-5">
      <h2>ELITE</h2>
      <hr style="border: none; 
    border-top: 2px solid white; 
    margin: 20px 0; "> 
      <h3><span class="uppercase">10000$ to above</span></h3>
      <p>Leverage 500</p>
      <ul>
        <li>Min. Lots 0.01</li> 
        <li>No Commissions</li>
        <li>Spreads From 0.2 Pips</li>
      </ul> 
      <a href="https://crm.obomarket.com/register?ref=d850iqo6y2nm" class="button">Sign Up</a>   
    </div>-->
   <!-- <div class="grid-1-5">
      <h2>RAW</h2>
      <hr style="border: none; 
    border-top: 2px solid white; 
    margin: 20px 0; "> 
      <h3><span class="uppercase">20000$ to above</span></h3>
      <p>Leverage 500</p>
      <ul>
         <li>Min. Lots 0.01</li> 
        <li>No Commissions</li>
        <li>Spreads From 0.2 Pips</li>
      </ul>
      <a href="https://crm.obomarket.com/register?ref=d850iqo6y2nm" class="button">Sign Up</a>
    </div>  -->  
  </div>



































          <section id="testimonial-pote">
            <div class="slideshow-container">
              <h5 class="text-center">Testimonial</h5>
              <div class="container">
                <section class="regular slider">
                  <div>
                    <div class="box-section text-center">
                      <span class="quote_big_icon"
                        ><i class="fas fa-quote-left"></i
                      ></span>
                      <p class="description">
                        In contrast to other major brokerages, OBO
                        Markets is known for its low commission<br />
                        costs and low margin prices.
                      </p>

                      <div class="testimonial-details">
                        <img
                          src="assets/images/Homepage/New%20Project.png"
                          alt=""
                        />
                        <p class="author">
                          Martin Luther Roy<span><br />Australia</span>
                        </p>
                        <br />
                      </div>
                    </div>
                  </div>

                  <div>
                    <div class="box-section text-center">
                      <span class="quote_big_icon"
                        ><i class="fas fa-quote-left"></i
                      ></span>
                      <p class="description">
                        Kaizenfx provides us with a high-quality
                        service at a reasonable price.<br />
                        I'd like to express my gratitude to the entire kaizenfx team.
                      </p>

                      <div class="testimonial-details">
                        <img src="assets/images/New%20Project%20(11).png" alt="" />
                        <p class="author">
                          James Martin<span><br />Canada</span>
                        </p>
                        <br />
                      </div>
                    </div>
                  </div>

                  <div>
                    <div class="box-section text-center">
                      <span class="quote_big_icon"
                        ><i class="fas fa-quote-left"></i
                      ></span>
                      <p class="description">
                        I've been trading with a Kaizenfx for the
                        past two years. The service is<br />
                        excellent, and appropriate market guidance has been
                        given.
                      </p>

                      <div class="testimonial-details">
                        <img src="assets/images/New%20Project%20(12).png" alt="" />
                        <p class="author">
                          Roy Kena<span><br />USA</span>
                        </p>
                        <br />
                      </div>
                    </div>
                  </div>

                  <div>
                    <div class="box-section text-center">
                      <span class="quote_big_icon"
                        ><i class="fas fa-quote-left"></i
                      ></span>
                      <p class="description">
                        Kaizenfx provides the best trading platform
                        as well as a cutting-edge back<br />
                        office that is easy to use. I applaud your efforts to
                        preserve.
                      </p>

                      <div class="testimonial-details">
                        <img src="assets/images/New%20Project%20(13).png" alt="" />
                        <p class="author">
                          Luther Disosa<span><br />UAE</span>
                        </p>
                        <br />
                      </div>
                    </div>
                  </div>
                </section>
              </div>
            </div>
          </section>
        </div>
      </div>

 <?php  include('footer.php');  ?> 