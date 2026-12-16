<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Public landing and authentication controller (login, registration, logout).
 */
class Landing extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
	}

	public function index()
	{
		$this->load->view('landingpage/landing');
	}

	public function login()
	{
		if ($this->session->userdata('status') === 'logged_in')
		{
			redirect((int) $this->session->userdata('role') === 1 ? 'admin/index' : 'home/index');
			return;
		}

		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('password', 'Kata Sandi', 'required|trim');

		if ($this->form_validation->run() === FALSE)
		{
			$this->load->view('landingpage/login');
		}
		else
		{
			$this->_login();
		}
	}

	private function _login()
	{
		$email    = $this->input->post('email', TRUE);
		$password = $this->input->post('password');
		$user     = $this->user_model->get_by_email($email);

		if ( ! $user)
		{
			$this->set_flash_alert('danger', 'Email belum terdaftar.');
			redirect('landing/login');
			return;
		}

		if ( ! password_verify($password, $user['password']))
		{
			$this->set_flash_alert('danger', 'Kata sandi salah.');
			redirect('landing/login');
			return;
		}

		$this->session->sess_regenerate(TRUE);
		$this->session->set_userdata(array(
			'email'  => $user['email'],
			'role'   => (int) $user['role'],
			'id'     => (int) $user['id'],
			'status' => 'logged_in',
		));

		redirect((int) $user['role'] === 1 ? 'admin/index' : 'home/index');
	}

	public function signup_admin()
	{
		$this->form_validation->set_rules('nama', 'Nama', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]', array(
			'is_unique' => 'Email ini sudah terdaftar.',
		));
		$this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
		$this->form_validation->set_rules('nohp', 'No. HP/Telp', 'required|trim|max_length[12]');
		$this->form_validation->set_rules('password1', 'Kata Sandi', 'required|trim|min_length[4]');
		$this->form_validation->set_rules('password2', 'Konfirmasi Kata Sandi', 'required|trim|matches[password1]');
		$this->form_validation->set_rules('pelabuhan', 'Pelabuhan', 'required|trim');

		if ($this->form_validation->run() === FALSE)
		{
			$data['next_id_pelabuhan'] = $this->user_model->get_next_id_pelabuhan();
			$this->load->view('landingpage/signup_admin', $data);
			return;
		}

		$id_pelabuhan = $this->user_model->get_next_id_pelabuhan();

		$data = array(
			'nama'         => $this->input->post('nama', TRUE),
			'email'        => $this->input->post('email', TRUE),
			'alamat'       => $this->input->post('alamat', TRUE),
			'no_hp'        => $this->input->post('nohp', TRUE),
			'password'     => password_hash($this->input->post('password1'), PASSWORD_DEFAULT),
			'pelabuhan'    => $this->input->post('pelabuhan', TRUE),
			'id_pelabuhan' => $id_pelabuhan,
			'role'         => '1',
			'agama'        => 'kosong',
			'status'       => 'kosong',
			'gambar'       => 'default-avatar.png',
			'negara'       => 'kosong',
			'kode_pos'     => 0,
			'deskripsi'    => 'kosong',
		);

		$this->user_model->create($data);
		$this->set_flash_alert('success', 'Selamat, admin telah terdaftar dengan ID Pelabuhan #' . $id_pelabuhan . '. Silakan masuk.');
		redirect('landing/login');
	}

	public function signup_member()
	{
		$data['next_id_kapal'] = $this->user_model->get_next_id_kapal();
		$this->load->view('landingpage/signup_member', $data);
	}

	public function dosignup_user()
	{
		$this->form_validation->set_rules('nama', 'Nama', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]', array(
			'is_unique' => 'Email ini sudah terdaftar.',
		));
		$this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
		$this->form_validation->set_rules('nohp', 'No. HP/Telp', 'required|trim|max_length[12]');
		$this->form_validation->set_rules('password1', 'Kata Sandi', 'required|trim|min_length[4]|matches[password2]');
		$this->form_validation->set_rules('password2', 'Konfirmasi Kata Sandi', 'required|trim|matches[password1]');

		if ($this->form_validation->run() === FALSE)
		{
			$data['next_id_kapal'] = $this->user_model->get_next_id_kapal();
			$this->load->view('landingpage/signup_member', $data);
			return;
		}

		$id_kapal = $this->user_model->get_next_id_kapal();

		$data = array(
			'nama'      => $this->input->post('nama', TRUE),
			'email'     => $this->input->post('email', TRUE),
			'alamat'    => $this->input->post('alamat', TRUE),
			'no_hp'     => $this->input->post('nohp', TRUE),
			'password'  => password_hash($this->input->post('password1'), PASSWORD_DEFAULT),
			'id_kapal'  => $id_kapal,
			'role'      => '2',
			'agama'     => 'kosong',
			'status'    => 'kosong',
			'gambar'    => 'default-avatar.png',
			'negara'    => 'kosong',
			'kode_pos'  => 0,
			'deskripsi' => 'kosong',
		);

		$this->user_model->create($data);
		$this->set_flash_alert('success', 'Selamat, anggota telah terdaftar dengan ID Kapal #' . $id_kapal . '. Silakan masuk.');
		redirect('landing/login');
	}

	public function logout()
	{
		$this->session->unset_userdata(array('email', 'role', 'id', 'status'));
		$this->session->sess_regenerate(TRUE);
		$this->set_flash_alert('info', 'Anda telah keluar dari akun.');
		redirect('landing/login');
	}
}
