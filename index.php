<!doctype html>
<html lang="id" class="h-full">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laju Reaksi - Pembelajaran Kimia Interaktif</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="_sdk/element_sdk.js"></script>
  <script src="_sdk/data_sdk.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Poppins', sans-serif; }
    
    .gradient-bg {
      background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #d97706 100%);
    }
    
    .card-hover {
      transition: all 0.3s ease;
    }
    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 40px rgba(251, 191, 36, 0.3);
    }
    
    .beaker {
      position: relative;
      width: 120px;
      height: 160px;
      background: linear-gradient(180deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.3) 100%);
      border: 4px solid #64748b;
      border-top: none;
      border-radius: 0 0 20px 20px;
      overflow: hidden;
    }
    
    .liquid {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      transition: all 0.5s ease;
    }
    
    .bubbles {
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
    }
    
    .bubble {
      position: absolute;
      background: rgba(255,255,255,0.6);
      border-radius: 50%;
      animation: rise 2s infinite;
    }
    
    @keyframes rise {
      0% { transform: translateY(0) scale(1); opacity: 1; }
      100% { transform: translateY(-120px) scale(0.5); opacity: 0; }
    }
    
    .thermometer {
      width: 30px;
      height: 120px;
      background: #fff;
      border: 3px solid #64748b;
      border-radius: 15px 15px 0 0;
      position: relative;
      overflow: hidden;
    }
    
    .mercury {
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 12px;
      background: linear-gradient(180deg, #ef4444, #dc2626);
      border-radius: 6px;
      transition: height 0.5s ease;
    }
    
    .particle {
      position: absolute;
      width: 12px;
      height: 12px;
      border-radius: 50%;
      animation: moveParticle 3s infinite linear;
    }
    
    @keyframes moveParticle {
      0% { transform: translate(0, 0); }
      25% { transform: translate(30px, -20px); }
      50% { transform: translate(60px, 10px); }
      75% { transform: translate(30px, 30px); }
      100% { transform: translate(0, 0); }
    }
    
    .pulse-animation {
      animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }
    
    .slide-in {
      animation: slideIn 0.5s ease forwards;
    }
    
    @keyframes slideIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .progress-bar {
      transition: width 0.5s ease;
    }
    
    .nav-link {
      position: relative;
    }
    
    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 3px;
      background: #fbbf24;
      transition: width 0.3s ease;
    }
    
    .nav-link:hover::after,
    .nav-link.active::after {
      width: 100%;
    }
    
    .toast {
      animation: toastIn 0.3s ease forwards;
    }
    
    @keyframes toastIn {
      from { opacity: 0; transform: translateX(100px); }
      to { opacity: 1; transform: translateX(0); }
    }
    
    .catalyst-active .particle {
      animation-duration: 0.5s !important;
    }
    
    .flame {
      width: 20px;
      height: 30px;
      background: linear-gradient(180deg, #fbbf24 0%, #f97316 50%, #ef4444 100%);
      border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
      animation: flicker 0.5s infinite alternate;
    }
    
    @keyframes flicker {
      0% { transform: scale(1) rotate(-2deg); }
      100% { transform: scale(1.1) rotate(2deg); }
    }
    
    .collision-flash {
      animation: flash 0.2s ease;
    }
    
    @keyframes flash {
      0%, 100% { background: transparent; }
      50% { background: rgba(251, 191, 36, 0.5); }
    }
  </style>
  <style>body { box-sizing: border-box; }</style>
 </head>
 <body class="h-full bg-amber-50 overflow-auto">
  <div id="app" class="min-h-full w-full"><!-- Login Page -->
   <div id="login-page" class="min-h-full flex items-center justify-center p-4">
    <div class="w-full max-w-md">
     <div class="text-center mb-8 slide-in">
      <div class="w-24 h-24 mx-auto mb-4 gradient-bg rounded-full flex items-center justify-center shadow-lg">
       <svg class="w-14 h-14 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
       </svg>
      </div>
      <h1 class="text-3xl font-bold text-gray-800 mb-2">Laju Reaksi</h1>
      <p class="text-gray-600">Pembelajaran Kimia Interaktif</p>
     </div>
     <div class="bg-white rounded-2xl shadow-xl p-8 slide-in" style="animation-delay: 0.2s">
      <div class="flex mb-6 bg-amber-100 rounded-xl p-1"><button id="btn-student-mode" onclick="setLoginMode('student')" class="flex-1 py-3 rounded-lg font-semibold transition-all bg-amber-500 text-white"> ‍ Siswa </button> <button id="btn-teacher-mode" onclick="setLoginMode('teacher')" class="flex-1 py-3 rounded-lg font-semibold transition-all text-gray-600"> ‍ Guru </button>
      </div><!-- Student Login -->
      <div id="student-login">
       <div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label> <input type="text" id="student-name" class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none transition-colors" placeholder="Masukkan nama lengkap">
       </div>
       <div class="mb-6"><label class="block text-sm font-medium text-gray-700 mb-2">Kelas</label> <select id="student-class" class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none transition-colors"> <option value="">Pilih Kelas</option> <option value="XI IPA 1">XI IPA 1</option> <option value="XI IPA 2">XI IPA 2</option> <option value="XI IPA 3">XI IPA 3</option> <option value="XI IPA 4">XI IPA 4</option> <option value="XI IPA 5">XI IPA 5</option> </select>
       </div><button onclick="loginStudent()" class="w-full py-4 gradient-bg text-white font-bold rounded-xl hover:opacity-90 transition-opacity shadow-lg"> Masuk sebagai Siswa </button>
      </div><!-- Teacher Login -->
      <div id="teacher-login" class="hidden">
       <div class="mb-6"><label class="block text-sm font-medium text-gray-700 mb-2">Password Guru</label> <input type="password" id="teacher-password" class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none transition-colors" placeholder="Masukkan password">
       </div><button onclick="loginTeacher()" class="w-full py-4 gradient-bg text-white font-bold rounded-xl hover:opacity-90 transition-opacity shadow-lg"> Masuk sebagai Guru </button>
      </div>
     </div>
    </div>
   </div><!-- Main App -->
   <div id="main-app" class="hidden min-h-full flex flex-col"><!-- Navigation -->
    <nav class="gradient-bg shadow-lg sticky top-0 z-50">
     <div class="max-w-7xl mx-auto px-4">
      <div class="flex items-center justify-between h-16">
       <div class="flex items-center space-x-3">
        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
         <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
         </svg>
        </div><span class="text-white font-bold text-lg hidden sm:block">Laju Reaksi</span>
       </div>
       <div class="flex items-center space-x-1 sm:space-x-4" id="student-nav"><button onclick="showPage('home')" class="nav-link px-2 sm:px-4 py-2 text-white font-medium text-sm" data-page="home">  <span class="hidden sm:inline">Home</span> </button> <button onclick="showPage('materi')" class="nav-link px-2 sm:px-4 py-2 text-white font-medium text-sm" data-page="materi"> 📚 <span class="hidden sm:inline">Materi</span> </button> <button onclick="showPage('praktikum')" class="nav-link px-2 sm:px-4 py-2 text-white font-medium text-sm" data-page="praktikum"> 🔬 <span class="hidden sm:inline">Praktikum</span> </button> <button onclick="showPage('kuis')" class="nav-link px-2 sm:px-4 py-2 text-white font-medium text-sm" data-page="kuis"> 📝 <span class="hidden sm:inline">Kuis</span> </button> <button onclick="showPage('progress')" class="nav-link px-2 sm:px-4 py-2 text-white font-medium text-sm" data-page="progress">  <span class="hidden sm:inline">Progress</span> </button>
       </div>
       <div class="flex items-center space-x-1 sm:space-x-4 hidden" id="teacher-nav"><button onclick="showPage('teacher-home')" class="nav-link px-2 sm:px-4 py-2 text-white font-medium text-sm" data-page="teacher-home">  <span class="hidden sm:inline">Dashboard</span> </button> <button onclick="showPage('data-siswa')" class="nav-link px-2 sm:px-4 py-2 text-white font-medium text-sm" data-page="data-siswa"> 👥 <span class="hidden sm:inline">Data Siswa</span> </button> <button onclick="showPage('kelola-konten')" class="nav-link px-2 sm:px-4 py-2 text-white font-medium text-sm" data-page="kelola-konten"> ⚙ <span class="hidden sm:inline">Kelola</span> </button>
       </div>
       <div class="flex items-center space-x-2"><span id="user-display" class="text-white text-sm hidden sm:block"></span> <button onclick="logout()" class="bg-white/20 hover:bg-white/30 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors"> Keluar </button>
       </div>
      </div>
     </div>
    </nav><!-- Content Area -->
    <div id="content-area" class="flex-1 p-4 sm:p-6"><!-- Home Page (Siswa) -->
     <div id="page-home" class="page max-w-7xl mx-auto">
      <div class="text-center mb-8 slide-in">
       <h1 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-4">Selamat Datang di Pembelajaran Laju Reaksi! 🧪</h1>
       <p class="text-gray-600 text-lg max-w-2xl mx-auto">Pelajari konsep laju reaksi melalui materi interaktif, praktikum virtual, dan kuis menarik.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
       <div onclick="showPage('materi')" class="card-hover bg-white rounded-2xl p-6 shadow-lg cursor-pointer border-l-4 border-amber-500">
        <div class="w-16 h-16 bg-amber-100 rounded-xl flex items-center justify-center mb-4"><span class="text-3xl"></span>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Materi</h3>
        <p class="text-gray-600 text-sm">4 topik pembelajaran lengkap dengan kuis</p>
       </div>
       <div onclick="showPage('praktikum')" class="card-hover bg-white rounded-2xl p-6 shadow-lg cursor-pointer border-l-4 border-orange-500">
        <div class="w-16 h-16 bg-orange-100 rounded-xl flex items-center justify-center mb-4"><span class="text-3xl">🔬</span>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Praktikum</h3>
        <p class="text-gray-600 text-sm">4 praktikum virtual interaktif</p>
       </div>
       <div onclick="showPage('kuis')" class="card-hover bg-white rounded-2xl p-6 shadow-lg cursor-pointer border-l-4 border-yellow-500">
        <div class="w-16 h-16 bg-yellow-100 rounded-xl flex items-center justify-center mb-4"><span class="text-3xl">📝</span>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Kuis Akhir</h3>
        <p class="text-gray-600 text-sm">20 soal dengan timer 20 menit</p>
       </div>
       <div onclick="showPage('progress')" class="card-hover bg-white rounded-2xl p-6 shadow-lg cursor-pointer border-l-4 border-green-500">
        <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mb-4"><span class="text-3xl">📊</span>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Progress</h3>
        <p class="text-gray-600 text-sm">Pantau perkembangan belajarmu</p>
       </div>
      </div>
     </div><!-- Teacher Dashboard Page -->
     <div id="page-teacher-home" class="page hidden max-w-7xl mx-auto">
      <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
       <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800"> Dashboard Guru</h2><button onclick="downloadReport()" class="gradient-bg text-white px-6 py-3 rounded-xl font-semibold hover:opacity-90 transition-opacity flex items-center space-x-2">
         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
         </svg><span>Download Rekap</span> </button>
       </div>
       <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-amber-50 rounded-xl p-4 text-center">
         <p class="text-3xl font-bold text-amber-600" id="total-students">0</p>
         <p class="text-gray-600">Total Siswa</p>
        </div>
        <div class="bg-green-50 rounded-xl p-4 text-center">
         <p class="text-3xl font-bold text-green-600" id="completed-quiz">0</p>
         <p class="text-gray-600">Selesai Kuis Akhir</p>
        </div>
        <div class="bg-blue-50 rounded-xl p-4 text-center">
         <p class="text-3xl font-bold text-blue-600" id="avg-score">0</p>
         <p class="text-gray-600">Rata-rata Nilai</p>
        </div>
       </div>
       <div class="overflow-x-auto">
        <table class="w-full">
         <thead>
          <tr class="bg-amber-100">
           <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Nama Siswa</th>
           <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Kelas</th>
           <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Aktivitas</th>
           <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Nilai</th>
           <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Waktu</th>
          </tr>
         </thead>
         <tbody id="student-records">
          <tr>
           <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada data siswa</td>
          </tr>
         </tbody>
        </table>
       </div>
      </div>
     </div><!-- Data Siswa Page (Guru) -->
     <div id="page-data-siswa" class="page hidden max-w-7xl mx-auto">
      <div class="bg-white rounded-2xl shadow-lg p-6">
       <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">👥 Data Siswa</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6"><input type="text" id="filter-student-name" class="px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none" placeholder="Cari nama siswa..."> <select id="filter-student-class" class="px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"> <option value="">Semua Kelas</option> <option value="XI IPA 1">XI IPA 1</option> <option value="XI IPA 2">XI IPA 2</option> <option value="XI IPA 3">XI IPA 3</option> <option value="XI IPA 4">XI IPA 4</option> <option value="XI IPA 5">XI IPA 5</option> </select>
        </div>
       </div>
       <div class="overflow-x-auto">
        <table class="w-full">
         <thead>
          <tr class="bg-amber-100">
           <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Nama Siswa</th>
           <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Kelas</th>
           <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Materi</th>
           <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Praktikum</th>
           <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Nilai Kuis</th>
           <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Status</th>
          </tr>
         </thead>
         <tbody id="data-siswa-table">
          <tr>
           <td colspan="6" class="px-4 py-8 text-center text-gray-500">Memuat data siswa...</td>
          </tr>
         </tbody>
        </table>
       </div>
      </div>
     </div><!-- Kelola Konten Page (Guru) -->
     <div id="page-kelola-konten" class="page hidden max-w-7xl mx-auto">
      <div class="space-y-6"><!-- Manajemen Data -->
       <div class="bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6"> Manajemen Data</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6"><button onclick="exportData()" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-4 rounded-xl font-bold transition-colors flex items-center justify-center space-x-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg><span> Ekspor Data (JSON)</span> </button> <button onclick="triggerImport()" class="bg-green-500 hover:bg-green-600 text-white px-6 py-4 rounded-xl font-bold transition-colors flex items-center justify-center space-x-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5m0 0l-9 5 9 5 9-5m0-5v10l-9 5v-10l9-5z" />
          </svg><span>📤 Impor Data (JSON)</span> </button> <button onclick="exportCSV()" class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-4 rounded-xl font-bold transition-colors flex items-center justify-center space-x-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg><span> Ekspor Laporan (CSV)</span> </button> <button onclick="confirmReset(event)" class="bg-red-500 hover:bg-red-600 text-white px-6 py-4 rounded-xl font-bold transition-colors flex items-center justify-center space-x-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg><span>🗑️ Reset Semua Data</span> </button>
        </div><input type="file" id="import-file" class="hidden" accept=".json" onchange="importData(event)">
       </div><!-- Edit Materi -->
       <div class="bg-white rounded-2xl shadow-lg p-6">
      <h2 class="text-2xl font-bold text-gray-800 mb-6">📚 Edit Materi</h2>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <button onclick="openEditor(1)" class="bg-amber-500 text-white px-6 py-4 rounded-xl font-bold">
          ✏️ Edit Materi 1
        </button>
        <button onclick="openEditor(2)" class="bg-orange-500 text-white px-6 py-4 rounded-xl font-bold">
          ✏️ Edit Materi 2
        </button>
        <button onclick="openEditor(3)" class="bg-yellow-500 text-white px-6 py-4 rounded-xl font-bold">
          ✏️ Edit Materi 3
        </button>
        <button onclick="openEditor(4)" class="bg-green-500 text-white px-6 py-4 rounded-xl font-bold">
          ✏ Edit Materi 4
        </button>
      </div>
    </div>
       </div><!-- Edit Soal -->
       <div class="bg-white rounded-2xl shadow-lg p-6">
      <h2 class="text-2xl font-bold text-gray-800 mb-6">📝 Edit Soal Kuis</h2>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <button onclick="editQuiz('materi')" class="bg-blue-500 text-white px-6 py-4 rounded-xl font-bold">
          ✏ Edit Kuis Materi
        </button>
        <button onclick="editQuiz('akhir')" class="bg-indigo-500 text-white px-6 py-4 rounded-xl font-bold">
          ✏ Edit Kuis Akhir
        </button>
      </div>
    </div>

  </div>
</div>
     </div><!-- Materi Page -->
     <div id="page-materi" class="page hidden max-w-7xl mx-auto">
      <h1 class="text-3xl font-bold text-gray-800 mb-6">📚 Materi Pembelajaran</h1>
      <div id="materi-list" class="grid gap-6"><!-- Materi 1: Pengertian Laju Reaksi -->
       <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div onclick="toggleMateri(1)" class="gradient-bg p-6 cursor-pointer flex items-center justify-between">
         <div class="flex items-center space-x-4">
          <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center"><span class="text-2xl">1️⃣</span>
          </div>
          <div>
           <h3 class="text-xl font-bold text-white">Pengertian dan Persamaan Laju Reaksi</h3>
           <p class="text-white/80 text-sm">Konsep dasar dan rumus laju reaksi</p>
          </div>
         </div>
         <svg id="arrow-1" class="w-6 h-6 text-white transform transition-transform" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
         </svg>
        </div>
        <div id="materi-content-1" class="hidden p-6">
         <div class="prose max-w-none">
          <h4 class="text-lg font-bold text-amber-600 mb-3">🎯 Pengertian Laju Reaksi</h4>
          <p class="text-gray-700 mb-4">Laju reaksi adalah <strong>perubahan konsentrasi reaktan atau produk per satuan waktu</strong>. Laju reaksi menunjukkan seberapa cepat suatu reaksi kimia berlangsung.</p>
          <div class="bg-amber-50 rounded-xl p-4 mb-4">
           <h5 class="font-bold text-gray-800 mb-2">📐 Rumus Laju Reaksi:</h5>
           <div class="bg-white rounded-lg p-4 text-center text-xl font-mono">
            $$ v = -\frac{\Delta[\text{Reaktan}]}{\Delta t} = +\frac{\Delta[\text{Produk}]}{\Delta t} $$
           </div>
           <p class="text-sm text-gray-600 mt-2">Dimana v = laju reaksi (M/s), Δ[X] = perubahan konsentrasi (M), Δt = perubahan waktu (s)</p>
          </div>
          <h4 class="text-lg font-bold text-amber-600 mb-3"> Persamaan Laju Reaksi</h4>
          <p class="text-gray-700 mb-4">Untuk reaksi: <span class="font-mono bg-gray-100 px-2 rounded">aA + bB → cC + dD</span></p>
          <div class="bg-amber-50 rounded-xl p-4 mb-4">
           <div class="bg-white rounded-lg p-4 text-center text-xl font-mono">
            v = k[A]<sup>m</sup>[B]<sup>n</sup>
           </div>
           <ul class="text-sm text-gray-600 mt-3 space-y-1">
            <li>• k = konstanta laju reaksi</li>
            <li>• [A], [B] = konsentrasi reaktan (M)</li>
            <li>• m, n = orde reaksi (ditentukan secara eksperimen)</li>
            <li> Orde total = m + n</li>
           </ul>
          </div>
          <div class="bg-blue-50 rounded-xl p-4 mb-6">
           <h5 class="font-bold text-blue-800 mb-2"> Contoh:</h5>
           <p class="text-gray-700">Untuk reaksi 2NO + O₂ → 2NO₂, jika diketahui v = k[NO]²[O₂], maka:</p>
           <ul class="text-gray-600 text-sm mt-2">
            <li>• Orde terhadap NO = 2</li>
            <li>• Orde terhadap O₂ = 1</li>
            <li>• Orde total = 2 + 1 = 3</li>
           </ul>
          </div>
         </div><button onclick="startMateriQuiz(1)" class="w-full gradient-bg text-white py-4 rounded-xl font-bold hover:opacity-90 transition-opacity">  Mulai Kuis Materi 1 (5 Soal) </button>
        </div>
       </div><!-- Materi 2: Teori Tumbukan -->
       <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div onclick="toggleMateri(2)" class="bg-orange-500 p-6 cursor-pointer flex items-center justify-between">
         <div class="flex items-center space-x-4">
          <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center"><span class="text-2xl">2️⃣</span>
          </div>
          <div>
           <h3 class="text-xl font-bold text-white">Teori Tumbukan</h3>
           <p class="text-white/80 text-sm">Energi aktivasi dan orientasi molekul</p>
          </div>
         </div>
         <svg id="arrow-2" class="w-6 h-6 text-white transform transition-transform" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
         </svg>
        </div>
        <div id="materi-content-2" class="hidden p-6">
         <div class="prose max-w-none">
          <h4 class="text-lg font-bold text-orange-600 mb-3">🎯 Teori Tumbukan</h4>
          <p class="text-gray-700 mb-4">Teori tumbukan menyatakan bahwa <strong>reaksi kimia terjadi ketika partikel-partikel reaktan bertumbukan dengan energi dan orientasi yang tepat</strong>.</p>
          <div class="bg-orange-50 rounded-xl p-4 mb-4">
           <h5 class="font-bold text-gray-800 mb-2">⚡ Syarat Tumbukan Efektif:</h5>
           <ol class="text-gray-700 space-y-2">
            <li><strong>1. Energi Kinetik  Energi Aktivasi (Ea)</strong> - Partikel harus memiliki energi cukup untuk mengatasi penghalang energi</li>
            <li><strong>2. Orientasi yang Tepat</strong> - Partikel harus bertumbukan pada posisi yang memungkinkan pemutusan dan pembentukan ikatan</li>
           </ol>
          </div>
          <div class="bg-yellow-50 rounded-xl p-4 mb-4">
           <h5 class="font-bold text-gray-800 mb-2"> Energi Aktivasi (Ea)</h5>
           <p class="text-gray-700">Energi aktivasi adalah <strong>energi minimum yang diperlukan</strong> agar tumbukan menghasilkan reaksi. Semakin tinggi Ea, semakin lambat reaksi berlangsung.</p>
          </div>
          <div class="bg-green-50 rounded-xl p-4 mb-6">
           <h5 class="font-bold text-green-800 mb-2">📊 Hubungan dengan Laju Reaksi:</h5>
           <ul class="text-gray-700 space-y-1">
            <li> Semakin banyak tumbukan efektif → Laju reaksi semakin cepat</li>
            <li>• Semakin rendah Ea → Laju reaksi semakin cepat</li>
            <li> Katalis menurunkan Ea → Mempercepat reaksi</li>
           </ul>
          </div>
         </div><button onclick="startMateriQuiz(2)" class="w-full bg-orange-500 text-white py-4 rounded-xl font-bold hover:bg-orange-600 transition-colors">  Mulai Kuis Materi 2 (5 Soal) </button>
        </div>
       </div><!-- Materi 3: Faktor Konsentrasi dan Luas Permukaan -->
       <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div onclick="toggleMateri(3)" class="bg-yellow-500 p-6 cursor-pointer flex items-center justify-between">
         <div class="flex items-center space-x-4">
          <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center"><span class="text-2xl">3️</span>
          </div>
          <div>
           <h3 class="text-xl font-bold text-white">Faktor: Konsentrasi &amp; Luas Permukaan</h3>
           <p class="text-white/80 text-sm">Pengaruh terhadap laju reaksi</p>
          </div>
         </div>
         <svg id="arrow-3" class="w-6 h-6 text-white transform transition-transform" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
         </svg>
        </div>
        <div id="materi-content-3" class="hidden p-6">
         <div class="prose max-w-none">
          <h4 class="text-lg font-bold text-yellow-600 mb-3"> Pengaruh Konsentrasi</h4>
          <p class="text-gray-700 mb-4"><strong>Semakin tinggi konsentrasi reaktan, semakin cepat laju reaksi.</strong></p>
          <div class="bg-yellow-50 rounded-xl p-4 mb-4">
           <h5 class="font-bold text-gray-800 mb-2">📝 Penjelasan:</h5>
           <ul class="text-gray-700 space-y-2">
            <li>• Konsentrasi tinggi  Jumlah partikel per volume lebih banyak</li>
            <li>• Partikel lebih banyak → Frekuensi tumbukan meningkat</li>
            <li>• Tumbukan lebih sering  Tumbukan efektif lebih banyak</li>
            <li>• Hasil: Laju reaksi meningkat</li>
           </ul>
          </div>
          <h4 class="text-lg font-bold text-yellow-600 mb-3 mt-6"> Pengaruh Luas Permukaan</h4>
          <p class="text-gray-700 mb-4"><strong>Semakin luas permukaan zat padat, semakin cepat laju reaksi.</strong></p>
          <div class="bg-orange-50 rounded-xl p-4 mb-4">
           <h5 class="font-bold text-gray-800 mb-2">📝 Penjelasan:</h5>
           <ul class="text-gray-700 space-y-2">
            <li> Permukaan luas → Lebih banyak area kontak dengan reaktan lain</li>
            <li>• Serbuk bereaksi lebih cepat daripada kepingan</li>
            <li> Kepingan bereaksi lebih cepat daripada bongkahan</li>
           </ul>
          </div>
          <div class="bg-blue-50 rounded-xl p-4 mb-6">
           <h5 class="font-bold text-blue-800 mb-2">💡 Contoh dalam Kehidupan:</h5>
           <ul class="text-gray-700">
            <li> Gula halus lebih cepat larut dari gula batu</li>
            <li>• Kayu bakar dipotong kecil agar cepat terbakar</li>
            <li>• Tablet effervescent dibuat serbuk agar cepat larut</li>
           </ul>
          </div>
         </div><button onclick="startMateriQuiz(3)" class="w-full bg-yellow-500 text-white py-4 rounded-xl font-bold hover:bg-yellow-600 transition-colors"> 🎯 Mulai Kuis Materi 3 (5 Soal) </button>
        </div>
       </div><!-- Materi 4: Faktor Suhu dan Katalis -->
       <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div onclick="toggleMateri(4)" class="bg-green-500 p-6 cursor-pointer flex items-center justify-between">
         <div class="flex items-center space-x-4">
          <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center"><span class="text-2xl">4️⃣</span>
          </div>
          <div>
           <h3 class="text-xl font-bold text-white">Faktor: Suhu &amp; Katalis</h3>
           <p class="text-white/80 text-sm">Pengaruh terhadap laju reaksi</p>
          </div>
         </div>
         <svg id="arrow-4" class="w-6 h-6 text-white transform transition-transform" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
         </svg>
        </div>
        <div id="materi-content-4" class="hidden p-6">
         <div class="prose max-w-none">
          <h4 class="text-lg font-bold text-green-600 mb-3">🌡️ Pengaruh Suhu</h4>
          <p class="text-gray-700 mb-4"><strong>Semakin tinggi suhu, semakin cepat laju reaksi.</strong></p>
          <div class="bg-green-50 rounded-xl p-4 mb-4">
           <h5 class="font-bold text-gray-800 mb-2">📝 Penjelasan:</h5>
           <ul class="text-gray-700 space-y-2">
            <li>• Suhu naik  Energi kinetik partikel meningkat</li>
            <li>• Partikel bergerak lebih cepat → Tumbukan lebih sering</li>
            <li>• Lebih banyak partikel dengan E ≥ Ea</li>
            <li>• Hasil: Laju reaksi meningkat</li>
           </ul>
          </div>
          <div class="bg-blue-50 rounded-xl p-4 mb-4">
           <h5 class="font-bold text-gray-800 mb-2"> Aturan Van't Hoff:</h5>
           <p class="text-gray-700">Setiap kenaikan suhu 10C, laju reaksi menjadi <strong>2-3 kali lebih cepat</strong>.</p>
           <div class="bg-white rounded-lg p-3 mt-2 text-center font-mono">
            $$ \frac{v_2}{v_1} = 2^{\frac{T_2 - T_1}{10}} $$
           </div>
          </div>
          <h4 class="text-lg font-bold text-green-600 mb-3 mt-6">️ Pengaruh Katalis</h4>
          <p class="text-gray-700 mb-4"><strong>Katalis mempercepat reaksi tanpa ikut bereaksi secara permanen.</strong></p>
          <div class="bg-purple-50 rounded-xl p-4 mb-4">
           <h5 class="font-bold text-gray-800 mb-2">📝 Cara Kerja Katalis:</h5>
           <ul class="text-gray-700 space-y-2">
            <li>• Menyediakan jalur reaksi alternatif dengan Ea lebih rendah</li>
            <li>• Lebih banyak partikel yang memiliki E ≥ Ea</li>
            <li> Katalis tidak habis dalam reaksi</li>
            <li>• Tidak mengubah hasil akhir reaksi</li>
           </ul>
          </div>
          <div class="bg-amber-50 rounded-xl p-4 mb-6">
           <h5 class="font-bold text-amber-800 mb-2"> Jenis Katalis:</h5>
           <ul class="text-gray-700">
            <li>• <strong>Katalis homogen:</strong> Fase sama dengan reaktan (contoh: asam/basa)</li>
            <li>• <strong>Katalis heterogen:</strong> Fase berbeda (contoh: Pt, Pd, Ni)</li>
            <li>• <strong>Biokatalis/Enzim:</strong> Katalis dalam makhluk hidup</li>
           </ul>
          </div>
         </div><button onclick="startMateriQuiz(4)" class="w-full bg-green-500 text-white py-4 rounded-xl font-bold hover:bg-green-600 transition-colors"> 🎯 Mulai Kuis Materi 4 (5 Soal) </button>
        </div>
       </div>
      </div>
     </div><!-- Praktikum Page -->
     <div id="page-praktikum" class="page hidden max-w-7xl mx-auto">
      <h1 class="text-3xl font-bold text-gray-800 mb-6"> Praktikum Virtual</h1>
      <div id="praktikum-list" class="grid md:grid-cols-2 gap-6"><!-- Praktikum Konsentrasi -->
       <div onclick="startPraktikum('konsentrasi')" class="card-hover bg-white rounded-2xl p-6 shadow-lg cursor-pointer border-t-4 border-amber-500">
        <div class="flex items-center space-x-4 mb-4">
         <div class="w-16 h-16 bg-amber-100 rounded-xl flex items-center justify-center"><span class="text-3xl"></span>
         </div>
         <div>
          <h3 class="text-xl font-bold text-gray-800">Pengaruh Konsentrasi</h3>
          <p class="text-gray-600 text-sm">Reaksi CaCO₃ + HCl</p>
         </div>
        </div>
        <p class="text-gray-600">Amati pengaruh konsentrasi HCl terhadap laju reaksi dengan CaCO</p>
       </div><!-- Praktikum Luas Permukaan -->
       <div onclick="startPraktikum('luas-permukaan')" class="card-hover bg-white rounded-2xl p-6 shadow-lg cursor-pointer border-t-4 border-orange-500">
        <div class="flex items-center space-x-4 mb-4">
         <div class="w-16 h-16 bg-orange-100 rounded-xl flex items-center justify-center"><span class="text-3xl">⚗️</span>
         </div>
         <div>
          <h3 class="text-xl font-bold text-gray-800">Pengaruh Luas Permukaan</h3>
          <p class="text-gray-600 text-sm">Reaksi Mg + HCl</p>
         </div>
        </div>
        <p class="text-gray-600">Bandingkan laju reaksi pita Mg dan serbuk Mg dengan HCl</p>
       </div><!-- Praktikum Suhu -->
       <div onclick="startPraktikum('suhu')" class="card-hover bg-white rounded-2xl p-6 shadow-lg cursor-pointer border-t-4 border-red-500">
        <div class="flex items-center space-x-4 mb-4">
         <div class="w-16 h-16 bg-red-100 rounded-xl flex items-center justify-center"><span class="text-3xl">️</span>
         </div>
         <div>
          <h3 class="text-xl font-bold text-gray-800">Pengaruh Suhu</h3>
          <p class="text-gray-600 text-sm">Reaksi Na₂S₂O₃ + HCl</p>
         </div>
        </div>
        <p class="text-gray-600">Amati pengaruh suhu terhadap laju reaksi pembentukan endapan sulfur</p>
       </div><!-- Praktikum Katalis -->
       <div onclick="startPraktikum('katalis')" class="card-hover bg-white rounded-2xl p-6 shadow-lg cursor-pointer border-t-4 border-purple-500">
        <div class="flex items-center space-x-4 mb-4">
         <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center"><span class="text-3xl">✨</span>
         </div>
         <div>
          <h3 class="text-xl font-bold text-gray-800">Pengaruh Katalis</h3>
          <p class="text-gray-600 text-sm">Reaksi HO₂ + MnO₂</p>
         </div>
        </div>
        <p class="text-gray-600">Amati pengaruh MnO₂ sebagai katalis pada dekomposisi H₂O₂</p>
       </div>
      </div><!-- Praktikum Area -->
      <div id="praktikum-area" class="hidden mt-6"><!-- Will be populated by JavaScript -->
      </div>
     </div><!-- Kuis Page -->
     <div id="page-kuis" class="page hidden max-w-4xl mx-auto">
      <div id="kuis-intro">
       <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
        <div class="w-24 h-24 mx-auto mb-6 gradient-bg rounded-full flex items-center justify-center"><span class="text-5xl"></span>
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Kuis Akhir Laju Reaksi</h1>
        <p class="text-gray-600 mb-6">Uji pemahamanmu tentang materi Laju Reaksi!</p>
        <div class="grid grid-cols-3 gap-4 mb-8">
         <div class="bg-amber-50 rounded-xl p-4">
          <p class="text-2xl font-bold text-amber-600">20</p>
          <p class="text-gray-600 text-sm">Soal</p>
         </div>
         <div class="bg-orange-50 rounded-xl p-4">
          <p class="text-2xl font-bold text-orange-600">20</p>
          <p class="text-gray-600 text-sm">Menit</p>
         </div>
         <div class="bg-green-50 rounded-xl p-4">
          <p class="text-2xl font-bold text-green-600">100</p>
          <p class="text-gray-600 text-sm">Poin Max</p>
         </div>
        </div><button onclick="startFinalQuiz()" class="gradient-bg text-white px-12 py-4 rounded-xl font-bold text-lg hover:opacity-90 transition-opacity shadow-lg"> 🚀 Mulai Kuis </button>
       </div>
      </div>
      <div id="kuis-area" class="hidden"><!-- Quiz content will be populated here -->
      </div>
      <div id="kuis-result" class="hidden"><!-- Results will be shown here -->
      </div>
     </div><!-- Progress Page -->
     <div id="page-progress" class="page hidden max-w-4xl mx-auto">
      <h1 class="text-3xl font-bold text-gray-800 mb-6">📊 Progress Belajar</h1>
      <div id="student-progress" class="space-y-6"><!-- Progress cards will be populated here -->
      </div>
     </div>
    </div>
   </div><!-- Quiz Modal -->
   <div id="quiz-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90%] overflow-auto">
     <div id="quiz-modal-content"><!-- Quiz content -->
     </div>
    </div>
   </div><!-- Toast Container -->
   <div id="toast-container" class="fixed top-20 right-4 z-50 space-y-2"></div>
  </div>

  <!-- MODAL EDITOR -->
<div id="editorModal"
     class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

  <div class="bg-white w-3/4 max-w-3xl p-6 rounded-lg shadow-lg">

    <h2 class="text-xl font-bold mb-4">Edit Materi</h2>

    <!-- WAJIB contenteditable -->
    <div id="editorArea"
         contenteditable="true"
         class="w-full border p-4 rounded h-80 overflow-auto bg-white">
    </div>

    <div class="mt-4 flex justify-end gap-2">
      <button onclick="closeEditor()"
              class="bg-gray-400 text-white px-4 py-2 rounded">
        Keluar
      </button>

      <button onclick="saveMateri()"
              class="bg-green-600 text-white px-4 py-2 rounded">
        Save
      </button>
    </div>

  </div>
</div>

<!-- Modal Edit Quiz -->
<div id="quizModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
  <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl p-6">
    
    <h3 class="text-xl font-bold mb-4">✏ Edit Soal</h3>

    <textarea id="quizEditorArea" 
      class="w-full h-80 border rounded-lg p-4"
      placeholder='Masukkan soal dalam format JSON'>
    </textarea>

    <div class="flex justify-end gap-3 mt-4">
      <button onclick="closeQuizEditor()" class="px-4 py-2 bg-gray-400 text-white rounded-lg">
        Batal
      </button>
      <button onclick="saveQuiz()" class="px-4 py-2 bg-green-500 text-white rounded-lg">
        Simpan
      </button>
    </div>

  </div>
</div>

  <script>
    // ==================== STATE MANAGEMENT ====================
    let currentUser = null;
    let isTeacher = false;
    let allRecords = [];
    let quizTimer = null;
    let timeRemaining = 0;
    let allStudents = [];
    
    const TEACHER_PASSWORD = 'gurukimia';
    
    const defaultConfig = {
      site_title: 'Laju Reaksi - Pembelajaran Kimia'
    };
    
    // ==================== SDK INITIALIZATION ====================
    const dataHandler = {
      onDataChanged(data) {
        allRecords = data;
        updateTeacherDashboard();
        updateStudentProgress();
      }
    };
    
    async function initApp() {
      if (window.dataSdk) {
        await window.dataSdk.init(dataHandler);
      }
      
      if (window.elementSdk) {
        window.elementSdk.init({
          defaultConfig,
          onConfigChange: async (config) => {
            document.title = config.site_title || defaultConfig.site_title;
          },
          mapToCapabilities: (config) => ({
            recolorables: [],
            borderables: [],
            fontEditable: undefined,
            fontSizeable: undefined
          }),
          mapToEditPanelValues: (config) => new Map([
            ['site_title', config.site_title || defaultConfig.site_title]
          ])
        });
      }
    }
    
    initApp();
    
    // ==================== AUTHENTICATION ====================
    function updateRoleUI() {
  document.querySelectorAll('.teacher-only').forEach(el => {
    el.classList.toggle('hidden', !isTeacher);
  });

  document.querySelectorAll('.student-only').forEach(el => {
    el.classList.toggle('hidden', isTeacher);
  });
}
    function setLoginMode(mode) {
      const studentBtn = document.getElementById('btn-student-mode');
      const teacherBtn = document.getElementById('btn-teacher-mode');
      const studentLogin = document.getElementById('student-login');
      const teacherLogin = document.getElementById('teacher-login');
      
      if (mode === 'student') {
        studentBtn.className = 'flex-1 py-3 rounded-lg font-semibold transition-all bg-amber-500 text-white';
        teacherBtn.className = 'flex-1 py-3 rounded-lg font-semibold transition-all text-gray-600';
        studentLogin.classList.remove('hidden');
        teacherLogin.classList.add('hidden');
      } else {
        teacherBtn.className = 'flex-1 py-3 rounded-lg font-semibold transition-all bg-amber-500 text-white';
        studentBtn.className = 'flex-1 py-3 rounded-lg font-semibold transition-all text-gray-600';
        teacherLogin.classList.remove('hidden');
        studentLogin.classList.add('hidden');
      }
    }
    
    function getStudentKey(name, kelas) {
  return `student_${name.toLowerCase().replace(/\s+/g, '_')}_${kelas.replace(/\s+/g, '_')}`;
}

    function loginStudent() {
      const name = document.getElementById('student-name').value.trim();
      const kelas = document.getElementById('student-class').value;
      
      if (!name) {
        showToast('Masukkan nama lengkap!', 'error');
        return;
      }
      if (!kelas) {
        showToast('Pilih kelas!', 'error');
        return;
      }
      const key = getStudentKey(name, kelas);
  let students = JSON.parse(localStorage.getItem('students')) || [];

  let student = students.find(s => s.key === key);

  if (!student) {
    student = {
      key,
      name,
      kelas,
      materiSelesai: [],
      praktikumSelesai: [],
      nilaiKuis: null,
      terakhirLogin: new Date().toISOString()
    };
    students.push(student);
    localStorage.setItem('students', JSON.stringify(students));
  }

  currentUser = student;
  isTeacher = false;

document.getElementById('login-page').classList.add('hidden');
document.getElementById('main-app').classList.remove('hidden');

// ✅ pastikan NAV guru disembunyikan
document.getElementById('student-nav').classList.remove('hidden');
document.getElementById('teacher-nav').classList.add('hidden');

// ✅ update UI berdasarkan role (kalau kamu pakai class teacher-only / student-only)
updateRoleUI();

document.getElementById('user-display').innerText = `${student.name} (${student.kelas})`;

showPage('home');

// ⚠ ini opsional, tapi jangan duplikat fungsi yang bikin layout ketimpa
showMainApp();

showToast(`Selamat datang, ${name}! 👋`, 'success');

saveActivity('login', 'Login sebagai siswa', 0, 0);
saveCurrentStudent();
syncStudentToStorage();
    }
    
function syncStudentToStorage() {
  if (!currentUser) return;

  let students = JSON.parse(localStorage.getItem('students')) || [];

//   const index = students.findIndex(s => s.email === currentUser.email);
  const index = students.findIndex(s => s.key === currentUser.key);

  if (index !== -1) {
    students[index] = currentUser; // update
  } else {
    students.push(currentUser); // tambah baru
  }

  localStorage.setItem('students', JSON.stringify(students));
}

    function loginTeacher() {
  const pass = document.getElementById('teacher-password').value;

  if (pass !== TEACHER_PASSWORD) {
    alert('Password salah!');
    return;
  }

  isTeacher = true;
currentUser = null;

document.getElementById('login-page').classList.add('hidden');
document.getElementById('main-app').classList.remove('hidden');

document.getElementById('student-nav').classList.add('hidden');
document.getElementById('teacher-nav').classList.remove('hidden');

// Kalau pakai class teacher-only / student-only
updateRoleUI?.();

document.getElementById('user-display').innerText = 'Mode Guru';

showPage('teacher-home');
updateTeacherDashboard?.();
showMainApp?.();

serverLoadBackup()
  .then(() => {
    updateTeacherDashboard?.();
    updateDataSiswaTable?.();
    showToast('Data dimuat dari server ✅', 'success');
  })
  .catch(err => console.error('Load backup error:', err));
    }
    
    function logout() {

  if (quizTimer) {
    clearInterval(quizTimer);
    quizTimer = null;
  }

  currentUser = null;
  isTeacher = false;

  // Sembunyikan semua halaman
  document.querySelectorAll(".page").forEach(p => {
    p.classList.add("hidden");
  });

  document.getElementById("main-app").classList.add("hidden");
  document.getElementById("login-page").classList.remove("hidden");

  // Reset form
  document.getElementById('student-name').value = '';
  document.getElementById('student-class').value = '';
  document.getElementById('teacher-password').value = '';
}
    
    function showMainApp() {
  document.getElementById('main-app').classList.remove('hidden');

  if (isTeacher) {
    document.getElementById('teacher-nav').classList.remove('hidden');
    document.getElementById('student-nav').classList.add('hidden');
  } else {
    document.getElementById('teacher-nav').classList.add('hidden');
    document.getElementById('student-nav').classList.remove('hidden');
  }
}
    
    // ==================== NAVIGATION ====================
    function showPage(pageName) {

  // 🔒 Cegah akses kalau belum login
  if (!currentUser && !isTeacher) {
    document.getElementById("main-app").classList.add("hidden");
    document.getElementById("login-page").classList.remove("hidden");
    return;
  }

  // 🚫 Proteksi halaman guru
  if (!isTeacher && ['teacher-home','data-siswa','kelola-konten'].includes(pageName)) {
    showToast('Halaman ini khusus guru', 'error');
    pageName = 'home';
  }

  //  Sembunyikan semua page
  document.querySelectorAll(".page").forEach(p => {
    p.classList.add("hidden");
  });

  // ✅ Tampilkan page yang dipilih
  const target = document.getElementById(`page-${pageName}`);
  if (target) target.classList.remove("hidden");

  //  Reset kuis kalau keluar
  if (pageName !== 'kuis') {
    document.getElementById('kuis-intro').classList.remove('hidden');
    document.getElementById('kuis-area').classList.add('hidden');
    document.getElementById('kuis-result').classList.add('hidden');

    if (quizTimer) {
      clearInterval(quizTimer);
      quizTimer = null;
    }
  }

  // 📊 Render progress kalau perlu
  if (pageName === 'progress' && !isTeacher) {
    renderStudentProgress?.();
  }

      if (pageName === 'data-siswa' && isTeacher) {
    updateDataSiswaTable();
  }
    }
    
    // ==================== MATERI ====================
    function toggleMateri(num) {
  const content = document.getElementById(`materi-content-${num}`);
  const arrow = document.getElementById(`arrow-${num}`);
  
  if (content.classList.contains('hidden')) {
    content.classList.remove('hidden');
    arrow.style.transform = 'rotate(180deg)';

    //  PAKSA MathJax render ulang
    renderMath();

    if (!isTeacher) {
      saveActivity('materi', `Membuka Materi ${num}`, 0, 0);
      currentUser.materiSelesai = currentUser.materiSelesai || [];
      if (!currentUser.materiSelesai.includes(num)) {
        currentUser.materiSelesai.push(num);
        saveCurrentStudent();
      }
    }
  } else {
    content.classList.add('hidden');
    arrow.style.transform = 'rotate(0deg)';
  }
}
    
    // ==================== MATERI QUIZ DATA ====================
    let materiQuizzes = {
      1: [
        {
          q: "Laju reaksi didefinisikan sebagai...",
          options: ["Jumlah mol reaktan yang bereaksi", "Perubahan konsentrasi per satuan waktu", "Massa produk yang dihasilkan", "Waktu yang diperlukan untuk reaksi selesai"],
          answer: 1,
          explanation: "Laju reaksi adalah perubahan konsentrasi reaktan atau produk per satuan waktu. Ini menunjukkan seberapa cepat suatu reaksi kimia berlangsung."
        },
        {
          q: "Satuan laju reaksi adalah...",
          options: ["mol", "M/s atau mol/(L.s)", "L/mol", "s/mol"],
          answer: 1,
          explanation: "Satuan laju reaksi adalah M/s (molaritas per sekon) atau mol/(L.s) karena laju reaksi adalah perubahan konsentrasi (M) per satuan waktu (s)."
        },
        {
          q: "Untuk reaksi 2A + B  C, persamaan laju reaksi yang benar adalah...",
          options: ["v = k[2A][B]", "v = k[A][B]", "k[A]<sup>m</sup>[B]<sup>n</sup>", "v = k[A][B]²"],
          answer: 2,
          explanation: "Persamaan laju reaksi adalah v = k[A]<sup>m</sup>[B]<sup>n</sup>, di mana m dan n adalah orde reaksi yang ditentukan secara eksperimen, bukan dari koefisien stoikiometri."
        },
        {
          q: "Jika v = k[A][B], maka orde reaksi totalnya adalah...",
          options: ["1", "2", "3", "4"],
          answer: 2,
          explanation: "Orde total = orde terhadap A + orde terhadap B = 2 + 1 = 3"
        },
        {
          q: "Konstanta laju reaksi (k) bergantung pada...",
          options: ["Konsentrasi reaktan", "Suhu dan jenis reaksi", "Tekanan", "Volume larutan"],
          answer: 1,
          explanation: "Konstanta laju reaksi (k) bergantung pada suhu dan jenis reaksi. Nilai k tidak bergantung pada konsentrasi, tetapi berubah dengan suhu."
        }
      ],
      2: [
        {
          q: "Menurut teori tumbukan, reaksi kimia terjadi jika...",
          options: ["Partikel saling mendekat", "Partikel bertumbukan dengan energi dan orientasi yang tepat", "Partikel memiliki massa yang sama", "Partikel berada dalam fase yang sama"],
          answer: 1,
          explanation: "Teori tumbukan menyatakan reaksi terjadi ketika partikel bertumbukan dengan energi kinetik ≥ energi aktivasi dan orientasi yang tepat."
        },
        {
          q: "Energi aktivasi (Ea) adalah...",
          options: ["Energi yang dilepaskan reaksi", "Energi minimum untuk memulai reaksi", "Energi kinetik rata-rata partikel", "Energi total sistem"],
          answer: 1,
          explanation: "Energi aktivasi adalah energi minimum yang diperlukan agar tumbukan antar partikel menghasilkan reaksi kimia."
        },
        {
          q: "Tumbukan efektif adalah tumbukan yang...",
          options: ["Terjadi dengan kecepatan tinggi", "Memiliki energi  Ea dan orientasi tepat", "Terjadi antara partikel sejenis", "Menghasilkan panas"],
          answer: 1,
          explanation: "Tumbukan efektif harus memenuhi dua syarat: energi kinetik ≥ energi aktivasi dan orientasi molekul yang tepat."
        },
        {
          q: "Jika energi aktivasi suatu reaksi tinggi, maka...",
          options: ["Reaksi berlangsung cepat", "Reaksi berlangsung lambat", "Reaksi bersifat eksotermis", "Reaksi tidak memerlukan katalis"],
          answer: 1,
          explanation: "Energi aktivasi tinggi berarti lebih sedikit partikel yang memiliki energi cukup untuk bereaksi, sehingga reaksi berlangsung lambat."
        },
        {
          q: "Orientasi molekul yang tepat diperlukan karena...",
          options: ["Molekul harus saling berhadapan", "Bagian tertentu molekul harus bersentuhan untuk membentuk ikatan baru", "Molekul harus sejajar", "Molekul harus berlawanan arah"],
          answer: 1,
          explanation: "Orientasi yang tepat diperlukan agar bagian molekul yang akan membentuk ikatan baru dapat bersentuhan saat tumbukan."
        }
      ],
      3: [
        {
          q: "Pengaruh konsentrasi terhadap laju reaksi adalah...",
          options: ["Semakin tinggi konsentrasi, laju reaksi semakin lambat", "Semakin tinggi konsentrasi, laju reaksi semakin cepat", "Konsentrasi tidak mempengaruhi laju reaksi", "Konsentrasi hanya mempengaruhi produk"],
          answer: 1,
          explanation: "Konsentrasi tinggi berarti lebih banyak partikel per volume, sehingga frekuensi tumbukan meningkat dan laju reaksi semakin cepat."
        },
        {
          q: "Mengapa serbuk bereaksi lebih cepat daripada bongkahan?",
          options: ["Serbuk lebih ringan", "Serbuk memiliki luas permukaan lebih besar", "Serbuk lebih mudah larut", "Serbuk memiliki massa lebih kecil"],
          answer: 1,
          explanation: "Serbuk memiliki luas permukaan total yang lebih besar, sehingga lebih banyak area yang dapat berkontak dan bereaksi dengan reaktan lain."
        },
        {
          q: "Contoh penerapan pengaruh luas permukaan dalam kehidupan adalah...",
          options: ["Memasak air di pegunungan", "Gula halus lebih cepat larut dari gula batu", "Menyimpan makanan di kulkas", "Menggunakan AC"],
          answer: 1,
          explanation: "Gula halus memiliki luas permukaan lebih besar daripada gula batu, sehingga lebih cepat larut dalam air."
        },
        {
          q: "Jika konsentrasi HCl dinaikkan 2 kali pada reaksi dengan CaCO₃, maka...",
          options: ["Laju reaksi tetap", "Laju reaksi menurun", "Laju reaksi meningkat", "Reaksi berhenti"],
          answer: 2,
          explanation: "Meningkatkan konsentrasi HCl akan meningkatkan frekuensi tumbukan dengan CaCO₃, sehingga laju reaksi meningkat."
        },
        {
          q: "Faktor luas permukaan hanya berlaku untuk...",
          options: ["Reaktan gas", "Reaktan cair", "Reaktan padat", "Semua fase"],
          answer: 2,
          explanation: "Faktor luas permukaan terutama berlaku untuk reaktan padat karena reaktan cair dan gas sudah memiliki kontak maksimal dengan reaktan lain."
        }
      ],
      4: [
        {
          q: "Pengaruh kenaikan suhu terhadap laju reaksi adalah...",
          options: ["Menurunkan energi aktivasi", "Meningkatkan energi kinetik partikel", "Menurunkan frekuensi tumbukan", "Tidak berpengaruh"],
          answer: 1,
          explanation: "Kenaikan suhu meningkatkan energi kinetik partikel, sehingga partikel bergerak lebih cepat dan tumbukan lebih sering dengan energi lebih besar."
        },
        {
          q: "Menurut aturan Van't Hoff, setiap kenaikan suhu 10°C, laju reaksi menjadi...",
          options: ["Tetap", "2-3 kali lebih cepat", "10 kali lebih cepat", "Setengahnya"],
          answer: 1,
          explanation: "Aturan Van't Hoff menyatakan bahwa setiap kenaikan suhu 10°C, laju reaksi menjadi 2-3 kali lebih cepat."
        },
        {
          q: "Katalis mempercepat reaksi dengan cara...",
          options: ["Menambah konsentrasi reaktan", "Menurunkan energi aktivasi", "Menaikkan suhu reaksi", "Menambah tekanan"],
          answer: 1,
          explanation: "Katalis menyediakan jalur reaksi alternatif dengan energi aktivasi lebih rendah, sehingga lebih banyak partikel dapat bereaksi."
        },
        {
          q: "Ciri-ciri katalis adalah...",
          options: ["Habis setelah reaksi", "Tidak berubah setelah reaksi", "Mengubah hasil reaksi", "Menaikkan energi aktivasi"],
          answer: 1,
          explanation: "Katalis tidak habis dalam reaksi dan tidak berubah secara kimia setelah reaksi selesai. Katalis juga tidak mengubah hasil akhir reaksi."
        },
        {
          q: "Enzim termasuk jenis katalis...",
          options: ["Katalis homogen", "Katalis heterogen", "Biokatalis", "Inhibitor"],
          answer: 2,
          explanation: "Enzim adalah biokatalis, yaitu katalis yang bekerja dalam sistem biologis makhluk hidup. Enzim bersifat sangat spesifik terhadap substratnya."
        }
      ]
    };
    const savedQuiz = localStorage.getItem("materiQuizzes");
if (savedQuiz) {
  materiQuizzes = JSON.parse(savedQuiz);
}

    function saveQuizData() {
  localStorage.setItem("materiQuizzes", JSON.stringify(materiQuizzes));
}
    // ==================== MATERI QUIZ ====================
    let currentMateriQuiz = null;
    let materiQuizIndex = 0;
    let materiQuizScore = 0;
    let materiQuizAnswers = [];
    
    function startMateriQuiz(materiNum) {

  if (!materiQuizzes[materiNum]) {
    alert("Data kuis tidak ditemukan ❌");
    return;
  }

  currentMateriQuiz = materiNum;
  materiQuizIndex = 0;
  materiQuizScore = 0;
  materiQuizAnswers = [];

  showMateriQuizQuestion();
  document.getElementById('quiz-modal').classList.remove('hidden');
}
    
    function showMateriQuizQuestion() {
      const quiz = materiQuizzes[currentMateriQuiz][materiQuizIndex];
      const total = materiQuizzes[currentMateriQuiz].length;
      
      document.getElementById('quiz-modal-content').innerHTML = `
        <div class="gradient-bg p-4 flex justify-between items-center">
          <h3 class="text-white font-bold">Kuis Materi ${currentMateriQuiz}</h3>
          <span class="bg-white/20 text-white px-3 py-1 rounded-full text-sm">${materiQuizIndex + 1}/${total}</span>
        </div>
        <div class="p-6">
          <p class="text-lg text-gray-800 mb-6 font-medium">${quiz.q}</p>
          <div class="space-y-3">
            ${quiz.options.map((opt, i) => `
              <button onclick="selectMateriAnswer(${i})" class="w-full text-left p-4 border-2 border-gray-200 rounded-xl hover:border-amber-500 hover:bg-amber-50 transition-colors" id="opt-${i}">
                <span class="font-bold text-amber-600 mr-2">${String.fromCharCode(65 + i)}.</span> ${opt}
              </button>
            `).join('')}
          </div>
        </div>
      `;
    }


  function renderMath() {
    if (window.MathJax) {
      MathJax.typesetPromise();
    }
  }

    
    function selectMateriAnswer(selected) {
      const quiz = materiQuizzes[currentMateriQuiz][materiQuizIndex];
      const isCorrect = selected === quiz.answer;
      
      materiQuizAnswers.push({
        question: quiz.q,
        selected,
        correct: quiz.answer,
        isCorrect,
        explanation: quiz.explanation
      });
      
      if (isCorrect) materiQuizScore++;
      
      // Show feedback
      document.querySelectorAll('[id^="opt-"]').forEach((btn, i) => {
        btn.disabled = true;
        if (i === quiz.answer) {
          btn.className = 'w-full text-left p-4 border-2 border-green-500 rounded-xl bg-green-50';
        } else if (i === selected && !isCorrect) {
          btn.className = 'w-full text-left p-4 border-2 border-red-500 rounded-xl bg-red-50';
        }
      });
      
      // Show explanation
      const container = document.getElementById('quiz-modal-content').querySelector('.p-6');
      container.innerHTML += `
        <div class="mt-4 p-4 ${isCorrect ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'} border rounded-xl">
          <p class="font-bold ${isCorrect ? 'text-green-700' : 'text-red-700'} mb-2">${isCorrect ? '✅ Benar!' : ' Salah!'}</p>
          <p class="text-gray-700 text-sm">${quiz.explanation}</p>
        </div>
        <button onclick="nextMateriQuestion()" class="w-full mt-4 gradient-bg text-white py-3 rounded-xl font-bold hover:opacity-90">
          ${materiQuizIndex < materiQuizzes[currentMateriQuiz].length - 1 ? 'Soal Berikutnya →' : 'Lihat Hasil'}
        </button>
      `;
    }
    
    function nextMateriQuestion() {
      materiQuizIndex++;
      
      if (materiQuizIndex >= materiQuizzes[currentMateriQuiz].length) {
        showMateriQuizResult();
      } else {
        showMateriQuizQuestion();
      }
    }
    
    function showMateriQuizResult() {
      const total = materiQuizzes[currentMateriQuiz].length;
      const percentage = Math.round((materiQuizScore / total) * 100);
      
      document.getElementById('quiz-modal-content').innerHTML = `
        <div class="gradient-bg p-4">
          <h3 class="text-white font-bold">Hasil Kuis Materi ${currentMateriQuiz}</h3>
        </div>
        <div class="p-6 text-center">
          <div class="w-32 h-32 mx-auto mb-6 rounded-full ${percentage >= 60 ? 'bg-green-100' : 'bg-red-100'} flex items-center justify-center">
            <span class="text-4xl font-bold ${percentage >= 60 ? 'text-green-600' : 'text-red-600'}">${percentage}%</span>
          </div>
          <p class="text-xl font-bold text-gray-800 mb-2">Skor: ${materiQuizScore}/${total}</p>
          <p class="text-gray-600 mb-6">${percentage >= 80 ? 'Luar biasa! 🎉' : percentage >= 60 ? 'Bagus! Terus belajar! 👍' : 'Perlu belajar lebih giat! 📚'}</p>
          
          <div class="text-left mb-6 max-h-64 overflow-y-auto">
            ${materiQuizAnswers.map((ans, i) => `
              <div class="p-3 mb-2 ${ans.isCorrect ? 'bg-green-50' : 'bg-red-50'} rounded-lg">
                <p class="font-medium text-sm">${i + 1}. ${ans.question}</p>
                <p class="text-xs ${ans.isCorrect ? 'text-green-600' : 'text-red-600'}">${ans.isCorrect ? '✅ Benar' : '❌ Salah - Jawaban: ' + String.fromCharCode(65 + ans.correct)}</p>
              </div>
            `).join('')}
          </div>
          
          <button onclick="closeQuizModal()" class="gradient-bg text-white px-8 py-3 rounded-xl font-bold hover:opacity-90">
            Tutup
          </button>
        </div>
      `;
      
      if (!isTeacher) {
        saveActivity('kuis_materi', `Kuis Materi ${currentMateriQuiz}`, materiQuizScore * 20, 100);
        currentUser.nilaiKuis = skor;
saveCurrentStudent();
syncStudentToStorage();
      }
    }
    
    function closeQuizModal() {
      document.getElementById('quiz-modal').classList.add('hidden');
    }
    
    // ==================== PRAKTIKUM ====================
    let currentPraktikum = null;
    let praktikumRunning = false;
    let praktikumAnimationId = null;
    
    function startPraktikum(type) {
      currentPraktikum = type;
      document.getElementById('praktikum-list').classList.add('hidden');
      document.getElementById('praktikum-area').classList.remove('hidden');
      
      renderPraktikum(type);
      
      if (!isTeacher) {
        saveActivity('praktikum', `Praktikum ${type}`, 0, 0);
saveCurrentStudent();
      }
    }
    
    function backToPraktikumList() {
      if (praktikumAnimationId) {
        cancelAnimationFrame(praktikumAnimationId);
      }
      praktikumRunning = false;
      document.getElementById('praktikum-list').classList.remove('hidden');
      document.getElementById('praktikum-area').classList.add('hidden');
    }
    
    function renderPraktikum(type) {
      const area = document.getElementById('praktikum-area');
      
      if (type === 'konsentrasi') {
        area.innerHTML = `
          <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="text-2xl font-bold text-gray-800"> Pengaruh Konsentrasi</h2>
                <p class="text-gray-600">Reaksi CaCO₃ + 2HCl → CaCl₂ + HO + CO↑</p>
              </div>
              <button onclick="backToPraktikumList()" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
            
            <div class="bg-amber-50 rounded-xl p-4 mb-6">
              <h3 class="font-bold text-amber-800 mb-2">📋 Tujuan Praktikum:</h3>
              <p class="text-gray-700">Mengamati pengaruh konsentrasi HCl terhadap laju reaksi dengan CaCO₃ (pualam)</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
              <div class="bg-gray-50 rounded-xl p-4">
                <h4 class="font-bold text-gray-700 mb-4">🔬 Area Eksperimen</h4>
                <div class="flex justify-center items-end space-x-8">
                  <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">HCl 0.5 M</p>
                    <div class="beaker mx-auto" id="beaker-1">
                      <div class="liquid bg-blue-300" style="height: 60%;" id="liquid-1"></div>
                      <div id="bubbles-1" class="bubbles"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2" id="time-1">Waktu: 0s</p>
                  </div>
                  <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">HCl 1.0 M</p>
                    <div class="beaker mx-auto" id="beaker-2">
                      <div class="liquid bg-blue-500" style="height: 60%;" id="liquid-2"></div>
                      <div id="bubbles-2" class="bubbles"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2" id="time-2">Waktu: 0s</p>
                  </div>
                  <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">HCl 2.0 M</p>
                    <div class="beaker mx-auto" id="beaker-3">
                      <div class="liquid bg-blue-700" style="height: 60%;" id="liquid-3"></div>
                      <div id="bubbles-3" class="bubbles"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2" id="time-3">Waktu: 0s</p>
                  </div>
                </div>
              </div>
              
              <div class="bg-gray-50 rounded-xl p-4">
                <h4 class="font-bold text-gray-700 mb-4">📊 Data Pengamatan</h4>
                <table class="w-full text-sm">
                  <thead>
                    <tr class="bg-amber-100">
                      <th class="p-2 text-left">Konsentrasi</th>
                      <th class="p-2 text-left">Waktu</th>
                      <th class="p-2 text-left">Laju</th>
                    </tr>
                  </thead>
                  <tbody id="data-table">
                    <tr><td class="p-2">0.5 M</td><td class="p-2" id="result-1">-</td><td class="p-2" id="rate-1">-</td></tr>
                    <tr class="bg-gray-100"><td class="p-2">1.0 M</td><td class="p-2" id="result-2">-</td><td class="p-2" id="rate-2">-</td></tr>
                    <tr><td class="p-2">2.0 M</td><td class="p-2" id="result-3">-</td><td class="p-2" id="rate-3">-</td></tr>
                  </tbody>
                </table>
              </div>
            </div>
            
            <div class="flex space-x-4">
              <button onclick="runKonsentrasiExperiment()" id="btn-run-konsentrasi" class="flex-1 gradient-bg text-white py-4 rounded-xl font-bold hover:opacity-90 transition-opacity">
                ▶ Mulai Eksperimen
              </button>
              <button onclick="resetKonsentrasiExperiment()" class="px-6 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition-colors">
                 Reset
              </button>
            </div>
            
            <div id="konsentrasi-conclusion" class="hidden mt-6 bg-green-50 rounded-xl p-4">
              <h4 class="font-bold text-green-800 mb-2">📝 Kesimpulan:</h4>
              <p class="text-gray-700">Semakin tinggi konsentrasi HCl, semakin cepat reaksi berlangsung. Hal ini karena konsentrasi tinggi berarti lebih banyak partikel HCl per volume, sehingga frekuensi tumbukan dengan CaCO₃ meningkat.</p>
            </div>
          </div>
        `;
      } else if (type === 'luas-permukaan') {
        area.innerHTML = `
          <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="text-2xl font-bold text-gray-800">⚗ Pengaruh Luas Permukaan</h2>
                <p class="text-gray-600">Reaksi Mg + 2HCl  MgCl + H₂</p>
              </div>
              <button onclick="backToPraktikumList()" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
            
            <div class="bg-orange-50 rounded-xl p-4 mb-6">
              <h3 class="font-bold text-orange-800 mb-2">📋 Tujuan Praktikum:</h3>
              <p class="text-gray-700">Membandingkan laju reaksi pita magnesium dan serbuk magnesium dengan HCl</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
              <div class="bg-gray-50 rounded-xl p-4">
                <h4 class="font-bold text-gray-700 mb-4">🔬 Area Eksperimen</h4>
                <div class="flex justify-center items-end space-x-12">
                  <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">Pita Mg</p>
                    <div class="beaker mx-auto" id="beaker-pita">
                      <div class="liquid bg-green-300" style="height: 60%;"></div>
                      <div id="mg-pita" class="absolute bottom-4 left-1/2 transform -translate-x-1/2 w-2 h-12 bg-gray-400 rounded transition-all"></div>
                      <div id="bubbles-pita" class="bubbles"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2" id="time-pita">Waktu: 0s</p>
                  </div>
                  <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">Serbuk Mg</p>
                    <div class="beaker mx-auto" id="beaker-serbuk">
                      <div class="liquid bg-green-300" style="height: 60%;"></div>
                      <div id="mg-serbuk" class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex flex-wrap justify-center gap-1 w-16 transition-all">
                        ${Array(12).fill('<div class="w-2 h-2 bg-gray-400 rounded-full"></div>').join('')}
                      </div>
                      <div id="bubbles-serbuk" class="bubbles"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2" id="time-serbuk">Waktu: 0s</p>
                  </div>
                </div>
              </div>
              
              <div class="bg-gray-50 rounded-xl p-4">
                <h4 class="font-bold text-gray-700 mb-4">📊 Data Pengamatan</h4>
                <table class="w-full text-sm">
                  <thead>
                    <tr class="bg-orange-100">
                      <th class="p-2 text-left">Bentuk Mg</th>
                      <th class="p-2 text-left">Waktu</th>
                      <th class="p-2 text-left">Laju</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr><td class="p-2">Pita</td><td class="p-2" id="result-pita">-</td><td class="p-2" id="rate-pita">-</td></tr>
                    <tr class="bg-gray-100"><td class="p-2">Serbuk</td><td class="p-2" id="result-serbuk">-</td><td class="p-2" id="rate-serbuk">-</td></tr>
                  </tbody>
                </table>
                <div class="mt-4 p-3 bg-orange-50 rounded-lg">
                  <p class="text-sm text-gray-600">💡 Luas permukaan serbuk > pita</p>
                </div>
              </div>
            </div>
            
            <div class="flex space-x-4">
              <button onclick="runLuasPermukaanExperiment()" id="btn-run-luas" class="flex-1 bg-orange-500 text-white py-4 rounded-xl font-bold hover:bg-orange-600 transition-colors">
                ▶️ Mulai Eksperimen
              </button>
              <button onclick="resetLuasPermukaanExperiment()" class="px-6 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition-colors">
                🔄 Reset
              </button>
            </div>
            
            <div id="luas-conclusion" class="hidden mt-6 bg-green-50 rounded-xl p-4">
              <h4 class="font-bold text-green-800 mb-2">📝 Kesimpulan:</h4>
              <p class="text-gray-700">Serbuk Mg bereaksi lebih cepat daripada pita Mg karena memiliki luas permukaan yang lebih besar. Luas permukaan besar menyediakan lebih banyak area kontak untuk reaksi dengan HCl.</p>
            </div>
          </div>
        `;
      } else if (type === 'suhu') {
        area.innerHTML = `
          <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="text-2xl font-bold text-gray-800">🌡️ Pengaruh Suhu</h2>
                <p class="text-gray-600">Reaksi NaS₂O₃ + 2HCl → 2NaCl + S + SO₂ + H₂O</p>
              </div>
              <button onclick="backToPraktikumList()" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
            
            <div class="bg-red-50 rounded-xl p-4 mb-6">
              <h3 class="font-bold text-red-800 mb-2"> Tujuan Praktikum:</h3>
              <p class="text-gray-700">Mengamati pengaruh suhu terhadap laju pembentukan endapan sulfur (tanda X tidak terlihat)</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
              <div class="bg-gray-50 rounded-xl p-4">
                <h4 class="font-bold text-gray-700 mb-4"> Area Eksperimen</h4>
                <div class="flex justify-center items-end space-x-6">
                  <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">25C</p>
                    <div class="relative">
                      <div class="beaker mx-auto" id="beaker-cold">
                        <div class="liquid bg-transparent border-2 border-dashed border-gray-300" style="height: 60%;" id="liquid-cold"></div>
                        <div id="x-mark-cold" class="absolute bottom-2 left-1/2 transform -translate-x-1/2 text-2xl font-bold text-gray-800">X</div>
                      </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2" id="time-cold">Waktu: 0s</p>
                  </div>
                  <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">35°C</p>
                    <div class="relative">
                      <div class="beaker mx-auto" id="beaker-warm">
                        <div class="liquid bg-transparent border-2 border-dashed border-gray-300" style="height: 60%;" id="liquid-warm"></div>
                        <div id="x-mark-warm" class="absolute bottom-2 left-1/2 transform -translate-x-1/2 text-2xl font-bold text-gray-800">X</div>
                      </div>
                      <div class="flame mx-auto mt-2" style="transform: scale(0.7);"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2" id="time-warm">Waktu: 0s</p>
                  </div>
                  <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">45°C</p>
                    <div class="relative">
                      <div class="beaker mx-auto" id="beaker-hot">
                        <div class="liquid bg-transparent border-2 border-dashed border-gray-300" style="height: 60%;" id="liquid-hot"></div>
                        <div id="x-mark-hot" class="absolute bottom-2 left-1/2 transform -translate-x-1/2 text-2xl font-bold text-gray-800">X</div>
                      </div>
                      <div class="flame mx-auto mt-2"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2" id="time-hot">Waktu: 0s</p>
                  </div>
                </div>
              </div>
              
              <div class="bg-gray-50 rounded-xl p-4">
                <h4 class="font-bold text-gray-700 mb-4">📊 Data Pengamatan</h4>
                <table class="w-full text-sm">
                  <thead>
                    <tr class="bg-red-100">
                      <th class="p-2 text-left">Suhu</th>
                      <th class="p-2 text-left">Waktu</th>
                      <th class="p-2 text-left">Laju</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr><td class="p-2">25C</td><td class="p-2" id="result-cold">-</td><td class="p-2" id="rate-cold">-</td></tr>
                    <tr class="bg-gray-100"><td class="p-2">35°C</td><td class="p-2" id="result-warm">-</td><td class="p-2" id="rate-warm">-</td></tr>
                    <tr><td class="p-2">45°C</td><td class="p-2" id="result-hot">-</td><td class="p-2" id="rate-hot">-</td></tr>
                  </tbody>
                </table>
              </div>
            </div>
            
            <div class="flex space-x-4">
              <button onclick="runSuhuExperiment()" id="btn-run-suhu" class="flex-1 bg-red-500 text-white py-4 rounded-xl font-bold hover:bg-red-600 transition-colors">
                ️ Mulai Eksperimen
              </button>
              <button onclick="resetSuhuExperiment()" class="px-6 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition-colors">
                🔄 Reset
              </button>
            </div>
            
            <div id="suhu-conclusion" class="hidden mt-6 bg-green-50 rounded-xl p-4">
              <h4 class="font-bold text-green-800 mb-2">📝 Kesimpulan:</h4>
              <p class="text-gray-700">Semakin tinggi suhu, semakin cepat terbentuk endapan sulfur (tanda X tidak terlihat). Hal ini sesuai dengan aturan Van't Hoff: setiap kenaikan 10°C, laju reaksi menjadi 2-3 kali lebih cepat.</p>
            </div>
          </div>
        `;
      } else if (type === 'katalis') {
        area.innerHTML = `
          <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="text-2xl font-bold text-gray-800">✨ Pengaruh Katalis</h2>
                <p class="text-gray-600">Reaksi 2H₂O₂  2H₂O + O₂↑ (dengan/tanpa MnO₂)</p>
              </div>
              <button onclick="backToPraktikumList()" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
            
            <div class="bg-purple-50 rounded-xl p-4 mb-6">
              <h3 class="font-bold text-purple-800 mb-2"> Tujuan Praktikum:</h3>
              <p class="text-gray-700">Mengamati pengaruh MnO₂ sebagai katalis terhadap dekomposisi HO₂</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
              <div class="bg-gray-50 rounded-xl p-4">
                <h4 class="font-bold text-gray-700 mb-4">🔬 Area Eksperimen</h4>
                <div class="flex justify-center items-end space-x-12">
                  <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">Tanpa Katalis</p>
                    <div class="beaker mx-auto relative" id="beaker-no-catalyst">
                      <div class="liquid bg-blue-200" style="height: 60%;"></div>
                      <div id="bubbles-no-catalyst" class="bubbles"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2" id="time-no-catalyst">Waktu: 0s</p>
                  </div>
                  <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">Dengan MnO</p>
                    <div class="beaker mx-auto relative" id="beaker-with-catalyst">
                      <div class="liquid bg-blue-200" style="height: 60%;"></div>
                      <div id="catalyst-particles" class="absolute bottom-2 left-1/2 transform -translate-x-1/2">
                        <div class="w-6 h-6 bg-gray-800 rounded-full"></div>
                      </div>
                      <div id="bubbles-with-catalyst" class="bubbles"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2" id="time-with-catalyst">Waktu: 0s</p>
                  </div>
                </div>
              </div>
              
              <div class="bg-gray-50 rounded-xl p-4">
                <h4 class="font-bold text-gray-700 mb-4">📊 Data Pengamatan</h4>
                <table class="w-full text-sm">
                  <thead>
                    <tr class="bg-purple-100">
                      <th class="p-2 text-left">Kondisi</th>
                      <th class="p-2 text-left">Waktu</th>
                      <th class="p-2 text-left">Gelembung</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr><td class="p-2">Tanpa Katalis</td><td class="p-2" id="result-no-catalyst">-</td><td class="p-2" id="bubble-no-catalyst">-</td></tr>
                    <tr class="bg-gray-100"><td class="p-2">Dengan MnO₂</td><td class="p-2" id="result-with-catalyst">-</td><td class="p-2" id="bubble-with-catalyst">-</td></tr>
                  </tbody>
                </table>
                <div class="mt-4 p-3 bg-purple-50 rounded-lg">
                  <p class="text-sm text-gray-600">💡 MnO menurunkan energi aktivasi reaksi</p>
                </div>
              </div>
            </div>
            
            <div class="flex space-x-4">
              <button onclick="runKatalisExperiment()" id="btn-run-katalis" class="flex-1 bg-purple-500 text-white py-4 rounded-xl font-bold hover:bg-purple-600 transition-colors">
                ▶️ Mulai Eksperimen
              </button>
              <button onclick="resetKatalisExperiment()" class="px-6 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition-colors">
                🔄 Reset
              </button>
            </div>
            
            <div id="katalis-conclusion" class="hidden mt-6 bg-green-50 rounded-xl p-4">
              <h4 class="font-bold text-green-800 mb-2"> Kesimpulan:</h4>
              <p class="text-gray-700">MnO mempercepat dekomposisi H₂O₂ dengan menyediakan jalur reaksi alternatif yang memiliki energi aktivasi lebih rendah. MnO tidak habis dalam reaksi (katalis).</p>
            </div>
          </div>
        `;
      }
    }
    
    // Praktikum Animations
    function createBubbles(containerId, count, speed) {
      const container = document.getElementById(containerId);
      if (!container) return;
      container.innerHTML = '';
      
      for (let i = 0; i < count; i++) {
        const bubble = document.createElement('div');
        bubble.className = 'bubble';
        bubble.style.width = (4 + Math.random() * 8) + 'px';
        bubble.style.height = bubble.style.width;
        bubble.style.left = (Math.random() * 60 - 30) + 'px';
        bubble.style.animationDuration = (speed + Math.random()) + 's';
        bubble.style.animationDelay = (Math.random() * 2) + 's';
        container.appendChild(bubble);
      }
    }
    
    function runKonsentrasiExperiment() {
      if (praktikumRunning) return;
      praktikumRunning = true;
      
      document.getElementById('btn-run-konsentrasi').disabled = true;
      
      // Different speeds based on concentration
      const speeds = [
        { id: 1, duration: 15, rate: 0.5 },  // 0.5M - slowest
        { id: 2, duration: 10, rate: 1.0 },  // 1.0M - medium
        { id: 3, duration: 5, rate: 2.0 }    // 2.0M - fastest
      ];
      
      let startTime = Date.now();
      let completed = [false, false, false];
      
      speeds.forEach(s => {
        createBubbles(`bubbles-${s.id}`, 5 * s.rate, 2 / s.rate);
      });
      
      function animate() {
        const elapsed = (Date.now() - startTime) / 1000;
        
        speeds.forEach(s => {
          if (!completed[s.id - 1]) {
            document.getElementById(`time-${s.id}`).textContent = `Waktu: ${elapsed.toFixed(1)}s`;
            
            if (elapsed >= s.duration) {
              completed[s.id - 1] = true;
              document.getElementById(`result-${s.id}`).textContent = `${s.duration}s`;
              document.getElementById(`rate-${s.id}`).textContent = `${s.rate.toFixed(1)} M/s`;
              document.getElementById(`bubbles-${s.id}`).innerHTML = '';
            }
          }
        });
        
        if (!completed.every(c => c)) {
          praktikumAnimationId = requestAnimationFrame(animate);
        } else {
          praktikumRunning = false;
          document.getElementById('konsentrasi-conclusion').classList.remove('hidden');
          document.getElementById('btn-run-konsentrasi').disabled = false;
          markPraktikumDone('konsentrasi');
        }
      }
      
      animate();
    }
    
    function resetKonsentrasiExperiment() {
      if (praktikumAnimationId) cancelAnimationFrame(praktikumAnimationId);
      praktikumRunning = false;
      
      for (let i = 1; i <= 3; i++) {
        document.getElementById(`time-${i}`).textContent = 'Waktu: 0s';
        document.getElementById(`result-${i}`).textContent = '-';
        document.getElementById(`rate-${i}`).textContent = '-';
        document.getElementById(`bubbles-${i}`).innerHTML = '';
      }
      document.getElementById('konsentrasi-conclusion').classList.add('hidden');
      document.getElementById('btn-run-konsentrasi').disabled = false;
    }
    
    function runLuasPermukaanExperiment() {
      if (praktikumRunning) return;
      praktikumRunning = true;
      
      document.getElementById('btn-run-luas').disabled = true;
      
      const pitaDuration = 12;
      const serbukDuration = 4;
      
      createBubbles('bubbles-pita', 5, 2);
      createBubbles('bubbles-serbuk', 15, 0.8);
      
      let startTime = Date.now();
      let pitaComplete = false;
      let serbukComplete = false;
      
      function animate() {
        const elapsed = (Date.now() - startTime) / 1000;
        
        if (!pitaComplete) {
          document.getElementById('time-pita').textContent = `Waktu: ${elapsed.toFixed(1)}s`;
          const pitaHeight = Math.max(0, 12 - (elapsed / pitaDuration) * 12);
          document.getElementById('mg-pita').style.height = pitaHeight + 'px';
          
          if (elapsed >= pitaDuration) {
            pitaComplete = true;
            document.getElementById('result-pita').textContent = `${pitaDuration}s`;
            document.getElementById('rate-pita').textContent = '0.08 M/s';
            document.getElementById('bubbles-pita').innerHTML = '';
          }
        }
        
        if (!serbukComplete) {
          document.getElementById('time-serbuk').textContent = `Waktu: ${elapsed.toFixed(1)}s`;
          const particles = document.getElementById('mg-serbuk').children;
          const particlesToHide = Math.floor((elapsed / serbukDuration) * 12);
          
          for (let i = 0; i < particles.length; i++) {
            particles[i].style.opacity = i < particlesToHide ? '0' : '1';
          }
          
          if (elapsed >= serbukDuration) {
            serbukComplete = true;
            document.getElementById('result-serbuk').textContent = `${serbukDuration}s`;
            document.getElementById('rate-serbuk').textContent = '0.25 M/s';
            document.getElementById('bubbles-serbuk').innerHTML = '';
          }
        }
        
        if (!pitaComplete || !serbukComplete) {
          praktikumAnimationId = requestAnimationFrame(animate);
        } else {
          praktikumRunning = false;
          document.getElementById('luas-conclusion').classList.remove('hidden');
          document.getElementById('btn-run-luas').disabled = false;
          markPraktikumDone('luas-permukaan');
        }
      }
      
      animate();
    }
    
    function resetLuasPermukaanExperiment() {
      if (praktikumAnimationId) cancelAnimationFrame(praktikumAnimationId);
      praktikumRunning = false;
      
      document.getElementById('time-pita').textContent = 'Waktu: 0s';
      document.getElementById('time-serbuk').textContent = 'Waktu: 0s';
      document.getElementById('result-pita').textContent = '-';
      document.getElementById('result-serbuk').textContent = '-';
      document.getElementById('rate-pita').textContent = '-';
      document.getElementById('rate-serbuk').textContent = '-';
      document.getElementById('bubbles-pita').innerHTML = '';
      document.getElementById('bubbles-serbuk').innerHTML = '';
      document.getElementById('mg-pita').style.height = '48px';
      
      const particles = document.getElementById('mg-serbuk').children;
      for (let i = 0; i < particles.length; i++) {
        particles[i].style.opacity = '1';
      }
      
      document.getElementById('luas-conclusion').classList.add('hidden');
      document.getElementById('btn-run-luas').disabled = false;
    }
    
    function runSuhuExperiment() {
      if (praktikumRunning) return;
      praktikumRunning = true;
      
      document.getElementById('btn-run-suhu').disabled = true;
      
      const temps = [
        { id: 'cold', duration: 20, temp: 25 },
        { id: 'warm', duration: 10, temp: 35 },
        { id: 'hot', duration: 5, temp: 45 }
      ];
      
      let startTime = Date.now();
      let completed = { cold: false, warm: false, hot: false };
      
      function animate() {
        const elapsed = (Date.now() - startTime) / 1000;
        
        temps.forEach(t => {
          if (!completed[t.id]) {
            document.getElementById(`time-${t.id}`).textContent = `Waktu: ${elapsed.toFixed(1)}s`;
            
            const opacity = Math.min(0.9, (elapsed / t.duration) * 0.9);
            document.getElementById(`liquid-${t.id}`).style.background = `rgba(255, 255, 0, ${opacity})`;
            
            if (opacity > 0.6) {
              document.getElementById(`x-mark-${t.id}`).style.opacity = 1 - ((opacity - 0.6) / 0.3);
            }
            
            if (elapsed >= t.duration) {
              completed[t.id] = true;
              document.getElementById(`result-${t.id}`).textContent = `${t.duration}s`;
              document.getElementById(`rate-${t.id}`).textContent = `${(1 / t.duration).toFixed(3)} M/s`;
            }
          }
        });
        
        if (!Object.values(completed).every(c => c)) {
          praktikumAnimationId = requestAnimationFrame(animate);
        } else {
          praktikumRunning = false;
          document.getElementById('suhu-conclusion').classList.remove('hidden');
          document.getElementById('btn-run-suhu').disabled = false;
          markPraktikumDone('suhu');
        }
      }
      
      animate();
    }
    
    function resetSuhuExperiment() {
      if (praktikumAnimationId) cancelAnimationFrame(praktikumAnimationId);
      praktikumRunning = false;
      
      ['cold', 'warm', 'hot'].forEach(id => {
        document.getElementById(`time-${id}`).textContent = 'Waktu: 0s';
        document.getElementById(`result-${id}`).textContent = '-';
        document.getElementById(`rate-${id}`).textContent = '-';
        document.getElementById(`liquid-${id}`).style.background = 'transparent';
        document.getElementById(`x-mark-${id}`).style.opacity = '1';
      });
      
      document.getElementById('suhu-conclusion').classList.add('hidden');
      document.getElementById('btn-run-suhu').disabled = false;
    }
    
    function runKatalisExperiment() {
      if (praktikumRunning) return;
      praktikumRunning = true;
      
      document.getElementById('btn-run-katalis').disabled = true;
      
      createBubbles('bubbles-no-catalyst', 3, 3);
      createBubbles('bubbles-with-catalyst', 20, 0.5);
      
      const noCatalystDuration = 30;
      const withCatalystDuration = 5;
      
      let startTime = Date.now();
      let noCatalystComplete = false;
      let withCatalystComplete = false;
      
      function animate() {
        const elapsed = (Date.now() - startTime) / 1000;
        
        if (!noCatalystComplete) {
          document.getElementById('time-no-catalyst').textContent = `Waktu: ${elapsed.toFixed(1)}s`;
          
          if (elapsed >= noCatalystDuration) {
            noCatalystComplete = true;
            document.getElementById('result-no-catalyst').textContent = `${noCatalystDuration}s`;
            document.getElementById('bubble-no-catalyst').textContent = 'Sedikit';
            document.getElementById('bubbles-no-catalyst').innerHTML = '';
          }
        }
        
        if (!withCatalystComplete) {
          document.getElementById('time-with-catalyst').textContent = `Waktu: ${elapsed.toFixed(1)}s`;
          
          if (elapsed >= withCatalystDuration) {
            withCatalystComplete = true;
            document.getElementById('result-with-catalyst').textContent = `${withCatalystDuration}s`;
            document.getElementById('bubble-with-catalyst').textContent = 'Sangat banyak';
            document.getElementById('bubbles-with-catalyst').innerHTML = '';
          }
        }
        
        if (!noCatalystComplete || !withCatalystComplete) {
          praktikumAnimationId = requestAnimationFrame(animate);
        } else {
          praktikumRunning = false;
          document.getElementById('katalis-conclusion').classList.remove('hidden');
          document.getElementById('btn-run-katalis').disabled = false;
          markPraktikumDone('katalis');
        }
      }
      
      animate();
    }
    
    function resetKatalisExperiment() {
      if (praktikumAnimationId) cancelAnimationFrame(praktikumAnimationId);
      praktikumRunning = false;
      
      document.getElementById('time-no-catalyst').textContent = 'Waktu: 0s';
      document.getElementById('time-with-catalyst').textContent = 'Waktu: 0s';
      document.getElementById('result-no-catalyst').textContent = '-';
      document.getElementById('result-with-catalyst').textContent = '-';
      document.getElementById('bubble-no-catalyst').textContent = '-';
      document.getElementById('bubble-with-catalyst').textContent = '-';
      document.getElementById('bubbles-no-catalyst').innerHTML = '';
      document.getElementById('bubbles-with-catalyst').innerHTML = '';
      
      document.getElementById('katalis-conclusion').classList.add('hidden');
      document.getElementById('btn-run-katalis').disabled = false;
    }
    
    function markPraktikumDone(type) {
  if (isTeacher || !currentUser) return;

  currentUser.praktikumSelesai = currentUser.praktikumSelesai || [];
  if (!currentUser.praktikumSelesai.includes(type)) {
    currentUser.praktikumSelesai.push(type);
    saveCurrentStudent();
    syncStudentToStorage();
  }
}
    // ==================== FINAL QUIZ ====================
    let finalQuizQuestions = [
      { q: "Laju reaksi adalah...", options: ["Perubahan jumlah mol per waktu", "Perubahan konsentrasi per satuan waktu", "Perubahan massa per waktu", "Perubahan volume per waktu"], answer: 1, explanation: "Laju reaksi didefinisikan sebagai perubahan konsentrasi reaktan atau produk per satuan waktu." },
      { q: "Satuan laju reaksi yang benar adalah...", options: ["mol/L", "M/s", "L/s", "mol"], answer: 1, explanation: "Satuan laju reaksi adalah M/s (molaritas per sekon) atau mol/(L.s)." },
      { q: "Faktor yang TIDAK mempengaruhi laju reaksi adalah...", options: ["Konsentrasi", "Warna reaktan", "Suhu", "Katalis"], answer: 1, explanation: "Warna reaktan tidak mempengaruhi laju reaksi. Faktor yang mempengaruhi adalah konsentrasi, suhu, luas permukaan, dan katalis." },
      { q: "Menurut teori tumbukan, reaksi terjadi jika...", options: ["Partikel saling mendekat", "Partikel bertumbukan dengan energi dan orientasi tepat", "Partikel memiliki massa sama", "Partikel dalam fase sama"], answer: 1, explanation: "Reaksi terjadi ketika partikel bertumbukan dengan energi ≥ energi aktivasi dan orientasi yang tepat." },
      { q: "Energi aktivasi adalah...", options: ["Energi total reaksi", "Energi minimum untuk memulai reaksi", "Energi yang dilepaskan", "Energi kinetik rata-rata"], answer: 1, explanation: "Energi aktivasi adalah energi minimum yang diperlukan agar tumbukan menghasilkan reaksi." },
      { q: "Jika konsentrasi reaktan dinaikkan, laju reaksi...", options: ["Menurun", "Tetap", "Meningkat", "Berhenti"], answer: 2, explanation: "Konsentrasi tinggi berarti lebih banyak partikel, sehingga frekuensi tumbukan meningkat dan laju reaksi meningkat." },
      { q: "Serbuk bereaksi lebih cepat dari bongkahan karena...", options: ["Massanya lebih kecil", "Luas permukaannya lebih besar", "Lebih mudah larut", "Energi kinetiknya lebih besar"], answer: 1, explanation: "Serbuk memiliki luas permukaan total yang lebih besar, sehingga area kontak dengan reaktan lain lebih luas." },
      { q: "Setiap kenaikan suhu 10°C, laju reaksi menjadi...", options: ["Tetap", "2-3 kali lebih cepat", "10 kali lebih cepat", "Setengahnya"], answer: 1, explanation: "Menurut aturan Van't Hoff, setiap kenaikan suhu 10°C, laju reaksi menjadi 2-3 kali lebih cepat." },
      { q: "Katalis mempercepat reaksi dengan cara...", options: ["Menambah konsentrasi", "Menurunkan energi aktivasi", "Menaikkan suhu", "Menambah tekanan"], answer: 1, explanation: "Katalis menyediakan jalur reaksi alternatif dengan energi aktivasi lebih rendah." },
      { q: "Ciri-ciri katalis yang benar adalah...", options: ["Habis setelah reaksi", "Tidak berubah setelah reaksi", "Mengubah hasil reaksi", "Menaikkan energi aktivasi"], answer: 1, explanation: "Katalis tidak habis dalam reaksi dan tidak berubah secara kimia setelah reaksi selesai." },
      { q: "Untuk reaksi A + B  C, jika v = k[A][B], orde total reaksi adalah...", options: ["1", "2", "3", "4"], answer: 2, explanation: "Orde total = orde terhadap A + orde terhadap B = 1 + 2 = 3." },
      { q: "Konstanta laju reaksi (k) bergantung pada...", options: ["Konsentrasi reaktan", "Suhu dan jenis reaksi", "Tekanan", "Volume larutan"], answer: 1, explanation: "Konstanta laju reaksi bergantung pada suhu dan jenis reaksi, tidak bergantung pada konsentrasi." },
      { q: "Contoh katalis heterogen adalah...", options: ["HCl dalam reaksi", "Enzim", "Pt dalam reaksi hidrogenasi", "NaOH dalam reaksi"], answer: 2, explanation: "Pt (platina) adalah katalis heterogen karena berbeda fase dengan reaktan (padat dalam sistem gas/cair)." },
      { q: "Pada reaksi CaCO₃ + HCl, memperbesar ukuran CaCO akan...", options: ["Mempercepat reaksi", "Memperlambat reaksi", "Tidak berpengaruh", "Menghentikan reaksi"], answer: 1, explanation: "Ukuran besar berarti luas permukaan kecil, sehingga area kontak berkurang dan reaksi menjadi lebih lambat." },
      { q: "Tumbukan efektif adalah tumbukan yang...", options: ["Terjadi dengan cepat", "Memiliki E ≥ Ea dan orientasi tepat", "Antara partikel sejenis", "Menghasilkan panas"], answer: 1, explanation: "Tumbukan efektif harus memenuhi dua syarat: energi  energi aktivasi dan orientasi tepat." },
      { q: "Enzim termasuk jenis...", options: ["Katalis homogen", "Katalis heterogen", "Biokatalis", "Inhibitor"], answer: 2, explanation: "Enzim adalah biokatalis yang bekerja dalam sistem biologis makhluk hidup." },
      { q: "Jika suhu dinaikkan, energi kinetik partikel...", options: ["Menurun", "Tetap", "Meningkat", "Menjadi nol"], answer: 2, explanation: "Kenaikan suhu meningkatkan energi kinetik partikel, sehingga partikel bergerak lebih cepat." },
      { q: "Pada grafik distribusi energi, semakin tinggi suhu maka kurva...", options: ["Bergeser ke kiri", "Bergeser ke kanan", "Tidak berubah", "Menjadi lebih tinggi"], answer: 1, explanation: "Semakin tinggi suhu, kurva distribusi energi bergeser ke kanan (energi rata-rata meningkat)." },
      { q: "MnO₂ pada reaksi dekomposisi H₂O₂ berfungsi sebagai...", options: ["Reaktan", "Produk", "Katalis", "Pelarut"], answer: 2, explanation: "MnO berfungsi sebagai katalis yang mempercepat dekomposisi HO tanpa ikut bereaksi." },
      { q: "Jika energi aktivasi suatu reaksi tinggi, maka reaksi akan...", options: ["Berlangsung cepat", "Berlangsung lambat", "Bersifat eksotermis", "Tidak memerlukan katalis"], answer: 1, explanation: "Energi aktivasi tinggi berarti lebih sedikit partikel yang memiliki energi cukup, sehingga reaksi lambat." }
    ];
  const savedFinalQuiz = localStorage.getItem("finalQuizQuestions");
if (savedFinalQuiz) {
  finalQuizQuestions = JSON.parse(savedFinalQuiz);
}
    let finalQuizIndex = 0;
    let finalQuizScore = 0;
    let finalQuizAnswers = [];
   
    function saveFinalQuizData() {
  localStorage.setItem("finalQuizQuestions", JSON.stringify(finalQuizQuestions));
}

    function startFinalQuiz() {
      if (isTeacher) {
        showToast('Guru tidak dapat mengerjakan kuis', 'error');
        return;
      }
      
      finalQuizIndex = 0;
      finalQuizScore = 0;
      finalQuizAnswers = [];
      timeRemaining = 20 * 60; // 20 minutes
      
      document.getElementById('kuis-intro').classList.add('hidden');
      document.getElementById('kuis-area').classList.remove('hidden');
      document.getElementById('kuis-result').classList.add('hidden');
      
      startQuizTimer();
      showFinalQuizQuestion();
    }
    
    function startQuizTimer() {
      updateTimerDisplay();
      
      quizTimer = setInterval(() => {
        timeRemaining--;
        updateTimerDisplay();
        
        if (timeRemaining <= 0) {
          clearInterval(quizTimer);
          finishFinalQuiz();
        }
      }, 1000);
    }
    
    function updateTimerDisplay() {
      const minutes = Math.floor(timeRemaining / 60);
      const seconds = timeRemaining % 60;
      const timerEl = document.getElementById('quiz-timer');
      if (timerEl) {
        timerEl.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        if (timeRemaining <= 60) {
          timerEl.className = 'text-2xl font-bold text-red-600 animate-pulse';
        } else if (timeRemaining <= 300) {
          timerEl.className = 'text-2xl font-bold text-orange-600';
        }
      }
    }
    
    function showFinalQuizQuestion() {
      const q = finalQuizQuestions[finalQuizIndex];
      
      document.getElementById('kuis-area').innerHTML = `
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
          <div class="gradient-bg p-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
              <span class="bg-white/20 text-white px-4 py-2 rounded-full font-bold">${finalQuizIndex + 1}/20</span>
              <div class="w-48 bg-white/20 rounded-full h-3">
                <div class="bg-white rounded-full h-3 transition-all" style="width: ${((finalQuizIndex) / 20) * 100}%"></div>
              </div>
            </div>
            <div class="flex items-center space-x-2">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <span id="quiz-timer" class="text-2xl font-bold text-white">20:00</span>
            </div>
          </div>
          
          <div class="p-6">
            <p class="text-lg text-gray-800 mb-6 font-medium">${q.q}</p>
            
            <div class="space-y-3">
              ${q.options.map((opt, i) => `
                <button onclick="selectFinalAnswer(${i})" class="w-full text-left p-4 border-2 border-gray-200 rounded-xl hover:border-amber-500 hover:bg-amber-50 transition-colors" id="final-opt-${i}">
                  <span class="font-bold text-amber-600 mr-2">${String.fromCharCode(65 + i)}.</span> ${opt}
                </button>
              `).join('')}
            </div>
          </div>
        </div>
      `;
      
      updateTimerDisplay();
    }
    
    function selectFinalAnswer(selected) {
      const q = finalQuizQuestions[finalQuizIndex];
      const isCorrect = selected === q.answer;
      
      finalQuizAnswers.push({
        questionIndex: finalQuizIndex,
        question: q.q,
        selected,
        correct: q.answer,
        isCorrect,
        explanation: q.explanation
      });
      
      if (isCorrect) finalQuizScore++;
      
      // Show feedback briefly
      document.querySelectorAll('[id^="final-opt-"]').forEach((btn, i) => {
        btn.disabled = true;
        if (i === q.answer) {
          btn.className = 'w-full text-left p-4 border-2 border-green-500 rounded-xl bg-green-50';
        } else if (i === selected && !isCorrect) {
          btn.className = 'w-full text-left p-4 border-2 border-red-500 rounded-xl bg-red-50';
        }
      });
      
      setTimeout(() => {
        finalQuizIndex++;
        
        if (finalQuizIndex >= finalQuizQuestions.length) {
          clearInterval(quizTimer);
          finishFinalQuiz();
        } else {
          showFinalQuizQuestion();
        }
      }, 800);
    }
    
    function finishFinalQuiz() {
      const totalScore = Math.round((finalQuizScore / 20) * 100);
      
      document.getElementById('kuis-area').classList.add('hidden');
      document.getElementById('kuis-result').classList.remove('hidden');
      
      document.getElementById('kuis-result').innerHTML = `
        <div class="bg-white rounded-2xl shadow-lg p-8">
          <div class="text-center mb-8">
            <div class="w-32 h-32 mx-auto mb-6 rounded-full ${totalScore >= 75 ? 'bg-green-100' : totalScore >= 50 ? 'bg-yellow-100' : 'bg-red-100'} flex items-center justify-center">
              <span class="text-5xl">${totalScore >= 75 ? '' : totalScore >= 50 ? '👍' : '📚'}</span>
            </div>
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Kuis Selesai!</h2>
            <p class="text-gray-600">Berikut hasil kuis akhirmu</p>
          </div>
          
          <div class="grid grid-cols-3 gap-4 mb-8">
            <div class="bg-amber-50 rounded-xl p-4 text-center">
              <p class="text-3xl font-bold text-amber-600">${totalScore}</p>
              <p class="text-gray-600 text-sm">Nilai</p>
            </div>
            <div class="bg-green-50 rounded-xl p-4 text-center">
              <p class="text-3xl font-bold text-green-600">${finalQuizScore}</p>
              <p class="text-gray-600 text-sm">Benar</p>
            </div>
            <div class="bg-red-50 rounded-xl p-4 text-center">
              <p class="text-3xl font-bold text-red-600">${20 - finalQuizScore}</p>
              <p class="text-gray-600 text-sm">Salah</p>
            </div>
          </div>
          
          <div class="mb-6">
            <h3 class="font-bold text-gray-800 mb-4">📝 Pembahasan Soal:</h3>
            <div class="space-y-4 max-h-96 overflow-y-auto">
              ${finalQuizAnswers.map((ans, i) => `
                <div class="p-4 ${ans.isCorrect ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'} border rounded-xl">
                  <div class="flex items-start justify-between mb-2">
                    <p class="font-medium text-gray-800">${i + 1}. ${ans.question}</p>
                    <span class="${ans.isCorrect ? 'text-green-600' : 'text-red-600'}">${ans.isCorrect ? '✅' : '❌'}</span>
                  </div>
                  <p class="text-sm text-gray-600 mb-1">
                    Jawabanmu: <span class="font-medium">${String.fromCharCode(65 + ans.selected)}</span>
                    ${!ans.isCorrect ? `| Jawaban benar: <span class="font-medium text-green-600">${String.fromCharCode(65 + ans.correct)}</span>` : ''}
                  </p>
                  <p class="text-sm text-gray-700 bg-white/50 p-2 rounded mt-2">${ans.explanation}</p>
                </div>
              `).join('')}
            </div>
          </div>
          
          <div class="flex space-x-4">
            <button onclick="showPage('home')" class="flex-1 gradient-bg text-white py-4 rounded-xl font-bold hover:opacity-90 transition-opacity">
               Kembali ke Home
            </button>
            <button onclick="showPage('progress')" class="flex-1 bg-gray-200 text-gray-700 py-4 rounded-xl font-bold hover:bg-gray-300 transition-colors">
              📊 Lihat Progress
            </button>
          </div>
        </div>
      `;
      
      saveActivity('kuis_akhir', 'Kuis Akhir', totalScore, 100);
currentUser.nilaiKuis = totalScore;
currentUser.kuisAkhirSelesai = true;
saveCurrentStudent();

serverSaveBackup()
  .then(() => showToast('Data tersimpan ke server ✅', 'success'))
  .catch(err => console.error('Save backup error:', err));

// ✅ refresh tampilan progress kalau user klik Progress setelah kuis
renderStudentProgress();
    }
    
    // ==================== PROGRESS ====================
   function renderStudentProgress() {
  if (!currentUser) return;

  const materiDone = (currentUser.materiSelesai || []).length;
  const praktikumDone = (currentUser.praktikumSelesai || []).length;
  const quizScore = currentUser.nilaiKuis ?? '-';

  const el = document.getElementById('page-progress');
  if (!el) return;

  el.innerHTML = `
    <div class="max-w-4xl mx-auto">
      <h2 class="text-2xl font-bold text-gray-800 mb-6">📊 Progress Belajar</h2>

      <div class="grid grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl shadow p-6 text-center">
          <p class="text-gray-600 mb-2">Materi</p>
          <p class="text-4xl font-bold text-blue-600">${materiDone}/4</p>
        </div>

        <div class="bg-white rounded-2xl shadow p-6 text-center">
          <p class="text-gray-600 mb-2">Praktikum</p>
          <p class="text-4xl font-bold text-orange-600">${praktikumDone}/4</p>
        </div>

        <div class="bg-white rounded-2xl shadow p-6 text-center">
          <p class="text-gray-600 mb-2">Nilai Kuis Akhir</p>
          <p class="text-4xl font-bold text-green-600">${quizScore}</p>
        </div>
      </div>
    </div>
  `;
}

    
    function updateStudentProgress() {
      if (!isTeacher && currentUser && document.getElementById('page-progress').classList.contains('hidden') === false) {
        renderStudentProgress();
      }
    }
    
    // Filter listeners for Data Siswa
    if (typeof document !== 'undefined') {
      setTimeout(() => {
        const filterName = document.getElementById('filter-student-name');
        const filterClass = document.getElementById('filter-student-class');
        
        if (filterName) {
          filterName.addEventListener('input', () => {
            const students = Array.from(new Map(
              allRecords
                .filter(r => r.type === 'activity')
                .map(r => [`${r.student_name}-${r.student_class}`, {
                  name: r.student_name,
                  kelas: r.student_class,
                  materiCount: allRecords.filter(x => x.student_name === r.student_name && x.activity.includes('Kuis Materi')).length,
                  praktikumCount: allRecords.filter(x => x.student_name === r.student_name && x.activity.includes('Praktikum')).length,
                  quizScore: (allRecords.find(x => x.student_name === r.student_name && x.activity === 'Kuis Akhir') || {}).score
                }])
            ).values());
            updateDataSiswaTable(students);
          });
        }
        
        if (filterClass) {
          filterClass.addEventListener('input', () => {
            const students = Array.from(new Map(
              allRecords
                .filter(r => r.type === 'activity')
                .map(r => [`${r.student_name}-${r.student_class}`, {
                  name: r.student_name,
                  kelas: r.student_class,
                  materiCount: allRecords.filter(x => x.student_name === r.student_name && x.activity.includes('Kuis Materi')).length,
                  praktikumCount: allRecords.filter(x => x.student_name === r.student_name && x.activity.includes('Praktikum')).length,
                  quizScore: (allRecords.find(x => x.student_name === r.student_name && x.activity === 'Kuis Akhir') || {}).score
                }])
            ).values());
            updateDataSiswaTable(students);
          });
        }
      }, 100);
    }
    
    // ==================== TEACHER FUNCTIONS ====================
    function updateTeacherDashboard() {
  const students = JSON.parse(localStorage.getItem('students')) || [];

  document.getElementById('total-students').innerText = students.length;

  const finishedQuiz = students.filter(s => s.nilaiKuis !== null);
  document.getElementById('completed-quiz').innerText = finishedQuiz.length;

  const avg = finishedQuiz.length
    ? Math.round(finishedQuiz.reduce((a, b) => a + b.nilaiKuis, 0) / finishedQuiz.length)
    : 0;

  document.getElementById('avg-score').innerText = avg;

  const tbody = document.getElementById('student-records');
  tbody.innerHTML = '';

  if (students.length === 0) {
    tbody.innerHTML = `<tr><td colspan="5" class="text-center py-6 text-gray-500">Belum ada data siswa</td></tr>`;
    return;
  }

  students.forEach(s => {
    tbody.innerHTML += `
      <tr class="border-b">
        <td class="px-4 py-2">${s.name}</td>
        <td class="px-4 py-2">${s.kelas}</td>
        <td class="px-4 py-2">${s.materiSelesai.length} materi</td>
        <td class="px-4 py-2">${s.nilaiKuis ?? '-'}</td>
        <td class="px-4 py-2">${new Date(s.terakhirLogin).toLocaleString()}</td>
      </tr>
    `;
  });
}
    
    function updateDataSiswaTable() {
  if (!isTeacher) return;

  const students = JSON.parse(localStorage.getItem('students')) || [];

  const filterName = document.getElementById('filter-student-name');
  const filterClass = document.getElementById('filter-student-class');

  let filtered = students;

  if (filterName && filterName.value) {
    const search = filterName.value.toLowerCase();
    filtered = filtered.filter(s => s.name.toLowerCase().includes(search));
  }

  if (filterClass && filterClass.value) {
    filtered = filtered.filter(s => s.kelas === filterClass.value);
  }

  const tbody = document.getElementById('data-siswa-table');

  if (!filtered.length) {
    tbody.innerHTML = `
      <tr>
        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
          Tidak ada data siswa
        </td>
      </tr>
    `;
    return;
  }

  tbody.innerHTML = filtered.map(s => {
    const materi = s.materiSelesai?.length || 0;
    const praktikum = s.praktikumSelesai?.length || 0;
    const nilai = s.nilaiKuis;
    
    const status = nilai !== null 
      ? (nilai >= 75 ? 'Lulus' : 'Tidak Lulus') 
      : 'Belum';

    const statusColor = nilai !== null
      ? (nilai >= 75 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700')
      : 'bg-gray-100 text-gray-700';

    return `
      <tr class="border-b hover:bg-amber-50">
        <td class="px-4 py-3 font-medium text-gray-800">${s.name}</td>
        <td class="px-4 py-3 text-gray-600">${s.kelas}</td>
        <td class="px-4 py-3 text-center"><span class="font-bold text-blue-600">${materi}/4</span></td>
        <td class="px-4 py-3 text-center"><span class="font-bold text-orange-600">${praktikum}/4</span></td>
        <td class="px-4 py-3 text-center">${nilai !== null ? `<span class="font-bold text-amber-600">${nilai}/100</span>` : '-'}</td>
        <td class="px-4 py-3 text-center"><span class="px-3 py-1 rounded-full text-sm font-medium ${statusColor}">${status}</span></td>
      </tr>
    `;
  }).join('');
}
    
    function downloadReport() {
  const students = JSON.parse(localStorage.getItem('students')) || [];

  if (!students.length) {
    showToast('Belum ada data siswa untuk direkap', 'error');
    return;
  }

  let csv = 'Nama Siswa,Kelas,Materi Selesai,Praktikum Selesai,Nilai Kuis,Status\n';

  students.forEach(s => {
    const materi = s.materiSelesai?.length || 0;
    const praktikum = s.praktikumSelesai?.length || 0;
    const nilai = s.nilaiKuis ?? '';
    const status = nilai !== '' ? (nilai >= 75 ? 'Lulus' : 'Tidak Lulus') : 'Belum';

    csv += `"${s.name}","${s.kelas}",${materi}/4,${praktikum}/4,${nilai},"${status}"\n`;
  });

  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);

  const link = document.createElement('a');
  link.href = url;
  link.download = `rekap_dashboard_laju_reaksi_${new Date().toISOString().split('T')[0]}.csv`;

  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
  URL.revokeObjectURL(url);

  showToast('Rekap dashboard berhasil diunduh!', 'success');
}
    
    function exportData() {
  const students = JSON.parse(localStorage.getItem('students')) || [];

  if (students.length === 0) {
    showToast('Tidak ada data untuk dieksport', 'error');
    return;
  }

  const dataToExport = {
    exportDate: new Date().toISOString(),
    totalStudents: students.length,
    students: students
  };

  const jsonString = JSON.stringify(dataToExport, null, 2);
  const blob = new Blob([jsonString], { type: 'application/json' });
  const url = URL.createObjectURL(blob);

  const link = document.createElement('a');
  link.href = url;
  link.download = `data_siswa_laju_reaksi_${new Date().toISOString().split('T')[0]}.json`;

  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
  URL.revokeObjectURL(url);

  showToast('Data siswa berhasil dieksport!', 'success');
}
    
    function triggerImport() {
      document.getElementById('import-file').click();
    }
    
    async function importData(event) {
      const file = event.target.files[0];
      if (!file) return;
      
      const reader = new FileReader();
      reader.onload = async (e) => {
        try {
          const imported = JSON.parse(e.target.result);
          const dataArray = imported.data || [];
          
          if (dataArray.length === 0) {
            showToast('File JSON tidak memiliki data', 'error');
            return;
          }
          
          // Import records
          let imported_count = 0;
          for (const record of dataArray) {
            if (allRecords.length >= 999) {
              showToast(`Hanya dapat mengimport ${imported_count} data (batas maksimal tercapai)`, 'warning');
              break;
            }
            
            const result = await window.dataSdk.create(record);
            if (result.isOk) {
              imported_count++;
            }
          }
          
          showToast(`${imported_count} data berhasil diimport!`, 'success');
          document.getElementById('import-file').value = '';
        } catch (err) {
          showToast('Error: File JSON tidak valid', 'error');
        }
      };
      reader.readAsText(file);
    }
    
    function exportCSV() {
  const students = JSON.parse(localStorage.getItem('students')) || [];

  if (students.length === 0) {
    showToast('Tidak ada data untuk dieksport', 'error');
    return;
  }

  let csv = 'Nama Siswa,Kelas,Materi Selesai,Praktikum Selesai,Nilai Kuis,Status\n';

  students.forEach(s => {
    const materi = s.materiSelesai?.length || 0;
    const praktikum = s.praktikumSelesai?.length || 0;
    const nilai = s.nilaiKuis ?? '';
    const status = nilai !== '' ? (nilai >= 75 ? 'Lulus' : 'Tidak Lulus') : 'Belum';

    csv += `"${s.name}","${s.kelas}",${materi}/4,${praktikum}/4,${nilai},"${status}"\n`;
  });

  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);

  const link = document.createElement('a');
  link.href = url;
  link.download = `laporan_siswa_laju_reaksi_${new Date().toISOString().split('T')[0]}.csv`;

  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
  URL.revokeObjectURL(url);

  showToast('Laporan CSV berhasil dieksport!', 'success');
}
    
    let resetConfirmationActive = false;

function confirmReset(event) {
  if (resetConfirmationActive) return;

  resetConfirmationActive = true;
  const btn = event.target.closest('button');
  const originalText = btn.innerHTML;

  btn.innerHTML = '<span class="text-red-200">Yakin? Klik lagi untuk hapus semua data...</span>';
  btn.onclick = (e) => performReset(e, btn, originalText);

  setTimeout(() => {
    if (resetConfirmationActive) {
      btn.innerHTML = originalText;
      btn.onclick = confirmReset;
      resetConfirmationActive = false;
    }
  }, 5000);
}

function performReset(event, btn, originalText) {
  const students = JSON.parse(localStorage.getItem('students')) || [];

  if (students.length === 0) {
    showToast('Tidak ada data untuk direset', 'error');
    resetConfirmationActive = false;
    btn.innerHTML = originalText;
    btn.onclick = confirmReset;
    return;
  }

  // 🔥 HAPUS SEMUA DATA SISWA
  localStorage.removeItem('students');
  localStorage.removeItem('currentStudent'); // kalau kamu pakai ini

  showToast('Semua data siswa berhasil direset!', 'success');

  resetConfirmationActive = false;
  btn.innerHTML = originalText;
  btn.onclick = confirmReset;

  // 🔄 Refresh tabel & dashboard guru
  if (typeof updateDataSiswaTable === 'function') updateDataSiswaTable();
  if (typeof updateTeacherDashboard === 'function') updateTeacherDashboard();
}
    
let currentMateriEdit = null;

function openEditor(num) {
  currentMateriEdit = num;

  const key = `materi_content_${num}`;
  const saved = localStorage.getItem(key);

  const target = document.getElementById(`materi-content-${num}`);
  const currentHTML = target ? target.innerHTML : '';

  document.getElementById('editorArea').innerHTML = saved || currentHTML;

  document.getElementById('editorModal').classList.remove('hidden');
}

function closeEditor() {
  document.getElementById('editorModal').classList.add('hidden');
}

function saveMateri() {
  if (currentMateriEdit === null) return;

  const html = document.getElementById('editorArea').innerHTML;
  const key = `materi_content_${currentMateriEdit}`;

  localStorage.setItem(key, html);

  const target = document.getElementById(`materi-content-${currentMateriEdit}`);
  if (target) {
    target.innerHTML = html;
  }

  closeEditor();
  alert('Materi berhasil disimpan ✅');
}

// Load otomatis saat halaman dibuka
document.addEventListener('DOMContentLoaded', function () {
  for (let i = 1; i <= 4; i++) {
    const key = `materi_content_${i}`;
    const saved = localStorage.getItem(key);

    if (saved) {
      const target = document.getElementById(`materi-content-${i}`);
      if (target) target.innerHTML = saved;
    }
  }
});

let currentQuizType = null;

function editQuiz(type) {

  let data;
  let title;

  if (type === 'materi') {
    data = materiQuizzes;
    title = "Edit Kuis Materi";
  } 
  else if (type === 'akhir') {
    data = { final: finalQuizQuestions };
    title = "Edit Kuis Akhir";
  } 
  else return;

  let html = `
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
      <div class="bg-white w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-2xl p-6">
        <h2 class="text-2xl font-bold mb-4">${title}</h2>
  `;

  Object.keys(data).forEach(group => {
    data[group].forEach((soal, index) => {

      html += `
        <div class="border p-4 rounded-xl mb-4">
          <label>Pertanyaan:</label>
          <textarea class="w-full border p-2 mb-2" id="q-${type}-${group}-${index}">${soal.q}</textarea>
          
          ${soal.options.map((opt, i) => `
            <label>Opsi ${String.fromCharCode(65+i)}:</label>
            <input type="text" class="w-full border p-2 mb-2" 
              id="opt-${type}-${group}-${index}-${i}" value="${opt}">
          `).join('')}

          <label>Jawaban (0-3):</label>
          <input type="number" class="w-full border p-2 mb-2" 
            id="ans-${type}-${group}-${index}" value="${soal.answer}">

          <label>Penjelasan:</label>
          <textarea class="w-full border p-2" 
            id="exp-${type}-${group}-${index}">${soal.explanation}</textarea>
        </div>
      `;
    });
  });

  html += `
        <div class="flex justify-end gap-3 mt-4">
          <button onclick="closeEditQuiz()" class="px-6 py-2 bg-gray-400 text-white rounded-xl">Batal</button>
          <button onclick="saveEditQuiz('${type}')" class="px-6 py-2 bg-green-500 text-white rounded-xl">Simpan</button>
        </div>
      </div>
    </div>
  `;

  document.body.insertAdjacentHTML("beforeend", html);
}

function closeEditQuiz() {
  document.querySelector('.fixed.inset-0').remove();
}

function saveEditQuiz(type) {

  if (type === 'materi') {

    Object.keys(materiQuizzes).forEach(materiNum => {
      materiQuizzes[materiNum].forEach((soal, index) => {

        soal.q = document.getElementById(`q-materi-${materiNum}-${index}`).value;

        soal.options = soal.options.map((_, i) =>
          document.getElementById(`opt-materi-${materiNum}-${index}-${i}`).value
        );

        soal.answer = parseInt(
          document.getElementById(`ans-materi-${materiNum}-${index}`).value
        );

        soal.explanation = document.getElementById(`exp-materi-${materiNum}-${index}`).value;

      });
    });

    saveQuizData();
  }

  else if (type === 'akhir') {

    finalQuizQuestions.forEach((soal, index) => {

      soal.q = document.getElementById(`q-akhir-final-${index}`).value;

      soal.options = soal.options.map((_, i) =>
        document.getElementById(`opt-akhir-final-${index}-${i}`).value
      );

      soal.answer = parseInt(
        document.getElementById(`ans-akhir-final-${index}`).value
      );

      soal.explanation = document.getElementById(`exp-akhir-final-${index}`).value;

    });

    saveFinalQuizData();
  }

  closeEditQuiz();
  alert("Berhasil disimpan ✅");
}
    
    // ==================== DATA SAVING ====================
    async function saveActivity(type, activity, score, maxScore) {
      if (!currentUser || isTeacher) return;
      
      if (allRecords.length >= 999) {
        showToast('Penyimpanan penuh!', 'error');
        return;
      }
      
      const record = {
        id: `${Date.now()}-${Math.random().toString(36).substr(2, 9)}`,
        type: 'activity',
        student_name: currentUser.name,
        student_class: currentUser.kelas,
        activity: activity,
        score: score,
        max_score: maxScore,
        timestamp: new Date().toISOString(),
        details: ''
      };
      
      if (window.dataSdk) {
        const result = await window.dataSdk.create(record);
        if (!result.isOk) {
          console.error('Failed to save activity');
        }
      }
    }

    function saveCurrentStudent() {
  let students = JSON.parse(localStorage.getItem('students')) || [];
  const idx = students.findIndex(s => s.key === currentUser.key);

  if (idx !== -1) {
    students[idx] = currentUser;
    localStorage.setItem('students', JSON.stringify(students));
  }
}

// ==================== API SAVE ====================
function buildBackupPayload() {
  const students = JSON.parse(localStorage.getItem('students') || '[]');

  const materiContents = {};
  for (let i = 1; i <= 4; i++) {
    const v = localStorage.getItem(`materi_content_${i}`);
    if (v) materiContents[i] = v;
  }

  const materiQuizzesStored = localStorage.getItem('materiQuizzes');
  const finalQuizStored = localStorage.getItem('finalQuizQuestions');

  return {
    version: 1,
    exportedAt: new Date().toISOString(),
    students,
    materiContents,
    materiQuizzes: materiQuizzesStored ? JSON.parse(materiQuizzesStored) : materiQuizzes,
    finalQuizQuestions: finalQuizStored ? JSON.parse(finalQuizStored) : finalQuizQuestions
  };
}

function applyBackupPayload(payload) {
  if (!payload || typeof payload !== 'object') throw new Error('Format backup tidak valid');

  if (Array.isArray(payload.students)) {
    localStorage.setItem('students', JSON.stringify(payload.students));
  }

  if (payload.materiContents && typeof payload.materiContents === 'object') {
    Object.keys(payload.materiContents).forEach((k) => {
      localStorage.setItem(`materi_content_${k}`, payload.materiContents[k]);
      const target = document.getElementById(`materi-content-${k}`);
      if (target) target.innerHTML = payload.materiContents[k];
    });
  }

  if (payload.materiQuizzes) {
    materiQuizzes = payload.materiQuizzes;
    localStorage.setItem('materiQuizzes', JSON.stringify(materiQuizzes));
  }

  if (payload.finalQuizQuestions) {
    finalQuizQuestions = payload.finalQuizQuestions;
    localStorage.setItem('finalQuizQuestions', JSON.stringify(finalQuizQuestions));
  }
}


const SERVER_SECRET = '017a8d2132854f3195a394516944173abb1c407b20aa4fc496e555aa3840b4eb'; // HARUS sama dengan PHP

async function serverSaveBackup() {
  const payload = buildBackupPayload();

  const res = await fetch('/anifatul-kh/02032026/api/save.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ secret: SERVER_SECRET, data: payload })
  });

  const text = await res.text();
  let json;
  try { json = JSON.parse(text); }
  catch { throw new Error('save.php tidak mengembalikan JSON: ' + text.slice(0, 120)); }

  if (!res.ok || !json.ok) throw new Error(json.msg || `HTTP ${res.status}`);
  return json;
}

async function serverLoadBackup() {
  const res = await fetch(`/anifatul-kh/02032026/api/load.php?secret=${encodeURIComponent(SERVER_SECRET)}`);
  const text = await res.text();

  let json;
  try { json = JSON.parse(text); }
  catch { throw new Error('load.php tidak mengembalikan JSON: ' + text.slice(0, 120)); }

  if (!res.ok || !json.ok) throw new Error(json.msg || `HTTP ${res.status}`);

  if (json.data) applyBackupPayload(json.data);
  return json;
}



    // ==================== UTILITIES ====================
    function showToast(message, type = 'info') {
      const container = document.getElementById('toast-container');
      const toast = document.createElement('div');
      
      const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        info: 'bg-blue-500'
      };
      
      toast.className = `toast ${colors[type]} text-white px-6 py-3 rounded-xl shadow-lg flex items-center space-x-2`;
      toast.innerHTML = `
        <span>${type === 'success' ? '✅' : type === 'error' ? '❌' : '️'}</span>
        <span>${message}</span>
      `;
      
      container.appendChild(toast);
      
      setTimeout(() => {
        toast.remove();
      }, 3000);
    }
  </script>
 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9d1b1a8852879cbc',t:'MTc3MTcyNzg2OC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script>
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

</body>
</html>
