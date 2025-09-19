<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
        }
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ccc;
        }
        .info {
            margin-top: 20px;
        }
        .info div {
            background: #ddd;
            padding: 10px;
            margin: 5px auto;
            width: 200px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <img src="{{ asset($profile['foto']) }}" alt="Foto Profil" class="profile-img">
    
    <div class="info">
        <div>Nama: {{ $profile['nama'] }}</div>
        <div>Kelas: {{ $profile['kelas'] }}</div>
        <div>NPM: {{ $profile['npm'] }}</div>
    </div>
</body>
</html>
