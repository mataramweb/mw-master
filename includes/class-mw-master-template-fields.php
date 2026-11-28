<?php


/**
 * Native meta box and REST registration for Template marketing fields.
 *
 * @package MW_Master
 */


defined('ABSPATH') || exit;

/**
 * Registers, renders, and saves Template fields.
 */
class MW_Master_Template_Fields {

	/**
	 * Singleton instance.
	 *
	 * @var self|null
	 */
	private static ?self $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return self
	 */
	public static function instance(): self {
		if (null === self::$instance) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action('init', array($this, 'register_meta'));
		add_action('add_meta_boxes', array($this, 'register_meta_box'));
		add_action('save_post_template', array($this, 'save'));
		add_filter('manage_template_posts_columns', array($this, 'columns'));
		add_action('manage_template_posts_custom_column', array($this, 'column_content'), 10, 2);
		add_filter('manage_edit-template_sortable_columns', array($this, 'sortable_columns'));
		add_action('pre_get_posts', array($this, 'admin_orderby'));
		add_filter('post_row_actions', array($this, 'row_actions'), 10, 2);
	}

	/**
	 * Field definitions.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function definitions(): array {
		return array(
			'mwt_tagline'    => array(
				'label'       => __('Tagline singkat', 'mw-master'),
				'type'        => 'text',
				'section'     => 'offer',
				'description' => __('Satu kalimat manfaat, tampil di kartu dan hero halaman detail. Contoh: “Website travel yang siap menerima pesanan.”', 'mw-master'),
				'placeholder' => 'Website travel yang siap menerima pesanan.',
			),
			'mwt_badge'      => array(
				'label'   => __('Label promosi', 'mw-master'),
				'type'    => 'select',
				'section' => 'offer',
				'options' => array(
					''              => __('Tanpa label', 'mw-master'),
					'populer'       => __('Populer', 'mw-master'),
					'baru'          => __('Baru', 'mw-master'),
					'nilai-terbaik' => __('Nilai terbaik', 'mw-master'),
					'rekomendasi'   => __('Rekomendasi', 'mw-master'),
					'sistem'        => __('Sistem', 'mw-master'),
				),
			),
			'mwt_price'      => array(
				'label'       => __('Harga (angka)', 'mw-master'),
				'type'        => 'number',
				'section'     => 'offer',
				'description' => __('Isi angka tanpa titik, contoh 500000. Dipakai untuk filter harga dan schema produk.', 'mw-master'),
				'placeholder' => '500000',
			),
			'mwt_price_label' => array(
				'label'       => __('Label harga', 'mw-master'),
				'type'        => 'text',
				'section'     => 'offer',
				'description' => __('Tampilan harga di kartu. Kosongkan untuk otomatis “Mulai Rp500.000”.', 'mw-master'),
				'placeholder' => 'Mulai Rp500.000',
			),
			'mwt_featured'   => array(
				'label'       => __('Tampilkan sebagai unggulan', 'mw-master'),
				'type'        => 'checkbox',
				'section'     => 'offer',
				'description' => __('Centang untuk memprioritaskan template ini di shortcode unggulan.', 'mw-master'),
			),
			'mwt_demo_url'   => array(
				'label'       => __('URL demo', 'mw-master'),
				'type'        => 'url',
				'section'     => 'links',
				'description' => __('Tautan demo langsung, contoh https://mwthemes.co.id/demo/mwtravel.', 'mw-master'),
				'placeholder' => 'https://mwthemes.co.id/demo/',
			),
			'mwt_buy_url'    => array(
				'label'       => __('URL pembelian', 'mw-master'),
				'type'        => 'url',
				'section'     => 'links',
				'description' => __('Halaman checkout/detail di mwthemes.co.id. UTM ditambahkan otomatis.', 'mw-master'),
				'placeholder' => 'https://mwthemes.co.id/wp-theme/',
			),
			'mwt_whatsapp'   => array(
				'label'       => __('Pesan WhatsApp (opsional)', 'mw-master'),
				'type'        => 'textarea',
				'section'     => 'links',
				'description' => __('Pesan yang terisi otomatis saat pengunjung menekan tombol konsultasi. Kosongkan untuk pesan default.', 'mw-master'),
				'rows'        => 3,
			),
			'mwt_version'    => array(
				'label'       => __('Versi', 'mw-master'),
				'type'        => 'text',
				'section'     => 'details',
				'placeholder' => '1.0.0',
			),
			'mwt_updated'    => array(
				'label'       => __('Terakhir diperbarui', 'mw-master'),
				'type'        => 'date',
				'section'     => 'details',
			),
			'mwt_pages'      => array(
				'label'       => __('Jumlah halaman', 'mw-master'),
				'type'        => 'number',
				'section'     => 'details',
				'placeholder' => '12',
			),
			'mwt_tech'       => array(
				'label'       => __('Teknologi', 'mw-master'),
				'type'        => 'text',
				'section'     => 'details',
				'description' => __('Pisahkan dengan koma. Contoh: WordPress, Elementor, WooCommerce.', 'mw-master'),
				'placeholder' => 'WordPress, Elementor',
			),
			'mwt_features'   => array(
				'label'       => __('Fitur utama', 'mw-master'),
				'type'        => 'textarea',
				'section'     => 'details',
				'description' => __('Satu fitur per baris. Tampil sebagai daftar centang di halaman detail.', 'mw-master'),
				'rows'        => 7,
				'placeholder' => "Halaman paket tour\nForm pemesanan WhatsApp\nGaleri destinasi",
			),
		);
	}

	/**
	 * Register fields in the REST API.
	 */
	public function register_meta(): void {
		foreach (self::definitions() as $key => $field) {
			$type = 'string';

			register_post_meta(
				'template',
				$key,
				array(
					'type'              => $type,
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => array($this, 'sanitize_value'),
					'auth_callback'     => static function () {
						return current_user_can('edit_posts');
					},
				)
			);
		}
	}

	/**
	 * Sanitize a submitted value by its field type.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public function sanitize_value($value): string {
		$value = is_scalar($value) ? (string) $value : '';

		return sanitize_text_field(wp_unslash($value));
	}

	/**
	 * Register the meta box.
	 */
	public function register_meta_box(): void {
		add_meta_box(
			'mwt-template-offer',
			__('Data Showcase Template', 'mw-master'),
			array($this, 'render_meta_box'),
			'template',
			'normal',
			'high'
		);
	}

	/**
	 * Render the meta box.
	 *
	 * @param \WP_Post $post Current post.
	 */
	public function render_meta_box(\WP_Post $post): void {
		wp_nonce_field('mwt_save_fields', 'mwt_fields_nonce');

		$sections = array(
			'offer'   => __('Penawaran', 'mw-master'),
			'links'   => __('Demo & Pembelian', 'mw-master'),
			'details' => __('Detail Produk', 'mw-master'),
		);

		foreach ($sections as $section_key => $section_label) {
			$section_fields = array_filter(
				self::definitions(),
				static function ($field) use ($section_key) {
					return $section_key === $field['section'];
				}
			);

			if (empty($section_fields)) {
				continue;
			}
			?>
			<h3 class="mwt-admin-section"><?php echo esc_html($section_label); ?></h3>
			<table class="form-table" role="presentation">
				<tbody>
				<?php foreach ($section_fields as $key => $field) : ?>
					<?php $value = (string) get_post_meta($post->ID, $key, true); ?>
					<tr>
						<th scope="row">
							<label for="mwt-field-<?php echo esc_attr($key); ?>"><?php echo esc_html($field['label']); ?></label>
						</th>
						<td>
							<?php $this->render_field($key, $field, $value); ?>
							<?php if (!empty($field['description'])) : ?>
								<p class="description"><?php echo esc_html($field['description']); ?></p>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<?php
		}
		?>
		<p class="description">
			<?php esc_html_e('Tip: gunakan excerpt untuk ringkasan 1–2 kalimat dan editor konten untuk cerita produk yang lebih lengkap.', 'mw-master'); ?>
		</p>
		<?php
	}

	/**
	 * Render a single field control.
	 *
	 * @param string               $key   Meta key.
	 * @param array<string, mixed> $field Field definition.
	 * @param string               $value Current value.
	 */
	private function render_field(string $key, array $field, string $value): void {
		$id          = 'mwt-field-' . $key;
		$placeholder = isset($field['placeholder']) ? (string) $field['placeholder'] : '';

		switch ($field['type']) {
			case 'select':
				?>
				<select id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($key); ?>">
					<?php foreach ((array) $field['options'] as $option_value => $option_label) : ?>
						<option value="<?php echo esc_attr((string) $option_value); ?>" <?php selected($value, (string) $option_value); ?>>
							<?php echo esc_html((string) $option_label); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<?php
				break;

			case 'checkbox':
				?>
				<label for="<?php echo esc_attr($id); ?>">
					<input type="checkbox" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($key); ?>" value="1" <?php checked($value, '1'); ?> />
					<?php esc_html_e('Ya, tandai sebagai unggulan', 'mw-master'); ?>
				</label>
				<?php
				break;

			case 'textarea':
				?>
				<textarea
					id="<?php echo esc_attr($id); ?>"
					name="<?php echo esc_attr($key); ?>"
					rows="<?php echo esc_attr((string) ($field['rows'] ?? 5)); ?>"
					class="large-text"
					placeholder="<?php echo esc_attr($placeholder); ?>"
				><?php echo esc_textarea($value); ?></textarea>
				<?php
				break;

			case 'number':
				?>
				<input
					type="number"
					id="<?php echo esc_attr($id); ?>"
					name="<?php echo esc_attr($key); ?>"
					value="<?php echo esc_attr($value); ?>"
					class="regular-text"
					min="0"
					step="1"
					placeholder="<?php echo esc_attr($placeholder); ?>"
				/>
				<?php
				break;

			case 'date':
				?>
				<input
					type="date"
					id="<?php echo esc_attr($id); ?>"
					name="<?php echo esc_attr($key); ?>"
					value="<?php echo esc_attr($value); ?>"
					class="regular-text"
				/>
				<?php
				break;

			case 'url':
				?>
				<input
					type="url"
					id="<?php echo esc_attr($id); ?>"
					name="<?php echo esc_attr($key); ?>"
					value="<?php echo esc_attr($value); ?>"
					class="large-text code"
					placeholder="<?php echo esc_attr($placeholder); ?>"
				/>
				<?php
				break;

			default:
				?>
				<input
					type="text"
					id="<?php echo esc_attr($id); ?>"
					name="<?php echo esc_attr($key); ?>"
					value="<?php echo esc_attr($value); ?>"
					class="large-text"
					placeholder="<?php echo esc_attr($placeholder); ?>"
				/>
				<?php
				break;
		}
	}

	/**
	 * Save submitted fields.
	 *
	 * @param int $post_id Post ID.
	 */
	public function save(int $post_id): void {
		if (!isset($_POST['mwt_fields_nonce'])) {
			return;
		}

		$nonce = sanitize_text_field(wp_unslash((string) $_POST['mwt_fields_nonce']));

		if (!wp_verify_nonce($nonce, 'mwt_save_fields')) {
			return;
		}

		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
			return;
		}

		if (wp_is_post_revision($post_id) || !current_user_can('edit_post', $post_id)) {
			return;
		}

		foreach (self::definitions() as $key => $field) {
			if ('checkbox' === $field['type']) {
				$value = isset($_POST[$key]) ? '1' : '';
			} elseif (isset($_POST[$key])) {
				$raw   = wp_unslash($_POST[$key]);
				$value = is_scalar($raw) ? (string) $raw : '';
			} else {
				continue;
			}

			$value = $this->sanitize_field($field, $value);

			if ('' === $value) {
				delete_post_meta($post_id, $key);
			} else {
				update_post_meta($post_id, $key, $value);
			}
		}
	}

	/**
	 * Sanitize a field value based on its definition.
	 *
	 * @param array<string, mixed> $field Field definition.
	 * @param string               $value Raw value.
	 * @return string
	 */
	private function sanitize_field(array $field, string $value): string {
		$value = trim($value);

		switch ($field['type']) {
			case 'url':
				return (string) esc_url_raw($value);

			case 'number':
				$value = (string) preg_replace('/[^0-9]/', '', $value);
				return '' === $value ? '' : (string) absint($value);

			case 'date':
				$date = \DateTimeImmutable::createFromFormat('Y-m-d', $value);

				return $date instanceof \DateTimeImmutable ? $date->format('Y-m-d') : '';

			case 'textarea':
				return sanitize_textarea_field($value);

			case 'select':
				return array_key_exists($value, (array) $field['options']) ? $value : '';

			default:
				return sanitize_text_field($value);
		}
	}

	/**
	 * Admin list columns.
	 *
	 * @param array<string, string> $columns Existing columns.
	 * @return array<string, string>
	 */
	public function columns(array $columns): array {
		$new = array();

		foreach ($columns as $key => $label) {
			if ('title' === $key) {
				$new['mwt_thumb'] = __('Screenshot', 'mw-master');
			}

			$new[$key] = $label;

			if ('title' === $key) {
				$new['mwt_price'] = __('Harga', 'mw-master');
				$new['mwt_badge'] = __('Label', 'mw-master');
				$new['mwt_demo']  = __('Demo', 'mw-master');
			}
		}

		return $new;
	}

	/**
	 * Render custom column content.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 */
	public function column_content(string $column, int $post_id): void {
		switch ($column) {
			case 'mwt_thumb':
				$thumb = get_the_post_thumbnail($post_id, array(72, 54), array('style' => 'width:72px;height:54px;object-fit:cover;border-radius:6px;'));

				echo $thumb ? $thumb : '<span style="color:#c3c4c7;">—</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				break;

			case 'mwt_price':
				echo esc_html(MW_Master_Template_Data::price_html($post_id));
				break;

			case 'mwt_badge':
				$badge = MW_Master_Template_Data::badge($post_id);
				echo '' !== $badge ? '<span class="mwt-admin-badge">' . esc_html($badge) . '</span>' : '—';
				break;

			case 'mwt_demo':
				$demo = esc_url_raw(MW_Master_Template_Data::meta($post_id, 'mwt_demo_url'));

				if ('' === $demo) {
					echo '—';
					break;
				}

				echo '<a href="' . esc_url($demo) . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Buka demo', 'mw-master') . '</a>';
				break;
		}
	}

	/**
	 * Make the price column sortable.
	 *
	 * @param array<string, string> $columns Sortable columns.
	 * @return array<string, string>
	 */
	public function sortable_columns(array $columns): array {
		$columns['mwt_price'] = 'mwt_price';

		return $columns;
	}

	/**
	 * Sort the admin list by numeric price.
	 *
	 * @param \WP_Query $query Current query.
	 */
	public function admin_orderby(\WP_Query $query): void {
		if (!is_admin() || !$query->is_main_query()) {
			return;
		}

		if ('template' !== $query->get('post_type') || 'mwt_price' !== $query->get('orderby')) {
			return;
		}

		$query->set('meta_key', 'mwt_price');
		$query->set('orderby', 'meta_value_num');
	}

	/**
	 * Add a demo shortcut to row actions.
	 *
	 * @param array<string, string> $actions Existing actions.
	 * @param \WP_Post              $post    Current post.
	 * @return array<string, string>
	 */
	public function row_actions(array $actions, \WP_Post $post): array {
		if ('template' !== $post->post_type) {
			return $actions;
		}

		$demo = esc_url_raw(MW_Master_Template_Data::meta((int) $post->ID, 'mwt_demo_url'));

		if ('' !== $demo) {
			$actions['mwt_demo'] = '<a href="' . esc_url($demo) . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Demo', 'mw-master') . '</a>';
		}

		return $actions;
	}
}
