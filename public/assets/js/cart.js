$(function () {
  var urls = window.cartUrls;
  var onCartPage = $(".cart-secA, .cart-empty").length > 0;

  $.ajaxSetup({ headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"), Accept: "application/json" } });

  window.updateMiniCart = function (r) {
    $(".js-cart-count").text(r.cart_count);
    var body = $("<div>").html(r.mini_cart_html).find(".cart-pop .model-body");
    $(".cart-pop .model-body").replaceWith(body);
  };

  function failed(x) {
    showToast("Please try again", (x.responseJSON && x.responseJSON.message) || "Something went wrong.", "error");
  }

  function done(r) {
    if (!r.status) return showToast("Not Updated", r.message, "error");
    if (onCartPage) return location.reload();
    updateMiniCart(r);
  }

  function removeItem(id) {
    return $.ajax({ url: urls.remove + "/" + id, method: "DELETE" }).done(done).fail(failed);
  }

  $(document).on("click", ".js-qty", function () {
    var btn = $(this).prop("disabled", true);
    $.post(urls.quantity, { item_id: btn.data("id"), action: btn.data("action") })
      .done(done).fail(failed)
      .always(function () { btn.prop("disabled", false); });
  });

  $(document).on("click", ".js-remove", function () { removeItem($(this).data("id")); });

  $(document).on("click", ".js-later", function () {
    var btn = $(this);
    if (btn.data("wished")) return removeItem(btn.data("id"));

    $.post(urls.wishlist, { product_id: btn.data("product") })
      .done(function () { removeItem(btn.data("id")); })
      .fail(failed);
  });

  function applyCoupon(code) {
    if (!code) return;
    $.post(urls.applyCoupon, { coupon_code: code }).done(done).fail(failed);
  }

  $(document).on("submit", ".coupon-form", function (e) {
    e.preventDefault();
    applyCoupon($.trim($("#couponInput").val()));
  });
  $(document).on("click", ".offer-apply", function () { applyCoupon($(this).data("code")); });
  $(document).on("click", ".applied-remove", function () { $.post(urls.removeCoupon).done(done).fail(failed); });

  $(document).on("submit", ".cart-secA .pin-form", function (e) {
    e.preventDefault();
    var out = $(".cart-secA .pin-result span").text("Checking...");
    $.get(urls.pincode, { pincode: $("#cartPin").val() })
      .done(function (r) {
        if (!r.status) return out.text(r.message);
        var place = [r.district, r.state].filter(Boolean).join(", ");
        out.text("Delivery available to " + (place || r.pincode) + (r.eta_date ? " by " + r.eta_date : "") + ".");
      })
      .fail(function () { out.text("Please enter a valid 6 digit pincode."); });
  });
});