<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends Member_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Member_model', 'member_model');
		$this->load->model('Keberangkatan_model', 'keberangkatan_model');
	}

	public function index()
	{
		$data = $this->keberangkatan_model->get_dashboard_stats();
		$data['total_nelayan'] = $this->member_model->count_by_owner($this->current_user_id) + 1;

		$this->render_member('member/index', $data);
	}

	public function welcome()
	{
		$this->render_member('member/welcome');
	}

	public function member()
	{
		$data['tb_member']       = $this->member_model->get_by_owner($this->current_user_id);
		$data['load_profil_css'] = TRUE;
		$this->render_member('member/member', $data);
	}

	public function berangkat()
	{
		$data['anggota'] = $this->member_model->get_objects_by_owner($this->current_user_id);
		$this->render_member('member/berangkat', $data);
	}

	public function insertBerangkat()
	{
		$this->require_post('home/berangkat');

		$keberangkatan = trim((string) $this->input->post('Keberangkatan', TRUE));
		$tiba          = trim((string) $this->input->post('Tiba', TRUE));
		$anggota_ikut  = $this->input->post('anggotaIkut');

		if ($keberangkatan === '' || $tiba === '')
		{
			$this->set_flash_alert('danger', 'Tanggal keberangkatan dan tiba wajib diisi.');
			redirect('home/berangkat');
			return;
		}

		$valid_crew_ids = array();
		if (is_array($anggota_ikut))
		{
			$owned_crew = $this->member_model->get_by_owner($this->current_user_id);
			$owned_ids  = array();
			foreach ($owned_crew as $crew)
			{
				$owned_ids[(int) $crew['id']] = TRUE;
			}
			foreach ($anggota_ikut as $cid)
			{
				$int_cid = (int) $cid;
				if (isset($owned_ids[$int_cid]))
				{
					$valid_crew_ids[] = (string) $int_cid;
				}
			}
		}

		if (empty($valid_crew_ids))
		{
			$this->set_flash_alert('danger', 'Pilih minimal satu anggota yang ikut berlayar.');
			redirect('home/berangkat');
			return;
		}

		$payload = array(
			'id_kapal'      => (int) $this->current_user['id_kapal'],
			'keberangkatan' => $keberangkatan,
			'tiba'          => $tiba,
			'anggota'       => json_encode($valid_crew_ids),
			'status'        => 'dalam proses',
			'keterangan'    => '',
			'waktu'         => '',
			'user_id'       => $this->current_user_id,
		);

		$insert_id = $this->keberangkatan_model->create_departure($payload);
		$this->session->set_flashdata('last_keberangkatan_id', $insert_id);
		redirect('home/preview');
	}

	public function preview()
	{
		$last_id   = (int) $this->session->flashdata('last_keberangkatan_id');
		$departure = $last_id > 0
			? $this->keberangkatan_model->get_by_id($last_id)
			: $this->keberangkatan_model->get_latest_by_kapal($this->current_user['id_kapal']);

		if ($departure && (int) $departure->id_kapal !== (int) $this->current_user['id_kapal'])
		{
			$departure = NULL;
		}

		if ($departure)
		{
			$hydrated = $this->keberangkatan_model->hydrate_crew_lists(array($departure), $this->member_model);
			$departure = $hydrated[0];
		}

		$data['departure'] = $departure;
		$this->render_member('member/preview', $data);
	}

	public function tiba()
	{
		if (strtoupper($this->input->method()) === 'POST')
		{
			$keberangkatan_id = (int) $this->input->post('id');
			if ($this->keberangkatan_model->confirm_on_time($keberangkatan_id, $this->current_user_id))
			{
				$this->set_flash_alert('success', 'Waktu tiba berhasil dikonfirmasi (Tepat Waktu).', TRUE);
			}
			else
			{
				$this->set_flash_alert('danger', 'Gagal mengonfirmasi waktu tiba.', TRUE);
			}
			redirect('home/tiba');
			return;
		}

		$rows = $this->keberangkatan_model->get_by_kapal($this->current_user['id_kapal'], FALSE);
		$data['keberangkatan'] = $this->keberangkatan_model->hydrate_crew_lists($rows, $this->member_model);

		$this->render_member('member/tiba', $data);
	}

	public function terlambat()
	{
		$this->require_post('home/tiba');

		$keberangkatan_id = (int) $this->input->post('id');
		$reason           = $this->input->post('keterangan', TRUE);

		if ($this->keberangkatan_model->confirm_late($keberangkatan_id, $this->current_user_id, $reason))
		{
			$this->set_flash_alert('info', 'Keterlambatan berhasil dikonfirmasi.', TRUE);
		}
		else
		{
			$this->set_flash_alert('danger', 'Pilih salah satu sebab keterlambatan yang valid.', TRUE);
		}

		redirect('home/tiba');
	}

	public function hapustiba()
	{
		$this->require_post('home/tiba');

		$keberangkatan_id = (int) $this->input->post('tolak');
		if ($keberangkatan_id > 0)
		{
			$this->keberangkatan_model->delete_rejected_for_user($keberangkatan_id, $this->current_user_id);
			$this->set_flash_alert('danger', 'Pengajuan ditolak berhasil dihapus.', TRUE);
		}

		redirect('home/tiba');
	}

	public function history()
	{
		$rows = $this->keberangkatan_model->get_by_kapal($this->current_user['id_kapal'], TRUE);
		$data['keberangkatan'] = $this->keberangkatan_model->hydrate_crew_lists($rows, $this->member_model);

		$this->render_member('member/history', $data);
	}

	public function cek_profile()
	{
		$this->render_member('member/cek_profile', array('load_profil_css' => TRUE));
	}

	public function edit_profile()
	{
		if (strtoupper($this->input->method()) !== 'POST')
		{
			$this->render_member('member/edit_profile', array('load_profil_css' => TRUE));
			return;
		}

		$this->form_validation->set_rules('nama', 'Nama', 'trim|required');
		$this->form_validation->set_rules('agama', 'Agama', 'trim|required');
		$this->form_validation->set_rules('no_hp', 'No. HP/Telp', 'trim|required|max_length[12]');
		$this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');

		$password = $this->input->post('password');
		if ($password !== '' && $password !== NULL)
		{
			$this->form_validation->set_rules('password', 'Kata Sandi', 'trim|min_length[4]|matches[password1]');
			$this->form_validation->set_rules('password1', 'Konfirmasi Kata Sandi', 'trim|required|matches[password]');
		}

		if ($this->form_validation->run() === FALSE)
		{
			$this->render_member('member/edit_profile', array('load_profil_css' => TRUE));
			return;
		}

		$upload = $this->handle_image_upload('foto', './assets/profil', $this->current_user['gambar']);
		if ( ! $upload['ok'])
		{
			$this->set_flash_alert('danger', 'Unggah foto gagal: ' . $upload['error']);
			$this->render_member('member/edit_profile', array('load_profil_css' => TRUE));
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
		redirect('home/cek_profile');
	}
}
