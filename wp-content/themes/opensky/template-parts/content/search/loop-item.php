<div class="<?php opensky_print_archive_entry_class( 'wp-block wp-block-kubio-query-loop-item  position-relative wp-block-kubio-query-loop-item__container opensky-search__k__QtetVXHJ9I-container opensky-local-1001-container d-flex   ' ); ?>"" data-kubio="kubio/query-loop-item">
	<div class="position-relative wp-block-kubio-query-loop-item__inner opensky-search__k__QtetVXHJ9I-inner opensky-local-1001-inner d-flex h-flex-basis h-px-lg-3 v-inner-lg-3 h-px-md-3 v-inner-md-3 h-px-3 v-inner-3">
		<div class="position-relative wp-block-kubio-query-loop-item__align opensky-search__k__QtetVXHJ9I-align opensky-local-1001-align h-y-container h-column__content h-column__v-align flex-basis-100 align-self-lg-start align-self-md-start align-self-start">
			<div class="wp-block wp-block-kubio-post-meta  position-relative wp-block-kubio-post-meta__metaDataContainer opensky-search__k__in2mlwF4a-metaDataContainer opensky-local-1002-metaDataContainer h-blog-meta" data-kubio="kubio/post-meta">
				<span class="metadata-item">
					<a href="<?php echo esc_url( get_day_link( get_post_time( 'Y' ), get_post_time( 'm' ), get_post_time( 'j' ) ) ); ?>">
						<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
					</a>
				</span>
			</div>
			<a class="position-relative wp-block-kubio-post-title__link opensky-search__k__tstzQ_uACq-link opensky-local-1003-link d-block" href="<?php echo esc_url( get_the_permalink() ); ?>">
				<h4 class="wp-block wp-block-kubio-post-title  position-relative wp-block-kubio-post-title__container opensky-search__k__tstzQ_uACq-container opensky-local-1003-container" data-kubio="kubio/post-title">
					<?php the_title(); ?>
				</h4>
			</a>
			<p class="wp-block wp-block-kubio-post-excerpt  position-relative wp-block-kubio-post-excerpt__text opensky-search__k__-hWWlFyCEF-text opensky-local-1004-text" data-kubio="kubio/post-excerpt">
				<?php
				opensky_post_excerpt(
					array(
						'max_length' => 16,
					)
				);
				?>
			</p>
			<div class="position-relative wp-block-kubio-read-more-button__spacing opensky-search__k__7TrnS1SQ70-spacing opensky-local-1005-spacing">
				<span class="wp-block wp-block-kubio-read-more-button  position-relative wp-block-kubio-read-more-button__outer opensky-search__k__7TrnS1SQ70-outer opensky-local-1005-outer kubio-button-container" data-kubio="kubio/read-more-button">
					<a class="position-relative wp-block-kubio-read-more-button__link opensky-search__k__7TrnS1SQ70-link opensky-local-1005-link h-w-100 h-global-transition" href="<?php echo esc_url( get_the_permalink() ); ?>">
						<span class="position-relative wp-block-kubio-read-more-button__text opensky-search__k__7TrnS1SQ70-text opensky-local-1005-text kubio-inherit-typography">
							<?php esc_html_e( 'Read more', 'opensky' ); ?>
						</span>
					</a>
				</span>
			</div>
		</div>
	</div>
</div>
