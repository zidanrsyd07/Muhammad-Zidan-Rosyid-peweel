<!DOCTYPE html>
<html>
<head>
    <title>Halaman Profile</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #007BFF, #00C6FF);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.2);
            width: 320px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid #007BFF;
            object-fit: cover;
            margin-bottom: 20px;
        }
        .info-box {
            background-color: #007BFF;
            color: white;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            box-shadow: inset 0px 2px 5px rgba(255, 255, 255, 0.2);
        }
        .header {
            font-size: 22px;
            font-weight: bold;
            color: #007BFF;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">Profile Mahasiswa</div>
        <img src="{{ asset($profile['foto']) }}" alt="Foto Profil" class="profile-photo">

        <div class="info-box">{{ $profile['nama'] }}</div>
        <div class="info-box">{{ $profile['kelas'] }}</div>
        <div class="info-box">{{ $profile['npm'] }}</div>
    </div>
</body>
</html>
