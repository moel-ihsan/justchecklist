<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
	public function get_by_id($id)
	{
		return $this->db->get_where('users', array('id' => (int) $id))->row_array();
	}

	public function get_by_email($email)
	{
		return $this->db->get_where('users', array('email' => $email))->row_array();
	}

	public function find_member_by_name($nama)
	{
		return $this->db->get_where('users', array(
			'nama' => $nama,
			'role' => '2',
		))->row();
	}

	public function create($data)
	{
		return $this->db->insert('users', $data);
	}

	/**
	 * Compute the next unique ID Kapal across users and keberangkatan tables.
	 *
	 * @return int
	 */
	public function get_next_id_kapal()
	{
		$u_row = $this->db->select_max('id_kapal', 'max_id')->get('users')->row();
		$k_row = $this->db->select_max('id_kapal', 'max_id')->get('keberangkatan')->row();
		$u_max = $u_row && $u_row->max_id !== NULL ? (int) $u_row->max_id : 0;
		$k_max = $k_row && $k_row->max_id !== NULL ? (int) $k_row->max_id : 0;

		return max($u_max, $k_max) + 1;
	}

	/**
	 * Compute the next unique ID Pelabuhan from users table.
	 *
	 * @return int
	 */
	public function get_next_id_pelabuhan()
	{
		$row = $this->db->select_max('id_pelabuhan', 'max_id')->get('users')->row();
		$max = $row && $row->max_id !== NULL ? (int) $row->max_id : 0;

		return $max + 1;
	}

	public function update_by_id($id, $data)
	{
		$this->db->where('id', (int) $id);
		return $this->db->update('users', $data);
	}

	/**
	 * Get all boat-owner members managed by an admin (single JOIN query, no N+1).
	 *
	 * @param int $admin_id
	 * @return array
	 */
	public function get_managed_members($admin_id)
	{
		return $this->db
			->select('anggota.id AS relation_id, anggota.member_id, users.id, users.nama, users.email, users.alamat, users.no_hp, users.id_kapal, users.status, users.agama, users.negara, users.kode_pos, users.deskripsi, users.gambar')
			->from('anggota')
			->join('users', 'users.id = anggota.member_id', 'inner')
			->where('anggota.admin_id', (int) $admin_id)
			->order_by('anggota.id', 'ASC')
			->get()
			->result();
	}

	/**
	 * Get all boat-owner members (role = 2) not yet managed by this admin.
	 *
	 * @param int $admin_id
	 * @return array
	 */
	public function get_unmanaged_members($admin_id)
	{
		$managed_ids = $this->get_managed_member_ids($admin_id);

		$this->db
			->select('id, nama, email, id_kapal')
			->from('users')
			->where('role', '2');

		if ( ! empty($managed_ids))
		{
			$this->db->where_not_in('id', $managed_ids);
		}

		return $this->db
			->order_by('nama', 'ASC')
			->get()
			->result();
	}

	public function get_managed_member_ids($admin_id)
	{
		$rows = $this->db
			->select('member_id')
			->from('anggota')
			->where('admin_id', (int) $admin_id)
			->get()
			->result();

		$ids = array();
		foreach ($rows as $row)
		{
			$ids[] = (int) $row->member_id;
		}
		return $ids;
	}

	public function is_member_managed_by_admin($admin_id, $member_id)
	{
		return $this->db->get_where('anggota', array(
			'admin_id'  => (int) $admin_id,
			'member_id' => (int) $member_id,
		))->num_rows() > 0;
	}

	public function add_managed_member($admin_id, $member_id)
	{
		return $this->db->insert('anggota', array(
			'admin_id'  => (int) $admin_id,
			'member_id' => (int) $member_id,
		));
	}

	public function remove_managed_member($relation_id, $admin_id)
	{
		$this->db->where('id', (int) $relation_id);
		$this->db->where('admin_id', (int) $admin_id);
		return $this->db->delete('anggota');
	}

	/**
	 * Count total fishermen under an admin (each managed captain + their crew in tb_member).
	 *
	 * @param int $admin_id
	 * @return int
	 */
	public function count_fishermen_for_admin($admin_id)
	{
		$member_ids = $this->get_managed_member_ids($admin_id);
		if (empty($member_ids))
		{
			return 0;
		}

		$crew_count = (int) $this->db
			->where_in('id_member', $member_ids)
			->count_all_results('tb_member');

		return count($member_ids) + $crew_count;
	}
}
