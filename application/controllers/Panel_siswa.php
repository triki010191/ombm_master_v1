<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Panel_siswa extends CI_Controller
{

	public function index()
	{
		if ($this->session->userdata('no_pendaftaran') == NULL) {
			redirect('');
		} else {
			$this->web->ensure_upload_columns();
			$data = array(
				'user'		=> $this->siswa->base_biodata($this->session->userdata('no_pendaftaran')),
				'judul_web'	=> "HOME"
			);

			$this->load->view('siswa/header', $data);
			$this->load->view('siswa/dashboard', $data);
			$this->load->view('siswa/footer');
		}
	}

	public function pengumuman()
	{
		if ($this->session->userdata('no_pendaftaran') == NULL) {
			redirect('');
		} else {
			$data = array(
				'user'		=> $this->siswa->base_biodata($this->session->userdata('no_pendaftaran')),
				'judul_web'	=> "PENGUMUMAN"
			);

			$this->load->view('siswa/header', $data);
			$this->load->view('siswa/pengumuman', $data);
			$this->load->view('siswa/footer');
		}
	}

	public function biodata()
	{
		if ($this->session->userdata('no_pendaftaran') == NULL) {
			redirect('logcs');
		} else {
			$sess = $this->session->userdata('no_pendaftaran');
			$this->web->ensure_upload_columns();
			$data = array(
				'user'		=> $this->siswa->base_biodata($sess),
				'judul_web'	=> "BIODATA"
			);

			$this->load->view('siswa/header', $data);
			$this->load->view('siswa/biodata', $data);
			$this->load->view('siswa/footer');
		}
	}

	public function upload_berkas()
	{
		if ($this->session->userdata('no_pendaftaran') == NULL) {
			redirect('logcs');
		}

		$sess = $this->session->userdata('no_pendaftaran');
		$this->web->ensure_upload_columns();
		$user = $this->siswa->base_biodata($sess);
		if (!$user) {
			$this->session->set_flashdata('msg', $this->_build_alert('danger', 'Data akun murid tidak ditemukan.'));
			redirect('panel_siswa');
		}

		if (isset($_POST['btnsimpanberkas'])) {
			$upload_result = $this->_upload_berkas_akun($user->no_pendaftaran, $user);
			if (!$upload_result['status']) {
				$this->session->set_flashdata('msg', $this->_build_alert('danger', $upload_result['message']));
				redirect('panel_siswa/upload_berkas');
			}

			$update = $this->web->update_berkas_siswa($user->no_pendaftaran, $upload_result['files']);
			if (!$update['status']) {
				$this->_cleanup_uploaded_files($upload_result['files']);
				$this->session->set_flashdata('msg', $this->_build_alert('danger', $update['message']));
				redirect('panel_siswa/upload_berkas');
			}

			$this->_cleanup_uploaded_files($upload_result['old_files']);
			$this->session->set_flashdata('msg', $this->_build_alert('success', 'Berkas berhasil disimpan. Anda bisa melanjutkan upload dokumen lain kapan saja.'));
			redirect('panel_siswa/upload_berkas');
		}

		$data = array(
			'user' => $user,
			'judul_web' => 'UPLOAD BERKAS',
			'upload_fields' => $this->_upload_field_meta(),
			'max_upload_size_text' => '500 KB'
		);

		$this->load->view('siswa/header', $data);
		$this->load->view('siswa/upload_berkas', $data);
		$this->load->view('siswa/footer');
	}


	public function cetak()
	{
		if ($this->session->userdata('no_pendaftaran') == NULL) {
			redirect('logcs');
		}
		$sess 		= $this->session->userdata('no_pendaftaran');
		$base_bio 	= $this->siswa->base_biodata($sess);
		$data = array(
			'user'			=> $base_bio,
			'judul_web'		=> ucwords($base_bio->no_pendaftaran) . '-' . ucwords($base_bio->nama_lengkap),
			'thn_ppdb'		=> date('Y', strtotime($base_bio->tgl_siswa))
		);

		$this->load->view('siswa/cetak', $data);
	}


	public function rekap_nilai()
	{
		if ($this->session->userdata('no_pendaftaran') == NULL) {
			redirect('logcs');
		}

		$sess 		= $this->session->userdata('no_pendaftaran');
		$base_bio 	= $this->siswa->base_biodata($sess);

		$data = array(
			'user'			=> $base_bio,
			'judul_web'		=> "Cetak Rekap Nilai " . ucwords($base_bio->nama_lengkap),
			'thn_ppdb'		=> $this->siswa->get_fy(),
			'nilai_rapor'	=> $this->siswa->get_print('study-report', $sess)->rata_rata_nilai,
			'rapor'			=> array(
				'sci'	=> $this->siswa->get_val('rapor', $sess, "Ilmu Pengetahuan Alam (IPA)"),
				'soc'	=> $this->siswa->get_val('rapor', $sess, "Ilmu Pengetahuan Sosial (IPS)"),
				'mat'	=> $this->siswa->get_val('rapor', $sess, "Matematika"),
				'ind'	=> $this->siswa->get_val('rapor', $sess, "Bahasa Indonesia"),
				'eng'	=> $this->siswa->get_val('rapor', $sess, "Bahasa Inggris"),
				'rlg'	=> $this->siswa->get_val('rapor', $sess, "Pendidikan Agama"),
				'nat'	=> $this->siswa->get_val('rapor', $sess, "PKN")
			),
			'nilai_usbn'	=> $this->siswa->get_print('schtest-val', $sess)->nilai_usbn,
			'usbn'			=> array(
				'sci'	=> $this->siswa->get_val('usbn', $sess, "Ilmu Pengetahuan Alam (IPA)"),
				'soc'	=> $this->siswa->get_val('usbn', $sess, "Ilmu Pengetahuan Sosial (IPS)"),
				'mat'	=> $this->siswa->get_val('usbn', $sess, "Matematika"),
				'ind'	=> $this->siswa->get_val('usbn', $sess, "Bahasa Indonesia"),
				'eng'	=> $this->siswa->get_val('usbn', $sess, "Bahasa Inggris"),
				'rlg'	=> $this->siswa->get_val('usbn', $sess, "Pendidikan Agama"),
				'nat'	=> $this->siswa->get_val('usbn', $sess, "PKN")
			),
			'nilai_unbk'	=> $this->siswa->get_print('nattest-val', $sess)->nilai_unbk,
			'unbk'			=> array(
				'sci'	=> $this->siswa->get_val('unbk', $sess, "Ilmu Pengetahuan Alam (IPA)"),
				'mat'	=> $this->siswa->get_val('unbk', $sess, "Matematika"),
				'ind'	=> $this->siswa->get_val('unbk', $sess, "Bahasa Indonesia"),
				'eng'	=> $this->siswa->get_val('unbk', $sess, "Bahasa Inggris")
			),
		);

		$this->load->view('siswa/rekap_nilai', $data);
	}

	public function cetak_lulus()
	{
		if ($this->session->userdata('no_pendaftaran') == NULL) {
			redirect('logcs');
		}

		$sess 		= $this->session->userdata('no_pendaftaran');
		$base_bio 	= $this->siswa->base_biodata($sess);

		$data = array(
			'user'		=> $this->siswa->get_print('passed', $sess),
			'judul_web'	=> "Cetak Bukti Lulus " . ucwords($base_bio->nama_lengkap),
			'thn_ppdb'	=> date('Y', strtotime($base_bio->tgl_siswa)),
			'v_ket'		=> $this->siswa->get_print('announcement')
		);

		if ($data['user']->status_pendaftaran != 'lulus') {
			redirect('404');
		}

		$this->load->view('siswa/cetak_lulus', $data);
	}

	public function lihat_berkas($field = '')
	{
		$this->_stream_berkas_siswa($field, false);
	}

	public function unduh_berkas($field = '')
	{
		$this->_stream_berkas_siswa($field, true);
	}

	public function logout()
	{
		if ($this->session->userdata('no_pendaftaran') != '') {
			$this->session->sess_destroy();
		}
		redirect('');
	}

	private function _stream_berkas_siswa($field, $download = false)
	{
		$sess = $this->session->userdata('no_pendaftaran');
		if ($sess == NULL) {
			redirect('logcs');
		}

		$this->web->ensure_upload_columns();
		$allowed_fields = $this->_allowed_upload_fields();
		if (!isset($allowed_fields[$field])) {
			show_404();
		}

		$siswa = $this->siswa->base_biodata($sess);
		if (empty($siswa) || empty($siswa->$field)) {
			show_404();
		}

		$file_path = FCPATH . ltrim($siswa->$field, '/');
		if (!is_file($file_path)) {
			show_404();
		}

		$extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
		$mime_types = array(
			'pdf' => 'application/pdf',
			'jpg' => 'image/jpeg',
			'jpeg' => 'image/jpeg',
			'png' => 'image/png'
		);
		$mime = isset($mime_types[$extension]) ? $mime_types[$extension] : 'application/octet-stream';
		$filename = basename($file_path);

		while (ob_get_level() > 0) {
			ob_end_clean();
		}

		header('Content-Type: ' . $mime);
		header('Content-Length: ' . filesize($file_path));
		header('Content-Disposition: ' . ($download ? 'attachment' : 'inline') . '; filename="' . $filename . '"');
		readfile($file_path);
		exit;
	}

	private function _allowed_upload_fields()
	{
		return array(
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
	}

	private function _upload_field_meta()
	{
		return array(
			'berkas_foto' => array('label' => 'Foto Formal Background Merah', 'required' => true, 'types' => 'jpg|jpeg|png'),
			'berkas_kk' => array('label' => 'Kartu Keluarga (KK)', 'required' => true, 'types' => 'jpg|jpeg|png'),
			'berkas_akta' => array('label' => 'Akta Kelahiran', 'required' => true, 'types' => 'jpg|jpeg|png'),
			'berkas_ktp_ayah_wali' => array('label' => 'KTP Ayah / Wali', 'required' => false, 'types' => 'jpg|jpeg|png'),
			'berkas_ktp_ibu_wali' => array('label' => 'KTP Ibu / Wali', 'required' => false, 'types' => 'jpg|jpeg|png'),
			'berkas_rapor_semester_1' => array('label' => 'Nilai Rapor Semester 1', 'required' => true, 'types' => 'jpg|jpeg|png'),
			'berkas_rapor_semester_2' => array('label' => 'Nilai Rapor Semester 2', 'required' => true, 'types' => 'jpg|jpeg|png'),
			'berkas_rapor_semester_3' => array('label' => 'Nilai Rapor Semester 3', 'required' => true, 'types' => 'jpg|jpeg|png'),
			'berkas_rapor_semester_4' => array('label' => 'Nilai Rapor Semester 4', 'required' => true, 'types' => 'jpg|jpeg|png'),
			'berkas_rapor_semester_5' => array('label' => 'Nilai Rapor Semester 5', 'required' => true, 'types' => 'jpg|jpeg|png'),
			'berkas_lainnya' => array('label' => 'Berkas Lainnya (PKH/PIP/SKM)', 'required' => false, 'types' => 'jpg|jpeg|png')
		);
	}

	private function _upload_berkas_akun($no_pendaftaran, $siswa)
	{
		$max_file_size_kb = 500;
		$max_file_size_bytes = $max_file_size_kb * 1024;
		$upload_dir = FCPATH . 'files/berkas_pendaftaran/';
		if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true) && !is_dir($upload_dir)) {
			return array(
				'status' => false,
				'message' => 'Folder upload berkas tidak dapat dibuat.',
				'files' => array()
			);
		}

		$upload_map = $this->_upload_field_meta();
		$uploaded_files = array();
		$old_files_to_delete = array();
		$base_name = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) $no_pendaftaran);
		if ($base_name === '') {
			$base_name = date('YmdHis');
		}

		foreach ($upload_map as $field => $meta) {
			$has_file = isset($_FILES[$field]['name']) && $_FILES[$field]['name'] !== '';
			if (!$has_file) {
				continue;
			}

			$file_error = isset($_FILES[$field]['error']) ? (int) $_FILES[$field]['error'] : UPLOAD_ERR_OK;
			if ($file_error === UPLOAD_ERR_INI_SIZE || $file_error === UPLOAD_ERR_FORM_SIZE) {
				$this->_cleanup_uploaded_files($uploaded_files);
				return array(
					'status' => false,
					'message' => $meta['label'] . ' melebihi batas 500 KB. Silakan upload ulang dengan ukuran file yang lebih kecil.',
					'files' => array()
				);
			}

			$file_size = isset($_FILES[$field]['size']) ? (int) $_FILES[$field]['size'] : 0;
			if ($file_size > $max_file_size_bytes) {
				$this->_cleanup_uploaded_files($uploaded_files);
				return array(
					'status' => false,
					'message' => $meta['label'] . ' melebihi batas 500 KB. Silakan upload ulang dengan ukuran file yang lebih kecil.',
					'files' => array()
				);
			}

			$config = array(
				'upload_path' => $upload_dir,
				'allowed_types' => $meta['types'],
				'max_size' => $max_file_size_kb,
				'encrypt_name' => false,
				'file_ext_tolower' => true,
				'file_name' => $base_name . '_' . $field . '_' . date('YmdHis')
			);

			$this->upload->initialize($config, true);
			if (!$this->upload->do_upload($field)) {
				$this->_cleanup_uploaded_files($uploaded_files);
				$message = strip_tags($this->upload->display_errors('', ''));
				if (stripos($message, 'larger than the permitted size') !== false || stripos($message, 'exceeds the maximum allowed size') !== false) {
					$message = $meta['label'] . ' melebihi batas 500 KB. Silakan upload ulang dengan ukuran file yang lebih kecil.';
				} elseif (stripos($message, 'filetype you are attempting to upload is not allowed') !== false || stripos($message, 'jenis file yang anda coba upload tidak diijinkan') !== false) {
					$message = $meta['label'] . ' hanya boleh berupa file gambar JPG, JPEG, atau PNG.';
				}
				return array(
					'status' => false,
					'message' => $message,
					'files' => array()
				);
			}

			$file_data = $this->upload->data();
			$uploaded_files[$field] = 'files/berkas_pendaftaran/' . $file_data['file_name'];
			if (!empty($siswa->$field)) {
				$old_files_to_delete[] = $siswa->$field;
			}
		}

		if (empty($uploaded_files)) {
			return array(
				'status' => false,
				'message' => 'Pilih minimal satu berkas terlebih dahulu sebelum menekan tombol simpan.',
				'files' => array()
			);
		}

		return array(
			'status' => true,
			'message' => '',
			'files' => $uploaded_files,
			'old_files' => $old_files_to_delete
		);
	}

	private function _cleanup_uploaded_files($files)
	{
		if (!is_array($files)) {
			return;
		}

		foreach ($files as $path) {
			if (empty($path)) {
				continue;
			}

			$full_path = FCPATH . ltrim($path, '/');
			if (is_file($full_path)) {
				@unlink($full_path);
			}
		}
	}

	private function _build_alert($type, $message)
	{
		return '<div class="alert alert-' . $type . '" style="margin-bottom:20px;">' . $message . '</div>';
	}
}
