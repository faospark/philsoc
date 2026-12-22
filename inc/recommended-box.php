<?php
/**
 * Manual Recommended Boxes (up to 4 items via Page Editor meta box, Customizer defaults, and [psm_recommended] shortcode).
 *
 * Reuses pcore_icons_get_symbols() and the [ic] shortcode from psm-core.
 *
 * @package philsoc
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const PHILSOC_REC_MAX_ITEMS = 4;

/**
 * Retrieve available SVG icon IDs from psm-core (or empty array if inactive).
 *
 * @return array<int, string>
 */
function philsoc_recommended_get_icon_ids(): array {
	if ( ! function_exists( 'pcore_icons_get_symbols' ) ) {
		return [];
	}

	$data    = pcore_icons_get_symbols();
	$symbols = $data['symbols'] ?? [];
	$ids     = [];

	foreach ( $symbols as $symbol ) {
		if ( ! empty( $symbol['id'] ) ) {
			$ids[] = (string) $symbol['id'];
		}
	}

	sort( $ids, SORT_NATURAL | SORT_FLAG_CASE );
	return $ids;
}

/**
 * Normalize a single recommended item array.
 *
 * @param array<string, mixed> $item Raw item data.
 * @return array{page_id:int,url:string,icon:string,title:string,excerpt:string,button:string}
 */
function philsoc_recommended_normalize_item( array $item ): array {
	return [
		'page_id' => isset( $item['page_id'] ) ? absint( $item['page_id'] ) : 0,
		'url'     => isset( $item['url'] ) ? esc_url_raw( (string) $item['url'] ) : '',
		'icon'    => isset( $item['icon'] ) ? sanitize_key( (string) $item['icon'] ) : '',
		'title'   => isset( $item['title'] ) ? sanitize_text_field( (string) $item['title'] ) : '',
		'excerpt' => isset( $item['excerpt'] ) ? sanitize_textarea_field( (string) $item['excerpt'] ) : '',
		'button'  => isset( $item['button'] ) ? sanitize_text_field( (string) $item['button'] ) : '',
	];
}

/**
 * Get the saved per-page recommended items (up to 4), falling back to legacy single-item meta.
 *
 * @param int $post_id Page post ID.
 * @return array<int, array{page_id:int,url:string,icon:string,title:string,excerpt:string,button:string}>
 */
function philsoc_recommended_get_page_items( int $post_id ): array {
	$saved = get_post_meta( $post_id, '_psm_rec_items', true );
	$items = [];

	if ( is_array( $saved ) ) {
		foreach ( $saved as $row ) {
			if ( is_array( $row ) ) {
				$items[] = philsoc_recommended_normalize_item( $row );
			}
		}
	} else {
		$items[] = philsoc_recommended_normalize_item(
			[
				'page_id' => get_post_meta( $post_id, '_psm_rec_page_id', true ),
				'url'     => get_post_meta( $post_id, '_psm_rec_url', true ),
				'icon'    => get_post_meta( $post_id, '_psm_rec_icon', true ),
				'title'   => get_post_meta( $post_id, '_psm_rec_title', true ),
				'excerpt' => get_post_meta( $post_id, '_psm_rec_excerpt', true ),
				'button'  => get_post_meta( $post_id, '_psm_rec_button', true ),
			]
		);
	}

	while ( count( $items ) < PHILSOC_REC_MAX_ITEMS ) {
		$items[] = philsoc_recommended_normalize_item( [] );
	}

	return array_slice( $items, 0, PHILSOC_REC_MAX_ITEMS );
}

/**
 * Get the Customizer global recommended items (up to 4).
 *
 * Slot 1 keeps the original theme_mod keys for backwards compatibility.
 *
 * @return array<int, array{page_id:int,url:string,icon:string,title:string,excerpt:string,button:string}>
 */
function philsoc_recommended_get_global_items(): array {
	$items = [];

	for ( $i = 1; $i <= PHILSOC_REC_MAX_ITEMS; $i++ ) {
		$suffix  = $i === 1 ? '' : '_' . $i;
		$items[] = philsoc_recommended_normalize_item(
			[
				'page_id' => get_theme_mod( 'psm_rec_global_page_id' . $suffix, 0 ),
				'url'     => get_theme_mod( 'psm_rec_global_url' . $suffix, '' ),
				'icon'    => get_theme_mod( 'psm_rec_global_icon' . $suffix, 'calendar' ),
				'title'   => get_theme_mod( 'psm_rec_global_title' . $suffix, '' ),
				'excerpt' => get_theme_mod( 'psm_rec_global_excerpt' . $suffix, '' ),
				'button'  => get_theme_mod( 'psm_rec_global_button' . $suffix, __( 'Read More', 'philsoc' ) ),
			]
		);
	}

	return $items;
}

/**
 * Register the Recommended Box meta box on pages.
 */
add_action( 'add_meta_boxes', 'philsoc_recommended_add_meta_box' );
function philsoc_recommended_add_meta_box(): void {
	add_meta_box(
		'philsoc_recommended_box',
		__( 'Recommended Boxes (Max 4)', 'philsoc' ),
		'philsoc_recommended_render_meta_box',
		'page',
		'normal',
		'default'
	);
}

/**
 * Render the Recommended Boxes meta box fields.
 *
 * @param WP_Post $post Current page object.
 */
function philsoc_recommended_render_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'philsoc_recommended_save', 'philsoc_recommended_nonce' );

	$enabled = get_post_meta( $post->ID, '_psm_rec_enabled', true ) === '1';
	$heading = (string) get_post_meta( $post->ID, '_psm_rec_heading', true );
	$items   = philsoc_recommended_get_page_items( $post->ID );
	$symbols = function_exists( 'pcore_icons_get_symbols' ) ? ( pcore_icons_get_symbols()['symbols'] ?? [] ) : [];
	$sym_map = [];
	foreach ( $symbols as $sym ) {
		if ( ! empty( $sym['id'] ) ) {
			$sym_map[ (string) $sym['id'] ] = $sym;
		}
	}
	uksort( $sym_map, 'strnatcasecmp' );
	?>
	<style>
		.psm-icon-picker-row {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
		}
		.psm-icon-picker-preview {
			width: 34px;
			height: 34px;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			border-radius: 6px;
			background: rgba(128, 128, 128, 0.14);
			color: inherit;
			flex-shrink: 0;
		}
		.psm-icon-picker-preview svg {
			width: 20px;
			height: 20px;
			fill: currentColor;
		}
		dialog.psm-icon-dialog {
			width: min(860px, 92vw);
			max-height: 84vh;
			padding: 0;
			border: 0;
			border-radius: 12px;
			background: #161b26;
			color: #e5e7eb;
			box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
			overflow: hidden;
		}
		dialog.psm-icon-dialog::backdrop {
			background: rgba(0, 0, 0, 0.65);
		}
		dialog.psm-icon-dialog[open] {
			display: flex;
			flex-direction: column;
		}
		.psm-icon-dialog-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding: 14px 18px;
			background: #111622;
		}
		.psm-icon-dialog-head h2 {
			margin: 0;
			font-size: 16px;
			font-weight: 600;
			color: #fff;
		}
		.psm-icon-dialog-toolbar {
			display: flex;
			align-items: center;
			gap: 12px;
			padding: 12px 18px;
			background: #161b26;
		}
		.psm-icon-dialog-toolbar input[type="search"] {
			flex: 1 1 auto;
			max-width: 380px;
			background: #0d111a;
			color: #f3f4f6;
			border: 0;
			border-radius: 6px;
			padding: 6px 10px;
			box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.14);
		}
		.psm-icon-dialog-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(112px, 1fr));
			gap: 10px;
			padding: 14px 18px 20px;
			overflow-y: auto;
			scrollbar-width: thin;
		}
		.psm-icon-tile {
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 8px;
			padding: 12px 8px;
			border: 0;
			border-radius: 8px;
			background: rgba(255, 255, 255, 0.05);
			color: #e5e7eb;
			cursor: pointer;
			text-align: center;
			transition: background-color 0.15s ease, transform 0.15s ease;
		}
		.psm-icon-tile:hover,
		.psm-icon-tile:focus-visible {
			background: #1e4e79;
			color: #fff;
			outline: none;
		}
		.psm-icon-tile.is-selected {
			background: #2f88b9;
			color: #fff;
			box-shadow: 0 0 0 2px #90caf9;
		}
		.psm-icon-tile[hidden] {
			display: none;
		}
		.psm-icon-tile svg {
			width: 24px;
			height: 24px;
			fill: currentColor;
		}
		.psm-icon-tile-label {
			font-size: 11px;
			line-height: 1.25;
			word-break: break-word;
		}
	</style>

	<p>
		<label>
			<input type="checkbox" name="psm_rec_enabled" value="1" <?php checked( $enabled ); ?> />
			<strong><?php esc_html_e( 'Enable Recommended Boxes for this page', 'philsoc' ); ?></strong>
		</label>
	</p>
	<p class="description">
		<?php esc_html_e( 'Configure up to 4 recommended cards. Empty slots are skipped. Automatically appears below the page content when enabled.', 'philsoc' ); ?>
	</p>
	<table class="form-table" role="presentation" style="margin-top:8px;">
		<tr>
			<th scope="row"><label for="psm_rec_heading"><?php esc_html_e( 'Group Label (optional)', 'philsoc' ); ?></label></th>
			<td>
				<input type="text" class="large-text" id="psm_rec_heading" name="psm_rec_heading" value="<?php echo esc_attr( $heading ); ?>" placeholder="<?php esc_attr_e( 'e.g. Recommended Pages', 'philsoc' ); ?>" />
			</td>
		</tr>
	</table>

	<?php
	$last_filled_index = 0;
	foreach ( $items as $idx => $it ) {
		if ( $it['page_id'] > 0 || $it['url'] !== '' || $it['title'] !== '' || $it['excerpt'] !== '' ) {
			$last_filled_index = $idx;
		}
	}
	$has_hidden_slots = $last_filled_index < ( count( $items ) - 1 );
	?>

	<div id="psmRecSlots">
	<?php foreach ( $items as $index => $item ) : ?>
		<?php
		$num         = $index + 1;
		$icon        = $item['icon'] !== '' ? $item['icon'] : 'calendar';
		$button      = $item['button'] !== '' ? $item['button'] : __( 'Read More', 'philsoc' );
		$current_sym = $sym_map[ $icon ] ?? null;
		$is_hidden   = $index > $last_filled_index;
		?>
		<fieldset class="psm-rec-slot" style="margin-top:16px;padding:12px 16px;background:rgba(128,128,128,0.08);border-radius:6px;"<?php echo $is_hidden ? ' hidden' : ''; ?>>
			<legend style="display:flex;align-items:center;gap:10px;">
				<strong><?php echo esc_html( sprintf( __( 'Recommendation #%d', 'philsoc' ), $num ) ); ?></strong>
				<button type="button" class="button-link button-link-delete psm-rec-remove" data-slot-index="<?php echo esc_attr( (string) $index ); ?>">
					<?php esc_html_e( 'Remove', 'philsoc' ); ?>
				</button>
			</legend>
			<table class="form-table" role="presentation" style="margin-top:0;">
				<tr>
					<th scope="row"><label for="<?php echo esc_attr( 'psm_rec_page_id_' . $num ); ?>"><?php esc_html_e( 'Select Page', 'philsoc' ); ?></label></th>
					<td>
						<?php
						wp_dropdown_pages(
							[
								'name'              => 'psm_rec_items[' . $index . '][page_id]',
								'id'                => 'psm_rec_page_id_' . $num,
								'selected'          => $item['page_id'],
								'show_option_none'  => __( '— Select a page —', 'philsoc' ),
								'option_none_value' => '0',
							]
						);
						?>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="<?php echo esc_attr( 'psm_rec_url_' . $num ); ?>"><?php esc_html_e( 'Custom URL (optional)', 'philsoc' ); ?></label></th>
					<td>
						<input type="url" class="regular-text" id="<?php echo esc_attr( 'psm_rec_url_' . $num ); ?>" name="psm_rec_items[<?php echo esc_attr( (string) $index ); ?>][url]" value="<?php echo esc_attr( $item['url'] ); ?>" placeholder="https://" />
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="<?php echo esc_attr( 'psm_rec_icon_' . $num ); ?>"><?php esc_html_e( 'Icon', 'philsoc' ); ?></label></th>
					<td>
						<div class="psm-icon-picker-row">
							<span class="psm-icon-picker-preview" data-preview-for="<?php echo esc_attr( 'psm_rec_icon_' . $num ); ?>" aria-hidden="true">
								<?php if ( $current_sym ) : ?>
									<svg viewBox="<?php echo esc_attr( $current_sym['viewBox'] ); ?>"><?php echo $current_sym['inner']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
								<?php endif; ?>
							</span>
							<input type="text" class="regular-text" id="<?php echo esc_attr( 'psm_rec_icon_' . $num ); ?>" name="psm_rec_items[<?php echo esc_attr( (string) $index ); ?>][icon]" value="<?php echo esc_attr( $icon ); ?>" placeholder="calendar" />
							<?php if ( ! empty( $sym_map ) ) : ?>
								<button type="button" class="button psm-icon-picker-open" data-target="<?php echo esc_attr( 'psm_rec_icon_' . $num ); ?>">
									<?php esc_html_e( 'Choose Icon…', 'philsoc' ); ?>
								</button>
							<?php endif; ?>
						</div>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="<?php echo esc_attr( 'psm_rec_title_' . $num ); ?>"><?php esc_html_e( 'Title Override (optional)', 'philsoc' ); ?></label></th>
					<td>
						<input type="text" class="large-text" id="<?php echo esc_attr( 'psm_rec_title_' . $num ); ?>" name="psm_rec_items[<?php echo esc_attr( (string) $index ); ?>][title]" value="<?php echo esc_attr( $item['title'] ); ?>" placeholder="<?php esc_attr_e( 'Leave blank to use selected page title', 'philsoc' ); ?>" />
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="<?php echo esc_attr( 'psm_rec_excerpt_' . $num ); ?>"><?php esc_html_e( 'Excerpt Override (optional)', 'philsoc' ); ?></label></th>
					<td>
						<textarea class="large-text" rows="2" id="<?php echo esc_attr( 'psm_rec_excerpt_' . $num ); ?>" name="psm_rec_items[<?php echo esc_attr( (string) $index ); ?>][excerpt]" placeholder="<?php esc_attr_e( 'Leave blank to use selected page excerpt', 'philsoc' ); ?>"><?php echo esc_textarea( $item['excerpt'] ); ?></textarea>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="<?php echo esc_attr( 'psm_rec_button_' . $num ); ?>"><?php esc_html_e( 'Button Label', 'philsoc' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="<?php echo esc_attr( 'psm_rec_button_' . $num ); ?>" name="psm_rec_items[<?php echo esc_attr( (string) $index ); ?>][button]" value="<?php echo esc_attr( $button ); ?>" />
					</td>
				</tr>
			</table>
		</fieldset>
	<?php endforeach; ?>
	</div>

	<p style="margin-top:12px;">
		<button type="button" class="button" id="psmRecAddSlot"<?php echo ! $has_hidden_slots ? ' hidden' : ''; ?>>
			<?php esc_html_e( '+ Add Recommendation', 'philsoc' ); ?>
		</button>
	</p>
	<script>
		(function () {
			var addBtn = document.getElementById('psmRecAddSlot');
			var container = document.getElementById('psmRecSlots');
			if (!addBtn || !container) {
				return;
			}
			function syncAddBtn() {
				addBtn.hidden = !container.querySelector('.psm-rec-slot[hidden]');
			}
			addBtn.addEventListener('click', function () {
				var nextHidden = container.querySelector('.psm-rec-slot[hidden]');
				if (nextHidden) {
					nextHidden.hidden = false;
				}
				syncAddBtn();
			});
			container.addEventListener('click', function (e) {
				var btn = e.target.closest('.psm-rec-remove');
				if (!btn) {
					return;
				}
				var slot = btn.closest('.psm-rec-slot');
				if (!slot) {
					return;
				}
				var select = slot.querySelector('select');
				if (select) { select.value = '0'; }
				slot.querySelectorAll('input[type="url"], input[type="text"], textarea').forEach(function (el) {
					if (el.name && el.name.indexOf('[button]') !== -1) {
						el.value = 'Read More';
					} else if (el.name && el.name.indexOf('[icon]') !== -1) {
						el.value = 'calendar';
					} else {
						el.value = '';
					}
				});
				if (parseInt(btn.getAttribute('data-slot-index'), 10) > 0) {
					slot.hidden = true;
				}
				syncAddBtn();
			});
		})();
	</script>

	<?php if ( ! empty( $sym_map ) ) : ?>
		<dialog id="psmRecIconDialog" class="psm-icon-dialog" aria-labelledby="psmRecIconDialogTitle">
			<div class="psm-icon-dialog-head">
				<h2 id="psmRecIconDialogTitle"><?php esc_html_e( 'Select an Icon', 'philsoc' ); ?></h2>
				<button type="button" class="button psm-icon-dialog-close" aria-label="<?php esc_attr_e( 'Close icon picker', 'philsoc' ); ?>">&times;</button>
			</div>
			<div class="psm-icon-dialog-toolbar">
				<input type="search" id="psmRecIconSearch" placeholder="<?php esc_attr_e( 'Search icons…', 'philsoc' ); ?>" autocomplete="off" />
				<span id="psmRecIconCount" aria-live="polite"><?php echo esc_html( sprintf( __( '%d icons', 'philsoc' ), count( $sym_map ) ) ); ?></span>
			</div>
			<div class="psm-icon-dialog-grid" id="psmRecIconGrid">
				<?php foreach ( $sym_map as $sym_id => $sym ) : ?>
					<button type="button" class="psm-icon-tile" data-icon-id="<?php echo esc_attr( $sym_id ); ?>">
						<svg viewBox="<?php echo esc_attr( $sym['viewBox'] ); ?>" aria-hidden="true"><?php echo $sym['inner']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
						<span class="psm-icon-tile-label"><?php echo esc_html( $sym_id ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
		</dialog>
		<script>
			(function () {
				var dialog = document.getElementById('psmRecIconDialog');
				if (!dialog || typeof dialog.showModal !== 'function') {
					return;
				}
				var searchInput = document.getElementById('psmRecIconSearch');
				var countEl = document.getElementById('psmRecIconCount');
				var grid = document.getElementById('psmRecIconGrid');
				var tiles = Array.prototype.slice.call(grid.querySelectorAll('.psm-icon-tile'));
				var closeBtn = dialog.querySelector('.psm-icon-dialog-close');
				var activeInput = null;
				var activeTrigger = null;

				function updateCount(n) {
					countEl.textContent = n + (n === 1 ? ' icon' : ' icons');
				}

				function markSelected(currentId) {
					tiles.forEach(function (tile) {
						tile.classList.toggle('is-selected', tile.getAttribute('data-icon-id') === currentId);
					});
				}

				document.querySelectorAll('.psm-icon-picker-open').forEach(function (btn) {
					btn.addEventListener('click', function () {
						var targetId = btn.getAttribute('data-target');
						activeInput = document.getElementById(targetId);
						activeTrigger = btn;
						if (!activeInput) {
							return;
						}
						searchInput.value = '';
						tiles.forEach(function (tile) { tile.hidden = false; });
						updateCount(tiles.length);
						markSelected(activeInput.value.trim());
						dialog.showModal();
						searchInput.focus();
					});
				});

				searchInput.addEventListener('input', function () {
					var q = searchInput.value.trim().toLowerCase();
					var visible = 0;
					tiles.forEach(function (tile) {
						var match = !q || tile.getAttribute('data-icon-id').toLowerCase().indexOf(q) !== -1;
						tile.hidden = !match;
						if (match) { visible++; }
					});
					updateCount(visible);
				});

				grid.addEventListener('click', function (e) {
					var tile = e.target.closest('.psm-icon-tile');
					if (!tile) {
						return;
					}
					var id = tile.getAttribute('data-icon-id');
					if (dialog.dataset.mode === 'editor') {
						if (typeof window.send_to_editor === 'function') {
							window.send_to_editor('[ic icon="' + id.replace(/^icon-/, '') + '" class="font-i"][/ic]');
						}
						dialog.dataset.mode = '';
						dialog.close();
						if (activeTrigger) {
							activeTrigger.focus();
						}
						return;
					}
					if (!activeInput) {
						return;
					}
					activeInput.value = id;
					var preview = document.querySelector('[data-preview-for="' + activeInput.id + '"]');
					var svg = tile.querySelector('svg');
					if (preview && svg) {
						preview.innerHTML = svg.outerHTML;
					}
					dialog.close();
					if (activeTrigger) {
						activeTrigger.focus();
					}
				});

				var editorInsertBtn = document.getElementById('psmInsertIconBtn');
				if (editorInsertBtn) {
					editorInsertBtn.addEventListener('click', function () {
						activeInput = null;
						activeTrigger = editorInsertBtn;
						dialog.dataset.mode = 'editor';
						searchInput.value = '';
						tiles.forEach(function (tile) { tile.hidden = false; });
						updateCount(tiles.length);
						dialog.showModal();
						searchInput.focus();
					});
				}

				closeBtn.addEventListener('click', function () {
					dialog.close();
				});

				dialog.addEventListener('click', function (e) {
					if (e.target === dialog) {
						dialog.close();
					}
				});
			})();
		</script>
	<?php endif; ?>
	<?php
}

/**
 * Save Recommended Boxes meta fields.
 *
 * @param int $post_id Saved post ID.
 */
add_action( 'save_post_page', 'philsoc_recommended_save_meta_box' );
function philsoc_recommended_save_meta_box( int $post_id ): void {
	if ( ! isset( $_POST['philsoc_recommended_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['philsoc_recommended_nonce'] ) ), 'philsoc_recommended_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

	$enabled = ! empty( $_POST['psm_rec_enabled'] ) ? '1' : '0';
	$heading = isset( $_POST['psm_rec_heading'] ) ? sanitize_text_field( wp_unslash( $_POST['psm_rec_heading'] ) ) : '';
	update_post_meta( $post_id, '_psm_rec_enabled', $enabled );
	update_post_meta( $post_id, '_psm_rec_heading', $heading );

	$raw_items = isset( $_POST['psm_rec_items'] ) && is_array( $_POST['psm_rec_items'] )
		? wp_unslash( $_POST['psm_rec_items'] )
		: [];

	$clean_items = [];
	for ( $i = 0; $i < PHILSOC_REC_MAX_ITEMS; $i++ ) {
		$row           = isset( $raw_items[ $i ] ) && is_array( $raw_items[ $i ] ) ? $raw_items[ $i ] : [];
		$clean_items[] = philsoc_recommended_normalize_item( $row );
	}

	update_post_meta( $post_id, '_psm_rec_items', $clean_items );
}

/**
 * Render a single recommended card HTML.
 *
 * @param array{page_id:int,url:string,icon:string,title:string,excerpt:string,button:string} $item Item data.
 * @return string Card HTML, or empty string if missing required url/title.
 */
function philsoc_recommended_render_card( array $item ): string {
	$target_id = $item['page_id'];
	$url       = $item['url'];
	$icon      = $item['icon'];
	$title     = $item['title'];
	$excerpt   = $item['excerpt'];
	$button    = $item['button'];

	if ( $target_id > 0 ) {
		if ( $url === '' ) {
			$url = (string) get_permalink( $target_id );
		}
		if ( $title === '' ) {
			$title = get_the_title( $target_id );
		}
		if ( $excerpt === '' ) {
			$raw_excerpt = get_post_field( 'post_excerpt', $target_id );
			if ( $raw_excerpt !== '' ) {
				$excerpt = $raw_excerpt;
			} else {
				$raw_content = get_post_field( 'post_content', $target_id );
				$excerpt     = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $raw_content ) ), 20, '…' );
			}
		}
	}

	if ( $url === '' || $title === '' ) {
		return '';
	}

	if ( $icon === '' ) {
		$icon = 'calendar';
	}
	if ( $button === '' ) {
		$button = __( 'Read More', 'philsoc' );
	}

	$icon = preg_replace( '/^icon-/', '', (string) $icon );
	$icon_html = shortcode_exists( 'ic' )
		? do_shortcode( '[ic icon="' . esc_attr( $icon ) . '" class="font-i"][/ic]' )
		: '';

	ob_start();
	?>
	<div class="fbox ovfh tall-me cnbl pads-2r p-rel bboffwhite bords-pill" itemprop="significantLink">
		<?php if ( $icon_html !== '' ) : ?>
			<div class="b-icon square-me o p-abs text-center pull-right center-g">
				<?php echo $icon_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- output of trusted [ic] shortcode. ?>
			</div>
		<?php endif; ?>
		<h3 class="inline-block-me black-me title" itemprop="name"><?php echo esc_html( $title ); ?></h3>
		<?php if ( $excerpt !== '' ) : ?>
			<div class="mb-1"><?php echo esc_html( $excerpt ); ?></div>
		<?php endif; ?>
		<a itemprop="url" href="<?php echo esc_url( $url ); ?>" class="inline-block-me bshads cwhite font-d8">
			<span class="inline-block-me psm51blue pads-b bw pads-b bords-pill"><?php echo esc_html( $button ); ?></span>
		</a>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Render the Recommended Boxes shortcode [psm_recommended].
 *
 * Supports page meta / Customizer defaults (up to 4 cards) or inline single-card attributes:
 * [psm_recommended id="123" url="" icon="calendar" title="" excerpt="" button="See Events"]
 *
 * @param array<string, mixed>|string $atts Shortcode attributes.
 * @return string HTML markup.
 */
add_shortcode( 'psm_recommended', 'philsoc_recommended_shortcode' );
function philsoc_recommended_shortcode( $atts = [] ): string {
	$atts = shortcode_atts(
		[
			'id'      => '',
			'url'     => '',
			'icon'    => '',
			'title'   => '',
			'excerpt' => '',
			'button'  => '',
		],
		is_array( $atts ) ? $atts : [],
		'psm_recommended'
	);

	$has_inline = ( $atts['id'] !== '' || $atts['url'] !== '' );
	$heading    = '';

	if ( $has_inline ) {
		$items = [
			philsoc_recommended_normalize_item(
				[
					'page_id' => $atts['id'],
					'url'     => $atts['url'],
					'icon'    => $atts['icon'],
					'title'   => $atts['title'],
					'excerpt' => $atts['excerpt'],
					'button'  => $atts['button'],
				]
			),
		];
	} else {
		$post_id      = get_the_ID();
		$page_enabled = $post_id && get_post_meta( $post_id, '_psm_rec_enabled', true ) === '1';

		if ( $page_enabled ) {
			$heading = (string) get_post_meta( (int) $post_id, '_psm_rec_heading', true );
			$items   = philsoc_recommended_get_page_items( (int) $post_id );
		} elseif ( get_theme_mod( 'psm_rec_global_enabled', false ) ) {
			$heading = (string) get_theme_mod( 'psm_rec_global_heading', '' );
			$items   = philsoc_recommended_get_global_items();
		} else {
			return '';
		}
	}

	$cards = [];
	foreach ( $items as $item ) {
		$card = philsoc_recommended_render_card( $item );
		if ( $card !== '' ) {
			$cards[] = $card;
		}
	}

	if ( empty( $cards ) ) {
		return '';
	}

	$count        = count( $cards );
	$column_class = '';
	if ( $count === 2 ) {
		$column_class = ' g-half-columns';
	} elseif ( $count === 3 ) {
		$column_class = ' g-3-columns';
	} elseif ( $count >= 4 ) {
		$column_class = ' g-4-columns';
	}

	$heading_html = $heading !== ''
		? '<h2 class="mb-2">' . esc_html( $heading ) . '</h2>'
		: '';

	return '<section class="psm-recommended-section" style="margin-top:2.5rem;">' . $heading_html . '<div class="d-grid grid-12' . esc_attr( $column_class ) . ' gap-2 mb-2">' . implode( '', $cards ) . '</div></section>';
}

/**
 * Register Customizer defaults for up to 4 Recommended Boxes.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
add_action( 'customize_register', 'philsoc_recommended_customize_register' );
function philsoc_recommended_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'philsoc_recommended_section',
		[
			'title'       => __( 'Recommended Boxes (Max 4)', 'philsoc' ),
			'description' => __( 'Global fallback defaults shown below pages that do not have per-page recommendations enabled. Empty slots are skipped. To set custom cards for a specific page (with the visual SVG icon picker), use the "Recommended Boxes (Max 4)" meta box in the Page Editor — per-page settings are saved separately and override these defaults.', 'philsoc' ),
			'priority'    => 130,
		]
	);

	$wp_customize->add_setting(
		'psm_rec_global_enabled',
		[
			'default'           => false,
			'type'              => 'theme_mod',
			'sanitize_callback' => 'rest_sanitize_boolean',
		]
	);
	$wp_customize->add_control(
		'psm_rec_global_enabled',
		[
			'label'   => __( 'Enable globally on pages', 'philsoc' ),
			'section' => 'philsoc_recommended_section',
			'type'    => 'checkbox',
		]
	);

	$wp_customize->add_setting(
		'psm_rec_global_heading',
		[
			'default'           => '',
			'type'              => 'theme_mod',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'psm_rec_global_heading',
		[
			'label'       => __( 'Group Label (optional)', 'philsoc' ),
			'description' => __( 'Shown above the recommended cards.', 'philsoc' ),
			'section'     => 'philsoc_recommended_section',
			'type'        => 'text',
		]
	);

	for ( $i = 1; $i <= PHILSOC_REC_MAX_ITEMS; $i++ ) {
		$suffix = $i === 1 ? '' : '_' . $i;
		$label  = sprintf( __( 'Box %d: ', 'philsoc' ), $i );

		$wp_customize->add_setting(
			'psm_rec_global_page_id' . $suffix,
			[
				'default'           => 0,
				'type'              => 'theme_mod',
				'sanitize_callback' => 'absint',
			]
		);
		$wp_customize->add_control(
			'psm_rec_global_page_id' . $suffix,
			[
				'label'   => $label . __( 'Select Page', 'philsoc' ),
				'section' => 'philsoc_recommended_section',
				'type'    => 'dropdown-pages',
			]
		);

		$wp_customize->add_setting(
			'psm_rec_global_url' . $suffix,
			[
				'default'           => '',
				'type'              => 'theme_mod',
				'sanitize_callback' => 'esc_url_raw',
			]
		);
		$wp_customize->add_control(
			'psm_rec_global_url' . $suffix,
			[
				'label'   => $label . __( 'Custom URL (optional)', 'philsoc' ),
				'section' => 'philsoc_recommended_section',
				'type'    => 'url',
			]
		);

		$wp_customize->add_setting(
			'psm_rec_global_icon' . $suffix,
			[
				'default'           => 'calendar',
				'type'              => 'theme_mod',
				'sanitize_callback' => 'sanitize_key',
			]
		);
		$wp_customize->add_control(
			'psm_rec_global_icon' . $suffix,
			[
				'label'       => $label . __( 'Icon', 'philsoc' ),
				'description' => __( 'SVG icon ID from psm-core (e.g. calendar, book, link).', 'philsoc' ),
				'section'     => 'philsoc_recommended_section',
				'type'        => 'text',
			]
		);

		$wp_customize->add_setting(
			'psm_rec_global_title' . $suffix,
			[
				'default'           => '',
				'type'              => 'theme_mod',
				'sanitize_callback' => 'sanitize_text_field',
			]
		);
		$wp_customize->add_control(
			'psm_rec_global_title' . $suffix,
			[
				'label'   => $label . __( 'Title Override (optional)', 'philsoc' ),
				'section' => 'philsoc_recommended_section',
				'type'    => 'text',
			]
		);

		$wp_customize->add_setting(
			'psm_rec_global_excerpt' . $suffix,
			[
				'default'           => '',
				'type'              => 'theme_mod',
				'sanitize_callback' => 'sanitize_textarea_field',
			]
		);
		$wp_customize->add_control(
			'psm_rec_global_excerpt' . $suffix,
			[
				'label'   => $label . __( 'Excerpt Override (optional)', 'philsoc' ),
				'section' => 'philsoc_recommended_section',
				'type'    => 'textarea',
			]
		);

		$wp_customize->add_setting(
			'psm_rec_global_button' . $suffix,
			[
				'default'           => __( 'Read More', 'philsoc' ),
				'type'              => 'theme_mod',
				'sanitize_callback' => 'sanitize_text_field',
			]
		);
		$wp_customize->add_control(
			'psm_rec_global_button' . $suffix,
			[
				'label'   => $label . __( 'Button Label', 'philsoc' ),
				'section' => 'philsoc_recommended_section',
				'type'    => 'text',
			]
		);
	}
}

/**
 * Automatically append the Recommended Boxes after page content when enabled.
 *
 * @param string $content Page content HTML.
 * @return string
 */
add_filter( 'the_content', 'philsoc_recommended_append_to_content', 20 );
function philsoc_recommended_append_to_content( string $content ): string {
	if ( is_admin() || ! is_page() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	if ( has_shortcode( $content, 'psm_recommended' ) || ( function_exists( 'has_block' ) && has_block( 'philsoc/recommended-boxes', $content ) ) ) {
		return $content;
	}

	$boxes = philsoc_recommended_shortcode();
	return $boxes !== '' ? $content . "\n" . $boxes : $content;
}

/**
 * Register the Recommended Boxes block entry for the Block Editor (zero-build dynamic block).
 */
add_action( 'init', 'philsoc_recommended_register_block' );
function philsoc_recommended_register_block(): void {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}

	register_block_type(
		'philsoc/recommended-boxes',
		[
			'api_version'     => 2,
			'title'           => __( 'Recommended Boxes', 'philsoc' ),
			'description'     => __( 'Displays the Recommended Boxes configured for this page (or global defaults).', 'philsoc' ),
			'category'        => 'widgets',
			'icon'            => 'grid-view',
			'render_callback' => 'philsoc_recommended_shortcode',
		]
	);
}

/**
 * Register the lightweight editor-side definition for philsoc/recommended-boxes.
 */
add_action( 'enqueue_block_editor_assets', 'philsoc_recommended_enqueue_block_editor' );
function philsoc_recommended_enqueue_block_editor(): void {
	$js = <<<'JS'
( function ( blocks, element, blockEditor ) {
	if ( ! blocks || ! element || ! blockEditor ) {
		return;
	}
	blocks.registerBlockType( 'philsoc/recommended-boxes', {
		apiVersion: 2,
		title: 'Recommended Boxes',
		description: 'Displays the Recommended Boxes configured for this page (or global defaults).',
		category: 'widgets',
		icon: 'grid-view',
		supports: { html: false, multiple: false },
		edit: function () {
			var blockProps = blockEditor.useBlockProps( {
				style: {
					padding: '12px 16px',
					background: 'rgba(128,128,128,0.1)',
					borderRadius: '6px'
				}
			} );
			return element.createElement(
				'div',
				blockProps,
				element.createElement( 'strong', null, 'Recommended Boxes' ),
				element.createElement(
					'p',
					{ style: { margin: '4px 0 0', opacity: 0.8 } },
					'Outputs the cards configured in the "Recommended Boxes (Max 4)" meta box below (or Customizer defaults).'
				)
			);
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor );
JS;

	wp_register_script(
		'philsoc-recommended-block',
		'',
		[ 'wp-blocks', 'wp-element', 'wp-block-editor' ],
		null,
		true
	);
	wp_enqueue_script( 'philsoc-recommended-block' );
	wp_add_inline_script( 'philsoc-recommended-block', $js );
}

/**
 * Add an "Insert Icon" button beside Add Media in the Classic Editor on pages.
 */
add_action( 'media_buttons', 'philsoc_recommended_media_button', 15 );
function philsoc_recommended_media_button(): void {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || $screen->post_type !== 'page' ) {
		return;
	}
	if ( ! function_exists( 'pcore_icons_get_symbols' ) ) {
		return;
	}
	echo '<button type="button" id="psmInsertIconBtn" class="button" style="display:inline-flex;align-items:center;gap:5px;vertical-align:top;margin-left:6px;"><span class="dashicons dashicons-star-filled" style="font-size:16px;width:16px;height:16px;line-height:1;"></span>' . esc_html__( 'Insert Icon', 'philsoc' ) . '</button>';
}

/**
 * Add "Template" and "Recommended" status columns to the Pages list table.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
add_filter( 'manage_pages_columns', 'philsoc_pages_add_admin_columns' );
function philsoc_pages_add_admin_columns( array $columns ): array {
	$columns['psm_template']    = __( 'Template', 'philsoc' );
	$columns['psm_recommended'] = __( 'Recommended', 'philsoc' );
	return $columns;
}

/**
 * Render custom column content in the Pages list table.
 *
 * @param string $column  Column key.
 * @param int    $post_id Page ID.
 */
add_action( 'manage_pages_custom_column', 'philsoc_pages_render_admin_columns', 10, 2 );
function philsoc_pages_render_admin_columns( string $column, int $post_id ): void {
	if ( $column === 'psm_template' ) {
		$slug = get_page_template_slug( $post_id );
		if ( ! $slug ) {
			echo '<span style="opacity:0.55;">' . esc_html__( 'Default', 'philsoc' ) . '</span>';
			return;
		}
		$templates = wp_get_theme()->get_page_templates();
		$label     = $templates[ $slug ] ?? basename( $slug );
		echo esc_html( $label );
		return;
	}

	if ( $column === 'psm_recommended' ) {
		$enabled = get_post_meta( $post_id, '_psm_rec_enabled', true ) === '1';
		if ( ! $enabled ) {
			echo '<span style="opacity:0.45;">—</span>';
			return;
		}
		$items = philsoc_recommended_get_page_items( $post_id );
		$count = 0;
		foreach ( $items as $item ) {
			if ( $item['page_id'] > 0 || ( $item['url'] !== '' && $item['title'] !== '' ) ) {
				$count++;
			}
		}
		if ( $count > 0 ) {
			echo '<strong>' . esc_html( sprintf( _n( '%d card', '%d cards', $count, 'philsoc' ), $count ) ) . '</strong>';
		} else {
			echo '<span style="opacity:0.6;">' . esc_html__( 'Enabled (empty)', 'philsoc' ) . '</span>';
		}
	}
}
