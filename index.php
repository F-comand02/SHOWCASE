<?php

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Metric Tracker</title>
   
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script src="https://unpkg.com/lucide@latest"></script>
   
    <link rel="stylesheet" href="style.css">
    <style>
body { font-family: 'Inter', sans-serif; }
        
.gradient-text {
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent;
    background-image: linear-gradient(to right, #38bdf8, #22d3ee);
}
        
.radio-custom {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    width: 1.25rem;
    height: 1.25rem;
    border-radius: 50%;
    border: 2px solid #4b5563; 
    background-color: #374151; 
    transition: all 0.2s;
}
.radio-custom:checked {
    border-color: #0ea5e9; 
    background-color: #0ea5e9; 
    position: relative;
}
.radio-custom:checked::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 0.5rem;
    height: 0.5rem;
    border-radius: 50%;
    background: white;
}

.result-card {
    background-color: rgba(55, 65, 81, 0.8); 
    border-radius: 1rem; 
    padding: 1.5rem; 
    border: 1px solid #374151; 
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); 
    transition: border-color 0.3s ease;
}

.result-card:hover {
    border-color: rgba(14, 165, 233, 0.5); 
}

.bg-category-default {
    background-color: #4b5563; 
}

.bg-category-green {
    background-color: #16a34a; 
}
.text-pulse-green {
    color: #4ade80; 
}

.bg-category-yellow {
    background-color: #ca8a04; 
}
.text-pulse-yellow {
    color: #facc15; 
}

.bg-category-orange {
    background-color: #ea580c; 
}
.text-pulse-orange {
    color: #fb923c; 
}

.bg-category-red {
    background-color: #dc2626; 
}
.text-pulse-red {
    color: #f87171; 
}
    </style>
</head>
<body class="min-h-screen bg-gray-900 p-4 sm:p-8 flex items-center justify-center">

    <div class="w-full max-w-5xl bg-gray-800 shadow-2xl rounded-2xl p-6 sm:p-10 border border-gray-700/70">
        <header class="text-center mb-12">
            <h1 class="text-4xl sm:text-5xl font-extrabold gradient-text tracking-wider">
                Health Metric Tracker
            </h1>
            <p class="mt-3 text-xl text-gray-400 font-light">
                Hitung Indeks Massa Tubuh (IMT) dan Tingkat Metabolisme Basal (BMR) Anda.
            </p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            
            
            <div class="lg:col-span-3 space-y-7 p-7 bg-gray-700/50 rounded-2xl border border-gray-700 shadow-lg">
                <h2 class="text-2xl font-bold text-white mb-4 border-b-2 border-sky-500/50 pb-3 flex items-center">
                    <i data-lucide="user" class="w-6 h-6 mr-3 text-sky-400"></i>
                    Data Pasien
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    
                    <div class="flex flex-col space-y-1">
                        <label for="weight" class="text-gray-300 text-sm font-medium flex items-center">
                            <i data-lucide="scale" class="w-4 h-4 mr-2 text-sky-400"></i> Berat Badan
                        </label>
                        <div class="relative">
                            <input type="number" id="weight" value="" min="1" placeholder="Masukkan berat badan"
                                class="w-full p-3 pl-4 pr-12 bg-gray-700 border border-gray-600 rounded-xl text-white focus:ring-sky-500 focus:border-sky-500 transition duration-200 shadow-inner">
                        </div>
                    </div>

                    
                    <div class="flex flex-col space-y-1">
                        <label for="heightCm" class="text-gray-300 text-sm font-medium flex items-center">
                            <i data-lucide="ruler" class="w-4 h-4 mr-2 text-sky-400"></i> Tinggi Badan
                        </label>
                        <div class="relative">
                            <input type="number" id="heightCm" value="" min="1" placeholder="Masukkan tinggi badan"
                                class="w-full p-3 pl-4 pr-12 bg-gray-700 border border-gray-600 rounded-xl text-white focus:ring-sky-500 focus:border-sky-500 transition duration-200 shadow-inner">
                        </div>
                    </div>
                </div>
                
                
                <div class="flex flex-col space-y-1">
                    <label for="age" class="text-gray-300 text-sm font-medium flex items-center">
                        <i data-lucide="clock" class="w-4 h-4 mr-2 text-sky-400"></i> Usia
                    </label>
                    <div class="relative">
                        <input type="number" id="age" value="" min="1" placeholder="Masukkan usia"
                            class="w-full p-3 pl-4 pr-12 bg-gray-700 border border-gray-600 rounded-xl text-white focus:ring-sky-500 focus:border-sky-500 transition duration-200 shadow-inner">
                    </div>
                </div>
                
                
                <div class="flex flex-col space-y-3">
                    <label class="text-gray-300 text-sm font-medium flex items-center">
                        <i data-lucide="user" class="w-4 h-4 mr-2 text-sky-400"></i> Jenis Kelamin
                    </label>
                    <div class="flex space-x-8">
                        <label class="inline-flex items-center text-white cursor-pointer group">
                            <input type="radio" name="gender" value="male" checked class="radio-custom" id="gender-male">
                            <span class="ml-3 font-medium">Laki-laki</span>
                        </label>
                        <label class="inline-flex items-center text-white cursor-pointer group">
                            <input type="radio" name="gender" value="female" class="radio-custom" id="gender-female">
                            <span class="ml-3 font-medium">Perempuan</span>
                        </label>
                    </div>
                </div>

                
                <div class="flex flex-col space-y-3">
                    <label for="activityLevel" class="text-gray-300 text-sm font-medium flex items-center">
                        <i data-lucide="activity" class="w-4 h-4 mr-2 text-sky-400"></i> Tingkat Aktivitas (untuk BMR)
                    </label>
                    <select id="activityLevel"
                        class="w-full p-3 bg-gray-700 border border-gray-600 rounded-xl text-white focus:ring-sky-500 focus:border-sky-500 transition duration-200 shadow-inner">
                        <option value="1.2">Sangat Sedikit/Tidak Berolahraga</option>
                        <option value="1.375">Ringan (1-3 hari/minggu)</option>
                        <option value="1.55">Sedang (3-5 hari/minggu)</option>
                        <option value="1.725">Berat (6-7 hari/minggu)</option>
                        <option value="1.9">Sangat Berat (2x sehari)</option>
                    </select>
                </div>
                
                <div class="flex justify-end pt-5">
                     <button id="resetButton"
                        class="px-6 py-3 text-sm font-semibold text-gray-200 bg-gray-600 hover:bg-gray-500 rounded-xl shadow-lg transition duration-200 flex items-center transform hover:scale-[1.02]">
                        <i data-lucide="refresh-ccw" class="w-4 h-4 mr-2"></i>
                        Reset Data
                    </button>
                </div>
            </div>

           
            <div id="resultsContainer" class="lg:col-span-2 space-y-5">
                
                <div id="card-bmi" class="result-card">
                    <h3 class="text-xl font-semibold text-white mb-3">Indeks Massa Tubuh (IMT)</h3>
                    <div class="flex items-end justify-start space-x-3 my-2">
                        <span id="bmi-value" class="text-6xl font-extrabold text-sky-400">--</span>
                        <span class="text-gray-400 text-xl font-medium mb-1">kg/m²</span>
                    </div>
                    <div id="bmi-category" class="text-sm font-bold text-white px-4 py-1.5 rounded-full inline-block mt-2 shadow-md bg-gray-600">
                        Masukkan semua data untuk perhitungan.
                    </div>
                </div>

                
                <div id="card-bmr" class="result-card">
                    <h3 class="text-xl font-semibold text-white mb-3">Tingkat Metabolisme Basal (BMR)</h3>
                    <div class="flex items-end justify-start space-x-3 my-2">
                        <span id="bmr-value" class="text-6xl font-extrabold text-sky-400">--</span>
                        <span class="text-gray-400 text-xl font-medium mb-1">Kalori/hari</span>
                    </div>
                    <p class="mt-4 text-sm text-gray-300">Estimasi energi minimal yang dibutuhkan saat istirahat.</p>
                </div>

                
                <div id="card-tdee" class="result-card">
                    <h3 class="text-xl font-semibold text-white mb-3">Total Pengeluaran Energi Harian (TDEE)</h3>
                    <div class="flex items-end justify-start space-x-3 my-2">
                        <span id="tdee-value" class="text-6xl font-extrabold text-sky-400">--</span>
                        <span class="text-gray-400 text-xl font-medium mb-1">Kalori/hari</span>
                    </div>
                    <p class="mt-4 text-sm text-gray-300">Total kalori yang dibakar, berdasarkan aktivitas.</p>
                </div>

            </div>
        </div>
    </div>

    
    <script src="script.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>