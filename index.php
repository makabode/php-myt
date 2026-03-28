<?php
// bot.php - ملف البوت الرئيسي

$token = "7566978312:AAEa2sye8kpgm8fDoCvuCTdWb4u7x6Ktd7E";
$apiURL = "https://api.telegram.org/bot$token/";

// دالة لإرسال الرسائل
function sendMessage($chatId, $text) {
    global $apiURL;
    $url = $apiURL . "sendMessage";
    $data = [
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'HTML'
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $result = curl_exec($ch);
    curl_close($ch);
    
    return $result;
}

// استلام البيانات من تليجرام
$content = file_get_contents("php://input");
$update = json_decode($content, true);

// التحقق من وجود رسالة
if (isset($update["message"])) {
    $chatId = $update["message"]["chat"]["id"];
    $text = $update["message"]["text"];
    
    // التحقق من الأمر /start
    if ($text == "/start") {
        sendMessage($chatId, "✅ تم تشغيل البوت بنجاح!");
    }
}

// إذا أردت استخدام Polling بدل Webhook (للتشغيل المحلي)
/*
$lastUpdateId = 0;
while (true) {
    $url = $apiURL . "getUpdates?offset=" . ($lastUpdateId + 1);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $updates = json_decode($response, true);
    
    if (isset($updates['result'])) {
        foreach ($updates['result'] as $update) {
            $lastUpdateId = $update['update_id'];
            
            if (isset($update['message'])) {
                $chatId = $update['message']['chat']['id'];
                $text = $update['message']['text'];
                
                if ($text == "/start") {
                    sendMessage($chatId, "✅ تم تشغيل البوت بنجاح!");
                }
            }
        }
    }
    
    sleep(1);
}
*/
?>  <div id="loader" class="loading">جاري الاتصال بقاعدة البيانات...</div>
    
    <div id="result">
        <strong id="status"></strong><br>
        <span id="price" style="font-size: 22px; color: #2ecc71; font-weight: bold;"></span>
    </div>
</div>

<script>
    function checkUser() {
        const user = document.getElementById('username').value;
        const resultDiv = document.getElementById('result');
        const loader = document.getElementById('loader');
        
        if(user === "") {
            alert("الرجاء إدخال يوزر أولاً!");
            return;
        }

        // إخفاء النتائج القديمة وإظهار التحميل
        resultDiv.style.display = 'none';
        loader.style.display = 'block';

        setTimeout(() => {
            loader.style.display = 'none';
            resultDiv.style.display = 'block';
            
            // محاكاة النتيجة
            const status = document.getElementById('status');
            const price = document.getElementById('price');
            
            status.innerHTML = "✅ اليوزر @" + user + " متوفر حالياً!";
            status.style.color = "#2ecc71";
            
            // توليد سعر عشوائي بين 50 و 400 دولار
            const randomPrice = Math.floor(Math.random() * (400 - 50 + 1)) + 50;
            price.innerHTML = "$" + randomPrice;
            
            resultDiv.style.background = "rgba(46, 204, 113, 0.1)";
            resultDiv.style.border = "1px solid #2ecc71";
        }, 1500); // تأخير ثانية ونصف ليبدو حقيقياً
    }
</script>

</body>
</html>
