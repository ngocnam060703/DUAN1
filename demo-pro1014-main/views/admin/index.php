<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trang Quản trị - Quản lý Tour & Lịch trình</title>
  
  <link rel="stylesheet" href="css/style2.css">
</head>
<body>

  <header>
    <h2>TRANG QUẢN TRỊ - QUẢN LÝ TOUR & LỊCH TRÌNH</h2>
  </header>

  <nav>
    <a href="index.html">Trang chủ</a>
    <a href="admin.html">Quản lý Tour</a>
    <a href="#">Đăng xuất</a>
  </nav>

  <section class="container">
    <h2 class="title">Danh sách Tour</h2>

    <!-- Bảng danh sách tour -->
    <table class="tour-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Tên Tour</th>
          <th>Điểm khởi hành</th>
          <th>Giá</th>
          <th>Thời gian</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>Tour Đà Lạt 3N2Đ</td>
          <td>TP. Hồ Chí Minh</td>
          <td>3.990.000đ</td>
          <td>3 ngày 2 đêm</td>
          <td>
            <button class="btn-edit">Sửa</button>
            <button class="btn-delete">Xóa</button>
          </td>
        </tr>
        <tr>
          <td>2</td>
          <td>Tour Hạ Long 2N1Đ</td>
          <td>Hà Nội</td>
          <td>2.590.000đ</td>
          <td>2 ngày 1 đêm</td>
          <td>
            <button class="btn-edit">Sửa</button>
            <button class="btn-delete">Xóa</button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Form thêm/sửa tour -->
    <div class="form-container">
      <h3>Thêm / Cập nhật Tour</h3>
      <form>
        <label>Tên Tour:</label>
        <input type="text" placeholder="Nhập tên tour...">

        <label>Điểm khởi hành:</label>
        <input type="text" placeholder="VD: Hà Nội, TP.HCM...">

        <label>Giá Tour:</label>
        <input type="number" placeholder="Nhập giá (VNĐ)">

        <label>Thời gian:</label>
        <input type="text" placeholder="VD: 3 ngày 2 đêm">

        <label>Mô tả:</label>
        <textarea placeholder="Mô tả ngắn về tour..."></textarea>

        <div class="btn-group">
          <button type="submit" class="btn-save">Lưu</button>
          <button type="reset" class="btn-reset">Hủy</button>
        </div>
      </form>
    </div>
  </section>

  <footer>
    <p>© 2025 Trang quản trị Tour Du Lịch | Admin Dashboard</p>
  </footer>

</body>
</html>
