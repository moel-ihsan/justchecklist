<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Member extends Member_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Member_model', 'member_model');
	}

	public function tambah_aksi()
	{
		$this->require_post('home/member');

		$this->form_validation->set_rules('nama', 'Nama', 'required|trim', array('required' => 'Nama harus diisi'));
		$this->form_validation->set_rules('agama', 'Agama', 'required|trim', array('required' => 'Agama harus diisi'));
		$this->form_validation->set_rules('status', 'Status', 'required|trim', array('required' => 'Status harus diisi'));
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email', array('required' => 'Email harus diisi'));
		$this->form_validation->set_rules('noHp', 'NoHP/Telp', 'required|trim|numeric|max_length[12]', array('required' => 'NoHp/Telp harus diisi'));
		$this->form_validation->set_rules('alamat', 'Alamat', 'required|trim', array('required' => 'Alamat harus diisi'));
		$this->form_validation->set_rules('negara', 'Negara', 'required|trim', array('required' => 'Negara harus diisi'));
		$this->form_validation->set_rules('kotakabupaten', 'Kota/kabupaten', 'required|trim', array('required' => 'Kota Kabupaten harus diisi'));
		$this->form_validation->set_rules('kodepos', 'Kode pos', 'required|trim|numeric|max_length[5]', array('required' => 'Kode pos harus diisi [5 digit]'));
		$this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required|trim', array('required' => 'Deskripsi harus diisi'));

		if ($this->form_validation->run() === FALSE)
		{
			$data['tb_member']       = $this->member_model->get_by_owner($this->current_user_id);
			$data['load_profil_css'] = TRUE;
			$this->render_member('member/member', $data);
			return;
		}

		$upload = $this->handle_image_upload('foto', './assets/foto', 'default-avatar.png');
		if ( ! $upload['ok'])
		{
			$this->set_flash_alert('danger', 'Unggah foto gagal: ' . $upload['error'], TRUE);
			redirect('home/member');
			return;
		}

		$data = array(
			'id_member'     => $this->current_user_id,
			'nama'          => $this->input->post('nama', TRUE),
			'agama'         => $this->input->post('agama', TRUE),
			'status'        => $this->input->post('status', TRUE),
			'email'         => $this->input->post('email', TRUE),
			'noHp'          => $this->input->post('noHp', TRUE),
			'alamat'        => $this->input->post('alamat', TRUE),
			'negara'        => $this->input->post('negara', TRUE),
			'kotakabupaten' => $this->input->post('kotakabupaten', TRUE),
			'kodepos'       => (int) $this->input->post('kodepos', TRUE),
			'deskripsi'     => $this->input->post('deskripsi', TRUE),
			'foto'          => $upload['filename'],
		);

		$this->member_model->create($data);
		$this->set_flash_alert('success', 'Data anggota berhasil ditambahkan.', TRUE);
		redirect('home/member');
	}

	public function hapus($id = NULL)
	{
		$this->require_post('home/member');

		$crew_id = (int) $id;
		if ($crew_id > 0)
		{
			$this->member_model->delete_for_owner($crew_id, $this->current_user_id);
			$this->set_flash_alert('danger', 'Data anggota berhasil dihapus.', TRUE);
		}

		redirect('home/member');
	}

	public function update()
	{
		$this->require_post('home/member');

		$crew_id  = (int) $this->input->post('id');
		$existing = $this->member_model->get_by_id_for_owner($crew_id, $this->current_user_id);

		if ( ! $existing)
		{
			$this->set_flash_alert('danger', 'Data anggota tidak ditemukan.', TRUE);
			redirect('home/member');
			return;
		}

		$upload = $this->handle_image_upload('foto', './assets/foto', $existing['foto']);
		if ( ! $upload['ok'])
		{
			$this->set_flash_alert('danger', 'Unggah foto gagal: ' . $upload['error'], TRUE);
			redirect('home/member');
			return;
		}

		$data = array(
			'nama'          => $this->input->post('nama', TRUE),
			'agama'         => $this->input->post('agama', TRUE),
			'status'        => $this->input->post('status', TRUE),
			'email'         => $this->input->post('email', TRUE),
			'noHp'          => $this->input->post('noHp', TRUE),
			'alamat'        => $this->input->post('alamat', TRUE),
			'negara'        => $this->input->post('negara', TRUE),
			'kotakabupaten' => $this->input->post('kotakabupaten', TRUE),
			'kodepos'       => (int) $this->input->post('kodepos', TRUE),
			'deskripsi'     => $this->input->post('deskripsi', TRUE),
			'foto'          => $upload['filename'],
		);

		$this->member_model->update_for_owner($crew_id, $this->current_user_id, $data);
		$this->set_flash_alert('info', 'Data anggota berhasil diperbarui.', TRUE);
		redirect('home/member');
	}

	public function print()
	{
		$data['user']      = $this->current_user;
		$data['tb_member'] = $this->member_model->get_by_owner($this->current_user_id);
		$this->load->view('member/print_member', $data);
	}

	public function print1($id = NULL)
	{
		$crew = NULL;
		if ($id !== NULL)
		{
			$crew = $this->member_model->get_by_id_for_owner((int) $id, $this->current_user_id);
		}
		else
		{
			$list = $this->member_model->get_by_owner($this->current_user_id);
			$crew = ! empty($list) ? $list[0] : NULL;
		}

		if ( ! $crew)
		{
			$this->set_flash_alert('danger', 'Data anggota untuk dicetak tidak ditemukan.', TRUE);
			redirect('home/member');
			return;
		}

		$data['member'] = $crew;
		$this->load->view('member/print_profil_anggota', $data);
	}
}
