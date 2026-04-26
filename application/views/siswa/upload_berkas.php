<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<style>
  .upload-help-text {
    color: #333;
    font-size: 12px;
    margin-top: 6px;
  }
</style>

<div class="content-wrapper">
  <div class="content">
    <div class="row">
      <div class="col-lg-12">
        <?php echo $this->session->flashdata('msg'); ?>

        <div class="panel panel-flat">
          <div class="panel-heading">
            <h5 class="panel-title"><b>UPLOAD BERKAS PENDAFTARAN</b></h5>
          </div>
          <div class="panel-body">
            <div class="alert alert-info">
              Pendaftaran akun sudah selesai. Upload berkas dilakukan dari akun murid agar proses lebih ringan, stabil, dan tidak mengganggu proses daftar awal.
            </div>
            <div class="alert alert-warning">
              Anda bisa upload bertahap dan menekan tombol simpan kapan saja. Tidak perlu menunggu semua dokumen lengkap dalam satu waktu. Ukuran maksimal tiap file adalah <b><?php echo html_escape($max_upload_size_text); ?></b>.
            </div>

            <form action="" method="post" enctype="multipart/form-data">
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th width="28%">Jenis Berkas</th>
                      <th width="22%">Status Saat Ini</th>
                      <th width="30%">Upload File Baru</th>
                      <th width="20%">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($upload_fields as $field => $meta) { ?>
                      <tr>
                        <td>
                          <strong><?php echo html_escape($meta['label']); ?></strong>
                          <?php if (!empty($meta['required'])) { ?>
                            <span class="text-danger">*</span>
                          <?php } ?>
                          <div class="upload-help-text">
                            Format JPG, JPEG, atau PNG. Maksimal <?php echo html_escape($max_upload_size_text); ?>.
                          </div>
                        </td>
                        <td>
                          <?php if (!empty($user->$field)) { ?>
                            <span class="label label-success">Sudah Upload</span>
                          <?php } else { ?>
                            <span class="label label-default">Belum Upload</span>
                          <?php } ?>
                        </td>
                        <td>
                          <input type="file" name="<?php echo $field; ?>" class="form-control" accept=".jpg,.jpeg,.png">
                        </td>
                        <td>
                          <?php if (!empty($user->$field)) { ?>
                            <div class="btn-group">
                              <a href="panel_siswa/lihat_berkas/<?php echo $field; ?>" class="btn btn-default btn-xs" target="_blank">Lihat</a>
                              <a href="panel_siswa/unduh_berkas/<?php echo $field; ?>" class="btn btn-info btn-xs">Unduh</a>
                            </div>
                          <?php } else { ?>
                            <span class="text-muted">Belum tersedia</span>
                          <?php } ?>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>

              <div class="text-right" style="margin-top:20px;">
                <button type="submit" name="btnsimpanberkas" class="btn btn-success">
                  <i class="icon-floppy-disk"></i> Simpan Berkas
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
