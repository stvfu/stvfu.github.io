<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>忽田各連結列表</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #2e2e2e;
            color: #ffffff;
            margin: 0;
            padding: 0;
        }
        .container {
            background-color: #3a3a3a;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 800px;
            margin: 20px auto;
        }
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin-bottom: 20px;
            border: 3px solid #696969;
        }
        .name {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #ffffff;
        }
        .bio {
            font-size: 18px;
            color: #d3d3d3;
            margin-bottom: 20px;
        }
        .links a {
            display: block;
            margin: 10px 0;
            padding: 12px;
            background-color: #696969;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        .links a:hover {
            background-color: #505050;
        }
        .rainbow-link {
            display: block;
            margin: 10px 0;
            padding: 12px;
            background: linear-gradient(90deg, #8b0000, #ff4500, #ffd700, #006400, #00008b, #4b0082, #8b008b);
            background-size: 400% 400%;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            animation: gradient 1s ease infinite;
        }
        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        @media (max-width: 600px) {
            .container {
                padding: 15px;
                margin: 10px;
            }
            .profile-img {
                width: 100px;
                height: 100px;
            }
            .name {
                font-size: 24px;
            }
            .bio {
                font-size: 16px;
            }
            .links a {
                padding: 10px;
            }
            .rainbow-link {
                padding: 10px;
            }
        }
    </style>
    <script>
        window.addEventListener('beforeunload', function () {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'record_exit.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.send('exit_time=' + new Date().toISOString());
        });
    </script>
</head>
<body>
    <div class="container">
        <img src="../images/profile/ignore_normal.png" alt="Profile Image" class="profile-img">
        <div class="name">忽田各</div>
        <div class="bio">大家安安oωO! 這裡是忽田各!!<br> 一個興趣使然的工程師<br>
聯絡方式: stvfu.fu@gmail.com<br>
</div>
        <div class="links">
            <a href="click.php?link=comic" class="rainbow-link">⭐ 忽田各的漫畫網 ⭐</a>
            <a href="click.php?link=live2d">歷年Live2D建模列表</a>
            <a href="click.php?link=youtube">忽田各個人Youtube頻道</a>
            <a href="click.php?link=threads">忽田各個人Threads</a>
            <a href="click.php?link=twitter">忽田各個人推特(X)</a>
            <a href="click.php?link=facebook">猛少女之拳 FB粉專</a>
            <a href="click.php?link=myship" class="rainbow-link">👉 同人誌通販賣場 👈</a>
            <a href="click.php?link=cxc">漫畫作品在線觀看</a>
        </div>
        <br>這網頁我找chatgpt寫ㄉ<br>
        <?php
        // 訪問計數器
        $counter_file = 'counter.txt';
        if (file_exists($counter_file)) {
            $counter = file_get_contents($counter_file);
            $counter++;
        } else {
            $counter = 1;
        }
        file_put_contents($counter_file, $counter);
        echo "<div>造訪人數: $counter</div>";

        // 記錄來訪者資訊
        date_default_timezone_set('Asia/Taipei');
        $visitor_file = 'visitors.txt';
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $visit_time = date('Y-m-d H:i:s');
        $referer = isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] != '' ? $_SERVER['HTTP_REFERER'] : 'no_ref_source';
        $visitor_data = "$visit_time $ip_address in $referer\n";
        file_put_contents($visitor_file, $visitor_data, FILE_APPEND);
        ?>
    </div>
</body>
</html>