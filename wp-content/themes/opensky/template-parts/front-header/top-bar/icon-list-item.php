<li class="wp-block wp-block-kubio-iconlistitem  position-relative wp-block-kubio-iconlistitem__item opensky-front-header__k__hmrLR11wSMm-item opensky-local-549-item" data-kubio="kubio/iconlistitem">
	<a href="<?php echo esc_url( \ColibriWP\Theme\View::getData( 'link_value' ) ); ?>" class="customize-unpreviewable">
		<div class="position-relative wp-block-kubio-iconlistitem__text-wrapper opensky-front-header__k__hmrLR11wSMm-text-wrapper opensky-local-549-text-wrapper">
			<span class="h-svg-icon wp-block-kubio-iconlistitem__icon opensky-front-header__k__hmrLR11wSMm-icon opensky-local-549-icon" name="font-awesome/envelope" style="fill:">
				<?php
				$icon = \ColibriWP\Theme\View::getData( 'icon' );
				if ( isset( $icon['content'] ) ) {
					echo $icon['content'];}
				?>
			</span>
			<span class="position-relative wp-block-kubio-iconlistitem__text opensky-front-header__k__hmrLR11wSMm-text opensky-local-549-text" style="color:">
				<?php echo esc_html( \ColibriWP\Theme\View::getData( 'text' ) ); ?>
			</span>
		</div>
	</a>
	<div class="last-el-spacer position-relative wp-block-kubio-iconlistitem__divider-wrapper opensky-front-header__k__hmrLR11wSMm-divider-wrapper opensky-local-549-divider-wrapper"></div>
	<div class="position-relative wp-block-kubio-iconlistitem__divider-wrapper opensky-front-header__k__hmrLR11wSMm-divider-wrapper opensky-local-549-divider-wrapper"></div>
</li>
