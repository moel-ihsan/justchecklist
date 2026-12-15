<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Member_model extends CI_Model
{
	public function get_by_owner($owner_id)
	{
		return $this->db
			->where('id_member', (int) $owner_id)
			->order_by('id', 'ASC')
			->get('tb_member')
			->result_array();
	}

	public function get_objects_by_owner($owner_id)
	{
		return $this->db
			->where('id_member', (int) $owner_id)
			->order_by('id', 'ASC')
			->get('tb_member')
			->result();
	}

	public function get_by_id_for_owner($crew_id, $owner_id)
	{
		return $this->db->get_where('tb_member', array(
			'id'        => (int) $crew_id,
			'id_member' => (int) $owner_id,
		))->row_array();
	}

	/**
	 * Batch-fetch crew records indexed by crew id (eliminates N+1 queries).
	 *
	 * @param array $ids
	 * @return array<int, object>
	 */
	public function get_map_by_ids($ids)
	{
		$clean_ids = array();
		foreach ((array) $ids as $id)
		{
			$int_id = (int) $id;
			if ($int_id > 0)
			{
				$clean_ids[$int_id] = $int_id;
			}
		}

		if (empty($clean_ids))
		{
			return array();
		}

		$rows = $this->db
			->where_in('id', array_values($clean_ids))
			->get('tb_member')
			->result();

		$map = array();
		foreach ($rows as $row)
		{
			$map[(int) $row->id] = $row;
		}
		return $map;
	}

	public function count_by_owner($owner_id)
	{
		return (int) $this->db
			->where('id_member', (int) $owner_id)
			->count_all_results('tb_member');
	}

	public function create($data)
	{
		return $this->db->insert('tb_member', $data);
	}

	public function update_for_owner($crew_id, $owner_id, $data)
	{
		$this->db->where('id', (int) $crew_id);
		$this->db->where('id_member', (int) $owner_id);
		return $this->db->update('tb_member', $data);
	}

	public function delete_for_owner($crew_id, $owner_id)
	{
		$this->db->where('id', (int) $crew_id);
		$this->db->where('id_member', (int) $owner_id);
		return $this->db->delete('tb_member');
	}
}
