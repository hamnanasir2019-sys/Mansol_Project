<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

namespace radiustheme\Techkit_Core;

?>
<div class="cta-default cta-<?php echo esc_attr( $data['style'] ); ?>">
	<div class="action-box">
		<?php if ( !empty( $data['sub_title'] ) ) { ?>
		<h5 class="rtin-subtitle"><?php echo wp_kses_post( $data['sub_title'] );?></h5>
		<?php } ?>
		<?php if ( !empty( $data['title'] ) ) { ?>
		<h2 class="rtin-title"><?php echo wp_kses_post( $data['title'] );?></h2>
		<?php } ?>		
		<?php if ( !empty( $data['content'] ) ) { ?>
		<p><?php echo wp_kses_post( $data['content'] );?></p>
		<?php } ?>			
		<div class="rtin-button">
			<a class="button-style-2 btn-common rt-animation-out" href="<?php echo esc_url( $data['buttonurl']['url'] );?>"><?php echo esc_html( $data['buttontext'] );?><svg
	                    xmlns="http://www.w3.org/2000/svg"
	                    xmlns:xlink="http://www.w3.org/1999/xlink"
	                    width="34px"
	                    height="16px"
	                    viewBox="0 0 34.53 16"
	                    xml:space="preserve"
	                  >
	                    <rect
	                      class="rt-button-line"
	                      y="7.6"
	                      width="34"
	                      height=".4"
	                    ></rect>
	                    <g class="rt-button-cap-fake">
	                      <path
	                        class="rt-button-cap"
	                        d="M25.83.7l.7-.7,8,8-.7.71Zm0,14.6,8-8,.71.71-8,8Z"
	                      ></path>
	                    </g>
	                  </svg>
	              </a>
	        </div>		
	</div>
</div>