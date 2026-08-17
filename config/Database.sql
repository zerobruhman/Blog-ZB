CREATE TABLE Artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255),
    isi TEXT,
    gambar VARCHAR(255),
    user_id INT,
    created_at DATETIME,
    updated_at DATETIME NULL
);
