/**
 * products.js — Dữ liệu tất cả sản phẩm của cửa hàng
 */
const PRODUCTS = [
  {
    id: 1,
    name: 'Áo Khoác Coach Denim',
    slug: 'ao-khoac-coach-denim',
    category: 'women',
    categoryLabel: 'Đồ Nữ',
    price: 95,
    originalPrice: 120,
    badge: 'sale',
    badgeLabel: 'Giảm Giá',
    rating: 5,
    reviewCount: 24,
    sku: 'LVT-4521',
    images: [
      'images/product-item-4.jpg',
      'images/product-item-4.jpg',
      'images/product-item-4.jpg',
      'images/product-item-4.jpg'
    ],
    colors: [
      { name: 'Tối Xanh', hex: '#2c3e50', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Xanh Rêu', hex: '#8C907E' },
      { name: 'Nâu Sáng', hex: '#c2a57e' }
    ],
    sizes: ['XS', 'S', 'M', 'L', 'XL'],
    defaultSize: 'S',
    material: 'Cotton Cao Cấp',
    shortDesc: 'Chiếc áo khoác coach chất liệu denim cao cấp, thiết kế thời trang với đường may chuẩn xác. Phù hợp cho nhiều hoàn cảnh từ dạo phố đến sự kiện, dễ kết hợp với nhiều loại trang phục khác nhau.',
    longDesc: [
      'Áo khoác Coach Denim được may từ chất liệu denim cao cấp 100% cotton, co giãn nhẹ 5% Spandex giúp thoải mái khi vận động.',
      'Thiết kế cổ bẻ lịch sự, hàng cúc đồng chắc chắn, túi ngực và hai túi bên tiện dụng.',
      'Đường may tỉ mỉ, chuẩn xác từng chi tiết theo tiêu chuẩn quốc tế.'
    ],
    features: [
      'Chất liệu: 95% Cotton, 5% Spandex',
      'Kiểu dáng: Regular Fit',
      'Phù hợp: Xuân - Thu',
      'Giặt máy được ở nhiệt độ thường',
      'Xuất xứ: Việt Nam'
    ],
    relatedIds: [3, 4, 6, 8]
  },
  {
    id: 2,
    name: 'Quần Skate Denim Cổ Điển',
    slug: 'quan-skate-denim-co-dien',
    category: 'men',
    categoryLabel: 'Đồ Nam',
    price: 55,
    originalPrice: null,
    badge: 'new',
    badgeLabel: 'Mới',
    rating: 4,
    reviewCount: 18,
    sku: 'LVT-2234',
    images: [
      'images/product-item-3.jpg',
      'images/product-item-3.jpg',
      'images/product-item-3.jpg',
      'images/product-item-3.jpg'
    ],
    colors: [
      { name: 'Xanh Denim', hex: '#2c3e50', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Nâu', hex: '#c2a57e' }
    ],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    defaultSize: 'M',
    material: 'Denim 100% Cotton',
    shortDesc: 'Quần jean denim phong cách skate cổ điển, cắt dáng rộng thoải mái giúp tự do di chuyển. Chất vải dày dặn, bền đẹp theo thời gian.',
    longDesc: [
      'Quần Skate Denim Cổ Điển lấy cảm hứng từ văn hóa skateboard đường phố những năm 90.',
      'Vải denim dày 12oz, co giãn nhẹ, đường wash nhẹ tạo vẻ vintage tự nhiên.',
      'Kiểu dáng relaxed fit cho cảm giác thoải mái tuyệt đối cả ngày dài.'
    ],
    features: [
      'Chất liệu: 100% Cotton Denim 12oz',
      'Kiểu dáng: Relaxed/Skate Fit',
      'Phù hợp: Bốn mùa',
      'Giặt máy được, lộn mặt trái trước khi giặt',
      'Xuất xứ: Việt Nam'
    ],
    relatedIds: [5, 7, 1, 3]
  },
  {
    id: 3,
    name: 'Áo Cổ Tròn Tay Dài In Gradient',
    slug: 'ao-co-tron-tay-dai-in-gradient',
    category: 'women',
    categoryLabel: 'Đồ Nữ',
    price: 65,
    originalPrice: null,
    badge: null,
    badgeLabel: null,
    rating: 5,
    reviewCount: 31,
    sku: 'LVT-3312',
    images: [
      'images/product-item-5.jpg',
      'images/product-item-5.jpg',
      'images/product-item-5.jpg',
      'images/product-item-5.jpg'
    ],
    colors: [
      { name: 'Gradient Hồng', hex: '#d4a5a5', active: true },
      { name: 'Gradient Xanh', hex: '#8C907E' },
      { name: 'Trắng', hex: '#f5f5f5' }
    ],
    sizes: ['XS', 'S', 'M', 'L', 'XL'],
    defaultSize: 'S',
    material: 'Cotton Modal',
    shortDesc: 'Áo cổ tròn tay dài với họa tiết in gradient độc đáo, kết hợp màu sắc chuyển tiếp tự nhiên và tinh tế. Vải mềm thoáng, thích hợp mặc đi chơi hay làm việc.',
    longDesc: [
      'Áo Cổ Tròn Tay Dài In Gradient sử dụng công nghệ in kỹ thuật số tiên tiến để tạo hiệu ứng màu chuyển tiếp mượt mà.',
      'Chất vải Cotton Modal mềm mịn, nhẹ nhàng, thoáng khí, không gây kích ứng da.',
      'Phom dáng slim vừa vặn, tôn dáng người mặc một cách tinh tế.'
    ],
    features: [
      'Chất liệu: 60% Cotton, 40% Modal',
      'Kiểu dáng: Slim Fit',
      'Phù hợp: Xuân - Hè',
      'Giặt tay hoặc máy chế độ nhẹ',
      'In kỹ thuật số, màu bền'
    ],
    relatedIds: [1, 4, 6, 9]
  },
  {
    id: 4,
    name: 'Áo Thun In Monogram Gradient',
    slug: 'ao-thun-in-monogram-gradient',
    category: 'women',
    categoryLabel: 'Đồ Nữ',
    price: 50,
    originalPrice: 75,
    badge: 'sale',
    badgeLabel: 'Giảm Giá',
    rating: 3,
    reviewCount: 12,
    sku: 'LVT-1187',
    images: [
      'images/product-item-6.jpg',
      'images/product-item-6.jpg',
      'images/product-item-6.jpg',
      'images/product-item-6.jpg'
    ],
    colors: [
      { name: 'Trắng', hex: '#f5f5f5', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Hồng Nhạt', hex: '#d4a5a5' }
    ],
    sizes: ['XS', 'S', 'M', 'L', 'XL'],
    defaultSize: 'M',
    material: 'Cotton Compact',
    shortDesc: 'Áo thun in họa tiết monogram gradient phong cách thời thượng. Thiết kế đơn giản nhưng nổi bật, dễ phối đồ với nhiều kiểu trang phục.',
    longDesc: [
      'Áo Thun In Monogram Gradient mang phong cách streetwear hiện đại với họa tiết monogram độc quyền.',
      'Vải Cotton Compact cao cấp không bai không xù, giữ form tốt sau nhiều lần giặt.',
      'Cổ tròn co giãn, đường may overlock chắc chắn đảm bảo độ bền lâu dài.'
    ],
    features: [
      'Chất liệu: 100% Cotton Compact',
      'Kiểu dáng: Regular Fit',
      'Phù hợp: Bốn mùa',
      'Giặt máy được ở 30°C',
      'Không tẩy, không sấy máy'
    ],
    relatedIds: [3, 6, 1, 8]
  },
  {
    id: 5,
    name: 'Áo Track Nylon 2 Mặt',
    slug: 'ao-track-nylon-2-mat',
    category: 'men',
    categoryLabel: 'Đồ Nam',
    price: 70,
    originalPrice: null,
    badge: 'new',
    badgeLabel: 'Mới',
    rating: 4,
    reviewCount: 9,
    sku: 'LVT-5566',
    images: [
      'images/product-item-9.jpg',
      'images/product-item-9.jpg',
      'images/product-item-9.jpg',
      'images/product-item-9.jpg'
    ],
    colors: [
      { name: 'Xanh Navy', hex: '#2c3e50', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Olive', hex: '#8C907E' }
    ],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    defaultSize: 'L',
    material: 'Nylon Ripstop',
    shortDesc: 'Áo track jacket nylon 2 mặt tiện lợi, một mặt màu tối sang trọng, một mặt màu sáng năng động. Chất nylon nhẹ, chống gió, thích hợp cho hoạt động ngoài trời.',
    longDesc: [
      'Áo Track Nylon 2 Mặt ứng dụng công nghệ vải reversible độc đáo, có thể mặc hai mặt tùy thích.',
      'Chất liệu Nylon Ripstop nhẹ nhàng, chống gió và chống nước nhẹ, phù hợp cho các hoạt động ngoài trời.',
      'Thiết kế cổ bẻ tinh tế, túi kéo khóa tiện dụng ở hai mặt.'
    ],
    features: [
      'Chất liệu: 100% Nylon Ripstop',
      'Kiểu dáng: Relaxed Fit',
      'Chống gió, chống nước nhẹ',
      'Có thể mặc 2 mặt',
      'Phù hợp: Xuân - Thu'
    ],
    relatedIds: [2, 7, 1, 6]
  },
  {
    id: 6,
    name: 'Áo Cổ Tròn Tay Ngắn Chữ Ký',
    slug: 'ao-co-tron-tay-ngan-chu-ky',
    category: 'women',
    categoryLabel: 'Đồ Nữ',
    price: 70,
    originalPrice: null,
    badge: null,
    badgeLabel: null,
    rating: 5,
    reviewCount: 27,
    sku: 'LVT-6634',
    images: [
      'images/product-item-10.jpg',
      'images/product-item-10.jpg',
      'images/product-item-10.jpg',
      'images/product-item-10.jpg'
    ],
    colors: [
      { name: 'Trắng Sữa', hex: '#f5f5f5', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Kem', hex: '#c2a57e' }
    ],
    sizes: ['XS', 'S', 'M', 'L'],
    defaultSize: 'S',
    material: 'Pima Cotton',
    shortDesc: 'Áo cổ tròn tay ngắn với chữ ký thêu tay độc quyền, thể hiện sự tinh tế và đẳng cấp. Chất Pima Cotton cao cấp mềm mịn như lụa.',
    longDesc: [
      'Áo Cổ Tròn Tay Ngắn Chữ Ký sử dụng chất liệu Pima Cotton nhập khẩu từ Peru, được mệnh danh là "Cashmere của cotton".',
      'Chi tiết chữ ký được thêu tay bởi nghệ nhân lành nghề, tạo nên điểm nhấn độc đáo và sang trọng.',
      'Phom dáng classic fit dễ mặc, dễ phối, phù hợp với mọi dịp lễ hay hàng ngày.'
    ],
    features: [
      'Chất liệu: 100% Pima Cotton',
      'Kiểu dáng: Classic Fit',
      'Họa tiết: Thêu tay',
      'Phù hợp: Xuân - Hè',
      'Giặt tay nhẹ nhàng, không vắt mạnh'
    ],
    relatedIds: [3, 4, 1, 9]
  },
  {
    id: 7,
    name: 'Áo Khoác Đường Chỉ Nổi Bật',
    slug: 'ao-khoac-duong-chi-noi-bat',
    category: 'men',
    categoryLabel: 'Đồ Nam',
    price: 72,
    originalPrice: 90,
    badge: 'sale',
    badgeLabel: 'Giảm Giá',
    rating: 4,
    reviewCount: 15,
    sku: 'LVT-7721',
    images: [
      'images/product-item-1.jpg',
      'images/product-item-1.jpg',
      'images/product-item-1.jpg',
      'images/product-item-1.jpg'
    ],
    colors: [
      { name: 'Xám Đậm', hex: '#555', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Nâu', hex: '#c2a57e' },
      { name: 'Navy', hex: '#2c3e50' }
    ],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    defaultSize: 'M',
    material: 'Cotton Polyester Blend',
    shortDesc: 'Chiếc áo khoác phông cách cao cấp, nổi bật với thiết kế đường chỉ tương phản độc đáo giữa hai lớp vải. Phong cách utility hiện đại, phù hợp mặc dạo phố hay đi làm.',
    longDesc: [
      'Áo Khoác Đường Chỉ Nổi Bật sử dụng kỹ thuật may contrast stitch đặc trưng, đường chỉ màu tương phản tạo điểm nhấn thẩm mỹ độc đáo.',
      'Chất liệu vải kỹ thuật số cao cấp, bền đẹp, chống nhăn, thuận tiện cho hoạt động hàng ngày.',
      'Kiểu dáng utility relaxed fit hiện đại với nhiều túi tiện dụng và đường cắt chuẩn chỉnh.'
    ],
    features: [
      'Chất liệu: 70% Cotton, 30% Polyester',
      'Kiểu dáng: Relaxed Utility Fit',
      'Phù hợp: Xuân - Thu',
      'Giặt máy được ở 30°C',
      'Xuất xứ: Việt Nam'
    ],
    relatedIds: [2, 5, 1, 4]
  },
  {
    id: 8,
    name: 'Quần Jean Đường Chỉ Nổi Bật',
    slug: 'quan-jean-duong-chi-noi-bat',
    category: 'women',
    categoryLabel: 'Đồ Nữ',
    price: 85,
    originalPrice: null,
    badge: null,
    badgeLabel: null,
    rating: 5,
    reviewCount: 22,
    sku: 'LVT-8814',
    images: [
      'images/product-item-2.jpg',
      'images/product-item-2.jpg',
      'images/product-item-2.jpg',
      'images/product-item-2.jpg'
    ],
    colors: [
      { name: 'Đen Trắng', hex: '#555', active: true },
      { name: 'Navy Trắng', hex: '#2c3e50' },
      { name: 'Nâu Kem', hex: '#c2a57e' }
    ],
    sizes: ['XS', 'S', 'M', 'L', 'XL'],
    defaultSize: 'M',
    material: 'Denim Premium',
    shortDesc: 'Quần jean nữ thiết kế đường chỉ tương phản nổi bật, kiểu dáng ống đứng cân đối, tôn dáng rất tốt. Vải denim cao cấp mềm mại và thoải mái suốt ngày dài.',
    longDesc: [
      'Quần Jean Đường Chỉ Nổi Bật được may từ vải denim Premium nhập khẩu, bền đẹp và thoáng mát.',
      'Thiết kế đường chỉ màu nổi bật trên nền denim tối tạo điểm nhấn thẩm mỹ hiện đại.',
      'Kiểu dáng straight fit clàssic, dễ phối đồ với nhiều kiểu trang phục khác nhau.'
    ],
    features: [
      'Chất liệu: 98% Cotton Denim, 2% Elastane',
      'Kiểu dáng: Straight Fit',
      'Phù hợp: Bốn mùa',
      'Giặt máy được, lộn mặt trái trước khi giặt',
      'Xuất xứ: Việt Nam'
    ],
    relatedIds: [2, 3, 1, 6]
  },
  {
    id: 9,
    name: 'Túi Christopher Messenger',
    slug: 'tui-christopher-messenger',
    category: 'accessories',
    categoryLabel: 'Phụ Kiện',
    price: 78,
    originalPrice: null,
    badge: 'new',
    badgeLabel: 'Mới',
    rating: 3,
    reviewCount: 8,
    sku: 'LVT-9923',
    images: [
      'images/product-item-7.jpg',
      'images/product-item-7.jpg',
      'images/product-item-7.jpg',
      'images/product-item-7.jpg'
    ],
    colors: [
      { name: 'Nâu Da', hex: '#c2a57e', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Xám', hex: '#555' }
    ],
    sizes: ['Một cỡ'],
    defaultSize: 'Một cỡ',
    material: 'Da tổng hợp cao cấp',
    shortDesc: 'Túi messenger phong cách Christopher, thiết kế đường khâu tinh xảo, khoá chắc chắn và dải đeo tiện lợi. Phù hợp cho người năng động, có phong cách.',
    longDesc: [
      'Túi Christopher Messenger được làm từ chất liệu da tổng hợp cao cấp, bền đẹp và không gây hại cho động vật.',
      'Thiết kế ngăn rộng đựng vừa laptop 13 inch, có nhiều ngăn phụ đựng đồ cá nhân.',
      'Dây đeo điều chỉnh được, có thể đeo chéo hoặc đeo vai thoải mái.'
    ],
    features: [
      'Chất liệu: Da tổng hợp cao cấp PU',
      'Kích thước: 35cm x 25cm x 10cm',
      'Dây đeo: Điều chỉnh được 60-120cm',
      'Khoá kim loại chắc chắn',
      'Phù hợp: laptop 13 inch'
    ],
    relatedIds: [10, 1, 3, 6]
  },
  {
    id: 10,
    name: 'Nước Hoa Imagination',
    slug: 'nuoc-hoa-imagination',
    category: 'accessories',
    categoryLabel: 'Phụ Kiện',
    price: 110,
    originalPrice: null,
    badge: null,
    badgeLabel: null,
    rating: 4,
    reviewCount: 19,
    sku: 'LVT-1045',
    images: [
      'images/product-item-8.jpg',
      'images/product-item-8.jpg',
      'images/product-item-8.jpg',
      'images/product-item-8.jpg'
    ],
    colors: [
      { name: 'Aqua Blue', hex: '#2c3e50', active: true },
      { name: 'Pearl White', hex: '#f5f5f5' },
      { name: 'Đen Huyền Bí', hex: '#111' }
    ],
    sizes: ['50ml', '100ml', '150ml'],
    defaultSize: '100ml',
    material: 'Nước hoa Eau de Parfum',
    shortDesc: 'Nước hoa Imagination mang mùi hương tươi mát, huyền bí và quyến rũ. Công thức kết hợp nước cam Bergámot, hoa nhài và xạ hương gỗ, lưu hương lâu 8-10 tiếng.',
    longDesc: [
      'Nước Hoa Imagination được pha chế bởi đội ngũ nghệ nhân hương liệu hàng đầu thế giới, tạo nên mùi hương độc đáo và sang trọng.',
      'Thiết kế chai thủy tinh trong suốt tinh xảo, nắp vàng chất liệu kim loại cao cấp.',
      'Phù hợp cho cả nam và nữ, lý tưởng để làm quà tặng cao cấp.'
    ],
    features: [
      'Loại: Eau de Parfum (EDP)',
      'Nồng độ: 20%',
      'Đạo mùi: Cam, Hồng | Tiếp mùi: Hoa nhài | Cường độ: Xạ hương',
      'Lưu hương: 8-10 tiếng',
      'Xuất xứ: Pháp'
    ],
    relatedIds: [9, 1, 3, 6]
  },

  /* =============================================
     BỘ SƯU TẬP MỚI — ID 11 đến 16
     ============================================= */
  {
    id: 11,
    name: 'Mũ Lưỡi Trai Monogram Flower Denim',
    slug: 'mu-luoi-trai-monogram-flower-denim',
    category: 'accessories',
    categoryLabel: 'Phụ Kiện',
    price: 45,
    originalPrice: null,
    badge: 'new',
    badgeLabel: 'Mới',
    rating: 5,
    reviewCount: 14,
    sku: 'LVT-1101',
    images: [
      'images/banner-image-6.jpg',
      'images/banner-image-6.jpg',
      'images/banner-image-6.jpg',
      'images/banner-image-6.jpg'
    ],
    colors: [
      { name: 'Xanh Denim', hex: '#2c3e50', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Trắng', hex: '#f5f5f5' }
    ],
    sizes: ['S/M', 'L/XL'],
    defaultSize: 'S/M',
    material: 'Denim 100% Cotton',
    shortDesc: 'Mũ lưỡi trai phong cách denim với họa tiết Monogram Flower độc đáo, kết hợp hoàn hảo giữa nét cổ điển và hiện đại. Chất denim bền đẹp, form dáng vừa vặn.',
    longDesc: [
      'Mũ Lưỡi Trai Monogram Flower Denim được làm từ vải denim cao cấp với họa tiết hoa monogram được thêu tỉ mỉ trên mặt trước.',
      'Lớp lót bên trong mềm mịn, thoáng khí, giúp đội thoải mái cả ngày kể cả khi trời nóng.',
      'Khóa điều chỉnh phía sau linh hoạt, phù hợp với nhiều kích thước đầu khác nhau.'
    ],
    features: [
      'Chất liệu: 100% Cotton Denim',
      'Họa tiết: Thêu Monogram Flower',
      'Khóa điều chỉnh phía sau',
      'Lót trong mềm thoáng khí',
      'Vành cứng chống uốn cong'
    ],
    relatedIds: [12, 13, 9, 10]
  },
  {
    id: 12,
    name: 'Túi Speedy 18 Bandoulière',
    slug: 'tui-speedy-18-bandouliere',
    category: 'accessories',
    categoryLabel: 'Phụ Kiện',
    price: 185,
    originalPrice: 220,
    badge: 'sale',
    badgeLabel: 'Giảm Giá',
    rating: 5,
    reviewCount: 38,
    sku: 'LVT-1202',
    images: [
      'images/banner-image-1.jpg',
      'images/banner-image-1.jpg',
      'images/banner-image-1.jpg',
      'images/banner-image-1.jpg'
    ],
    colors: [
      { name: 'Nâu Da', hex: '#c2a57e', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Hồng Phấn', hex: '#d4a5a5' }
    ],
    sizes: ['Một cỡ'],
    defaultSize: 'Một cỡ',
    material: 'Da tổng hợp cao cấp',
    shortDesc: 'Túi Speedy 18 Bandoulière phiên bản mini kinh điển với dây đeo chéo tiện lợi. Thiết kế thanh lịch, sang trọng, đủ chứa những vật dụng cần thiết hàng ngày.',
    longDesc: [
      'Túi Speedy 18 Bandoulière lấy cảm hứng từ mẫu túi biểu tượng Speedy, được thu nhỏ ở kích thước 18cm hoàn hảo cho daily bag.',
      'Chất liệu da tổng hợp cao cấp bắt chước vân da thật, chống xước và chống nước nhẹ.',
      'Dây đeo vai có thể tháo rời, sử dụng được như túi xách tay hoặc đeo chéo qua vai.'
    ],
    features: [
      'Chất liệu: Da tổng hợp PU cao cấp',
      'Kích thước: 18cm x 12cm x 12cm',
      'Dây đeo chéo tháo rời được',
      'Khóa kéo kim loại sang trọng',
      'Lót trong dày, ngăn phụ tiện dụng'
    ],
    relatedIds: [9, 11, 13, 10]
  },
  {
    id: 13,
    name: 'Áo Sơ Mi Denim',
    slug: 'ao-so-mi-denim',
    category: 'men',
    categoryLabel: 'Đồ Nam',
    price: 68,
    originalPrice: null,
    badge: 'new',
    badgeLabel: 'Mới',
    rating: 4,
    reviewCount: 21,
    sku: 'LVT-1303',
    images: [
      'images/banner-image-2.jpg',
      'images/banner-image-2.jpg',
      'images/banner-image-2.jpg',
      'images/banner-image-2.jpg'
    ],
    colors: [
      { name: 'Xanh Nhạt', hex: '#8C907E', active: true },
      { name: 'Xanh Đậm', hex: '#2c3e50' },
      { name: 'Trắng', hex: '#f5f5f5' }
    ],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    defaultSize: 'M',
    material: 'Denim 100% Cotton',
    shortDesc: 'Áo sơ mi denim nam phong cách casual chic, thiết kế tay dài có thể xắn lên tạo kiểu. Chất denim nhẹ mềm, thoáng mát, không gây cứng hay nặng nề.',
    longDesc: [
      'Áo Sơ Mi Denim được làm từ vải denim nhẹ 7oz, mềm mại hơn denim thông thường giúp thoải mái khi mặc cả ngày.',
      'Thiết kế cổ bẻ cổ điển, hàng cúc bọc vải tinh tế, túi ngực có nắp đậy bấm.',
      'Phom regular fit dễ phối đồ, mặc được cả tucked-in và untucked.'
    ],
    features: [
      'Chất liệu: 100% Cotton Denim 7oz',
      'Kiểu dáng: Regular Fit',
      'Tay có thể cuộn và cúc cố định',
      'Phù hợp: Xuân - Thu',
      'Giặt máy được, lộn mặt trái'
    ],
    relatedIds: [2, 5, 7, 14]
  },
  {
    id: 14,
    name: 'Phụ Kiện Treo Túi LV Louis Bear Bee',
    slug: 'phu-kien-treo-tui-lv-louis-bear-bee',
    category: 'accessories',
    categoryLabel: 'Phụ Kiện',
    price: 35,
    originalPrice: null,
    badge: null,
    badgeLabel: null,
    rating: 4,
    reviewCount: 29,
    sku: 'LVT-1404',
    images: [
      'images/banner-image-3.jpg',
      'images/banner-image-3.jpg',
      'images/banner-image-3.jpg',
      'images/banner-image-3.jpg'
    ],
    colors: [
      { name: 'Vàng Kim', hex: '#c2a57e', active: true },
      { name: 'Bạc', hex: '#aaa' },
      { name: 'Đen', hex: '#111' }
    ],
    sizes: ['Một cỡ'],
    defaultSize: 'Một cỡ',
    material: 'Kim loại mạ vàng',
    shortDesc: 'Phụ kiện treo túi hình gấu ong Louis Bear Bee dễ thương, làm từ kim loại mạ vàng cao cấp. Điểm nhấn cá tính cho chiếc túi yêu thích của bạn.',
    longDesc: [
      'Phụ Kiện Treo Túi LV Louis Bear Bee là dòng phụ kiện giới hạn, lấy cảm hứng từ nhân vật gấu ong đặc trưng.',
      'Làm từ hợp kim kẽm chất lượng cao được mạ vàng/bạc, không gỉ và bền màu theo thời gian.',
      'Thiết kế móc khóa tiện lợi, có thể gắn vào bất kỳ túi xách, ba lô hay chìa khóa nào.'
    ],
    features: [
      'Chất liệu: Hợp kim kẽm mạ vàng/bạc',
      'Kích thước: 5cm x 3cm',
      'Móc khóa chắc chắn, không bị tuột',
      'Không gỉ, không phai màu',
      'Hộp đựng riêng sang trọng'
    ],
    relatedIds: [11, 12, 15, 10]
  },
  {
    id: 15,
    name: 'Ví Pocket Organizer',
    slug: 'vi-pocket-organizer',
    category: 'accessories',
    categoryLabel: 'Phụ Kiện',
    price: 95,
    originalPrice: null,
    badge: null,
    badgeLabel: null,
    rating: 5,
    reviewCount: 17,
    sku: 'LVT-1505',
    images: [
      'images/banner-image-4.jpg',
      'images/banner-image-4.jpg',
      'images/banner-image-4.jpg',
      'images/banner-image-4.jpg'
    ],
    colors: [
      { name: 'Nâu Cổ Điển', hex: '#c2a57e', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Kem', hex: '#f5f5f5' }
    ],
    sizes: ['Một cỡ'],
    defaultSize: 'Một cỡ',
    material: 'Da thật Epi Leather',
    shortDesc: 'Ví Pocket Organizer đa năng làm từ da thật Epi Leather cao cấp. Nhiều ngăn thẻ, ngăn tiền và ngăn phụ giúp bạn tổ chức mọi thứ gọn gàng.',
    longDesc: [
      'Ví Pocket Organizer được làm từ da Epi Leather thật 100% với kết cấu vân nổi đặc trưng, bền đẹp và sang trọng.',
      'Thiết kế slim profile mỏng gọn, dễ dàng bỏ vào túi quần hay túi xách.',
      'Có 6 ngăn thẻ, 1 ngăn tiền mặt, 1 ngăn kéo khóa cho đồng xu và vật dụng nhỏ.'
    ],
    features: [
      'Chất liệu: Da Epi Leather thật 100%',
      'Kích thước: 11cm x 7.5cm x 1.5cm',
      '6 ngăn thẻ + 1 ngăn tiền + 1 ngăn kéo khóa',
      'Đường may tỉ mỉ, chỉ bền theo năm tháng',
      'Hộp đựng và túi bảo vệ đi kèm'
    ],
    relatedIds: [12, 14, 11, 16]
  },
  {
    id: 16,
    name: 'Quần Jean Họa Tiết Monogram',
    slug: 'quan-jean-hoa-tiet-monogram',
    category: 'women',
    categoryLabel: 'Đồ Nữ',
    price: 92,
    originalPrice: 115,
    badge: 'sale',
    badgeLabel: 'Giảm Giá',
    rating: 4,
    reviewCount: 11,
    sku: 'LVT-1606',
    images: [
      'images/banner-image-5.jpg',
      'images/banner-image-5.jpg',
      'images/banner-image-5.jpg',
      'images/banner-image-5.jpg'
    ],
    colors: [
      { name: 'Xanh Monogram', hex: '#2c3e50', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Trắng', hex: '#f5f5f5' }
    ],
    sizes: ['XS', 'S', 'M', 'L', 'XL'],
    defaultSize: 'M',
    material: 'Denim Jacquard',
    shortDesc: 'Quần jean nữ in họa tiết Monogram toàn thân độc đáo và ấn tượng. Vải denim Jacquard dệt họa tiết chứ không in, đảm bảo họa tiết không bao giờ phai.',
    longDesc: [
      'Quần Jean Họa Tiết Monogram sử dụng kỹ thuật dệt Jacquard độc quyền để tạo ra họa tiết monogram 3D nổi bật trên toàn thân quần.',
      'Vải denim cao cấp kết hợp 2% Spandex giúp quần vừa vặn, co giãn thoải mái và giữ dáng tốt.',
      'Kiểu dáng skinny fit tôn dáng, cạp lưng vừa tạo vẻ nữ tính tinh tế.'
    ],
    features: [
      'Chất liệu: 98% Denim Cotton, 2% Spandex Jacquard',
      'Kiểu dáng: Skinny Fit',
      'Họa tiết dệt jacquard, không phai màu',
      'Phù hợp: Bốn mùa',
      'Giặt tay hoặc máy chế độ nhẹ, 30°C'
    ],
    relatedIds: [8, 3, 13, 1]
  },

  /* =============================================
     BỘ SƯU TẬP CỔ ĐIỂN MÙA ĐÔNG — ID 17 đến 21
     ============================================= */
  {
    id: 17,
    name: 'Áo Lông Cừu Oversized',
    slug: 'ao-long-cuu-oversized',
    category: 'women',
    categoryLabel: 'Đồ Nữ',
    collection: 'winter',
    price: 135,
    originalPrice: null,
    badge: 'new',
    badgeLabel: 'Mới',
    rating: 5,
    reviewCount: 32,
    sku: 'LVT-1701',
    images: [
      'images/winter-ao-long-cuu.jpg',
      'images/winter-ao-long-cuu.jpg',
      'images/winter-ao-long-cuu.jpg',
      'images/winter-ao-long-cuu.jpg'
    ],
    colors: [
      { name: 'Kem Trắng', hex: '#f5f5f5', active: true },
      { name: 'Xám Nhạt', hex: '#aaa' },
      { name: 'Be Nhạt', hex: '#c2a57e' }
    ],
    sizes: ['XS', 'S', 'M', 'L', 'XL'],
    defaultSize: 'M',
    material: 'Lông cừu tổng hợp Sherpa',
    shortDesc: 'Áo lông cừu oversized ấm áp với chất liệu Sherpa siêu mềm, dày dặn. Phom dáng rộng thoải mái, mặc trong hay ngoài đều đẹp trong những ngày đông lạnh.',
    longDesc: [
      'Áo Lông Cừu Oversized sử dụng chất liệu Sherpa cao cấp — lớp ngoài mịn như nhung, lớp trong xù nhẹ như lông cừu thật.',
      'Phom oversized rộng rãi, phong cách tạo sự thoải mái tối đa khi mặc cả ngày.',
      'Cổ tròn cao cản gió, tay dài đủ ấm, có thể mặc như áo khoác nhẹ hoặc mặc trong nhà.'
    ],
    features: [
      'Chất liệu: 100% Polyester Sherpa',
      'Kiểu dáng: Oversized',
      'Phù hợp: Thu - Đông',
      'Giặt máy chế độ nhẹ, nước lạnh',
      'Phơi khô tự nhiên, không sấy máy'
    ],
    relatedIds: [18, 19, 7, 1]
  },
  {
    id: 18,
    name: 'Quần Len Ống Suông Cổ Điển',
    slug: 'quan-len-ong-suong-co-dien',
    category: 'women',
    categoryLabel: 'Đồ Nữ',
    collection: 'winter',
    price: 89,
    originalPrice: 110,
    badge: 'sale',
    badgeLabel: 'Giảm Giá',
    rating: 4,
    reviewCount: 19,
    sku: 'LVT-1802',
    images: [
      'images/winter-quan-len-ong-suong.jpg',
      'images/winter-quan-len-ong-suong.jpg',
      'images/winter-quan-len-ong-suong.jpg',
      'images/winter-quan-len-ong-suong.jpg'
    ],
    colors: [
      { name: 'Xám Đậm', hex: '#555', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Navy', hex: '#2c3e50' }
    ],
    sizes: ['XS', 'S', 'M', 'L', 'XL'],
    defaultSize: 'M',
    material: 'Wool 70% - Cashmere 30%',
    shortDesc: 'Quần len ống suông phong cách cổ điển mùa đông, chất len pha cashmere cao cấp cho cảm giác ấm áp và mềm mịn. Kiểu dáng wide-leg thanh lịch, phù hợp nhiều vóc dáng.',
    longDesc: [
      'Quần Len Ống Suông Cổ Điển được dệt từ hỗn hợp 70% Wool Merino và 30% Cashmere, tạo ra chất vải siêu mềm và ấm áp.',
      'Kiểu dáng high waist với cạp chun mềm thoải mái, ống suông rộng tôn lên vóc dáng thanh thoát.',
      'Lớp lót lụa mỏng bên trong giúp đi lại dễ dàng, không bị bí hay thô.'
    ],
    features: [
      'Chất liệu: 70% Wool Merino, 30% Cashmere',
      'Kiểu dáng: Wide Leg, High Waist',
      'Lớp lót lụa bên trong',
      'Phù hợp: Thu - Đông',
      'Giặt khô để giữ chất vải'
    ],
    relatedIds: [17, 20, 8, 7]
  },
  {
    id: 19,
    name: 'Áo Khoác Dạ Dáng Dài',
    slug: 'ao-khoac-da-dang-dai',
    category: 'women',
    categoryLabel: 'Đồ Nữ',
    collection: 'winter',
    price: 165,
    originalPrice: null,
    badge: null,
    badgeLabel: null,
    rating: 5,
    reviewCount: 26,
    sku: 'LVT-1903',
    images: [
      'images/winter-ao-khoac-da-dai.jpg',
      'images/winter-ao-khoac-da-dai.jpg',
      'images/winter-ao-khoac-da-dai.jpg',
      'images/winter-ao-khoac-da-dai.jpg'
    ],
    colors: [
      { name: 'Nâu Camel', hex: '#c2a57e', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Kem', hex: '#f5f5f5' }
    ],
    sizes: ['XS', 'S', 'M', 'L', 'XL'],
    defaultSize: 'S',
    material: 'Dạ Wool Blend cao cấp',
    shortDesc: 'Áo khoác dạ dáng dài thanh lịch và ấm áp, chất dạ cao cấp giữ nhiệt tốt nhiều giờ. Thiết kế cổ ve lật, cúc to tạo điểm nhấn sang trọng đặc trưng của phong cách cổ điển.',
    longDesc: [
      'Áo Khoác Dạ Dáng Dài được may từ vải dạ Wool Blend nhập khẩu, dày dặn và có cấu trúc tốt để giữ form đẹp suốt mùa đông.',
      'Thiết kế dáng A-line dài qua gối che chắn hiệu quả trước gió lạnh và trông vô cùng thanh lịch.',
      'Cổ ve lật có thể mở rộng để che cổ hoặc gấp gọn tùy theo sở thích và nhiệt độ.'
    ],
    features: [
      'Chất liệu: 80% Wool, 20% Polyester Blend',
      'Kiểu dáng: A-line, Dài qua gối',
      'Phù hợp: Đông - Xuân',
      'Giặt khô hoặc giặt tay nước lạnh',
      'Phơi treo để giữ form vải'
    ],
    relatedIds: [17, 18, 1, 7]
  },
  {
    id: 20,
    name: 'Khăn Len Quàng Cổ Dài',
    slug: 'khan-len-quang-co-dai',
    category: 'accessories',
    categoryLabel: 'Phụ Kiện',
    collection: 'winter',
    price: 42,
    originalPrice: null,
    badge: null,
    badgeLabel: null,
    rating: 4,
    reviewCount: 41,
    sku: 'LVT-2004',
    images: [
      'images/winter-khan-len.jpg',
      'images/winter-khan-len.jpg',
      'images/winter-khan-len.jpg',
      'images/winter-khan-len.jpg'
    ],
    colors: [
      { name: 'Xám Tro', hex: '#aaa', active: true },
      { name: 'Đỏ Bordeaux', hex: '#8C907E' },
      { name: 'Đen', hex: '#111' },
      { name: 'Kem Trắng', hex: '#f5f5f5' }
    ],
    sizes: ['Một cỡ'],
    defaultSize: 'Một cỡ',
    material: 'Wool Acrylic Blend',
    shortDesc: 'Khăn len quàng cổ dài phong cách cổ điển, chất len mềm mịn không gây ngứa. Thiết kế đa năng có thể quàng nhiều kiểu khác nhau, giữ ấm cổ hiệu quả suốt mùa đông.',
    longDesc: [
      'Khăn Len Quàng Cổ Dài được dệt từ hỗn hợp Wool Acrylic, mềm mịn vừa đủ không gây ngứa da hay kích ứng.',
      'Kích thước dài 180cm x rộng 30cm cho phép quàng nhiều kiểu: cổ điển, vòng đôi, buộc nút, hay thả dài.',
      'Trọng lượng nhẹ nhưng giữ nhiệt tốt, gấp gọn vừa trong túi xách khi không cần dùng.'
    ],
    features: [
      'Chất liệu: 50% Wool, 50% Acrylic cao cấp',
      'Kích thước: 180cm x 30cm',
      'Giặt tay nhẹ nhàng nước mát',
      'Không vắt mạnh, phơi nằm ngang',
      'Có tua sợi trang trí hai đầu'
    ],
    relatedIds: [17, 18, 21, 19]
  },
  {
    id: 21,
    name: 'Găng Tay Da Lót Lông',
    slug: 'gang-tay-da-lot-long',
    category: 'accessories',
    categoryLabel: 'Phụ Kiện',
    collection: 'winter',
    price: 58,
    originalPrice: 72,
    badge: 'sale',
    badgeLabel: 'Giảm Giá',
    rating: 5,
    reviewCount: 15,
    sku: 'LVT-2105',
    images: [
      'images/winter-gang-tay.jpg',
      'images/winter-gang-tay.jpg',
      'images/winter-gang-tay.jpg',
      'images/winter-gang-tay.jpg'
    ],
    colors: [
      { name: 'Nâu Da', hex: '#c2a57e', active: true },
      { name: 'Đen', hex: '#111' },
      { name: 'Nâu Đậm', hex: '#555' }
    ],
    sizes: ['S', 'M', 'L'],
    defaultSize: 'M',
    material: 'Da PU cao cấp + Lót lông Sherpa',
    shortDesc: 'Găng tay da lót lông Sherpa bên trong ấm áp và sang trọng. Mặt ngoài da PU bóng mịn chống gió, lớp lót lông xù mềm ấm. Cảm ứng màn hình được ở ngón cái và trỏ.',
    longDesc: [
      'Găng Tay Da Lót Lông được làm từ da PU cao cấp bên ngoài, kết hợp lớp lót Sherpa dày ấm bên trong.',
      'Thiết kế đầu ngón cái và ngón trỏ có lớp dẫn điện đặc biệt, sử dụng được với điện thoại màn hình cảm ứng.',
      'Đường may khéo léo ôm vừa tay, không bị rộng hay chật khi cử động.'
    ],
    features: [
      'Chất liệu ngoài: Da PU cao cấp',
      'Lớp lót: Sherpa dày ấm',
      'Cảm ứng màn hình ở 2 ngón',
      'Phù hợp: Đông',
      'Lau nhẹ bề mặt, không giặt nước'
    ],
    relatedIds: [20, 17, 19, 18]
  }
];

/**
 * Lấy sản phẩm theo ID
 */
function getProductById(id) {
  return PRODUCTS.find(p => p.id === parseInt(id)) || null;
}

/**
 * Lấy danh sách sản phẩm liên quan
 */
function getRelatedProducts(product) {
  if (!product || !product.relatedIds) return [];
  return product.relatedIds.map(id => PRODUCTS.find(p => p.id === id)).filter(Boolean);
}

/**
 * Format giá tiền
 */
function formatPrice(amount) {
  return '$' + amount.toFixed(2);
}

/**
 * Render sao đánh giá (trả về HTML)
 */
function renderStars(rating, total = 5) {
  let html = '';
  for (let i = 1; i <= total; i++) {
    if (i <= rating) {
      html += `<svg width="14" height="14" viewBox="0 0 15 15"><use xlink:href="#star-solid"></use></svg>`;
    } else {
      html += `<svg width="14" height="14" viewBox="0 0 15 15"><use xlink:href="#star-outline"></use></svg>`;
    }
  }
  return html;
}
