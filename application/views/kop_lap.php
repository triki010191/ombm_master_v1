<?php
defined('BASEPATH') or exit('No direct script access allowed');
$id = $this->db->get('tbl_user')->row_array();
?>

<table border="0" width="100%" style="table-layout: fixed;">
  <tr>
    <td width="110" align="center" valign="middle">
      <img src="img/logo_man1.png" alt="logo" width="90">
    </td>
    <td align="center" valign="middle">
      <div style="font-weight:bold; font-size:21px; line-height:1.25; text-align:center;">
        PANITIA PENERIMAAN MURID BARU MADRASAH (PMBM)<br>
        <?php echo $id['nama_lengkap']; ?><br>
        TAHUN PELAJARAN <?php echo $id['th_pelajaran']; ?>
      </div>
      <div style="font-size:13px; line-height:1.4; text-align:center; margin-top:4px;">
        Kantor : <?php echo $id['alamat']; ?>
        <img src="img/telp.jpg" alt="telp." style="margin-bottom:-4px; margin-right:-3px;"> <?php echo $id['telp']; ?>
        <br>
        Website : <?php echo $id['website']; ?> - E-mail : <?php echo $id['email']; ?>
      </div>
    </td>
    <td width="110"></td>
  </tr>
  <tr>
    <td colspan="3" align="center">
      <hr size="0" color="black" style="margin:8px 0 1px;">
      <hr size="2" color="black" style="margin:0;">
    </td>
  </tr>
</table>
<br>