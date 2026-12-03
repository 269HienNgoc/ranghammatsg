<?php
/**
 * Slug ảnh (attachment) luôn có tiền tố "img-".
 *
 * Lý do: WordPress bắt slug attachment duy nhất trên MỌI loại bài, và khi kiểm tra slug page (loại có phân cấp)
 * core cũng so với attachment → có ảnh "nieng-rang" thì page "Niềng răng" bị thành "nieng-rang-2".
 * Gắn "img-" cho slug ảnh → ảnh và page/post không còn tranh slug.
 *
 * - Ảnh mới / ảnh được lưu lại: filter `wp_unique_post_slug`.
 * - Ảnh cũ: Công cụ → "Slug ảnh (img-)", đổi theo lô (RHM_ATTACHMENT_SLUG_BATCH ảnh / lần bấm).
 *   Chỉ đổi post_name; file ảnh, URL file, srcset, nội dung bài không đổi. Slug cũ lưu vào meta `_wp_old_slug`.
 *
 * @package themeranghammatsg
 */

defined( 'ABSPATH' ) || exit;

const RHM_ATTACHMENT_SLUG_PREFIX = 'img-';
const RHM_ATTACHMENT_SLUG_BATCH  = 200;

/**
 * Slug mong muốn (chưa kiểm tra trùng) có tiền tố "img-".
 *
 * @param string $slug Slug gốc.
 */
function rhm_attachment_prefixed_slug( string $slug ): string {
	if ( str_starts_with( $slug, RHM_ATTACHMENT_SLUG_PREFIX ) ) {
		return $slug;
	}

	// Cột post_name tối đa 200 ký tự: chừa chỗ cho tiền tố.
	return RHM_ATTACHMENT_SLUG_PREFIX . _truncate_post_slug( $slug, 200 - strlen( RHM_ATTACHMENT_SLUG_PREFIX ) );
}

/**
 * Gắn tiền tố "img-" khi WordPress tạo slug cho attachment.
 *
 * Dùng $original_slug (slug trước khi core thêm "-2") → ảnh trùng tên page ra "img-x", không ra "img-x-2".
 * Gọi lại wp_unique_post_slug() với slug đã có tiền tố để core vẫn đảm bảo duy nhất; lần gọi đó
 * có tiền tố nên filter này bỏ qua (không đệ quy).
 *
 * @param string $slug          Slug core đã làm duy nhất.
 * @param int    $post_id       ID attachment.
 * @param string $post_status   Trạng thái.
 * @param string $post_type     Loại bài.
 * @param int    $post_parent   ID bài cha.
 * @param string $original_slug Slug trước khi làm duy nhất.
 */
function rhm_attachment_unique_slug( $slug, $post_id, $post_status, $post_type, $post_parent, $original_slug ) {
	if ( 'attachment' !== $post_type || '' === (string) $original_slug ) {
		return $slug;
	}

	if ( str_starts_with( (string) $original_slug, RHM_ATTACHMENT_SLUG_PREFIX ) ) {
		return $slug;
	}

	return wp_unique_post_slug( rhm_attachment_prefixed_slug( (string) $original_slug ), (int) $post_id, (string) $post_status, 'attachment', (int) $post_parent );
}
add_filter( 'wp_unique_post_slug', 'rhm_attachment_unique_slug', 10, 6 );

/**
 * Tên file ảnh upload mới cũng có tiền tố "img-" (vd doi-tac.jpg → img-doi-tac.jpg).
 *
 * Chạy trước khi WordPress lưu file (wp_handle_upload / wp_handle_sideload) → file gốc + mọi thumbnail
 * đều mang tên mới. Tiêu đề ảnh vẫn lấy theo tên file gốc (media_handle_upload đọc tên trước bộ lọc).
 * Chỉ áp dụng cho file ảnh (MIME image/*); ảnh cũ KHÔNG đổi tên file (URL đã dùng trong nội dung, Google Images).
 *
 * @param array $file Mảng file kiểu $_FILES (name, type, tmp_name, error, size).
 */
function rhm_attachment_prefix_filename( $file ) {
	if ( ! is_array( $file ) || empty( $file['name'] ) || ! empty( $file['error'] ) ) {
		return $file;
	}

	$name  = (string) $file['name'];
	$check = wp_check_filetype( $name );
	if ( empty( $check['type'] ) || ! str_starts_with( $check['type'], 'image/' ) ) {
		return $file;
	}

	if ( 0 !== stripos( $name, RHM_ATTACHMENT_SLUG_PREFIX ) ) {
		$file['name'] = RHM_ATTACHMENT_SLUG_PREFIX . $name;
	}

	return $file;
}
add_filter( 'wp_handle_upload_prefilter', 'rhm_attachment_prefix_filename' );
add_filter( 'wp_handle_sideload_prefilter', 'rhm_attachment_prefix_filename' );

/**
 * Bỏ "img-" khỏi TIÊU ĐỀ ảnh mới (sideload/REST lấy tiêu đề theo tên file đã đổi).
 * Tiêu đề dùng làm alt dự phòng (rhm_landing_image_alt()…) nên không để tiền tố kỹ thuật lọt ra.
 * Slug đã tính xong trước bộ lọc này nên vẫn giữ "img-".
 *
 * @param array $data    Dữ liệu attachment sắp ghi.
 * @param array $postarr Dữ liệu gốc truyền vào wp_insert_attachment().
 */
function rhm_attachment_clean_title( $data, $postarr ) {
	if ( empty( $postarr['ID'] ) && isset( $data['post_title'] ) && 0 === stripos( (string) $data['post_title'], RHM_ATTACHMENT_SLUG_PREFIX ) ) {
		$data['post_title'] = substr( (string) $data['post_title'], strlen( RHM_ATTACHMENT_SLUG_PREFIX ) );
	}

	return $data;
}
add_filter( 'wp_insert_attachment_data', 'rhm_attachment_clean_title', 10, 2 );

/**
 * Số ảnh chưa có tiền tố.
 */
function rhm_attachment_slug_pending_count(): int {
	global $wpdb;

	return (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_name NOT LIKE %s",
			$wpdb->esc_like( RHM_ATTACHMENT_SLUG_PREFIX ) . '%'
		)
	);
}

/**
 * Đổi slug 1 lô ảnh cũ. Trả về số ảnh đã đổi.
 *
 * Ghi thẳng post_name bằng $wpdb (nhanh, không chạy hook lưu bài, không đổi post_modified).
 */
function rhm_attachment_slug_migrate_batch( int $limit = RHM_ATTACHMENT_SLUG_BATCH ): int {
	global $wpdb;

	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT ID, post_name, post_title, post_parent FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_name NOT LIKE %s ORDER BY ID ASC LIMIT %d",
			$wpdb->esc_like( RHM_ATTACHMENT_SLUG_PREFIX ) . '%',
			$limit
		)
	);

	$done = 0;
	foreach ( $rows as $row ) {
		$id   = (int) $row->ID;
		$base = (string) $row->post_name;
		if ( '' === $base ) {
			$base = sanitize_title( (string) $row->post_title );
		}
		if ( '' === $base ) {
			$base = (string) $id;
		}

		// Có tiền tố → filter bỏ qua, core chỉ kiểm tra trùng.
		$new = wp_unique_post_slug( rhm_attachment_prefixed_slug( $base ), $id, 'inherit', 'attachment', (int) $row->post_parent );

		if ( false === $wpdb->update( $wpdb->posts, array( 'post_name' => $new ), array( 'ID' => $id ) ) ) {
			continue;
		}

		if ( '' !== (string) $row->post_name ) {
			add_post_meta( $id, '_wp_old_slug', (string) $row->post_name );
		}
		clean_post_cache( $id );
		++$done;
	}

	return $done;
}

/**
 * Trang Công cụ → "Slug ảnh (img-)".
 */
function rhm_attachment_slug_admin_menu(): void {
	add_management_page(
		__( 'Slug ảnh (img-)', 'themeranghammatsg' ),
		__( 'Slug ảnh (img-)', 'themeranghammatsg' ),
		'manage_options',
		'rhm-attachment-slug',
		'rhm_attachment_slug_render_page'
	);
}
add_action( 'admin_menu', 'rhm_attachment_slug_admin_menu' );

/**
 * In trang công cụ.
 */
function rhm_attachment_slug_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$pending = rhm_attachment_slug_pending_count();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- chỉ đọc số để hiển thị thông báo.
	$done = isset( $_GET['rhm_done'] ) ? absint( $_GET['rhm_done'] ) : null;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Slug ảnh (img-)', 'themeranghammatsg' ); ?></h1>

		<?php if ( null !== $done ) : ?>
			<div class="notice notice-success is-dismissible">
				<p>
					<?php
					/* translators: %d: số ảnh đã đổi slug. */
					echo esc_html( sprintf( __( 'Đã đổi slug %d ảnh.', 'themeranghammatsg' ), $done ) );
					?>
				</p>
			</div>
		<?php endif; ?>

		<p><?php esc_html_e( 'Slug ảnh có tiền tố "img-" để không trùng slug với trang / bài viết (tránh slug trang bị thêm "-2"). Ảnh upload mới tự có tiền tố; công cụ này đổi các ảnh cũ.', 'themeranghammatsg' ); ?></p>
		<p><?php esc_html_e( 'Chỉ đổi slug (post_name) của ảnh: file ảnh, đường dẫn file và nội dung bài viết không đổi. Slug cũ được lưu vào meta _wp_old_slug.', 'themeranghammatsg' ); ?></p>

		<p>
			<strong>
				<?php
				/* translators: %d: số ảnh chưa có tiền tố. */
				echo esc_html( sprintf( __( 'Ảnh chưa có tiền tố: %d', 'themeranghammatsg' ), $pending ) );
				?>
			</strong>
		</p>

		<?php if ( $pending > 0 ) : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="rhm_attachment_slug_migrate">
				<?php wp_nonce_field( 'rhm_attachment_slug_migrate' ); ?>
				<?php
				submit_button(
					/* translators: %d: số ảnh mỗi lần. */
					sprintf( __( 'Cập nhật %d ảnh', 'themeranghammatsg' ), min( $pending, RHM_ATTACHMENT_SLUG_BATCH ) ),
					'primary',
					'submit',
					false
				);
				?>
			</form>
		<?php else : ?>
			<p><?php esc_html_e( 'Mọi ảnh đã có tiền tố.', 'themeranghammatsg' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Xử lý nút "Cập nhật": đổi 1 lô rồi quay lại trang công cụ.
 */
function rhm_attachment_slug_handle_migrate(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bạn không có quyền thực hiện thao tác này.', 'themeranghammatsg' ), 403 );
	}
	check_admin_referer( 'rhm_attachment_slug_migrate' );

	$done = rhm_attachment_slug_migrate_batch();

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'     => 'rhm-attachment-slug',
				'rhm_done' => $done,
			),
			admin_url( 'tools.php' )
		)
	);
	exit;
}
add_action( 'admin_post_rhm_attachment_slug_migrate', 'rhm_attachment_slug_handle_migrate' );
