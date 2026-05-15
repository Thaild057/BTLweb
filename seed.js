const mysql = require('mysql2/promise');

/* =========================
   UTILITIES
========================= */

function randomInt(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}

function randomChoice(arr) {
    return arr[Math.floor(Math.random() * arr.length)];
}

function randomDate(start, end) {
    return new Date(start.getTime() + Math.random() * (end.getTime() - start.getTime()));
}

// Hàm format Date sang chuẩn YYYY-MM-DD HH:mm:ss của MySQL
function formatDateForMySQL(date) {
    return date.toISOString().slice(0, 19).replace('T', ' ');
}

function randomPrice(base) {
    return Math.round(base * (Math.random() * 0.3 + 0.85));
}

/* =========================
   CHUNK INSERT
========================= */

async function insertInChunks(connection, table, columns, total, chunkSize, rowFn) {
    const chunks = Math.ceil(total / chunkSize);
    for (let i = 0; i < chunks; i++) {
        const rows = [];
        for (let j = 0; j < chunkSize; j++) {
            const id = i * chunkSize + j + 1;
            if (id > total) break;
            rows.push(rowFn(id));
        }
        const sql = `INSERT INTO \`${table}\` (${columns.map(c => `\`${c}\``).join(',')}) VALUES ?`;
        await connection.query(sql, [rows]);
        console.log(`✔ ${table}: ${Math.min(i * chunkSize + rows.length, total).toLocaleString()}`);
    }
}

/* =========================
   MAIN SEED
========================= */

async function seedData() {
    const db = await mysql.createConnection({
        host: 'localhost',
        user: 'root',
        password: '123456', // Thay bằng pass thật của bạn nếu cần
        database: 'luonvuituoi_db'
    });

    const TOTAL = 1000;
    const CHUNK = 1000;

    const START_DATE = new Date('2025-01-01');
    const END_DATE = new Date('2026-12-31');

    try {
        console.time('⏱ Total Seed Time');

        // Tắt check khóa ngoại để chèn dữ liệu không bị lỗi ràng buộc
        await db.query('SET FOREIGN_KEY_CHECKS=0');
        await db.query('SET UNIQUE_CHECKS=0');

        /* ========= 1. USERS ========= */
        await insertInChunks(db, 'users',
            ['id', 'full_name', 'email', 'username', 'password', 'phone', 'address', 'role'],
            TOTAL, CHUNK,
            id => [
                id,
                `Người dùng ${id}`,
                `user${id}@gmail.com`,
                `user_${id}`,
                'hashed_password_123',
                `09${randomInt(10000000, 99999999)}`,
                `Địa chỉ số ${id}, Hà Nội`,
                id <= 10 ? 'ADMIN' : 'USER' // 10 người đầu tiên là Admin
            ]
        );

        /* ========= 2. PRODUCTS ========= */
        await insertInChunks(db, 'products',
            ['id', 'name', 'category_name', 'price', 'old_price', 'image_url', 'description', 'stock_quantity'],
            TOTAL, CHUNK,
            id => {
                const currentPrice = randomPrice(500000);
                const oldPrice = currentPrice + randomInt(50000, 200000); // Giá cũ cao hơn giá mới
                return [
                    id,
                    `Sản phẩm thời trang ${id}`,
                    randomChoice(['women', 'men', 'accessories']),
                    currentPrice,
                    oldPrice,
                    `product_${id}.jpg`,
                    `Mô tả cực hay cho sản phẩm số ${id}`,
                    randomInt(0, 500)
                ];
            }
        );

        /* ========= 3. ORDERS ========= */
        await insertInChunks(db, 'orders',
            ['id', 'user_id', 'total_amount', 'status', 'shipping_address', 'shipping_phone', 'order_date'],
            TOTAL, CHUNK,
            id => [
                id,
                randomInt(1, TOTAL), // Khách hàng ngẫu nhiên
                randomPrice(1000000),
                randomChoice(['PENDING', 'PROCESSING', 'SHIPPED', 'DELIVERED', 'CANCELLED']),
                `Địa chỉ nhận hàng ${id}, HCM`,
                `09${randomInt(10000000, 99999999)}`,
                formatDateForMySQL(randomDate(START_DATE, END_DATE))
            ]
        );

        /* ========= 4. ORDER_DETAILS ========= */
        await insertInChunks(db, 'order_details',
            ['id', 'order_id', 'product_id', 'quantity', 'price', 'selected_size', 'selected_color'],
            TOTAL, CHUNK,
            id => [
                id,
                randomInt(1, TOTAL), // Phân bổ vào 1000 đơn hàng
                randomInt(1, TOTAL), // Lấy random từ 1000 sản phẩm
                randomInt(1, 5),     // Số lượng từ 1-5
                randomPrice(500000),
                randomChoice(['S', 'M', 'L', 'XL', 'XXL']),
                randomChoice(['Red', 'Black', 'White', 'Blue', 'Beige'])
            ]
        );

        /* ========= 5. PAYMENTS ========= */
        await insertInChunks(db, 'payments',
            ['id', 'order_id', 'payment_method', 'amount', 'status', 'transaction_id', 'payment_date'],
            TOTAL, CHUNK,
            id => [
                id,
                id, // Mỗi order_id (1-1000) có 1 bản ghi payment tương ứng
                randomChoice(['COD', 'VNPAY', 'BANK_TRANSFER']),
                randomPrice(1000000),
                randomChoice(['PENDING', 'COMPLETED', 'FAILED']),
                `TXN_VNP_${randomInt(100000, 999999)}`,
                formatDateForMySQL(randomDate(START_DATE, END_DATE))
            ]
        );

        // Bật lại các ràng buộc
        await db.query('SET FOREIGN_KEY_CHECKS=1');
        await db.query('SET UNIQUE_CHECKS=1');

        console.timeEnd('⏱ Total Seed Time');
        console.log('🎉 SEED COMPLETED SUCCESSFULLY: Đã tạo 1000 bản ghi cho mỗi bảng!');

    } catch (err) {
        console.error('❌ SEED ERROR:', err);
    } finally {
        await db.end();
    }
}

seedData();