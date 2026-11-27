<?php
/**
 * Widget 8 — Aspire Editorial Panels.
 *
 * CEO message, mission/vision, quality policy, accreditations, technology,
 * experts intro and careers. Each panel is Elementor-editable text.
 *
 * The CEO image is intentionally an editable MEDIA control with an EMPTY
 * default: the owner adds the real photo. No clinical or staff fact is
 * hardcoded here.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-widget-base.php';

if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
	return;
}

/**
 * Editorial panels widget.
 */
final class Aspire_Lab_Widget_Editorial_Panels extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-editorial-panels';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Editorial Panels', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-post-content';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'ceo', 'mission', 'vision', 'quality', 'accreditation', 'technology', 'careers', 'about' );
	}

	protected function register_controls(): void {
		$ceo_profile = get_option( 'aspire_core_ceo', array() );
		$ceo_profile = is_array( $ceo_profile ) ? $ceo_profile : array();
		$ceo_image_id = absint( $ceo_profile['image_id'] ?? 0 );
		$ceo_image_url = $ceo_image_id ? (string) wp_get_attachment_image_url( $ceo_image_id, 'full' ) : '';
		$ceo_message_default = '' !== trim( (string) ( $ceo_profile['message'] ?? '' ) ) ? (string) $ceo_profile['message'] : aspire_lab_default_editorial( 'ceo_message' );
		$this->start_controls_section(
			'aspire_panels_content',
			array(
				'label' => esc_html__( 'Editorial panels', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'panel',
			array(
				'label'   => esc_html__( 'Panel', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'all',
				'options' => array(
					'all'      => esc_html__( 'All panels (legacy)', 'aspire-lab' ),
					'about'    => esc_html__( 'About Aspire', 'aspire-lab' ),
					'ceo'      => esc_html__( "CEO's message", 'aspire-lab' ),
					'mission'  => esc_html__( 'Mission & vision', 'aspire-lab' ),
					'quality'  => esc_html__( 'Quality policy', 'aspire-lab' ),
					'accres'   => esc_html__( 'Accreditations intro', 'aspire-lab' ),
					'tech'     => esc_html__( 'Technology intro', 'aspire-lab' ),
					'experts'  => esc_html__( 'Experts intro', 'aspire-lab' ),
					'careers'  => esc_html__( 'Careers', 'aspire-lab' ),
				),
			)
		);

		$this->add_control(
			'about_text',
			array(
				'label'   => esc_html__( 'About Aspire copy', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 5,
				'default' => 'Aspire Lahore Lab provides laboratory services and is committed to quality-controlled, reliable test results and continual improvement in its services.',
			)
		);

		$this->add_control(
			'ceo_name',
			array(
				'label'   => esc_html__( 'CEO name', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => (string) ( $ceo_profile['name'] ?? '' ),
			)
		);

		$this->add_control(
			'ceo_role',
			array(
				'label'   => esc_html__( 'CEO role', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => (string) ( $ceo_profile['role'] ?? '' ),
			)
		);

		$this->add_control(
			'ceo_image',
			array(
				'label'   => esc_html__( 'CEO photo', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'id'  => $ceo_image_id,
					'url' => $ceo_image_url,
				),
			)
		);

		$this->add_control( 'ceo_image_position', array( 'label' => esc_html__( 'CEO image side', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'left', 'options' => array( 'left' => esc_html__( 'Left of message', 'aspire-lab' ), 'right' => esc_html__( 'Right of message', 'aspire-lab' ) ) ) );
		$this->add_control( 'ceo_image_width', array( 'label' => esc_html__( 'CEO image width', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::SLIDER, 'size_units' => array( 'px' ), 'range' => array( 'px' => array( 'min' => 220, 'max' => 560 ) ), 'default' => array( 'unit' => 'px', 'size' => 420 ) ) );

		$this->add_control(
			'ceo_message',
			array(
				'label'   => esc_html__( "CEO's message", 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 6,
				'default' => $ceo_message_default,
			)
		);

		$this->add_control(
			'mission_text',
			array(
				'label'   => esc_html__( 'Mission', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'default' => aspire_lab_default_editorial( 'mission_text' ),
			)
		);

		$this->add_control(
			'vision_text',
			array(
				'label'   => esc_html__( 'Vision', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'default' => aspire_lab_default_editorial( 'vision_text' ),
			)
		);

		$this->add_control(
			'quality_text',
			array(
				'label'   => esc_html__( 'Quality policy', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 5,
				'default' => aspire_lab_default_editorial( 'quality_text' ),
			)
		);

		$this->add_control(
			'careers_text',
			array(
				'label'   => esc_html__( 'Careers text', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 5,
				'default' => aspire_lab_default_editorial( 'careers_text' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$ceo_profile = get_option( 'aspire_core_ceo', array() );
		$ceo_profile = is_array( $ceo_profile ) ? $ceo_profile : array();
		$ceo_message = trim( (string) $this->value( $settings, 'ceo_message', '' ) );
		if ( '' === $ceo_message ) { $ceo_message = trim( (string) ( $ceo_profile['message'] ?? '' ) ); }
		if ( '' === $ceo_message ) { $ceo_message = aspire_lab_default_editorial( 'ceo_message' ); }
		$ceo_name = trim( (string) $this->value( $settings, 'ceo_name', '' ) );
		if ( '' === $ceo_name ) { $ceo_name = (string) ( $ceo_profile['name'] ?? '' ); }
		$ceo_role = trim( (string) $this->value( $settings, 'ceo_role', '' ) );
		if ( '' === $ceo_role ) { $ceo_role = (string) ( $ceo_profile['role'] ?? '' ); }
		$ceo_photo = aspire_lab_media( $this->value( $settings, 'ceo_image', array() ) );
		if ( '' === (string) ( $ceo_photo['url'] ?? '' ) && absint( $ceo_profile['image_id'] ?? 0 ) > 0 ) {
			$ceo_photo = aspire_lab_media( array( 'id' => absint( $ceo_profile['image_id'] ), 'url' => (string) wp_get_attachment_image_url( absint( $ceo_profile['image_id'] ), 'full' ) ) );
		}
		$panel    = (string) $this->value( $settings, 'panel', 'all' );

		$panels = array(
			'about'   => array(
				'title' => __( 'About Aspire Lahore Lab', 'aspire-lab' ),
				'body'  => (string) $this->value( $settings, 'about_text', 'Aspire Lahore Lab provides laboratory services and is committed to quality-controlled, reliable test results and continual improvement in its services.' ),
			),
			'ceo'     => array(
				'title' => __( "CEO's message", 'aspire-lab' ),
				'body'  => $ceo_message,
				'image' => $ceo_photo,
				'name'  => $ceo_name,
				'role'  => $ceo_role,
				'image_position' => 'right' === $this->value( $settings, 'ceo_image_position', 'left' ) ? 'right' : 'left',
				'image_width' => isset( $settings['ceo_image_width']['size'] ) ? max( 220, min( 560, (int) $settings['ceo_image_width']['size'] ) ) : 420,
			),
			'mission' => array(
				'title' => __( 'Mission & Vision', 'aspire-lab' ),
				'body'  => trim(
					(string) $this->value( $settings, 'mission_text', aspire_lab_default_editorial( 'mission_text' ) ) . "\n\n" . (string) $this->value( $settings, 'vision_text', aspire_lab_default_editorial( 'vision_text' ) )
				),
			),
			'quality' => array(
				'title' => __( 'Quality Policy', 'aspire-lab' ),
				'body'  => (string) $this->value( $settings, 'quality_text', aspire_lab_default_editorial( 'quality_text' ) ),
			),
			'accres'  => array(
				'title' => __( 'Accreditations', 'aspire-lab' ),
				'body'  => '',
			),
			'tech'    => array(
				'title' => __( 'Technology', 'aspire-lab' ),
				'body'  => '',
			),
			'experts' => array(
				'title' => __( 'Our Experts', 'aspire-lab' ),
				'body'  => '',
			),
			'careers' => array(
				'title' => __( 'Careers', 'aspire-lab' ),
				'body'  => (string) $this->value( $settings, 'careers_text', aspire_lab_default_editorial( 'careers_text' ) ),
			),
		);

		if ( 'all' === $panel ) {
			echo '<div class="aspire-panels">';
			foreach ( $panels as $key => $data ) {
				$this->render_panel( $key, $data );
			}
			echo '</div>';
			return;
		}

		if ( ! isset( $panels[ $panel ] ) ) {
			return;
		}

		echo '<div class="aspire-panels">';
		$this->render_panel( $panel, $panels[ $panel ] );
		echo '</div>';
	}

	/**
	 * Print one panel. Empty panels are hidden on the front end and explained in
	 * the editor, so the owner knows there is nothing to see yet.
	 *
	 * @param string $key  Panel key.
	 * @param array  $data Panel data.
	 */
	private function render_panel( string $key, array $data ): void {
		$title = isset( $data['title'] ) ? (string) $data['title'] : '';
		$body  = isset( $data['body'] ) ? trim( (string) $data['body'] ) : '';
		$image = isset( $data['image'] ) && is_array( $data['image'] ) ? $data['image'] : array();

		// Accreditations / technology / experts pull real records instead of text.
		$record_map = array(
			'accres'  => 'certificates',
			'tech'    => 'instruments',
			'experts' => 'staff',
		);

		$records = array();
		if ( isset( $record_map[ $key ] ) ) {
			$records = (array) apply_filters( 'aspire_lab_records', array(), $record_map[ $key ], 12 );
		}

		$has_image  = is_array( $image ) && '' !== (string) ( $image['url'] ?? '' );
		$has_body   = '' !== $body;
		$has_record = ! empty( $records );

		if ( ! $has_body && ! $has_record && ! $has_image ) {
			if ( $this->is_editor_preview() ) {
				printf(
					'<section class="aspire-panel aspire-panel--empty"><h2 class="aspire-panel__title">%1$s</h2><p class="aspire-empty">%2$s</p></section>',
					esc_html( $title ),
					esc_html__( 'Nothing connected yet: add copy in this widget or add the matching Core records. The panel stays hidden on the live site until then.', 'aspire-lab' )
				);
			}
			return;
		}
		?>
		<?php $image_position = 'right' === ( $data['image_position'] ?? 'left' ) ? 'right' : 'left'; $image_width = max( 220, min( 560, (int) ( $data['image_width'] ?? 420 ) ) ); ?>
		<section class="aspire-panel<?php echo 'ceo' === $key ? ' aspire-panel--ceo-image-' . esc_attr( $image_position ) : ''; ?>" id="aspire-panel-<?php echo esc_attr( $key ); ?>"<?php echo 'ceo' === $key ? ' style="--aspire-ceo-image-width:' . esc_attr( (string) $image_width ) . 'px"' : ''; ?>>
			<h2 class="aspire-panel__title"><?php echo esc_html( $title ); ?></h2>

			<?php if ( $has_image || '' !== (string) ( $data['name'] ?? '' ) || 'ceo' === $key ) : ?>
				<div class="aspire-panel__ceo">
					<?php if ( $has_image ) : ?>
						<img
							class="aspire-panel__photo"
							src="<?php echo esc_url( (string) $image['url'] ); ?>"
							alt="<?php echo esc_attr( (string) ( $data['name'] ?? '' ) ); ?>"
							loading="lazy"
							decoding="async"
						/>
					<?php elseif ( 'ceo' === $key ) : ?>
						<div class="aspire-panel__photo-placeholder" role="img" aria-label="<?php esc_attr_e( 'CEO portrait placeholder — replace in Elementor or Aspire Core', 'aspire-lab' ); ?>"><span aria-hidden="true"><?php echo aspire_lab_icon( 'user', 42 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span></div>
					<?php endif; ?>
					<div class="aspire-panel__meta">
						<?php if ( '' !== (string) ( $data['name'] ?? '' ) ) : ?>
							<p class="aspire-panel__name"><?php echo esc_html( (string) $data['name'] ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== (string) ( $data['role'] ?? '' ) ) : ?>
							<p class="aspire-panel__role"><?php echo esc_html( (string) $data['role'] ); ?></p>
						<?php endif; ?>
						<?php if ( 'ceo' === $key && $has_body ) : ?><div class="aspire-panel__body aspire-panel__body--ceo"><?php echo wp_kses_post( wpautop( $body ) ); ?></div><?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $has_body && 'ceo' !== $key ) : ?>
				<div class="aspire-panel__body"><?php echo wp_kses_post( wpautop( $body ) ); ?></div>
			<?php endif; ?>

			<?php if ( $has_record ) : ?>
				<ul class="aspire-grid aspire-grid--<?php echo esc_attr( $record_map[ $key ] ); ?>">
					<?php foreach ( $records as $record ) : ?>
						<?php
						if ( ! is_array( $record ) ) {
							continue;
						}
						$template = 'certificates' === $record_map[ $key ]
							? 'template-parts/sections/license-card'
							: ( 'instruments' === $record_map[ $key ] ? 'template-parts/sections/instrument-card' : 'template-parts/sections/staff-card' );
						$arg      = 'certificates' === $record_map[ $key ]
							? array( 'license' => $record )
							: ( 'instruments' === $record_map[ $key ] ? array( 'instrument' => $record ) : array( 'member' => $record ) );
						get_template_part( $template, null, $arg );
						?>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</section>
		<?php
	}

	/**
	 * Elementor editor/preview detection.
	 */
	private function is_editor_preview(): bool {
		if ( ! class_exists( '\Elementor\Plugin' ) || ! isset( \Elementor\Plugin::$instance ) ) {
			return false;
		}

		$plugin = \Elementor\Plugin::$instance;

		return ( isset( $plugin->editor ) && method_exists( $plugin->editor, 'is_edit_mode' ) && $plugin->editor->is_edit_mode() )
			|| ( isset( $plugin->preview ) && method_exists( $plugin->preview, 'is_preview_mode' ) && $plugin->preview->is_preview_mode() );
	}
}
