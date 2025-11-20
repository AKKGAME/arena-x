import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// === ArenaX Custom JS ===

// DOMContentLoaded နဲ့ ခံထားတာက HTML တည်ဆောက်ပြီးမှ JS ကို run စေပါတယ်
document.addEventListener('DOMContentLoaded', function() {

    // 1. Vibrate on Click
    function vibrateOnClick() { 
        if ('vibrate' in navigator) {
             navigator.vibrate(50); 
        }
    }
 document.querySelectorAll('.nav-item, .btn-watch-live, .wallet-display, .filter-tab, .btn-list-standings, .btn-join-now, .team-card').forEach(btn => {
        btn.addEventListener('click', vibrateOnClick);
    });



 // 3. Owl Carousel (Banner)
 if (typeof $ !== 'undefined' && $.fn.owlCarousel) {
 $('#homebanner').owlCarousel({
 loop: $('#homebanner .item').length > 1,
 margin: 10,
 nav: false,
 dots: true,
 autoplay: true,
 autoplayTimeout: 3000,
 autoplayHoverPause: true,
 responsive: {0:{items:1}}
 });
 } else { 
        console.error("Owl Carousel or jQuery not loaded."); 
    }

});

// Wallet Page Specific Script (For Deposit Info Display)
document.addEventListener('DOMContentLoaded', function() {
    const selector = document.getElementById('deposit_payment_method');
    const displayElement = document.getElementById('deposit-info-display');
    
    if (!selector || !displayElement) return; // Stop if elements don't exist

    const accountNo = document.getElementById('display-account-no');
    const accountName = document.getElementById('display-account-name');
    const qrCodeSection = document.getElementById('display-qr-code-section');
    const qrCodeImg = document.getElementById('display-qr-code');

    function updatePaymentInfo() {
        const selectedOption = selector.options[selector.selectedIndex];
        
        // If there are no options (no active methods in DB)
        if (!selectedOption || selectedOption.value === "") {
             displayElement.style.display = 'none';
             return;
        }

        const accNo = selectedOption.getAttribute('data-account-no');
        const accName = selectedOption.getAttribute('data-account-name');
        const qrCode = selectedOption.getAttribute('data-qr-code');

        // Text Fields တွေ ဖြည့်ပါ
        accountNo.textContent = accNo;
        accountName.textContent = accName;
        displayElement.style.display = 'block';

        // QR Code ရှိရင် ပြပါ၊ မရှိရင် ဖျောက်ထားပါ
        if (qrCode) {
            qrCodeImg.src = qrCode;
            qrCodeSection.style.display = 'block';
        } else {
            qrCodeSection.style.display = 'none';
        }
    }

    // Selector ပြောင်းတဲ့အခါ update လုပ်ပါ
    selector.addEventListener('change', updatePaymentInfo);
    
    // စာမျက်နှာ စတက်တက်ချင်း အချက်အလက် ဖြည့်ပါ
    updatePaymentInfo();
});