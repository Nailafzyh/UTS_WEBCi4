<?php

namespace App\Controllers;
use App\Models\UserModel;

class Praktikum extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Portofolio | SiBar Naila'
        ];

        return view('praktikum/index', $data);
    }

    public function modul1()
    {
        $data = [
            'title' => 'Modul 1 | Portofolio Naila'
        ];

        return view('praktikum/modul1', $data);
    }

    public function modul2()
    {
    $data = [
        'title' => 'Modul 2 | Portofolio Naila'
    ];

    return view('praktikum/modul2', $data);
    }
    public function modul2_background()
{
    $data = [
        'title' => 'Praktikum Background | Modul 2'
    ];

    return view('praktikum/modul2_background', $data);
}
public function modul3_ketiga()
{
    $data = [
        'title' => 'Modul 3 | Variabel dan Operator PHP'
    ];

    return view('praktikum/modul3_ketiga', $data);
}
public function modul5_perulangan1()
{
    $data = [
        'title' => 'Modul 5 | Perulangan While'
    ];

    return view('praktikum/modul5_perulangan1', $data);
}
public function modul6()
{
    $data = [
        'title' => 'Modul 6 | Array PHP'
    ];

    return view('praktikum/modul6', $data);
}

    public function modul7()
    {
        $data = [
            'title' => 'Modul 7 | Form PHP',
            'hasilBiodata' => session()->getFlashdata('hasilBiodata'),
            'foto' => session()->getFlashdata('foto'),
            'hasilText' => session()->getFlashdata('hasilText'),
            'pesanLogin' => session()->getFlashdata('pesanLogin')
        ];

        return view('praktikum/modul7', $data);
    }

    public function modul7_biodata()
    {
        $hasil = [
            'Nama' => $this->request->getPost('nama'),
            'Tempat' => $this->request->getPost('tempat'),
            'Tanggal lahir' => $this->request->getPost('tanggal_lahir'),
            'Jenis kelamin' => $this->request->getPost('JK'),
            'Agama' => $this->request->getPost('agama'),
            'Alamat' => $this->request->getPost('alamat'),
            'Hobi' => $this->request->getPost('hobi') ?? []
        ];

        $foto = $this->request->getFile('file');
        $fotoPath = null;

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            if (in_array($foto->getExtension(), ['jpg', 'jpeg', 'png'])) {
                $namaFoto = $foto->getRandomName();
                $foto->move(FCPATH . 'modul7/image', $namaFoto);
                $fotoPath = 'modul7/image/' . $namaFoto;
            }
        }

        return redirect()->to(base_url('praktikum/modul7'))
            ->with('hasilBiodata', $hasil)
            ->with('foto', $fotoPath);
    }

    public function modul7_proses_text()
    {
        $hasil = [
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama')
        ];

        return redirect()->to(base_url('praktikum/modul7'))
            ->with('hasilText', $hasil);
    }

   public function modul7_login()
{
    $username = trim($this->request->getPost('username') ?? '');
    $password = trim($this->request->getPost('password') ?? '');

    if ($username == '' || $password == '') {
        $pesan = 'Username dan password wajib diisi ya!';
    } elseif ($username === 'naila' && $password === 'mahasiswa4') {
        $pesan = 'Login berhasil. Selamat datang, ' . $username . '!';
    } else {
        $pesan = 'Username dan password salah!';
    }

    return redirect()->to(base_url('praktikum/modul7'))
        ->with('pesanLogin', $pesan);
}


public function modul9()
{
    $data = [
        'title' => 'Modul 9 | Session PHP',
        'halaman' => 'home'
    ];

    return view('praktikum/modul9', $data);
}

public function modul9_login()
{
    $users = [
        'Ali' => 'password1',
        'Bona' => 'password2',
        'Charlie' => 'password3',
        'Dede' => 'password4',
        'Emon' => 'password5'
    ];

    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    if (isset($users[$username]) && $users[$username] === $password) {
        session()->set([
            'modul9_login' => true,
            'modul9_username' => $username
        ]);

        return redirect()->to(base_url('praktikum/modul9'));
    }

    return redirect()->to(base_url('praktikum/modul9'))
        ->with('pesanModul9', 'Username atau password salah!');
}

public function modul9_link($nomor)
{
    if (!session()->get('modul9_login')) {
        return redirect()->to(base_url('praktikum/modul9'));
    }

    if (!in_array($nomor, [1, 2, 3])) {
        return redirect()->to(base_url('praktikum/modul9'));
    }

    $data = [
        'title' => 'Modul 9 | Link ' . $nomor,
        'halaman' => 'link' . $nomor
    ];

    return view('praktikum/modul9', $data);
}

public function modul9_logout()
{
    session()->remove(['modul9_login', 'modul9_username']);

    return redirect()->to(base_url('praktikum/modul9'));
}


public function modul10()
{
    $userModel = new UserModel();

    $data = [
        'title' => 'Modul 10 | CRUD Data User',
        'users' => $userModel->findAll(),
        'pesan' => session()->getFlashdata('pesanModul10')
    ];

    return view('praktikum/modul10', $data);
}

public function modul10_tambah()
{
    $userModel = new UserModel();

   $userModel->insert([
    'username' => $this->request->getPost('username'),
    'password' => $this->request->getPost('password')
]);

    return redirect()->to(base_url('praktikum/modul10'))
        ->with('pesanModul10', 'Data berhasil ditambahkan.');
}

public function modul10_edit($id)
{
    $userModel = new UserModel();

    $data = [
        'title' => 'Modul 10 | Edit User',
        'user' => $userModel->find($id)
    ];

    if (!$data['user']) {
        return redirect()->to(base_url('praktikum/modul10'))
            ->with('pesanModul10', 'Data user tidak ditemukan.');
    }

    return view('praktikum/modul10_edit', $data);
}

public function modul10_update()
{
    $userModel = new UserModel();
    $id = $this->request->getPost('id_user');

    $userModel->update($id, [
        'username' => $this->request->getPost('username'),
        'password' => $this->request->getPost('password')
    ]);

    return redirect()->to(base_url('praktikum/modul10'))
        ->with('pesanModul10', 'Data berhasil diperbarui.');
}

public function modul10_hapus($id)
{
    $userModel = new UserModel();
    $userModel->delete($id);

    return redirect()->to(base_url('praktikum/modul10'))
        ->with('pesanModul10', 'Data berhasil dihapus.');
}


}

