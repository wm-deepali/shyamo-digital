{{-- resources/views/layouts/auth-modal.blade.php --}}
@guest('customer')
  @php
    $google = session('google_signup');
    // in pages par login ke baad wahi rehna hai
    $afterLogin = request()->routeIs('checkout', 'cart', 'product.show', 'payment') ? url()->current() : route('user.dashboard.index');
    $googleUrl = route('user.google.login', ['redirect' => $afterLogin]);
  @endphp

  <div class="model login-pop">
    <button class="close" type="button">
      <p>Close</p>
      <svg width="20" height="20" viewBox="0 0 26 26" fill="none">
        <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
      </svg>
    </button>

    <div class="model-body">
      <!-- LOGOS: Goolie first, then Shyamo Digital (same as header) -->
      <div class="pop-logos">
        <a href="{{ route('home') }}" class="pop-logo pop-logo-brand" aria-label="{{ $brand }} Home">
          <img src="{{ $general->brand_logo_url }}" alt="{{ $brand }}" />
        </a>
        <span class="pop-logo pop-logo-sd">
          <img src="{{ $general->header_logo_url }}" alt="{{ $general->site_name }}" />
        </span>
      </div>

      <div class="pop-title">
        <h3>Welcome Back</h3>
        <p>
          Login or create an account to track your orders, save your wishlist
          and check out faster.
        </p>
      </div>

      <ul class="tab-nav">
        <li class="active" data-tab="pop-login">Login</li>
        <li data-tab="pop-register">Create Account</li>
      </ul>

      <div class="tab-nav-content">
        <!-- LOGIN TAB -->
        <div class="tabs active" data-tab="pop-login">
          <form class="form pop-form js-login-form" novalidate>
            <div class="form-group">
              <input type="text" id="popLoginId" name="login_id" placeholder=" " autocomplete="username" />
              <label for="popLoginId">Email or Mobile Number</label>
            </div>
            <div class="form-group js-pass">
              <input type="password" id="popLoginPass" name="password" placeholder=" " autocomplete="current-password" />
              <label for="popLoginPass">Password</label>
            </div>
            <div class="form-group js-otp" style="display:none">
              <input type="text" id="popLoginOtp" name="otp" placeholder=" " inputmode="numeric" autocomplete="one-time-code" />
              <label for="popLoginOtp">Enter OTP</label>
            </div>
            <div class="pop-meta js-forgot">
              <a href="javascript:void(0);">Forgot password?</a>
            </div>
            <div class="pop-meta js-resend-wrap" style="display:none">
              <a href="javascript:void(0);" class="js-resend">Resend OTP</a>
            </div>
            <button type="submit" class="btn btn-black pop-submit">Login</button>
          </form>

          <div class="pop-divider"><span>or</span></div>

          <button type="button" class="pop-google">
            <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
              <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
              <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
              <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
              <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
            </svg>
            Continue with Google
          </button>
        </div>

        <!-- REGISTER TAB -->
        <div class="tabs" data-tab="pop-register">
          <form class="form pop-form js-register-form" novalidate>
            @if ($google)
              <input type="hidden" name="google" value="1">
            @endif
            <div class="form-group">
              <input type="text" id="popRegName" name="name" placeholder=" " value="{{ $google['name'] ?? '' }}" autocomplete="name" />
              <label for="popRegName">Full Name</label>
            </div>
            <div class="form-group">
              <input type="email" id="popRegEmail" name="email" placeholder=" " value="{{ $google['email'] ?? '' }}" autocomplete="email" @if ($google) readonly @endif />
              <label for="popRegEmail">Email Address</label>
            </div>
            <div class="pop-row">
              <div class="form-group">
                <input type="tel" id="popRegMobile" name="mobile" placeholder=" " inputmode="numeric" maxlength="10" autocomplete="tel" />
                <label for="popRegMobile">Mobile Number</label>
              </div>
              <div class="form-group">
                <input type="tel" id="popRegAlt" name="alternate_mobile" placeholder=" " inputmode="numeric" maxlength="10" autocomplete="off" />
                <label for="popRegAlt">Alternate (optional)</label>
              </div>
            </div>
            @unless ($google)
              <div class="form-group">
                <input type="password" id="popRegPass" name="password" placeholder=" " autocomplete="new-password" />
                <label for="popRegPass">Create Password</label>
              </div>
              <div class="form-group">
                <input type="password" id="popRegConfirm" name="password_confirmation" placeholder=" " autocomplete="new-password" />
                <label for="popRegConfirm">Confirm Password</label>
              </div>
            @endunless
            <div class="form-group js-otp" style="display:none">
              <input type="text" id="popRegOtp" name="otp" placeholder=" " inputmode="numeric" autocomplete="one-time-code" />
              <label for="popRegOtp">Enter OTP</label>
            </div>
            <div class="pop-meta js-resend-wrap" style="display:none">
              <a href="javascript:void(0);" class="js-resend">Resend OTP</a>
            </div>
            <button type="submit" class="btn btn-black pop-submit">Create My Account</button>
            <p class="pop-note">
              By continuing, you agree to our
              <a href="{{ route('page.show', 'terms-conditions') }}">Terms &amp; Conditions</a> and
              <a href="{{ route('page.show', 'privacy-policy') }}">Privacy Policy</a>.
            </p>
          </form>

          @unless ($google)
            <div class="pop-divider"><span>or</span></div>

            <button type="button" class="pop-google">
              <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
              </svg>
              Continue with Google
            </button>
          @endunless
        </div>
      </div>
    </div>
  </div>

  @push('scripts')
    <script>
      $(function () {
        var $pop = $(".login-pop");
        var $login = $pop.find(".js-login-form");
        var $register = $pop.find(".js-register-form");
        var token = "{{ csrf_token() }}";

        function isMobile(v) { return /^[6-9]\d{9}$/.test(v); }
        function error(msg) { showToast("Oops", msg, "error"); }

        function openTab(tab) {
          $pop.find(".tab-nav li, .tab-nav-content .tabs").removeClass("active");
          $pop.find('[data-tab="' + tab + '"]').addClass("active");
        }

        function post(url, data, $btn) {
          $btn.prop("disabled", true);
          return $.ajax({ url: url, method: "POST", data: $.extend({}, data, { _token: token }), headers: { Accept: "application/json" } })
            .fail(function (x) {
              var r = x.responseJSON || {};
              if (r.otp_required) return;
              error(r.errors ? Object.values(r.errors)[0][0] : (r.message || "Please try again."));
            })
            .always(function () { $btn.prop("disabled", false); });
        }

        // koi page (jaise payment) login ke baad apna kaam kare to window.authSuccess
        function done(res) {
          if (window.authSuccess) return window.authSuccess(res);
          location.href = @json($afterLogin);
        }

        // OTP box kisi bhi form me dikhana / chhupana
        function otpMode($form, on) {
          $form.find(".js-otp, .js-resend-wrap").toggle(on);
          if (!on) $form.find(".js-otp input").val("");

          if ($form.is($register)) {
            $form.find(".pop-submit").text(on ? "Verify & Create Account" : "Create My Account");
          } else {
            var mobile = isMobile($("#popLoginId").val().trim());
            $form.find(".js-pass, .js-forgot").toggle(!mobile);
            $form.find(".pop-submit").text(on ? "Verify OTP" : (mobile ? "Send OTP" : "Login"));
          }
        }

        function mobileOf($form) {
          return ($form.is($register) ? $("#popRegMobile") : $("#popLoginId")).val().trim();
        }

        function sendOtp($form) {
          var purpose = $form.is($register) ? "register" : "login";

          post(@json(route('auth.otp.send')), { mobile: mobileOf($form), purpose: purpose }, $form.find(".pop-submit"))
            .done(function (r) {
              otpMode($form, true);
              $form.find(".js-otp input").val("").attr("maxlength", r.length).trigger("focus");
              showToast("OTP Sent", r.message, "success");
            });
        }

        function verifyOtp($form) {
          var mobile = mobileOf($form);
          var otp = $form.find(".js-otp input").val().trim();

          if (!otp) return error("Enter the OTP.");

          post(@json(route('auth.otp.verify')), { mobile: mobile, otp: otp }, $form.find(".pop-submit"))
            .done(function (r) {
              if (!r.needs_register) return done(r);

              otpMode($form, false);

              if ($form.is($register)) return createAccount();

              openTab("pop-register");
              $("#popRegMobile").val(mobile);
              showToast("Mobile Verified", "Fill in the remaining details to create your account.", "success");
            });
        }

        function createAccount() {
          var data = {};
          $register.serializeArray().forEach(function (f) { data[f.name] = f.value; });

          post(@json(route('checkout.ajax-register')), data, $register.find(".pop-submit"))
            .done(done)
            .fail(function (x) {
              if (x.responseJSON && x.responseJSON.otp_required) sendOtp($register);
            });
        }

        $login.on("submit", function (e) {
          e.preventDefault();
          var id = $("#popLoginId").val().trim();

          if (isMobile(id)) {
            return $login.find(".js-otp").is(":visible") ? verifyOtp($login) : sendOtp($login);
          }

          if (!/^\S+@\S+\.\S+$/.test(id)) return error("Enter a valid mobile number or email.");

          var password = $("#popLoginPass").val();
          if (!password) return error("Enter your password.");

          post(@json(route('checkout.ajax-login')), { login_id: id, password: password }, $login.find(".pop-submit")).done(done);
        });

        $register.on("submit", function (e) {
          e.preventDefault();
          $register.find(".js-otp").is(":visible") ? verifyOtp($register) : createAccount();
        });

        // number / email badalte hi form reset
        $("#popLoginId").on("input change", function () { otpMode($login, false); });
        $("#popRegMobile").on("input", function () { otpMode($register, false); });

        $pop.on("click", ".js-resend", function () { sendOtp($(this).closest("form")); });
        $pop.on("click", ".tab-nav li", function () { openTab($(this).data("tab")); });
        $pop.on("click", ".pop-google", function () {
          if (window.beforeGoogle) window.beforeGoogle();
          location.href = @json($googleUrl);
        });

        @if (session('open_auth'))
          openTab("pop-{{ session('open_auth') === 'register' ? 'register' : 'login' }}");
          $(".login-pop, .overlay").addClass("is-open");
          $("body").addClass("overflow-hidden");
        @endif
      });
    </script>
  @endpush
@endguest