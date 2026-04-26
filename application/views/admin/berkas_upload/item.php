<?php if (!empty($baris->$field)) { ?>
  <div class="btn-group">
    <a href="panel_admin/lihat_berkas/<?php echo $baris->no_pendaftaran; ?>/<?php echo $field; ?>" class="btn btn-default btn-xs" target="_blank">Lihat</a>
    <a href="panel_admin/unduh_berkas/<?php echo $baris->no_pendaftaran; ?>/<?php echo $field; ?>" class="btn btn-info btn-xs">Unduh</a>
  </div>
<?php } else { ?>
  <span class="label label-default">Belum ada</span>
<?php } ?>
