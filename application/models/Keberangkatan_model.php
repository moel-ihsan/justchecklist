<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Keberangkatan_model extends CI_Model
{
	/** @var array<int, string> */
	const DELAY_REASONS = array(
		'cuaca buruk',
		'hasil tangkapan belum mencapai target',
		'kapal rusak',
	);

	/** @var array<int, string> */
	const MONTHS_EN = array(
		'January', 'February', 'March', 'April', 'May', 'June',
		'July', 'August', 'September', 'October', 'November', 'December',
	);

	public function get_all()
	{
		return $this->db
			->order_by('id', 'ASC')
			->get('keberangkatan')
			->result();
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('keberangkatan', array('id' => (int) $id))->row();
	}

	public function get_by_kapal($id_kapal, $only_completed = NULL)
	{
		$this->db->where('id_kapal', (int) $id_kapal);
		if ($only_completed === TRUE)
		{
			$this->db->where('keterangan !=', '');
		}
		elseif ($only_completed === FALSE)
		{
			$this->db->where('keterangan', '');
		}

		return $this->db
			->order_by('id', 'ASC')
			->get('keberangkatan')
			->result();
	}

	public function get_latest_by_kapal($id_kapal)
	{
		return $this->db
			->where('id_kapal', (int) $id_kapal)
			->order_by('id', 'DESC')
			->limit(1)
			->get('keberangkatan')
			->row();
	}

	public function count_pending_for_admin($admin_id)
	{
		return (int) $this->db
			->from('keberangkatan')
			->join('anggota', 'anggota.member_id = keberangkatan.user_id', 'inner')
			->where('anggota.admin_id', (int) $admin_id)
			->where('keberangkatan.status', 'dalam proses')
			->count_all_results();
	}

	public function get_pending_for_admin($admin_id)
	{
		return $this->db
			->select('keberangkatan.*')
			->from('keberangkatan')
			->join('anggota', 'anggota.member_id = keberangkatan.user_id', 'inner')
			->where('anggota.admin_id', (int) $admin_id)
			->where('keberangkatan.status', 'dalam proses')
			->order_by('keberangkatan.id', 'ASC')
			->get()
			->result();
	}

	public function get_for_admin_by_id($keberangkatan_id, $admin_id)
	{
		return $this->db
			->select('keberangkatan.*')
			->from('keberangkatan')
			->join('anggota', 'anggota.member_id = keberangkatan.user_id', 'inner')
			->where('anggota.admin_id', (int) $admin_id)
			->where('keberangkatan.id', (int) $keberangkatan_id)
			->get()
			->row();
	}

	/**
	 * Attach resolved crew objects (`crew_list`) onto each departure row in a single query.
	 *
	 * @param array       $departures
	 * @param Member_model $member_model
	 * @return array
	 */
	public function hydrate_crew_lists($departures, $member_model)
	{
		$all_ids = array();
		foreach ($departures as $row)
		{
			$decoded = json_decode((string) $row->anggota, TRUE);
			if (is_array($decoded))
			{
				foreach ($decoded as $crew_id)
				{
					$all_ids[] = (int) $crew_id;
				}
			}
		}

		$crew_map = $member_model->get_map_by_ids($all_ids);

		foreach ($departures as $row)
		{
			$row->crew_list = array();
			$decoded = json_decode((string) $row->anggota, TRUE);
			if (is_array($decoded))
			{
				foreach ($decoded as $crew_id)
				{
					$cid = (int) $crew_id;
					if (isset($crew_map[$cid]))
					{
						$row->crew_list[] = $crew_map[$cid];
					}
				}
			}
		}

		return $departures;
	}

	/**
	 * Insert a new departure and increment monthly sailing counter.
	 *
	 * @param array $data
	 * @return int Inserted departure ID
	 */
	public function create_departure($data)
	{
		$this->db->insert('keberangkatan', $data);
		$insert_id = (int) $this->db->insert_id();

		$timestamp = strtotime($data['keberangkatan']);
		if ($timestamp !== FALSE)
		{
			$bulan = date('F', $timestamp);
			// Handle legacy typo 'maret' in existing SQL dump
			$this->db->where_in('bulan', $bulan === 'March' ? array('March', 'maret') : array($bulan));
			$row = $this->db->get('nelayan_berlayar')->row_array();
			if ($row)
			{
				$this->db->set('jumlah_user_berlayar', ((int) $row['jumlah_user_berlayar']) + 1);
				$this->db->where('id', (int) $row['id']);
				$this->db->update('nelayan_berlayar');
			}
		}

		return $insert_id;
	}

	public function update_status_for_admin($keberangkatan_id, $admin_id, $status)
	{
		if ( ! in_array($status, array('diterima', 'ditolak'), TRUE))
		{
			return FALSE;
		}

		$record = $this->get_for_admin_by_id($keberangkatan_id, $admin_id);
		if ( ! $record)
		{
			return FALSE;
		}

		$this->db->set('status', $status);
		$this->db->where('id', (int) $keberangkatan_id);
		return $this->db->update('keberangkatan');
	}

	public function confirm_on_time($keberangkatan_id, $user_id)
	{
		$record = $this->db->get_where('keberangkatan', array(
			'id'      => (int) $keberangkatan_id,
			'user_id' => (int) $user_id,
			'status'  => 'diterima',
		))->row();

		if ( ! $record)
		{
			return FALSE;
		}

		$now = time();
		$this->db->where('id', (int) $keberangkatan_id);
		return $this->db->update('keberangkatan', array(
			'waktu_konfirmasi' => date('Y-m-d H:i:s', $now),
			'waktu'            => date('m/d/Y', $now),
			'keterangan'       => 'On Time',
		));
	}

	public function confirm_late($keberangkatan_id, $user_id, $reason)
	{
		if ( ! in_array($reason, self::DELAY_REASONS, TRUE))
		{
			return FALSE;
		}

		$record = $this->db->get_where('keberangkatan', array(
			'id'      => (int) $keberangkatan_id,
			'user_id' => (int) $user_id,
			'status'  => 'diterima',
		))->row();

		if ( ! $record)
		{
			return FALSE;
		}

		$now = time();
		$this->db->where('id', (int) $keberangkatan_id);
		$this->db->update('keberangkatan', array(
			'waktu_konfirmasi' => date('Y-m-d H:i:s', $now),
			'waktu'            => date('m/d/Y', $now),
			'keterangan'       => 'Terlambat',
		));

		$bulan = date('F', $now);
		$row = $this->db->get_where('keterlambatan', array(
			'bulan'                => $bulan,
			'alasan_keterlambatan' => $reason,
		))->row_array();

		if ($row)
		{
			$this->db->set('jumlah_keterlambatan', ((int) $row['jumlah_keterlambatan']) + 1);
			$this->db->where('id', (int) $row['id']);
			$this->db->update('keterlambatan');
		}

		return TRUE;
	}

	public function delete_rejected_for_user($keberangkatan_id, $user_id)
	{
		$this->db->where('id', (int) $keberangkatan_id);
		$this->db->where('user_id', (int) $user_id);
		$this->db->where('status', 'ditolak');
		return $this->db->delete('keberangkatan');
	}

	/**
	 * Build dashboard statistics using ONLY_FULL_GROUP_BY-safe queries.
	 *
	 * @return array
	 */
	public function get_dashboard_stats()
	{
		$sailing_rows = $this->db
			->order_by('id', 'ASC')
			->get('nelayan_berlayar')
			->result();

		$bulan_labels = array();
		$jumlah_nelayan_berlayar = array();
		$total_keberangkatan = 0;

		foreach ($sailing_rows as $row)
		{
			$bulan_labels[]            = $row->bulan;
			$jumlah_nelayan_berlayar[] = (int) $row->jumlah_user_berlayar;
			$total_keberangkatan      += (int) $row->jumlah_user_berlayar;
		}

		$delay_rows = $this->db
			->select('alasan_keterlambatan, bulan, SUM(jumlah_keterlambatan) AS total_delay')
			->from('keterlambatan')
			->where_in('alasan_keterlambatan', self::DELAY_REASONS)
			->group_by(array('alasan_keterlambatan', 'bulan'))
			->get()
			->result();

		$delay_lookup = array();
		foreach ($delay_rows as $row)
		{
			$delay_lookup[$row->alasan_keterlambatan][$row->bulan] = (int) $row->total_delay;
		}

		$jumlah_keterlambatan = array();
		$total_keterlambatan  = 0;

		foreach (self::DELAY_REASONS as $index => $reason)
		{
			$series = array();
			foreach (self::MONTHS_EN as $month)
			{
				$count = isset($delay_lookup[$reason][$month]) ? $delay_lookup[$reason][$month] : 0;
				$series[] = $count;
				$total_keterlambatan += $count;
			}
			$jumlah_keterlambatan[$index] = $series;
		}

		return array(
			'bulan'                   => $bulan_labels,
			'jumlah_nelayan_berlayar' => $jumlah_nelayan_berlayar,
			'total_keberangkatan'     => $total_keberangkatan,
			'jumlah_keterlambatan'    => $jumlah_keterlambatan,
			'total_keterlambatan'     => $total_keterlambatan,
			'keberangkatan'           => $this->get_all(),
		);
	}
}
