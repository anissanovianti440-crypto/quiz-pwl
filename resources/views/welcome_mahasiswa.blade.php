<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Laravel 12 dengan AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            padding: 40px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        header {
            text-align: center;
            margin-bottom: 40px;
        }

        h1 {
            color: #4a5568;
            font-size: 2.8rem;
            margin-bottom: 10px;
            background: linear-gradient(to right, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: #718096;
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .info-box {
            background: linear-gradient(to right, #f7fafc, #edf2f7);
            border-left: 5px solid #667eea;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .info-box p {
            color: #2d3748;
            line-height: 1.6;
            font-size: 1.1rem;
        }

        .mata-kuliah-section {
            margin-top: 30px;
        }

        .mata-kuliah-section h3 {
            color: #4a5568;
            margin-bottom: 15px;
            font-size: 1.8rem;
        }

        .mata-kuliah-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .mata-kuliah-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            border-top: 4px solid #764ba2;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .mata-kuliah-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .mata-kuliah-card i {
            font-size: 1.8rem;
            color: #667eea;
        }

        .card-content h4 {
            color: #2d3748;
            margin-bottom: 5px;
        }

        .card-content p {
            color: #718096;
            font-size: 0.9rem;
        }

        .footer-note {
            margin-top: 40px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            text-align: center;
            border: 1px dashed #cbd5e0;
        }

        .footer-note p {
            color: #4a5568;
            font-size: 1rem;
        }

        .ai-note {
            display: inline-block;
            background: #e6f7ff;
            color: #0056b3;
            padding: 8px 15px;
            border-radius: 20px;
            margin-top: 10px;
            font-size: 0.9rem;
        }

        .highlight {
            color: #667eea;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .container {
                padding: 25px;
            }
            h1 {
                font-size: 2.2rem;
            }
            .mata-kuliah-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Selamat Datang, <span class="highlight">{{ $nama }}</span>!</h1>
            <p class="subtitle">Modul 1: Laravel 12 dengan Asistensi AI</p>
        </header>

        <div class="info-box">
            <p><i class="fas fa-rocket"></i> Ini adalah halaman pertama saya di Laravel 12 yang dikembangkan dengan bantuan DeepSeek AI sebagai asisten pemrograman.</p>
            <p><i class="fas fa-code"></i> Halaman ini menerapkan konsep MVC (Model-View-Controller) dengan routing, controller, dan view yang terstruktur.</p>
        </div>

        <div class="mata-kuliah-section">
            <h3><i class="fas fa-book-open"></i> Daftar Mata Kuliah</h3>
            <p>Data berikut dikirim dari Controller ke View menggunakan Laravel Blade:</p>
            
            <div class="mata-kuliah-list">
                @foreach($mataKuliah as $mk)
                <div class="mata-kuliah-card">
                    <i class="fas fa-graduation-cap"></i>
                    <div class="card-content">
                        <h4>{{ $mk }}</h4>
                        <p>Semester Aktif - 3 SKS</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="footer-note">
            <p><strong>Catatan Penggunaan AI dalam Praktikum:</strong></p>
            <p>AI digunakan sebagai asisten (copilot) untuk menjelaskan konsep, memberikan contoh kode, dan membantu debugging. 
               Semua kode telah divalidasi dan dipahami sebelum diimplementasikan.</p>
            <div class="ai-note">
                <i class="fas fa-robot"></i> Dibantu oleh DeepSeek AI | Tetap di bawah kendali developer
            </div>
        </div>
    </div>
</body>
</html>