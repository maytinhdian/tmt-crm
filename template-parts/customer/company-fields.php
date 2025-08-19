<?php
// $customer có thể là object DTO hoặc stdClass; xử lý giá trị cũ
$val = function($key, $default='') use ($customer){
  return isset($customer->$key) ? esc_attr($customer->$key) : esc_attr($default);
};
?>
<table class="form-table" style="margin-top:0">
  <tbody>
    <tr>
      <th><label for="company_name">Tên công ty</label></th>
      <td><input type="text" class="regular-text" name="company_name" id="company_name" value="<?php echo $val('company_name'); ?>"></td>
    </tr>
    <tr>
      <th><label for="company_tax_code">Mã số thuế</label></th>
      <td><input type="text" class="regular-text" name="company_tax_code" id="company_tax_code" value="<?php echo $val('company_tax_code'); ?>"></td>
    </tr>
    <tr>
      <th><label for="company_registered_address">Địa chỉ pháp lý</label></th>
      <td><input type="text" class="regular-text" name="company_registered_address" id="company_registered_address" value="<?php echo $val('company_registered_address'); ?>"></td>
    </tr>

    <tr><th colspan="2"><h3>Liên hệ &amp; Kế toán</h3></th></tr>
    <tr>
      <th><label for="acc_contact_name">Người phụ trách kế toán</label></th>
      <td><input type="text" class="regular-text" name="acc_contact_name" id="acc_contact_name" value="<?php echo $val('acc_contact_name'); ?>"></td>
    </tr>
    <tr>
      <th><label for="acc_contact_email">Email kế toán</label></th>
      <td><input type="email" class="regular-text" name="acc_contact_email" id="acc_contact_email" value="<?php echo $val('acc_contact_email'); ?>"></td>
    </tr>
    <tr>
      <th><label for="acc_contact_phone">SĐT kế toán</label></th>
      <td><input type="text" class="regular-text" name="acc_contact_phone" id="acc_contact_phone" value="<?php echo $val('acc_contact_phone'); ?>"></td>
    </tr>

    <tr><th colspan="2"><h3>Hóa đơn &amp; Thuế</h3></th></tr>
    <tr>
      <th><label for="invoice_method">Cách xuất HĐ</label></th>
      <td>
        <select name="invoice_method" id="invoice_method">
          <option value="pdf_etax" <?php selected($val('invoice_method'), 'pdf_etax'); ?>>Hóa đơn điện tử (PDF)</option>
          <option value="giay"     <?php selected($val('invoice_method'), 'giay'); ?>>Hóa đơn giấy</option>
        </select>
      </td>
    </tr>
    <tr>
      <th><label for="vat_rate_default">Thuế suất mặc định</label></th>
      <td>
        <select name="vat_rate_default" id="vat_rate_default">
          <?php foreach (['10','8','5','0'] as $r): ?>
            <option value="<?php echo $r; ?>" <?php selected($val('vat_rate_default'), $r); ?>><?php echo $r; ?>%</option>
          <?php endforeach; ?>
        </select>
      </td>
    </tr>

    <tr><th colspan="2"><h3>Thanh toán &amp; Công nợ</h3></th></tr>
    <tr>
      <th><label for="payment_term">Điều khoản thanh toán</label></th>
      <td>
        <select name="payment_term" id="payment_term">
          <?php foreach (['Prepaid','Net7','Net15','Net30'] as $t): ?>
            <option value="<?php echo $t; ?>" <?php selected($val('payment_term'), $t); ?>><?php echo $t; ?></option>
          <?php endforeach; ?>
        </select>
      </td>
    </tr>
    <tr>
      <th><label for="credit_limit">Hạn mức tín dụng</label></th>
      <td><input type="number" min="0" step="100000" name="credit_limit" id="credit_limit" value="<?php echo $val('credit_limit', 0); ?>"></td>
    </tr>

    <tr><th colspan="2"><h3>Ngân hàng</h3></th></tr>
    <tr>
      <th><label for="bank_name">Thông tin</label></th>
      <td>
        <input type="text" name="bank_name" placeholder="Ngân hàng" value="<?php echo $val('bank_name'); ?>" />
        <input type="text" name="bank_branch" placeholder="Chi nhánh" value="<?php echo $val('bank_branch'); ?>" />
        <input type="text" name="bank_account_no" placeholder="Số TK" value="<?php echo $val('bank_account_no'); ?>" />
        <input type="text" name="bank_account_holder" placeholder="Chủ TK" value="<?php echo $val('bank_account_holder'); ?>" />
      </td>
    </tr>

    <tr><th colspan="2"><h3>Khác</h3></th></tr>
    <tr>
      <th><label for="industry">Ngành nghề</label></th>
      <td><input type="text" class="regular-text" name="industry" id="industry" value="<?php echo $val('industry'); ?>"></td>
    </tr>
    <tr>
      <th><label for="website">Website</label></th>
      <td><input type="url" class="regular-text" name="website" id="website" value="<?php echo $val('website'); ?>"></td>
    </tr>
    <tr>
      <th><label for="invoice_note">Ghi chú hóa đơn</label></th>
      <td><textarea name="invoice_note" id="invoice_note" rows="4" class="large-text"><?php echo isset($customer->invoice_note) ? esc_textarea($customer->invoice_note) : ''; ?></textarea></td>
    </tr>
  </tbody>
</table>
