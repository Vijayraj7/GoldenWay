<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="/assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashoard</title>
    <meta name="description" content>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/tst/goldenlogo.png">
    <!-- All -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/vendor/fonts/boxicons.css">
    <link rel="stylesheet" href="/assets/vendor/css/core.css" class="template-customizer-core-css">
    <link rel="stylesheet" href="/assets/vendor/css/theme-default.css" class="template-customizer-theme-css">
    <link rel="stylesheet" href="/assets/css/demo.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/iconify/2.0.0/iconify.min.js" integrity="sha512-lYMiwcB608+RcqJmP93CMe7b4i9G9QK1RbixsNu4PzMRJMsqr/bUrkXUuFzCNsRUo3IXNUr5hz98lINURv5CNA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="/assets/vendor/libs/apex-charts/apex-charts.css">
    <script src="/assets/vendor/js/helpers.js"></script>
    <script src="/assets/js/config.js"></script>
</head>

<?php
$usercreated = strtotime($v->created_at);
$diffInDays = floor((time() - $usercreated) / (60 * 60 * 24));
$plans = DB::table('customer_plans')->where('csId', $v->id)->where('pstatus', '1')->get();
$isnotExpired = true;
$isExpired = false;
if (count($plans) == 0) {
    // if($diffInDays > 7){
    if (false) {
        $isnotExpired = false;
        $isExpired = true;
    }
}
?>

<body>
    <style>
        html:root {
            /* --brand-color: #f9a826ff */
            --brand-color: #00D094
        }

        html:root {
            --secondary-color: #f9a826ff
        }

        .usdt-alert-ticker {
            width: 100%;
            overflow: hidden;
            background: linear-gradient(90deg, rgba(249, 168, 38, 0.16), rgba(255, 107, 107, 0.14), rgba(249, 168, 38, 0.16));
            border-top: 1px solid rgba(249, 168, 38, 0.35);
            border-bottom: 1px solid rgba(249, 168, 38, 0.35);
            padding: 9px 0;
            position: relative;
            z-index: 10;
        }

        .usdt-alert-track {
            display: flex;
            width: max-content;
            animation: usdtTickerScroll 24s linear infinite;
        }

        .usdt-alert-ticker:hover .usdt-alert-track {
            animation-play-state: paused;
        }

        .usdt-alert-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            padding-right: 48px;
            color: #ffd166;
            font-size: 0.86rem;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .usdt-alert-badge {
            background: #f9a826;
            color: #0b0e17;
            font-size: 0.68rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        @keyframes usdtTickerScroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

    </style>
    @if (!isTest())
    <div class="tradingview-widget-container" style="position: relative; z-index: 2000;">
        <div class="tradingview-widget-container__widget"></div>
        <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
            {
                "symbols": [{
                        "description": "BTC USDT"
                        , "proName": "BINANCE:BTCUSDT"
                    }
                    , {
                        "description": "ETH USDT"
                        , "proName": "BINANCE:ETHUSDT"
                    }
                    , {
                        "description": "SOLO USDT"
                        , "proName": "POLONIEX:SOLOUSDT"
                    }
                    , {
                        "description": "SHIB USDT"
                        , "proName": "BINANCE:SHIBUSDT"
                    }
                    , {
                        "description": "DOGE USDT"
                        , "proName": "BINANCE:DOGEUSDT"
                    }
                    , {
                        "description": "XRP USDT"
                        , "proName": "BINANCE:XRPUSDT"
                    }
                    , {
                        "description": "BNB USDT"
                        , "proName": "BINANCE:BNBUSDT"
                    }
                ]
                , "showSymbolLogo": true
                , "isTransparent": false
                , "height": 100
                , "displayMode": "regular"
                , "colorTheme": "dark"
                , "locale": "en"
            }

        </script>
    </div>
    @endif

    @include('dashboard.dcards.naver', ['r' => 'dashboard'])
    @include('dashboard.dcards.new')
    @include('dashboard.dcards.autopoll')
    @include('dashboard.dcards.autopollwithdraw')
    <!-- TradingView Widget BEGIN -->

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @include('dashboard.dcards.menu', ['r' => 'dashboard'])
            <!-- / Menu -->
            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                @include('dashboard.dcards.nav')
                <!-- / Navbar -->
                <!-- Account Security Alert Ticker -->
                <div class="usdt-alert-ticker" role="region" aria-label="Important Account Security Alert">
                    <div class="usdt-alert-track">
                        <span class="usdt-alert-item">
                            <span class="usdt-alert-badge">Security</span>
                            Security Notice: All customers are strongly advised to use a strong, unique password to keep their accounts secure.
                        </span>
                        <span class="usdt-alert-item">
                            <span class="usdt-alert-badge">Security</span>
                            Security Notice: All customers are strongly advised to use a strong, unique password to keep their accounts secure.
                        </span>
                        <span class="usdt-alert-item">
                            <span class="usdt-alert-badge">Security</span>
                            Security Notice: All customers are strongly advised to use a strong, unique password to keep their accounts secure.
                        </span>
                        <span class="usdt-alert-item">
                            <span class="usdt-alert-badge">Security</span>
                            Security Notice: All customers are strongly advised to use a strong, unique password to keep their accounts secure.
                        </span>
                    </div>
                </div>
                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            @if (false)
                            <!-- if(count($plans) == 0) -->
                            <div class="col-lg-6 mb-4 order-0">
                                <div class="card">
                                    <div class="d-flex align-items-end row">
                                        <div class="col-sm-7">
                                            <div class="card-body">
                                                <h5 class="card-title text-primary">
                                                    Congratulations
                                                    {{ $v->name }} 🎉
                                                </h5>
                                                <p class="mb-4">
                                                    Welcome to our MLM
                                                    community, where every
                                                    step forward is a
                                                    journey to success
                                                    together.
                                                </p>
                                                <!-- <a href="javascript:;"
                                                        class="btn btn-sm btn-outline-primary">View
                                                        Badges</a> -->
                                            </div>
                                        </div>
                                        <div class="col-sm-5 text-center text-sm-left">
                                            <div style="padding-left: 0 !important;" class="card-body pb-0 px-0 px-md-4">
                                                <img src="/assets/img/illustrations/man-with-laptop-light.png" height="140" alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if ($pending > 0)
                            <div class="col-lg-6 mb-4 order-0" style="width: 100% !important;">
                                <div class="card">
                                    <div class="d-flex align-items-end row">
                                        <div class="col-sm-7">
                                            <div class="card-body">
                                                <h5 class="card-title text-primary">
                                                    Transaction
                                                    in process
                                                </h5>
                                                <p class="mb-4">
                                                    Our Team is checking
                                                    your transaction details
                                                </p>
                                                <a href="/dashboard/status/deposit" class="btn btn-sm btn-outline-primary">Check</a>
                                            </div>
                                        </div>
                                        <div class="col-sm-5 text-center text-sm-left">
                                            <div style="padding-left: 0 !important;" class="card-body pb-0 px-0 px-md-4">
                                                <img src="/assets/img/illustrations/man-with-laptop-light.png" height="140" alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            <div class="col-lg-6 col-md-4 order-1" style="width: 100% !important;">
                                <div class="row">
                                    <style>
                                        .col-lg-4 .card {
                                            border-left: 1px solid #f9a826ff;
                                            /* border: 0.1px solid #f9a826ff; */
                                            background-color: #0c2820 !important;
                                        }

                                        .fw-semibold {
                                            /* text-transform: uppercase;
                                                padding: 6px;
                                                background-color: transparent; */
                                            text-shadow: 0.1em 0.1em #000;
                                            /* border: 1px solid #fff;
                                                padding: 6px; */
                                            border-radius: 10px;
                                            color: #ececec !important;
                                        }

                                        .card-title {
                                            color: #f9a826ff !important;
                                        }

                                        .card-title strong {
                                            color: #fff !important;
                                        }

                                        @media (max-width:900px) {
                                            .image-carousel {
                                                height: 200px !important;
                                                /* Adjust height as needed */
                                            }

                                            .image-carousel img {
                                                height: 200px !important;
                                            }
                                        }

                                        .carousel-container {
                                            position: relative;
                                            display: flex;
                                            align-items: center;
                                        }

                                        .controls {
                                            width: 100%;
                                            position: absolute;
                                            display: flex;
                                            padding: 50px;
                                            justify-content: space-between;
                                        }

                                        .prev-btn,
                                        .next-btn {
                                            display: inline-block;
                                            width: 40px;
                                            /* Adjust width as needed */
                                            height: 40px;
                                            /* Adjust height as needed */
                                            line-height: 40px;
                                            /* Adjust line-height to center the icon */
                                            text-align: center;
                                            border-radius: 50%;
                                            /* Make it rounded */
                                            background-color: #0c2820;
                                            /* Background color of the button */
                                            color: #fff !important;
                                            /* Color of the icon */
                                            text-decoration: none;
                                            /* Remove default underline */
                                        }

                                        .prev-btn:hover {
                                            background-color: #00150f;
                                            /* Change background color on hover */
                                        }

                                        .next-btn:hover {
                                            background-color: #00150f;
                                            /* Change background color on hover */
                                        }

                                        .image-carousel {
                                            position: relative;
                                            width: 100%;
                                            height: 500px;
                                            /* Adjust height as needed */
                                        }

                                        .image-carousel img {
                                            position: absolute;
                                            width: 100%;
                                            height: 500px;
                                            top: 0;
                                            left: 0;
                                            opacity: 0;
                                            transition: opacity 1s ease-in-out;
                                            /* Adjust transition duration as needed */
                                        }

                                        .image-carousel img.active {
                                            opacity: 1;
                                        }

                                        .dashboard-top-buttons-row {
                                            display: flex;
                                            justify-content: space-between;
                                            align-items: stretch;
                                            gap: 12px;
                                            width: 100%;
                                            margin-bottom: 20px;
                                        }

                                        .dashboard-top-buttons-row .shr-referral {
                                            flex: 1;
                                            margin: 0 !important;
                                            display: inline-flex !important;
                                            align-items: center !important;
                                            justify-content: center !important;
                                            text-align: center;
                                            min-height: 48px;
                                            padding: 8px 12px !important;
                                            font-size: 13px !important;
                                            font-weight: 600 !important;
                                            line-height: 1.2 !important;
                                            color: #000;
                                            border: 1px solid var(--secondary-color) !important;
                                            border-radius: 8px !important;
                                            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15) !important;
                                            background-color: #fff !important;
                                            transition: all 0.3s ease !important;
                                        }

                                        .dashboard-top-buttons-row .shr-referral:hover {
                                            color: #fff !important;
                                            border-color: var(--secondary-color) !important;
                                            background-color: transparent !important;
                                            box-shadow: 0 4px 15px rgba(249, 168, 38, 0.35) !important;
                                            transform: translateY(-1px);
                                        }

                                        @media (max-width: 576px) {
                                            .dashboard-top-buttons-row {
                                                gap: 8px;
                                            }
                                            .dashboard-top-buttons-row .shr-referral {
                                                font-size: 11px !important;
                                                padding: 6px 8px !important;
                                                min-height: 40px;
                                                border-radius: 6px !important;
                                            }
                                        }

                                    </style>
                                    <div style="margin-bottom: 15px;" class="col-lg-12 col-md-12 col-12 mb-12">
                                        <div class="dashboard-top-buttons-row">
                                            @if(isAdmin())
                                            <a href="/admin" class="btn btn-light shr-referral">
                                                Admin
                                            </a>
                                            @endif
                                            <a href="/dashboard/reftree/{{$v->id}}" class="btn btn-light shr-referral">
                                                Community
                                            </a>

                                            @if(true)
                                            <a id="downldapp_pdf" href="/apk/goldenway.apk" download="goldenway.apk" target="_blank" class="btn btn-light shr-referral">
                                                Download App
                                            </a>
                                            @endif


                                            @if(true)
                                            <a id="downldapp_pdf" href="/pdf/goldenway.pdf" download="goldenway.pdf" target="_blank" class="btn btn-light shr-referral">
                                                Pdf
                                            </a>
                                            @endif

                                            @if (DB::table('customer_subs')->where('csId', $v->id)->sum('sub_amount') > 0)
                                            <button type="button" id="shcopyButton" class="btn btn-light shr-referral" data-bs-toggle="modal" data-bs-target="#referralDirectionModal">
                                                Share Referral
                                            </button>
                                            @endif
                                        </div>

                                        <script>
                                            var isandroid = true;
                                            try {
                                                FlutterBridge.postMessage('ss:sc');
                                            } catch (e) {
                                                var isandroid = false;
                                            }
                                            if (isandroid) {
                                                document.getElementById('downldapp_btn').style.display = 'none';
                                            }
                                        </script>

                                        <?php
                                        // URL encode the parameter values
                                        $text = urlencode('https://' . $_SERVER['HTTP_HOST'] . '/register?ref=' . $v->id . '&name=' . $v->name);
                                        
                                        // Construct the WhatsApp message link
                                        $whatsappLink = 'whatsapp://send?text=' . $text;
                                        ?>
                                        @if (DB::table('customer_subs')->where('csId', $v->id)->sum('sub_amount') > 0)
                                        <!-- Referral Direction Modal -->
                                        <div class="modal fade" id="referralDirectionModal" tabindex="-1" aria-hidden="true" style="z-index:2000;">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content" style="padding: 1.5rem; background-color: #111; color: #fff; border-radius: 15px;">
                                                    <div class="modal-header" style="border-bottom:none;">
                                                        <h5 class="modal-title">Select Referral Direction</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Choose which side to send your referral link:</p>
                                                    </div>
                                                    <div class="modal-footer" style="border-top:none;">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="button" class="btn btn-primary" style="background-color: #8d6900; border-color: #8d6900;" onclick="shareReferralWithDirection('left', '{{ $v->id }}', '{{ $v->name }}')">Left</button>
                                                        <button type="button" class="btn btn-success" style="background-color: #8d6900; border-color: #8d6900;" onclick="shareReferralWithDirection('right', '{{ $v->id }}', '{{ $v->name }}')">Right</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <script>
                                            function shareReferralWithDirection(direction, userId, userName) {
                                                var url = "https://" + window.location.host + "/register?ref=" + userId + "&dir=" + direction + "&name=" + userName;

                                                navigator.clipboard.writeText(url)
                                                    .then(function() {
                                                        alert('Referral link copied to clipboard!');
                                                        var modal = bootstrap.Modal.getInstance(document.getElementById('referralDirectionModal'));
                                                        modal.hide();
                                                    })
                                                    .catch(function(error) {
                                                        console.error('Could not copy URL: ', error);
                                                        alert('Could not copy URL. Please try again.');
                                                    });
                                            }
                                        </script>
                                        @endif
                                    </div>

                                        <div class="gotos" style= justify-content: end;">


                                            @if (false)
                                            <a id="downldapp_btn" href="/dashboard/lott" style="margin-right: 20px;" target="_blank" class="btn btn-light shr-referral">
                                                GWI Bot
                                            </a>
                                            @endif

                                            @if (false)
                                            <a href="/admin" class="btn btn-light shr-referral">
                                                Admin
                                            </a>
                                            @endif

                                        </div>

                                        <div class="carousel-container" style="display: none !important;">
                                            <div class="image-carousel">
                                                <!-- <img class="active" src="/bcks/androd1.jpeg" alt="Image 1"> -->
                                                <!-- <img src="/bcks/ind152.jpg" alt="Image 1"> -->
                                                <!-- <img src="/bcks/min10dashposter.png" alt="Image 2"> -->
                                                <!-- <img src="/bcks/refdashposter2.png" alt="Image 2"> -->
                                                <img class="active" src="/bcks/mindashposterlast.png" alt="Image 2">
                                                <!-- <img src="/bcks/androd2.jpeg" alt="Image 2"> -->
                                                <!-- <img src="/bcks/androd3.jpeg" alt="Image 3"> -->
                                                <!-- <img src="/bcks/androd4.jpeg" alt="Image 1"> -->
                                                <!-- <img src="/bcks/androd5.jpeg" alt="Image 2"> -->
                                                <!-- Add more images as needed -->
                                            </div>
                                            <!-- <div class="controls">
                                                <a href="#" onclick="showPreviousImage()" class="prev-btn arrow-button">
                                                <i class='bx bx-chevron-left'></i>
                                              </a>
                                              <a href="#" onclick="showNextImage()" class="next-btn arrow-button">
                                                <i class='bx bx-chevron-right'></i>
                                              </a>
                                            </div> -->
                                        </div>

                                        <script>
                                            const images = document.querySelectorAll('.image-carousel img');
                                            let currentIndex = 0;

                                            function showNextImage() {
                                                images[currentIndex].classList.remove('active');
                                                currentIndex = (currentIndex + 1) % images.length;
                                                images[currentIndex].classList.add('active');
                                            }

                                            function showPreviousImage() {
                                                images[currentIndex].classList.remove('active');
                                                currentIndex = (currentIndex - 1 + images.length) % images.length;
                                                images[currentIndex].classList.add('active');
                                            }

                                            setInterval(showNextImage, 15000); // Adjust interval time as needed (in milliseconds)

                                        </script>


                                        <!-- lotie 800sec animation -->
                                        <div id="ind_day" style="display: none; position: absolute; right:0; bottom:0; z-index: 4000;">
                                            <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script>

                                            <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script>

                                            <dotlottie-player src="https://lottie.host/ea22011b-d4cd-478a-aebc-dd5faf5d2b57/lsFR5H06MR.json" background="transparent" speed="1" style="width: 300px; height: 300px;" loop autoplay></dotlottie-player>

                                        </div>

                                        <script>
                                            // Wait for the DOM to fully load
                                            window.onload = function() {
                                                // Set a timeout to hide the element after 5 seconds (5000 milliseconds)
                                                setTimeout(function() {
                                                    document.getElementById('ind_day').style.display = 'none';
                                                }, 15000);
                                            };

                                        </script>


                                        @include('dashboard.dcards.otpverify')

                                        @include('dashboard.dcards.miner')


                                    </div>
                                    <style>
                                        .card-body .fw-semibold {
                                            font-size: 23px !important;
                                        }

                                        .card-body .card-title {
                                            font-size: 15px !important;
                                        }

                                        .card-body .card-title span {
                                            color: #fff !important;
                                            font-size: 14px !important;
                                            padding-left: 7px;
                                            /* color: yellow !important; */
                                            /* font-size: 18px !important; */
                                        }

                                        .card-body .text-success {
                                            font-size: 9px !important;
                                        }

                                        .withdrawn-title {
                                            color: #fff;
                                            font-size: 15px !important;
                                        }

                                        .withdrawn-title strong {
                                            color: #f9a826ff;
                                            font-weight: 700px;
                                        }

                                        .numberx {
                                            font-size: 24px;
                                            font-weight: bold;
                                            animation: count 2s ease-out forwards;
                                        }

                                        @keyframes count {
                                            from {
                                                content: '0';
                                            }

                                            to {
                                                content: '100';
                                                /* Change this value to the desired final number */
                                            }
                                        }

                                        .card-body .align-items-center {
                                            border-bottom: 1px dotted rgba(249, 168, 38, 0.2);
                                            padding-bottom: 0px;
                                        }

                                        .card-body .card-title .wlt {
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                        }

                                        .card-body .card-title .wlt img {
                                            height: 20px;
                                            width: 20px;
                                        }

                                        .balanc {
                                            font-size: 13px !important;
                                            color: rgb(95, 179, 248) !important;
                                        }

                                        .notxtsh {
                                            color: transparent !important;
                                            text-shadow: none !important;
                                        }

                                        /* Modern Responsive Dashboard Grid */
                                        .dashboard-grid {
                                            display: grid;
                                            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                                            gap: 24px;
                                            margin-bottom: 40px;
                                            width: 100%;
                                        }

                                        @media (max-width: 576px) {
                                            .dashboard-grid {
                                            }
                                            .card-body .fw-semibold {
                                                font-size: 16px !important;
                                            }
                                            .premium-card .card-title.h3-large {
                                                font-size: 18px !important;
                                            }
                                            .premium-card .crd-title {
                                                font-size: 10px !important;
                                            }
                                            .card-body .card-title {
                                                font-size: 11px !important;
                                            }
                                            .card-body .card-title span {
                                                font-size: 9px !important;
                                            }
                                            .numberx {
                                                font-size: 16px !important;
                                            }
                                            .withdrawn-title {
                                                font-size: 11px !important;
                                            }
                                            .balanc, .premium-card .balanc {
                                                font-size: 9px !important;
                                            }
                                        }

                                        @media (max-width: 1199px) {
                                            .wallet-grid-card {
                                                grid-column: span 2;
                                            }
                                        }

                                        @media (max-width: 950px) {
                                            .wallet-grid-card {
                                                grid-column: span 2 !important;
                                            }
                                        }

                                        @media (max-width: 750px) {
                                            .top-dashboard-grid {
                                                grid-template-columns: 1fr !important;
                                            }
                                            .wallet-grid-card {
                                                grid-column: span 1 !important;
                                            }
                                            .card-body .fw-semibold {
                                                font-size: 19px !important;
                                            }
                                            .premium-card .card-title.h3-large {
                                                font-size: 21px !important;
                                            }
                                            .premium-card .crd-title {
                                                font-size: 12px !important;
                                            }
                                            .card-body .card-title {
                                                font-size: 13px !important;
                                            }
                                            .card-body .card-title span {
                                                font-size: 11px !important;
                                            }
                                            .numberx {
                                                font-size: 20px !important;
                                            }
                                            .withdrawn-title {
                                                font-size: 13px !important;
                                            }
                                            .balanc, .premium-card .balanc {
                                                font-size: 10px !important;
                                            }
                                            .premium-btn {
                                                font-size: 11px !important;
                                                padding: 8px 12px !important;
                                            }
                                        }

                                        @media (max-width: 950px) {
                                            .wallet-grid-card {
                                                grid-column: span 2 !important;
                                            }
                                        }

                                        @media (max-width: 750px) {
                                            .top-dashboard-grid {
                                                grid-template-columns: 1fr !important;
                                            }
                                            .wallet-grid-card {
                                                grid-column: span 1 !important;
                                            }
                                            .card-body .fw-semibold {
                                                font-size: 19px !important;
                                            }
                                            .premium-card .card-title.h3-large {
                                                font-size: 21px !important;
                                            }
                                            .premium-card .crd-title {
                                                font-size: 12px !important;
                                            }
                                            .card-body .card-title {
                                                font-size: 13px !important;
                                            }
                                            .card-body .card-title span {
                                                font-size: 11px !important;
                                            }
                                            .numberx {
                                                font-size: 20px !important;
                                            }
                                            .withdrawn-title {
                                                font-size: 13px !important;
                                            }
                                            .balanc, .premium-card .balanc {
                                                font-size: 10px !important;
                                            }
                                            .premium-btn {
                                                font-size: 11px !important;
                                                padding: 8px 12px !important;
                                            }
                                        }

                                        /* Premium Glassmorphic Cards */
                                        .premium-card {
                                            background: linear-gradient(135deg, #071f17, #0c2820) !important;
                                            border: 1px solid rgba(249, 168, 38, 0.12) !important;
                                            border-radius: 16px !important;
                                            box-shadow: 0 8px 26px 0 rgba(0, 0, 0, 0.3) !important;
                                            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1) !important;
                                            position: relative;
                                            z-index: 1;
                                        }

                                        .premium-card:hover,
                                        .premium-card:focus-within {
                                            z-index: 100 !important;
                                        }

                                        .premium-card .dropdown-menu {
                                            z-index: 1060 !important;
                                        }

                                        .premium-card::before {
                                            content: '';
                                            position: absolute;
                                            top: 0;
                                            left: 0;
                                            width: 100%;
                                            height: 100%;
                                            background: linear-gradient(135deg, rgba(249, 168, 38, 0.05), transparent 60%);
                                            pointer-events: none;
                                            transition: opacity 0.4s ease;
                                            opacity: 0;
                                            border-radius: inherit;
                                        }

                                        .premium-card:hover {
                                            transform: translateY(-6px);
                                            border-color: rgba(249, 168, 38, 0.45) !important;
                                            box-shadow: 0 14px 35px 0 rgba(249, 168, 38, 0.15) !important;
                                        }

                                        .premium-card:hover::before {
                                            opacity: 1;
                                        }

                                        /* Premium Icon Rings */
                                        .premium-card .wlt {
                                            background: rgba(249, 168, 38, 0.1) !important;
                                            border: 1px solid rgba(249, 168, 38, 0.2) !important;
                                            border-radius: 50% !important;
                                            width: 42px !important;
                                            height: 42px !important;
                                            display: flex !important;
                                            align-items: center !important;
                                            justify-content: center !important;
                                            transition: all 0.3s ease !important;
                                            box-shadow: 0 0 10px rgba(249, 168, 38, 0.05) !important;
                                        }

                                        .premium-card:hover .wlt {
                                            background: rgba(249, 168, 38, 0.2) !important;
                                            transform: scale(1.1) rotate(5deg);
                                            box-shadow: 0 0 15px rgba(249, 168, 38, 0.2) !important;
                                        }

                                        .premium-card .wlt img {
                                            height: 22px !important;
                                            width: 22px !important;
                                            object-fit: contain !important;
                                        }

                                        /* Glow-text for large numbers */
                                        .premium-card .card-title.h3-large {
                                            font-size: 26px !important;
                                            font-weight: 700 !important;
                                            background: linear-gradient(90deg, #ffffff, #f1f5f9);
                                            -webkit-background-clip: text;
                                            -webkit-text-fill-color: transparent;
                                            margin-bottom: 4px !important;
                                            text-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
                                        }

                                        .premium-card .crd-title {
                                            font-size: 14px !important;
                                            font-weight: 600 !important;
                                            color: rgba(255, 255, 255, 0.7) !important;
                                            letter-spacing: 0.5px;
                                            text-transform: uppercase;
                                        }

                                        .premium-card .balanc {
                                            font-size: 11px !important;
                                            font-weight: 600 !important;
                                            color: #f9a826ff !important;
                                            text-transform: uppercase;
                                            letter-spacing: 1px;
                                        }

                                        /* Clean Premium Buttons */
                                        .premium-btn {
                                            background: linear-gradient(135deg, #a78200, #8d6900) !important;
                                            border: none !important;
                                            color: #fff !important;
                                            padding: 10px 18px !important;
                                            font-size: 13px !important;
                                            font-weight: 600 !important;
                                            border-radius: 8px !important;
                                            box-shadow: 0 4px 12px rgba(141, 105, 0, 0.25) !important;
                                            transition: all 0.3s ease !important;
                                        }

                                        .premium-btn:hover {
                                            background: linear-gradient(135deg, #c59b00, #a78200) !important;
                                            transform: translateY(-2px) !important;
                                            box-shadow: 0 6px 16px rgba(141, 105, 0, 0.4) !important;
                                        }

                                        .premium-btn:active {
                                            transform: translateY(0) !important;
                                        }

                                    </style>

                                    <div class="dashboard-grid-container" style="container-type: inline-size; width: 100%;">
                                        @php
                                            if (!isset($get_gradient_color)) {
                                                $get_gradient_color = function($percentage) {
                                                    $stops = [
                                                        ['p' => 0.0, 'r' => 0, 'g' => 208, 'b' => 148],
                                                        ['p' => 33.33, 'r' => 255, 'g' => 215, 'b' => 0],
                                                        ['p' => 66.67, 'r' => 249, 'g' => 168, 'b' => 38],
                                                        ['p' => 100.0, 'r' => 185, 'g' => 28, 'b' => 28]
                                                    ];
                                                    if ($percentage <= 0) return '#00D094';
                                                    if ($percentage >= 100) return '#b91c1c';
                                                    for ($i = 0; $i < count($stops) - 1; $i++) {
                                                        $curr = $stops[$i];
                                                        $next = $stops[$i+1];
                                                        if ($percentage >= $curr['p'] && $percentage <= $next['p']) {
                                                            $diff = $next['p'] - $curr['p'];
                                                            $factor = ($percentage - $curr['p']) / $diff;
                                                            $r = round($curr['r'] + ($next['r'] - $curr['r']) * $factor);
                                                            $g = round($curr['g'] + ($next['g'] - $curr['g']) * $factor);
                                                            $b = round($curr['b'] + ($next['b'] - $curr['b']) * $factor);
                                                            return sprintf("#%02x%02x%02x", $r, $g, $b);
                                                        }
                                                    }
                                                    return '#b91c1c';
                                                };
                                            }

                                            $totplanafterdiamond = DB::table('customer_plans')
                                                ->where('pstatus', '1')
                                                ->where('csId', $v->id)
                                                ->where('created_at', '>=', \Carbon\Carbon::create(2024, 8, 13))
                                                ->get()
                                                ->sum('pamount');
                                        @endphp
                                        <div class="dashboard-grid top-dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); margin-bottom: 30px;">
                                            <!-- Subscription Card 1 -->
                                            <div class="card premium-card" style="height: 100%;">
                                                <div class="card-body" style="display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                                                    <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                                                        <div>
                                                            @php
                                                            $sub_amount = (float) DB::table('customer_subs')->where('csId', $v->id)->sum('sub_amount');
                                                            @endphp
                                                            <div style="flex-direction: column;" class="card-title d-flex align-items-center justify-content-around">
                                                                <div style="display: flex; align-items: center; gap: 8px;">
                                                                    <div class="wlt">
                                                                        <img style="border-radius: 100px;" src="/tst/goldenlogo.png" alt="chart success" class="rounded">
                                                                    </div>
                                                                    <div>
                                                                        <span class="crd-title" style="display: block;">Your Subscription</span>
                                                                        <h3 class="card-title h3-large">
                                                                            {{ number_format($sub_amount, 2) }}
                                                                            <span style="font-size: 14px; font-weight: 600; color: #f9a826 !important; padding-left: 2px;">USDT</span>
                                                                        </h3>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div style="margin-top: 15px; display: flex; flex-direction: column; gap: 8px; padding: 0 10px; width: 100%;">
                                                                <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.03); border: 1px solid rgba(249, 168, 38, 0.15); padding: 8px 12px; border-radius: 10px; box-shadow: inset 0 0 8px rgba(0,0,0,0.2);">
                                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                                        <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #ffd700;"></div>
                                                                        <span class="crd-title" style="font-size: 11px !important; font-weight: 600; color: rgba(255,255,255,0.7) !important; letter-spacing: 0.5px; text-transform: uppercase;">Max Stake</span>
                                                                    </div>
                                                                    <h6 class="card-title" style="margin-bottom: 0px !important; font-weight: 700; color: #fff !important; font-size: 13px !important; text-shadow: none !important;">
                                                                        {{ number_format($sub_amount * 10, 2) }}
                                                                        <span style="color: #f9a826; font-weight: 600; font-size: 11px;">USDT</span>
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div style="border-bottom: none !important; padding-top: 15px !important; margin-top: 15px !important; margin-bottom: 0px !important;" class="card-title d-flex align-items-center justify-content-center">
                                                        <button type="button" onclick="openSubscribeModal()" style="width: 100%;" class="btn premium-btn">
                                                            Subscribe
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Subscription Card 2 -->
                                            <div class="card premium-card" style="height: 100%;">
                                                <div class="card-body" style="display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                                                    <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                                                        <div>
                                                            @php
                                                            $total_poll_amount = Schema::hasTable('customer_autopolls') ? (float) DB::table('customer_autopolls')->where('csId', $v->id)->where('status', 'completed')->sum('poll_amount') : 0.0;
                                                            $total_poll_earned = Schema::hasTable('customer_poll_transactions') ? (float) DB::table('customer_poll_transactions')->where('csId', $v->id)->where('tType', 'pollincome')->where('tamount', '>', 0)->sum('tamount') : 0.0;
                                                            $total_poll_withdrawn = DB::table('customer_withdraws')->where('csId', $v->id)->where('pname', 'pollincome')->where('status', '1')->select(DB::raw('SUM(amount + fuel) as total'))->first()->total ?? 0.0;
                                                            $total_poll_pending = DB::table('customer_withdraws')->where('csId', $v->id)->where('pname', 'pollincome')->where('status', '0')->select(DB::raw('SUM(amount + fuel) as total'))->first()->total ?? 0.0;
                                                            $is_3x_complete = ($total_poll_amount > 0 && $total_poll_earned >= 3 * $total_poll_amount);
                                                            $max_cap = 3 * $total_poll_amount;
                                                            $progress_percentage = $max_cap > 0 ? min(100, ($total_poll_earned / $max_cap) * 100) : 0;
                                                            @endphp
                                                            <div style="flex-direction: column;" class="card-title d-flex align-items-center justify-content-around">
                                                                <div style="display: flex; align-items: center; gap: 8px;">
                                                                    <div class="wlt">
                                                                        <img style="border-radius: 100px;" src="/tst/goldenlogo.png" alt="chart success" class="rounded">
                                                                    </div>
                                                                    <div>
                                                                        <span class="crd-title" style="display: block;">Auto Poll</span>
                                                                        <h3 class="card-title h3-large">
                                                                            {{ number_format($total_poll_amount, 2) }} <span style="font-size: 14px; font-weight: 600; color: #f9a826 !important; padding-left: 2px;">USDT</span>
                                                                        </h3>
                                                                        @if($is_3x_complete)
                                                                        <div style="margin-top: 4px;">
                                                                            <span style="font-size: 10px; font-weight: 700; color: #00D094; padding: 2px 8px; border-radius: 12px; background-color: rgba(0, 208, 148, 0.1); border: 1px solid rgba(0, 208, 148, 0.3); display: inline-flex; align-items: center; gap: 4px;">
                                                                                <i class="bx bxs-check-shield" style="font-size: 12px;"></i> 3X Complete
                                                                            </span>
                                                                        </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                @if ($totplanafterdiamond >= 1000 && false)
                                                                <div style="display: flex; align-items: center; margin-top: 8px;">
                                                                    <span class="crd-title" style="margin-right: 4px; font-size:11px !important;"></span>
                                                                    <h3 class="card-title" style="color:rgb(255, 0, 255) !important; margin-bottom: 0px !important; font-weight:600; font-size:15px !important;">
                                                                        @if ($totplanafterdiamond >= 10000)
                                                                        Diamond 4
                                                                        @elseif($totplanafterdiamond >= 5000)
                                                                        Diamond 3
                                                                        @elseif($totplanafterdiamond >= 3000)
                                                                        Diamond 2
                                                                        @elseif($totplanafterdiamond >= 1000)
                                                                        Diamond 1
                                                                        @endif
                                                                    </h3>
                                                                </div>
                                                                @endif
                                                            </div>
                                                            <div style="margin-top: 15px; display: flex; flex-direction: column; gap: 8px; padding: 0 10px; width: 100%;">
                                                                <!-- You Got -->
                                                                <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.03); border: 1px solid rgba(249, 168, 38, 0.15); padding: 8px 12px; border-radius: 10px; box-shadow: inset 0 0 8px rgba(0,0,0,0.2);">
                                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                                        <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #3b82f6;"></div>
                                                                        <span class="crd-title" style="font-size: 11px !important; font-weight: 600; color: rgba(255,255,255,0.7) !important; letter-spacing: 0.5px; text-transform: uppercase;">You Got</span>
                                                                    </div>
                                                                    <h6 class="card-title" style="margin-bottom: 0px !important; font-weight: 700; color: #fff !important; font-size: 13px !important; text-shadow: none !important;">
                                                                        {{ number_format($total_poll_earned, 2) }}
                                                                        <span style="color: #f9a826; font-weight: 600; font-size: 11px;">USDT</span>
                                                                    </h6>
                                                                </div>

                                                                <!-- Withdrawn -->
                                                                <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.03); border: 1px solid rgba(249, 168, 38, 0.15); padding: 8px 12px; border-radius: 10px; box-shadow: inset 0 0 8px rgba(0,0,0,0.2);">
                                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                                        <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #00D094;"></div>
                                                                        <span class="crd-title" style="font-size: 11px !important; font-weight: 600; color: rgba(255,255,255,0.7) !important; letter-spacing: 0.5px; text-transform: uppercase;">Withdrawn</span>
                                                                    </div>
                                                                    <h6 class="card-title" style="margin-bottom: 0px !important; font-weight: 700; color: #00D094 !important; font-size: 13px !important; text-shadow: none !important;">
                                                                        {{ number_format($total_poll_withdrawn, 2) }}
                                                                        <span style="color: #f9a826; font-weight: 600; font-size: 11px;">USDT</span>
                                                                    </h6>
                                                                </div>

                                                                <!-- Pending -->
                                                                @if($total_poll_pending > 0)
                                                                <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.03); border: 1px solid rgba(249, 168, 38, 0.15); padding: 8px 12px; border-radius: 10px; box-shadow: inset 0 0 8px rgba(0,0,0,0.2);">
                                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                                        <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #f9a826;"></div>
                                                                        <span class="crd-title" style="font-size: 11px !important; font-weight: 600; color: rgba(255,255,255,0.7) !important; letter-spacing: 0.5px; text-transform: uppercase;">Pending</span>
                                                                    </div>
                                                                    <h6 class="card-title" style="margin-bottom: 0px !important; font-weight: 700; color: #f9a826 !important; font-size: 13px !important; text-shadow: none !important;">
                                                                        {{ number_format($total_poll_pending, 2) }}
                                                                        <span style="color: #f9a826; font-weight: 600; font-size: 11px;">USDT</span>
                                                                    </h6>
                                                                </div>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <!-- 3X Cap Progress Linear Design -->
                                                        @php
                                                             $poll_progress_text = number_format($progress_percentage, 1) . '%';
                                                             $poll_progress_color = $get_gradient_color($progress_percentage);
                                                             if ($progress_percentage >= 100) {
                                                                 $poll_progress_text = 'Completed';
                                                             }
                                                        @endphp
                                                        <div class="w-100" style="margin-top: 15px; margin-bottom: 5px; padding: 0 15px;">
                                                            <div style="display: flex; align-items: center; gap: 10px; width: 100%; margin-bottom: 5px;">
                                                                <span style="font-size: 11px; color: rgba(255,255,255,0.7); white-space: nowrap; font-weight: 600;">3X Progress</span>
                                                                <div style="flex: 1; height: 10px; background-color: #222; border-radius: 10px; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.05);">
                                                                    <div style="width: {{ $progress_percentage }}%; height: 100%; background: linear-gradient(90deg, #00D094, #ffd700, #f9a826, #b91c1c) no-repeat; background-size: {{ $progress_percentage > 0 ? (100 / $progress_percentage) * 100 : 100 }}% 100%; border-radius: 10px; transition: width 0.5s ease-in-out;"></div>
                                                                </div>
                                                                <span style="font-size: 11px; font-weight: 700; color: {{ $poll_progress_color }}; white-space: nowrap; min-width: 60px; text-align: right;">{{ $poll_progress_text }}</span>
                                                            </div>
                                                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px; font-size: 10px; color: rgba(255,255,255,0.5);">
                                                                <span>Earned: {{ number_format($total_poll_earned, 2) }} U</span>
                                                                <span>Limit: {{ number_format($max_cap, 2) }} U</span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div style="border-bottom: none !important; padding-top: 15px !important; margin-top: 15px !important; margin-bottom: 0px !important; gap: 10px; display: flex; width: 100%;" class="card-title d-flex align-items-center justify-content-center">
                                                         <button type="button" onclick="openAutopollModal()" style="flex: 1; padding: 10px;" class="btn premium-btn">
                                                             Add Auto Poll
                                                         </button>
                                                         <div class="dropdown" style="flex: 1; display: flex;">
                                                             <button class="btn premium-btn dropdown-toggle" type="button" id="autopollActionDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="width: 100%; padding: 10px;">
                                                                 Withdraw
                                                             </button>
                                                             <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="autopollActionDropdown" style="background-color: #0c2820; border: 1px solid rgba(249, 168, 38, 0.25); min-width: 100%;">
                                                                 <li><a class="dropdown-item text-white" href="#" onclick="openAutopollWithdrawModal()">Withdraw to Wallet</a></li>
                                                                 <li><a class="dropdown-item text-white" href="/dashboard/withdraw/trnsfrpoll">Internal Transfer</a></li>
                                                                 <li><hr class="dropdown-divider" style="border-top: 1px solid rgba(249, 168, 38, 0.15);"></li>
                                                                 <li><a class="dropdown-item text-white" href="/dashboard/status/withdraw?typ=trnsfrpoll">Transfer History</a></li>
                                                             </ul>
                                                         </div>
                                                     </div>
                                                </div>
                                            </div>

                                            @include('dashboard.dcards.wallet', ['snd' => true, 'small' => true, 'only_card' => true])
                                        </div>
                                    </div>

                                    <div class="dashboard-grid">
                                        <!-- Card 1: Stake Amount -->
                                        <div class="card premium-card" style="height: 100%;">
                                            <div class="card-body" style="display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                                                <div>
                                                    <div class="card-title d-flex align-items-center justify-content-between">
                                                        <div style="display: flex; align-items: center; gap: 8px;">
                                                            <div class="wlt">
                                                                <img src="/tst/goldenlogo.png" alt="chart success" class="rounded">
                                                            </div>
                                                            <span class="crd-title">Stake Amount</span>
                                                        </div>
                                                        <div class="dropdown">
                                                            <button class="btn p-0 text-white" type="button" id="cardOptStake" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="bx bx-dots-vertical-rounded" style="font-size: 20px;"></i>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOptStake" style="background-color: #0c2820; border: 1px solid rgba(249, 168, 38, 0.25);">
                                                                <a class="dropdown-item text-white" href="/dashboard/status/deposit">View</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <span style="display: none !important;" class="balanc mb-1">Balance</span>
                                                    <h3 class="card-title h3-large">
                                                        {{ $capital }}
                                                        <span style="font-size: 14px; font-weight: 600; color: #f9a826;">USDT</span>
                                                    </h3>
                                                    <small class="text-success fw-semibold d-flex align-items-center gap-1">
                                                        <i class="bx bx-up-arrow-alt" style="font-size: 16px;"></i>
                                                        <span>+0.5%</span>
                                                    </small>

                                                    @php
                                                        $sub_amount = (float) DB::table('customer_subs')->where('csId', $v->id)->sum('sub_amount');
                                                        $total_sub_earned = (float) DB::table('customer_transactions')->where('csId', $v->id)->where('wStatus', '0')->sum('tAmount');
                                                        $total_sub_earned = max(0.0, $total_sub_earned);
                                                        $staked_amount = (float) DB::table('customer_plans')->where('csId', $v->id)->where('pstatus', '1')->sum('pamount');
                                                        $max_sub_cap = 2 * $staked_amount;
                                                        $sub_progress_percentage = $max_sub_cap > 0 ? min(100, ($total_sub_earned / $max_sub_cap) * 100) : 0;
                                                        $is_2x_complete = ($max_sub_cap > 0 && $total_sub_earned >= $max_sub_cap);

                                                        $sub_progress_text = number_format($sub_progress_percentage, 1) . '%';
                                                        $sub_progress_color = $get_gradient_color($sub_progress_percentage);
                                                        if ($sub_progress_percentage >= 100) {
                                                            $sub_progress_text = 'Completed';
                                                        }
                                                    @endphp

                                                    <!-- Max Stake Design -->
                                                    <div style="margin-top: 15px; display: flex; flex-direction: column; gap: 8px; width: 100%;">
                                                        <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.03); border: 1px solid rgba(249, 168, 38, 0.15); padding: 8px 12px; border-radius: 10px; box-shadow: inset 0 0 8px rgba(0,0,0,0.2);">
                                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                                <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #ffd700;"></div>
                                                                <span class="crd-title" style="font-size: 11px !important; font-weight: 600; color: rgba(255,255,255,0.7) !important; letter-spacing: 0.5px; text-transform: uppercase;">Max Stake</span>
                                                            </div>
                                                            <h6 class="card-title" style="margin-bottom: 0px !important; font-weight: 700; color: #fff !important; font-size: 13px !important; text-shadow: none !important;">
                                                                {{ number_format($sub_amount * 10, 2) }}
                                                                <span style="color: #f9a826; font-weight: 600; font-size: 11px;">USDT</span>
                                                            </h6>
                                                        </div>
                                                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0 4px; font-size: 10px; color: rgba(255,255,255,0.6);">
                                                            <span>Staked: <strong style="color: #ffd700;">{{ number_format($staked_amount, 2) }}</strong> USDT</span>
                                                            <span>Remaining: <strong style="color: #00D094;">{{ number_format(max(0, ($sub_amount * 10) - $staked_amount), 2) }}</strong> USDT</span>
                                                        </div>
                                                    </div>

                                                    <!-- Stake Progress (2X Progress) -->
                                                    <div class="w-100" style="margin-top: 15px; margin-bottom: 5px;">
                                                        <div style="display: flex; align-items: center; gap: 10px; width: 100%; margin-bottom: 5px;">
                                                            <span style="font-size: 11px; color: rgba(255,255,255,0.7); white-space: nowrap; font-weight: 600;">
                                                                2X Progress
                                                                @if($is_2x_complete)
                                                                <span style="font-size: 9px; font-weight: 700; color: #3b82f6; padding: 1px 6px; border-radius: 10px; background-color: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); margin-left: 5px; display: inline-flex; align-items: center; gap: 2px;">
                                                                    <i class="bx bxs-check-shield" style="font-size: 10px;"></i> Complete
                                                                </span>
                                                                @endif
                                                            </span>
                                                            <div style="flex: 1; height: 10px; background-color: #222; border-radius: 10px; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.05);">
                                                                <div style="width: {{ $sub_progress_percentage }}%; height: 100%; background: linear-gradient(90deg, #00D094, #ffd700, #f9a826, #b91c1c) no-repeat; background-size: {{ $sub_progress_percentage > 0 ? (100 / $sub_progress_percentage) * 100 : 100 }}% 100%; border-radius: 10px; transition: width 0.5s ease-in-out;"></div>
                                                            </div>
                                                            <span style="font-size: 11px; font-weight: 700; color: {{ $sub_progress_color }}; white-space: nowrap; min-width: 60px; text-align: right;">{{ $sub_progress_text }}</span>
                                                        </div>
                                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px; font-size: 10px; color: rgba(255,255,255,0.5);">
                                                            <span>Earned: {{ number_format($total_sub_earned, 2) }} U</span>
                                                            <span>Limit: {{ number_format($max_sub_cap, 2) }} U</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                @if($sub_amount > 0)
                                                <div style="margin-top: 15px;">
                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#modalCenter" onclick="onModalSilver()" class="btn premium-btn w-100">
                                                        Stake Now
                                                    </button>
                                                </div>
                                                @endif
                                            </div>
                                        </div>

                                        @if(false)
                                        <!-- Card 2: Daily Profit -->
                                        <div class="card premium-card">
                                            <div class="card-body">
                                                <div class="card-title d-flex align-items-center justify-content-between">
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <div class="wlt">
                                                            <img src="/tst/goldenlogo.png" alt="chart success" class="rounded">
                                                        </div>
                                                        <span class="crd-title">Daily Profit</span>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn p-0 text-white" type="button" id="cardOptProfit" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded" style="font-size: 20px;"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOptProfit" style="background-color: #0c2820; border: 1px solid rgba(249, 168, 38, 0.25);">
                                                            <a class="dropdown-item text-white" href="/dashboard/status/transactions?pnm=profit">View</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span style="display: none !important;" class="balanc mb-1">Balance</span>
                                                <h3 class="card-title h3-large">
                                                    {{ number_format(DB::table('customer_transactions')->where('csId', $v->id)->where('tType','stake_income')->sum('tAmount'), 2) }}
                                                    <span style="font-size: 14px; font-weight: 600; color: #f9a826;">USDT</span>
                                                </h3>
                                                <small class="text-success fw-semibold d-flex align-items-center gap-1">
                                                    <i class="bx bx-up-arrow-alt" style="font-size: 16px;"></i>
                                                    <span>+0.5%</span>
                                                </small>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- Card 3: Withdraw -->
                                        <div class="card premium-card">
                                            <div class="card-body">
                                                <div class="card-title d-flex align-items-center justify-content-between">
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <div class="wlt">
                                                            <img src="/tst/goldenlogo.png" alt="chart success" class="rounded">
                                                        </div>
                                                        <span class="crd-title">Withdraw</span>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn p-0 text-white" type="button" id="cardOptWithdraw" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded" style="font-size: 20px;"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOptWithdraw" style="background-color: #0c2820; border: 1px solid rgba(249, 168, 38, 0.25);">
                                                            <a class="dropdown-item text-white" href="/dashboard/withdraw/all">Withdraw</a>
                                                            <a class="dropdown-item text-white" href="/dashboard/withdraw/trnsfr">Internal Transfer</a>
                                                            <a class="dropdown-item text-white" href="/dashboard/status/transactions">Credit History</a>
                                                            <a class="dropdown-item text-white" href="/dashboard/status/withdraw">Withdrawal History</a>
                                                            <a class="dropdown-item text-white" href="/dashboard/status/withdraw?typ=trnsfr">Internal Transfer History</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="balanc mb-1" style="display: block;">Withdraw Balance</span>
                                                <h3 class="card-title h3-large" style="font-size: 20px !important; margin-bottom: 12px;">
                                                    {{ number_format(DB::table('customer_transactions')->where('csId', $v->id)->get()->sum('tAmount') , 2) }}
                                                    <span style="font-size: 12px; font-weight: 600; color: #f9a826;">USDT</span>
                                                </h3>
                                                <span class="balanc mb-1" style="display: block;">Transfer Credit Balance</span>
                                                <h3 class="card-title h3-large" style="font-size: 20px !important; margin-bottom: 0;">
                                                    {{ number_format(DB::table('customer_transfers')->where('csId', $v->id)->where('tStatus', '1')->get()->sum('tAmount'), 2) }}
                                                    <span style="font-size: 12px; font-weight: 600; color: #f9a826;">USDT</span>
                                                </h3>
                                            </div>
                                        </div>

                                        @if(false)
                                        <!-- Card 4: Transfer Credit -->
                                        <div class="card premium-card">
                                            <div class="card-body">
                                                <div class="card-title d-flex align-items-center justify-content-between">
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <div class="wlt">
                                                            <img src="/assets/img/icons/unicons/cc-warning.png" alt="chart success" class="rounded">
                                                        </div>
                                                        <span class="crd-title">Transfer credit</span>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn p-0 text-white" type="button" id="cardOptTransfer" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded" style="font-size: 20px;"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOptTransfer" style="background-color: #0c2820; border: 1px solid rgba(249, 168, 38, 0.25);">
                                                            <a class="dropdown-item text-white" href="/dashboard/withdraw/trnsfrc">Transfer</a>
                                                            <a class="dropdown-item text-white" href="/dashboard/products/reinvest">Stake</a>
                                                            <a class="dropdown-item text-white" href="/dashboard/status/withdraw?typ=trnsfr">Transfer History</a>
                                                            <a class="dropdown-item text-white" href="/dashboard/status/transactions?typ=trnsfr">All History</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="balanc mb-1">Balance</span>
                                                @php
                                                $twallet = DB::table('customer_transfers')
                                                ->where('csId', $v->id)
                                                ->where('tStatus', '1')
                                                ->get();
                                                @endphp
                                                <h3 class="card-title h3-large">
                                                    {{ number_format($twallet->sum('tAmount'), 2) }}
                                                    <span style="font-size: 14px; font-weight: 600; color: #f9a826;">USDT</span>
                                                </h3>
                                            </div>
                                        </div>
                                        @endif

                                        @if(false)
                                        <!-- Card 5: Total Referral Income -->
                                        <div class="card premium-card">
                                            <div class="card-body">
                                                <div class="card-title d-flex align-items-center justify-content-between">
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <div class="wlt">
                                                            <img src="/tst/goldenlogo.png" alt="chart success" class="rounded">
                                                        </div>
                                                        <span class="crd-title">Total Referral Income</span>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn p-0 text-white" type="button" id="cardOptRef" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded" style="font-size: 20px;"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOptRef" style="background-color: #0c2820; border: 1px solid rgba(249, 168, 38, 0.25);">
                                                            <a class="dropdown-item text-white" href="/dashboard/refincome">View</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <h3 class="card-title h3-large">
                                                    {{ number_format(DB::table('customer_transactions')->where('csId', $v->id)->where('tType', 'refincome')->sum('tamount'), 2) }}
                                                    <span style="font-size: 14px; font-weight: 600; color: #f9a826;">USDT</span>
                                                </h3>
                                                <small class="text-success fw-semibold d-flex align-items-center gap-1">
                                                    <i class="bx bx-up-arrow-alt" style="font-size: 16px;"></i>
                                                    <span>5%</span>
                                                </small>
                                            </div>
                                        </div>

                                        <!-- Card 6: Total Level Income -->
                                        <div class="card premium-card">
                                            <div class="card-body">
                                                <div class="card-title d-flex align-items-center justify-content-between">
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <div class="wlt">
                                                            <img src="/tst/goldenlogo.png" alt="chart success" class="rounded">
                                                        </div>
                                                        <span class="crd-title">Total Level Income</span>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn p-0 text-white" type="button" id="cardOptLev" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded" style="font-size: 20px;"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOptLev" style="background-color: #0c2820; border: 1px solid rgba(249, 168, 38, 0.25);">
                                                            <a class="dropdown-item text-white" href="/dashboard/levincome/1">View</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <h3 class="card-title h3-large">
                                                    {{ number_format(DB::table('customer_transactions')->where('csId', $v->id)->where('tType', 'levincome')->sum('tamount'), 2) }}
                                                    <span style="font-size: 14px; font-weight: 600; color: #f9a826;">USDT</span>
                                                </h3>
                                                <small class="text-success fw-semibold d-flex align-items-center gap-1">
                                                    <i class="bx bx-up-arrow-alt" style="font-size: 16px;"></i>
                                                    <span>+1%</span>
                                                </small>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- Card 7: Direct Community Volume -->
                                        <div class="card premium-card">
                                            <div class="card-body">
                                                <div class="card-title d-flex align-items-center justify-content-between">
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <div class="wlt">
                                                            <img src="/tst/goldenlogo.png" alt="chart success" class="rounded">
                                                        </div>
                                                        <span class="crd-title">Direct community volume</span>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn p-0 text-white" type="button" id="cardOptDirectVol" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded" style="font-size: 20px;"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOptDirectVol" style="background-color: #0c2820; border: 1px solid rgba(249, 168, 38, 0.25);">
                                                            <a class="dropdown-item text-white" href="/dashboard/myreferrals">View</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php
                                                // Fetch downline left/right stats efficiently
                                                $customersMap = DB::table('customers')->select('id', 'left', 'right')->get()->keyBy('id');
                                                if (!function_exists('getDownlineIdsForDashboard')) {
                                                    function getDownlineIdsForDashboard($startId, $customersMap) {
                                                        if (!$startId || !isset($customersMap[$startId])) {
                                                            return [];
                                                        }
                                                        $ids = [];
                                                        $queue = [$startId];
                                                        while (!empty($queue)) {
                                                            $currId = array_shift($queue);
                                                            $ids[] = $currId;
                                                            $curr = $customersMap[$currId] ?? null;
                                                            if ($curr) {
                                                                if ($curr->left && isset($customersMap[$curr->left])) {
                                                                    $queue[] = $curr->left;
                                                                }
                                                                if ($curr->right && isset($customersMap[$curr->right])) {
                                                                    $queue[] = $curr->right;
                                                                }
                                                            }
                                                        }
                                                        return $ids;
                                                    }
                                                }
                                                $mainUser = $customersMap[$v->id] ?? null;
                                                $leftIds = $mainUser ? getDownlineIdsForDashboard($mainUser->left, $customersMap) : [];
                                                $leftCount = count($leftIds);
                                                $leftSub = $leftCount > 0 ? DB::table('customer_subs')->whereIn('csId', $leftIds)->sum('sub_amount') : 0;
                                                $leftStake = $leftCount > 0 ? DB::table('customer_plans')->whereIn('csId', $leftIds)->sum('pamount') : 0;

                                                $rightIds = $mainUser ? getDownlineIdsForDashboard($mainUser->right, $customersMap) : [];
                                                $rightCount = count($rightIds);
                                                $rightSub = $rightCount > 0 ? DB::table('customer_subs')->whereIn('csId', $rightIds)->sum('sub_amount') : 0;
                                                $rightStake = $rightCount > 0 ? DB::table('customer_plans')->whereIn('csId', $rightIds)->sum('pamount') : 0;

                                                // Direct Volume calculations
                                                $directUsers = DB::table('customers')->where('referral', $v->id)->get();
                                                $directUserIds = $directUsers->pluck('id')->toArray();
                                                $directStake = 0;
                                                $directSub = 0;
                                                if (!empty($directUserIds)) {
                                                    $directStake = DB::table('customer_plans')
                                                        ->whereIn('csId', $directUserIds)
                                                        ->where('pstatus', '1')
                                                        ->sum('pamount');
                                                    $directSub = DB::table('customer_subs')
                                                        ->whereIn('csId', $directUserIds)
                                                        ->sum('sub_amount');
                                                }

                                                // Total Volume calculations (All downline customers under tree)
                                                $allDownlineIds = array_merge($leftIds, $rightIds);
                                                $totalStakeVolume = 0;
                                                $totalSubVolume = 0;
                                                if (!empty($allDownlineIds)) {
                                                    $totalStakeVolume = DB::table('customer_plans')
                                                        ->whereIn('csId', $allDownlineIds)
                                                        ->where('pstatus', '1')
                                                        ->sum('pamount');
                                                    $totalSubVolume = DB::table('customer_subs')
                                                        ->whereIn('csId', $allDownlineIds)
                                                        ->sum('sub_amount');
                                                }
                                                ?>
                                                <span class="balanc mb-1" style="display: block; margin-top: 8px;">Direct Stake Volume</span>
                                                <h3 class="card-title h3-large" style="font-size: 20px !important; margin-bottom: 12px;">
                                                    {{ number_format($directStake, 2) }}
                                                    <span style="font-size: 12px; font-weight: 600; color: #f9a826;">USDT</span>
                                                </h3>
                                                <span class="balanc mb-1" style="display: block;">Direct Sub Volume</span>
                                                <h3 class="card-title h3-large" style="font-size: 20px !important; margin-bottom: 0;">
                                                    {{ number_format($directSub, 2) }}
                                                    <span style="font-size: 12px; font-weight: 600; color: #f9a826;">USDT</span>
                                                </h3>
                                            </div>
                                        </div>


                                        <!-- Card 8: Total Community Volume -->
                                        <div class="card premium-card">
                                            <div class="card-body">
                                                <div class="card-title d-flex align-items-center justify-content-between">
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <div class="wlt">
                                                            <img src="/tst/goldenlogo.png" alt="chart success" class="rounded">
                                                        </div>
                                                        <span class="crd-title">Total Community volume</span>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn p-0 text-white" type="button" id="cardOptTotalVol" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded" style="font-size: 20px;"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOptTotalVol" style="background-color: #0c2820; border: 1px solid rgba(249, 168, 38, 0.25);">
                                                            <a class="dropdown-item text-white" href="/dashboard/myreferrals">View</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="balanc mb-1" style="display: block; margin-top: 8px;">Total Stake Volume</span>
                                                <h3 class="card-title h3-large" style="font-size: 20px !important; margin-bottom: 12px;">
                                                    {{ number_format($totalStakeVolume, 2) }}
                                                    <span style="font-size: 12px; font-weight: 600; color: #f9a826;">USDT</span>
                                                </h3>
                                                <span class="balanc mb-1" style="display: block;">Total Sub Volume</span>
                                                <h3 class="card-title h3-large" style="font-size: 20px !important; margin-bottom: 0;">
                                                    {{ number_format($totalSubVolume, 2) }}
                                                    <span style="font-size: 12px; font-weight: 600; color: #f9a826;">USDT</span>
                                                </h3>
                                            </div>
                                        </div>

                                        @if(false)
                                        <!-- Card 7b: Left Team Downline Volume -->
                                        <div class="card premium-card" style="border-left: 4px solid #3b82f6 !important;">
                                            <div class="card-body">
                                                <div class="card-title d-flex align-items-center justify-content-between">
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <div class="wlt" style="background: rgba(59, 130, 246, 0.1); padding: 5px; border-radius: 6px; display: flex; align-items: center; justify-content: center; width: 38px; height: 38px;">
                                                            <img src="/assets/img/icons/unicons/chart.png" alt="left team" class="rounded" style="filter: hue-rotate(140deg); width: 22px; height: 22px;">
                                                        </div>
                                                        <span class="crd-title">Left Team Volume</span>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn p-0 text-white" type="button" id="cardOptLeftVol" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded" style="font-size: 20px;"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOptLeftVol" style="background-color: #0c2820; border: 1px solid rgba(249, 168, 38, 0.25);">
                                                            <a class="dropdown-item text-white" href="/dashboard/reftree/{{ $v->id }}">View Tree</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-2">
                                                    <div class="mb-2">
                                                        <span class="balanc mb-1" style="font-size: 11px;">Stake Volume</span>
                                                        <h3 class="card-title h3-large" style="font-size: 1.5rem !important;">
                                                            {{ number_format($leftStake, 2) }}
                                                            <span style="font-size: 13px; font-weight: 600; color: #f9a826;">USDT</span>
                                                        </h3>
                                                    </div>
                                                    <div>
                                                        <span class="balanc mb-1" style="font-size: 11px;">Sub Volume</span>
                                                        <h3 class="card-title h3-large" style="font-size: 1.5rem !important;">
                                                            {{ number_format($leftSub, 2) }}
                                                            <span style="font-size: 13px; font-weight: 600; color: #ffd700;">USDT</span>
                                                        </h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Card 7c: Right Team Downline Volume -->
                                        <div class="card premium-card" style="border-left: 4px solid #10b981 !important;">
                                            <div class="card-body">
                                                <div class="card-title d-flex align-items-center justify-content-between">
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <div class="wlt" style="background: rgba(16, 185, 129, 0.1); padding: 5px; border-radius: 6px; display: flex; align-items: center; justify-content: center; width: 38px; height: 38px;">
                                                            <img src="/assets/img/icons/unicons/chart.png" alt="right team" class="rounded" style="filter: hue-rotate(60deg); width: 22px; height: 22px;">
                                                        </div>
                                                        <span class="crd-title">Right Team Volume</span>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn p-0 text-white" type="button" id="cardOptRightVol" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded" style="font-size: 20px;"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOptRightVol" style="background-color: #0c2820; border: 1px solid rgba(249, 168, 38, 0.25);">
                                                            <a class="dropdown-item text-white" href="/dashboard/reftree/{{ $v->id }}">View Tree</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-2">
                                                    <div class="mb-2">
                                                        <span class="balanc mb-1" style="font-size: 11px;">Stake Volume</span>
                                                        <h3 class="card-title h3-large" style="font-size: 1.5rem !important;">
                                                            {{ number_format($rightStake, 2) }}
                                                            <span style="font-size: 13px; font-weight: 600; color: #f9a826;">USDT</span>
                                                        </h3>
                                                    </div>
                                                    <div>
                                                        <span class="balanc mb-1" style="font-size: 11px;">Sub Volume</span>
                                                        <h3 class="card-title h3-large" style="font-size: 1.5rem !important;">
                                                            {{ number_format($rightSub, 2) }}
                                                            <span style="font-size: 13px; font-weight: 600; color: #ffd700;">USDT</span>
                                                        </h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                        <h5 class="pb-1 mb-4" style="display: none !important; color: #fff !important;">GWI Packages
                        </h5>
                        <div class="row mb-5" style="display: none !important;">
                            <style>
                                .lfcontainer {
                                    display: flex;
                                    justify-content: space-between;
                                    align-items: center;
                                }

                                .lfcontainer h4 {
                                    color: #fff;
                                    font-size: 12px;
                                }

                                .lfcontainer p {
                                    color: #fff;
                                    font-size: 12px;
                                }

                                .deposit-btn {
                                    /* background-color: #f9a826ff !important; */
                                    /* border-color: #f9a826ff !important; */
                                    background-image: linear-gradient(to right, #f9a826ff, #00D094);
                                    border-color: transparent !important;
                                    color: #fff;
                                    width: 100%;
                                }

                                .deposit-btn:hover {
                                    background-color: #f9a826ff !important;
                                    border-color: transparent !important;
                                }

                            </style>
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card h-100">
                                    <img class="card-img-top" src="/bcks/silver.png" alt="Card image cap" />
                                    <div class="card-body">
                                        <h5 class="card-title">Silver</h5>
                                        <div class="lfcontainer">
                                            <h4>Contract</h4>
                                            <p>15 Months</p>
                                        </div>
                                        <div class="lfcontainer">
                                            <h4>Min Amount</h4>
                                            <p>Min 100 USDT or 50 USDT</p>
                                        </div>
                                        <div class="lfcontainer">
                                            <h4>Monthly Trade Profit</h4>
                                            <p>15%</p>
                                        </div>
                                        {{-- <p class="card-text">
                                          Some quick example text to build on the card title and
                                          make up the bulk of the card's content.
                                        </p> --}}
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalCenter" onclick="onModalSilver()" class="btn btn-outline-primary deposit-btn">Trade Now</a>
                                        <a class="btn btn-danger" style="width: 100%; margin-top: 10px;" href="/dashboard/demo/calculator">Calculate</a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card h-100">
                                    <img class="card-img-top" src="/imgs/dsk/goldpckg.png" alt="Card image cap" />
                                    <div class="card-body">
                                        <h5 class="card-title">Gold</h5>
                                        <div class="lfcontainer">
                                            <h4>Contract</h4>
                                            <p>15 Months</p>
                                        </div>
                                        <div class="lfcontainer">
                                            <h4>Min Amount</h4>
                                            <p>Min 100 USDT or 50 USDT</p>
                                        </div>
                                        <div class="lfcontainer">
                                            <h4>Compounding</h4>
                                            <p>6 Months</p>
                                        </div>
                                        {{-- <p class="card-text">
                                          Some quick example text to build on the card title and
                                          make up the bulk of the card's content.
                                        </p> --}}
                                        <a href="#" onclick="onModalGold()" class="btn btn-outline-primary deposit-btn">Trade Now</a>
                                        <a class="btn btn-danger" style="width: 100%; margin-top: 10px" href="/dashboard/demo/calculator?amnt=100&typ=compound">Calculate</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card h-100">
                                    <img style="padding:45px;" class="card-img-top" src="https://kadabook-development.s3.amazonaws.com/media/Place_Images/real-touch-beauty-centre/menu/4630165774.png" alt="Card image cap" />
                                    <div class="card-body" style="display: flex; flex-direction: column; justify-content:space-between;">
                                        <h5 class="card-title">Diamond</h5>
                                        <div class="lfcontainer">
                                            <h4>Contract</h4>
                                            <p>15 Months</p>
                                        </div>
                                        <div class="lfcontainer">
                                            <h4>Min Amount</h4>
                                            <p>1000 USDT</p>
                                        </div>
                                        <div class="lfcontainer">
                                            <h4>Monthly Trade Profit</h4>
                                            <p>15%</p>
                                        </div>
                                        {{-- <p class="card-text">
                                          Some quick example text to build on the card title and
                                          make up the bulk of the card's content.
                                        </p> --}}
                                        <button href="#" data-bs-toggle="modal" data-bs-target="#modalCenter" onclick="onModalDiamond()" class="btn btn-outline-primary deposit-btn">Trade Now</button>
                                        <a class="btn btn-danger" style="width: 100%; margin-top: 10px;" href="/dashboard/demo/calculator">Calculate</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                            function onModalSilver() { }
                            document.addEventListener('submit', function(event) {
                                var form = event.target;
                                if (form && form.id === 'slform') {
                                    var amountInput = document.getElementById('sil_amnt');
                                    if (amountInput && (amountInput.offsetWidth > 0 || amountInput.offsetHeight > 0)) {
                                        var enteredAmount = parseFloat(amountInput.value.trim());
                                        var totalSub = {{ (float) DB::table('customer_subs')->where('csId', $v->id)->sum('sub_amount') }};
                                        var maxLimit = totalSub * 10;
                                        var alreadyStaked = {{ (float) DB::table('customer_plans')->where('csId', $v->id)->where('pstatus', '1')->sum('pamount') }};
                                        var remainingLimit = Math.max(0, maxLimit - alreadyStaked);

                                        if (isNaN(enteredAmount) || enteredAmount <= 0) {
                                            alert('Please enter a valid amount.');
                                            event.preventDefault();
                                            return false;
                                        }

                                        if (totalSub <= 0) {
                                            alert('Please subscribe before staking.');
                                            event.preventDefault();
                                            return false;
                                        }

                                        if (remainingLimit <= 0) {
                                            alert('You have reached the maximum stake limit of ' + maxLimit.toLocaleString('en-US', {
                                                minimumFractionDigits: 2, maximumFractionDigits: 2
                                            }) + ' USDT (10x of subscription). Please increase your subscription to stake more.');
                                            event.preventDefault();
                                            return false;
                                        }

                                        if (enteredAmount > remainingLimit) {
                                            alert('Amount cannot exceed the remaining stake limit of ' + remainingLimit.toLocaleString('en-US', {
                                                minimumFractionDigits: 2, maximumFractionDigits: 2
                                            }) + ' USDT.\n\nMaximum limit (10x subscription): ' + maxLimit.toLocaleString('en-US', {
                                                minimumFractionDigits: 2, maximumFractionDigits: 2
                                            }) + ' USDT\nAlready staked: ' + alreadyStaked.toLocaleString('en-US', {
                                                minimumFractionDigits: 2, maximumFractionDigits: 2
                                            }) + ' USDT');
                                            event.preventDefault();
                                            return false;
                                        }

                                        var usdt_bal = (typeof usdtbalance !== 'undefined') ? parseFloat(usdtbalance) : 0;
                                        var db_bal = (typeof dbTransferCredit !== 'undefined') ? parseFloat(dbTransferCredit) : 0;
                                        var totalAvailable = usdt_bal + db_bal;
                                        if (enteredAmount > totalAvailable) {
                                            alert('Insufficient balance. Your total available balance is ' + totalAvailable.toFixed(2) + ' USDT.');
                                            event.preventDefault();
                                            return false;
                                        }
                                    }
                                }
                            });

                            function setMaxStakeAmount() {
                                var totalSub = {{ (float) DB::table('customer_subs')->where('csId', $v->id)->sum('sub_amount') }};
                                var maxLimit = totalSub * 10;
                                var alreadyStaked = {{ (float) DB::table('customer_plans')->where('csId', $v->id)->where('pstatus', '1')->sum('pamount') }};
                                var remainingLimit = Math.max(0, maxLimit - alreadyStaked);

                                var usdt_bal = (typeof usdtbalance !== 'undefined') ? parseFloat(usdtbalance) : 0;
                                var db_bal = (typeof dbTransferCredit !== 'undefined') ? parseFloat(dbTransferCredit) : 0;
                                var totalAvailable = usdt_bal + db_bal;

                                var fillAmount = Math.min(totalAvailable, remainingLimit);
                                var input = document.getElementById('sil_amnt');
                                if (input) {
                                    input.value = fillAmount > 0 ? fillAmount.toFixed(2) : '0';
                                }
                            }
                        </script>

                        <!-- Modal aneeshvbmail -->
                        @if ($v->email != 'forvcom0@gmail.com')
                        @error('image')
                        <script>
                            var pnm = "{{ old('pname') }}";
                            $(document).ready(function() {
                                // Exclude withdrawal transaction types from opening the stake modal
                                if ("{{ old('coin_type') }}" == '' && pnm != 'pollincome' && pnm != 'pincome' && pnm != 'levincome' && pnm != 'refincome' && pnm != 'allincome' && pnm != 'transfer') {
                                    $('#modalCenter').modal('show');
                                    if (pnm == 'normal') {
                                        onModalSilver();
                                    } else {
                                        onModalGold();
                                    }
                                }
                            });

                        </script>
                        @enderror
                        <!-- <div class="modal fade show" style="display: block; z-index:2000 !important;" id="modalCenter" tabindex="-1" aria-modal="true"> -->

                        @if ($isnotExpired)
                        <div class="modal fade" style="z-index: 2000 !important;" id="modalCenter" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">

                                    <div id="modal_header" class="modal-header">
                                        <h5 class="modal-title" id="seilver_title_text">Stake</h5>
                                        <button type="button" class="btn-close-custom" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                                    </div>
                                    <?php
                                            $total_transfer_amount = DB::table('customer_transfers')->where('csId', $v->id)->where('tStatus', '1')->get()->sum('tAmount');
                                            $total_transaction_amount = DB::table('customer_transactions')->where('csId', $v->id)->where('tStatus', '1')->get()->sum('tAmount');
                                            ?>
                                    <form action="/sendproduct" method="POST" id="slform" class="silform" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="wallet_balance" id="stake_wallet_balance_input" value="0">
                                        <input type="hidden" name="ptype" value="1">
                                        <input type="hidden" name="tuserid" value="0">
                                        <input type="hidden" name="pstatus" value="0">
                                        <input type="hidden" name="csId" value="{{ $v->id }}">
                                        <input type="hidden" name="msg" value="{{ old('msg') }}">

                                        <style>
                                            #modalCenter .modal-dialog {
                                                margin: 1.75rem auto !important;
                                            }
                                            @media (min-width: 576px) {
                                                #modalCenter .modal-dialog {
                                                    max-width: 28rem;
                                                }
                                            }
                                            @media (max-width: 767.98px) {
                                                #modalCenter .modal-dialog:not(.modal-fullscreen) {
                                                    padding: 0 !important;
                                                }
                                            }
                                            #modalCenter .modal-content {
                                                background: linear-gradient(145deg, #0d2c22 0%, #051410 100%);
                                                border: 1px solid rgba(249, 168, 38, 0.25);
                                                border-radius: 20px;
                                                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7), inset 0 1px 0 rgba(255, 255, 255, 0.05);
                                                color: #ffffff;
                                                overflow: hidden;
                                                font-family: 'Public Sans', sans-serif;
                                            }
                                            #modalCenter .modal-header {
                                                background: linear-gradient(90deg, #c59b27 0%, #8d6900 100%);
                                                border-bottom: 1px solid rgba(249, 168, 38, 0.2);
                                                padding: 20px 25px;
                                                display: flex;
                                                align-items: center;
                                                justify-content: space-between;
                                                height: auto;
                                            }
                                            #modalCenter .modal-title {
                                                color: #ffffff;
                                                font-size: 1.25rem;
                                                font-weight: 700;
                                                letter-spacing: 1.5px;
                                                text-transform: uppercase;
                                                text-shadow: 0 2px 4px rgba(0, 0, 0, 0.4);
                                                margin: 0;
                                            }
                                            #modalCenter .btn-close-custom {
                                                background: none;
                                                border: none;
                                                color: rgba(255, 255, 255, 0.8);
                                                font-size: 2rem;
                                                line-height: 0.5;
                                                padding: 8px;
                                                margin: -8px;
                                                transition: all 0.3s ease;
                                                cursor: pointer;
                                                outline: none;
                                            }
                                            #modalCenter .btn-close-custom:hover {
                                                color: #ffffff;
                                                transform: rotate(90deg);
                                            }
                                            #modalCenter .silform {
                                                padding: 25px;
                                            }
                                            #modalCenter .balance-card {
                                                background: rgba(249, 168, 38, 0.04);
                                                border: 1px solid rgba(249, 168, 38, 0.15);
                                                border-radius: 12px;
                                                padding: 16px;
                                                margin-bottom: 20px;
                                            }
                                            #modalCenter .balance-card-header {
                                                display: flex;
                                                align-items: center;
                                                gap: 8px;
                                                font-size: 0.75rem;
                                                text-transform: uppercase;
                                                letter-spacing: 0.7px;
                                                color: #f9a826;
                                                margin-bottom: 6px;
                                                font-weight: 600;
                                            }
                                            #modalCenter .balance-icon {
                                                font-size: 1rem;
                                            }
                                            #modalCenter .balance-amount-wrapper {
                                                display: flex;
                                                align-items: baseline;
                                                gap: 6px;
                                                margin-bottom: 12px;
                                            }
                                            #modalCenter .balance-number {
                                                font-size: 1.8rem;
                                                font-weight: 700;
                                                color: #00D094;
                                                letter-spacing: -0.5px;
                                            }
                                            #modalCenter .balance-denom {
                                                font-size: 0.9rem;
                                                font-weight: 600;
                                                color: rgba(255, 255, 255, 0.6);
                                            }
                                            #modalCenter .balance-split {
                                                display: flex;
                                                justify-content: space-between;
                                                align-items: center;
                                                border-top: 1px solid rgba(255, 255, 255, 0.08);
                                                padding-top: 10px;
                                            }
                                            #modalCenter .split-item {
                                                display: flex;
                                                flex-direction: column;
                                                gap: 2px;
                                            }
                                            #modalCenter .split-label {
                                                font-size: 0.65rem;
                                                color: rgba(255, 255, 255, 0.4);
                                                text-transform: uppercase;
                                                letter-spacing: 0.5px;
                                            }
                                            #modalCenter .split-value {
                                                font-size: 0.85rem;
                                                font-weight: 600;
                                                color: #ffffff;
                                            }
                                            #modalCenter .split-divider {
                                                width: 1px;
                                                height: 24px;
                                                background-color: rgba(255, 255, 255, 0.08);
                                            }
                                            #modalCenter .input-label-custom {
                                                color: #f9a826;
                                                font-size: 0.75rem;
                                                font-weight: 600;
                                                text-transform: uppercase;
                                                letter-spacing: 1px;
                                                margin-bottom: 8px;
                                                display: block;
                                            }
                                            #modalCenter .input-group-custom {
                                                display: flex;
                                                position: relative;
                                                border-radius: 10px;
                                                overflow: hidden;
                                                border: 1px solid rgba(255, 255, 255, 0.1);
                                                background: rgba(0, 0, 0, 0.25);
                                                transition: all 0.3s ease;
                                            }
                                            #modalCenter .input-group-custom:focus-within {
                                                border-color: #f9a826;
                                                box-shadow: 0 0 0 3px rgba(249, 168, 38, 0.15);
                                            }
                                            #modalCenter .input-icon-custom {
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                width: 46px;
                                                background: rgba(0, 0, 0, 0.2);
                                                color: #f9a826;
                                                font-size: 1.2rem;
                                                border-right: 1px solid rgba(255, 255, 255, 0.08);
                                            }
                                            #modalCenter .input-field-custom {
                                                flex: 1;
                                                background: transparent;
                                                border: none;
                                                padding: 12px 16px;
                                                color: #ffffff;
                                                font-size: 0.95rem;
                                                outline: none;
                                                width: 100%;
                                            }
                                            #modalCenter .input-field-custom::placeholder {
                                                color: rgba(255, 255, 255, 0.35);
                                            }
                                            #modalCenter .input-action-custom {
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                width: 46px;
                                                color: rgba(255, 255, 255, 0.5);
                                                font-size: 1.2rem;
                                                cursor: pointer;
                                                transition: color 0.2s;
                                                user-select: none;
                                            }
                                            #modalCenter .input-action-custom:hover {
                                                color: #ffffff;
                                            }
                                            #modalCenter .btn-cancel-custom {
                                                background: transparent;
                                                border: 1px solid rgba(255, 255, 255, 0.15);
                                                color: rgba(255, 255, 255, 0.7);
                                                padding: 12px 24px;
                                                font-size: 0.875rem;
                                                font-weight: 600;
                                                border-radius: 10px;
                                                transition: all 0.3s ease;
                                                cursor: pointer;
                                                text-transform: uppercase;
                                                letter-spacing: 0.5px;
                                                outline: none;
                                            }
                                            #modalCenter .btn-cancel-custom:hover {
                                                background: rgba(255, 255, 255, 0.05);
                                                color: #ffffff;
                                                border-color: rgba(255, 255, 255, 0.3);
                                            }
                                            #modalCenter .btn-confirm-custom {
                                                background: linear-gradient(135deg, #f9a826 0%, #c59b27 100%);
                                                border: none;
                                                color: #051410;
                                                padding: 12px 28px;
                                                font-size: 0.875rem;
                                                font-weight: 700;
                                                border-radius: 10px;
                                                box-shadow: 0 4px 15px rgba(249, 168, 38, 0.3);
                                                transition: all 0.3s ease;
                                                cursor: pointer;
                                                text-transform: uppercase;
                                                letter-spacing: 0.5px;
                                                outline: none;
                                            }
                                            #modalCenter .btn-confirm-custom:hover {
                                                transform: translateY(-2px);
                                                box-shadow: 0 6px 20px rgba(249, 168, 38, 0.5);
                                                background: linear-gradient(135deg, #ffb83d 0%, #d8ab3a 100%);
                                            }
                                            #modalCenter .btn-confirm-custom:active {
                                                transform: translateY(0);
                                            }
                                            #modalCenter .dropdown-menu {
                                                background-color: var(--secondary-color);
                                            }
                                            #modalCenter .dropdown-item:hover,
                                            #modalCenter .dropdown-item:focus {
                                                background-color: rgb(10 109 23 / 70%);
                                            }
                                            #modalCenter .dropdown-menu a {
                                                color: #fff !important;
                                            }
                                            #modalCenter .btn-max-custom {
                                                background: rgba(249, 168, 38, 0.15);
                                                border: 1px solid rgba(249, 168, 38, 0.3);
                                                color: #f9a826;
                                                padding: 0 14px;
                                                font-size: 0.75rem;
                                                font-weight: 700;
                                                cursor: pointer;
                                                transition: all 0.2s ease;
                                                border-radius: 6px;
                                                margin: 6px 8px;
                                                outline: none;
                                                letter-spacing: 0.5px;
                                                display: inline-flex;
                                                align-items: center;
                                                justify-content: center;
                                            }
                                            #modalCenter .btn-max-custom:hover {
                                                background: #f9a826;
                                                color: #051410;
                                                box-shadow: 0 2px 8px rgba(249, 168, 38, 0.4);
                                            }
                                        </style>

                                        <div style="display: none !important;">
                                            <select name="pname" id="slctplans">
                                                <option selected id="modalselct_trade" value="normal">Normal</option>
                                            </select>
                                        </div>

                                        <!-- Available Balance Display Card -->
                                        <div class="balance-card">
                                            <div class="balance-card-header">
                                                <i class="bx bx-wallet-alt balance-icon"></i>
                                                <span>Available Balance</span>
                                            </div>
                                            <div class="balance-amount-wrapper">
                                                <span class="balance-number" id="stake_available_balance">0.00</span>
                                                <span class="balance-denom">USDT</span>
                                            </div>
                                            <div class="balance-split">
                                                <div class="split-item">
                                                    <span class="split-label">Wallet</span>
                                                    <span class="split-value"><span id="stake_wallet_balance">0.00</span> USDT</span>
                                                </div>
                                                <div class="split-divider"></div>
                                                <div class="split-item">
                                                    <span class="split-label">Transfer Credit</span>
                                                    <span class="split-value"><span id="stake_credit_balance">0.00</span> USDT</span>
                                                </div>
                                            </div>
                                        </div>

                                        @php
                                            $modal_sub_amount = (float) DB::table('customer_subs')->where('csId', $v->id)->sum('sub_amount');
                                            $modal_max_limit = $modal_sub_amount * 10;
                                            $modal_already_staked = (float) DB::table('customer_plans')->where('csId', $v->id)->where('pstatus', '1')->sum('pamount');
                                            $modal_remaining_limit = max(0.0, $modal_max_limit - $modal_already_staked);
                                        @endphp
                                        <!-- Amount Field -->
                                        <div id="diam_amnt_container" class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <label class="input-label-custom mb-0" for="sil_amnt">Amount</label>
                                                <span style="font-size: 0.72rem; color: rgba(255, 255, 255, 0.6);">
                                                    Remaining: <strong style="color: {{ $modal_remaining_limit > 0 ? '#00D094' : '#ff4d4f' }};">{{ number_format($modal_remaining_limit, 2) }}</strong> / {{ number_format($modal_max_limit, 2) }} USDT
                                                </span>
                                            </div>
                                            <div class="input-group-custom">
                                                <div class="input-icon-custom">
                                                    <i class="bx bx-dollar"></i>
                                                </div>
                                                <input type="text" name="pamount" value="{{ old('pamount') }}" id="sil_amnt" class="input-field-custom" placeholder="Max {{ number_format($modal_remaining_limit, 2) }} USDT" aria-label="Amount" />
                                                {{-- <button type="button" class="btn-max-custom" onclick="setMaxStakeAmount()" title="Fill Maximum Stake Amount">MAX</button> --}}
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mt-1 px-1" style="font-size: 0.68rem; color: rgba(255, 255, 255, 0.45);">
                                                <span>Already Staked: <strong style="color: #ffd700;">{{ number_format($modal_already_staked, 2) }}</strong> USDT</span>
                                                <span>Subscription (10x): <strong>{{ number_format($modal_max_limit, 2) }}</strong> USDT</span>
                                            </div>
                                            @if($modal_remaining_limit <= 0)
                                            <div class="mt-2 p-2 rounded" style="background: rgba(255, 77, 79, 0.15); border: 1px solid rgba(255, 77, 79, 0.3); font-size: 0.75rem; color: #ff7875; display: flex; align-items: center; gap: 6px;">
                                                <i class="bx bx-error-circle" style="font-size: 1rem;"></i>
                                                <span>Maximum stake limit reached ({{ number_format($modal_max_limit, 2) }} USDT). Increase subscription to stake more.</span>
                                            </div>
                                            @endif
                                        </div>

                                        <!-- Transaction Password Field -->
                                        <div class="mb-4">
                                            <label class="input-label-custom" for="stake_tpassword">Transaction Password</label>
                                            <div class="input-group-custom">
                                                <div class="input-icon-custom">
                                                    <i class="bx bx-lock-alt"></i>
                                                </div>
                                                <input type="password" name="tpassword" value="{{ old('tpassword') }}" id="stake_tpassword" class="input-field-custom" placeholder="Enter Transaction password" aria-label="Transaction Password" />
                                                <div class="input-action-custom cursor-pointer" onclick="togglePasswordVisibility('stake_tpassword', this)">
                                                    <i class="bx bx-hide"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Form Buttons -->
                                        <div class="d-flex justify-content-end gap-2 mt-4 pt-2">
                                            <button type="button" data-bs-dismiss="modal" aria-label="Close" class="btn-cancel-custom">Cancel</button>
                                            <button type="submit" class="btn-confirm-custom">Confirm</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif
                        <!-- Modal -->
                        <div class="modal fade" id="youTubeModal" style="z-index: 2000 !important;" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content" style="position: relative;">
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 12px; right: 12px; z-index: 10;"></button>
                                    <img height="350" src="https://media1.giphy.com/media/iHD88spVFkL7mZakwa/giphy.gif?cid=6c09b952wuhq90boqfjywwf4ybxeuvpan10wacws9uwctvdg&ep=v1_internal_gif_by_id&rid=giphy.gif&ct=g"></img>
                                </div>
                            </div>
                        </div>
                        @endif
                        {{--
                                  <div class="col-md-6 col-lg-4 mb-3">
                                    <div class="card h-100">
                                        <div style="height: 300px;">
                                      <img class="card-img-top"
                                      style="padding:45px;"
                                        src="https://kadabook-development.s3.amazonaws.com/media/Place_Images/real-touch-beauty-centre/menu/4630165774.png"
                                        alt="Card image cap" />
                                    </div>
                                      <div class="card-body" style="display: flex; flex-direction: column; justify-content:space-between;">
                                        <h5 class="card-title">Diamond</h5>
                                        <img class=""
                                      style="padding:5px; height:85px;"
                                        src="https://i0.wp.com/www.rvpfeil-plattenhardt.de/wp-content/uploads/2017/05/Coming-Soon.png?fit=624%2C232"
                                        alt="Card image cap" />
                                        <a href="#"
                                          class="btn btn-outline-primary deposit-btn">Trade Now</a>
                                      </div>
                                    </div>
                                  </div> --}}

                    </div>
                </div>
                <!-- / Content -->
                <!-- Footer -->
                @include('dashboard.dcards.footer')
                <!-- / Footer -->
                <div class="content-backdrop fade"></div>
            </div>
            <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
    </div>
    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->
    <!-- <div class="buy-now">
            <a href="/dashboard/products/buy"
            @if ($plans->where('pstatus', '1')->first() != null) style="background-color: #71dd37 !important; box-shadow: 0 1px 1px 1px #71dd37; border-color:#71dd37;" @endif
            
            class="btn btn-danger btn-buy-now">Buy Product</a>
        </div> -->
    <!-- All Js -->
    <script src="/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="/assets/vendor/libs/popper/popper.js"></script>
    <script src="/assets/vendor/js/bootstrap.js"></script>
    <script src="/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="/assets/vendor/js/menu.js"></script>
    <script src="/assets/vendor/libs/apex-charts/apexcharts.js"></script>
    <script src="/assets/js/main.js"></script>
    <script src="/assets/js/dashboards-analytics.js"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- All Js -->
    @include('dashboard.dcards.wallet', ['snd' => true, 'small' => true, 'only_scripts' => true])
</body>

<style>
    .tradingview-widget-container {
        height: auto !important;
    }

    .container-p-y:not([class^=pt-]):not([class*=" pt-"]) {
        /* padding-top: 3.825rem !important; */
    }

    .adjust-mn-margin {
        margin-top: 80px !important;
    }

    @media (min-width:1200px) {
        .menu-index {
            background-color: black !important;
            margin-top: 128px;
            /* margin-top: calc(130px - var(--scrollY)) !important; */
        }
    }

    @media (max-width:1200px) {
        .menu-index {
            background-color: black !important;
            margin-top: 125px;
        }
    }

    /* @media (min-width:1200px) {
.menu-index {
    background-color: black !important;
    margin-top: 130px !important;
}
}
@media (max-width:1200px) {
.menu-index {
    background-color: black !important;
    margin-top: 130px !important;
}
}
@media (max-width:800px) {
.menu-index {
    background-color: black !important;
    margin-top: 130px !important;
}
} */
    /* @media (max-width:550px) {
.menu-index {
    background-color: black !important;
    margin-top: 130px !important;
}
} */

</style>

<script>
    window.addEventListener('scroll', function() {
        var element = document.querySelector('.nv-mnn');
        var scrollPosition = window.scrollY;
        var computedStyle = window.getComputedStyle(element);
        var marginTop = parseFloat(computedStyle.marginTop.replace('px', ''));
        console.log(marginTop);
        if (scrollPosition > 50) {
            element.classList.add('adjust-mn-margin');
        } else {
            element.classList.remove('adjust-mn-margin');
        }
    });

</script>

</html>
