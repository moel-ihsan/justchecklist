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
