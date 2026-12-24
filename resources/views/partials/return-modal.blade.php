<div class="model return-pop">
  <div class="model-body">
    <button type="button" class="close close-btn" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    <h4>Return / Replace</h4>
    <p class="ret-name"></p>

    <form class="ret-form" enctype="multipart/form-data">
      @csrf
      <select name="type" required>
        <option value="return">Return and refund</option>
        <option value="exchange">Replacement</option>
      </select>

      <select name="return_reason_id" required>
        <option value="">Select reason</option>
        @foreach ($returnReasons as $reason)
          <option value="{{ $reason->id }}">{{ $reason->title }}</option>
        @endforeach
      </select>

      <textarea name="details" rows="3" placeholder="Describe the issue (optional)"></textarea>

      <fieldset class="ret-refund">
        <select name="refund_method">
          <option value="upi">Refund to UPI</option>
          <option value="qr">Refund using QR code</option>
          <option value="bank">Refund to bank account</option>
        </select>

        <fieldset data-method="upi">
          <input type="text" name="upi_id" placeholder="UPI ID">
        </fieldset>
        <fieldset data-method="qr">
          <input type="file" name="qr_image" accept="image/*">
        </fieldset>
        <fieldset data-method="bank">
          <input type="text" name="bank_name" placeholder="Bank name">
          <input type="text" name="account_name" placeholder="Account holder name">
          <input type="text" name="account_number" placeholder="Account number">
          <input type="text" name="ifsc_code" placeholder="IFSC code">
          <input type="text" name="bank_branch" placeholder="Branch (optional)">
          <select name="account_type">
            <option value="savings">Savings</option>
            <option value="current">Current</option>
            <option value="salary">Salary</option>
          </select>
        </fieldset>
      </fieldset>

      <button type="submit" class="btn btn-black">Submit Request</button>
    </form>
  </div>
</div>

<style>
  .ret-form fieldset { border: 0; padding: 0; margin: 0; }
  .ret-form input, .ret-form select, .ret-form textarea { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; }
  .return-pop .model-body { max-height: 90vh; overflow-y: auto; }
</style>

@push('scripts')
<script>
  $(function () {
    var $form = $(".ret-form"), url;

    function toggle() {
      var isReturn = $form.find('[name="type"]').val() === "return";
      var method = $form.find('[name="refund_method"]').val();
      // disabled fieldsets are not submitted
      $form.find(".ret-refund").prop("disabled", !isReturn).toggle(isReturn);
      $form.find("[data-method]").each(function () {
        var on = $(this).data("method") === method;
        $(this).prop("disabled", !on).toggle(on);
      });
    }

    $(".js-return").on("click", function () {
      url = $(this).data("url");
      $form[0].reset();
      $(".ret-name").text($(this).data("name"));
      toggle();
    });

    $form.on("change", '[name="type"], [name="refund_method"]', toggle);

    $form.on("submit", function (e) {
      e.preventDefault();
      var $btn = $form.find('[type="submit"]').prop("disabled", true);

      $.ajax({ url: url, method: "POST", data: new FormData(this), processData: false, contentType: false, headers: { Accept: "application/json" } })
        .done(function (res) {
          showToast("Success", res.message, "success");
          setTimeout(function () { location.hash = "tab-3"; location.reload(); }, 1200);
        })
        .fail(function (x) {
          var r = x.responseJSON || {};
          showToast("Oops", r.errors ? Object.values(r.errors)[0][0] : (r.message || "Please try again."), "error");
          $btn.prop("disabled", false);
        });
    });
  });
</script>
@endpush