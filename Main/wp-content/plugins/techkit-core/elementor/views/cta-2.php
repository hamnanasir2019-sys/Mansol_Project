<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

namespace radiustheme\Techkit_Core;


?>
<div class="cta-default cta-<?php echo esc_attr( $data['style'] ); ?>">
	<div class="action-box row">
		<div class="cta-content col-lg-7">
			<h2 class="rtin-title"><?php echo wp_kses_post( $data['title'] );?></h2>
			<?php if ( !empty( $data['content'] ) ) { ?>
			<p><?php echo wp_kses_post( $data['content'] );?></p>
			<?php } ?>
		</div>
		<div class="col-lg-5">
			<div class="rtin-button">
				<?php if( !empty( $data['buttontext'] ) ) { ?>
				<div class="item1">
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
				<?php } ?>
				<?php if( !empty( $data['buttontext'] ) ) { ?>
				<div class="item2">
					<a class="button-style-3 btn-common rt-animation-out" href="<?php echo esc_url( $data['buttonurl2']['url'] );?>"><?php echo esc_html( $data['buttontext2'] );?><svg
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
				<?php } ?>
			</div>
		</div>
	</div>
</div>