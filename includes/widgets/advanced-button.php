<?php
namespace ButtonsAddons\Widgets;

use Elementor\Widget_Button;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Advanced_Button extends Widget_Button {

	public function get_name() {
		return 'advanced-button';
	}

	public function get_title() {
		return esc_html__( 'Advanced Button', 'buttons-addons' );
	}

	public function get_icon() {
		return 'eicon-button';
	}

	public function get_categories() {
		return [ 'basic', 'general' ];
	}

	protected function register_controls() {
		// Inherit all native Button controls via parent method
		parent::register_controls();

		// 1. Inject Advanced Style control into the Content section
		$this->start_injection( [
			'of' => 'text',
			'at' => 'after',
		] );

		$this->add_control(
			'advanced_animation',
			[
				'label'   => esc_html__( 'Text Animation', 'buttons-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => [
					''                    => esc_html__( 'None', 'buttons-addons' ),
					'text-replace-top'    => esc_html__( 'Text replace top', 'buttons-addons' ),
					'text-replace-bottom' => esc_html__( 'Text replace bottom', 'buttons-addons' ),
					'text-bounce'         => esc_html__( 'Text bounce', 'buttons-addons' ),
				],
				// Adds class to widget wrapper: elementor-button-advanced-{value}
				'prefix_class' => 'elementor-button-advanced-animation-',
			]
		);

		$this->end_injection();

		// 2. Add a new Icon section under the Style tab specifically for Size & SVG logic
		$this->start_controls_section(
			'section_advanced_icon_style',
			[
				'label' => esc_html__( 'Icon', 'buttons-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'advanced_icon_color',
			[
				'label'     => esc_html__( 'Primary Color', 'buttons-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .elementor-button-icon i'   => 'color: {{VALUE}};',
					'{{WRAPPER}} .elementor-button-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'advanced_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'buttons-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'separator'  => 'after',
				'size_units' => [ 'px', 'em', 'rem', 'vw', 'custom' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 200,
						'step' => 1,
					],
					'em' => [
						'min'  => 0.1,
						'max'  => 10,
						'step' => 0.1,
					],
					'rem' => [
						'min'  => 0.1,
						'max'  => 10,
						'step' => 0.1,
					],
					'vw' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .elementor-button-icon i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .elementor-button-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'advanced_icon_rotate',
			[
				'label'      => esc_html__( 'Rotate', 'buttons-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'deg', 'grad', 'rad', 'turn', 'custom' ],
				'default'    => [
					'unit' => 'deg',
					'size' => 0,
				],
				'range' => [
					'deg'  => [ 'min' => -360,   'max' => 360,    'step' => 1      ],
					'grad' => [ 'min' => -400,   'max' => 400,    'step' => 1      ],
					'rad'  => [ 'min' => -6.2832,'max' => 6.2832, 'step' => 0.0001 ],
					'turn' => [ 'min' => -1,     'max' => 1,      'step' => 0.01   ],
				],
				'selectors'  => [
					'{{WRAPPER}} .elementor-button-icon i,
					{{WRAPPER}} .elementor-button-icon svg' => 'transform: rotate({{SIZE}}{{UNIT}});',
				],
			]
		);

		$this->add_responsive_control(
			'advanced_icon_vertical_position',
			[
				'label'      => esc_html__( 'Vertical Position', 'buttons-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'separator'  => 'after',
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'default'    => [
					'unit' => 'px',
					'size' => 0,
				],
				'range' => [
					'px'  => [ 'min' => -50,  'max' => 50,  'step' => 1   ],
					'em'  => [ 'min' => -5,   'max' => 5,   'step' => 0.1 ],
					'rem' => [ 'min' => -5,   'max' => 5,   'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .elementor-button-icon i,
					{{WRAPPER}} .elementor-button-icon svg' => 'position: relative; top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'advanced_icon_horizontal_position',
			[
				'label'      => esc_html__( 'Horizontal Position', 'buttons-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'separator'  => 'after',
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'default'    => [
					'unit' => 'px',
					'size' => 0,
				],
				'range' => [
					'px'  => [ 'min' => -200, 'max' => 250, 'step' => 1   ],
					'em'  => [ 'min' => -5,   'max' => 5,   'step' => 0.1 ],
					'rem' => [ 'min' => -5,   'max' => 5,   'step' => 0.1 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .elementor-button-icon i,
					{{WRAPPER}} .elementor-button-icon svg' => 'position: relative; left: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'advanced_icon_hover_animation',
			[
				'label'     => esc_html__( 'Icon Hover Animation', 'buttons-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''                  => esc_html__( 'None', 'buttons-addons' ),
					'jello'             => esc_html__( 'Jello', 'buttons-addons' ),
					'pulse'             => esc_html__( 'Pulse', 'buttons-addons' ),
					'zoom-in'           => esc_html__( 'Zoom In', 'buttons-addons' ),
					'spin-in'           => esc_html__( 'Spin In', 'buttons-addons' ),
					'bounce-in-right'   => esc_html__( 'Bounce In Right', 'buttons-addons' ),
					'bounce-in-left'    => esc_html__( 'Bounce In Left', 'buttons-addons' ),
					'bounce-in-top'     => esc_html__( 'Bounce In Top', 'buttons-addons' ),
					'bounce-in-bottom'  => esc_html__( 'Bounce In Bottom', 'buttons-addons' ),
					'flip-up'           => esc_html__( 'Flip Up', 'buttons-addons' ),
					'flip-down'         => esc_html__( 'Flip Down', 'buttons-addons' ),
				],
				// Adds class to widget wrapper: elementor-button-icon-hover-{value}
				'prefix_class' => 'elementor-button-icon-hover-',
			]
		);

		$this->add_control(
			'advanced_icon_overflow',
			[
				'label'        => esc_html__( 'Overflow', 'buttons-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'description'  => esc_html__( 'Hide effects that extend beyond the button.', 'buttons-addons' ),
				'label_on'     => esc_html__( 'Show', 'buttons-addons' ),
				'label_off'    => esc_html__( 'Hide', 'buttons-addons' ),
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'elementor-button-icon-overflow-',
			]
		);

		$this->end_controls_section();
	}
}
