<?php
// ฟังก์ชันคลีนข้อมูลจาก Input (ตัดช่องว่าง, ลบ \, ป้องกันโค้ด HTML/XSS)
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

$errors         = [];
$fullname       = '';
$gender         = '';
$birthdate      = '';
$email          = '';
$phone          = '';
$emergencyPhone = '';
$memberType     = '2000';
$confirmRule    = '';
$memberLabel    = '';
$memberPrice    = '';
$regCode        = '';
$isSubmitted    = false;

// รับค่าจาก Input ทั้ง 7 ช่องเมื่อมีการกดยืนยันส่งฟอร์ม (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname       = clean_input($_POST['fullname'] ?? '');
    $gender         = clean_input($_POST['gender'] ?? '');
    $birthdate      = clean_input($_POST['birthdate'] ?? '');
    $rawEmail       = trim($_POST['email'] ?? '');
    $cleanEmail     = filter_var($rawEmail, FILTER_SANITIZE_EMAIL);
    $email          = htmlspecialchars($cleanEmail, ENT_QUOTES, 'UTF-8');
    $phone          = preg_replace('/[^0-9]/', '', clean_input($_POST['phone'] ?? ''));
    $emergencyPhone = preg_replace('/[^0-9]/', '', clean_input($_POST['emergency_phone'] ?? ''));
    $memberType     = clean_input($_POST['member-type'] ?? '');
    $confirmRule    = clean_input($_POST['confirm_rule'] ?? '');

    // ตรวจสอบความถูกต้องของข้อมูลทั้ง 7 ช่องหลังคลีน
    if (empty($fullname)) {
        $errors[] = "กรุณากรอกชื่อ - นามสกุล";
    }
    if (!in_array($gender, ['ชาย', 'หญิง', 'ไม่ระบุ'])) {
        $errors[] = "กรุณาเลือกเพศ";
    }
    if (empty($birthdate)) {
        $errors[] = "กรุณาระบุวันเกิด";
    }
    if (empty($cleanEmail) || !filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "รูปแบบอีเมลไม่ถูกต้อง (เช่น example@email.com)";
    }
    if (!preg_match('/^0[0-9]{9}$/', $phone)) {
        $errors[] = "เบอร์โทรศัพท์ต้องเป็นตัวเลข 10 หลัก และขึ้นต้นด้วย 0";
    }
    if (!preg_match('/^0[0-9]{9}$/', $emergencyPhone)) {
        $errors[] = "เบอร์ติดต่อฉุกเฉินต้องเป็นตัวเลข 10 หลัก และขึ้นต้นด้วย 0";
    }
    if (!in_array($memberType, ['2000', '10000'])) {
        $errors[] = "กรุณาเลือกประเภทสมาชิกให้ถูกต้อง";
    }
    if ($confirmRule !== '1') {
        $errors[] = "กรุณาติ๊กช่องยืนยันความถูกต้องของข้อมูลและยอมรับเงื่อนไขการใช้บริการ";
    }

    if (empty($errors)) {
        if ($memberType === '10000') {
            $memberLabel = 'ประเภทสมาชิกพรีเมียม';
            $memberPrice = '10,000 บาท / ปี';
        } else {
            $memberLabel = 'ประเภทสมาชิกปกติ';
            $memberPrice = '2,000 บาท / ปี';
        }
        $regCode     = 'CD-' . date('Ymd') . '-' . rand(100, 999);
        $isSubmitted = true;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิกสระว่ายน้ำชลเดชน์ - W05</title>
    <!-- Google Fonts: Prompt -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS v4 -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background: radial-gradient(circle at 25% 20%, #e0f2fe 0%, #7dd3fc 40%, #0284c7 85%, #0c4a6e 100%);
        }

        /* มังกรวารีขนาดเต็มจออลังการ */
        .giant-dragon-bg {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .giant-dragon-svg {
            width: 105vw;
            height: 105vh;
            min-width: 1150px;
            object-fit: cover;
            animation: dragonEpicFloat 6s ease-in-out infinite;
            filter: drop-shadow(0 20px 35px rgba(7, 89, 133, 0.35));
        }

        @keyframes dragonEpicFloat {
            0%, 100% { transform: translateY(0px) scale(1); }
            50%      { transform: translateY(-16px) scale(1.015); }
        }

        /* แสงออร่ามังกร */
        .dragon-aura {
            animation: auraPulse 3.5s ease-in-out infinite;
        }
        @keyframes auraPulse {
            0%, 100% { opacity: 0.35; }
            50%      { opacity: 0.7; }
        }

        /* ลำแสงน้ำยักษ์พุ่งออกจากปากมังกร */
        .mega-water-jet {
            stroke-dasharray: 45 20;
            animation: megaJetFlow 0.7s linear infinite;
        }
        .mega-water-core {
            stroke-dasharray: 30 15;
            animation: megaJetFlow 0.45s linear infinite;
        }

        @keyframes megaJetFlow {
            0%   { stroke-dashoffset: 65; }
            100% { stroke-dashoffset: 0; }
        }

        /* ละอองน้ำและเกลียวคลื่นแตกกระจาย */
        .water-splash {
            animation: splashPop 1.6s ease-out infinite;
        }

        @keyframes splashPop {
            0%   { transform: translate(0, 0) scale(0.4); opacity: 0.95; }
            60%  { opacity: 0.85; }
            100% { transform: translate(65px, 35px) scale(1.6); opacity: 0; }
        }

        /* คลื่นยักษ์ด้านล่าง */
        .waves-container {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 26vh;
            min-height: 150px;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }

        .waves {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .parallax > use {
            animation: move-forever 22s cubic-bezier(.55, .5, .45, .5) infinite;
        }
        .parallax > use:nth-child(1) { animation-delay: -2s; animation-duration: 6s; }
        .parallax > use:nth-child(2) { animation-delay: -3s; animation-duration: 9s; }
        .parallax > use:nth-child(3) { animation-delay: -4s; animation-duration: 12s; }
        .parallax > use:nth-child(4) { animation-delay: -5s; animation-duration: 18s; }

        @keyframes move-forever {
            0%   { transform: translate3d(-90px, 0, 0); }
            100% { transform: translate3d(85px, 0, 0); }
        }

        /* ฟองอากาศลอยทั่วฉาก */
        .bubble {
            position: fixed;
            bottom: -50px;
            border-radius: 9999px;
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.9), rgba(186,230,253,0.35));
            box-shadow: 0 0 12px rgba(255, 255, 255, 0.6);
            pointer-events: none;
            z-index: 1;
            animation: floatUp linear infinite;
        }

        @keyframes floatUp {
            0%   { transform: translateY(0) scale(0.7); opacity: 0; }
            15%  { opacity: 0.85; }
            85%  { opacity: 0.6; }
            100% { transform: translateY(-110vh) scale(1.3); opacity: 0; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between text-slate-800 antialiased relative overflow-x-hidden">

    <!-- มังกรวารีตัวใหญ่เต็มพื้นหลัง -->
    <div class="giant-dragon-bg" aria-hidden="true">
        <svg viewBox="0 0 1440 820" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice" class="giant-dragon-svg">
            <defs>
                <linearGradient id="epicDragonBody" x1="40" y1="680" x2="680" y2="180" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#0c4a6e" />
                    <stop offset="40%" stop-color="#1d4ed8" />
                    <stop offset="75%" stop-color="#0284c7" />
                    <stop offset="100%" stop-color="#06b6d4" />
                </linearGradient>
                <linearGradient id="epicBelly" x1="60" y1="700" x2="620" y2="250" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#7dd3fc" />
                    <stop offset="50%" stop-color="#e0f2fe" />
                    <stop offset="100%" stop-color="#ffffff" />
                </linearGradient>
                <linearGradient id="goldenHorn" x1="340" y1="60" x2="490" y2="240" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#fef08a" />
                    <stop offset="55%" stop-color="#facc15" />
                    <stop offset="100%" stop-color="#ca8a04" />
                </linearGradient>
                <linearGradient id="megaStream" x1="590" y1="275" x2="1460" y2="540" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0.98" />
                    <stop offset="30%" stop-color="#bae6fd" stop-opacity="0.9" />
                    <stop offset="70%" stop-color="#38bdf8" stop-opacity="0.65" />
                    <stop offset="100%" stop-color="#0284c7" stop-opacity="0.1" />
                </linearGradient>
                <radialGradient id="dragonGlow" cx="50%" cy="50%" r="50%">
                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0.65" />
                    <stop offset="60%" stop-color="#38bdf8" stop-opacity="0.2" />
                    <stop offset="100%" stop-color="#0284c7" stop-opacity="0" />
                </radialGradient>
            </defs>

            <circle cx="490" cy="270" r="340" fill="url(#dragonGlow)" class="dragon-aura" />
            <path d="M-80 780 C 60 660, 210 730, 270 590 C 330 450, 120 420, 200 280 C 260 175, 390 215, 455 245"
                  stroke="url(#epicDragonBody)" stroke-width="92" stroke-linecap="round" />
            <path d="M-60 795 C 75 680, 225 745, 285 605 C 345 465, 145 435, 222 295 C 275 198, 395 232, 455 258"
                  stroke="url(#epicBelly)" stroke-width="28" stroke-linecap="round" stroke-dasharray="22 16" opacity="0.85" />

            <path d="M95 660 L 55 575 L 155 635 Z" fill="#38bdf8" opacity="0.9" />
            <path d="M235 615 L 315 565 L 265 665 Z" fill="#0ea5e9" opacity="0.9" />
            <path d="M185 455 L 95 405 L 175 375 Z" fill="#38bdf8" opacity="0.9" />
            <path d="M225 260 L 165 180 L 270 215 Z" fill="#7dd3fc" opacity="0.95" />

            <path d="M335 375 C 375 415, 415 415, 445 395" stroke="#1d4ed8" stroke-width="24" stroke-linecap="round" />
            <path d="M445 395 L 478 382 M445 395 L 482 402 M445 395 L 468 422" stroke="#fef08a" stroke-width="6" stroke-linecap="round" />

            <path d="M425 215 C 345 160, 275 185, 235 230 C 295 225, 355 230, 410 245 Z" fill="#38bdf8" />
            <path d="M415 255 C 325 255, 265 295, 240 345 C 305 325, 360 305, 415 290 Z" fill="#0284c7" />

            <path d="M445 185 C 390 95, 325 45, 265 40 C 320 82, 368 125, 412 198 Z" fill="url(#goldenHorn)" />
            <path d="M475 178 C 445 85, 405 30, 355 18 C 395 68, 422 115, 448 188 Z" fill="url(#goldenHorn)" />

            <path d="M420 195 C 475 155, 565 165, 625 202 C 645 215, 635 242, 605 246 L 530 250 L 605 282 C 620 292, 600 315, 565 312 C 495 310, 440 292, 415 262 Z"
                  fill="url(#epicDragonBody)" />
            <path d="M465 182 C 505 168, 545 174, 575 190" stroke="#7dd3fc" stroke-width="10" stroke-linecap="round" />
            <path d="M490 276 L 598 302 C 588 326, 542 332, 485 312 Z" fill="#0c4a6e" />

            <polygon points="572,243 584,268 595,244" fill="#ffffff" />
            <polygon points="535,247 544,266 553,248" fill="#ffffff" />
            <polygon points="566,296 576,274 587,298" fill="#ffffff" />

            <ellipse cx="512" cy="210" rx="16" ry="10" transform="rotate(-12 512 210)" fill="#fef08a" />
            <circle cx="515" cy="210" r="5.5" fill="#0f172a" />
            <circle cx="517" cy="208" r="2" fill="#ffffff" />

            <path d="M585 224 C 660 155, 745 185, 825 125 C 885 80, 945 110, 995 75"
                  stroke="#e0f2fe" stroke-width="6" stroke-linecap="round" opacity="0.9" />
            <path d="M575 235 C 655 205, 725 255, 810 215 C 875 185, 925 225, 980 195"
                  stroke="#38bdf8" stroke-width="4.5" stroke-linecap="round" opacity="0.85" />

            <path d="M595 266 Q 890 285, 1480 560"
                  stroke="url(#megaStream)" stroke-width="95" stroke-linecap="round" />
            <path d="M595 266 Q 890 285, 1480 560"
                  stroke="#ffffff" stroke-width="28" stroke-linecap="round" class="mega-water-jet" />
            <path d="M605 252 Q 920 255, 1460 490"
                  stroke="#e0f2fe" stroke-width="14" stroke-linecap="round" class="mega-water-core" />
            <path d="M600 282 Q 860 325, 1420 620"
                  stroke="#7dd3fc" stroke-width="18" stroke-linecap="round" class="mega-water-core" />

            <circle cx="720" cy="260" r="14" fill="#ffffff" class="water-splash" style="animation-delay: 0s;" />
            <circle cx="840" cy="295" r="20" fill="#e0f2fe" class="water-splash" style="animation-delay: 0.25s;" />
            <circle cx="960" cy="345" r="24" fill="#ffffff" class="water-splash" style="animation-delay: 0.5s;" />
            <circle cx="1090" cy="400" r="28" fill="#bae6fd" class="water-splash" style="animation-delay: 0.75s;" />
            <circle cx="1220" cy="465" r="32" fill="#ffffff" class="water-splash" style="animation-delay: 1s;" />
            <circle cx="1340" cy="520" r="26" fill="#7dd3fc" class="water-splash" style="animation-delay: 1.25s;" />
        </svg>
    </div>

    <!-- ฟองอากาศ -->
    <div class="bubble w-5 h-5 left-[10%]" style="animation-duration: 10s; animation-delay: 0s;"></div>
    <div class="bubble w-8 h-8 left-[25%]" style="animation-duration: 14s; animation-delay: 2s;"></div>
    <div class="bubble w-4 h-4 left-[55%]" style="animation-duration: 9s; animation-delay: 1s;"></div>
    <div class="bubble w-7 h-7 left-[78%]" style="animation-duration: 13s; animation-delay: 3.5s;"></div>
    <div class="bubble w-6 h-6 left-[90%]" style="animation-duration: 11s; animation-delay: 1.8s;"></div>

    <!-- แอนิเมชันคลื่นน้ำ 4 ชั้นด้านล่าง -->
    <div class="waves-container">
        <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
             viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
            <defs>
                <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
            </defs>
            <g class="parallax">
                <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(14, 165, 233, 0.35)" />
                <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(2, 132, 199, 0.45)" />
                <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(3, 105, 161, 0.6)" />
                <use xlink:href="#gentle-wave" x="48" y="7" fill="rgba(7, 89, 133, 0.88)" />
            </g>
        </svg>
    </div>

    <!-- แถบหัวข้อด้านบน -->
    <header class="relative z-10 bg-white/70 backdrop-blur-md border-b border-white/60 px-6 py-4 shadow-sm">
        <div class="max-w-3xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-sky-500 to-blue-700 text-white flex items-center justify-center shadow-md shadow-sky-600/30">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 15c2.483 0 4.345-1.5 6-3 1.655 1.5 3.517 3 6 3s4.345-1.5 6-3M3 19c2.483 0 4.345-1.5 6-3 1.655 1.5 3.517 3 6 3s4.345-1.5 6-3M3 11c2.483 0 4.345-1.5 6-3 1.655 1.5 3.517 3 6 3s4.345-1.5 6-3" />
                    </svg>
                </div>
                <div>
                    <span class="font-bold text-lg text-slate-900 block leading-tight">สระว่ายน้ำชลเดชน์</span>
                    <span class="text-[11px] font-semibold text-blue-800">CHOLDECH SWIMMING CLUB</span>
                </div>
            </div>
            <span class="text-xs font-semibold px-3.5 py-1.5 rounded-full bg-white/85 text-blue-900 border border-sky-200 shadow-2xs">
                W05 • สิทธิพร ทองใบ
            </span>
        </div>
    </header>

    <!-- เนื้อหาหลัก (การ์ดกระจกโปร่งแสง 7 ช่องกรอกข้อมูล) -->
    <main class="relative z-10 max-w-2xl mx-auto px-6 py-8 w-full flex-grow flex items-center">
        <div class="w-full bg-white/75 backdrop-blur-md p-6 sm:p-9 rounded-3xl shadow-2xl shadow-blue-950/20 border border-white/80">
            
            <!-- แบนเนอร์หัวข้อ -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-800/95 via-sky-600/95 to-cyan-500/95 p-6 text-white mb-6 shadow-md">
                <div class="absolute -right-8 -bottom-8 w-36 h-36 rounded-full border-[14px] border-white/15 pointer-events-none"></div>
                <div class="relative z-10">
                    <span class="inline-block px-3 py-0.5 rounded-full bg-white/20 backdrop-blur-xs text-[11px] font-semibold tracking-wider mb-2">
                        MEMBERSHIP REGISTRATION (7 FIELDS)
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">ยินดีต้อนรับสู่หน้าแรก</h1>
                    <h2 class="text-sm sm:text-base text-sky-100 font-medium mt-1">แบบฟอร์มสมัครสมาชิกสระว่ายน้ำชลเดชน์</h2>
                </div>
            </div>

            <!-- แจ้งเตือนเมื่อกรอกข้อมูลไม่ครบ/ไม่ถูกต้อง -->
            <?php if (!empty($errors)): ?>
                <div class="mb-6 bg-rose-50/95 border-l-4 border-rose-500 p-4 rounded-2xl text-sm text-rose-700">
                    <p class="font-bold text-rose-800 mb-1">กรุณาตรวจสอบข้อมูลอีกครั้ง:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <?php foreach ($errors as $err): ?>
                            <li><?= $err ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- ฟอร์มรับค่า Input ครบทั้ง 7 ช่อง -->
            <form id="registerForm" action="" method="post" class="space-y-4">
                
                <!-- ช่องที่ 1: ชื่อ - นามสกุล -->
                <div>
                    <label for="fullname" class="block text-sm font-semibold text-slate-800 mb-1">1. ชื่อ - นามสกุล <span class="text-blue-600">*</span></label>
                    <input type="text" name="fullname" id="fullname" value="<?= $fullname ?>" placeholder="กรอกชื่อ - นามสกุล" required
                           class="w-full rounded-xl border border-sky-200 bg-white/85 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-3 focus:ring-sky-400/30 focus:outline-none transition">
                </div>

                <!-- ช่องที่ 2 และ 3: เพศ + วันเกิด -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="gender" class="block text-sm font-semibold text-slate-800 mb-1">2. เพศ <span class="text-blue-600">*</span></label>
                        <select name="gender" id="gender" required
                                class="w-full rounded-xl border border-sky-200 bg-white/85 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:ring-3 focus:ring-sky-400/30 focus:outline-none transition">
                            <option value="">-- เลือกเพศ --</option>
                            <option value="ชาย" <?= $gender === 'ชาย' ? 'selected' : '' ?>>ชาย</option>
                            <option value="หญิง" <?= $gender === 'หญิง' ? 'selected' : '' ?>>หญิง</option>
                            <option value="ไม่ระบุ" <?= $gender === 'ไม่ระบุ' ? 'selected' : '' ?>>ไม่ระบุ</option>
                        </select>
                    </div>

                    <div>
                        <label for="birthdate" class="block text-sm font-semibold text-slate-800 mb-1">3. วันเดือนปีเกิด <span class="text-blue-600">*</span></label>
                        <input type="date" name="birthdate" id="birthdate" value="<?= $birthdate ?>" max="<?= date('Y-m-d') ?>" required
                               class="w-full rounded-xl border border-sky-200 bg-white/85 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:ring-3 focus:ring-sky-400/30 focus:outline-none transition">
                    </div>
                </div>

                <!-- ช่องที่ 4: อีเมล -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800 mb-1">4. อีเมลล์ <span class="text-blue-600">*</span></label>
                    <input type="email" name="email" id="email" value="<?= $email ?>" placeholder="กรอกอีเมลล์ (เช่น example@email.com)" required
                           class="w-full rounded-xl border border-sky-200 bg-white/85 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-3 focus:ring-sky-400/30 focus:outline-none transition">
                </div>

                <!-- ช่องที่ 5 และ 6: เบอร์โทรศัพท์ + เบอร์ติดต่อฉุกเฉิน -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-slate-800 mb-1">5. โทรศัพท์ <span class="text-blue-600">*</span></label>
                        <input type="tel" name="phone" id="phone" value="<?= $phone ?>" placeholder="เบอร์โทรศัพท์ (10 หลัก)" maxlength="10" required
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                               class="w-full rounded-xl border border-sky-200 bg-white/85 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-3 focus:ring-sky-400/30 focus:outline-none transition">
                    </div>

                    <div>
                        <label for="emergency_phone" class="block text-sm font-semibold text-slate-800 mb-1">6. เบอร์ติดต่อฉุกเฉิน <span class="text-blue-600">*</span></label>
                        <input type="tel" name="emergency_phone" id="emergency_phone" value="<?= $emergencyPhone ?>" placeholder="เบอร์ผู้ปกครอง/ญาติ (10 หลัก)" maxlength="10" required
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                               class="w-full rounded-xl border border-sky-200 bg-white/85 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-3 focus:ring-sky-400/30 focus:outline-none transition">
                    </div>
                </div>

                <!-- ช่องที่ 7: ประเภทสมาชิก -->
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-2">7. ประเภทสมาชิก <span class="text-blue-600">*</span></label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <label for="member-normal" class="relative flex items-start gap-3 p-4 rounded-2xl border-2 border-white/80 bg-white/75 hover:border-sky-400 cursor-pointer transition has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/90 has-[:checked]:shadow-sm">
                            <input type="radio" name="member-type" id="member-normal" value="2000" <?= $memberType !== '10000' ? 'checked' : '' ?> class="mt-1 text-blue-600 focus:ring-blue-500">
                            <div>
                                <span class="block text-sm font-bold text-slate-900">ประเภทสมาชิกปกติ</span>
                                <span class="block text-xs font-semibold text-blue-700 mt-0.5">ปีละ 2,000 บาท</span>
                            </div>
                        </label>

                        <label for="member-premium" class="relative flex items-start gap-3 p-4 rounded-2xl border-2 border-white/80 bg-white/75 hover:border-sky-400 cursor-pointer transition has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/90 has-[:checked]:shadow-sm">
                            <input type="radio" name="member-type" id="member-premium" value="10000" <?= $memberType === '10000' ? 'checked' : '' ?> class="mt-1 text-blue-600 focus:ring-blue-500">
                            <div>
                                <span class="block text-sm font-bold text-slate-900">ประเภทสมาชิกพรีเมียม</span>
                                <span class="block text-xs font-semibold text-cyan-800 mt-0.5">ปีละ 10,000 บาท</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- ช่องติ๊กยืนยันก่อนสมัคร -->
                <div class="p-3.5 rounded-2xl bg-white/75 border border-sky-200/80">
                    <label for="confirm_rule" class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="confirm_rule" id="confirm_rule" value="1" <?= $confirmRule === '1' ? 'checked' : '' ?> required
                               class="mt-1 w-4 h-4 rounded border-sky-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs sm:text-sm text-slate-800 leading-relaxed">
                            ข้าพเจ้ายืนยันว่าข้อมูลทั้ง 7 ช่องข้างต้นเป็นความจริง และยินยอมปฏิบัติตามกฎระเบียบของสระว่ายน้ำชลเดชน์ <span class="text-rose-600">*</span>
                        </span>
                    </label>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="button" onclick="openConfirmModal()"
                            class="w-full sm:w-auto bg-gradient-to-r from-blue-700 via-sky-600 to-cyan-500 hover:from-blue-800 hover:to-cyan-600 text-white font-semibold px-8 py-3 rounded-xl shadow-lg shadow-blue-700/30 hover:shadow-blue-700/45 active:scale-[0.99] transition cursor-pointer">
                        Register • สมัครสมาชิก
                    </button>
                </div>
            </form>

            <!-- บัตรยืนยันการสมัครสำเร็จ (แสดงครบทั้ง 7 ช่องหลังคลีนข้อมูลแล้ว) -->
            <?php if ($isSubmitted): ?>
                <div class="mt-7 pt-6 border-t border-sky-200/80">
                    <div class="bg-white/90 border-2 border-blue-500/70 rounded-2xl p-5 shadow-md">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sky-200 pb-3 mb-4">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-bold">✓</span>
                                <div>
                                    <h3 class="text-base font-bold text-blue-950">ยืนยันการสมัครสมาชิกสำเร็จ!</h3>
                                    <p class="text-xs text-sky-700">ข้อมูลทั้ง 7 ช่องผ่านการคลีนและบันทึกเรียบร้อยแล้ว</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold px-3 py-1 rounded-lg bg-sky-100 text-blue-900 border border-sky-200">
                                รหัสใบสมัคร: <?= $regCode ?>
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-800">
                            <div class="bg-sky-50/80 p-3 rounded-xl border border-sky-100 sm:col-span-2">
                                <span class="text-xs text-slate-500 block">1. ชื่อ - นามสกุล (Fullname)</span>
                                <span class="font-bold text-blue-950"><?= $fullname ?></span>
                            </div>
                            <div class="bg-sky-50/80 p-3 rounded-xl border border-sky-100">
                                <span class="text-xs text-slate-500 block">2. เพศ (Gender)</span>
                                <span class="font-bold text-blue-950"><?= $gender ?></span>
                            </div>
                            <div class="bg-sky-50/80 p-3 rounded-xl border border-sky-100">
                                <span class="text-xs text-slate-500 block">3. วันเดือนปีเกิด (Birthdate)</span>
                                <span class="font-bold text-blue-950"><?= $birthdate ?></span>
                            </div>
                            <div class="bg-sky-50/80 p-3 rounded-xl border border-sky-100 sm:col-span-2">
                                <span class="text-xs text-slate-500 block">4. อีเมล (Email)</span>
                                <span class="font-bold text-blue-950"><?= $email ?></span>
                            </div>
                            <div class="bg-sky-50/80 p-3 rounded-xl border border-sky-100">
                                <span class="text-xs text-slate-500 block">5. เบอร์โทรศัพท์ (Phone)</span>
                                <span class="font-bold text-blue-950"><?= $phone ?></span>
                            </div>
                            <div class="bg-sky-50/80 p-3 rounded-xl border border-sky-100">
                                <span class="text-xs text-slate-500 block">6. เบอร์ติดต่อฉุกเฉิน (Emergency)</span>
                                <span class="font-bold text-blue-950"><?= $emergencyPhone ?></span>
                            </div>
                            <div class="bg-sky-50/80 p-3 rounded-xl border border-sky-100 sm:col-span-2">
                                <span class="text-xs text-slate-500 block">7. แพ็กเกจสมาชิก (Member Type)</span>
                                <span class="font-bold text-cyan-800"><?= $memberLabel ?> (<?= $memberPrice ?>)</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- หน้าต่างป๊อปอัป (Modal) ยืนยันข้อมูลทั้ง 7 ช่องก่อนส่งฟอร์ม -->
    <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-sky-100">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-11 h-11 rounded-2xl bg-sky-100 text-blue-600 flex items-center justify-center font-bold text-xl">
                    ?
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-800">ยืนยันข้อมูลการสมัครสมาชิก</h3>
                    <p class="text-xs text-slate-500">กรุณาตรวจสอบข้อมูลทั้ง 7 ช่องก่อนกดยืนยัน</p>
                </div>
            </div>

            <div class="bg-sky-50/80 border border-sky-100 rounded-2xl p-4 space-y-2 text-sm text-slate-700 mb-6">
                <p><span class="font-semibold text-slate-500">1. ชื่อ-นามสกุล:</span> <span id="modalName" class="font-bold text-slate-900"></span></p>
                <p><span class="font-semibold text-slate-500">2. เพศ:</span> <span id="modalGender" class="font-bold text-slate-900"></span></p>
                <p><span class="font-semibold text-slate-500">3. วันเกิด:</span> <span id="modalBirthdate" class="font-bold text-slate-900"></span></p>
                <p><span class="font-semibold text-slate-500">4. อีเมล:</span> <span id="modalEmail" class="font-bold text-slate-900"></span></p>
                <p><span class="font-semibold text-slate-500">5. โทรศัพท์:</span> <span id="modalPhone" class="font-bold text-slate-900"></span></p>
                <p><span class="font-semibold text-slate-500">6. ติดต่อฉุกเฉิน:</span> <span id="modalEmergency" class="font-bold text-slate-900"></span></p>
                <p><span class="font-semibold text-slate-500">7. ประเภทสมาชิก:</span> <span id="modalType" class="font-bold text-blue-700"></span></p>
            </div>

            <div class="flex items-center justify-end gap-3">
                <button type="button" onclick="closeConfirmModal()"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                    แก้ไขข้อมูล
                </button>
                <button type="button" onclick="submitConfirmedForm()"
                        class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 shadow-md shadow-blue-600/25 transition cursor-pointer">
                    ✓ ยืนยันการสมัคร
                </button>
            </div>
        </div>
    </div>

    <!-- ท้ายเว็บ -->
    <footer class="relative z-10 py-5 px-6 text-center text-xs text-white font-medium drop-shadow-sm">
        &copy; 2026 สิทธิพร ทองใบ • ระบบสมัครสมาชิกสระว่ายน้ำชลเดชน์ (W05)
    </footer>

    <script>
        function openConfirmModal() {
            const form = document.getElementById('registerForm');
            if (!form.reportValidity()) {
                return;
            }

            const name = document.getElementById('fullname').value.trim();
            const gender = document.getElementById('gender').value;
            const birthdate = document.getElementById('birthdate').value;
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const emergency = document.getElementById('emergency_phone').value.trim();
            const memberRadio = document.querySelector('input[name="member-type"]:checked');
            const typeText = memberRadio && memberRadio.value === '10000'
                ? 'ประเภทสมาชิกพรีเมียม (ปีละ 10,000 บาท)'
                : 'ประเภทสมาชิกปกติ (ปีละ 2,000 บาท)';

            document.getElementById('modalName').textContent = name;
            document.getElementById('modalGender').textContent = gender;
            document.getElementById('modalBirthdate').textContent = birthdate;
            document.getElementById('modalEmail').textContent = email;
            document.getElementById('modalPhone').textContent = phone;
            document.getElementById('modalEmergency').textContent = emergency;
            document.getElementById('modalType').textContent = typeText;

            const modal = document.getElementById('confirmModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeConfirmModal() {
            const modal = document.getElementById('confirmModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function submitConfirmedForm() {
            document.getElementById('registerForm').submit();
        }
    </script>

</body>
</html>