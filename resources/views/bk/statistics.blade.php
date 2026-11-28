<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Kehadiran | SMEGA Learn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f3f7ff; color: #26364d; }
        
        .sidebar {
            width: 250px; height: 100vh; position: fixed;
            background: linear-gradient(160deg, #3478f6, #2147b8);
            padding: 27px 17px; color: white; overflow-y: auto;
        }
        
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 35px; }
        .brand-icon {
            background: white; color: #2860d8; width: 42px; height: 42px;
            border-radius: 12px; display: grid; place-items: center; font-size: 20px;
        }
        .brand h2 { font-size: 18px; margin-bottom: 5px; }
        .brand p { color: #d9e6ff; font-size: 10px; }
        
        .menu {
            display: flex; align-items: center; gap: 12px; color: #e1eaff;
            text-decoration: none; padding: 13px; border-radius: 10px;
            font-size: 12px; margin-bottom: 6px;
        }
        .menu:hover { background: rgba(255,255,255,.13); }
        .menu.active { background: white; color: #2860d8; font-weight: bold; }
        
        .main { margin-left: 250px; padding: 28px; }
        
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 25px;
        }
        
        h1 { font-size: 24px; margin-bottom: 7px; }
        .muted { color: #8492a6; font-size: 12px; }
        
        .panel {
            background: white; border: 1px solid #e5edf8; border-radius: 15px;
            padding: 25px; margin-bottom: 20px;
        }
        
        .panel h2 {
            font-size: 16px; margin-bottom: 20px; color: #3478f6;
        }
        
        .chart-container {
            position: relative; height: 350px; margin-top: 20px;
        }
        
        .grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 20px;
        }
        
        @media (max-width: 900px) {
            .grid { grid-template-columns: 1fr; }
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div>
            <h2>SMEGA Learn</h2>
            <p>Learning Management System</p>
        </div>
    </div>
    <a href="{{ route('bk.dashboard') }}" class="menu">
        <i class="fa-solid fa-house"></i> Dashboard
    </a>
    <a href="{{ route('bk.attendance') }}" class="menu">
        <i class="fa-solid fa-clipboard-list"></i> Data Presensi
    </a>
    <a href="{{ route('bk.statistics') }}" class="menu active">
        <i class="fa-solid fa-chart-line"></i> Statistik
    </a>
</aside>

<main class="main">
    <header class="topbar">
        <div>
            <h1>Statistik Kehadiran</h1>
            <p class="muted">Grafik dan analisis tren kehadiran siswa</p>
        </div>
    </header>

    <!-- Grafik Mingguan -->
    <div class="panel">
        <h2><i class="fa-solid fa-chart-line"></i> Kehadiran 7 Hari Terakhir</h2>
        <div class="chart-container">
            <canvas id="weeklyChart"></canvas>
        </div>
    </div>

    <!-- Grafik Bulanan -->
    <div class="panel">
        <h2><i class="fa-solid fa-chart-bar"></i> Persentase Kehadiran 6 Bulan Terakhir</h2>
        <div class="chart-container">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>
</main>

<script>
// Data dari controller
const weeklyData = @json($lastWeek);
const monthlyData = @json($monthlyData);

// Grafik Mingguan
const ctxWeekly = document.getElementById('weeklyChart').getContext('2d');
new Chart(ctxWeekly, {
    type: 'line',
    data: {
        labels: weeklyData.map(d => d.label),
        datasets: [
            {
                label: 'Hadir',
                data: weeklyData.map(d => d.hadir),
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Tidak Hadir',
                data: weeklyData.map(d => d.tidak_hadir),
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'top' },
            title: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Grafik Bulanan
const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
new Chart(ctxMonthly, {
    type: 'bar',
    data: {
        labels: monthlyData.map(d => d.month),
        datasets: [{
            label: 'Persentase Kehadiran (%)',
            data: monthlyData.map(d => d.percentage),
            backgroundColor: '#3478f6',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            title: { display: false }
        },
        scales: {
            y: { 
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});
</script>

</body>
</html>