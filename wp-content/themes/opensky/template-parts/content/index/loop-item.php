<div class="<?php opensky_print_archive_entry_class( 'wp-block wp-block-kubio-query-loop-item  position-relative wp-block-kubio-query-loop-item__container opensky-index__k__QtetVXHJ9I-container opensky-local-788-container d-flex   ' ); ?>"" data-kubio="kubio/query-loop-item">
	<div class="position-relative wp-block-kubio-query-loop-item__inner opensky-index__k__QtetVXHJ9I-inner opensky-local-788-inner d-flex h-flex-basis h-px-lg-0 v-inner-lg-0 h-px-md-0 v-inner-md-0 h-px-0 v-inner-0">
		<div class="position-relative wp-block-kubio-query-loop-item__align opensky-index__k__QtetVXHJ9I-align opensky-local-788-align h-y-container h-column__content h-column__v-align flex-basis-100 align-self-lg-start align-self-md-start align-self-start">
			<figure class="wp-block wp-block-kubio-post-featured-image  position-relative wp-block-kubio-post-featured-image__container opensky-index__k__iE82N7AEu-container opensky-local-789-container kubio-post-featured-image--has-image h-aspect-ratio--4-3 <?php opensky_post_missing_featured_image_class(); ?>" data-kubio="kubio/post-featured-image" data-kubio-settings="{{kubio_settings_value}}">
				<?php if ( has_post_thumbnail() ) : ?>
				<img class='position-relative wp-block-kubio-post-featured-image__image opensky-index__k__iE82N7AEu-image opensky-local--image' src='<?php echo esc_url( get_the_post_thumbnail_url() ); ?>' />
				<?php endif; ?>
				<div class="position-relative wp-block-kubio-post-featured-image__inner opensky-index__k__iE82N7AEu-inner opensky-local-789-inner">
					<div class="position-relative wp-block-kubio-post-featured-image__align opensky-index__k__iE82N7AEu-align opensky-local-789-align h-y-container align-self-lg-center align-self-md-center align-self-center"></div>
				</div>
			</figure>
			<div class="wp-block wp-block-kubio-row  position-relative wp-block-kubio-row__container opensky-index__k__UX0FRizud-container opensky-local-790-container gutters-row-lg-2 gutters-row-v-lg-2 gutters-row-md-2 gutters-row-v-md-2 gutters-row-0 gutters-row-v-2" data-kubio="kubio/row">
				<div class="position-relative wp-block-kubio-row__inner opensky-index__k__UX0FRizud-inner opensky-local-790-inner h-row align-items-lg-stretch align-items-md-stretch align-items-stretch justify-content-lg-center justify-content-md-center justify-content-center gutters-col-lg-2 gutters-col-v-lg-2 gutters-col-md-2 gutters-col-v-md-2 gutters-col-0 gutters-col-v-2">
					<div class="wp-block wp-block-kubio-column  position-relative wp-block-kubio-column__container opensky-index__k__EyWLOwsfA2-container opensky-local-791-container d-flex h-col-lg-auto h-col-md-auto h-col-auto" data-kubio="kubio/column">
						<div class="position-relative wp-block-kubio-column__inner opensky-index__k__EyWLOwsfA2-inner opensky-local-791-inner d-flex h-flex-basis h-px-lg-2 v-inner-lg-2 h-px-md-2 v-inner-md-2 h-px-2 v-inner-2">
							<div class="position-relative wp-block-kubio-column__align opensky-index__k__EyWLOwsfA2-align opensky-local-791-align h-y-container h-column__content h-column__v-align flex-basis-100 align-self-lg-start align-self-md-start align-self-start">
								<div class="wp-block wp-block-kubio-post-meta  position-relative wp-block-kubio-post-meta__metaDataContainer opensky-index__k__in2mlwF4a-metaDataContainer opensky-local-792-metaDataContainer h-blog-meta" data-kubio="kubio/post-meta">
									<span class="metadata-item">
										<a href="<?php echo esc_url( get_day_link( get_post_time( 'Y' ), get_post_time( 'm' ), get_post_time( 'j' ) ) ); ?>">
											<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
										</a>
									</span>
								</div>
								<a class="position-relative wp-block-kubio-post-title__link opensky-index__k__tstzQ_uACq-link opensky-local-793-link d-block" href="<?php echo esc_url( get_the_permalink() ); ?>">
									<h4 class="wp-block wp-block-kubio-post-title  position-relative wp-block-kubio-post-title__container opensky-index__k__tstzQ_uACq-container opensky-local-793-container" data-kubio="kubio/post-title">
										<?php the_title(); ?>
									</h4>
								</a>
								<p class="wp-block wp-block-kubio-post-excerpt  position-relative wp-block-kubio-post-excerpt__text opensky-index__k__-hWWlFyCEF-text opensky-local-794-text" data-kubio="kubio/post-excerpt">
									<?php
									opensky_post_excerpt(
										array(
											'max_length' => 16,
										)
									);
									?>
								</p>
								<div class="position-relative wp-block-kubio-read-more-button__spacing opensky-index__k__7TrnS1SQ70-spacing opensky-local-795-spacing">
									<span class="wp-block wp-block-kubio-read-more-button  position-relative wp-block-kubio-read-more-button__outer opensky-index__k__7TrnS1SQ70-outer opensky-local-795-outer kubio-button-container" data-kubio="kubio/read-more-button">
										<a class="position-relative wp-block-kubio-read-more-button__link opensky-index__k__7TrnS1SQ70-link opensky-local-795-link h-w-100 h-global-transition" href="<?php echo esc_url( get_the_permalink() ); ?>">
											<span class="position-relative wp-block-kubio-read-more-button__text opensky-index__k__7TrnS1SQ70-text opensky-local-795-text kubio-inherit-typography">
												<?php esc_html_e( 'Read more', 'opensky' ); ?>
											</span>
										</a>
									</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
