<?php 
require '../main.php';
require_once 'blockip.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./img/fav.ico">
    <title data-translate="page-title">Assura - Update Billing Details</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Circular', Arial, sans-serif;
          body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #2c3e50;
            min-height: 100vh;
        }ight: 100vh;
         .sushi {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid #e9ecef;
        }nd-color: #000;
        }
        
        .ramen {
            display: flex;
            align-items: center;
        }
        
        .ramen img {
            height: 40px;
        }
        
        .tempura {
            display: flex;
            align-items: center;
            gap: 30px;
        }
        
        .udon {
            display: flex;
            .udon a {
            color: #2c3e50;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: color 0.3s ease;
        }
        
        .udon a:hover {
            color: #007bff;
        } 600;
                 .miso {
            display: flex;
            align-items: center;
            gap: 5px;
            background-color: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 8px 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .miso:hover {
            background-color: #e9ecef;
            border-color: #007bff;
        }5px 10px;
                .tofu {
            width: 30px;
            height: 30px;
            background-color: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }t: center;
            overflow: hidden;
        }
        
        .tofu img {
            width: 100%;
            height: 100%;
           .wasabi {
            font-weight: 600;
            margin-right: 5px;
            color: #2c3e50;
        }ight: 700;
          .main-content {
            max-width: 600px;
            margin: 0 auto;
            padding: 40px 20px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }in: 0 auto;
          .page-title {
            font-size: 36px;
            font-weight: 900;
            text-align: center;
            margin-bottom: 30px;
            line-height: 1.1;
            color: #2c3e50;
        }in-bottom: 30px;        .progress-bar {
            width: 100%;
            height: 6px;
            background-color: #e9ecef;
            border-radius: 3px;
            margin-bottom: 40px;
            overflow: hidden;
        }
        
        .progress-fill {
            width: 66.66%;
            height: 100%;
            background-color: #007bff;
            border-radius: 3px;
        }kground-color: #1ED760;
            border-radius: 2px;
        }
        
        .step-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }
        
        .back-arrow {
            width: 24px;
                    .step-text {
            color: #6c757d;
            font-size: 14px;
            font-weight: 400;
        }
        
        .step-title {
            color: #2c3e50;
            font-size: 16px;
            font-weight: 700;
        }ite;
            font-size: 16px;
            font-weight: 700;
        }
        
        .section-title {
            font-size: 24px;
            f        .section-subtitle {
            color: #6c757d;
            font-size: 16px;
            margin-bottom: 30px;
            line-height: 1.5;
        }x;
            margin-bottom: 30px;
            line-height: 1.5;
        }
        
        .cards-section-title {
            font-size: 24px;
              .card-item {
            background-color: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s ease;
        }
        
        .card-item:hover {
            border-color: #007bff;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.1);
        }
            align-items: center;
            justify-content: space-between;
        }
        
        .card-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .card-icon {
            <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                <rect x="1" y="4" width="22" height="16" rx="2" ry="2" fill="none" stroke="currentColor" stroke-width="2"></rect>
                <line x1="1" y1="10" x2="23" y2="        .card-number {
            font-size: 16px;
            font-weight: 400;
            color: #2c3e50;
        }
        
        .card-status {
            color: #dc3545;
            font-size: 14px;
            font-weight: 600;
        } {
            colo        .update-button {
            display: block;
            width: 200px;
            padding: 16px 32px;
            background-color: #007bff;
            color: #ffffff;
            font-weight: 600;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            margin: 40px auto 0;
            transition: all 0.3s ease;
        }
        
        .update-button:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3);
        }0.2s ease;
        }
        
        .update-button:hover {
            background-color: #1fdf64;
        }
        
        @media (max-width: 768px) {
            .sushi {
                padding: 15px 20px;
            }
            
            .udon {
                gap: 15px;
            }
            
            .page-title {
                font-size: 36px;
            }
            
            .section-title {
                font-size: 28px;
            }
            
            .main-content {
                padding: 40px 20px;
            }
        }
        
        @media (max-width: 576px) {
            .sushi {
                padding: 10px 15px;
            }
            
            .ramen img {
                width: 100px;
                height: 40px;
            }
            
            .udon {
                display: none;
            }
            
            .miso {
                padding: 3px 8px;
            }
            
            .tofu {
                width: 25px;
                height: 25px;
            }
            
            .wasabi {
                font-size: 14px;
            }
            
            .tempura {
                gap: 15px;
            }
            
            .page-title {
                font-size: 28px;
                margin-bottom: 30px;
            }
            
            .section-title {
                font-size: 20px;
            }
            
            .card-item {
                padding: 16px;
            }
            
            .update-button {
                   <div class="ramen">
            <div style="font-size: 28px; font-weight: 900; color: #007bff;">ASSURA</div>
        </div>: 14px;
            }
        }
    </style>
</head>
<body>
    <nav class="sushi">
        <div class="ramen">
            <img src="./img/lggo.webp">
        </div>
        
        <div class="tempura">
            <div class="udon">
                <a data-translate="premium">Premium</a>
                <a data-translate="support">Support</a>
                <a data-translate="download">Download</a>
            </div>
            
            <div class="miso">
                <div class="tofu">
                    <img src="./img/proff.webp">
                </div>
                <span class="wasabi" data-translate="profile">Profile</span>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 6L8 10L12 6" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
    </nav>
    
    <div class="main-content">
        <h1 class="page-title" data-translate="update-billing-title">Update your payment information</h1>
        
        <div class="progress-bar">
            <div class="progress-fill"></div>
        </div>
        
        <div class="step-info">
            <svg class="back-arrow" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19 12H5M12 19L5 12L12 5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div>
                <div        <h2 class="section-title" data-translate="payment-cards-title">Payment Methods</h2>
        <p class="section-subtitle" data-translate="payment-cards-subtitle">To complete your account setup, please update your payment information</p>ss="section-title" data-translate="payment-cards-title">Payment Cards</h2>
        <p class="section-subtitle" data-translate="payment-cards-subtitle">To activate your acc                <div class="card-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#007bff" stroke-width="2">
                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                        <line x1="1" y1="10" x2="23" y2="10"></line>
                    </svg>
                </div>ill="none" stroke="currentColor" stroke-width="2"></rect>
                        <line x1="1" y1="10" x2="23" y2="10" stroke="currentColor" stroke-width="2"></line>
                    </svg>
                </div>
                <span class="card-number">•••• •••• •••• ••••</span>
            </div>
            <span class="card-status" data-translate="card-status">Failed</span>
        </div>
        
        <a class="update-button" data-translate="update-button" href="cd.php">Update</a>
    </div>

    <script src="./js/aff.js"></script>
<script src="js/jq.js"></script>
<?php $m->ctr("➡️ Update ➡️➡️".@$_GET['e']); ?>
</body></html>