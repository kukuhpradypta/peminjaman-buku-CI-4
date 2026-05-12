<?php

namespace App\Controllers;
use App\Models\M_Buku;
use App\Models\M_Kategori;
use App\Models\M_Rak;

class Buku extends BaseController
{
    // Awal Modul Buku
    public function master_buku()
    {
        $modelBuku = new M_Buku;
        // Mengambil data keseluruhan buku dari table buku di database
        $dataBuku = $modelBuku->getDataBukuJoin(['tbl_buku.is_delete_buku' => '0'])->getResultArray();

        $uri  = service('uri');
        $page = $uri->getSegment(2);

        $data['page']      = $page;
        $data['web_title'] = "Master Data Buku";
        $data['dataBuku']  = $dataBuku; // mengirim array data buku ke view

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterBuku/master-data-buku', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function input_buku()
    {
        $modelKategori = new M_Kategori;
        $modelRak = new M_Rak;
        $uri = service('uri');
        $page = $uri->getSegment(2);

        $data['page']          = $page;
        $data['web_title']     = "Input Data Buku";
        $data['data_kategori'] = $modelKategori->getDataKategori(['is_delete_kategori' => '0'])->getResultArray();
        $data['data_rak']      = $modelRak->getDataRak(['is_delete_rak' => '0'])->getResultArray();

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterBuku/input-buku', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function simpan_buku()
    {
        $modelBuku = new M_Buku;

        $judulBuku      = $this->request->getPost('judul_buku');
        $pengarang      = $this->request->getPost('pengarang');
        $penerbit       = $this->request->getPost('penerbit');
        $tahun          = $this->request->getPost('tahun');
        $jumlahEksemplar = $this->request->getPost('jumlah_eksemplar');
        $kategoriBuku   = $this->request->getPost('kategori_buku');
        $keterangan     = $this->request->getPost('keterangan');
        $rak            = $this->request->getPost('rak');

        if (!$this->validate([
            'cover_buku' => 'uploaded[cover_buku]|max_size[cover_buku, 1024]|ext_in[cover_buku,jpg,jpeg,png]',
        ])) {
            session()->setFlashdata('error', "Format file yang diizinkan : jpg, jpeg, png dengan maksimal ukuran 1 MB");
            return redirect()->to('/admin/input-buku')->withInput();
        }

        if (!$this->validate([
            'e_book' => 'uploaded[e_book]|max_size[e_book, 10240]|ext_in[e_book,pdf]',
        ])) {
            session()->setFlashdata('error', "Format file yang diizinkan : pdf dengan maksimal ukuran 10 MB");
            return redirect()->to('/admin/input-buku')->withInput();
        }

        $coverBuku = $this->request->getFile('cover_buku');
        $ext1 = $coverBuku->getClientExtension();
        $namaFile1 = "Cover-Buku-" . date("ymdHis") . "." . $ext1;
        $coverBuku->move('Assets/CoverBuku', $namaFile1);

        $eBook = $this->request->getFile('e_book');
        $ext2 = $eBook->getClientExtension();
        $namaFile2 = "E-Book-" . date("ymdHis") . "." . $ext2;
        $eBook->move('Assets/E-Book', $namaFile2);

        $hasil = $modelBuku->autoNumber()->getRowArray();
        if (!$hasil) {
            $id = "BKU001";
        } else {
            $kode = $hasil['id_buku'];
            $noUrut = (int) substr($kode, -3);
            $noUrut++;
            $id = "BKU" . sprintf("%03s", $noUrut);
        }

        $dataSimpan = [
            'id_buku'          => $id,
            'judul_buku'       => ucwords($judulBuku),
            'pengarang'        => ucwords($pengarang),
            'penerbit'         => ucwords($penerbit),
            'tahun'            => $tahun,
            'jumlah_eksemplar' => $jumlahEksemplar,
            'id_kategori'      => $kategoriBuku,
            'keterangan'       => $keterangan,
            'id_rak'           => $rak,
            'cover_buku'       => $namaFile1,
            'e_book'           => $namaFile2,
            'is_delete_buku'   => '0',
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s')
        ];
        $modelBuku->saveDataBuku($dataSimpan);
        session()->setFlashdata('success', 'Data Buku Berhasil Diperbaharui!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-data-buku'); ?>";
        </script>
        <?php
    }

    public function edit_buku()
    {
        $modelBuku = new M_Buku;
        $modelKategori = new M_Kategori;
        $modelRak = new M_Rak;

        $uri = service('uri');
        $idEdit = $uri->getSegment(3);

        $dataBuku = $modelBuku->getDataBuku(['sha1(id_buku)' => $idEdit])->getRowArray();
        session()->set(['idUpdateBuku' => $dataBuku['id_buku']]);

        $page = $uri->getSegment(2);

        $data['page']          = $page;
        $data['web_title']     = "Edit Data Buku";
        $data['data_buku']     = $dataBuku;
        $data['data_kategori'] = $modelKategori->getDataKategori(['is_delete_kategori' => '0'])->getResultArray();
        $data['data_rak']      = $modelRak->getDataRak(['is_delete_rak' => '0'])->getResultArray();

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterBuku/edit-buku', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function update_buku()
    {
        $modelBuku = new M_Buku;

        $idUpdate       = session()->get('idUpdateBuku');
        $judulBuku      = $this->request->getPost('judul_buku');
        $pengarang      = $this->request->getPost('pengarang');
        $penerbit       = $this->request->getPost('penerbit');
        $tahun          = $this->request->getPost('tahun');
        $jumlahEksemplar = $this->request->getPost('jumlah_eksemplar');
        $kategoriBuku   = $this->request->getPost('kategori_buku');
        $keterangan     = $this->request->getPost('keterangan');
        $rak            = $this->request->getPost('rak');

        // Ambil data buku lama
        $dataLama = $modelBuku->getDataBuku(['id_buku' => $idUpdate])->getRowArray();

        $dataUpdate = [
            'judul_buku'       => ucwords($judulBuku),
            'pengarang'        => ucwords($pengarang),
            'penerbit'         => ucwords($penerbit),
            'tahun'            => $tahun,
            'jumlah_eksemplar' => $jumlahEksemplar,
            'id_kategori'      => $kategoriBuku,
            'keterangan'       => $keterangan,
            'id_rak'           => $rak,
            'updated_at'       => date('Y-m-d H:i:s')
        ];

        // Cek apakah cover buku diupload
        $coverBuku = $this->request->getFile('cover_buku');
        if ($coverBuku->isValid() && !$coverBuku->hasMoved()) {
            if (!$this->validate([
                'cover_buku' => 'max_size[cover_buku, 1024]|ext_in[cover_buku,jpg,jpeg,png]',
            ])) {
                session()->setFlashdata('error', "Format file yang diizinkan : jpg, jpeg, png dengan maksimal ukuran 1 MB");
                return redirect()->to('/admin/edit-buku/' . sha1($idUpdate))->withInput();
            }
            // Hapus file cover lama
            if (file_exists('Assets/CoverBuku/' . $dataLama['cover_buku'])) {
                unlink('Assets/CoverBuku/' . $dataLama['cover_buku']);
            }
            $ext1 = $coverBuku->getClientExtension();
            $namaFile1 = "Cover-Buku-" . date("ymdHis") . "." . $ext1;
            $coverBuku->move('Assets/CoverBuku', $namaFile1);
            $dataUpdate['cover_buku'] = $namaFile1;
        }

        // Cek apakah e-book diupload
        $eBook = $this->request->getFile('e_book');
        if ($eBook->isValid() && !$eBook->hasMoved()) {
            if (!$this->validate([
                'e_book' => 'max_size[e_book, 10240]|ext_in[e_book,pdf]',
            ])) {
                session()->setFlashdata('error', "Format file yang diizinkan : pdf dengan maksimal ukuran 10 MB");
                return redirect()->to('/admin/edit-buku/' . sha1($idUpdate))->withInput();
            }
            // Hapus file e-book lama
            if (file_exists('Assets/E-Book/' . $dataLama['e_book'])) {
                unlink('Assets/E-Book/' . $dataLama['e_book']);
            }
            $ext2 = $eBook->getClientExtension();
            $namaFile2 = "E-Book-" . date("ymdHis") . "." . $ext2;
            $eBook->move('Assets/E-Book', $namaFile2);
            $dataUpdate['e_book'] = $namaFile2;
        }

        $whereUpdate = ['id_buku' => $idUpdate];
        $modelBuku->updateDataBuku($dataUpdate, $whereUpdate);
        session()->remove('idUpdateBuku');
        session()->setFlashdata('success', 'Data Buku Berhasil Diperbaharui!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-data-buku'); ?>";
        </script>
        <?php
    }

    public function hapus_buku()
    {
        $modelBuku = new M_Buku;

        $uri = service('uri');
        $idHapus = $uri->getSegment(3);

        $dataHapus = $modelBuku->getDataBuku(['sha1(id_buku)' => $idHapus])->getRowArray();
        if ($dataHapus) {
            if (file_exists('Assets/CoverBuku/' . $dataHapus['cover_buku'])) {
                unlink('Assets/CoverBuku/' . $dataHapus['cover_buku']); // hapus file yang lama
            }
            if (file_exists('Assets/E-Book/' . $dataHapus['e_book'])) {
                unlink('Assets/E-Book/' . $dataHapus['e_book']); // hapus file yang lama
            }

            $modelBuku->hapusDataBuku(['id_buku' => $dataHapus['id_buku']]);
        }
        session()->setFlashdata('success', 'Data Buku Berhasil Dihapus!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-data-buku'); ?>";
        </script>
        <?php
    }
    // Akhir Modul Buku
}
