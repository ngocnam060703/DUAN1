<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hệ thống Quản lý & Đặt lịch Tour Du Lịch</title>
  <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

  <header>
    <h2>HỆ THỐNG QUẢN LÝ & ĐẶT LỊCH TOUR DU LỊCH</h2>
  </header>

  <nav>
    <a href="#">Trang chủ</a>
    <a href="#">Danh sách Tour</a>
    <a href="#">Đặt Tour</a>
    <a href="#">Liên hệ</a>
  </nav>

  <section class="banner">
    <h1>Khám phá thế giới cùng chúng tôi!</h1>
    <div class="search-box">
      <input type="text" placeholder="Bạn muốn đi đâu?">
      <select>
        <option>Ngày khởi hành</option>
        <option>Tuần này</option>
        <option>Tháng này</option>
      </select>
      <select>
        <option>Khởi hành từ</option>
        <option>Hà Nội</option>
        <option>TP. Hồ Chí Minh</option>
      </select>
      <button>Tìm Tour</button>
    </div>
  </section>

  <section class="container">
    <h2 class="title">Tour nổi bật</h2>
    <div class="tour-list">
      <div class="tour-card">
        <img src="https://images.unsplash.com/photo-1559589689-577aabd1db4e" alt="Đà Lạt">
        <div class="info">
          <h3>Tour Đà Lạt 3N2Đ</h3>
          <p>Giá: 3.990.000đ</p>
          <p>Khởi hành: TP. Hồ Chí Minh</p>
        </div>
      </div>

      <div class="tour-card">
        <img src="https://images.unsplash.com/photo-1549887534-1541e9326642" alt="Hạ Long">
        <div class="info">
          <h3>Tour Hạ Long 2N1Đ</h3>
          <p>Giá: 2.590.000đ</p>
          <p>Khởi hành: Hà Nội</p>
        </div>
      </div>

      <div class="tour-card">
        <img src="https://images.unsplash.com/photo-1526779259212-939e64788e3c" alt="Phú Quốc">
        <div class="info">
          <h3>Tour Phú Quốc 4N3Đ</h3>
          <p>Giá: 5.490.000đ</p>
          <p>Khởi hành: TP. Hồ Chí Minh</p>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <p>© 2025 Hệ thống Quản lý & Đặt lịch Tour Du Lịch | Liên hệ: nhom7@gmail.com</p>
  </footer>

</body>
</html>
