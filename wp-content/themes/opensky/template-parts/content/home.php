<div class="wp-block wp-block-kubio-query-layout  position-relative wp-block-kubio-query-layout__outer opensky-home__k__1MCYzfcZN-outer opensky-local-934-outer d-flex h-section-global-spacing align-items-lg-center align-items-md-center align-items-center" data-kubio="kubio/query-layout" id="blog-layout">
	<div class="position-relative wp-block-kubio-query-layout__inner opensky-home__k__1MCYzfcZN-inner opensky-local-934-inner h-section-grid-container h-section-boxed-container">
		<div class="wp-block wp-block-kubio-row  position-relative wp-block-kubio-row__container opensky-home__k__baLWB4dRKjp-container opensky-local-935-container gutters-row-lg-0 gutters-row-v-lg-0 gutters-row-md-0 gutters-row-v-md-0 gutters-row-0 gutters-row-v-0" data-kubio="kubio/row">
			<div class="position-relative wp-block-kubio-row__inner opensky-home__k__baLWB4dRKjp-inner opensky-local-935-inner h-row align-items-lg-stretch align-items-md-stretch align-items-stretch justify-content-lg-center justify-content-md-center justify-content-center gutters-col-lg-0 gutters-col-v-lg-0 gutters-col-md-0 gutters-col-v-md-0 gutters-col-0 gutters-col-v-0">
				<div class="wp-block wp-block-kubio-column  position-relative wp-block-kubio-column__container opensky-home__k__kxeqsSpdy-n-container opensky-local-936-container d-flex h-col-lg h-col-md h-col-auto" data-kubio="kubio/column">
					<div class="position-relative wp-block-kubio-column__inner opensky-home__k__kxeqsSpdy-n-inner opensky-local-936-inner d-flex h-flex-basis h-px-lg-2 v-inner-lg-0 h-px-md-2 v-inner-md-0 h-px-1 v-inner-0">
						<div class="position-relative wp-block-kubio-column__align opensky-home__k__kxeqsSpdy-n-align opensky-local-936-align h-y-container h-column__content h-column__v-align flex-basis-100 align-self-lg-start align-self-md-start align-self-start">
							<div class="wp-block wp-block-kubio-query  position-relative wp-block-kubio-query__container opensky-home__k__CtKC_EuIZL-container opensky-local-937-container" data-kubio="kubio/query">
								<div class="wp-block wp-block-kubio-query-loop  position-relative wp-block-kubio-query-loop__container opensky-home__k__vrf0UGkWrN-container opensky-local-938-container gutters-row-lg-2 gutters-row-v-lg-2 gutters-row-md-2 gutters-row-v-md-2 gutters-row-0 gutters-row-v-2" data-kubio="kubio/query-loop" data-kubio-component="masonry" data-kubio-settings="{&quot;enabled&quot;:&quot;1&quot;,&quot;targetSelector&quot;:&quot;.wp-block-kubio-query-loop__inner&quot;}">
									<div class="position-relative wp-block-kubio-query-loop__inner opensky-home__k__vrf0UGkWrN-inner opensky-local-938-inner h-row">
										<?php opensky_theme()->get( 'archive-loop' )->render(
											array(
												'view' => 'content/home/loop-item',
											)
										); ?>
									</div>
								</div>
								<?php if ( opensky_has_pagination() ) : ?>
								<div class="wp-block wp-block-kubio-query-pagination  position-relative wp-block-kubio-query-pagination__container opensky-home__k__vD7AVCTELY-container opensky-local-947-container gutters-row-lg-2 gutters-row-v-lg-2 gutters-row-md-2 gutters-row-v-md-2 gutters-row-0 gutters-row-v-2" data-kubio="kubio/query-pagination">
									<div class="position-relative wp-block-kubio-query-pagination__inner opensky-home__k__vD7AVCTELY-inner opensky-local-947-inner h-row align-items-lg-stretch align-items-md-stretch align-items-stretch justify-content-lg-center justify-content-md-center justify-content-center gutters-col-lg-2 gutters-col-v-lg-2 gutters-col-md-2 gutters-col-v-md-2 gutters-col-0 gutters-col-v-2">
										<div class="wp-block wp-block-kubio-column  position-relative wp-block-kubio-column__container opensky-home__k__tBYU0uM8Xx-container opensky-local-948-container d-flex h-col-lg-auto h-col-md-auto h-col-auto" data-kubio="kubio/column">
											<div class="position-relative wp-block-kubio-column__inner opensky-home__k__tBYU0uM8Xx-inner opensky-local-948-inner d-flex h-flex-basis h-px-lg-0 v-inner-lg-2 h-px-md-0 v-inner-md-2 h-px-0 v-inner-2">
												<div class="position-relative wp-block-kubio-column__align opensky-home__k__tBYU0uM8Xx-align opensky-local-948-align h-y-container h-column__content h-column__v-align flex-basis-auto align-self-lg-center align-self-md-center align-self-center">
													<?php if ( opensky_has_pagination_button( true ) ) : ?>
													<div class="position-relative wp-block-kubio-pagination-nav-button__spacing opensky-home__k__ELgmeRXRD--spacing opensky-local-949-spacing">
														<span class="wp-block wp-block-kubio-pagination-nav-button  position-relative wp-block-kubio-pagination-nav-button__outer opensky-home__k__ELgmeRXRD--outer opensky-local-949-outer kubio-button-container" data-kubio="kubio/pagination-nav-button">
															<a class="position-relative wp-block-kubio-pagination-nav-button__link opensky-home__k__ELgmeRXRD--link opensky-local-949-link h-w-100 h-global-transition" href="<?php opensky_get_navigation_button_link( true ); ?>">
																<span class="position-relative wp-block-kubio-pagination-nav-button__text opensky-home__k__ELgmeRXRD--text opensky-local-949-text kubio-inherit-typography">
																	<?php esc_html_e( 'Previous', 'opensky' ); ?>
																</span>
															</a>
														</span>
													</div>
													<?php endif; ?>
												</div>
											</div>
										</div>
										<div class="wp-block wp-block-kubio-column  position-relative wp-block-kubio-column__container opensky-home__k__P2OarhUKUK-container opensky-local-950-container d-flex h-col-lg h-col-md h-col" data-kubio="kubio/column">
											<div class="position-relative wp-block-kubio-column__inner opensky-home__k__P2OarhUKUK-inner opensky-local-950-inner d-flex h-flex-basis h-px-lg-2 v-inner-lg-2 h-px-md-2 v-inner-md-2 h-px-1 v-inner-2">
												<div class="position-relative wp-block-kubio-column__align opensky-home__k__P2OarhUKUK-align opensky-local-950-align h-y-container h-column__content h-column__v-align flex-basis-100 align-self-lg-center align-self-md-center align-self-center">
													<div class="wp-block wp-block-kubio-pagination-numbers  position-relative wp-block-kubio-pagination-numbers__outer opensky-home__k__tRiQFlrj8q-outer opensky-local-951-outer" data-kubio="kubio/pagination-numbers">
														<?php opensky_pagination_numbers(); ?>
													</div>
												</div>
											</div>
										</div>
										<div class="wp-block wp-block-kubio-column  position-relative wp-block-kubio-column__container opensky-home__k__2nd5yuWmz9-container opensky-local-952-container d-flex h-col-lg-auto h-col-md-auto h-col-auto" data-kubio="kubio/column">
											<div class="position-relative wp-block-kubio-column__inner opensky-home__k__2nd5yuWmz9-inner opensky-local-952-inner d-flex h-flex-basis h-px-lg-0 v-inner-lg-2 h-px-md-0 v-inner-md-2 h-px-0 v-inner-2">
												<div class="position-relative wp-block-kubio-column__align opensky-home__k__2nd5yuWmz9-align opensky-local-952-align h-y-container h-column__content h-column__v-align flex-basis-auto align-self-lg-center align-self-md-center align-self-center">
													<?php if ( opensky_has_pagination_button() ) : ?>
													<div class="position-relative wp-block-kubio-pagination-nav-button__spacing opensky-home__k__ELgmeRXRD--spacing opensky-local-953-spacing">
														<span class="wp-block wp-block-kubio-pagination-nav-button  position-relative wp-block-kubio-pagination-nav-button__outer opensky-home__k__ELgmeRXRD--outer opensky-local-953-outer kubio-button-container" data-kubio="kubio/pagination-nav-button">
															<a class="position-relative wp-block-kubio-pagination-nav-button__link opensky-home__k__ELgmeRXRD--link opensky-local-953-link h-w-100 h-global-transition" href="<?php opensky_get_navigation_button_link(); ?>">
																<span class="position-relative wp-block-kubio-pagination-nav-button__text opensky-home__k__ELgmeRXRD--text opensky-local-953-text kubio-inherit-typography">
																	<?php esc_html_e( 'Next', 'opensky' ); ?>
																</span>
															</a>
														</span>
													</div>
													<?php endif; ?>
												</div>
											</div>
										</div>
									</div>
								</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
