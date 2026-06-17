<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัตินักศึกษา (Student Biography)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Prompt', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-10 px-4 flex justify-center items-center">

    <div class="max-w-4xl w-full bg-white rounded-2xl shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-3">
        
        <div class="bg-gradient-to-b from-blue-600 to-indigo-800 text-white p-8 flex flex-col items-center justify-center text-center">
            <div class="w-36 h-36 rounded-full border-4 border-white/40 overflow-hidden mb-4 shadow-lg">
                <img src="786a4b02baeace9b284aedffa95a4750.jpg" alt="Student Profile" class="w-full h-full object-cover">
            </div>
            <h1 class="text-xl font-bold mb-1">นาย ตราภูมิ น้อยพันธ์</h1>
            <p class="text-indigo-200 text-sm mb-4">รหัสนักศึกษา: 6714421001</p>
            <span class="bg-white/20 text-white text-xs px-3 py-1 rounded-full uppercase tracking-wider font-semibold">
                นักศึกษาชั้นปีที่ 3
            </span>

            <div class="w-full border-t border-white/20 my-6"></div>

            <div class="w-full text-left space-y-3 text-sm">
                <div class="flex items-center gap-3">
                    <i class="fas fa-envelope text-indigo-300 w-5 text-center"></i>
                    <span>nitcha.k@student.ac.th</span>
                </div>
                <div class="flex items-center gap-3">
                    <i class="fas fa-phone text-indigo-300 w-5 text-center"></i>
                    <span>094-552-8611</span>
                </div>
                <div class="flex items-center gap-3">
                    <i class="fas fa-map-marker-alt text-indigo-300 w-5 text-center"></i>
                    <span>จันทบุรี, ประเทศไทย</span>
                </div>
            </div>
        </div>

        <div class="md:col-span-2 p-8 space-y-6">
            <div>
                <h2 class="text-lg font-bold text-slate-800 border-b-2 border-indigo-500 pb-1 mb-3 flex items-center gap-2">
                    <i class="fas fa-graduation-cap text-indigo-600"></i> ข้อมูลการศึกษา
                </h2>
                <div class="space-y-2 text-slate-600">
                    <p><strong>คณะ:</strong> วิทยาการคอมพิวเตอร์และเทคโนโลยีสารสนเทศ</p>
                    <p><strong>สาขาวิชา:</strong> วิทยาการคอมพิวเตอร์</p>
                    <p><strong>มหาวิทยาลัย:</strong> มหาวิทยาลัยราชภัฏรำไพพรรณ๊</p>
                    <p><strong>เกรดเฉลี่ยสะสม (GPAX):</strong> 3.75</p>
                </div>
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-800 border-b-2 border-indigo-500 pb-1 mb-3 flex items-center gap-2">
                    <i class="fas fa-code text-indigo-600"></i> ทักษะความสามารถ (Skills)
                </h2>
                <div class="flex flex-wrap gap-2 pt-1">
                    <span class="bg-indigo-50 text-indigo-700 text-sm px-3 py-1 rounded-lg font-medium border border-indigo-100">HTML / CSS / Tailwind</span>
                    <span class="bg-indigo-50 text-indigo-700 text-sm px-3 py-1 rounded-lg font-medium border border-indigo-100">JavaScript (ES6)</span>
                    <span class="bg-indigo-50 text-indigo-700 text-sm px-3 py-1 rounded-lg font-medium border border-indigo-100">PHP / Laravel</span>
                    <span class="bg-indigo-50 text-indigo-700 text-sm px-3 py-1 rounded-lg font-medium border border-indigo-100">SQL / MySQL</span>
                    <span class="bg-indigo-50 text-indigo-700 text-sm px-3 py-1 rounded-lg font-medium border border-indigo-100">Git / GitHub</span>
                </div>
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-800 border-b-2 border-indigo-500 pb-1 mb-3 flex items-center gap-2">
                    <i class="fas fa-heart text-indigo-600"></i> ความสนใจและเป้าหมาย
                </h2>
                <p class="text-slate-600 leading-relaxed text-sm">
                    มีความสนใจในการพัฒนา Web Application ด้วย Full-Stack Framework โดยเฉพาะ Laravel และ Vue.js 
                    มีเป้าหมายที่ต้องการจะเป็น Software Engineer หลังจบการศึกษา และอยากศึกษาเพิ่มเติมในด้าน Cloud Computing (AWS/GCP) 
                    เพื่อนำมาประยุกต์ใช้กับการออกแบบระบบที่รองรับผู้ใช้งานจำนวนมาก
                </p>
            </div>
        </div>

    </div>

</body>
</html>