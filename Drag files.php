<?php
$token = "8275156809:AAG4nE5gIhGYCX4GAAEi4W4H1IkTIVcKiBE";  
$apiUrl = "https://api.telegram.org/bot" . $token . "/";

function sendMessage($chatId, $text, $replyMarkup = null) {
    global $apiUrl;
    $url = $apiUrl . "sendMessage?chat_id=" . $chatId . "&text=" . urlencode($text);
    if ($replyMarkup) {
        $url .= "&reply_markup=" . urlencode(json_encode($replyMarkup));
    }
    file_get_contents($url);
}

function sendDocument($chatId, $filePath, $caption = "", $replyMarkup = null) {
    global $apiUrl;
    $url = $apiUrl . "sendDocument?chat_id=" . $chatId . "&caption=" . urlencode($caption);
    if ($replyMarkup) {
        $url .= "&reply_markup=" . urlencode(json_encode($replyMarkup));
    }

    $postFields = [
        'document' => new CURLFile($filePath)
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}

function processMessage($message) {
    global $apiUrl;

    $chatId = $message['chat']['id'];
    $text = $message['text'];

    if ($text == "/start") {
        $welcomeMessage = "✨ أهلاً وسهلاً بك في بوت سحب الملفات! \n"
                        . "📥 أرسل لي الرابط الآن وسأقوم بسحب الملف لك فورًا. \n"
                        . "🚀 إذا كنت بحاجة إلى أي مساعدة، أنا هنا لتسهيل الأمور عليك. \n"
                        . "💥 دعنا نبدأ معًا، فقط أرسل الرابط!";
        $keyboard = [
            'inline_keyboard' => [
                [['text' => 'المطور 🧑‍💻', 'url' => 'https://t.me/SFHPY']]
            ]
        ];
        sendMessage($chatId, $welcomeMessage, $keyboard);
    } elseif (strpos($text, 'http') === 0) {
        $waitMessage = sendMessage($chatId, "انتظر جاري سحب الكود 🧑‍💻.....");

        $fileContent = @file_get_contents($text);

        if ($fileContent) {
            $filePath = "/tmp/index.html";
            file_put_contents($filePath, $fileContent);

            sendDocument($chatId, $filePath, "تم السحب الملف بنجاح ✅");

            unlink($filePath);
        } else {
            sendMessage($chatId, "❌ فشل في تحميل الرابط. تأكد من أنه يعمل بشكل صحيح وحاول مجددًا.");
        }
    } else {
        sendMessage($chatId, "❌ الرابط غير صالح. الرجاء إرسال رابط صحيح (يبدأ بـ http أو https).");
    }
}

$input = file_get_contents("php://input");
$update = json_decode($input, true);

if (isset($update['message'])) {
    processMessage($update['message']);
}
?>