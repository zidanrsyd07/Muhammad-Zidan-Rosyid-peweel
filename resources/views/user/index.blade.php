<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Users</title>
</head>
<body>

    {{-- Navbar --}}
    <x-navbar />

    <div class="container">
        <h1>Daftar User</h1>
        <a href="{{ route('user.create') }}" class="btn">+ Tambah User</a>

        {{-- Tabel User (komponen) --}}
        <x-user-table :users="$users" />
    </div>

    {{-- Footer --}}
    <x-footer />

</body>
</html>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}
.container {
    width: 80%;
    margin: 20px auto;
}
h1 {
    margin-bottom: 15px;
}
.btn {
    display: inline-block;
    padding: 8px 12px;
    background: #3498db;
    color: white;
    text-decoration: none;
    border-radius: 4px;
}
.btn:hover {
    background: #2980b9;
}
</style>
