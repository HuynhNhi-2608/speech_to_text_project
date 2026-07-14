CREATE DATABASE IF NOT EXISTS nien_luan_db;
USE nien_luan_db;

-- 1. Bảng NguoiDung
CREATE TABLE NguoiDung (
    Ma_ND INT PRIMARY KEY AUTO_INCREMENT,
    TenND VARCHAR(100),
    MK VARCHAR(255),
    Email VARCHAR(100) UNIQUE,
    NgayTao DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 2. Bảng DanhMuc
CREATE TABLE DanhMuc (
    Ma_DM INT PRIMARY KEY AUTO_INCREMENT,
    TenDM VARCHAR(100),
    MoTa TEXT,
    Ma_ND INT,
    FOREIGN KEY (Ma_ND) REFERENCES NguoiDung(Ma_ND)
);

-- 3. Bảng GhiChu
CREATE TABLE GhiChu (
    MaGC INT PRIMARY KEY AUTO_INCREMENT,
    TieuDe VARCHAR(255),
    VanBanTho TEXT,
    NoiDungTomTat TEXT,
    NgayTao DATETIME DEFAULT CURRENT_TIMESTAMP,
    NgayCapNhat DATETIME ON UPDATE CURRENT_TIMESTAMP,
    Ma_DM INT,
    FOREIGN KEY (Ma_DM) REFERENCES DanhMuc(Ma_DM)
);

-- 4. Bảng TepDaPhuongTien
CREATE TABLE TepDaPhuongTien (
    MaTep INT PRIMARY KEY AUTO_INCREMENT,
    TenTepGoc VARCHAR(255),
    DuongDanLuuTru VARCHAR(255),
    DinhDang VARCHAR(50),
    DungLuong VARCHAR(20),
    ThoiLuong VARCHAR(20),
    NgayTaiLen DATETIME DEFAULT CURRENT_TIMESTAMP,
    MaGC INT,
    FOREIGN KEY (MaGC) REFERENCES GhiChu(MaGC)
);

-- 5. Bảng TuKhoa
CREATE TABLE TuKhoa (
    MaTuKhoa INT PRIMARY KEY AUTO_INCREMENT,
    TenTuKhoa VARCHAR(50)
);

-- 6. Bảng ChiTietTuKhoa (Liên kết GhiChu - TuKhoa)
CREATE TABLE ChiTietTuKhoa (
    MaGC INT,
    MaTuKhoa INT,
    PRIMARY KEY (MaGC, MaTuKhoa),
    FOREIGN KEY (MaGC) REFERENCES GhiChu(MaGC),
    FOREIGN KEY (MaTuKhoa) REFERENCES TuKhoa(MaTuKhoa)
);

-- 7. Bảng GoiLuuTru (Gói dung lượng của người dùng)
CREATE TABLE GoiLuuTru (
    MaGoi INT PRIMARY KEY AUTO_INCREMENT,
    TenGoi VARCHAR(50),
    DungLuongDaDung VARCHAR(20),
    Ma_ND INT,
    FOREIGN KEY (Ma_ND) REFERENCES NguoiDung(Ma_ND)
);