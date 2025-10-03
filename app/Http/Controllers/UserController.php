<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\UserModel;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userModel;
    protected $kelasModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kelasModel = new Kelas();
    }

    // ✅ Menampilkan daftar user
    public function index()
    {
        $data = [
            'title' => 'List User',
            'users' => $this->userModel->getUser(), // ambil data dari model
        ];

        return view('list_user', $data);
    }

    // ✅ Menampilkan form create user
    public function create()
    {
        $kelas = $this->kelasModel->getKelas();

        $data = [
            'title' => 'Create User',
            'kelas' => $kelas,
        ];

        return view('create_user', $data);
    }

    // ✅ Menyimpan data user baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama'     => 'required|string|max:100',
            'npm'      => 'required|string|max:20|unique:users,nim',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $this->userModel->create([
            'nama'     => $request->input('nama'),
            'nim'      => $request->input('npm'),
            'kelas_id' => $request->input('kelas_id'),
        ]);

        return redirect()->to('/user')->with('success', 'User berhasil ditambahkan.');
    }

    // ✅ Menampilkan form edit user
    public function edit($id)
    {
        $user  = $this->userModel->findOrFail($id);
        $kelas = $this->kelasModel->getKelas();

        $data = [
            'title' => 'Edit User',
            'user'  => $user,
            'kelas' => $kelas,
        ];

        return view('edit_user', $data);
    }

    // ✅ Update data user
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama'     => 'required|string|max:100',
            'npm'      => 'required|string|max:20|unique:users,nim,' . $id,
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $this->userModel->where('id', $id)->update([
            'nama'     => $request->input('nama'),
            'nim'      => $request->input('npm'),
            'kelas_id' => $request->input('kelas_id'),
        ]);

        return redirect()->to('/user')->with('success', 'Data user berhasil diupdate.');
    }

    // ✅ Hapus user
    public function destroy($id)
    {
        $this->userModel->where('id', $id)->delete();
        return redirect()->to('/user')->with('success', 'Data user berhasil dihapus.');
    }
}
