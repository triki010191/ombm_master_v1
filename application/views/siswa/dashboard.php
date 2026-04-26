<?php
$cek    = $user;
$id_user = $cek->id_siswa;
$nama    = $cek->nama_lengkap;
$tgl = date('m-Y');
?>
<?php
defined('BASEPATH') or exit('No direct script access allowed');
$user = $this->db->get('tbl_user')->row_array();
?>
<!-- Main content -->
<div class="content-wrapper">
  <!-- Content area -->
  <div class="content">
    <!-- Dashboard content -->
    <div class="row">
      <!-- Basic datatable -->
      <!-- /basic datatable -->
      <div class="row">
        <div class="col-lg-12">
          <?php if ($cek->status_pendaftaran == 'lulus') { ?>
            <div class="panel panel-success">
              <div class="panel-heading">
                <h3 class="panel-title">
                  <i class="glyphicon glyphicon-send"></i> INFO PENGUMUMAN
                </h3>
              </div>
              <div class="panel-body">
                <h3>
                  <center>
                    Selamat <b><?php echo $nama; ?></b> <span class="label label-success" style="font-size:20px;">Lulus</span> Seleksi Sebagai Calon Murid Baru <b><?php echo $user['nama_lengkap']; ?></b>, Silahkan Cetak Surat Pengumuman Sebagai Bukti Lulus Seleksi.
                    <hr>
                    <a href="panel_siswa/cetak_lulus" class="btn btn-success btn-lg" target="_blank"><i class="icon-printer4"></i> Cetak Bukti Lulus</a>
                  </center>
                </h3>
              </div>
            </div>
          <?php } elseif ($cek->status_pendaftaran == 'tidak lulus') { ?>
            <div class="panel panel-warning">
              <div class="panel-heading">
                <h3 class="panel-title">
                  <i class="glyphicon glyphicon-send"></i> INFO PENGUMUMAN
                </h3>
              </div>
              <div class="panel-body" style="color:red">
                <h3>
                  <center>
                    Mohon Maaf <b><?php echo $nama; ?></b>
                    <span class="label label-danger" style="font-size:20px;">Tidak Lulus</span> <br>
                    Sebagai Calon Murid Baru <b><?php echo $user['nama_lengkap']; ?></b>.
                  </center>
                  <br>
                </h3>
              </div>
            </div>
          <?php } else { ?>
            <div class="panel panel-success">
              <div class="panel-heading">
                <h3 class="panel-title"><b>
                    <i class="glyphicon glyphicon-send"></i> INFO PENGUMUMAN</b>
                </h3>
              </div>
              <div class="panel-body">
                <h3>
                  <left>Belum ada pengumuman dari Panitia PMBM Online <?php echo $user['nama_lengkap']; ?></left>
                </h3>
              </div>
            </div>
          <?php } ?>
          <div class="panel panel-info">
            <div class="panel-heading">
              <h3 class="panel-title"><b><i class="icon-info22"></i> PANDUAN SINGKAT</b></h3>
            </div>
            <div class="panel-body">
              <p style="margin-bottom:10px;">
                Akun pendaftaran Anda sudah aktif. Silakan lengkapi upload berkas dari menu <b>Upload Berkas</b> setelah login.
              </p>
              <p style="margin-bottom:10px;">
                Upload dokumen bisa dilakukan <b>bertahap</b>. Anda tidak perlu mengunggah semua file sekaligus dalam satu waktu.
              </p>
              <p style="margin-bottom:0;">
                Setiap selesai memilih file, tekan tombol <b>Simpan Berkas</b> agar dokumen yang sudah dipilih langsung tersimpan ke sistem.
              </p>
            </div>
          </div>
          <!-- Quick stats boxes -->
          <div class="row">
            <div class="col-lg-4">
              <!-- Current server load -->
              <center>
                <a href="panel_siswa/biodata">
                  <div class="panel bg-green">
                    <div class="panel-body">
                      <div class="heading-elements">
                        <span class="heading-text"></span>
                      </div>
                      <h1 class="no-margin">
                        <i class="icon-file-check2" style="font-size:100px;"></i>
                      </h1>
                      <br><b>BIODATA</b>
                    </div>
                  </div>
                </a>
              </center>
              <!-- /current server load -->
            </div>

            <div class="col-lg-4">
              <center>
                <a href="panel_siswa/upload_berkas">
                  <div class="panel bg-blue-400">
                    <div class="panel-body">
                      <div class="heading-elements">
                        <span class="heading-text"></span>
                      </div>
                      <h1 class="no-margin">
                        <i class="icon-upload" style="font-size:100px;"></i>
                      </h1>
                      <br><b>UPLOAD BERKAS</b>
                    </div>
                  </div>
                </a>
              </center>
            </div>

            <div class="col-lg-4">
              <!-- Current server load -->
              <center>
                <a href="panel_siswa/cetak" target="_blank">
                  <div class="panel bg-teal-400">
                    <div class="panel-body">
                      <div class="heading-elements">
                        <span class="heading-text"></span>
                      </div>
                      <h1 class="no-margin">
                        <i class="icon-printer2" style="font-size:100px;"></i>
                      </h1>
                      <br><b>PRINT PENDAFTARAN</b>
                    </div>
                  </div>
                </a>
              </center>
              <!-- /current server load -->
            </div>

            <!-- <div class="col-lg-3">
              <center>
                <a href="panel_siswa/rekap_nilai" target="_blank">
                  <div class="panel bg-blue-400">
                    <div class="panel-body">
                      <div class="heading-elements">
                        <span class="heading-text"></span>
                      </div>
                      <h1 class="no-margin">
                        <i class="icon-printer4" style="font-size:100px;"></i>
                      </h1>
                      <br><b>PRINT NILAI RAPOT</b>
                    </div>
                  </div>
                </a>
              </center>
            </div> -->

          </div>
          <!-- /quick stats boxes -->

          <div class="panel panel-flat">
            <div class="panel-heading">
              <h5 class="panel-title"><b>BERKAS PENDAFTARAN SAYA</b></h5>
              <div class="heading-elements">
                <a href="panel_siswa/upload_berkas" class="btn btn-success btn-xs"><i class="icon-upload"></i> Upload / Update Berkas</a>
              </div>
            </div>
            <div class="panel-body">
              <div class="alert alert-info" style="margin-bottom:0;">
                Tabel berikut menampilkan status dokumen yang sudah tersimpan. Jika masih ada yang kosong, Anda bisa melengkapinya kapan saja melalui menu <b>Upload Berkas</b>.
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th width="40%">Jenis Berkas</th>
                    <th width="20%">Status</th>
                    <th width="40%">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $berkas_list = array(
                    'berkas_foto' => 'Foto Formal Background Merah',
                    'berkas_kk' => 'Kartu Keluarga (KK)',
                    'berkas_akta' => 'Akta Kelahiran',
                    'berkas_ktp_ayah_wali' => 'KTP Ayah / Wali',
                    'berkas_ktp_ibu_wali' => 'KTP Ibu / Wali',
                    'berkas_rapor_semester_1' => 'Nilai Rapor Semester 1',
                    'berkas_rapor_semester_2' => 'Nilai Rapor Semester 2',
                    'berkas_rapor_semester_3' => 'Nilai Rapor Semester 3',
                    'berkas_rapor_semester_4' => 'Nilai Rapor Semester 4',
                    'berkas_rapor_semester_5' => 'Nilai Rapor Semester 5',
                    'berkas_lainnya' => 'Berkas Lainnya (PKH/PIP/SKM)'
                  );
                  foreach ($berkas_list as $field => $label) { ?>
                    <tr>
                      <td><?php echo $label; ?></td>
                      <td>
                        <?php if (!empty($cek->$field)) { ?>
                          <span class="label label-success">Sudah Upload</span>
                        <?php } else { ?>
                          <span class="label label-default">Belum Ada</span>
                        <?php } ?>
                      </td>
                      <td>
                        <?php if (!empty($cek->$field)) { ?>
                          <div class="btn-group">
                            <a href="panel_siswa/lihat_berkas/<?php echo $field; ?>" class="btn btn-default btn-xs" target="_blank">Lihat</a>
                            <a href="panel_siswa/unduh_berkas/<?php echo $field; ?>" class="btn btn-info btn-xs">Unduh</a>
                          </div>
                        <?php } else { ?>
                          <a href="panel_siswa/upload_berkas" class="btn btn-success btn-xs">Upload Sekarang</a>
                        <?php } ?>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /dashboard content -->