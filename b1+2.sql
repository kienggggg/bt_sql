CREATE DATABASE IF NOT EXISTS QLThi;
USE QLThi;

DROP TABLE IF EXISTS SVThi;
DROP TABLE IF EXISTS GiaoVien;
DROP TABLE IF EXISTS SinhVien;

CREATE TABLE SinhVien (
    SinhVienID VARCHAR(25) PRIMARY KEY,
    Username VARCHAR(25) NOT NULL UNIQUE,
    Password VARCHAR(50) NOT NULL,
    Fullname VARCHAR(100),
    Testcode VARCHAR(50),
    Timestart TEXT,
    Passcode TEXT,
    Mark TEXT,
    LoginAttempts INT DEFAULT 0,
    IsLocked TINYINT DEFAULT 0
);

CREATE TABLE GiaoVien (
    GiaoVienID VARCHAR(25) PRIMARY KEY,
    Username VARCHAR(25) NOT NULL UNIQUE,
    Password VARCHAR(25) NOT NULL,
    Fullname VARCHAR(100),
    Level VARCHAR(25),
    Notes VARCHAR(225),
    LoginAttempts INT DEFAULT 0,
    IsLocked TINYINT DEFAULT 0
);

CREATE TABLE SVThi (
    SVThiID VARCHAR(25) PRIMARY KEY,
    SinhVienID VARCHAR(25) NOT NULL,
    Subject VARCHAR(125),
    Class VARCHAR(50),
    Timeslot TEXT,
    Datetest TEXT,
    Notes VARCHAR(225),
    CONSTRAINT fk_SinhVien_SVThi
        FOREIGN KEY (SinhVienID)
        REFERENCES SinhVien(SinhVienID)
);


INSERT INTO SinhVien (SinhVienID, Username, Password, Fullname, Mark) VALUES
('SV001', 'nguyenvana', '123456', 'Nguyễn Văn A', '8.5'),
('SV002', 'tranthib', '123456', 'Trần Thị B', '4.0'),
('SV003', 'lehuuc', '123456', 'Lê Hữu C', '7.2'),
('SV004', 'phamthid', 'pass789', 'Phạm Thị Duyên', '6.0'),
('SV005', 'trantuanth', 'pass789', 'Trần Tuấn Thành', '9.5'),
('SV006', 'ngovank', 'pass789', 'Ngô Văn Khải', '4.9'),
('SV007', 'hothihuong', 'pass789', 'Hồ Thị Hường', '7.8'),
('SV008', 'duongminhl', 'pass789', 'Dương Minh Long', '5.0'),
('SV009', 'nguyenthihue', 'pass789', 'Nguyễn Thị Huệ', '3.5'),
('SV010', 'truongvann', 'pass789', 'Trương Văn Nam', '8.0'),
('SV011', 'dinhcongt', 'pass789', 'Đinh Công Thành', '6.5'),
('SV012', 'lethuyv', 'pass789', 'Lê Thúy Vi', '7.0'),
('SV013', 'nguyentienh', 'pass789', 'Nguyễn Tiến Hùng', '5.1');

INSERT INTO GiaoVien (GiaoVienID, Username, Password, Fullname, Level, Notes) VALUES
('GV001', 'nguyenvant', 'admin123', 'Nguyễn Văn Tám', 'Thạc sĩ', 'Quản lý chuyên môn IT'),
('GV002', 'tranthinguyet', 'admin123', 'Trần Thị Nguyệt', 'Tiến sĩ', 'Phụ trách môn Toán'),
('GV003', 'lethih', 'gvpass01', 'Lê Thị Hà', 'Thạc sĩ', 'Phụ trách môn Kế toán'),
('GV004', 'tranduct', 'gvpass02', 'Trần Đức Thiện', 'Tiến sĩ', 'Trưởng khoa CNTT'),
('GV005', 'nguyentranl', 'gvpass03', 'Nguyễn Trần Lan', 'Cử nhân', 'Trợ giảng'),
('GV006', 'hoanganh', 'gvpass04', 'Hoàng Anh Tuấn', 'Thạc sĩ', 'Giảng dạy Lập trình Mobile'),
('GV007', 'phamdung', 'gvpass05', 'Phạm Văn Dũng', 'Tiến sĩ', 'Nghiên cứu khoa học'),
('GV008', 'nguyentrang', 'gvpass06', 'Nguyễn Thị Trang', 'Thạc sĩ', 'Phụ trách môn Anh văn chuyên ngành'),
('GV009', 'vovanh', 'gvpass07', 'Võ Văn Hậu', 'Cử nhân', 'Giảng dạy thực hành'),
('GV010', 'kimngoc', 'gvpass08', 'Kim Ngọc Linh', 'Tiến sĩ', 'Phụ trách môn Vật lý'),
('GV011', 'hoangthuy', 'gvpass09', 'Hoàng Thị Thùy', 'Thạc sĩ', 'Phụ trách môn Marketing'),
('GV012', 'phamdanh', 'gvpass10', 'Phạm Danh Tiến', 'Cử nhân', 'Trợ giảng Lập trình');
('MNG01', 'admin_boss', 'boss123', 'Quản Lý Hệ Thống', 'Manager', 'Quản lý cấp cao, có toàn quyền truy cập');


INSERT INTO SVThi (SVThiID, SinhVienID, Subject, Class, Datetest) VALUES
('SVT001', 'SV001', 'Lập trình Web', 'IT101', '2025-12-10'),
('SVT002', 'SV002', 'Lập trình Web', 'IT101', '2025-12-10'),
('SVT003', 'SV003', 'Cơ sở dữ liệu', 'IT102', '2025-12-15'),
('SVT004', 'SV004', 'Kế toán căn bản', 'KT101', '2025-11-05'),
('SVT005', 'SV005', 'Hệ điều hành', 'IT103', '2025-11-15'),
('SVT006', 'SV006', 'Kỹ thuật Điện tử', 'DT201', '2025-12-01'),
('SVT007', 'SV007', 'Lập trình Web', 'IT101', '2025-12-10'),
('SVT008', 'SV008', 'Cơ sở dữ liệu', 'IT102', '2025-12-15'),
('SVT009', 'SV009', 'Marketing', 'MK101', '2025-11-20'),
('SVT010', 'SV010', 'Hệ điều hành', 'IT103', '2025-11-15'),
('SVT011', 'SV011', 'Kế toán căn bản', 'KT101', '2025-11-05'),
('SVT012', 'SV012', 'Lập trình Mobile', 'IT104', '2025-12-20'),
('SVT013', 'SV013', 'Kỹ thuật Điện tử', 'DT201', '2025-12-01');