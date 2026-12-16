<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * UI helpers: cache-busted asset URLs, SVG icons, status badges, Indonesian dates, and safe field display.
 */

if ( ! function_exists('jcl_asset'))
{
	/**
	 * Build a cache-busted asset URL using file modification time.
	 *
	 * @param string $relative_path Path relative to document root (e.g. 'assets/css/style.css')
	 * @return string
	 */
	function jcl_asset($relative_path)
	{
		$clean = ltrim((string) $relative_path, '/');
		$full  = FCPATH . $clean;
		$ver   = is_file($full) ? (string) filemtime($full) : '1';
		return base_url($clean) . '?v=' . $ver;
	}
}

if ( ! function_exists('jcl_icon'))
{
	/**
	 * Render a consistent 1.5px-stroke Lucide-style inline SVG icon.
	 *
	 * @param string $name  Icon identifier
	 * @param int    $size  Pixel width & height (default 18)
	 * @param string $class Extra CSS class names
	 * @return string
	 */
	function jcl_icon($name, $size = 18, $class = '')
	{
		$paths = array(
			'home'         => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5"/><path d="M9 21v-6h6v6"/>',
			'users'        => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
			'user-plus'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>',
			'inbox'        => '<polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
			'user'         => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
			'log-out'      => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
			'log-in'       => '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>',
			'calendar'     => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
			'map-pin'      => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
			'history'      => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>',
			'ship'         => '<path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/><path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/><path d="M12 10v4"/><path d="M12 2v3"/>',
			'clock'        => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
			'mail'         => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
			'lock'         => '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
			'phone'        => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
			'key'          => '<circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/>',
			'building'     => '<rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>',
			'plus'         => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
			'printer'      => '<polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
			'pencil'       => '<path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/>',
			'trash'        => '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/>',
			'check-circle' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
			'x-circle'     => '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>',
			'alert-circle' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>',
			'info'         => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
			'x'            => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
			'arrow-left'   => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
			'arrow-right'  => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
			'upload'       => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>',
			'eye'          => '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
			'shield'       => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
			'menu'         => '<line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/>',
		);

		$svg_body = isset($paths[$name]) ? $paths[$name] : '';
		$sz       = (int) $size;
		$cls      = trim('jcl-icon ' . $class);

		return '<svg class="' . html_escape($cls) . '" width="' . $sz . '" height="' . $sz
			. '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"'
			. ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
			. $svg_body . '</svg>';
	}
}

if ( ! function_exists('jcl_status_badge'))
{
	/**
	 * Render operational status badge (semantic line icon + readable label).
	 *
	 * @param string $status Raw database status or arrival label
	 * @return string
	 */
	function jcl_status_badge($status)
	{
		$key = strtolower(trim((string) $status));

		$map = array(
			'diterima'     => array('label' => 'Diterima', 'variant' => 'success', 'icon' => 'check-circle'),
			'on time'      => array('label' => 'Tepat Waktu', 'variant' => 'success', 'icon' => 'check-circle'),
			'tepat waktu'  => array('label' => 'Tepat Waktu', 'variant' => 'success', 'icon' => 'check-circle'),
			'dalam proses' => array('label' => 'Dalam Proses', 'variant' => 'warning', 'icon' => 'clock'),
			'ditolak'      => array('label' => 'Ditolak', 'variant' => 'danger', 'icon' => 'x-circle'),
			'terlambat'    => array('label' => 'Terlambat', 'variant' => 'danger', 'icon' => 'alert-circle'),
		);

		if (isset($map[$key]))
		{
			$label   = $map[$key]['label'];
			$variant = $map[$key]['variant'];
			$icon    = $map[$key]['icon'];
		}
		else
		{
			$label   = $status !== '' ? (string) $status : '-';
			$variant = 'neutral';
			$icon    = '';
		}

		$icon_html = $icon !== '' ? jcl_icon($icon, 13) : '';

		return '<span class="jcl-status jcl-status--' . $variant . '">'
			. $icon_html
			. '<span>' . html_escape($label) . '</span>'
			. '</span>';
	}
}

if ( ! function_exists('jcl_date_id'))
{
	/**
	 * Format date/datetime cleanly in Indonesian short months (e.g. "06 Mei 2019").
	 *
	 * @param string $date_str
	 * @param bool   $with_time
	 * @return string
	 */
	function jcl_date_id($date_str, $with_time = FALSE)
	{
		$raw = trim((string) $date_str);
		if ($raw === '' || $raw === '0000-00-00' || $raw === '0000-00-00 00:00:00')
		{
			return '-';
		}

		$ts = strtotime($raw);
		if ($ts === FALSE)
		{
			return html_escape($raw);
		}

		$months = array(
			1  => 'Jan',
			2  => 'Feb',
			3  => 'Mar',
			4  => 'Apr',
			5  => 'Mei',
			6  => 'Jun',
			7  => 'Jul',
			8  => 'Agu',
			9  => 'Sep',
			10 => 'Okt',
			11 => 'Nov',
			12 => 'Des',
		);

		$day   = date('d', $ts);
		$month = $months[(int) date('n', $ts)];
		$year  = date('Y', $ts);

		if ($with_time)
		{
			return date('H:i', $ts) . ', ' . $day . ' ' . $month . ' ' . $year;
		}

		return $day . ' ' . $month . ' ' . $year;
	}
}

if ( ! function_exists('jcl_field_value'))
{
	/**
	 * Format an optional profile/crew text field, replacing legacy "kosong"/0 placeholders.
	 *
	 * @param mixed  $value
	 * @param string $fallback
	 * @return string Safe HTML output
	 */
	function jcl_field_value($value, $fallback = 'Belum diisi')
	{
		$str = trim((string) $value);
		if ($str === '' || strtolower($str) === 'kosong' || $str === '0')
		{
			return '<span class="text-muted font-weight-normal">' . html_escape($fallback) . '</span>';
		}

		return html_escape($str);
	}
}

if ( ! function_exists('jcl_input_value'))
{
	/**
	 * Clean legacy "kosong"/0 placeholders before pre-filling edit form inputs.
	 *
	 * @param mixed $value
	 * @return string
	 */
	function jcl_input_value($value)
	{
		$str = trim((string) $value);
		if ($str === '' || strtolower($str) === 'kosong' || $str === '0')
		{
			return '';
		}

		return $str;
	}
}

if ( ! function_exists('jcl_ref_options'))
{
	/**
	 * Load a named reference option list from application/config/reference_options.php.
	 *
	 * @param string $key Config key (e.g. 'jcl_ref_agama')
	 * @return array
	 */
	function jcl_ref_options($key)
	{
		$ci = &get_instance();
		$ci->config->load('reference_options', FALSE, TRUE);
		$items = $ci->config->item($key);
		return is_array($items) ? $items : array();
	}
}

if ( ! function_exists('jcl_select_options'))
{
	/**
	 * Render <option> tags with an empty disabled placeholder and backward-compatible
	 * matching for legacy DB values (case-insensitive + common aliases like "belum nikah").
	 *
	 * @param array  $options     Indexed list of labels or associative value => label array
	 * @param mixed  $selected    Current saved or POSTed value
	 * @param string $placeholder Empty placeholder option label
	 * @return string
	 */
	function jcl_select_options($options, $selected = '', $placeholder = 'Pilih salah satu')
	{
		$clean = jcl_input_value($selected);
		$lower = strtolower($clean);

		$aliases = array(
			'belum nikah' => 'belum menikah',
			'nikah'       => 'menikah',
			'kawin'       => 'menikah',
			'belum kawin' => 'belum menikah',
			'lampulo'     => 'pps kutaraja (lampulo)',
		);
		$normalized_selected = isset($aliases[$lower]) ? $aliases[$lower] : $lower;

		$is_assoc = array_keys($options) !== range(0, count($options) - 1);
		$matched  = FALSE;
		$html     = '';

		$opts_html = '';
		foreach ($options as $key => $label)
		{
			$val = $is_assoc ? (string) $key : (string) $label;
			$is_sel = ($normalized_selected !== '' && (strtolower($val) === $normalized_selected || strtolower((string) $label) === $normalized_selected));
			if ($is_sel)
			{
				$matched = TRUE;
			}
			$opts_html .= '<option value="' . html_escape($val) . '"' . ($is_sel ? ' selected' : '') . '>'
				. html_escape((string) $label) . '</option>';
		}

		// Preserve any unexpected legacy custom value so editing never silently drops data
		if ($clean !== '' && ! $matched)
		{
			$opts_html = '<option value="' . html_escape($clean) . '" selected>' . html_escape($clean) . '</option>' . $opts_html;
			$matched = TRUE;
		}

		$html .= '<option value="" disabled' . ($matched ? '' : ' selected') . '>' . html_escape($placeholder) . '</option>';
		$html .= $opts_html;

		return $html;
	}
}

if ( ! function_exists('jcl_nav_active_attrs'))
{
	/**
	 * Return active class and aria-current="page" if current route matches.
	 *
	 * @param string       $controller Expected URI segment 1
	 * @param string|array $methods    Expected URI segment 2 (empty string matches index/empty)
	 * @return string
	 */
	function jcl_nav_active_attrs($controller, $methods = array(''))
	{
		$ci   = &get_instance();
		$seg1 = strtolower((string) $ci->uri->segment(1));
		$seg2 = strtolower((string) $ci->uri->segment(2));

		if ($seg1 !== strtolower($controller))
		{
			return '';
		}

		$allowed = is_array($methods) ? $methods : array($methods);
		foreach ($allowed as $m)
		{
			if ($seg2 === strtolower((string) $m))
			{
				return ' active" aria-current="page';
			}
		}

		return '';
	}
}
