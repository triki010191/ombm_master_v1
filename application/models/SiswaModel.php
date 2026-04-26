<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SiswaModel extends CI_Model {
  public function view(){
    return $this->db->get('tbl_siswa')->result(); // Tampilkan semua data yang ada di tabel siswa
  }

  public function get_export_rows()
  {
    $subquery = $this->db
      ->select('MAX(id_siswa) AS latest_id')
      ->from('tbl_siswa')
      ->group_by('no_pendaftaran')
      ->get_compiled_select();

    $rows = $this->db
      ->select('tbl_siswa.*')
      ->from('tbl_siswa')
      ->join("($subquery) latest", 'latest.latest_id = tbl_siswa.id_siswa', 'inner', false)
      ->order_by('tbl_siswa.id_siswa', 'DESC')
      ->get()
      ->result_array();

    foreach ($rows as &$row) {
      $row = $this->normalize_export_row($row);
    }
    unset($row);

    return $rows;
  }

  private function normalize_export_row(array $row)
  {
    $row['hobi'] = $this->map_value($row['hobi'], array(
      '1' => 'Olah raga',
      '2' => 'Kesenian',
      '3' => 'Membaca',
      '4' => 'Menulis',
      '5' => 'Travelling',
      '6' => 'Lainnya',
    ));
    $row['cita'] = $this->map_value($row['cita'], array(
      '1' => 'PNS',
      '2' => 'TNI/Polri',
      '3' => 'Guru/Dosen',
      '4' => 'Dokter',
      '5' => 'Politikus',
      '6' => 'Wiraswasta',
      '7' => 'Pekerja Seni/lukis/artis/sejenis',
      '8' => 'Lainnya',
    ));
    $row['paud'] = $this->map_value($row['paud'], array(
      '1' => 'Pernah',
      '2' => 'Tidak Pernah',
    ));
    $row['tk'] = $this->map_value($row['tk'], array(
      '1' => 'Pernah',
      '2' => 'Tidak Pernah',
    ));
    $row['jenis_tinggal'] = $this->map_value($row['jenis_tinggal'], array(
      '1' => 'Tinggal dengan orangtua/wali',
      '2' => 'Ikut saudara/kerabat',
      '3' => 'Asrama Madrasah',
      '4' => 'Kontrak/kost',
      '5' => 'Asrama Pesantren',
      '6' => 'Panti Asuhan',
      '7' => 'Rumah singgah',
      '8' => 'Lainnya',
    ));
    $row['jarak'] = $this->map_value($row['jarak'], array(
      '1' => 'Kurang dari 5 km',
      '2' => '5 - 10 km',
      '3' => '11 - 20 km',
      '4' => '21 - 30 km',
      '5' => 'Lebih dari 30 km',
    ));
    $row['trans'] = $this->map_value($row['trans'], array(
      '1' => 'Jalan Kaki',
      '2' => 'Sepeda',
      '3' => 'Sepeda motor',
      '4' => 'Mobil Pribadi',
      '5' => 'Antar jemput sekolah',
      '6' => 'Angkutan umum',
      '7' => 'Perahu/sampan',
      '8' => 'Lainnya',
    ));
    $row['status_ayah'] = $this->map_value($row['status_ayah'], array(
      '1' => 'Masih hidup',
      '2' => 'Sudah meninggal',
      '3' => 'Tidak diketahui',
    ));
    $row['status_ibu'] = $this->map_value($row['status_ibu'], array(
      '1' => 'Masih hidup',
      '2' => 'Sudah meninggal',
      '3' => 'Tidak diketahui',
    ));
    $row['jenjang_sekolah'] = $this->map_value($row['jenjang_sekolah'], array(
      '1' => 'SMP',
      '2' => 'MTs',
      '3' => 'SMP Terbuka',
      '4' => 'SLB-MTs',
      '5' => 'Paket B',
      '6' => 'Salafiyah Wustha',
      '7' => 'SMP Luar Negeri',
      '8' => "Mu'adalah MTs",
      '10' => 'SLB-SMP',
      '21' => 'MI',
      '22' => 'SD',
      '23' => 'SD Terbuka',
      '24' => 'SLB-SD',
      '25' => 'Paket A',
      '26' => 'Salafiyah Ula',
      '27' => "Mu'adalah MI",
      '28' => 'SD Luar Negeri',
      '29' => 'Lainnya',
    ));
    $row['lokasi_sekolah'] = $this->map_value($row['lokasi_sekolah'], array(
      '1' => 'Dalam Kabupaten/Kota',
      '2' => 'Dalam Provinsi',
      '3' => 'Luar Provinsi',
      '4' => 'Luar Negeri',
    ));
    $row['email_export'] = $this->db->field_exists('email', 'tbl_siswa')
      ? (!empty($row['email']) ? $row['email'] : '')
      : (!empty($row['komp_ahli']) ? $row['komp_ahli'] : '');

    return $row;
  }

  private function map_value($value, array $options)
  {
    $key = trim((string) $value);
    if ($key === '') {
      return '';
    }

    return array_key_exists($key, $options) ? $options[$key] : $value;
  }
}