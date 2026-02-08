<!DOCTYPE html>
<html>
<head>
    <title>Data Akademik Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 20px;
            width: 450px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .info {
            margin-top: 15px;
            font-size: 16px;
        }

        .matkul-list {
            margin-top: 15px;
            padding: 0;
            list-style: none;
        }

        .matkul-list li {
            background: #f1f3f6;
            margin: 8px 0;
            padding: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .matkul-list li:hover {
            background: #dfe6f0;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: gray;
        }
    </style>

</head>
<body>

<div class="container">

    <h1>👨‍🎓 Data Akademik</h1>

    <div class="info">
        <strong>Nama :</strong> {{ $nama }}
    </div>

    <div class="info">
        <strong>Semester :</strong> {{ $semester }}
    </div>

    <div class="info">
        <strong>Tahun Akademik :</strong> {{ $tahun }}
    </div>

    <div class="info">
        <strong>Mata Kuliah :</strong>
    </div>

    <ul class="matkul-list">
        @foreach($matkul as $mk)
            <li>{{ $mk }}</li>
        @endforeach
    </ul>

    <div class="footer">
        Data dikirim dari Controller ke View Laravel
    </div>

</div>

</body>
</html>
