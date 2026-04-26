<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Web extends CI_Controller
{

	public function index()
	{
		$data['web_ppdb']	 = $this->web->web_utama();
		$this->load->view('web/index', $data);
	}

	public function idbaru($value = '')
	{
		echo $this->web->pendaftaran('id_baru');
	}

	public function pendaftaran()
	{
		$data = array(
			'id_daftar'			=> $this->web->pendaftaran('id_baru'),
			'web_ppdb'			=> $this->web->pendaftaran('status_ppdb'),
			'v_pdd'				=> $this->web->pendaftaran('v_pdd'),
			'v_penghasilan'		=> $this->web->pendaftaran('v_penghasilan'),
			'v_pekerjaan_ayah'	=> $this->web->pendaftaran('v_pekerjaan_ayah'),
			'v_komp'			=> $this->web->pendaftaran('v_komp'),
			'v_pekerjaan_ibu'	=> $this->web->pendaftaran('v_pekerjaan_ibu'),
			'v_pekerjaan_wali'	=> $this->web->pendaftaran('v_pekerjaan_wali')
		);

		if ($data['web_ppdb']->status_ppdb == 'tutup') {
			redirect('404');
		}

		if (strtoupper((string) $this->input->server('REQUEST_METHOD')) === 'POST') {
			$acts = $this->web->pendaftaran('daftar', array(
				'input' => $this->input,
				'uploads' => array()
			));
			if (!is_array($acts) || empty($acts['status'])) {
				$error_message = is_array($acts) && !empty($acts['message']) ? $acts['message'] : 'Pendaftaran gagal disimpan. Silakan coba lagi.';
				$this->session->set_flashdata('msg', $this->_build_alert('danger', $error_message));
				redirect('web/pendaftaran');
			}

			$this->session->set_userdata('no_pendaftaran', $this->input->post('nis'));
			$this->session->set_flashdata('msg', $this->_build_alert('success', 'Pendaftaran berhasil disimpan. Anda sudah masuk ke akun murid. Silakan cetak bukti pendaftaran terlebih dahulu, lalu lengkapi upload berkas dari menu Upload Berkas. Login berikutnya dapat menggunakan Nomor Pendaftaran dan NISN.'));
			redirect('panel_siswa');
		}

		$this->load->view('web/pendaftaran', $data);
	}

	public function logcs()
	{
		$data['web_ppdb']	 = $this->web->pendaftaran('status_ppdb');
		if ($data['web_ppdb']->status_ppdb == 'tutup') {
			redirect('404');
		}

		if ($this->session->userdata('no_pendaftaran') != NULL) {
			redirect('panel_siswa');
		} else {
			$this->load->view('web/index', $data);

			if (isset($_POST['btnlogin'])) {
				$send = array(
					'username' => $this->input->post('username'),
					'password' => $this->input->post('password')
				);
				$auth = $this->web->auth('cek-masuk', $send);

				if ($auth['sum'] == 0) {
					$this->session->set_flashdata('msg', $this->err->wrong_auth());
					redirect('logcs');
				} else {
					$this->session->set_userdata('no_pendaftaran', $auth['res']->no_pendaftaran);
					redirect('panel_siswa');
				}
			}
		}
	}

	public function cari()
	{
		$data['siswa'] = $this->SiswaModel->view();
		$this->load->view('web/cari', $data);
	}

	public function keepalive()
	{
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'status' => 'ok',
				'time' => date('Y-m-d H:i:s')
			)));
	}


	function error_not_found()
	{
		$this->load->view('404_content');
	}

	private function _build_alert($type, $message)
	{
		return '<div class="alert alert-' . $type . '" style="margin-bottom:20px;">' . $message . '</div>';
	}
}
