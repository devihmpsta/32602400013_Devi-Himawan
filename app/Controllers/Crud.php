<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Crud extends BaseController
{
    protected MahasiswaModel $mahasiswaModel;

    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    /**
     * READ: Menampilkan seluruh data mahasiswa.
     */
    public function index(): string
    {
        return view('crud/view', [
            'title'      => 'Data Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel
                ->orderBy('nim', 'ASC')
                ->findAll(),
        ]);
    }

    /**
     * CREATE: Menampilkan form tambah dan menyimpan data baru.
     */
    public function tambah(): string|RedirectResponse
    {
        if (strtolower($this->request->getMethod()) === 'post') {
            $rules = [
                'nim' => [
                    'label' => 'NIM',
                    'rules' => 'required|max_length[20]|is_unique[tb_mahasiswa.nim]',
                ],
                'nama' => [
                    'label' => 'Nama',
                    'rules' => 'required|max_length[100]',
                ],
                'prodi' => [
                    'label' => 'Program Studi',
                    'rules' => 'required|max_length[100]',
                ],
                'universitas' => [
                    'label' => 'Universitas',
                    'rules' => 'required|max_length[150]',
                ],
                'nomor_handphone' => [
                    'label' => 'Nomor Handphone',
                    'rules' => 'required|max_length[20]|regex_match[/^[0-9+\-\s]+$/]',
                ],
            ];

            if (! $this->validate($rules)) {
                return view('crud/upload', [
                    'title'      => 'Tambah Data Mahasiswa',
                    'validation' => $this->validator,
                ]);
            }

            $this->mahasiswaModel->insert([
                'nim'              => trim((string) $this->request->getPost('nim')),
                'nama'             => trim((string) $this->request->getPost('nama')),
                'prodi'            => trim((string) $this->request->getPost('prodi')),
                'universitas'      => trim((string) $this->request->getPost('universitas')),
                'nomor_handphone' => trim((string) $this->request->getPost('nomor_handphone')),
            ]);

            session()->setFlashdata('success', 'Data mahasiswa berhasil ditambahkan.');

            return redirect()->to(site_url('crud'));
        }

        return view('crud/upload', [
            'title'      => 'Tambah Data Mahasiswa',
            'validation' => service('validation'),
        ]);
    }

    /**
     * Menampilkan form edit berdasarkan NIM.
     */
    public function edit(string $nim): string
    {
        $mahasiswa = $this->mahasiswaModel->find($nim);

        if ($mahasiswa === null) {
            throw PageNotFoundException::forPageNotFound(
                'Data mahasiswa dengan NIM ' . esc($nim) . ' tidak ditemukan.'
            );
        }

        return view('crud/edit', [
            'title'      => 'Edit Data Mahasiswa',
            'edit'       => $mahasiswa,
            'validation' => service('validation'),
        ]);
    }

    /**
     * UPDATE: Menerima input form edit dan memperbarui data.
     */
    public function editan(): string|RedirectResponse
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to(site_url('crud'));
        }

        $nimLama = trim((string) $this->request->getPost('nim_lama'));
        $nimBaru = trim((string) $this->request->getPost('nim'));

        $dataLama = $this->mahasiswaModel->find($nimLama);

        if ($dataLama === null) {
            session()->setFlashdata('error', 'Data yang akan diubah tidak ditemukan.');

            return redirect()->to(site_url('crud'));
        }

        $aturanNim = 'required|max_length[20]';
        if ($nimBaru !== $nimLama) {
            $aturanNim .= '|is_unique[tb_mahasiswa.nim]';
        }

        $rules = [
            'nim' => [
                'label' => 'NIM',
                'rules' => $aturanNim,
            ],
            'nama' => [
                'label' => 'Nama',
                'rules' => 'required|max_length[100]',
            ],
            'prodi' => [
                'label' => 'Program Studi',
                'rules' => 'required|max_length[100]',
            ],
            'universitas' => [
                'label' => 'Universitas',
                'rules' => 'required|max_length[150]',
            ],
            'nomor_handphone' => [
                'label' => 'Nomor Handphone',
                'rules' => 'required|max_length[20]|regex_match[/^[0-9+\-\s]+$/]',
            ],
        ];

        if (! $this->validate($rules)) {
            return view('crud/edit', [
                'title' => 'Edit Data Mahasiswa',
                'edit'  => [
                    'nim'              => $nimLama,
                    'nama'             => (string) $this->request->getPost('nama'),
                    'prodi'            => (string) $this->request->getPost('prodi'),
                    'universitas'      => (string) $this->request->getPost('universitas'),
                    'nomor_handphone' => (string) $this->request->getPost('nomor_handphone'),
                ],
                'validation' => $this->validator,
            ]);
        }

        $this->mahasiswaModel->update($nimLama, [
            'nim'              => $nimBaru,
            'nama'             => trim((string) $this->request->getPost('nama')),
            'prodi'            => trim((string) $this->request->getPost('prodi')),
            'universitas'      => trim((string) $this->request->getPost('universitas')),
            'nomor_handphone' => trim((string) $this->request->getPost('nomor_handphone')),
        ]);

        session()->setFlashdata('success', 'Data mahasiswa berhasil diperbarui.');

        return redirect()->to(site_url('crud'));
    }

    /**
     * DELETE: Menghapus data berdasarkan NIM.
     *
     * Route GET dipakai agar sama dengan alur pada modul Bab 5.
     */
    public function hapus(string $nim): RedirectResponse
    {
        $mahasiswa = $this->mahasiswaModel->find($nim);

        if ($mahasiswa === null) {
            session()->setFlashdata('error', 'Data mahasiswa tidak ditemukan.');

            return redirect()->to(site_url('crud'));
        }

        $this->mahasiswaModel->delete($nim);
        session()->setFlashdata('success', 'Data mahasiswa berhasil dihapus.');

        return redirect()->to(site_url('crud'));
    }
}
