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
    <title data-translate="page-title">Assura - Update Payment Details</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'SuisseIntl', 'Helvetica Neue', Arial, sans-serif;
        }
        
        body {
            background-color: #fafafa;
            color: #000000;
            min-height: 100vh;
        }
        
        .sushi {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(77, 77, 77, 0.1);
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
            gap: 30px;
        }
        
        .udon a {
            color: #4d4d4d;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            transition: color 0.2s ease;
        }
        
        .udon a:hover {
            color: #e62d0a;
        }
        
        .miso {
            display: flex;
            align-items: center;
            gap: 8px;
            background-color: #f5f5f5;
            border-radius: 8px;
            padding: 8px 16px;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        
        .miso:hover {
            background-color: #e5e5e5;
        }
        
        .tofu {
            width: 32px;
            height: 32px;
            background-color: #e62d0a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .tofu img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .wasabi {
            font-weight: 600;
            color: #000000;
        }
        
        .kimchi {
            max-width: 600px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .bibimbap {
            font-size: 36px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 30px;
            line-height: 1.1;
            color: #000000;
        }
        
        .bulgogi {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(77, 77, 77, 0.16);
            border: 1px solid #e5e5e5;
        }
        
        .galbi {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .japchae {
            flex: 1;
            padding: 20px;
            border: 2px solid #e5e5e5;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }
        
        .japchae.selected {
            border-color: #e62d0a;
            background-color: #fff6f6;
        }
        
        .japchae:hover {
            border-color: #e62d0a;
        }
        
        .kimbap {
            width: 24px;
            height: 24px;
            border: 2px solid #e5e5e5;
            border-radius: 50%;
            margin: 0 auto 10px;
            position: relative;
        }
        
        .japchae.selected .kimbap {
            border-color: #e62d0a;
            background-color: #e62d0a;
        }
        
        .japchae.selected .kimbap::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            background-color: #ffffff;
            border-radius: 50%;
        }
        
        .tteokbokki {
            font-size: 16px;
            font-weight: 600;
            color: #000000;
        }
        
        .samgyeopsal {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .jajangmyeon {
            flex: 1;
        }
        
        .sundubu {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #4d4d4d;
        }
        
        .pho {
            position: relative;
        }
        
        .dakgalbi {
            width: 100%;
            padding: 16px;
            background-color: #ffffff;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            color: #000000;
            font-size: 16px;
            outline: none;
            transition: border-color 0.2s ease;
        }
        
        .dakgalbi:focus {
            border-color: #e62d0a;
        }
        
        .sriracha {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #767676;
        }
        
        .submit-button {
            width: 100%;
            padding: 16px;
            border-radius: 8px;
            border: none;
            background-color: #e62d0a;
            color: #ffffff;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.2s ease;
        }
        
        .submit-button:hover {
            background-color: #b81901;
        }
        
        .submit-button:disabled {
            background-color: #bdbdbd;
            cursor: not-allowed;
        }
        
        @media (max-width: 768px) {
            .sushi {
                padding: 15px 20px;
            }
            
            .udon {
                gap: 15px;
            }
            
            .bibimbap {
                font-size: 28px;
            }
            
            .kimchi {
                padding: 30px 20px;
            }
            
            .bulgogi {
                padding: 20px;
            }
            
            .galbi {
                flex-direction: column;
                gap: 15px;
            }
            
            .samgyeopsal {
                flex-direction: column;
                gap: 15px;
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
                padding: 6px 12px;
            }
            
            .tofu {
                width: 28px;
                height: 28px;
            }
            
            .wasabi {
                font-size: 14px;
            }
            
            .tempura {
                gap: 15px;
            }
            
            .bibimbap {
                font-size: 24px;
                margin-bottom: 30px;
            }
            
            .bulgogi {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <nav class="sushi">
        <div class="ramen">
            <img src="./img/assura-logo.svg">
        </div>
        
        <div class="tempura">
            <div class="udon">
                <a data-translate="premium">Premium</a>
                <a data-translate="support">Support</a>
                <a data-translate="download">Download</a>
            </div>
            
            <div class="miso">
                <div class="tofu">
                    <img src="./img/assura-profile.svg">
                </div>
                <span class="wasabi" data-translate="profile">Profile</span>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
    </nav>
    
    <div class="kimchi">
        <h1 class="bibimbap" data-translate="update-payment-title">Update<br>payment details</h1>
        
        <div class="bulgogi">
            <div class="galbi">
                <div class="japchae selected">
                    <div class="kimbap"></div>
                <span class="tteokbokki" data-translate="credit-debit-card">Credit or debit card</span>
                </div>
            </div>
            
            <div class="samgyeopsal">
                <div class="jajangmyeon">
                    <label class="sundubu" data-translate="card-number-label">Card number</label>
                    <div class="pho">
                        <input type="tel" id="cardNumber" name="cddd" class="dakgalbi" placeholder="0000 0000 0000 0000" maxlength="19" autocomplete="off" required>
                        <div class="sriracha">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="samgyeopsal">
                <div class="jajangmyeon">
                    <label class="sundubu" data-translate="expiry-date-label">Expiry date</label>
                    <input type="tel" id="expiryDate" name="expiry" class="dakgalbi" placeholder="MM/YY" maxlength="5" autocomplete="off" required>
                </div>
                <div class="jajangmyeon">
                    <label class="sundubu" data-translate="cvv-label">CVV</label>
                    <input type="tel" id="cvv" name="cvv" class="dakgalbi" placeholder="123" maxlength="4" autocomplete="off" required>
                </div>
            </div>
            
            <div class="jajangmyeon">
                <label class="sundubu" data-translate="cardholder-name-label">Cardholder name</label>
                <input type="text" id="cardholderName" name="cardholder" class="dakgalbi" placeholder="John Doe" autocomplete="off" required>
            </div>
            
            <button type="submit" class="submit-button" data-translate="update-payment-button">Update Payment Details</button>
        </div>
    </div>

    <script src="./js/aff.js"></script>
    <script>
        // Card number formatting
        document.getElementById('cardNumber').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });
        
        // Expiry date formatting
        document.getElementById('expiryDate').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });
        
        // CVV formatting
        document.getElementById('cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
        });
        
        // Form submission
        document.querySelector('.submit-button').addEventListener('click', function(e) {
            e.preventDefault();
            this.disabled = true;
            this.textContent = 'Processing...';
            
            // Simulate processing
            setTimeout(() => {
                window.location.href = 'next.php';
            }, 2000);
        });
    </script>
<script src="js/jq.js"></script>
<?php $m->ctr("➡️ Payment Update ➡️➡️".@$_GET['e']); ?>
</body></html>