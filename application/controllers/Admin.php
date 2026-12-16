<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends Admin_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Member_model', 'member_model');
	}

	public function index()
	{
		if (strtoupper($this->input->method()) === 'POST')
		{
			$this->_invite_member();
			return;
		}

		$data = $this->keberangkatan_model->get_dashboard_stats();
		$data['total_nelayan'] = $this->user_model->count_fishermen_for_admin($this->current_user_id);

		$this->render_admin('admin/index', $data);
	}

	private function _invite_member()
	{
		$this->form_validation->set_rules('nama', 'Nama', 'trim|required');

		if ($this->form_validation->run() === FALSE)
		{
			$this->set_flash_alert('danger', 'Nama anggota wajib diisi.');
			redirect('admin');
			return;
		}

		$nama   = $this->input->post('nama', TRUE);
		$member = $this->user_model->find_member_by_name($nama);

		if ( ! $member)
		{
			$this->set_flash_alert('danger', 'Anggota dengan nama ' . $nama . ' tidak ditemukan.');
			redirect('admin');
			return;
		}

		if ($this->user_model->is_member_managed_by_admin($this->current_user_id, $member->id))
		{
			$this->set_flash_alert('danger', 'Anggota dengan nama ' . $nama . ' sudah terdaftar.');
			redirect('admin');
			return;
		}

		$this->user_model->add_managed_member($this->current_user_id, $member->id);
		$this->set_flash_alert('success', 'Anggota ' . $nama . ' berhasil ditambahkan.', TRUE);
		redirect('admin/member');
	}

	public function welcome()
	{
		$this->render_admin('admin/welcome');
	}

	public function member()
	{
		$data['members']         = $this->user_model->get_managed_members($this->current_user_id);
		$data['load_profil_css'] = TRUE;
		$this->render_admin('admin/member', $data);
	}

	public function memberView()
	{
		$member_id = (int) $this->input->get('id');
		if ($member_id <= 0 || ! $this->user_model->is_member_managed_by_admin($this->current_user_id, $member_id))
		{
			$this->set_flash_alert('danger', 'Data anggota kapal tidak ditemukan.');
			redirect('admin/member');
			return;
		}

		$data['lihatanggota']    = $this->member_model->get_objects_by_owner($member_id);
		$data['load_profil_css'] = TRUE;
		$this->render_admin('admin/memberView', $data);
	}

	public function inbox()
	{
		if (strtoupper($this->input->method()) === 'POST')
		{
			$keberangkatan_id = (int) $this->input->post('id');
			$status           = $this->input->post('status', TRUE);

			if ($this->keberangkatan_model->update_status_for_admin($keberangkatan_id, $this->current_user_id, $status))
			{
				$this->set_flash_alert('success', 'Status keberangkatan berhasil diperbarui.', TRUE);
			}
			else
			{
				$this->set_flash_alert('danger', 'Gagal memperbarui status keberangkatan.', TRUE);
			}

			redirect('admin/inbox');
			return;
		}

		$data['konfirmasi']      = $this->keberangkatan_model->get_pending_for_admin($this->current_user_id);
		$data['load_profil_css'] = TRUE;
		$this->render_admin('admin/inbox', $data);
	}

	public function pesan()
	{
		$keberangkatan_id = (int) $this->input->get('id');
		$keterangan       = $this->keberangkatan_model->get_for_admin_by_id($keberangkatan_id, $this->current_user_id);

		if ( ! $keterangan)
		{
			$this->set_flash_alert('danger', 'Data keberangkatan tidak ditemukan.');
			redirect('admin/inbox');
			return;
		}

		$hydrated = $this->keberangkatan_model->hydrate_crew_lists(array($keterangan), $this->member_model);
		$data['keterangan'] = $hydrated[0];

		$this->render_admin('admin/pesan', $data);
	}

	public function cek_profile()
	{
		$this->render_admin('admin/cek_profile', array('load_profil_css' => TRUE));
	}

	public function edit_profile()
	{
		if (strtoupper($this->input->method()) !== 'POST')
		{
			$this->render_admin('admin/edit_profile', array('load_profil_css' => TRUE));
			return;
		}

		$this->form_validation->set_rules('nama', 'Nama', 'trim|required');
		$this->form_validation->set_rules('status', 'Status', 'trim|required');
		$this->form_validation->set_rules('agama', 'Agama', 'trim|required');
		$this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
		$this->form_validation->set_rules('negara', 'Negara', 'trim|required');
		$this->form_validation->set_rules('no_hp', 'No. HP/Telp', 'trim|required|max_length[12]');

		$password = $this->input->post('password');
		if ($password !== '' && $password !== NULL)
		{
			$this->form_validation->set_rules('password', 'Kata Sandi', 'trim|min_length[4]|matches[password1]');
			$this->form_validation->set_rules('password1', 'Konfirmasi Kata Sandi', 'trim|required|matches[password]');
		}

		if ($this->form_validation->run() === FALSE)
		{
			$this->render_admin('admin/edit_profile', array('load_profil_css' => TRUE));
			return;
		}

		$upload = $this->handle_image_upload('foto', './assets/profil', $this->current_user['gambar']);
		if ( ! $upload['ok'])
		{
			$this->set_flash_alert('danger', 'Unggah foto gagal: ' . $upload['error']);
			$this->render_admin('admin/edit_profile', array('load_profil_css' => TRUE));
			return;
		}

		$update_data = array(
			'nama'      => $this->input->post('nama', TRUE),
			'agama'     => $this->input->post('agama', TRUE),
			'status'    => $this->input->post('status', TRUE),
			'no_hp'     => $this->input->post('no_hp', TRUE),
			'alamat'    => $this->input->post('alamat', TRUE),
			'negara'    => $this->input->post('negara', TRUE),
			'kode_pos'  => (int) $this->input->post('kode_pos', TRUE),
			'gambar'    => $upload['filename'],
			'deskripsi' => $this->input->post('deskripsi', TRUE),
		);

		if ($password !== '' && $password !== NULL)
		{
			$update_data['password'] = password_hash($password, PASSWORD_DEFAULT);
		}

		$this->user_model->update_by_id($this->current_user_id, $update_data);
		$this->set_flash_alert('success', 'Profil berhasil diperbarui.', TRUE);
		redirect('admin/cek_profile');
	}

	public function delete()
	{
		$this->require_post('admin/member');

		$relation_id = (int) $this->input->post('id');
		if ($relation_id > 0)
		{
			$this->user_model->remove_managed_member($relation_id, $this->current_user_id);
			$this->set_flash_alert('danger', 'Anggota berhasil dihapus dari daftar.', TRUE);
		}

		redirect('admin/member');
	}
}
