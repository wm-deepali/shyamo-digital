<section class="home-secQ">
  <div class="container">
    <div class="nl-grid">
      <div class="nl-left">
        <div class="heading">
          <span>Newsletter</span>
          <h3>Stay Connected <br /><span>with {{ $general->brand_name ?: 'Goolie' }}.</span></h3>
          <p>Subscribe to get updates on new arrivals, exclusive deals and the latest collections.</p>
        </div>
        <ul class="nl-points">
          <li><i class="fa-solid fa-bolt"></i>New Arrivals</li>
          <li><i class="fa-solid fa-tags"></i>Exclusive Deals</li>
          <li><i class="fa-solid fa-wand-magic-sparkles"></i>Latest Collections</li>
        </ul>
      </div>
      <div class="nl-card">
        <span class="nl-arch"></span>
        <form class="form nl-form js-newsletter" action="{{ route('newsletter.subscribe') }}" method="POST">
          @csrf
          <input type="text" name="website" tabindex="-1" autocomplete="off" style="display:none">
          <div class="nl-row">
            <div class="form-group">
              <input type="email" id="nlEmail" name="email" placeholder=" " required />
              <label for="nlEmail">Enter your email address</label>
            </div>
            <button type="submit" class="btn btn-black">Subscribe Now</button>
          </div>
          <div class="form-group">
            <input type="tel" id="nlPhone" name="whatsapp_number" placeholder=" " maxlength="10" pattern="[6-9][0-9]{9}"
              inputmode="numeric" title="10 digit mobile number" />
            <label for="nlPhone">WhatsApp number (optional)</label>
          </div>
          <label class="nl-consent" for="nlWaConsent">
            <input type="checkbox" id="nlWaConsent" name="whatsapp_opt_in" value="1" />
            <span>Send me offers and updates on WhatsApp.</span>
          </label>
          <label class="nl-consent" for="nlConsent">
            <input type="checkbox" id="nlConsent" name="consent" required />
            <span>I agree to receive emails about offers and new products. You can unsubscribe anytime. Read our
              <a href="{{ route('page.show', 'privacy-policy') }}">Privacy Policy</a>.</span>
          </label>
        </form>
      </div>
    </div>
  </div>
</section>

@once
  @push('scripts')
    <script>
      // capture phase, so any old static handler doesn't also run
      document.addEventListener('submit', function (e) {
        var form = e.target.closest('.js-newsletter');
        if (!form) return;

        e.preventDefault();
        e.stopImmediatePropagation();

        var $form = $(form), $btn = $form.find('[type="submit"]').prop('disabled', true);

        $.ajax({ url: form.action, method: 'POST', data: $form.serialize(), headers: { Accept: 'application/json' } })
          .done(function (res) {
            showToast('Newsletter', res.message, 'success');
            form.reset();
          })
          .fail(function (x) {
            var r = x.responseJSON || {};
            showToast('Oops', r.errors ? Object.values(r.errors)[0][0] : 'Please try again.', 'error');
          })
          .always(function () { $btn.prop('disabled', false); });
      }, true);
    </script>
  @endpush
@endonce