<?php
/**
 * Native meta boxes for Portofolio and Service custom fields.
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MW_Master_Fields
 */
class MW_Master_Fields {

	/**
	 * Singleton instance.
	 *
	 * @var MW_Master_Fields|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return MW_Master_Fields
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'register_meta' ) );
		add_action( 'add_meta_boxes', array( $this, 'register_meta_boxes' ) );
		add_action( 'save_post_kerja', array( $this, 'save_kerja_meta' ) );
		add_action( 'save_post_service', array( $this, 'save_service_meta' ) );
	}

	/**
	 * Field definitions per post type. Meta keys are kept identical to the
	 * JetEngine skin export so existing content keeps working.
	 *
	 * @param string $post_type Post type slug.
	 * @return array
	 */
	private function get_fields( $post_type ) {
		if ( 'kerja' === $post_type ) {
			return array(
				array(
					'name'  => 'engine',
					'label' => __( 'Engine', 'mw-master' ),
					'type'  => 'text',
				),
				array(
					'name'        => 'astra-site-url',
					'label'       => __( 'Url Website', 'mw-master' ),
					'type'        => 'text',
					'sanitize'    => 'url',
					'placeholder' => 'https://',
				),
				array(
					'name'  => 'plugin',
					'label' => __( 'Plugin', 'mw-master' ),
					'type'  => 'text',
				),
				array(
					'name'  => 'template',
					'label' => __( 'Template', 'mw-master' ),
					'type'  => 'text',
				),
				array(
					'name'    => 'tingkat-costum-',
					'label'   => __( 'Tingkat Costum', 'mw-master' ),
					'type'    => 'select',
					'options' => array(
						'Low'    => 'Low',
						'Medium' => 'Medium',
						'Height' => 'Height',
					),
				),
				array(
					'name'    => 'range-harga',
					'label'   => __( 'Range Harga', 'mw-master' ),
					'type'    => 'select',
					'options' => array(
						'850.000 - 1.000.000'    => '850.000 - 1.000.000',
						'1.500.000 - 2.500.000'  => '1.500.000 - 2.500.000',
						'2.500.000 - 3500.000'   => '2.500.000 - 3500.000',
						'3.500.000 - Unmetered'  => '3.500.000 - Unmetered',
					),
				),
			);
		}

		if ( 'service' === $post_type ) {
			return array(
				array(
					'name'  => 'price',
					'label' => __( 'Price', 'mw-master' ),
					'type'  => 'text',
				),
			);
		}

		return array();
	}

	/**
	 * Register fields in the REST API.
	 */
	public function register_meta() {
		foreach ( array( 'kerja', 'service' ) as $post_type ) {
			foreach ( $this->get_fields( $post_type ) as $field ) {
				$sanitize = isset( $field['sanitize'] ) ? $field['sanitize'] : $field['type'];

				register_post_meta(
					$post_type,
					$field['name'],
					array(
						'type'              => 'string',
						'single'            => true,
						'show_in_rest'      => true,
						'sanitize_callback' => 'url' === $sanitize ? 'esc_url_raw' : 'sanitize_text_field',
						'auth_callback'     => array( $this, 'can_edit_meta' ),
					)
				);
			}
		}
	}

	/**
	 * Authorization callback for registered meta.
	 *
	 * @param bool   $allowed  Whether the user can edit the meta.
	 * @param string $meta_key Meta key.
	 * @param int    $post_id  Post ID.
	 * @return bool
	 */
	public function can_edit_meta( $allowed, $meta_key, $post_id ) {
		return current_user_can( 'edit_post', $post_id );
	}

	/**
	 * Register meta boxes.
	 */
	public function register_meta_boxes() {
		add_meta_box(
			'mwm-kerja-details',
			__( 'Detail Portofolio', 'mw-master' ),
			array( $this, 'render_kerja_metabox' ),
			'kerja',
			'normal',
			'high'
		);

		add_meta_box(
			'mwm-service-details',
			__( 'Detail Service', 'mw-master' ),
			array( $this, 'render_service_metabox' ),
			'service',
			'normal',
			'high'
		);
	}

	/**
	 * Render the Portofolio meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public function render_kerja_metabox( $post ) {
		$this->render_fields( $post, $this->get_fields( 'kerja' ) );
	}

	/**
	 * Render the Service meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public function render_service_metabox( $post ) {
		$this->render_fields( $post, $this->get_fields( 'service' ) );
	}

	/**
	 * Render a field list as a meta box body.
	 *
	 * @param WP_Post $post   Current post.
	 * @param array   $fields Field definitions.
	 */
	private function render_fields( $post, $fields ) {
		wp_nonce_field( 'mwm_save_meta', 'mwm_meta_nonce' );
		?>
		<div class="mwm-metabox">
			<?php foreach ( $fields as $field ) : ?>
				<?php
				$key   = $field['name'];
				$value = (string) get_post_meta( $post->ID, $key, true );
				?>
				<div class="mwm-field">
					<label class="mwm-label" for="mwm-field-<?php echo esc_attr( $key ); ?>">
						<?php echo esc_html( $field['label'] ); ?>
						<code class="mwm-key"><?php echo esc_html( $key ); ?></code>
					</label>

					<?php if ( 'select' === $field['type'] ) : ?>
						<select class="mwm-input" id="mwm-field-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>">
							<option value=""><?php esc_html_e( '— Pilih —', 'mw-master' ); ?></option>
							<?php foreach ( $field['options'] as $option_value => $option_label ) : ?>
								<option value="<?php echo esc_attr( $option_value ); ?>" <?php selected( $value, $option_value ); ?>>
									<?php echo esc_html( $option_label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<input
							type="text"
							class="mwm-input"
							id="mwm-field-<?php echo esc_attr( $key ); ?>"
							name="<?php echo esc_attr( $key ); ?>"
							value="<?php echo esc_attr( $value ); ?>"
							<?php if ( ! empty( $field['placeholder'] ) ) : ?>
								placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>"
							<?php endif; ?>
						/>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Save Portofolio fields.
	 *
	 * @param int $post_id Post ID.
	 */
	public function save_kerja_meta( $post_id ) {
		$this->save_fields( $post_id, 'kerja' );
	}

	/**
	 * Save Service fields.
	 *
	 * @param int $post_id Post ID.
	 */
	public function save_service_meta( $post_id ) {
		$this->save_fields( $post_id, 'service' );
	}

	/**
	 * Sanitize and persist submitted fields.
	 *
	 * @param int    $post_id   Post ID.
	 * @param string $post_type Post type slug.
	 */
	private function save_fields( $post_id, $post_type ) {
		if ( ! isset( $_POST['mwm_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mwm_meta_nonce'] ) ), 'mwm_save_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		foreach ( $this->get_fields( $post_type ) as $field ) {
			$key = $field['name'];

			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}

			$raw      = wp_unslash( $_POST[ $key ] );
			$sanitize = isset( $field['sanitize'] ) ? $field['sanitize'] : $field['type'];

			if ( 'select' === $sanitize ) {
				$value = sanitize_text_field( $raw );
				if ( ! array_key_exists( $value, $field['options'] ) ) {
					delete_post_meta( $post_id, $key );
					continue;
				}
			} elseif ( 'url' === $sanitize ) {
				$value = esc_url_raw( trim( (string) $raw ) );
			} else {
				$value = sanitize_text_field( $raw );
			}

			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}
}
