<li class="wp-block wp-block-kubio-iconlistitem  position-relative wp-block-kubio-iconlistitem__item opensky-header__k__INUkdaTrdLO-item opensky-local-1064-item" data-kubio="kubio/iconlistitem">
	<a href="<?php echo esc_url( \ColibriWP\Theme\View::getData( 'link_value' ) ); ?>" class="customize-unpreviewable">
		<div class="position-relative wp-block-kubio-iconlistitem__text-wrapper opensky-header__k__INUkdaTrdLO-text-wrapper opensky-local-1064-text-wrapper">
			<span class="h-svg-icon wp-block-kubio-iconlistitem__icon opensky-header__k__INUkdaTrdLO-icon opensky-local-1064-icon" name="font-awesome/envelope" style="fill:">
				<?php
				$icon = \ColibriWP\Theme\View::getData( 'icon' );
				if ( isset( $icon['content'] ) ) {
					echo $icon['content'];}
				?>
			</span>
			<span class="position-relative wp-block-kubio-iconlistitem__text opensky-header__k__INUkdaTrdLO-text opensky-local-1064-text" style="color:">
				<?php echo esc_html( \ColibriWP\Theme\View::getData( 'text' ) ); ?>
			</span>
		</div>
	</a>
	<div class="last-el-spacer position-relative wp-block-kubio-iconlistitem__divider-wrapper opensky-header__k__INUkdaTrdLO-divider-wrapper opensky-local-1064-divider-wrapper"></div>
	<div class="position-relative wp-block-kubio-iconlistitem__divider-wrapper opensky-header__k__INUkdaTrdLO-divider-wrapper opensky-local-1064-divider-wrapper"></div>
</li>
