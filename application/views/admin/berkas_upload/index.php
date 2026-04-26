<!-- Main content -->
<div class="content-wrapper">
  <div class="content">
    <?php echo $this->session->flashdata('msg'); ?>
    <div class="row">
      <div class="panel panel-flat">
        <div class="panel-heading">
          <h5 class="panel-title"><b>BERKAS UPLOAD PENDAFTAR</b></h5>
          <hr style="margin:0px;">
          <div class="col-md-3" style="float: right; margin-right: 25px;">
            <div class="input-group">
              <div class="input-group-addon"><i class="icon-calendar22"></i></div>
              <select class="form-control" name="thn" onchange="thn()">
                <?php for ($i = date('Y'); $i >= 2021; $i--) { ?>
                  <option value="<?php echo $i; ?>" <?php if ($v_thn == $i) {
                                                      echo "selected";
                                                    } ?>>Tahun <?php echo $i; ?></option>
                <?php } ?>
              </select>
            </div>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table datatable-basic table-sm table-striped" width="100%">
            <?php
            $upload_fields = array(
              'berkas_foto' => 'Foto Formal',
              'berkas_kk' => 'KK',
              'berkas_akta' => 'Akta',
              'berkas_ktp_ayah_wali' => 'KTP Ayah/Wali',
              'berkas_ktp_ibu_wali' => 'KTP Ibu/Wali',
              'berkas_rapor_semester_1' => 'Rapor Smt 1',
              'berkas_rapor_semester_2' => 'Rapor Smt 2',
              'berkas_rapor_semester_3' => 'Rapor Smt 3',
              'berkas_rapor_semester_4' => 'Rapor Smt 4',
              'berkas_rapor_semester_5' => 'Rapor Smt 5',
              'berkas_lainnya' => 'Berkas Lainnya'
            );
            ?>
            <thead>
              <tr>
                <th width="30px;">No.</th>
                <th>No. Pendaftaran</th>
                <th>Nama Murid</th>
                <?php foreach ($upload_fields as $label) { ?>
                  <th><?php echo $label; ?></th>
                <?php } ?>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($v_siswa->result() as $baris) { ?>
                <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $baris->no_pendaftaran; ?></td>
                  <td><?php echo $baris->nama_lengkap; ?></td>
                  <?php foreach ($upload_fields as $field => $label) { ?>
                    <td><?php echo $this->load->view('admin/berkas_upload/item', array('baris' => $baris, 'field' => $field), true); ?></td>
                  <?php } ?>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <script type="text/javascript">
      function thn() {
        var thn = $('[name="thn"]').val();
        window.location = "panel_admin/berkas_upload/thn/" + thn;
      }

      $('[name="thn"]').select2({
        placeholder: "- Tahun -"
      });
    </script>
  </div>
</div>
