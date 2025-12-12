<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian - Sistem Rawat Jalan RS</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    <style>
        body {
            background: linear-gradient(120deg, #eafaf1 60%, #d4fbe7 100%);
            font-family: 'Poppins', Arial, sans-serif;
            color: #222;
            overflow-x: hidden;
        }
        .display-container {
            min-height: 100vh;
            padding: 32px 10vw 32px 10vw;
        }
        .header {
            text-align: center;
            margin-bottom: 36px;
        }
        .header h1 {
            font-size: 3.2rem;
            font-weight: 800;
            color: #27ae60;
            margin-bottom: 8px;
            letter-spacing: 1.5px;
            text-shadow: 0 2px 12px #b2f7d6;
        }
        .header .date-time {
            font-size: 1.3rem;
            opacity: 0.92;
            color: #219150;
            font-weight: 500;
        }
        .loket-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 32px;
            margin-bottom: 36px;
        }
        .loket-card {
            background: #fff;
            border-radius: 22px;
            padding: 32px 18px 28px 18px;
            box-shadow: 0 6px 32px rgba(39, 174, 96, 0.10);
            border: 1.5px solid #d4fbe7;
            text-align: center;
            transition: transform 0.25s cubic-bezier(.4,2,.6,1), box-shadow 0.25s;
            position: relative;
        }
        .loket-card:hover {
            transform: translateY(-7px) scale(1.03);
            box-shadow: 0 12px 40px rgba(39, 174, 96, 0.13);
        }
        .loket-number {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #27ae60;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        .antrian-number {
            font-size: 4.2rem;
            font-weight: 800;
            color: #27ae60;
            margin: 20px 0 10px 0;
            text-shadow: 0 2px 12px #b2f7d6;
            letter-spacing: 2px;
            transition: color 0.2s;
        }
        
        .antrian-info {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 22px;
            border-radius: 22px;
            font-weight: 700;
            font-size: 1.08rem;
            letter-spacing: 0.7px;
            box-shadow: 0 2px 8px rgba(39, 174, 96, 0.07);
        }
        .status-menunggu {
            background: #f7e8b0;
            color: #bfa100;
            border: 1.5px solid #bfa100;
        }
        .status-dipanggil {
            background: #d4fbe7;
            color: #27ae60;
            border: 1.5px solid #27ae60;
            animation: pulse 1.1s infinite;
        }
        .status-selesai {
            background: #eafaf1;
            color: #27ae60;
            border: 1.5px solid #27ae60;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .antrian-list {
            background: #fff;
            border-radius: 18px;
            padding: 28px 24px 18px 24px;
            box-shadow: 0 6px 32px rgba(39, 174, 96, 0.10);
            border: 1.5px solid #d4fbe7;
        }
        .antrian-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 16px;
            margin: 14px 0;
            background: #eafaf1;
            border-radius: 12px;
            border-left: 5px solid #27ae60;
            box-shadow: 0 2px 10px rgba(39, 174, 96, 0.04);
            transition: background 0.2s, box-shadow 0.2s;
        }
        .antrian-item.dipanggil {
            border-left-color: #27ae60;
            background: #d4fbe7;
            box-shadow: 0 4px 18px rgba(39, 174, 96, 0.10);
        }
        .antrian-item.selesai {
            border-left-color: #27ae60;
            background: #fff;
        }
        .antrian-no {
            font-size: 2.1rem;
            font-weight: 800;
            color: #27ae60;
            letter-spacing: 1.5px;
        }
        .antrian-pasien {
            font-size: 1.18rem;
            font-weight: 600;
            color: #222;
        }
        .antrian-dokter {
            font-size: 1.02rem;
            opacity: 0.8;
            color: #219150;
        }
        
        .loading {
            text-align: center;
            font-size: 1.5rem;
            opacity: 0.7;
        }
        
        .no-data {
            text-align: center;
            font-size: 1.5rem;
            opacity: 0.7;
            padding: 40px;
        }
    </style>
</head>
<body>
    <div class="display-container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-hospital me-3"></i>Sistem Rawat Jalan RS</h1>
            <div class="date-time">
                <i class="fas fa-calendar me-2"></i>
                <span id="currentDate"></span>
                <i class="fas fa-clock ms-3 me-2"></i>
                <span id="currentTime"></span>
            </div>
        </div>

        <!-- Loket Display -->
        <div class="loket-container" id="loketContainer">
            <!-- Loket 1 -->
            <div class="loket-card">
                <div class="loket-number">LOKET 1</div>
                <div class="antrian-number" id="loket1Number">-</div>
                <div class="antrian-info" id="loket1Info">Tidak ada antrian</div>
                <div class="status-badge status-menunggu" id="loket1Status">Menunggu</div>
            </div>

            <!-- Loket 2 -->
            <div class="loket-card">
                <div class="loket-number">LOKET 2</div>
                <div class="antrian-number" id="loket2Number">-</div>
                <div class="antrian-info" id="loket2Info">Tidak ada antrian</div>
                <div class="status-badge status-menunggu" id="loket2Status">Menunggu</div>
            </div>

            <!-- Loket 3 -->
            <div class="loket-card">
                <div class="loket-number">LOKET 3</div>
                <div class="antrian-number" id="loket3Number">-</div>
                <div class="antrian-info" id="loket3Info">Tidak ada antrian</div>
                <div class="status-badge status-menunggu" id="loket3Status">Menunggu</div>
            </div>

            <!-- Loket 4 -->
            <div class="loket-card">
                <div class="loket-number">LOKET 4</div>
                <div class="antrian-number" id="loket4Number">-</div>
                <div class="antrian-info" id="loket4Info">Tidak ada antrian</div>
                <div class="status-badge status-menunggu" id="loket4Status">Menunggu</div>
            </div>
        </div>

        <!-- Daftar Antrian Terbaru -->
        <div class="antrian-list">
            <h3 class="mb-4"><i class="fas fa-list-ol me-2"></i>Antrian Terbaru</h3>
            <div id="antrianList">
                <div class="loading">
                    <i class="fas fa-spinner fa-spin me-2"></i>
                    Memuat data antrian...
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Update waktu
        function updateDateTime() {
            const now = new Date();
            const dateOptions = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            const timeOptions = { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit' 
            };
            
            document.getElementById('currentDate').textContent = now.toLocaleDateString('id-ID', dateOptions);
            document.getElementById('currentTime').textContent = now.toLocaleTimeString('id-ID', timeOptions);
        }

        // Update setiap detik
        setInterval(updateDateTime, 1000);
        updateDateTime();

        // Load data antrian
        function loadAntrianData() {
            fetch('{{ route("antrian.display.ajax") }}')
                .then(response => response.json())
                .then(data => {
                    updateLoketDisplay(data);
                    updateAntrianList(data);
                })
                .catch(error => {
                    console.error('Error loading antrian data:', error);
                });
        }

        // Update loket display
        function updateLoketDisplay(antrians) {
            // Reset loket
            for (let i = 1; i <= 4; i++) {
                document.getElementById(`loket${i}Number`).textContent = '-';
                document.getElementById(`loket${i}Info`).textContent = 'Tidak ada antrian';
                document.getElementById(`loket${i}Status`).textContent = 'Menunggu';
                document.getElementById(`loket${i}Status`).className = 'status-badge status-menunggu';
            }

            // Update loket yang aktif
            antrians.forEach(antrian => {
                if (antrian.loket && antrian.status === 'dipanggil') {
                    const loket = antrian.loket;
                    document.getElementById(`loket${loket}Number`).textContent = antrian.no_antrian;
                    document.getElementById(`loket${loket}Info`).textContent = `${antrian.pasien.nama} - ${antrian.dokter.nama}`;
                    document.getElementById(`loket${loket}Status`).textContent = 'Dipanggil';
                    document.getElementById(`loket${loket}Status`).className = 'status-badge status-dipanggil';
                }
            });
        }

        // Update daftar antrian
        function updateAntrianList(antrians) {
            const antrianList = document.getElementById('antrianList');
            
            if (antrians.length === 0) {
                antrianList.innerHTML = '<div class="no-data">Belum ada antrian hari ini</div>';
                return;
            }

            let html = '';
            antrians.slice(0, 10).forEach(antrian => {
                const statusClass = antrian.status === 'dipanggil' ? 'dipanggil' : 
                                  antrian.status === 'selesai' ? 'selesai' : '';
                
                html += `
                    <div class="antrian-item ${statusClass}">
                        <div>
                            <div class="antrian-no">${antrian.no_antrian}</div>
                        </div>
                        <div class="text-end">
                            <div class="antrian-pasien">${antrian.pasien.nama}</div>
                            <div class="antrian-dokter">${antrian.dokter.nama}</div>
                            <div class="status-badge status-${antrian.status}">${antrian.status}</div>
                        </div>
                    </div>
                `;
            });

            antrianList.innerHTML = html;
        }

        // Load data setiap 5 detik
        setInterval(loadAntrianData, 5000);
        
        // Load data pertama kali
        loadAntrianData();

        // Sound notification untuk antrian yang dipanggil
        function playNotificationSound(antrian) {
            if ('speechSynthesis' in window) {
                const loketText = antrian.loket ? ` ke loket ${antrian.loket}` : '';
                const text = `Antrian nomor ${antrian.no_antrian}, atas nama ${antrian.pasien.nama}, silakan menuju${loketText}`;
                
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = 'id-ID';
                utterance.rate = 0.8;
                utterance.pitch = 1.0;
                utterance.volume = 1.0;
                
                // Hentikan suara sebelumnya jika ada
                speechSynthesis.cancel();
                
                // Mainkan suara
                speechSynthesis.speak(utterance);
            }
        }

        // Cek perubahan status dan mainkan suara
        let lastAntrianData = [];
        let lastDipanggilIds = new Set();
        
        setInterval(() => {
            fetch('{{ route("antrian.display.ajax") }}')
                .then(response => response.json())
                .then(data => {
                    // Cek apakah ada antrian baru yang dipanggil
                    const currentDipanggil = data.filter(a => a.status === 'dipanggil');
                    const currentDipanggilIds = new Set(currentDipanggil.map(a => a.id));
                    
                    // Cari antrian yang baru dipanggil
                    currentDipanggil.forEach(antrian => {
                        if (!lastDipanggilIds.has(antrian.id)) {
                            // Antrian baru yang dipanggil
                            playNotificationSound(antrian);
                        }
                    });
                    
                    lastDipanggilIds = currentDipanggilIds;
                    lastAntrianData = data;
                })
                .catch(error => console.error('Error:', error));
        }, 2000);
    </script>
</body>
</html>
