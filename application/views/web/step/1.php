<?php
defined('BASEPATH') or exit('No direct script access allowed');
$user = $this->db->get('tbl_user')->row_array();
?>
<div class="panel" style="background-image: url(img/bg.png);">
  <div class="panel-heading" style="background: #275555ff; color: honeydew;">
    <h2 align="center" style="margin-top: 10px;">KETENTUAN PMBM Online</br><b><?php echo $user['nama_lengkap']; ?></b>
      <br>TAHUN PELAJARAN <?php echo date('Y'); ?>-<?php echo date('Y') + 1; ?>
    </h2>
    <!-- <hr> -->
  </div>
  <!-- <div class="panel-body"> -->
  <img src="img/syaratan.png" width="100%">
  <!-- <ol style="color:#275555ff; line-height: 10px;">
      <li style="line-height: 15px;">Setiap calon peserta didik wajib mengisi form pendaftaran dengan lengkap. </li>
      <li style="line-height: 15px;">Data-data yang diisikan pada form PMBM Online harus sesuai dengan data asli dan benar adanya.</li>
      <li style="line-height: 15px;">Calon murid yang sudah mendaftarkan secara online akan mendapatkan Nomor Pendaftaran yang harus dicetak dan dilampirkan dalam persyaratan yang diminta oleh Panitia PMBM Online <?php echo $user['nama_lengkap']; ?>. </li>
      <li style="line-height: 15px;">Calon murid yang sudah mendaftarkan diri melalui PMBM Online <?php echo $user['nama_lengkap']; ?> akan mendapatkan nomor pendaftaran dan password yang nantinya akan digunakan untuk akses informasi yang berkaitan dengan PMBM Online <?php echo $user['nama_lengkap']; ?>.</li>
      <li style="line-height: 15px;">Calon murid yang sudah mendaftarakan diri melalui PMBM Online <?php echo $user['nama_lengkap']; ?> wajib menyerahkan dokumen persyaratan yang sudah ditentukan oleh Panitia PMBM Online.</li>
      <li style="line-height: 15px;">Setiap calon peserta didik yang mendaftar wajib melaksanakan daftar ulang yang diadakan dan di tentukan waktu nya oleh panitia PMBM <?php echo $user['nama_lengkap']; ?>.</li>
      <li style="line-height: 15px;">Data yang sudah diberikan oleh Panitia PMBM Online <?php echo $user['nama_lengkap']; ?> hanya digunakan untuk keperluan penerimaan murid baru. <strong class="text-success">Data yang dikirimkan akan dijaga kerahasiaannya dan tidak akan dipublikasikan oleh Panitia PMBM Online</strong>.</li>
    </ol> -->
  <!-- </div> -->
</div>