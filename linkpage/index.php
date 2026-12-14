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
            position: relative;
            background-color: #3a3a3a;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 800px;
            margin: 20px auto;
        }
        .profile-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            text-align: left;
        }
        .profile-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 3px solid #696969;
            flex-shrink: 0;
            object-fit: cover;
            object-position: center 20%;
        }
        .profile-info {
            flex: 1;
        }
        .name {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 4px;
            color: #ffffff;
        }
        .bio {
            font-size: 13px;
            color: #d3d3d3;
            line-height: 1.5;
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
        .section-label {
            font-size: 14px;
            color: #aaa;
            margin: 18px 0 4px;
            text-align: left;
            padding-left: 4px;
        }
        .section-label:first-child {
            margin-top: 0;
        }
        .links-row {
            display: flex;
            gap: 8px;
            margin: 10px 0;
        }
        .links-row a {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            margin: 0;
            padding: 14px 8px;
            font-size: 15px;
            font-weight: bold;
            text-align: center;
        }
        .links-row a .link-icon {
            margin: 0 auto 2px;
        }
        .links-row a small {
            display: block;
            font-weight: normal;
            font-size: 11px;
            color: #ccc;
        }
        .link-icon {
            display: inline-block;
            width: 20px;
            height: 20px;
            vertical-align: middle;
            margin-right: 6px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }
        .icon-youtube { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23fff'%3E%3Cpath d='M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z'/%3E%3C/svg%3E"); }
        .icon-threads { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23fff'%3E%3Cpath d='M12.186 24h-.007c-3.581-.024-6.334-1.205-8.184-3.509C2.35 18.44 1.5 15.586 1.472 12.01v-.017c.03-3.579.879-6.43 2.525-8.482C5.845 1.205 8.6.024 12.18 0h.014c2.746.02 5.043.725 6.826 2.098 1.677 1.29 2.858 3.13 3.509 5.467l-2.04.569c-1.104-3.96-3.898-5.984-8.304-6.015-2.91.022-5.11.936-6.54 2.717C4.307 6.504 3.616 8.914 3.59 12c.025 3.086.718 5.496 2.057 7.164 1.432 1.781 3.632 2.695 6.54 2.717 2.623-.02 4.358-.631 5.8-2.045 1.647-1.613 1.618-3.593 1.09-4.798-.346-.789-.96-1.42-1.744-1.838.164 1.528-.076 2.736-.739 3.593-.793 1.025-2.048 1.545-3.735 1.545h-.004c-1.426-.009-2.559-.462-3.37-1.35-.734-.805-1.117-1.881-1.117-3.127 0-2.546 1.726-4.323 4.194-4.323 1.263 0 2.283.432 2.952 1.248.563.687.878 1.596.913 2.618l-1.963.067c-.025-.709-.217-1.273-.57-1.674-.42-.477-1.052-.718-1.879-.718-1.616 0-2.341 1.312-2.341 2.782 0 1.694.953 2.479 2.168 2.487 1.105-.007 1.816-.322 2.296-.964.34-.454.534-1.06.577-1.81l.003-.046c1.038.218 1.9.61 2.548 1.167.878.755 1.371 1.78 1.371 3.052 0 1.487-.6 2.89-1.736 4.059C17.558 23.205 15.354 23.98 12.186 24z'/%3E%3C/svg%3E"); }
        .icon-x { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23fff'%3E%3Cpath d='M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z'/%3E%3C/svg%3E"); }
        .icon-facebook { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23fff'%3E%3Cpath d='M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z'/%3E%3C/svg%3E"); }
        .icon-instagram { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23fff'%3E%3Cpath d='M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z'/%3E%3C/svg%3E"); }
        .icon-plurk { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23fff'%3E%3Cpath d='M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.5 14c-.828 0-1.5-.672-1.5-1.5s.672-1.5 1.5-1.5 1.5.672 1.5 1.5-.672 1.5-1.5 1.5zm-5.5 0c-.828 0-1.5-.672-1.5-1.5S11.172 11 12 11s1.5.672 1.5 1.5S12.828 14 12 14zm-5.5 0c-.828 0-1.5-.672-1.5-1.5S5.672 11 6.5 11 8 11.672 8 12.5 7.328 14 6.5 14z'/%3E%3C/svg%3E"); }
        .icon-cube { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23fff'%3E%3Cpath d='M12 0L1.5 6v12L12 24l10.5-6V6L12 0zm0 2.311l8.5 4.857L12 12 3.5 7.168 12 2.311zM3 8.732l8 4.571V21.6l-8-4.571V8.732zm10 12.868v-8.297l8-4.571V17.03l-8 4.571z'/%3E%3C/svg%3E"); }
        .icon-book { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23fff'%3E%3Cpath d='M21 4H3a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1zM4 6h7v12H4V6zm9 12V6h7v12h-7z'/%3E%3C/svg%3E"); }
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
        .rainbow-link.hero {
            padding: 14px 12px;
            font-size: 1.6em;
            font-weight: bold;
            background: linear-gradient(135deg, #ff0000, #ff6600, #ffff00, #00ff00, #ff0000);
            background-size: 600% 600%;
            animation: gradient 1.5s ease infinite, heroGlow 0.5s ease-in-out infinite alternate;
            border: 3px dashed #ffff00;
            text-shadow:
                0 0 5px #fff,
                0 0 10px #ff0,
                0 0 20px #ff0,
                2px 2px 0 #f00,
                -2px -2px 0 #00f;
            letter-spacing: 4px;
            box-shadow:
                0 0 10px #ff0,
                0 0 20px #f0f,
                inset 0 0 10px rgba(255,255,0,0.3);
            font-family: "PMingLiU", "新細明體", "MingLiU", serif;
        }
        @keyframes heroGlow {
            0% { box-shadow: 0 0 10px #ff0, 0 0 20px #f0f, inset 0 0 10px rgba(255,255,0,0.3); }
            100% { box-shadow: 0 0 20px #f0f, 0 0 40px #ff0, inset 0 0 20px rgba(255,0,255,0.3); }
        }
        .level-4 .rainbow-link.hero {
            animation: gradient 1s ease infinite, heroGlow 0.3s ease-in-out infinite alternate, heroShake 0.4s ease-in-out infinite;
        }
        @keyframes heroShake {
            0% { transform: rotate(-2deg) scale(1); }
            25% { transform: rotate(2deg) scale(1.05); }
            50% { transform: rotate(-1deg) scale(0.97); }
            75% { transform: rotate(1.5deg) scale(1.03); }
            100% { transform: rotate(-2deg) scale(1); }
        }
        .level-5 .rainbow-link.hero {
            animation: gradient 0.5s ease infinite, heroGlow 0.2s ease-in-out infinite alternate, heroSpin 2s linear infinite;
        }
        .level-5 .rainbow-link {
            animation: gradient 0.8s ease infinite, btnShake 0.3s ease-in-out infinite;
        }
        .level-5 {
            animation: bgFlash 0.8s ease infinite;
        }
        .level-5 .links-row a,
        .level-5 .links a {
            animation: btnShake 0.5s ease-in-out infinite;
        }
        .level-5 .profile-img {
            animation: heroSpin 3s linear infinite;
        }
        @keyframes heroSpin {
            0% { transform: rotate(0deg) scale(1); }
            25% { transform: rotate(90deg) scale(1.1); }
            50% { transform: rotate(180deg) scale(1); }
            75% { transform: rotate(270deg) scale(1.1); }
            100% { transform: rotate(360deg) scale(1); }
        }
        @keyframes bgFlash {
            0% { background-color: #3a3a3a; }
            25% { background-color: #4a2040; }
            50% { background-color: #204a30; }
            75% { background-color: #20304a; }
            100% { background-color: #3a3a3a; }
        }
        @keyframes btnShake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-3px) rotate(-1deg); }
            75% { transform: translateX(3px) rotate(1deg); }
        }
        .level-6 {
            font-family: "Comic Sans MS", "comic sans", cursive !important;
        }
        .level-6 * {
            font-family: inherit !important;
        }
        .level-6 .rainbow-link.hero {
            animation: gradient 0.3s ease infinite, heroSpin 1s linear infinite;
            font-size: 1.8em;
        }
        .level-6 .rainbow-link {
            animation: gradient 0.4s ease infinite, btnBounce 0.6s ease-in-out infinite;
        }
        .level-6 .links-row a,
        .level-6 .links a {
            animation: btnBounce 0.4s ease-in-out infinite alternate;
        }
        .level-6 .links-row a:nth-child(2),
        .level-6 .links a:nth-child(odd) {
            animation-delay: 0.15s;
        }
        .level-6 .profile-header .avatar-bounce {
            position: fixed;
            z-index: 999;
            pointer-events: none;
        }
        .level-6 .profile-img {
            animation: heroSpin 0.25s linear infinite;
            border-color: #ff0 !important;
        }
        .level-6 .container {
            animation: containerWobble 2s ease-in-out infinite;
            border: 3px dashed #ff0;
        }
        @keyframes bgDisco {
            0% { background-color: #ff0066; }
            20% { background-color: #ffff00; }
            40% { background-color: #00ff66; }
            60% { background-color: #0066ff; }
            80% { background-color: #ff00ff; }
            100% { background-color: #ff0066; }
        }
        @keyframes btnBounce {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(3deg); }
            100% { transform: translateY(0) rotate(-3deg); }
        }
        @keyframes rainbowText {
            0% { color: #ff0000; }
            33% { color: #00ff00; }
            66% { color: #0000ff; }
            100% { color: #ff0000; }
        }
        @keyframes containerWobble {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(1deg); }
            75% { transform: rotate(-1deg); }
        }
        .toggle-level {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: 1px solid #666;
            color: #aaa;
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 4px;
            cursor: pointer;
        }
        .toggle-level:hover {
            color: #fff;
            border-color: #999;
        }
        .level-0 .rainbow-link.hero {
            animation: none;
            background: #696969;
            border: none;
            text-shadow: none;
            box-shadow: none;
            font-family: 'Helvetica Neue', Arial, sans-serif;
            letter-spacing: normal;
        }
        .level-0 .rainbow-link {
            animation: none;
            background: #696969;
        }
        .level-2 .rainbow-link.hero {
            border: none;
            text-shadow: none;
            box-shadow: none;
            font-family: 'Helvetica Neue', Arial, sans-serif;
            letter-spacing: normal;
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
                font-size: 20px;
            }
            .bio {
                font-size: 13px;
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
        var levels = [0, 2, 3, 4, 5, 6];
        var levelNames = {0: '正常人模式', 2: '有點浮誇', 3: '長輩圖模式', 4: '癲峰狀態', 5: '走火入魔', 6: '網站壞掉了'};
        var currentLevel = 2;
        function toggleLevel() {
            currentLevel = (currentLevel + 1) % levels.length;
            var lv = levels[currentLevel];
            var c = document.querySelector('.container');
            var btn = document.querySelector('.toggle-level');
            var hero = document.querySelector('.rainbow-link.hero');
            c.classList.remove('level-0', 'level-2', 'level-3', 'level-4', 'level-5', 'level-6');
            c.classList.add('level-' + lv);
            btn.textContent = '浮誇等級 Lv.' + lv;
            var texts = {
                0: '忽田各的漫畫網',
                2: '⭐ 忽田各的漫畫網 ⭐',
                3: '🌺 看漫畫保平安 闔家喜樂 🌺',
                4: '🌺💥 看漫畫保平安 闔家喜樂 💥🌺',
                5: '🌺💥🔥 看啦看啦看啦你看一下漫畫啦 🔥💥🌺',
                6: '🌺💥🔥✨ 拜託看漫畫我跪了 ✨🔥💥🌺'
            };
            hero.textContent = texts[lv];
            // Level 6: DVD bouncing avatar
            var img = document.querySelector('.profile-img');
            if (lv === 6) {
                startBounce(img);
            } else {
                stopBounce(img);
            }
        }
        var bounceRAF = null;
        function startBounce(img) {
            img.style.position = 'fixed';
            img.style.zIndex = '999';
            img.style.pointerEvents = 'none';
            var imgRect = img.getBoundingClientRect();
            var x = imgRect.left;
            var y = imgRect.top;
            var dx = 3;
            var dy = 2.5;
            var size = 80;
            function hitTest(ax, ay) {
                var btns = document.querySelectorAll('.links a, .links-row a');
                for (var i = 0; i < btns.length; i++) {
                    var r = btns[i].getBoundingClientRect();
                    var overlap = ax < r.right && ax + size > r.left && ay < r.bottom && ay + size > r.top;
                    if (overlap) {
                        var cx = ax + size / 2;
                        var cy = ay + size / 2;
                        var bx = r.left + r.width / 2;
                        var by = r.top + r.height / 2;
                        var overlapX = (size / 2 + r.width / 2) - Math.abs(cx - bx);
                        var overlapY = (size / 2 + r.height / 2) - Math.abs(cy - by);
                        if (overlapX < overlapY) {
                            dx = cx < bx ? -Math.abs(dx) : Math.abs(dx);
                        } else {
                            dy = cy < by ? -Math.abs(dy) : Math.abs(dy);
                        }
                        btns[i].style.transform = 'scale(0.9)';
                        setTimeout(function(b) { b.style.transform = ''; }.bind(null, btns[i]), 150);
                        return true;
                    }
                }
                return false;
            }
            function frame() {
                x += dx;
                y += dy;
                if (x <= 0) { x = 0; dx = Math.abs(dx); }
                if (x + size >= window.innerWidth) { x = window.innerWidth - size; dx = -Math.abs(dx); }
                if (y <= 0) { y = 0; dy = Math.abs(dy); }
                if (y + size >= window.innerHeight) { y = window.innerHeight - size; dy = -Math.abs(dy); }
                hitTest(x, y);
                img.style.left = x + 'px';
                img.style.top = y + 'px';
                bounceRAF = requestAnimationFrame(frame);
            }
            bounceRAF = requestAnimationFrame(frame);
        }
        function stopBounce(img) {
            if (bounceRAF) cancelAnimationFrame(bounceRAF);
            bounceRAF = null;
            img.style.position = '';
            img.style.zIndex = '';
            img.style.pointerEvents = '';
            img.style.left = '';
            img.style.top = '';
        }
    </script>
</head>
<body>
    <div class="container">
        <button class="toggle-level" onclick="toggleLevel()">浮誇等級 Lv.3</button>
        <div class="profile-header">
            <img src="../images/profile/ignore_normal.png" alt="Profile Image" class="profile-img">
            <div class="profile-info">
                <div class="name">忽田各</div>
                <div class="bio">大家安安oωO! 這裡是忽田各!!<br>一個興趣使然的工程師<br>聯絡方式: <a href="mailto:stvfu.fu@gmail.com" style="color:#7eb8da;text-decoration:none;">stvfu.fu@gmail.com</a></div>
            </div>
        </div>
        <div class="links">
            <div class="section-label">想看這人平時都在幹嘛</div>
            <div class="links-row">
                <a href="click.php?link=twitter"><span class="link-icon icon-x"></span>X<small>畫圖講幹話</small></a>
                <a href="click.php?link=threads"><span class="link-icon icon-threads"></span>Threads<small>聊作品講幹話</small></a>
                <a href="click.php?link=instagram"><span class="link-icon icon-instagram"></span>IG<small>偶爾更新</small></a>
            </div>

            <div class="section-label">偶爾更新</div>
            <div class="links-row">
                <a href="click.php?link=facebook"><span class="link-icon icon-facebook"></span>Facebook<small>猛少女之拳粉專</small></a>
                <a href="click.php?link=youtube"><span class="link-icon icon-youtube"></span>YouTube<small>個人頻道</small></a>
                <a href="click.php?link=plurk"><span class="link-icon icon-plurk"></span>Plurk<small>個人噗浪</small></a>
            </div>

            <div class="section-label">想看作品</div>
            <a href="click.php?link=comic" class="rainbow-link hero">🌺 看漫畫保平安 闔家喜樂 🌺</a>

            <div class="section-label">想支持或斗內</div>
            <a href="click.php?link=myship" class="rainbow-link">👉 同人誌通販賣場 👈</a>
            <a href="click.php?link=cxc"><span class="link-icon icon-book"></span>漫畫作品在線觀看</a>

            <div class="section-label">其他</div>
            <a href="click.php?link=live2d"><span class="link-icon icon-cube"></span>歷年Live2D建模列表</a>
        </div>
        <br>這網頁我跟chatgpt和claude一起寫ㄉXD<br>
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