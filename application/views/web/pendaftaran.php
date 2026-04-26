<?php
defined('BASEPATH') or exit('No direct script access allowed');
$user = $this->db->get('tbl_user')->row_array();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
  <meta name="description" content="admin-themes-lab">
  <meta name="author" content="themes-lab">
  <base href="<?php echo base_url(); ?>" />
  <link rel="shortcut icon" href="assets/images/favicon.png" type="image/png">
  <title>PMBM Online | <?php echo $user['nama_lengkap']; ?></title>
  <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
  <link href="assets/kitkat/assets/css/style.css" rel="stylesheet">
  <link href="assets/kitkat/assets/css/theme.css" rel="stylesheet">
  <link href="assets/kitkat/assets/css/ui.css" rel="stylesheet">
  <link href="assets/kitkat/assets/css/custom.css" rel="stylesheet">
  <link href="assets/kitkat/assets/plugins/font-awesome-animation/font-awesome-animation.min.css" rel="stylesheet">
  <link href="assets/kitkat/assets/input/css/fileinput.css" media="all" rel="stylesheet" type="text/css" />

  <!-- BEGIN PAGE STYLE -->
  <link href="assets/kitkat/assets/plugins/step-form-wizard/css/step-form-wizard.min.css" rel="stylesheet">
  <!-- END PAGE STYLE -->
  <script src="assets/kitkat/assets/plugins/modernizr/modernizr-2.6.2-respond-1.1.0.min.js"></script>
</head>
<!-- LAYOUT: Apply "submenu-hover" class to body element to have sidebar submenu show on mouse hover -->
<!-- LAYOUT: Apply "sidebar-collapsed" class to body element to have collapsed sidebar -->
<!-- LAYOUT: Apply "sidebar-top" class to body element to have sidebar on top of the page -->
<!-- LAYOUT: Apply "sidebar-hover" class to body element to show sidebar only when your mouse is on left / right corner -->
<!-- LAYOUT: Apply "submenu-hover" class to body element to show sidebar submenu on mouse hover -->
<!-- LAYOUT: Apply "fixed-sidebar" class to body to have fixed sidebar -->
<!-- LAYOUT: Apply "fixed-topbar" class to body to have fixed topbar -->
<!-- LAYOUT: Apply "rtl" class to body to put the sidebar on the right side -->
<!-- LAYOUT: Apply "boxed" class to body to have your page with 1200px max width -->

<!-- THEME STYLE: Apply "theme-sdtl" for Sidebar Dark / Topbar Light -->
<!-- THEME STYLE: Apply  "theme sdtd" for Sidebar Dark / Topbar Dark -->
<!-- THEME STYLE: Apply "theme sltd" for Sidebar Light / Topbar Dark -->
<!-- THEME STYLE: Apply "theme sltl" for Sidebar Light / Topbar Light -->

<!-- THEME COLOR: Apply "color-default" for dark color: #2B2E33 -->
<!-- THEME COLOR: Apply "color-primary" for primary color: #319DB5 -->
<!-- THEME COLOR: Apply "color-red" for red color: #C9625F -->
<!-- THEME COLOR: Apply "color-green" for green color: #18A689 -->
<!-- THEME COLOR: Apply "color-orange" for orange color: #B66D39 -->
<!-- THEME COLOR: Apply "color-purple" for purple color: #6E62B5 -->
<!-- THEME COLOR: Apply "color-blue" for blue color: #4A89DC -->
<!-- BEGIN BODY -->
<style>
  #pesan_komentar,
  .pesan-komentar-upload {
    font-weight: normal;
    color: #222;
    font-size: 11px;
    margin-bottom: 5px;
  }

  .wizard-card-wrap,
  .wizard-consent {
    float: none;
    margin: 0 auto;
    max-width: 820px;
  }

  .wizard-card-wrap .panel {
    margin-left: auto;
    margin-right: auto;
  }

  .wizard-card-wrap img {
    display: block;
    width: 100%;
    height: auto;
  }

  .draft-status {
    margin-top: 12px;
    font-size: 12px;
    color: #4f5b67;
    text-align: center;
  }

  .submit-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    background: rgba(0, 0, 0, 0.45);
    padding: 20px;
  }

  .submit-overlay__box {
    width: 100%;
    max-width: 420px;
    padding: 24px 20px;
    border-radius: 10px;
    background: #fff;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  }

  .confirmation-choice {
    border: 2px solid #b7d9b7;
    border-radius: 8px;
    background: #eef9ea;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
  }

  .confirmation-choice label,
  .agreement-choice label {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    margin: 0;
    padding: 14px 16px;
    color: #1f2d1f;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
  }

  .confirmation-choice input[type="radio"],
  .agreement-choice input[type="checkbox"] {
    width: 22px;
    height: 22px;
    margin: 0;
    accent-color: #1f8f3a;
    flex-shrink: 0;
  }

  .agreement-choice {
    border: 2px solid #b7d9b7;
    border-radius: 8px;
    background: #eef9ea;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
  }

  .agreement-choice.is-selected,
  .confirmation-choice.is-selected {
    border-color: #1f8f3a;
    background: #dff3de;
    box-shadow: 0 0 0 3px rgba(31, 143, 58, 0.15);
  }

  @media (max-width: 767px) {
    .confirmation-choice label,
    .agreement-choice label {
      font-size: 16px;
      line-height: 1.5;
      padding: 12px 14px;
    }

    .confirmation-choice input[type="radio"],
    .agreement-choice input[type="checkbox"] {
      width: 20px;
      height: 20px;
    }
  }
</style>

<body class="fixed-topbar sidebar-hover theme-sltl color-green">
  <section>
    <div class="main-content">
      <!-- BEGIN TOPBAR -->
      <div class="topbar" style="background-color: #275555ff; color: #fff;">
        <div class="header-left">
          <div class="col-sm-12">
            <div style="margin-top:-8px;">
              <h2>
                <strong class="text-primary">
                  <a href=""><span style="margin-left:40px;color:#fff;">PMBM Online</span></a>
                </strong>
              </h2>
            </div>
          </div>
        </div>
      </div>
      <div>
        <!-- END TOPBAR -->
        <!-- BEGIN PAGE CONTENT -->
        <div class="page-content page-wizard">
          <div class="header" style="margin-top:-20px; text-align: center;">
            <img src="img/logo.png" style="margin-bottom:10px;" width="100"><br>
            <h2 align="center">FORM PENDAFTARAN PMBM ONLINE <strong> <br><?php echo $user['nama_lengkap']; ?></strong></h2>
            <hr style="margin-top:20px;">
          </div>
          <?php echo $this->session->flashdata('msg'); ?>
          <div class="row" style="margin-top:-30px;">
            <div class="col-lg-12">
              <div class="tabs tabs-linetriangle">
                <div class="tab-content">
                  <div class="tab-pane active" id="style">
                    <div class="wizard-div current wizard-sea" id="register">
                      <form role="form" class="wizard wizard-validation" data-style="sky" role="form" action="" method="post">
                        <fieldset>
                          <legend>Ketentuan</legend>
                          <div class="row">
                          <div class="col-md-12 wizard-card-wrap">
                            <?php $this->load->view('web/step/1'); ?>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-12 wizard-consent">
                              <span class="text-primary" style="font-size:18px;color:#222;"><strong>Apakah Anda setuju dengan ketentuan PMBM Online diatas?</strong></span>
                              <div class="form-group" style="padding-bottom:30px;">
                                <div class="agreement-choice" id="agreement-choice">
                                  <label>
                                    <input type="checkbox" value="cek" name="cek" data-parsley-group="block0" data-parsley-errors-container='div[id="condition-ck"]' required>
                                    <b>Ya, saya menyetujui ketentuan PMBM</b>
                                  </label>
                                  <div id="condition-ck" style=" background:#FFBABA; color: #D8000C; width:auto; padding-left:10px; font-size: 10px;"></div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </fieldset>

                        <fieldset>
                          <legend>Data Murid</legend>
                          <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                              <?php $this->load->view('web/step/2'); ?>
                            </div>
                          </div>
                          <div class="col-lg-12"></div>
                        </fieldset>

                        <fieldset>
                          <legend>Data Alamat</legend>
                          <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                              <?php $this->load->view('web/step/3'); ?>
                            </div>
                          </div>
                          <div class="col-lg-12"></div>
                        </fieldset>

                        <fieldset>
                          <legend>Data Orang Tua</legend>
                          <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                              <?php $this->load->view('web/step/4'); ?>
                            </div>
                          </div>
                        </fieldset>

                        <fieldset>
                          <legend>Data Sekolah</legend>
                          <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                              <?php $this->load->view('web/step/5'); ?>
                            </div>
                          </div>
                        </fieldset>

                        <fieldset>
                          <legend>Konfirmasi</legend>
                          <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                              <div class="panel">
                                <div class="panel-heading" style="background: #275555ff; color: honeydew;">
                                  <h2 align="center" style="margin-top: 10px;">KONFIRMASI<br><b>DATA CALON MURID</b> </h2>
                                </div>
                                <div class="panel-body">
                                  <span style="font-size:15px">
                                    <p style="text-align:center; width:100%; margin:0 auto 20px auto;">Proses pendaftaran PMBM Online <?php echo $user['nama_lengkap']; ?> hampir selesai. <br>Silakan periksa kembali data-data yang sudah anda masukkan.</p><br>
                                    <div class="alert alert-success" style="margin-bottom:20px;">
                                      Setelah pendaftaran berhasil, silakan ikuti syarat dan ketentuan berikut untuk bergabung ke grup WhatsApp sekolah.
                                    </div>
                                    <div class="alert alert-info" style="margin-bottom:20px;">
                                      Upload berkas tidak dilakukan di form ini lagi. Setelah akun berhasil dibuat, Anda dapat langsung login dan mengunggah berkas dari akun murid secara bertahap.
                                    </div>
                                    <div style="text-align:center; margin-bottom:25px;">
                                      <img src="img/banner_konfirmasi.png" alt="Banner Konfirmasi PMBM" style="max-width:100%; height:auto; border-radius:10px; box-shadow:0 8px 20px rgba(0,0,0,0.12);">
                                    </div>
                                    <div class="col-md-12">
                                      <span class="text-primary" style="font-size:18px;"><strong>Apakah data calon murid sudah sesuai?</strong></span>
                                      <div class="form-group">
                                        <div class="radio confirmation-choice" id="confirmation-choice">
                                          <label>
                                            <input type="radio" value="cekx" name="cekx" data-parsley-group="blockx" data-radio="iradio_square-blue" data-parsley-errors-container='div[id="condition-cx"]' required>
                                            <b>Ya, data sudah sesuai!</b>
                                          </label>
                                          <div class="faa-flash animated" id="condition-cx" style=" background:#FFBABA; color: #D8000C; width:auto; padding-left:10px; font-size: 10px;"></div>
                                        </div>
                                      </div>
                                  </span>
                                </div>
                              </div>
                        </fieldset>
                        <div class="draft-status" id="draft-status">Draft akan tersimpan otomatis di browser ini.</div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>

            </div>
            <div class="footer">
              <div class="copyright">
                <p class="pull-left sm-pull-reset">
                  <span>Copyright &copy; <a href="#" target="_blank"><?php echo $user['nama_lengkap']; ?></a> <?php echo date('Y'); ?></span>
                </p>
                <p class="pull-right sm-pull-reset">
                  <span><a href="" class="m-r-10"><i class="fa fa-home"></i> Beranda </a> | <a href="#" class="m-l-10 m-r-10" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-legal"></i> Ketentuan & Syarat PMBM</a></span>
                </p>
              </div>
            </div>
          </div>
          <!-- END PAGE CONTENT -->
        </div>
        <!-- END MAIN CONTENT -->
        <!-- BEGIN BUILDER -->
        <!-- END BUILDER -->
  </section>
  <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="margin-top:5px;">
      <div class="modal-content">
        <div class="modal-body">
          <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
          <?php $this->load->view('web/step/1'); ?>
        </div>
      </div>
    </div>
  </div>

  <a href="#" class="scrollup"><i class="fa fa-angle-up"></i></a>
  <div class="submit-overlay" id="submit-overlay">
    <div class="submit-overlay__box">
      <h4 style="margin-top:0;">Sedang mengirim pendaftaran</h4>
      <p style="margin-bottom:0;">Mohon tunggu, jangan tutup atau refresh halaman sampai proses selesai.</p>
    </div>
  </div>
  <script src="assets/kitkat/assets/plugins/jquery/jquery-1.11.1.min.js"></script>
  <script src="assets/kitkat/assets/plugins/jquery/jquery-migrate-1.2.1.min.js"></script>
  <script src="assets/kitkat/assets/plugins/jquery-ui/jquery-ui-1.11.2.min.js"></script>
  <script src="assets/kitkat/assets/plugins/gsap/main-gsap.min.js"></script>
  <script src="assets/kitkat/assets/plugins/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/kitkat/assets/plugins/jquery-cookies/jquery.cookies.min.js"></script> <!-- Jquery Cookies, for theme -->
  <script src="assets/kitkat/assets/plugins/jquery-block-ui/jquery.blockUI.min.js"></script> <!-- simulate synchronous behavior when using AJAX -->
  <script src="assets/kitkat/assets/plugins/translate/jqueryTranslator.min.js"></script> <!-- Translate Plugin with JSON data -->
  <script src="assets/kitkat/assets/plugins/bootbox/bootbox.min.js"></script> <!-- Modal with Validation -->
  <script src="assets/kitkat/assets/plugins/mcustom-scrollbar/jquery.mCustomScrollbar.concat.min.js"></script> <!-- Custom Scrollbar sidebar -->
  <script src="assets/kitkat/assets/plugins/bootstrap-dropdown/bootstrap-hover-dropdown.min.js"></script> <!-- Show Dropdown on Mouseover -->
  <script src="assets/kitkat/assets/plugins/charts-sparkline/sparkline.min.js"></script> <!-- Charts Sparkline -->
  <script src="assets/kitkat/assets/plugins/retina/retina.min.js"></script> <!-- Retina Display -->
  <script src="assets/kitkat/assets/plugins/select2/select2.min.js"></script> <!-- Select Inputs -->
  <script src="assets/kitkat/assets/plugins/icheck/icheck.min.js"></script> <!-- Checkbox & Radio Inputs -->
  <script src="assets/kitkat/assets/plugins/backstretch/backstretch.min.js"></script> <!-- Background Image -->
  <script src="assets/kitkat/assets/plugins/bootstrap-progressbar/bootstrap-progressbar.min.js"></script> <!-- Animated Progress Bar -->
  <script src="assets/kitkat/assets/plugins/charts-chartjs/Chart.min.js"></script>
  <script src="assets/kitkat/assets/plugins/timepicker/jquery-ui-timepicker-addon.min.js"></script>
  <script src="assets/kitkat/assets/plugins/multidatepicker/multidatespicker.min.js"></script>
  <script src="assets/kitkat/assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
  <script src="assets/kitkat/assets/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js"></script>
  <!-- <script src="assets/kitkat/assets/js/builder.js"></script> Theme Builder -->
  <script src="assets/kitkat/assets/js/sidebar_hover.js"></script> <!-- Sidebar on Hover -->
  <script src="assets/kitkat/assets/js/application.js"></script> <!-- Main Application Script -->
  <script src="assets/kitkat/assets/js/plugins.js"></script> <!-- Main Plugin Initialization Script -->
  <script src="assets/kitkat/assets/js/widgets/notes.js"></script> <!-- Notes Widget -->
  <script src="assets/kitkat/assets/js/quickview.js"></script> <!-- Chat Script -->
  <script src="assets/kitkat/assets/js/pages/search.js"></script> <!-- Search Script -->
  <script src="assets/kitkat/js/cust.js"></script> <!-- Search Script -->
  <!-- BEGIN PAGE SCRIPTS -->
  <script src="assets/kitkat/assets/plugins/step-form-wizard/plugins/parsley/parsley.min.js"></script> <!-- OPTIONAL, IF YOU NEED VALIDATION -->
  <script src="assets/kitkat/assets/plugins/step-form-wizard/js/step-form-wizard.js"></script> <!-- Step Form Validation -->
  <script src="assets/kitkat/assets/js/pages/form_wizard.js"></script>
  <script src="assets/kitkat/assets/input/js/fileinput.js" type="text/javascript"></script>

  <script type="text/javascript">
    function hanyaAngka(evt) {
      var charCode = (evt.which) ? evt.which : event.keyCode
      if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
      return true;
    }

    $(function() {
      var $form = $('.wizard-validation').first();
      var $draftStatus = $('#draft-status');
      var $submitOverlay = $('#submit-overlay');
      var draftKey = 'pmbm_pendaftaran_draft_v1';
      var metaKey = 'pmbm_pendaftaran_draft_meta_v1';
      var stepKey = 'pmbm_pendaftaran_active_step_v1';
      var isSubmitting = false;
      var hasDraftChanges = false;

      if (!$form.length || typeof window.localStorage === 'undefined') {
        return;
      }

      function updateDraftStatus(message) {
        if ($draftStatus.length) {
          $draftStatus.text(message);
        }
      }

      function canPersistField(element) {
        var type = (element.type || '').toLowerCase();
        return element.name && type !== 'file' && type !== 'submit' && type !== 'button' && type !== 'image';
      }

      function collectDraft() {
        var draft = {};

        $form.find('input, select, textarea').each(function() {
          if (!canPersistField(this)) {
            return;
          }

          var $field = $(this);
          var name = this.name;
          var type = (this.type || '').toLowerCase();

          if (type === 'radio') {
            if (this.checked) {
              draft[name] = $field.val();
            }
            return;
          }

          if (type === 'checkbox') {
            draft[name] = this.checked ? $field.val() : '';
            return;
          }

          draft[name] = $field.val();
        });

        return draft;
      }

      function saveDraft() {
        try {
          window.localStorage.setItem(draftKey, JSON.stringify(collectDraft()));
          window.localStorage.setItem(metaKey, JSON.stringify({
            saved_at: new Date().toISOString()
          }));
          hasDraftChanges = true;
          updateDraftStatus('Draft tersimpan otomatis. Aman jika koneksi terputus sesaat.');
        } catch (err) {
          updateDraftStatus('Browser tidak dapat menyimpan draft otomatis.');
        }
      }

      function restoreDraft() {
        var rawDraft = window.localStorage.getItem(draftKey);
        if (!rawDraft) {
          return;
        }

        try {
          var draft = JSON.parse(rawDraft);
          $.each(draft, function(name, value) {
            var $fields = $form.find('[name="' + name + '"]');
            if (!$fields.length) {
              return;
            }

            var type = (($fields.first().attr('type')) || '').toLowerCase();
            if (type === 'radio') {
              $fields.prop('checked', false);
              $fields.filter('[value="' + value + '"]').prop('checked', true).trigger('change');
              return;
            }

            if (type === 'checkbox') {
              $fields.prop('checked', value !== '').trigger('change');
              return;
            }

            $fields.val(value).trigger('change');
          });

          var rawMeta = window.localStorage.getItem(metaKey);
          if (rawMeta) {
            var meta = JSON.parse(rawMeta);
            if (meta.saved_at) {
              updateDraftStatus('Draft terakhir dipulihkan dari browser. Tersimpan: ' + meta.saved_at.replace('T', ' ').replace('Z', ''));
              return;
            }
          }

          updateDraftStatus('Draft terakhir dipulihkan dari browser ini.');
        } catch (err) {
          updateDraftStatus('Draft lama tidak bisa dipulihkan. Silakan isi ulang bagian yang kosong.');
        }
      }

      function keepSessionAlive() {
        $.ajax({
          url: '<?php echo site_url('web/keepalive'); ?>',
          type: 'GET',
          cache: false
        });
      }

      function updateConfirmationState() {
        var $choice = $('#confirmation-choice');
        if (!$choice.length) {
          return;
        }

        var isChecked = $choice.find('input[name="cekx"]').is(':checked');
        $choice.toggleClass('is-selected', isChecked);
      }

      function updateAgreementState() {
        var $choice = $('#agreement-choice');
        if (!$choice.length) {
          return;
        }

        var isChecked = $choice.find('input[name="cek"]').is(':checked');
        $choice.toggleClass('is-selected', isChecked);
      }

      function saveActiveStep(stepIndex) {
        try {
          window.localStorage.setItem(stepKey, String(stepIndex));
        } catch (err) {}
      }

      function restoreActiveStep() {
        var rawStep = window.localStorage.getItem(stepKey);
        var stepIndex = parseInt(rawStep, 10);

        if (isNaN(stepIndex) || stepIndex <= 0) {
          return;
        }

        window.setTimeout(function() {
          var $wizard = $form.closest('.sf-wizard');
          var $targetStep = $wizard.find('.sf-nav-step-' + stepIndex);
          if ($targetStep.length) {
            $targetStep.trigger('click');
          }
        }, 700);
      }

      setTimeout(restoreDraft, 400);
      restoreActiveStep();
      window.setInterval(keepSessionAlive, 240000);
      updateAgreementState();
      updateConfirmationState();

      $form.on('input change', 'input, select, textarea', function() {
        if (!canPersistField(this)) {
          return;
        }
        saveDraft();
      });

      $form.on('change', 'input[name="cekx"]', function() {
        updateConfirmationState();
      });

      $form.on('change', 'input[name="cek"]', function() {
        updateAgreementState();
      });

      $form.on('sf-step-after', function(e, from, to) {
        saveActiveStep(to);
      });

      $form.on('submit', function() {
        isSubmitting = true;
        saveActiveStep(5);
        $submitOverlay.css('display', 'flex');
        $form.find('.finish-btn, button[type="submit"]').prop('disabled', true);
        saveDraft();
        updateDraftStatus('Draft tersimpan. Sistem sedang mengirim pendaftaran...');
      });

      $(window).on('beforeunload', function() {
        if (isSubmitting || !hasDraftChanges) {
          return;
        }

        return 'Data pendaftaran belum selesai dikirim. Perubahan terakhir sudah disimpan otomatis di browser ini.';
      });
    });
  </script>
  <!-- END PAGE SCRIPTS -->
</body>

</html>