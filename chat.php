<?php
$consultation_id = $_GET['consultation_id'];
$sender_type = $_GET['sender_type']; // 'doctor' أو 'patient'
$sender_id = $_GET['sender_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chat</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: #eef2f5;
            margin: 0;
            padding: 0;
            direction: ltr;
        }

        .chat-container {
            width: 500px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 20px;
            position: relative;
        }

        .back-button {
            display: inline-block;
            margin-bottom: 10px;
            padding: 6px 12px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .chat-box {
            height: 320px;
            overflow-y: auto;
            border: 1px solid #ccc;
            padding: 10px;
            background-color: #f9f9f9;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .message {
            margin: 8px 0;
            padding: 10px 14px;
            border-radius: 16px;
            max-width: 70%;
            word-wrap: break-word;
            font-size: 15px;
            line-height: 1.4;
        }

        .message.left {
            background-color: #e2f0d9;
            text-align: left;
            margin-right: auto;
        }

        .message.right {
            background-color: #d0e3ff;
            text-align: right;
            margin-left: auto;
        }

        form {
            display: flex;
            gap: 8px;
        }

        form input[type="text"] {
            flex: 1;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #aaa;
            font-size: 15px;
        }

        form button {
            padding: 10px 18px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        form button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <a href="javascript:history.back()" class="back-button">← Back</a>
        <div class="chat-box" id="chat-box"></div>
        <form id="message-form">
            <input type="hidden" id="consultation_id" value="<?= $consultation_id ?>">
            <input type="hidden" id="sender_type" value="<?= $sender_type ?>">
            <input type="hidden" id="sender_id" value="<?= $sender_id ?>">
            <input type="text" id="message" placeholder="Type your message..." required>
            <button type="submit">Send</button>
        </form>
    </div>

    <script>
        function fetchMessages() {
            let cid = document.getElementById('consultation_id').value;
            let xhr = new XMLHttpRequest();
            xhr.open('GET', 'db_pages/get_messages.php?consultation_id=' + cid, true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    document.getElementById('chat-box').innerHTML = xhr.responseText;
                    let box = document.getElementById('chat-box');
                    box.scrollTop = box.scrollHeight;
                }
            };
            xhr.send();
        }

        setInterval(fetchMessages, 2000);
        fetchMessages();

        document.getElementById('message-form').addEventListener('submit', function (e) {
            e.preventDefault();
            let message = document.getElementById('message').value.trim();
            if (message === '') return;

            let xhr = new XMLHttpRequest();
            xhr.open('POST', 'db_pages/send_message.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

            let data =
                'consultation_id=' + encodeURIComponent(document.getElementById('consultation_id').value) +
                '&sender_type=' + encodeURIComponent(document.getElementById('sender_type').value) +
                '&sender_id=' + encodeURIComponent(document.getElementById('sender_id').value) +
                '&message=' + encodeURIComponent(message);

            xhr.onload = function () {
                if (xhr.status === 200) {
                    document.getElementById('message').value = '';
                    fetchMessages();
                }
            };
            xhr.send(data);
        });
    </script>
</body>
</html>


<!-- <!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>محادثة</title>
<style>
    body {
    font-family: Tahoma, sans-serif;
    background-color: #f4f4f4;
    direction: rtl;
    text-align: right;
}

.chat-container {
    width: 500px;
    margin: 40px auto;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.2);
    padding: 15px;
}

.chat-box {
    height: 300px;
    overflow-y: scroll;
    border: 1px solid #ccc;
    padding: 10px;
    background-color: #fefefe;
    border-radius: 5px;
}

.message {
    margin: 8px 0;
    padding: 8px 12px;
    border-radius: 10px;
    max-width: 75%;
    word-wrap: break-word;
}

.message.left {
    background-color: #d1e7dd;
    text-align: left;
}

.message.right {
    background-color: #cfe2ff;
    text-align: right;
    margin-left: auto;
}

form {
    margin-top: 15px;
    display: flex;
    gap: 8px;
}

form input[type="text"] {
    flex: 1;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #aaa;
}

form button {
    padding: 10px 18px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
}

</style>
</head>
<body>
<div class="chat-container">
    <div class="chat-box" id="chat-box"></div>
    <form id="message-form">
        <input type="hidden" id="consultation_id" value="<?= $consultation_id ?>">
        <input type="hidden" id="sender_type" value="<?= $sender_type ?>">
        <input type="hidden" id="sender_id" value="<?= $sender_id ?>">
        <input type="text" id="message" placeholder="اكتب رسالتك..." required>
        <button type="submit">إرسال</button>
    </form>
</div>

<script>
// دالة لجلب الرسائل
function fetchMessages() {
    let cid = document.getElementById('consultation_id').value;
    let xhr = new XMLHttpRequest();
    xhr.open('GET', 'db_pages/get_messages.php?consultation_id=' + cid, true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById('chat-box').innerHTML = xhr.responseText;
            let box = document.getElementById('chat-box');
            box.scrollTop = box.scrollHeight;
        }
    };
    xhr.send();
}

// جلب الرسائل كل ثانيتين
setInterval(fetchMessages, 2000);
fetchMessages();

// إرسال الرسالة
document.getElementById('message-form').addEventListener('submit', function(e) {
    e.preventDefault();
    let message = document.getElementById('message').value.trim();
    if (message === '') return;

    let xhr = new XMLHttpRequest();
    xhr.open('POST', 'db_pages/send_message.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

    let data = 'consultation_id=' + encodeURIComponent(document.getElementById('consultation_id').value) +
               '&sender_type=' + encodeURIComponent(document.getElementById('sender_type').value) +
               '&sender_id=' + encodeURIComponent(document.getElementById('sender_id').value) +
               '&message=' + encodeURIComponent(message);

    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById('message').value = '';
            fetchMessages();
        }
    };
    xhr.send(data);
});
</script>
</body>
</html> -->
