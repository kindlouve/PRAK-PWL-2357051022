<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use App\Models\Kelas;

class UserController extends Controller
{
    public function create(){
    $kelasModel = new Kelas();
    $kelas = $kelasModel->getKelas();
    $data = [
        'title' => 'Create User',
        'kelas' => $kelas,
    ];
    return view('create_user', $data);
}
    public $userModel;
    public $kelasModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kelasModel = new Kelas();
    }

    public function store(Request $request)
{
    $this->userModel->create([
        'nama' => $request->input('nama'),
        'nim' => $request->input('npm'),
        'kelas_id' => $request->input('kelas_id'),
    ]);

    return redirect()->to('/users');
}

    public function index()
{
    $data = [
        'title' => 'List User',
        'users' => $this->userModel->getUser(),
    ];
    return view('list_user', $data);
}

public function edit($id)
{
    $user = $this->userModel->findOrFail($id);
    $kelas = $this->kelasModel->getKelas();

    return view('edit_user', [
        'title' => 'Edit User',
        'user' => $user,
        'kelas' => $kelas
    ]);
}

public function update(Request $request, $id)
{
    $user = $this->userModel->findOrFail($id);

    $user->update([
        'nama' => $request->input('nama'),
        'nim' => $request->input('npm'),
        'kelas_id' => $request->input('kelas_id'),
    ]);

    return redirect('/users')->with('success', 'Data user berhasil diupdate');
}

public function destroy($id)
{
    $user = $this->userModel->findOrFail($id);
    $user->delete();

    return redirect('/users')->with('success', 'Data user berhasil dihapus');
}

}
