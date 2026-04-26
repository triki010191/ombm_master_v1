<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {
  
  public function __construct(){
    parent::__construct();
    
    $this->load->model('SiswaModel');
  }
  
  public function index(){
    $sess = $this->session->userdata('id_admin');
    if ($sess == NULL) {
      redirect('panel_admin/log_in');
    }

    $data['siswa'] = $this->SiswaModel->view();
    $data = array('user'    => $this->admin->base('bio', $sess));
    $data['judul_web'] = "Export";
    $this->load->view('admin/header', $data);
    $this->load->view('admin/view', $data);
    $this->load->view('admin/footer');
    
  }
  
  public function export(){
    $sess = $this->session->userdata('id_admin');
    if ($sess == NULL) {
      redirect('panel_admin/log_in');
    }

    // Load plugin PHPExcel nya
    include APPPATH.'third_party/PHPExcel/PHPExcel.php';

    $tempDir = APPPATH . 'cache/phpexcel';
    if (!is_dir($tempDir)) {
      @mkdir($tempDir, 0777, true);
    }

    PHPExcel_Shared_File::setUseUploadTempDirectory(false);
    PHPExcel_Settings::setZipClass(PHPExcel_Settings::ZIPARCHIVE);

    $excel = new PHPExcel();

    $excel->getProperties()->setCreator('My Notes Code')
                 ->setLastModifiedBy('My Notes Code')
                 ->setTitle("Data Murid")
                 ->setSubject("Murid")
                 ->setDescription("Laporan Semua Data Murid")
                 ->setKeywords("Data Murid");

    $style_col = array(
      'font' => array('bold' => true),
      'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER
      ),
      'borders' => array(
        'top' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
        'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
        'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
        'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN)
      )
    );

    $style_row = array(
      'alignment' => array(
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER
      ),
      'borders' => array(
        'top' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
        'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
        'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
        'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN)
      )
    );

    $columns = array(
      array('header' => 'NO', 'field' => '__rownum', 'width' => 6),
      array('header' => 'NO. PENDAFTARAN', 'field' => 'no_pendaftaran', 'width' => 22, 'type' => 'string'),
      array('header' => 'NISN', 'field' => 'nisn', 'width' => 18, 'type' => 'string'),
      array('header' => 'NIK', 'field' => 'nik', 'width' => 24, 'type' => 'string'),
      array('header' => 'NAMA', 'field' => 'nama_lengkap', 'width' => 30),
      array('header' => 'JENIS KELAMIN', 'field' => 'jk', 'width' => 18),
      array('header' => 'TEMPAT LAHIR', 'field' => 'tempat_lahir', 'width' => 20),
      array('header' => 'TANGGAL LAHIR', 'field' => 'tgl_lahir', 'width' => 18),
      array('header' => 'AGAMA', 'field' => 'agama', 'width' => 16),
      array('header' => 'STATUS DALAM KELUARGA', 'field' => 'status_keluarga', 'width' => 24),
      array('header' => 'ANAK KE', 'field' => 'anak_ke', 'width' => 12),
      array('header' => 'JML SAUDARA', 'field' => 'jml_saudara', 'width' => 14),
      array('header' => 'HOBI', 'field' => 'hobi', 'width' => 20),
      array('header' => 'CITA-CITA', 'field' => 'cita', 'width' => 24),
      array('header' => 'PAUD', 'field' => 'paud', 'width' => 16),
      array('header' => 'TK', 'field' => 'tk', 'width' => 16),
      array('header' => 'NO HP', 'field' => 'no_hp_siswa', 'width' => 18, 'type' => 'string'),
      array('header' => 'JENIS TEMPAT TINGGAL', 'field' => 'jenis_tinggal', 'width' => 28),
      array('header' => 'ALAMAT', 'field' => 'alamat_siswa', 'width' => 32),
      array('header' => 'DESA', 'field' => 'desa', 'width' => 20),
      array('header' => 'KECAMATAN', 'field' => 'kec', 'width' => 20),
      array('header' => 'KABUPATEN', 'field' => 'kab', 'width' => 20),
      array('header' => 'PROVINSI', 'field' => 'prov', 'width' => 20),
      array('header' => 'KODE POS', 'field' => 'kode_pos', 'width' => 14, 'type' => 'string'),
      array('header' => 'JARAK KE SEKOLAH', 'field' => 'jarak', 'width' => 22),
      array('header' => 'TRANSPORTASI', 'field' => 'trans', 'width' => 24),
      array('header' => 'NO. KK', 'field' => 'no_kk', 'width' => 22, 'type' => 'string'),
      array('header' => 'KEPALA KELUARGA', 'field' => 'kepala_keluarga', 'width' => 24),
      array('header' => 'NAMA AYAH', 'field' => 'nama_ayah', 'width' => 24),
      array('header' => 'TH LAHIR AYAH', 'field' => 'th_lahir_ayah', 'width' => 16),
      array('header' => 'STATUS AYAH', 'field' => 'status_ayah', 'width' => 18),
      array('header' => 'NIK AYAH', 'field' => 'nik_ayah', 'width' => 24, 'type' => 'string'),
      array('header' => 'PENDIDIKAN AYAH', 'field' => 'pdd_ayah', 'width' => 22),
      array('header' => 'PEKERJAAN AYAH', 'field' => 'pekerjaan_ayah', 'width' => 24),
      array('header' => 'NAMA IBU', 'field' => 'nama_ibu', 'width' => 24),
      array('header' => 'TH LAHIR IBU', 'field' => 'th_lahir_ibu', 'width' => 16),
      array('header' => 'STATUS IBU', 'field' => 'status_ibu', 'width' => 18),
      array('header' => 'NIK IBU', 'field' => 'nik_ibu', 'width' => 24, 'type' => 'string'),
      array('header' => 'PENDIDIKAN IBU', 'field' => 'pdd_ibu', 'width' => 22),
      array('header' => 'PEKERJAAN IBU', 'field' => 'pekerjaan_ibu', 'width' => 24),
      array('header' => 'NAMA WALI', 'field' => 'nama_wali', 'width' => 24),
      array('header' => 'TH LAHIR WALI', 'field' => 'th_lahir_wali', 'width' => 16),
      array('header' => 'NIK WALI', 'field' => 'nik_wali', 'width' => 24, 'type' => 'string'),
      array('header' => 'PENDIDIKAN WALI', 'field' => 'pdd_wali', 'width' => 22),
      array('header' => 'PEKERJAAN WALI', 'field' => 'pekerjaan_wali', 'width' => 24),
      array('header' => 'PENGHASILAN AYAH', 'field' => 'penghasilan_ayah', 'width' => 22),
      array('header' => 'PENGHASILAN IBU', 'field' => 'penghasilan_ibu', 'width' => 22),
      array('header' => 'PENGHASILAN WALI', 'field' => 'penghasilan_wali', 'width' => 22),
      array('header' => 'NO KKS', 'field' => 'no_kks', 'width' => 18, 'type' => 'string'),
      array('header' => 'NO PKH', 'field' => 'no_pkh', 'width' => 18, 'type' => 'string'),
      array('header' => 'NO KIP', 'field' => 'no_kip', 'width' => 18, 'type' => 'string'),
      array('header' => 'NO HP ORTU', 'field' => 'no_hp_ortu', 'width' => 18, 'type' => 'string'),
      array('header' => 'NAMA SEKOLAH', 'field' => 'nama_sekolah', 'width' => 30),
      array('header' => 'JENJANG SEKOLAH', 'field' => 'jenjang_sekolah', 'width' => 22),
      array('header' => 'STATUS SEKOLAH', 'field' => 'status_sekolah', 'width' => 18),
      array('header' => 'NPSN SEKOLAH', 'field' => 'npsn_sekolah', 'width' => 18, 'type' => 'string'),
      array('header' => 'LOKASI SEKOLAH', 'field' => 'lokasi_sekolah', 'width' => 24),
      array('header' => 'STATUS PENERIMAAN', 'field' => 'status_pendaftaran', 'width' => 20),
      array('header' => 'EMAIL', 'field' => 'email_export', 'width' => 30),
    );

    $rows = $this->SiswaModel->get_export_rows();
    $sheet = $excel->setActiveSheetIndex(0);
    $last_column = PHPExcel_Cell::stringFromColumnIndex(count($columns) - 1);

    $sheet->setCellValue('A1', "DAFTAR PENERIMAAN MURID BARU");
    $sheet->mergeCells('A1:' . $last_column . '1');
    $sheet->getStyle('A1')->getFont()->setBold(true);
    $sheet->getStyle('A1')->getFont()->setSize(15);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    foreach ($columns as $index => $column) {
      $column_letter = PHPExcel_Cell::stringFromColumnIndex($index);
      $sheet->setCellValue($column_letter . '3', $column['header']);
      $sheet->getStyle($column_letter . '3')->applyFromArray($style_col);
      $sheet->getColumnDimension($column_letter)->setWidth($column['width']);
    }

    $no = 1;
    $numrow = 4;
    foreach ($rows as $row) {
      foreach ($columns as $index => $column) {
        $column_letter = PHPExcel_Cell::stringFromColumnIndex($index);
        $cell = $column_letter . $numrow;
        $value = $column['field'] === '__rownum' ? $no : (isset($row[$column['field']]) ? $row[$column['field']] : '');

        if (isset($column['type']) && $column['type'] === 'string') {
          $sheet->setCellValueExplicit($cell, (string) $value, PHPExcel_Cell_DataType::TYPE_STRING);
        } else {
          $sheet->setCellValue($cell, $value);
        }

        $sheet->getStyle($cell)->applyFromArray($style_row);
      }

      $no++;
      $numrow++;
    }

    $excel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(-1);

    $excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    $excel->getActiveSheet(0)->setTitle("Data Murid");
    $excel->setActiveSheetIndex(0);

    while (ob_get_level() > 0) {
      ob_end_clean();
    }
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="Export Data Murid.xlsx"'); // Set nama file excel nya
    header('Cache-Control: max-age=0');

    $write = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
    $write->save('php://output');
  }
}