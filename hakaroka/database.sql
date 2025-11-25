CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20),
    weight_kg DECIMAL(5,2),
    item_count INT,
    service_type ENUM('cks', 'ckl', 's') DEFAULT 'cks',
    parfum_type ENUM('A', 'B') DEFAULT 'A',
    description TEXT,
    total_price DECIMAL(10,2) NOT NULL,
    payment_method ENUM('tunai', 'qris') DEFAULT 'tunai',
    payment_status ENUM('lunas', 'belum lunas') DEFAULT 'belum lunas',
    status ENUM('Diterima', 'Diproses', 'Selesai', 'Diambil') DEFAULT 'Diterima',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    pickup_date DATE
);