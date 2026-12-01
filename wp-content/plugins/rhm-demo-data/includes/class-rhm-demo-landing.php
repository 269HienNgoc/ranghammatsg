<?php
/**
 * Trang landing mẫu "Giới thiệu" (Page Template page-templates/tpl-gioi-thieu.php của theme): đủ mọi section
 * của chủ đề, nội dung theo thiết kế trang Giới thiệu, ảnh sinh bằng GD.
 *
 * - Field khớp theme: themeranghammatsg/inc/landing/ (Flexible Content "rhm_landing_sections", chủ đề slug "about").
 * - Ghi meta theo đúng định dạng ACF lưu (value + "_name" => field key; flexible = mảng tên layout;
 *   repeater = số dòng + name_i_sub) → ACF PRO đọc được ngay, kể cả khi lúc tạo ACF chưa bật.
 * - Chạy lại: cập nhật đúng trang mẫu cũ (meta _rhm_demo = landing), không tạo trang trùng.
 * - Icon (highlights, cards, ô nổi bật) là tên file trong themeranghammatsg/assets/icons/landing/.
 *
 * @package rhm-demo-data
 */

defined( 'ABSPATH' ) || exit;

final class RHM_Demo_Landing {

	public const TEMPLATE = 'page-templates/tpl-gioi-thieu.php';

	/** Slug chủ đề trong rhm_landing_templates() của theme → tiền tố key field ACF. */
	private const THEME_SLUG = 'about';

	private const FIELD = 'rhm_landing_sections';

	private const MARK = 'landing';

	/** Ảnh cần sinh: slug => [rộng, cao, tùy chọn vẽ] (cùng định dạng RHM_Demo_Content::images()). */
	public static function images(): array {
		$photo = static fn( string $title, string $from = 'primary', string $to = 'deep', string $style = 'photo' ): array => array(
			'style' => $style,
			'from'  => $from,
			'to'    => $to,
			'title' => $title,
			'alt'   => $title,
		);

		$list = array(
			'landing-hero'      => array( 1600, 1000, array( 'style' => 'portrait', 'from' => 'mint', 'to' => 'primary', 'title' => 'Nụ cười khỏe đẹp', 'subtitle' => 'Răng Hàm Mặt Sài Gòn · Dữ liệu mẫu', 'alt' => 'Khách hàng mỉm cười tại Nha khoa Răng Hàm Mặt Sài Gòn' ) ),
			'landing-reception' => array( 900, 675, $photo( 'Quầy lễ tân phòng khám', 'teal' ) ),
			'landing-license'   => array( 600, 800, array( 'style' => 'cert', 'title' => 'Giấy phép hoạt động', 'subtitle' => 'Sở Y tế TP. Hồ Chí Minh', 'alt' => 'Giấy phép hoạt động khám chữa bệnh' ) ),
			'landing-promo-1'   => array( 800, 500, $photo( 'All-on-4', 'teal', 'primary' ) ),
			'landing-promo-2'   => array( 800, 500, $photo( 'Khay niềng trong suốt', 'primary', 'teal' ) ),
			'landing-logo'      => array( 360, 84, array( 'style' => 'photo', 'from' => 'deep', 'to' => 'teal', 'title' => 'invisalign', 'alt' => 'Logo Invisalign' ) ),
			'landing-sterile'   => array( 900, 600, $photo( 'Nồi hấp tiệt khuẩn EN 13060', 'deep', 'teal' ) ),
			'landing-material'  => array( 900, 600, $photo( 'Vật liệu chính hãng', 'green', 'teal' ) ),
			'landing-facility'  => array( 1200, 900, $photo( 'Phòng điều trị hiện đại', 'primary', 'teal' ) ),
		);
		foreach ( array( 'Trồng răng Implant', 'Niềng răng', 'Bọc răng sứ', 'Tẩy trắng răng', 'Nha khoa tổng quát' ) as $i => $title ) {
			$list[ 'landing-service-' . ( $i + 1 ) ] = array( 640, 400, $photo( $title, $i % 2 ? 'teal' : 'primary' ) );
		}
		foreach ( array( 'CT Cone Beam', 'iTero 5D Plus', 'Laser Pioon', 'Kính hiển vi', 'Piezotome', 'Star Pen' ) as $i => $title ) {
			$list[ 'landing-tech-' . ( $i + 1 ) ] = array( 400, 400, $photo( $title, $i % 2 ? 'teal' : 'primary' ) );
		}
		foreach ( array( 'Sảnh chờ', 'Phòng điều trị', 'Phòng X-quang', 'Khu tiệt khuẩn' ) as $i => $title ) {
			$list[ 'landing-gallery-' . ( $i + 1 ) ] = array( 1200, 900, $photo( $title, $i % 2 ? 'teal' : 'primary' ) );
		}
		// Section "Tiêu đề + nội dung dài + ảnh lớn": ảnh ngang rộng hết khung.
		$list['landing-text-image'] = array( 1600, 700, $photo( 'Đội ngũ Răng Hàm Mặt Sài Gòn', 'deep', 'primary' ) );
		// Section "Ảnh lớn xếp dọc": tỉ lệ khác nhau (giữ nguyên tỉ lệ khi hiển thị), mô tả = caption; ảnh 3 không có caption.
		$list['landing-stack-1'] = array( 1600, 700, $photo( 'Khu đón tiếp', 'primary', 'teal' ) + array( 'caption' => 'Khu đón tiếp rộng rãi tại chi nhánh Quận 1, mở cửa từ 8:00 đến 20:00 mỗi ngày.' ) );
		$list['landing-stack-2'] = array( 1600, 1000, $photo( 'Phòng phẫu thuật Implant', 'deep', 'primary' ) + array( 'caption' => "Phòng phẫu thuật Implant vô trùng một chiều.\nTrang bị đèn mổ, máy cấy ghép và hệ thống lọc khí HEPA." ) );
		$list['landing-stack-3'] = array( 1600, 900, $photo( 'Phòng chỉnh nha', 'teal', 'deep' ) );
		// Section "Ảnh trước – sau khách hàng": chân dung dọc 3:4 + ảnh trước / sau ngang 3:2.
		foreach ( array( 'Cô Phương Nguyễn', 'Cô Xuân Lê', 'Chú Văn Huy' ) as $i => $name ) {
			$n = $i + 1;
			$list[ 'landing-ba-portrait-' . $n ] = array( 600, 800, array( 'style' => 'portrait', 'from' => $i % 2 ? 'teal' : 'mint', 'to' => 'primary', 'title' => $name, 'alt' => 'Khách hàng ' . $name ) );
			$list[ 'landing-ba-before-' . $n ]   = array( 900, 600, array( 'style' => 'before', 'title' => 'Trước', 'alt' => 'Răng trước điều trị – ' . $name ) );
			$list[ 'landing-ba-after-' . $n ]    = array( 900, 600, array( 'style' => 'after', 'title' => 'Sau', 'alt' => 'Răng sau điều trị – ' . $name ) );
		}
		// Section "Banner ảnh": desktop 1920 × 650, mobile 828 × 620 (đúng kích thước khuyến nghị của layout).
		$banner                      = array( 'style' => 'banner', 'from' => 'primary', 'to' => 'deep', 'title' => 'Ưu đãi Implant tháng này', 'subtitle' => 'Giảm 30% chi phí trụ Implant · Dữ liệu mẫu', 'alt' => 'Ưu đãi giảm 30% chi phí trồng răng Implant' );
		$list['landing-banner']        = array( 1920, 650, $banner );
		$list['landing-banner-mobile'] = array( 828, 620, $banner );
		// Section "Danh sách có icon + ảnh": ảnh cạnh danh sách (4:3) + ảnh rộng hết khung (dưới danh sách).
		$list['landing-list-side'] = array( 1200, 900, $photo( 'Quy trình chuẩn Bộ Y tế', 'primary', 'teal' ) );
		$list['landing-list-wide'] = array( 1600, 600, $photo( 'Không gian điều trị', 'deep', 'teal' ) );
		// Section "Nhóm ảnh 3 cột": ảnh 4:3, 3 ảnh / item.
		foreach ( array( 'Ca Implant 1', 'Ca Implant 2', 'Ca Implant 3', 'Ca niềng răng 1', 'Ca niềng răng 2', 'Ca niềng răng 3' ) as $i => $title ) {
			$list[ 'landing-group-' . ( $i + 1 ) ] = array( 1200, 900, $photo( $title, $i % 2 ? 'teal' : 'primary', 'deep' ) );
		}
		// Section "Chặng đường phát triển": ảnh 4:3 riêng, có chú thích (caption) để thấy chú thích dưới ảnh.
		foreach ( array( 'Khai trương chi nhánh Quận 5', 'Khai trương chi nhánh Gò Vấp', 'Lễ nhận danh hiệu 2023', 'Ký kết chuyển giao công nghệ', 'Đạt chứng nhận ISO 9001', 'Đối tác Invisalign' ) as $i => $title ) {
			$list[ 'landing-timeline-' . ( $i + 1 ) ] = array( 1200, 900, $photo( $title, $i % 2 ? 'teal' : 'primary', 'deep' ) + array( 'caption' => $title ) );
		}
		// Section "Ô ảnh slider + chữ": ảnh 4:3 (khung slider 4:3).
		foreach ( array( 'X-quang Vatech', 'X-quang Vatech – mặt bên', 'Phòng chụp X-quang', 'Ghế nha khoa' ) as $i => $title ) {
			$list[ 'landing-device-' . ( $i + 1 ) ] = array( 1200, 900, $photo( $title, $i % 2 ? 'teal' : 'primary', 'deep' ) );
		}
		// Section "Ảnh lớn + slider tab": ảnh lớn dọc (người mẫu) + ảnh vuông cho ảnh tròn từng slide.
		$list['landing-tabs-model'] = array( 800, 1000, array( 'style' => 'portrait', 'from' => 'mint', 'to' => 'primary', 'title' => 'Nụ cười Veneer', 'alt' => 'Khách hàng mỉm cười sau khi dán sứ Veneer' ) );
		foreach ( self::tab_slides() as $i => $slide ) {
			$list[ 'landing-tabs-' . ( $i + 1 ) ] = array( 600, 600, $photo( $slide[0], $i % 2 ? 'teal' : 'deep', 'primary' ) );
		}
		// Section "Hệ thống phòng khám": ảnh ngang 16:9, 1 ảnh / slide.
		foreach ( self::clinic_slides() as $i => $slide ) {
			$list[ 'landing-clinic-' . ( $i + 1 ) ] = array( 1600, 900, $photo( $slide[0], $i % 2 ? 'teal' : 'primary' ) );
		}
		return $list;
	}

	/** Slide section "Ảnh lớn + slider tab": [tiêu đề, danh sách (mỗi dòng 1 ý)]; slide 2 ảnh tròn bên phải. */
	private static function tab_slides(): array {
		return array(
			array( 'Veneer Emax', "Được chế tác từ gốm thủy tinh Lithium Disilicate.\nĐộ trong mờ tự nhiên và đặc tính thấu quang cao tương tự răng thật.\nKhả năng tương thích cao, không gây kích ứng nướu." ),
			array( 'Veneer Lisi Press', "Sứ ép nguyên khối của GC (Nhật Bản).\nĐộ bền uốn cao, hạn chế nứt vỡ khi ăn nhai.\nMàu sắc ổn định theo thời gian." ),
			array( 'Veneer Lisi Press Ultra Thin', "Mặt dán siêu mỏng, chỉ khoảng 0,2 – 0,3 mm.\nMài răng tối thiểu hoặc không cần mài.\nPhù hợp răng thưa nhẹ, răng ố vàng." ),
			array( 'Veneer Lumineers', "Mặt dán mỏng như kính áp tròng.\nThời gian thực hiện nhanh, chỉ 2 lần hẹn.\nCó thể tháo bỏ khi cần." ),
		);
	}

	/** Slide section "Hệ thống phòng khám": [tiêu đề, chú thích]. */
	/**
	 * Dòng bảng giá Implant mẫu: [ tên, [ [ giá, giá gốc ] × 3 cột ] ] — ô [ '', '' ] = không có gói đó.
	 *
	 * @return array<int, array{0: string, 1: array<int, array{0: string, 1: string}>}>
	 */
	private static function price_rows(): array {
		$none = array( '', '' );
		return array(
			array( 'Implant DIO (Hàn Quốc - Bảo hành 7 năm)', array( array( '15.000.000', '' ), array( '117.000.000', '130.000.000' ), array( '153.000.000', '170.000.000' ) ) ),
			array( 'Implant Dentium (Hàn Quốc - Bảo hành 10 năm)', array( array( '20.000.000', '' ), $none, $none ) ),
			array( 'Implant Dentium Superline (Mỹ - Bảo hành 15 năm)', array( array( '25.000.000', '' ), $none, $none ) ),
			array( 'Implant MIS C1 (Đức/Israel - Bảo hành 20 năm)', array( array( '25.500.000', '30.000.000' ), array( '189.000.000', '210.000.000' ), array( '243.000.000', '270.000.000' ) ) ),
			array( 'Implant ETK (Pháp - Bảo hành 20 năm)', array( array( '26.400.000', '33.000.000' ), $none, $none ) ),
			array( 'Implant Nobel Biocare (Thụy Điển/Mỹ - Bảo hành 20 năm)', array( array( '29.750.000', '35.000.000' ), array( '225.000.000', '250.000.000' ), array( '288.000.000', '320.000.000' ) ) ),
			array( 'Implant Straumann SLActive (Thụy Sĩ - Bảo hành 20 năm)', array( array( '37.800.000', '42.000.000' ), array( '252.000.000', '280.000.000' ), array( '306.000.000', '340.000.000' ) ) ),
		);
	}

	private static function clinic_slides(): array {
		return array(
			array( 'Tổng thể mặt tiền', 'Ba chi nhánh nằm tại các tuyến đường lớn của TP.HCM, dễ tìm, có chỗ gửi xe rộng. Mặt tiền nhận diện thống nhất, lối vào bằng phẳng thuận tiện cho người cao tuổi và trẻ nhỏ.' ),
			array( 'Quầy lễ tân', 'Lễ tân hỗ trợ đặt lịch, tư vấn chi phí và thủ tục bảo hiểm ngay khi khách hàng đến.' ),
			array( 'Sảnh chờ', 'Sảnh chờ rộng, thoáng, có nước uống và wifi miễn phí, khu vui chơi riêng cho trẻ nhỏ.' ),
			array( 'Phòng điều trị', 'Phòng điều trị riêng biệt cho từng chuyên khoa, ghế nha đồng bộ, hệ thống hút và lọc khí liên tục.' ),
			array( 'Phòng X-quang', 'Máy CT Cone Beam và X-quang kỹ thuật số cho kết quả nhanh, liều tia thấp.' ),
			array( 'Khu tiệt khuẩn', 'Dụng cụ được tiệt khuẩn bằng nồi hấp chuẩn Châu Âu và đóng gói riêng cho từng khách hàng.' ),
		);
	}

	/**
	 * Các section theo thứ tự trên trang (khớp layout + field của theme). Ảnh = ID trong $img.
	 *
	 * @param array<string, int> $img     slug ảnh => attachment ID.
	 * @param int[]              $doctors ID hồ sơ bác sĩ (có ảnh đại diện) cho section "Bác sĩ tiêu biểu".
	 */
	public static function sections( array $img, array $doctors ): array {
		$rows = array(
			array(
				'acf_fc_layout' => 'hero',
				'eyebrow'       => '',
				'title'         => 'Nha khoa Răng Hàm Mặt Sài Gòn – Vì sức khỏe răng miệng bền lâu',
				'lead'          => 'Thương hiệu đặt sức khỏe lên trên hết, cam kết không chạy theo lợi nhuận mà sử dụng các phương pháp an toàn, hiệu quả cho người bệnh.',
				'description'   => 'Với định hướng nâng cao sức khỏe răng miệng và kiến tạo nụ cười khỏe đẹp cho cộng đồng, đặc biệt là người dân tại TP.HCM, Cần Thơ, Mỹ Tho, Rạch Giá và các khu vực lân cận, Nha Khoa Răng Hàm Mặt Sài Gòn đầu tư mạnh mẽ về đội ngũ bác sĩ, trang thiết bị hiện đại và quy trình kiểm soát vô khuẩn.',
				'image'         => $img['landing-hero'],
				'image_mobile'  => '',
				'booking'       => false,
				'button_text'   => '',
				'button_link'   => '',
			),
			array(
				'acf_fc_layout' => 'highlights',
				'title'         => '',
				'description'   => '',
				'items'         => array(
					array( 'icon' => 'doi-ngu', 'label' => 'Đội ngũ bác sĩ giỏi' ),
					array( 'icon' => 'rang', 'label' => 'Implant & chỉnh nha' ),
					array( 'icon' => 'khien', 'label' => 'Trang thiết bị hiện đại' ),
					array( 'icon' => 'tim', 'label' => 'An toàn điều trị' ),
				),
			),
			array(
				'acf_fc_layout' => 'cards',
				'title'         => 'Sứ mệnh – Tầm nhìn – Giá trị cốt lõi',
				'eyebrow'       => '',
				'description'   => '',
				'image'         => $img['landing-reception'],
				'items'         => array(
					array( 'icon' => 'muc-tieu', 'title' => 'Sứ mệnh', 'text' => 'Hướng đến chăm sóc và bảo vệ sức khỏe răng miệng cộng đồng bằng các giải pháp an toàn, chất lượng và phù hợp.' ),
					array( 'icon' => 'mat', 'title' => 'Tầm nhìn', 'text' => 'Trở thành địa chỉ nha khoa uy tín, được khách hàng tin tưởng lựa chọn.' ),
					array( 'icon' => 'kim-cuong', 'title' => 'Giá trị cốt lõi', 'text' => 'Chuyên môn cao, tận tâm, an toàn, minh bạch và trách nhiệm.' ),
				),
			),
			array(
				'acf_fc_layout' => 'services',
				'title'         => 'Đa dạng dịch vụ nha khoa',
				'description'   => 'Từ điều trị cơ bản đến chuyên sâu, đáp ứng nhu cầu đa dạng của khách hàng.',
				'items'         => array_map(
					static fn( int $n, string $title ): array => array( 'image' => $img[ 'landing-service-' . $n ], 'title' => $title, 'link' => '/' ),
					array( 1, 2, 3, 4, 5 ),
					array( 'Trồng răng Implant', 'Niềng răng', 'Bọc răng sứ', 'Tẩy trắng răng', 'Nha khoa tổng quát' )
				),
			),
			array(
				'acf_fc_layout' => 'doctor-cards',
				'title'         => 'Đội ngũ bác sĩ chuyên môn cao',
				'description'   => 'Nha Khoa Răng Hàm Mặt Sài Gòn quy tụ đội ngũ bác sĩ giàu kinh nghiệm, đặc biệt chuyên sâu về cấy ghép Implant và niềng răng – chỉnh nha.',
				'items'         => array_map(
					static fn( int $id, string $text ): array => array( 'doctor' => $id, 'text' => $text ),
					array_slice( $doctors, 0, 2 ),
					array_slice(
						array(
							'Bác sĩ có nhiều năm kinh nghiệm trong lĩnh vực Implant và chỉnh nha, từng học tập tại Harvard và đạt nhiều chứng chỉ chuyên môn quốc tế.',
							'Bác sĩ chuyên sâu Implant toàn hàm All-on-4, thực hiện thành công nhiều ca trồng răng phức tạp.',
						),
						0,
						min( 2, count( $doctors ) )
					)
				),
			),
			array(
				'acf_fc_layout' => 'feature',
				'width'         => '4',
				'title'         => 'Giấy phép hoạt động',
				'image'         => $img['landing-license'],
				'text'          => 'Phòng khám được cấp giấy phép hoạt động bởi Sở Y tế, đảm bảo tiêu chuẩn khám chữa bệnh.',
				'button_text'   => '',
				'button_link'   => '',
			),
			array(
				'acf_fc_layout' => 'tiles',
				'width'         => '6',
				'title'         => 'Công nghệ hiện đại, điều trị chính xác',
				'items'         => array_map(
					static fn( int $n, string $label ): array => array( 'image' => $img[ 'landing-tech-' . $n ], 'label' => $label ),
					array( 1, 2, 3, 4, 5, 6 ),
					array( "CT\nCone Beam", "iTero\n5D Plus", "Laser\nPioon", "Kính hiển vi\nnha khoa", 'Piezotome', 'Star Pen' )
				),
			),
			array(
				'acf_fc_layout' => 'promo',
				'width'         => '5',
				'title'         => 'Cấy ghép răng toàn hàm All-on-4',
				'subtitle'      => 'Theo tiêu chuẩn Paulo Malo',
				'image'         => $img['landing-promo-1'],
				'logo'          => '',
				'link'          => '/',
			),
			array(
				'acf_fc_layout' => 'promo',
				'width'         => '5',
				'title'         => 'Invisalign Diamond Provider',
				'subtitle'      => 'Nhà cung cấp phương pháp chỉnh nha Invisalign hạng Diamond',
				'image'         => $img['landing-promo-2'],
				'logo'          => $img['landing-logo'],
				'link'          => '',
			),
			array(
				'acf_fc_layout' => 'feature',
				'width'         => '5',
				'title'         => 'Hệ thống vô trùng chuẩn Châu Âu EN 13060',
				'image'         => $img['landing-sterile'],
				'text'          => 'Quy trình vệ sinh, khử khuẩn và tiệt khuẩn dụng cụ theo tiêu chuẩn Châu Âu, đảm bảo an toàn trong từng điều trị.',
				'button_text'   => '',
				'button_link'   => '',
			),
			array(
				'acf_fc_layout' => 'feature',
				'width'         => '5',
				'title'         => 'Vật liệu chính hãng – Bảo hành rõ ràng',
				'image'         => $img['landing-material'],
				'text'          => 'Hợp tác cùng các thương hiệu uy tín như Straumann, Osstem, Invisalign... với chính sách bảo hành minh bạch.',
				'button_text'   => '',
				'button_link'   => '',
			),
			// Ảnh slider + chữ (nhiều item): 2 cột, ảnh phải; item 1 có 3 ảnh (slider), item 2 có 1 ảnh.
			array(
				'acf_fc_layout'  => 'media-slider',
				'title'          => 'Trang thiết bị hiện đại',
				'eyebrow'        => '',
				'description'    => 'Đầu tư thiết bị chẩn đoán và điều trị thế hệ mới, giúp kết quả chính xác và nhẹ nhàng hơn.',
				'columns'        => '2',
				'image_position' => 'right',
				'image_width'    => '60',
				'slider'         => 0,
				'alternate'      => 0,
				'items'          => array(
					array(
						'images' => array( $img['landing-device-1'], $img['landing-device-2'], $img['landing-device-3'] ),
						'title'  => 'Máy chụp X-quang Vatech',
						'text'   => 'Cho hình ảnh sắc nét, hỗ trợ chẩn đoán chính xác.',
					),
					array(
						'images' => array( $img['landing-device-4'] ),
						'title'  => 'Ghế nha khoa đồng bộ',
						'text'   => 'Thiết kế công thái học, giúp khách hàng thoải mái trong suốt quá trình điều trị.',
					),
				),
			),
			array(
				'acf_fc_layout'       => 'intro',
				'title'               => 'Đầu tư mạnh mẽ về cơ sở vật chất',
				'eyebrow'             => '',
				'content'             => '<p>Không gian hiện đại, thiết bị tiên tiến cùng môi trường khám chẩn sạch sẽ, mang đến trải nghiệm dịch vụ tốt nhất cho khách hàng.</p>',
				'image'               => $img['landing-facility'],
				'video'               => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
				'image_position'      => 'left',
				'style'               => '',
				'button_text'         => '',
				'button_link'         => '',
				'callout_icon'        => 'heo-dat',
				'callout_title'       => 'Chi phí hợp lý, chính sách rõ ràng',
				'callout_text'        => 'Mức chi phí phù hợp, minh bạch, hỗ trợ trả góp và chính sách bảo hành rõ ràng.',
				'callout_button_text' => 'Tư vấn chi tiết',
				'callout_button_link' => '#dat-lich',
			),
			// Các section không có trong thiết kế: có sẵn để content xem giao diện, tắt "Hiển thị" nếu không dùng.
			array(
				'acf_fc_layout' => 'stats',
				'title'         => 'Những con số ấn tượng',
				'items'         => array(
					array( 'number' => '15+', 'label' => 'Năm kinh nghiệm' ),
					array( 'number' => '20.000+', 'label' => 'Khách hàng tin chọn' ),
					array( 'number' => '6.000+', 'label' => 'Ca Implant thành công' ),
					array( 'number' => '4', 'label' => 'Cơ sở trên toàn quốc' ),
				),
			),
			array(
				'acf_fc_layout' => 'timeline',
				'eyebrow'       => 'Hành trình',
				'title'         => 'Chặng đường phát triển',
				'description'   => 'Hơn 15 năm đồng hành cùng nụ cười khách hàng, từ phòng khám nhỏ đến hệ thống nha khoa nhiều chi nhánh.',
				// Mốc 0 / 2 / 3 ảnh (lưới) và 5 ảnh (slider) để xem đủ các dạng hiển thị; ảnh landing-timeline-* có chú thích.
				'items'         => array(
					array( 'year' => '2010', 'title' => 'Thành lập phòng khám', 'text' => 'Khởi đầu với 3 ghế nha và đội ngũ 5 bác sĩ tại TP.HCM.', 'images' => array() ),
					array( 'year' => '2015 - 2019', 'title' => 'Mở rộng hệ thống', 'text' => 'Mở thêm 2 chi nhánh tại Quận 5 và Gò Vấp, đầu tư CT Cone Beam.', 'images' => array( $img['landing-timeline-1'], $img['landing-timeline-2'] ) ),
					array(
						'year'   => '2023',
						'title'  => 'Nhiều thành tựu quan trọng',
						'text'   => '<p>Không ngừng nâng chuẩn chuyên môn qua hợp tác với các tổ chức uy tín:</p><ul><li>Được vinh danh Top 10 Nha khoa uy tín Việt Nam 2023.</li><li>Nhận chuyển giao công nghệ trồng răng toàn hàm.</li><li>Đạt chứng nhận ISO 9001:2015 về quản lý chất lượng.</li></ul>',
						'images' => array( $img['landing-timeline-3'], $img['landing-timeline-4'], $img['landing-timeline-5'] ),
					),
					array( 'year' => '2025', 'title' => 'Invisalign Diamond Provider', 'text' => 'Đạt hạng Diamond trong hệ thống chỉnh nha Invisalign.', 'images' => array( $img['landing-timeline-6'], $img['landing-group-1'], $img['landing-group-2'], $img['landing-group-3'], $img['landing-group-4'] ) ),
				),
			),
			array(
				'acf_fc_layout' => 'gallery',
				'eyebrow'       => '',
				'title'         => 'Không gian phòng khám',
				'description'   => 'Không gian sạch sẽ, hiện đại, thân thiện với mọi khách hàng.',
				'images'        => array( $img['landing-gallery-1'], $img['landing-gallery-2'], $img['landing-gallery-3'], $img['landing-gallery-4'] ),
			),
			array(
				'acf_fc_layout' => 'banner',
				'image'         => $img['landing-banner'],
				'image_mobile'  => $img['landing-banner-mobile'],
				'link'          => '#dang-ky', // Neo của section form bên dưới.
				'layout'        => 'full',
			),
			array(
				'acf_fc_layout' => 'text-image',
				'eyebrow'       => 'Về chúng tôi',
				'title'         => 'Câu chuyện Răng Hàm Mặt Sài Gòn',
				'content'       => '<p>Ra đời từ mong muốn mang dịch vụ nha khoa chuẩn bệnh viện đến gần hơn với mọi gia đình, <strong>Răng Hàm Mặt Sài Gòn</strong> bắt đầu từ một phòng khám nhỏ với 3 ghế nha và đội ngũ 5 bác sĩ.</p>'
					. '<h3>Giá trị cốt lõi</h3>'
					. '<ul><li>Chẩn đoán đúng, điều trị đủ — không chỉ định thừa.</li><li>Minh bạch chi phí trước khi điều trị.</li><li>Vô trùng tuyệt đối theo tiêu chuẩn Bộ Y tế.</li></ul>'
					. '<h3>Hôm nay</h3>'
					. '<p>Sau hơn 15 năm, phòng khám có 3 chi nhánh tại TP.HCM, hơn 30 bác sĩ chuyên khoa và đã đồng hành cùng hơn 100.000 khách hàng. Chúng tôi tiếp tục đầu tư công nghệ và đào tạo để mỗi lần điều trị đều an toàn, nhẹ nhàng và bền lâu.</p>',
				'image'         => $img['landing-text-image'],
				// Nút "Xem thêm": cắt giữa danh sách "Giá trị cốt lõi" (theme ≥ 1.4.29).
				'readmore'       => true,
				'readmore_chars' => 250,
			),
			array(
				'acf_fc_layout' => 'image-stack',
				'eyebrow'       => '',
				'title'         => 'Hình ảnh cơ sở vật chất',
				'images'        => array( $img['landing-stack-1'], $img['landing-stack-2'], $img['landing-stack-3'] ),
			),
			array(
				'acf_fc_layout'  => 'icon-list',
				'eyebrow'        => 'Cam kết',
				'title'          => 'Vì sao khách hàng chọn chúng tôi',
				'description'    => 'Mọi ca điều trị đều theo quy trình chuẩn, minh bạch từ lúc thăm khám đến khi tái khám.',
				'icon'           => 'tich',
				'items'          => array(
					array( 'text' => 'Bác sĩ chuyên khoa Răng Hàm Mặt trực tiếp thăm khám và điều trị.', 'icon' => '' ),
					array( 'text' => 'Báo giá rõ ràng trước khi điều trị, không phát sinh chi phí.', 'icon' => 'heo-dat' ),
					array( 'text' => 'Dụng cụ tiệt khuẩn theo chuẩn Châu Âu, đóng gói riêng từng khách.', 'icon' => '' ),
					array( 'text' => "Bảo hành dài hạn cho Implant và răng sứ.\nTái khám định kỳ miễn phí.", 'icon' => '' ),
				),
				'image'          => $img['landing-list-side'],
				'image_position' => 'right',
			),
			array(
				'acf_fc_layout'  => 'icon-list',
				'eyebrow'        => '',
				'title'          => 'Dịch vụ đi kèm miễn phí',
				'description'    => '',
				'icon'           => 'lap-lanh',
				'items'          => array(
					array( 'text' => 'Khám và tư vấn ban đầu', 'icon' => '' ),
					array( 'text' => 'Chụp phim X-quang kỹ thuật số', 'icon' => '' ),
					array( 'text' => 'Cạo vôi răng khi điều trị Implant', 'icon' => '' ),
					array( 'text' => 'Gửi xe và nước uống tại phòng khám', 'icon' => '' ),
					array( 'text' => 'Nhắc lịch tái khám qua Zalo', 'icon' => '' ),
					array( 'text' => 'Hỗ trợ thủ tục bảo hiểm', 'icon' => '' ),
				),
				'image'          => $img['landing-list-wide'],
				'image_position' => 'bottom',
			),
			array(
				'acf_fc_layout'  => 'tab-slider',
				'title'          => 'Các loại dán sứ Veneer trên thị trường',
				'description'    => '',
				'image'          => $img['landing-tabs-model'],
				'image_position' => 'left',
				'button_text'    => 'Tư vấn',
				'items'          => array_map(
					static fn( int $i, array $slide ): array => array(
						'tab'            => '',
						'title'          => $slide[0],
						'image'          => $img[ 'landing-tabs-' . ( $i + 1 ) ],
						'image_position' => 1 === $i ? 'right' : 'left',
						'points'         => $slide[1],
					),
					array_keys( self::tab_slides() ),
					self::tab_slides()
				),
			),
			array(
				'acf_fc_layout' => 'photo-groups',
				'title'         => 'Kết quả điều trị thực tế',
				'description'   => 'Hình ảnh khách hàng đã điều trị tại phòng khám (được sự đồng ý của khách hàng).',
				'items'         => array(
					array(
						'title'  => 'Trồng răng Implant',
						'text'   => 'Phục hồi răng mất bằng trụ Implant, ăn nhai chắc chắn như răng thật.',
						'images' => array( $img['landing-group-1'], $img['landing-group-2'], $img['landing-group-3'] ),
					),
					array(
						'title'  => 'Niềng răng mắc cài & khay trong suốt',
						'text'   => '',
						'images' => array( $img['landing-group-4'], $img['landing-group-5'], $img['landing-group-6'] ),
					),
				),
			),
			array(
				'acf_fc_layout' => 'clinics',
				'title'         => 'Hệ thống phòng khám',
				'description'   => 'Hệ thống phòng khám vận hành trên tiêu chuẩn kiểm soát chất lượng y tế và quy định chuyên môn của Bộ Y tế Việt Nam. Không gian điều trị được chuyên khoa hóa, tách bạch khu vô trùng, phòng chụp phim và các khu kỹ thuật chuyên sâu, giúp mỗi lần điều trị an toàn và chính xác.',
				'branches'      => array(
					array( 'name' => 'RHM Sài Gòn Quận 1', 'map_url' => 'https://maps.google.com/?q=Quan+1+TP+HCM' ),
					array( 'name' => 'RHM Sài Gòn Quận 5', 'map_url' => 'https://maps.google.com/?q=Quan+5+TP+HCM' ),
					array( 'name' => 'RHM Sài Gòn Gò Vấp', 'map_url' => 'https://maps.google.com/?q=Go+Vap+TP+HCM' ),
				),
				'items'         => array_map(
					static fn( int $i, array $slide ): array => array(
						'image' => $img[ 'landing-clinic-' . ( $i + 1 ) ],
						'title' => $slide[0],
						'text'  => $slide[1],
					),
					array_keys( self::clinic_slides() ),
					self::clinic_slides()
				),
				'thumbs'        => 1,
			),
			array(
				'acf_fc_layout' => 'doctors',
				'eyebrow'       => '',
				'title'         => '',
			),
			array(
				'acf_fc_layout' => 'form',
				'eyebrow'       => 'Đặt lịch online',
				'title'         => 'Đăng ký tư vấn miễn phí',
				'description'   => 'Để lại thông tin, bác sĩ chuyên khoa sẽ liên hệ tư vấn phương án điều trị phù hợp và báo chi phí rõ ràng trước khi bắt đầu.',
				'points'        => "Tư vấn miễn phí với bác sĩ chuyên khoa\nGọi lại xác nhận lịch trong 15 phút (giờ làm việc)\nChụp phim X-quang kỹ thuật số miễn phí khi thăm khám\nBảo mật thông tin khách hàng",
				'hotline'       => true,
				'form_id'       => '', // Trống → form đặt lịch mặc định (theme mod rhm_booking_form_id).
				'form_title'    => 'Để lại thông tin, chúng tôi gọi lại ngay',
				'anchor'        => 'dang-ky', // Banner mẫu + nút đặt lịch trỏ #dang-ky.
			),
			// Ảnh trước – sau khách hàng: checklist + 3 khách (slider 2 thẻ / khung từ 768px).
			array(
				'acf_fc_layout' => 'before-after',
				'title'         => 'Đối tượng nên trồng răng Implant',
				'eyebrow'       => '',
				'points'        => "Mất răng đơn lẻ\nMất nhiều răng\nMất nhiều răng liền kề\nMất răng toàn hàm\nMất răng lâu năm",
				'points_icon'   => 'tich',
				'items'         => array(
					array(
						'portrait' => $img['landing-ba-portrait-1'],
						'before'   => $img['landing-ba-before-1'],
						'after'    => $img['landing-ba-after-1'],
						'name'     => 'Cô Phương Nguyễn',
						'location' => 'TP Hồ Chí Minh',
						'service'  => 'Trồng răng Implant All on 4 2 hàm',
						'product'  => 'Implant Straumann Thụy Sĩ',
					),
					array(
						'portrait' => $img['landing-ba-portrait-2'],
						'before'   => $img['landing-ba-before-2'],
						'after'    => $img['landing-ba-after-2'],
						'name'     => 'Cô Xuân Lê',
						'location' => 'TP Hồ Chí Minh',
						'service'  => 'Trồng răng Implant đơn lẻ',
						'product'  => 'Implant Straumann Thụy Sĩ',
					),
					array(
						'portrait' => $img['landing-ba-portrait-3'],
						'before'   => $img['landing-ba-before-3'],
						'after'    => $img['landing-ba-after-3'],
						'name'     => 'Chú Văn Huy',
						'location' => 'Đồng Nai',
						'service'  => 'Trồng răng Implant All on 6 hàm trên',
						'product'  => 'Implant Nobel Biocare Thụy Điển',
					),
				),
			),
			// Bảng giá 5 cột (tên + 3 giá + nút) → mobile dạng thẻ; ô trống = dịch vụ không có gói đó.
			array(
				'acf_fc_layout' => 'price-table',
				'title'         => 'Bảng giá trồng răng Implant',
				'eyebrow'       => '',
				'description'   => 'Giá đã bao gồm trụ, khớp nối và mão sứ. Chương trình ưu đãi áp dụng đến hết tháng.',
				'first_column'  => 'Trụ Implant',
				'columns'       => array(
					array( 'title' => 'Trụ lẻ', 'note' => 'Đơn vị: VNĐ' ),
					array( 'title' => 'Toàn hàm All On 4', 'note' => 'Đơn vị: VNĐ' ),
					array( 'title' => 'Toàn hàm All On 6', 'note' => 'Đơn vị: VNĐ' ),
				),
				'rows'          => array_map(
					static fn( array $r ): array => array(
						'name'  => $r[0],
						'cells' => array_map( static fn( array $c ): array => array( 'price' => $c[0], 'old_price' => $c[1] ), $r[1] ),
					),
					self::price_rows()
				),
				'button'        => true,
				'button_text'   => 'Tư vấn',
				'mobile_cards'  => true,
				'note'          => '<p>* Giá có thể thay đổi tùy tình trạng xương hàm, bác sĩ sẽ báo giá chính xác sau khi thăm khám.</p>',
			),
			// Bảng giá 3 cột (tên + 1 giá + nút) → < 4 cột: luôn dạng bảng trên mobile.
			array(
				'acf_fc_layout' => 'price-table',
				'title'         => 'Bảng giá dịch vụ tổng quát',
				'eyebrow'       => '',
				'description'   => '',
				'first_column'  => 'Dịch vụ',
				'columns'       => array( array( 'title' => 'Chi phí', 'note' => 'Đơn vị: VNĐ' ) ),
				'rows'          => array(
					array( 'name' => 'Khám và tư vấn', 'cells' => array( array( 'price' => 'Miễn phí', 'old_price' => '' ) ) ),
					array( 'name' => 'Cạo vôi răng', 'cells' => array( array( 'price' => '300.000', 'old_price' => '' ) ) ),
					array( 'name' => 'Tẩy trắng răng tại phòng khám', 'cells' => array( array( 'price' => '2.000.000', 'old_price' => '2.500.000' ) ) ),
				),
				'button'        => true,
				'button_text'   => '',
				'mobile_cards'  => true,
				'note'          => '',
			),
			array(
				'acf_fc_layout' => 'faq',
				'title'         => '',
				'items'         => array(
					array( 'question' => 'Phòng khám làm việc vào thời gian nào?', 'answer' => '<p>Phòng khám làm việc từ <strong>8:00 đến 20:00</strong> tất cả các ngày trong tuần, kể cả Chủ nhật.</p>' ),
					array( 'question' => 'Có hỗ trợ trả góp chi phí điều trị không?', 'answer' => '<p>Có. Phòng khám hỗ trợ trả góp 0% lãi suất qua thẻ tín dụng cho các dịch vụ Implant, niềng răng và bọc sứ.</p>' ),
					array( 'question' => 'Dụng cụ được tiệt khuẩn thế nào?', 'answer' => '<p>Toàn bộ dụng cụ được tiệt khuẩn bằng nồi hấp chuẩn Châu Âu EN 13060 và đóng gói riêng cho từng khách hàng.</p>' ),
				),
			),
			array(
				'acf_fc_layout' => 'editor',
				'narrow'        => true,
			),
			array(
				'acf_fc_layout' => 'booking',
				'title'         => 'Đặt lịch khám ngay hôm nay',
				'text'          => '',
				'anchor'        => 'dat-lich',
			),
		);

		foreach ( $rows as &$row ) {
			$row['show']   = true;
			$row['anchor'] = $row['anchor'] ?? '';
		}
		unset( $row );

		return $rows;
	}

	/** Nội dung ô soạn thảo chính (in ở section "Nội dung trình soạn thảo"). */
	public static function content(): string {
		return <<<HTML
<h2>Cam kết của chúng tôi</h2>
<p>Nha khoa Răng Hàm Mặt Sài Gòn luôn đặt <strong>an toàn và hiệu quả điều trị</strong> lên hàng đầu. Mỗi kế hoạch điều trị được bác sĩ tư vấn rõ ràng về phương pháp, thời gian và chi phí trước khi thực hiện.</p>
<ul>
<li>Thăm khám và tư vấn miễn phí cùng bác sĩ chuyên khoa.</li>
<li>Báo giá minh bạch, không phát sinh chi phí ẩn.</li>
<li>Chính sách bảo hành rõ ràng cho từng dịch vụ.</li>
</ul>
<p><em>Đây là nội dung mẫu do plugin RHM Demo Data tạo.</em></p>
HTML;
	}

	/**
	 * Tạo / cập nhật trang landing mẫu. Trả về ID trang.
	 *
	 * @param callable|null $log Ghi tiến độ.
	 */
	public static function create( RHM_Demo_Images $images, int $author, ?callable $log = null ): int {
		if ( ! isset( wp_get_theme()->get_page_templates( null, 'page' )[ self::TEMPLATE ] ) ) {
			throw new RuntimeException( 'Theme đang bật chưa có template "Giới thiệu" (page-templates/tpl-gioi-thieu.php). Hãy cập nhật theme Răng Hàm Mặt SG bản có landing page.' );
		}

		$img = array();
		foreach ( self::images() as $slug => [ $w, $h, $opts ] ) {
			$img[ $slug ] = $images->get( $slug, $w, $h, $opts );
			if ( ! $img[ $slug ] ) {
				throw new RuntimeException( sprintf( 'Không tạo được ảnh "%s". Kiểm tra quyền ghi thư mục wp-content/uploads.', $slug ) );
			}
		}
		if ( $log ) {
			$log( sprintf( 'Landing: đã có %d ảnh mẫu.', count( $img ) ) );
		}

		$page = array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Giới thiệu (dữ liệu mẫu)',
			'post_name'    => 'gioi-thieu-mau',
			'post_content' => self::content(),
			'post_author'  => $author,
		);
		$id = self::existing();
		if ( $id ) {
			$page['ID'] = $id;
			unset( $page['post_name'] ); // Giữ slug hiện tại (content có thể đã đổi).
		}
		$id = wp_insert_post( wp_slash( $page ), true );
		if ( is_wp_error( $id ) ) {
			throw new RuntimeException( $id->get_error_message() );
		}

		update_post_meta( $id, '_wp_page_template', self::TEMPLATE );
		update_post_meta( $id, RHM_DEMO_META, self::MARK );
		self::write_sections( (int) $id, self::sections( $img, self::doctor_ids() ) );

		if ( $log ) {
			$log( sprintf( 'Landing: trang #%d — %s', $id, get_permalink( $id ) ) );
		}
		return (int) $id;
	}

	/** ID trang landing mẫu đã tạo trước đó (0 nếu chưa có). */
	public static function existing(): int {
		$ids = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => RHM_DEMO_META, // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => self::MARK,    // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		return (int) ( $ids[0] ?? 0 );
	}

	/** 2 hồ sơ bác sĩ đã xuất bản có ảnh đại diện: ưu tiên hồ sơ mẫu, thiếu thì lấy hồ sơ thật. */
	private static function doctor_ids(): array {
		if ( ! post_type_exists( 'bac-si' ) ) {
			return array();
		}
		$query = static fn( array $extra ): array => array_map(
			'intval',
			get_posts(
				array(
					'post_type'      => 'bac-si',
					'post_status'    => 'publish',
					'posts_per_page' => 2,
					'fields'         => 'ids',
					'no_found_rows'  => true,
					'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
					'meta_query'     => array_merge( array( array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ) ), $extra ), // phpcs:ignore WordPress.DB.SlowDBQuery
				)
			)
		);
		$ids = $query( array( array( 'key' => RHM_DEMO_META, 'value' => 'master' ) ) );
		$ids = array_merge( $ids, $query( array( array( 'key' => RHM_DEMO_META, 'compare' => 'EXISTS' ) ) ) );
		$ids = array_merge( $ids, $query( array() ) );
		return array_slice( array_values( array_unique( $ids ) ), 0, 2 );
	}

	/**
	 * Ghi Flexible Content theo định dạng ACF lưu trong postmeta (xóa dữ liệu section cũ trước).
	 * Key field = field_rhm_landing_<slug chủ đề>_<layout>_<field> (themeranghammatsg/inc/landing/fields.php).
	 */
	private static function write_sections( int $id, array $rows ): void {
		global $wpdb;
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->postmeta} WHERE post_id = %d AND (meta_key LIKE %s OR meta_key LIKE %s)",
				$id,
				$wpdb->esc_like( self::FIELD ) . '%',
				$wpdb->esc_like( '_' . self::FIELD ) . '%'
			)
		);
		wp_cache_delete( $id, 'post_meta' );

		$put = static function ( string $name, $value, string $key ) use ( $id ): void {
			update_post_meta( $id, $name, is_string( $value ) ? wp_slash( $value ) : $value );
			update_post_meta( $id, '_' . $name, $key );
		};
		$scalar = static fn( $value ): string => is_bool( $value ) ? ( $value ? '1' : '0' ) : (string) $value;

		$put( self::FIELD, array_column( $rows, 'acf_fc_layout' ), 'field_rhm_landing_' . self::THEME_SLUG . '_sections' );

		foreach ( $rows as $i => $row ) {
			$prefix = 'field_rhm_landing_' . self::THEME_SLUG . '_' . $row['acf_fc_layout'] . '_';
			foreach ( $row as $sub => $value ) {
				if ( 'acf_fc_layout' === $sub ) {
					continue;
				}
				$name = self::FIELD . "_{$i}_{$sub}";

				// Repeater: số dòng + từng field con.
				if ( is_array( $value ) && $value && is_array( reset( $value ) ) ) {
					$put( $name, (string) count( $value ), $prefix . $sub );
					foreach ( array_values( $value ) as $j => $item ) {
						foreach ( $item as $item_sub => $item_value ) {
							// Repeater trong repeater (vd bảng giá: rows → cells): số dòng + field con cấp 2.
							if ( is_array( $item_value ) && $item_value && is_array( reset( $item_value ) ) ) {
								$put( "{$name}_{$j}_{$item_sub}", (string) count( $item_value ), $prefix . $sub . '_' . $item_sub );
								foreach ( array_values( $item_value ) as $k => $child ) {
									foreach ( $child as $child_sub => $child_value ) {
										$put( "{$name}_{$j}_{$item_sub}_{$k}_{$child_sub}", $scalar( $child_value ), $prefix . $sub . '_' . $item_sub . '_' . $child_sub );
									}
								}
								continue;
							}
							// Gallery trong repeater: mảng ID dạng chuỗi (rỗng → '').
							$item_value = is_array( $item_value ) ? ( $item_value ? array_map( 'strval', $item_value ) : '' ) : $scalar( $item_value );
							$put( "{$name}_{$j}_{$item_sub}", $item_value, $prefix . $sub . '_' . $item_sub );
						}
					}
					continue;
				}

				// Repeater / gallery rỗng → '' (ACF đọc là 0 dòng / không ảnh). Gallery: mảng ID dạng chuỗi. Còn lại: giá trị đơn.
				if ( is_array( $value ) ) {
					$put( $name, $value ? array_map( 'strval', $value ) : '', $prefix . $sub );
					continue;
				}
				$put( $name, $scalar( $value ), $prefix . $sub );
			}
		}
	}
}
