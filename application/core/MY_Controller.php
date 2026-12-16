<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Base controller with shared helpers for flash alerts, POST enforcement,
 * and safe image uploads.
 */
class MY_Controller extends CI_Controller
{
	/** @var int|null */
	protected $current_user_id = NULL;

	/** @var array|null */
	protected $current_user = NULL;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model', 'user_model');

		if (isset($this->form_validation))
		{
			$this->form_validation->set_message('required', '{field} wajib diisi.');
			$this->form_validation->set_message('valid_email', '{field} harus berupa alamat email yang valid.');
			$this->form_validation->set_message('min_length', '{field} minimal harus terdiri dari {param} karakter.');
			$this->form_validation->set_message('max_length', '{field} maksimal terdiri dari {param} karakter.');
			$this->form_validation->set_message('matches', '{field} tidak cocok dengan {param}.');
			$this->form_validation->set_message('integer', '{field} harus berupa angka bulat.');
			$this->form_validation->set_message('numeric', '{field} harus berupa angka.');
			$this->form_validation->set_message('is_unique', '{field} sudah terdaftar.');
		}
	}

	/**
	 * Set a semantic alert flash message with icon, close button, and optional auto-dismiss.
	 *
	 * @param string    $type         Alert variant (success, danger, info, warning)
	 * @param string    $message      Plain text message (escaped automatically)
	 * @param bool      $dismissible  Whether to render a dismiss button (default TRUE)
	 * @param bool|null $auto_dismiss Auto-dismiss after 5s (defaults to TRUE for success/info, FALSE for danger/warning)
	 */
	protected function set_flash_alert($type, $message, $dismissible = TRUE, $auto_dismiss = NULL)
	{
		$icon_map = array(
			'success' => 'check-circle',
			'danger'  => 'x-circle',
			'warning' => 'alert-circle',
			'info'    => 'info',
		);

		$safe_type = isset($icon_map[$type]) ? $type : 'info';
		$safe_msg  = html_escape($message);
		$role      = in_array($safe_type, array('danger', 'warning'), TRUE) ? 'alert' : 'status';

		if ($auto_dismiss === NULL)
		{
			$auto_dismiss = in_array($safe_type, array('success', 'info'), TRUE);
		}

		$icon_html = function_exists('jcl_icon')
			? '<span class="jcl-alert-icon" aria-hidden="true">' . jcl_icon($icon_map[$safe_type], 18) . '</span>'
			: '';

		$close_icon = function_exists('jcl_icon') ? jcl_icon('x', 16) : '<span aria-hidden="true">&times;</span>';
		$close_html = $dismissible
			? '<button type="button" class="jcl-alert-close" data-dismiss="alert" aria-label="Tutup">' . $close_icon . '</button>'
			: '';

		$auto_attr = $auto_dismiss ? ' data-auto-dismiss="5000"' : '';

		$html = '<div class="alert alert-' . $safe_type . ' jcl-alert fade show" role="' . $role . '"' . $auto_attr . '>'
			. $icon_html
			. '<span class="jcl-alert-text">' . $safe_msg . '</span>'
			. $close_html
			. '</div>';

		$this->session->set_flashdata('message', $html);
	}

	/**
	 * Enforce POST requests on state-changing endpoints.
	 *
	 * @param string $fallback_uri
	 */
	protected function require_post($fallback_uri)
	{
		if (strtoupper($this->input->method()) !== 'POST')
		{
			redirect($fallback_uri);
			exit;
		}
	}

	/**
	 * Handle optional image upload safely without calling die().
	 *
	 * @param string $field_name  File input name
	 * @param string $upload_path Destination folder
	 * @param string $fallback    Existing filename to keep if no file uploaded
	 * @return array{ok:bool, filename:string, error:string}
	 */
	protected function handle_image_upload($field_name, $upload_path, $fallback = 'default-avatar.png')
	{
		if (empty($_FILES[$field_name]['name']))
		{
			return array('ok' => TRUE, 'filename' => $fallback, 'error' => '');
		}

		$config = array(
			'upload_path'   => $upload_path,
			'allowed_types' => 'jpg|jpeg|png|gif',
			'max_size'      => 2048,
			'encrypt_name'  => TRUE,
		);

		$this->load->library('upload');
		$this->upload->initialize($config);

		if ( ! $this->upload->do_upload($field_name))
		{
			return array(
				'ok'       => FALSE,
				'filename' => $fallback,
				'error'    => strip_tags($this->upload->display_errors('', '')),
			);
		}

		return array(
			'ok'       => TRUE,
			'filename' => $this->upload->data('file_name'),
			'error'    => '',
		);
	}

	/**
	 * Ensure the visitor is logged in and matches the required role.
	 *
	 * @param int $required_role 1 = Admin, 2 = Member
	 */
	protected function enforce_role($required_role)
	{
		$user_id = (int) $this->session->userdata('id');
		$role    = (int) $this->session->userdata('role');

		if ($user_id <= 0 || $this->session->userdata('status') !== 'logged_in')
		{
			$this->set_flash_alert('warning', 'Silakan masuk terlebih dahulu');
			redirect('landing/login');
			exit;
		}

		if ($role !== (int) $required_role)
		{
			redirect($role === 1 ? 'admin/index' : 'home/index');
			exit;
		}

		$user = $this->user_model->get_by_id($user_id);
		if ( ! $user)
		{
			$this->session->sess_destroy();
			redirect('landing/login');
			exit;
		}

		$this->current_user_id = $user_id;
		$this->current_user    = $user;
	}
}

/**
 * Base controller for Admin (Harbor Authority, role = 1).
 */
class Admin_Controller extends MY_Controller
{
	/** @var int */
	protected $inbox_count = 0;

	public function __construct()
	{
		parent::__construct();
		$this->enforce_role(1);
		$this->load->model('Keberangkatan_model', 'keberangkatan_model');
		$this->inbox_count = $this->keberangkatan_model->count_pending_for_admin($this->current_user_id);
	}

	/**
	 * Render an admin view wrapped in admin header and footer.
	 *
	 * @param string $view
	 * @param array  $data
	 */
	protected function render_admin($view, $data = array())
	{
		$data['user']              = $this->current_user;
		$data['inbox']             = $this->inbox_count;
		$data['invitable_members'] = $this->user_model->get_unmanaged_members($this->current_user_id);

		$this->load->view('templates/admin/header', $data);
		$this->load->view($view, $data);
		$this->load->view('templates/admin/footer', $data);
	}
}

/**
 * Base controller for Member (Boat Owner / Captain, role = 2).
 */
class Member_Controller extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->enforce_role(2);
	}

	/**
	 * Render a member view wrapped in member header and footer.
	 *
	 * @param string $view
	 * @param array  $data
	 */
	protected function render_member($view, $data = array())
	{
		$data['user'] = $this->current_user;

		$this->load->view('templates/member/header', $data);
		$this->load->view($view, $data);
		$this->load->view('templates/member/footer', $data);
	}
}
