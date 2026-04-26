<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * 
 */
class Model_web extends CI_Model
{
	private $uploadColumns = array(
		'berkas_foto' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_kk' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_akta' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_ktp_ortu' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_ktp_ayah_wali' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_ktp_ibu_wali' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_rapor' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_rapor_semester_1' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_rapor_semester_2' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_rapor_semester_3' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_rapor_semester_4' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_rapor_semester_5' => "VARCHAR(255) NULL DEFAULT NULL",
		'berkas_lainnya' => "VARCHAR(255) NULL DEFAULT NULL"
	);

	function web_utama()
	{
		return $this->db->get_where('tbl_web', "id_web='1'")->row();
	}

	public function ensure_upload_columns()
	{
		foreach ($this->uploadColumns as $column => $definition) {
			if (!$this->db->field_exists($column, 'tbl_siswa')) {
				$this->db->query("ALTER TABLE `tbl_siswa` ADD `{$column}` {$definition}");
			}
		}
	}

	public function get_upload_columns()
	{
		return array_keys($this->uploadColumns);
	}

	function pendaftaran($menu = '', $data = '')
	{
		switch ($menu) {
			case 'daftar':
				$uploads = array();
				$input = $data;
				if (is_array($data) && isset($data['input'])) {
					$input = $data['input'];
					$uploads = isset($data['uploads']) && is_array($data['uploads']) ? $data['uploads'] : array();
				}
				$input = (object) $input;
				$this->ensure_upload_columns();
				$table_fields = $this->get_table_fields('tbl_siswa');
				$email_siswa = trim((string) $input->post('email'));
				$insert_data = array(
					'no_pendaftaran'	=> $input->post('nis'),
					'password'			=> $input->post('nisn'),
					'nisn'				=> $input->post('nisn'),
					'nik'				=> $input->post('nik'),
					'nama_lengkap'		=> $input->post('nama_lengkap'),
					'jk'				=> $input->post('jk'),
					'tempat_lahir'		=> $input->post('tempat_lahir'),
					'tgl_lahir'			=> $input->post('tgl_lahir') . "-" . $input->post('bln_lahir') . "-" . $input->post('thn_lahir'),
					'agama'				=> $input->post('agama'),
					'status_keluarga'	=> $input->post('status_keluarga'),
					'anak_ke'			=> $input->post('anak_ke'),
					'jml_saudara'	    => $input->post('jml_saudara'),
					'hobi'				=> $input->post('hobi'),
					'cita'				=> $input->post('cita'),
					'paud'				=> $input->post('paud'),
					'tk'				=> $input->post('tk'),
					'no_hp_siswa'		=> $input->post('no_hp_siswa'),
					'jenis_tinggal'		=> $input->post('jenis_tinggal'),
					'alamat_siswa'		=> $input->post('alamat_siswa'),
					'desa'				=> $input->post('desa'),
					'kec'				=> $input->post('kec'),
					'kab'				=> $input->post('kab'),
					'prov'				=> $input->post('prov'),
					'kode_pos'			=> $input->post('kode_pos'),
					'jarak'				=> $input->post('jarak'),
					'trans'				=> $input->post('trans'),
					'no_kk'				=> $input->post('no_kk'),
					'kepala_keluarga'	=> $input->post('kepala_keluarga'),
					'nama_ayah'			=> $input->post('nama_ayah'),
					'nik_ayah'			=> $input->post('nik_ayah'),
					'th_lahir_ayah'		=> $input->post('th_lahir_ayah'),
					'status_ayah'		=> $input->post('status_ayah'),
					'pdd_ayah'			=> $input->post('pdd_ayah'),
					'pekerjaan_ayah'	=> $input->post('pekerjaan_ayah'),
					'penghasilan_ayah'	=> $input->post('penghasilan_ayah'),
					'nama_ibu'			=> $input->post('nama_ibu'),
					'nik_ibu'			=> $input->post('nik_ibu'),
					'th_lahir_ibu'		=> $input->post('th_lahir_ibu'),
					'status_ibu'		=> $input->post('status_ibu'),
					'pdd_ibu'			=> $input->post('pdd_ibu'),
					'pekerjaan_ibu'		=> $input->post('pekerjaan_ibu'),
					'penghasilan_ibu'	=> $input->post('penghasilan_ibu'),

					'nama_wali'			=> $input->post('nama_wali'),
					'nik_wali'			=> $input->post('nik_wali'),
					'th_lahir_wali'		=> $input->post('th_lahir_wali'),
					'pdd_wali'			=> $input->post('pdd_wali'),
					'pekerjaan_wali'	=> $input->post('pekerjaan_wali'),
					'penghasilan_wali'	=> $input->post('penghasilan_wali'),
					'no_hp_ortu'		=> $input->post('no_hp_ortu'),
					'no_kks'			=> $input->post('no_kks'),
					'no_pkh'			=> $input->post('no_pkh'),
					'no_kip'			=> $input->post('no_kip'),
					'nama_sekolah'		=> $input->post('nama_sekolah'),
					'jenjang_sekolah'	=> $input->post('jenjang_sekolah'),
					'status_sekolah'	=> $input->post('status_sekolah'),
					'npsn_sekolah'		=> $input->post('npsn_sekolah'),
					'lokasi_sekolah'	=> $input->post('lokasi_sekolah'),
					'tgl_siswa'			=> date('Y-m-d H:i:s')
				);

				if (isset($table_fields['email'])) {
					$insert_data['email'] = $email_siswa;
				} elseif (isset($table_fields['komp_ahli'])) {
					$insert_data['komp_ahli'] = $email_siswa;
				}

				$no_pendaftaran = trim((string) $insert_data['no_pendaftaran']);
				if ($no_pendaftaran === '') {
					return array(
						'status' => false,
						'message' => 'Nomor pendaftaran tidak valid.'
					);
				}

				$existing_row = $this->db
					->select('id_siswa')
					->where('no_pendaftaran', $no_pendaftaran)
					->limit(1)
					->get('tbl_siswa')
					->row();

				if ($existing_row) {
					return array(
						'status' => true,
						'message' => 'Data pendaftaran sudah tersimpan sebelumnya.'
					);
				}

				foreach ($this->get_upload_columns() as $column) {
					if (isset($table_fields[$column])) {
						$insert_data[$column] = isset($uploads[$column]) ? $uploads[$column] : null;
					}
				}

				// Kompatibilitas untuk database hosting yang masih memakai kolom upload versi lama.
				if (!isset($table_fields['berkas_ktp_ayah_wali']) && !isset($table_fields['berkas_ktp_ibu_wali']) && isset($table_fields['berkas_ktp_ortu'])) {
					$insert_data['berkas_ktp_ortu'] = !empty($uploads['berkas_ktp_ayah_wali']) ? $uploads['berkas_ktp_ayah_wali'] : (!empty($uploads['berkas_ktp_ibu_wali']) ? $uploads['berkas_ktp_ibu_wali'] : null);
				}
				if (
					!isset($table_fields['berkas_rapor_semester_1']) &&
					!isset($table_fields['berkas_rapor_semester_2']) &&
					!isset($table_fields['berkas_rapor_semester_3']) &&
					!isset($table_fields['berkas_rapor_semester_4']) &&
					!isset($table_fields['berkas_rapor_semester_5']) &&
					isset($table_fields['berkas_rapor'])
				) {
					$insert_data['berkas_rapor'] = !empty($uploads['berkas_rapor_semester_5']) ? $uploads['berkas_rapor_semester_5'] : null;
				}

				$insert_data = $this->filter_table_data('tbl_siswa', $insert_data, $table_fields);
				$inserted = $this->db->insert('tbl_siswa', $insert_data);
				if ($inserted) {
					return array(
						'status' => true,
						'message' => ''
					);
				}

				$db_error = $this->get_last_db_error();
				log_message('error', 'Gagal menyimpan pendaftaran PMBM: ' . $db_error);
				return array(
					'status' => false,
					'message' => $db_error
				);
				break;

			case 'id_baru':
				$no_max = $this->db->select_max('no_pendaftaran', 'kode')->get('tbl_siswa')->row();
				$no_max = $no_max->kode;
				$no_max = (int) substr($no_max, 6) + 1;
				return date('Y-') . sprintf("%06s", time());
				break;

			case 'status_ppdb':
				return $this->db->get_where('tbl_web', "id_web='1'")->row();
				break;

			case 'v_pdd':
				return $this->db->order_by('id_pdd', 'ASC')->get('tbl_pdd')->result();
				break;

			case 'v_pekerjaan_ayah':
				return $this->db->where('ket_pekerjaan', 'ayah')->order_by('id_pekerjaan', 'ASC')->get('tbl_pekerjaan')->result();
				break;

			case 'v_komp':
				return $this->db->order_by('id_komp', 'ASC')->get('tbl_komp')->result();
				break;

			case 'v_pekerjaan_ibu':
				return $this->db->where('ket_pekerjaan', 'ibu')->order_by('id_pekerjaan', 'ASC')->get('tbl_pekerjaan')->result();
				break;

			case 'v_pekerjaan_wali':
				return $this->db->order_by('id_pekerjaan', 'ASC')->group_by('nama_pekerjaan')->get('tbl_pekerjaan')->result();
				break;

			case 'v_penghasilan':
				return $this->db->order_by('id_penghasilan', 'ASC')->get('tbl_penghasilan')->result();
				break;

			default:
				# code...
				break;
		}
	}

	private function get_table_fields($table)
	{
		$fields = array();
		foreach ($this->db->field_data($table) as $field) {
			$fields[$field->name] = $field;
		}

		return $fields;
	}

	private function filter_table_data($table, array $data, array $table_fields = array())
	{
		if (empty($table_fields)) {
			$table_fields = $this->get_table_fields($table);
		}

		$filtered = array();
		foreach ($data as $column => $value) {
			if (!isset($table_fields[$column])) {
				continue;
			}

			if (is_string($value)) {
				$value = trim($value);
				$max_length = isset($table_fields[$column]->max_length) ? (int) $table_fields[$column]->max_length : 0;
				if ($max_length > 0 && function_exists('mb_substr')) {
					$value = mb_substr($value, 0, $max_length);
				} elseif ($max_length > 0) {
					$value = substr($value, 0, $max_length);
				}
			}

			$filtered[$column] = $value;
		}

		return $filtered;
	}

	private function get_last_db_error()
	{
		if (method_exists($this->db, 'error')) {
			$error = $this->db->error();
			if (is_array($error) && !empty($error['message'])) {
				return $error['message'];
			}
		}

		$legacy_error = $this->db->_error_message();
		return $legacy_error !== '' ? $legacy_error : 'Terjadi kesalahan database saat menyimpan pendaftaran.';
	}

	function auth($menu = '', $data = '')
	{
		switch ($menu) {
			case 'cek-masuk':
				$query = $this->db->where("no_pendaftaran", $data['username'])->where("password", $data['password'])->get('tbl_siswa');
				return array(
					'res'	=> $query->row(),
					'sum'	=> $query->num_rows()
				);
				break;

			default:
				# code...
				break;
		}
	}

	public function update_berkas_siswa($no_pendaftaran, array $uploads)
	{
		$this->ensure_upload_columns();
		$table_fields = $this->get_table_fields('tbl_siswa');
		$update_data = array();

		foreach ($this->get_upload_columns() as $column) {
			if (isset($uploads[$column]) && isset($table_fields[$column])) {
				$update_data[$column] = $uploads[$column];
			}
		}

		if (!isset($table_fields['berkas_ktp_ayah_wali']) && !isset($table_fields['berkas_ktp_ibu_wali']) && isset($table_fields['berkas_ktp_ortu'])) {
			if (!empty($uploads['berkas_ktp_ayah_wali']) || !empty($uploads['berkas_ktp_ibu_wali'])) {
				$update_data['berkas_ktp_ortu'] = !empty($uploads['berkas_ktp_ayah_wali']) ? $uploads['berkas_ktp_ayah_wali'] : $uploads['berkas_ktp_ibu_wali'];
			}
		}

		if (
			!isset($table_fields['berkas_rapor_semester_1']) &&
			!isset($table_fields['berkas_rapor_semester_2']) &&
			!isset($table_fields['berkas_rapor_semester_3']) &&
			!isset($table_fields['berkas_rapor_semester_4']) &&
			!isset($table_fields['berkas_rapor_semester_5']) &&
			isset($table_fields['berkas_rapor']) &&
			!empty($uploads['berkas_rapor_semester_5'])
		) {
			$update_data['berkas_rapor'] = $uploads['berkas_rapor_semester_5'];
		}

		$update_data = $this->filter_table_data('tbl_siswa', $update_data, $table_fields);
		if (empty($update_data)) {
			return array(
				'status' => false,
				'message' => 'Tidak ada berkas baru yang dipilih untuk disimpan.'
			);
		}

		$updated = $this->db->where('no_pendaftaran', $no_pendaftaran)->update('tbl_siswa', $update_data);
		if ($updated) {
			return array(
				'status' => true,
				'message' => ''
			);
		}

		$db_error = $this->get_last_db_error();
		log_message('error', 'Gagal memperbarui berkas PMBM: ' . $db_error);
		return array(
			'status' => false,
			'message' => $db_error
		);
	}
}
