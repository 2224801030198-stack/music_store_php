-- =========================================
-- TẠO DATABASE
-- =========================================
CREATE DATABASE IF NOT EXISTS music_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE music_store;
-- =========================================
-- BẢNG DANH MỤC (CATEGORIES)
-- Có thể có subcategory (parent_id)
-- =========================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    parent_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE CASCADE
);
-- =========================================
-- BẢNG SẢN PHẨM (PRODUCTS)
-- =========================================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    sale_price DECIMAL(10, 2) DEFAULT NULL,
    thumbnail VARCHAR(255),
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);
-- =========================================
-- BẢNG NGƯỜI DÙNG CHUNG (USERS)
-- Bao gồm cả customer và admin (role)
-- =========================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255),
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- =========================================
-- BẢNG GIỎ HÀNG (CART)
-- =========================================
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
-- =========================================
-- BẢNG ĐƠN HÀNG (ORDERS)
-- =========================================
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    shipping_address VARCHAR(255),
    payment_method VARCHAR(50),
    status ENUM(
        'pending',
        'processing',
        'completed',
        'cancelled'
    ) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
-- =========================================
-- BẢNG CHI TIẾT ĐƠN HÀNG (ORDER_ITEMS)
-- =========================================
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
-- =========================================
-- THÊM DANH MỤC MẪU
-- =========================================
INSERT INTO categories (name, slug, parent_id)
VALUES ('Nhạc cụ', 'nhac-cu', NULL),
    ('Đĩa nhạc', 'dia-nhac', NULL),
    ('Phụ kiện', 'phu-kien', NULL),
    ('Loa & Âm thanh', 'loa-am-thanh', NULL),
    ('Tai nghe', 'tai-nghe', NULL),
    ('Micro & Thu âm', 'micro-thu-am', NULL),
    ('Mixing & DJ', 'mixing-dj', NULL),
    ('Phần mềm & Plugin', 'phan-mem-plugin', NULL);
-- =========================================
-- THÊM SẢN PHẨM MẪU
-- =========================================
-- Nhạc cụ
INSERT INTO products (
        category_id,
        name,
        slug,
        description,
        price,
        sale_price,
        thumbnail,
        stock
    )
VALUES (
        1,
        'Guitar Acoustic Yamaha F310',
        'guitar-yamaha-f310',
        'Guitar acoustic cho người mới bắt đầu.',
        3000000,
        2500000,
        'admin/uploads/guitar.jpg',
        10
    ),
    (
        1,
        'Piano điện Roland FP-30',
        'piano-roland-fp30',
        'Piano điện phù hợp học tập và biểu diễn.',
        15000000,
        NULL,
        'admin/uploads/piano.jpg',
        5
    ),
    (
        1,
        'Trống điện Roland TD-1DMK',
        'trong-dien-roland-td1dmk',
        'Bộ trống điện tử cảm giác chân thực.',
        18000000,
        16500000,
        'admin/uploads/drum.jpg',
        3
    ),
    (
        1,
        'Ukulele Kala KA-15S',
        'ukulele-kala-ka15s',
        'Ukulele nhỏ gọn, âm thanh vui nhộn.',
        1200000,
        950000,
        'admin/uploads/ukulele.jpg',
        8
    ),
    (
        1,
        'Guitar điện Fender Squier',
        'guitar-dien-fender',
        'Guitar điện cho biểu diễn.',
        5000000,
        4500000,
        'admin/uploads/electric-guitar.jpg',
        7
    );
-- Đĩa nhạc
INSERT INTO products (
        category_id,
        name,
        slug,
        description,
        price,
        sale_price,
        thumbnail,
        stock
    )
VALUES (
        2,
        'Đĩa nhạc BlackPink - Born Pink',
        'blackpink-bornpink',
        'Album mới nhất của BlackPink.',
        500000,
        450000,
        'admin/uploads/blackpink.jpg',
        20
    ),
    (
        2,
        'Đĩa nhạc BTS - Proof',
        'bts-proof',
        'Album tổng hợp của BTS.',
        650000,
        NULL,
        'admin/uploads/bts-proof.jpg',
        15
    ),
    (
        2,
        'Đĩa nhạc Taylor Swift - 1989',
        'taylor-swift-1989',
        'Album 1989 (Taylor’s Version).',
        450000,
        400000,
        'admin/uploads/1989.jpg',
        25
    ),
    (
        2,
        'Đĩa nhạc Eminem - Curtain Call',
        'eminem-curtain-call',
        'Best hits của Eminem.',
        480000,
        NULL,
        'admin/uploads/eminem.jpg',
        12
    ),
    (
        2,
        'Đĩa nhạc Ed Sheeran - Divide',
        'ed-sheeran-divide',
        'Album Divide của Ed Sheeran.',
        420000,
        390000,
        'admin/uploads/divide.jpg',
        18
    );
-- Phụ kiện
INSERT INTO products (
        category_id,
        name,
        slug,
        description,
        price,
        sale_price,
        thumbnail,
        stock
    )
VALUES (
        3,
        'Capo Guitar Alice',
        'capo-guitar-alice',
        'Capo chất lượng, dễ sử dụng.',
        120000,
        100000,
        'admin/uploads/capo.jpg',
        30
    ),
    (
        3,
        'Dây đàn guitar DAddario',
        'day-dan-daddario',
        'Bộ dây đàn guitar acoustic bền.',
        250000,
        NULL,
        'admin/uploads/strings.jpg',
        50
    ),
    (
        3,
        'Bao đàn guitar Yamaha',
        'bao-dan-yamaha',
        'Bao đàn chống sốc, tiện lợi.',
        400000,
        350000,
        'admin/uploads/bag.jpg',
        15
    ),
    (
        3,
        'Guitar Strap RockBoard',
        'strap-rockboard',
        'Dây đeo guitar chắc chắn.',
        200000,
        180000,
        'admin/uploads/strap.jpg',
        25
    ),
    (
        3,
        'Pick Guitar Dunlop',
        'pick-dunlop',
        'Pick chất lượng cao.',
        5000,
        4000,
        'admin/uploads/pick.jpg',
        100
    );
-- Loa & Âm thanh
INSERT INTO products (
        category_id,
        name,
        slug,
        description,
        price,
        sale_price,
        thumbnail,
        stock
    )
VALUES (
        4,
        'Loa JBL PartyBox 310',
        'loa-jbl-partybox-310',
        'Loa công suất lớn, tiệc tùng.',
        12000000,
        11000000,
        'admin/uploads/jbl.jpg',
        6
    ),
    (
        4,
        'Loa Marshall Stanmore II',
        'loa-marshall-stanmore-ii',
        'Loa Marshall cổ điển.',
        9500000,
        NULL,
        'admin/uploads/marshall.jpg',
        7
    ),
    (
        4,
        'Loa Bose SoundLink Revolve',
        'loa-bose-revolve',
        'Loa Bluetooth 360 độ.',
        6000000,
        5500000,
        'admin/uploads/bose.jpg',
        5
    ),
    (
        4,
        'Loa Yamaha HS5',
        'loa-yamaha-hs5',
        'Loa kiểm âm studio.',
        4500000,
        NULL,
        'admin/uploads/hs5.jpg',
        4
    ),
    (
        4,
        'Loa Behringer Eurolive B210D',
        'loa-behringer-b210d',
        'Loa nhỏ gọn, di động.',
        3000000,
        2800000,
        'admin/uploads/behringer.jpg',
        10
    );
-- Tai nghe
INSERT INTO products (
        category_id,
        name,
        slug,
        description,
        price,
        sale_price,
        thumbnail,
        stock
    )
VALUES (
        5,
        'Tai nghe Sony WH-1000XM5',
        'sony-wh-1000xm5',
        'Tai nghe chống ồn tốt.',
        8500000,
        8000000,
        'admin/uploads/sony.jpg',
        10
    ),
    (
        5,
        'Tai nghe Audio-Technica M50X',
        'ath-m50x',
        'Tai nghe studio huyền thoại.',
        3500000,
        3200000,
        'admin/uploads/m50x.jpg',
        20
    ),
    (
        5,
        'Tai nghe Bose QuietComfort 35 II',
        'bose-qc35',
        'Tai nghe chống ồn cao cấp.',
        7500000,
        7000000,
        'admin/uploads/boseqc.jpg',
        8
    ),
    (
        5,
        'Tai nghe Sennheiser HD 560S',
        'sennheiser-hd560s',
        'Tai nghe monitor studio.',
        5500000,
        NULL,
        'admin/uploads/hd560s.jpg',
        6
    ),
    (
        5,
        'Tai nghe JBL Tune 750BTNC',
        'jbl-tune750',
        'Tai nghe Bluetooth chống ồn.',
        1800000,
        1600000,
        'admin/uploads/jbltune.jpg',
        15
    );
-- Micro & Thu âm
INSERT INTO products (
        category_id,
        name,
        slug,
        description,
        price,
        sale_price,
        thumbnail,
        stock
    )
VALUES (
        6,
        'Micro Shure SM58',
        'micro-shure-sm58',
        'Micro huyền thoại cho ca sĩ.',
        3200000,
        3000000,
        'admin/uploads/shure.jpg',
        15
    ),
    (
        6,
        'Micro Rode NT1-A',
        'micro-rode-nt1a',
        'Micro condenser thu âm.',
        5200000,
        4900000,
        'admin/uploads/rode.jpg',
        8
    ),
    (
        6,
        'Micro AKG P220',
        'micro-akg-p220',
        'Micro condenser studio.',
        3500000,
        3300000,
        'admin/uploads/akg.jpg',
        12
    ),
    (
        6,
        'Micro Blue Yeti',
        'micro-blue-yeti',
        'Micro thu âm USB chất lượng.',
        2500000,
        2300000,
        'admin/uploads/yeti.jpg',
        10
    ),
    (
        6,
        'Micro Audio-Technica AT2020',
        'micro-ath-at2020',
        'Micro condenser chuyên nghiệp.',
        3000000,
        NULL,
        'admin/uploads/at2020.jpg',
        9
    );
-- Mixing & DJ
INSERT INTO products (
        category_id,
        name,
        slug,
        description,
        price,
        sale_price,
        thumbnail,
        stock
    )
VALUES (
        7,
        'Bàn DJ Pioneer DDJ-400',
        'pioneer-ddj-400',
        'Controller DJ phổ biến cho người mới.',
        7500000,
        7000000,
        'admin/uploads/ddj400.jpg',
        5
    ),
    (
        7,
        'Mixer Behringer Xenyx Q802USB',
        'behringer-xenyx-q802usb',
        'Mixer nhỏ gọn tích hợp USB.',
        2800000,
        NULL,
        'admin/uploads/mixer.jpg',
        12
    ),
    (
        7,
        'Controller Traktor Kontrol S2',
        'traktor-s2',
        'Controller DJ chất lượng.',
        8500000,
        8000000,
        'admin/uploads/traktor.jpg',
        7
    ),
    (
        7,
        'Mixer Allen & Heath ZED-10',
        'mixer-zed10',
        'Mixer nhỏ gọn cho DJ.',
        5000000,
        NULL,
        'admin/uploads/zed10.jpg',
        6
    ),
    (
        7,
        'Bàn DJ Numark Party Mix',
        'numark-party-mix',
        'Bàn DJ mini, dễ sử dụng.',
        2500000,
        2200000,
        'admin/uploads/numark.jpg',
        10
    );
-- Phần mềm & Plugin
INSERT INTO products (
        category_id,
        name,
        slug,
        description,
        price,
        sale_price,
        thumbnail,
        stock
    )
VALUES (
        8,
        'Plugin FL Studio Producer Edition',
        'fl-studio-producer',
        'Phần mềm làm nhạc chuyên nghiệp.',
        4500000,
        NULL,
        'admin/uploads/flstudio.jpg',
        50
    ),
    (
        8,
        'Plugin Serum by Xfer',
        'serum-xfer',
        'Synth mạnh mẽ cho EDM/Trap.',
        3900000,
        NULL,
        'admin/uploads/serum.jpg',
        40
    ),
    (
        8,
        'Plugin Omnisphere 2',
        'omnisphere-2',
        'Synth plugin cao cấp.',
        8000000,
        NULL,
        'admin/uploads/omnisphere.jpg',
        20
    ),
    (
        8,
        'Plugin Kontakt 6',
        'kontakt-6',
        'Sampler plugin chuyên nghiệp.',
        7000000,
        NULL,
        'admin/uploads/kontakt6.jpg',
        25
    ),
    (
        8,
        'Plugin Massive X',
        'massive-x',
        'Synth plugin hiện đại.',
        5000000,
        4500000,
        'admin/uploads/massivex.jpg',
        30
    );
-- =========================================
-- USERS (customer + admin)
-- =========================================
INSERT INTO users (name, email, password, role)
VALUES (
        'Le Minh Tri',
        'leminhtri@gmail.com',
        '123456',
        'customer'
    ),
    (
        'Tran Van B',
        'b@gmail.com',
        '123456',
        'customer'
    ),
    (
        'Admin',
        'admin@musicstore.com',
        '123456',
        'admin'
    );
-- =========================================
-- CART MẪU
-- =========================================
INSERT INTO cart (user_id, product_id, quantity)
VALUES (2, 1, 1),
    (2, 3, 2),
    (3, 6, 1);
-- =========================================
-- ORDERS + ORDER ITEMS MẪU
-- =========================================
INSERT INTO orders (
        user_id,
        total,
        shipping_address,
        payment_method,
        status
    )
VALUES (
        2,
        5500000,
        '123 Đường A, TP. HCM',
        'Thanh toán khi nhận hàng',
        'pending'
    ),
    (
        3,
        8000000,
        '456 Đường B, TP. HCM',
        'Chuyển khoản',
        'completed'
    );
INSERT INTO order_items (order_id, product_id, price, quantity)
VALUES (1, 1, 3000000, 1),
    (1, 3, 1250000, 2),
    (2, 6, 5200000, 1),
    (2, 8, 2800000, 1);