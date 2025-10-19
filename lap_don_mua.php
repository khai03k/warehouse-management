<form method="post" action="lap_don_mua.php">
  <label>Nhà cung cấp:</label>
  <select name="MaNCC">
    <?php
    $ncc = mysqli_query($conn, "SELECT * FROM nhacungcap");
    while ($row = mysqli_fetch_assoc($ncc)) {
      echo "<option value='{$row['MaNCC']}'>{$row['TenNCC']}</option>";
    }
    ?>
  </select>

  <label>Ngày mua:</label>
  <input type="date" name="NgayMua" value="<?= date('Y-m-d') ?>">

  <h4>Chi tiết hàng</h4>
  <div id="hangContainer">
    <div class="hangRow">
      <select name="MaHang[]">
        <?php
        $hang = mysqli_query($conn, "SELECT * FROM hang");
        while ($h = mysqli_fetch_assoc($hang)) {
          echo "<option value='{$h['MaHang']}'>{$h['TenH']}</option>";
        }
        ?>
      </select>
      <input type="number" name="SLMua[]" placeholder="Số lượng">
    </div>
  </div>
  <button type="button" onclick="addHangRow()">+ Thêm hàng</button>
  <button type="submit" name="save">Lập đơn mua</button>
</form>
