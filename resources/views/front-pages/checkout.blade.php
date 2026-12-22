@extends('layouts.app')
@section('title', 'Checkout | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/checkout/checkout.css') }}">
@endpush


@section('content')


      <section class="checkout-secA">
        <div class="container">
          <!-- TOP : STEPPER -->
          <div class="co-top">
            <ol class="co-steps" aria-label="Checkout progress">
              <li class="step is-done">
                <a href="cart.html" class="step-link">
                  <span class="step-icon"
                    ><i class="fa-solid fa-check" aria-hidden="true"></i
                  ></span>
                  <span class="step-label">Bag</span>
                </a>
              </li>
              <li class="step is-active" aria-current="step">
                <span class="step-icon"
                  ><i class="fa-solid fa-location-dot" aria-hidden="true"></i
                ></span>
                <span class="step-label">Address</span>
              </li>
              <li class="step">
                <span class="step-icon"
                  ><i class="fa-solid fa-credit-card" aria-hidden="true"></i
                ></span>
                <span class="step-label">Payment</span>
              </li>
            </ol>
            <span class="secure-tag">
              <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
              Secure Payments
            </span>
          </div>

          <!-- HEAD -->
          <div class="co-head">
            <a href="cart.html" class="back-link">
              <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i>
              Back to bag
            </a>
            <div class="heading">
              <span>Almost There</span>
              <h3>Delivery <span>Details</span></h3>
              <p>
                Tell us where to send your bulk order. A GST invoice comes with
                every order.
              </p>
            </div>
          </div>

          <form
            class="co-layout form"
            action="/checkout/payment"
            method="post"
            novalidate
          >
            <div class="co-main">
              <!-- 1. BUSINESS DETAILS -->
              <section class="co-block">
                <div class="co-row">
                  <h4 class="co-title">
                    <span class="num">1</span> Your details
                  </h4>
                  <p class="co-aside">
                    Already a member?
                    <a href="/login?next=/checkout">Sign in</a>
                  </p>
                </div>

                <div class="fields">
                  <div class="form-group s-6">
                    <input
                      type="text"
                      id="cBusiness"
                      name="business"
                      placeholder=" "
                      autocomplete="organization"
                    />
                    <label for="cBusiness">Shop / Business name</label>
                  </div>
                  <div class="form-group s-6">
                    <input
                      type="text"
                      id="cName"
                      name="name"
                      placeholder=" "
                      autocomplete="name"
                    />
                    <label for="cName">Contact person</label>
                  </div>
                  <div class="form-group s-6">
                    <input
                      type="email"
                      id="cEmail"
                      name="email"
                      placeholder=" "
                      autocomplete="email"
                    />
                    <label for="cEmail">Email address</label>
                  </div>
                  <div class="form-group has-prefix s-6">
                    <span class="prefix">+91</span>
                    <input
                      type="tel"
                      id="cPhone"
                      name="phone"
                      placeholder=" "
                      inputmode="numeric"
                      maxlength="10"
                      autocomplete="tel-national"
                    />
                    <label for="cPhone">Mobile number</label>
                  </div>
                </div>

                <label class="check">
                  <input type="checkbox" name="gst_invoice" checked />
                  <span>I need a GST invoice for this order</span>
                </label>

                <div class="fields gst-fields">
                  <div class="form-group s-6">
                    <input
                      type="text"
                      id="cGst"
                      name="gstin"
                      placeholder=" "
                      maxlength="15"
                    />
                    <label for="cGst">GSTIN</label>
                  </div>
                </div>

                <label class="check">
                  <input type="checkbox" name="updates" checked />
                  <span>Send my order updates on WhatsApp and email</span>
                </label>
              </section>

              <!-- 2. ADDRESS -->
              <section class="co-block">
                <div class="co-row">
                  <h4 class="co-title">
                    <span class="num">2</span> Where should we send it?
                  </h4>
                  <p class="co-aside">2 saved addresses</p>
                </div>

                <div
                  class="addr-list"
                  role="radiogroup"
                  aria-label="Choose a delivery address"
                >
                  <!-- Address 1 -->
                  <div class="addr-card">
                    <input
                      type="radio"
                      name="address"
                      id="addr1"
                      class="addr-radio"
                      value="1"
                      checked
                    />
                    <label for="addr1" class="addr-body">
                      <span class="addr-ico" aria-hidden="true"
                        ><i class="fa-solid fa-store"></i
                      ></span>
                      <span class="addr-info">
                        <span class="addr-top">
                          <strong>Ananya Kapoor</strong>
                          <span class="tag">Shop</span>
                          <span class="tag tag-default">Default</span>
                        </span>
                        <span class="addr-line"
                          >Kapoor Mobile Hub, Shop 12, Sadar Bazar Market</span
                        >
                        <span class="addr-line"
                          >Gurugram, Haryana - 122001</span
                        >
                        <span class="addr-phone"
                          ><i class="fa-solid fa-phone" aria-hidden="true"></i>
                          +91 98111 22334</span
                        >
                      </span>
                      <span class="radio-dot" aria-hidden="true"></span>
                    </label>

                    <input type="checkbox" id="edit1" class="edit-toggle" />
                    <label for="edit1" class="addr-edit"
                      ><i class="fa-solid fa-pen" aria-hidden="true"></i> Edit
                      address</label
                    >

                    <div class="addr-form">
                      <h4>Edit address</h4>
                      <div class="fields">
                        <div class="form-group s-6">
                          <input
                            type="text"
                            id="a1Name"
                            name="a1_name"
                            value="Ananya Kapoor"
                            placeholder=" "
                            autocomplete="name"
                          />
                          <label for="a1Name">Full name</label>
                        </div>
                        <div class="form-group has-prefix s-6">
                          <span class="prefix">+91</span>
                          <input
                            type="tel"
                            id="a1Phone"
                            name="a1_phone"
                            value="9811122334"
                            placeholder=" "
                            inputmode="numeric"
                            maxlength="10"
                            autocomplete="tel-national"
                          />
                          <label for="a1Phone">Phone number</label>
                        </div>
                        <div class="form-group s-4">
                          <input
                            type="text"
                            id="a1Pin"
                            name="a1_pin"
                            value="122001"
                            placeholder=" "
                            inputmode="numeric"
                            maxlength="6"
                            autocomplete="postal-code"
                          />
                          <label for="a1Pin">PIN code</label>
                        </div>
                        <div class="form-group s-4">
                          <input
                            type="text"
                            id="a1City"
                            name="a1_city"
                            value="Gurugram"
                            placeholder=" "
                            autocomplete="address-level2"
                          />
                          <label for="a1City">City</label>
                        </div>
                        <div class="form-group s-4">
                          <input
                            type="text"
                            id="a1State"
                            name="a1_state"
                            value="Haryana"
                            placeholder=" "
                            list="stateList"
                            autocomplete="address-level1"
                          />
                          <label for="a1State">State</label>
                        </div>
                        <div class="form-group s-5">
                          <input
                            type="text"
                            id="a1House"
                            name="a1_house"
                            value="Shop 12"
                            placeholder=" "
                            autocomplete="address-line1"
                          />
                          <label for="a1House">Shop / Building no.</label>
                        </div>
                        <div class="form-group s-7">
                          <input
                            type="text"
                            id="a1Street"
                            name="a1_street"
                            value="Kapoor Mobile Hub, Sadar Bazar Market"
                            placeholder=" "
                            autocomplete="address-line2"
                          />
                          <label for="a1Street">Street / Area / Locality</label>
                        </div>
                        <div class="form-group s-12">
                          <input
                            type="text"
                            id="a1Landmark"
                            name="a1_landmark"
                            placeholder=" "
                          />
                          <label for="a1Landmark">Landmark (optional)</label>
                        </div>
                      </div>

                      <fieldset class="type-group">
                        <legend>Address type</legend>
                        <div class="type-options">
                          <label class="type-chip"
                            ><input
                              type="radio"
                              name="a1_type"
                              value="shop"
                              checked
                            /><span
                              ><i
                                class="fa-solid fa-store"
                                aria-hidden="true"
                              ></i>
                              Shop</span
                            ></label
                          >
                          <label class="type-chip"
                            ><input
                              type="radio"
                              name="a1_type"
                              value="warehouse"
                            /><span
                              ><i
                                class="fa-solid fa-warehouse"
                                aria-hidden="true"
                              ></i>
                              Warehouse</span
                            ></label
                          >
                          <label class="type-chip"
                            ><input
                              type="radio"
                              name="a1_type"
                              value="other"
                            /><span
                              ><i
                                class="fa-solid fa-location-dot"
                                aria-hidden="true"
                              ></i>
                              Other</span
                            ></label
                          >
                        </div>
                      </fieldset>

                      <label class="check">
                        <input type="checkbox" name="a1_default" checked />
                        <span>Keep this as my default address</span>
                      </label>

                      <div class="form-actions">
                        <button
                          type="submit"
                          class="btn btn-black"
                          formaction="/checkout/address/save"
                        >
                          Save address
                        </button>
                        <label for="edit1" class="btn btn-outline-black"
                          >Cancel</label
                        >
                      </div>
                    </div>
                  </div>

                  <!-- Address 2 -->
                  <div class="addr-card">
                    <input
                      type="radio"
                      name="address"
                      id="addr2"
                      class="addr-radio"
                      value="2"
                    />
                    <label for="addr2" class="addr-body">
                      <span class="addr-ico" aria-hidden="true"
                        ><i class="fa-solid fa-warehouse"></i
                      ></span>
                      <span class="addr-info">
                        <span class="addr-top">
                          <strong>Ananya Kapoor</strong>
                          <span class="tag">Warehouse</span>
                        </span>
                        <span class="addr-line"
                          >Unit 8, Industrial Area Phase 2, Near Toll
                          Plaza</span
                        >
                        <span class="addr-line"
                          >Noida, Uttar Pradesh - 201301</span
                        >
                        <span class="addr-phone"
                          ><i class="fa-solid fa-phone" aria-hidden="true"></i>
                          +91 98111 22334</span
                        >
                      </span>
                      <span class="radio-dot" aria-hidden="true"></span>
                    </label>

                    <input type="checkbox" id="edit2" class="edit-toggle" />
                    <label for="edit2" class="addr-edit"
                      ><i class="fa-solid fa-pen" aria-hidden="true"></i> Edit
                      address</label
                    >

                    <div class="addr-form">
                      <h4>Edit address</h4>
                      <div class="fields">
                        <div class="form-group s-6">
                          <input
                            type="text"
                            id="a2Name"
                            name="a2_name"
                            value="Ananya Kapoor"
                            placeholder=" "
                            autocomplete="name"
                          />
                          <label for="a2Name">Full name</label>
                        </div>
                        <div class="form-group has-prefix s-6">
                          <span class="prefix">+91</span>
                          <input
                            type="tel"
                            id="a2Phone"
                            name="a2_phone"
                            value="9811122334"
                            placeholder=" "
                            inputmode="numeric"
                            maxlength="10"
                            autocomplete="tel-national"
                          />
                          <label for="a2Phone">Phone number</label>
                        </div>
                        <div class="form-group s-4">
                          <input
                            type="text"
                            id="a2Pin"
                            name="a2_pin"
                            value="201301"
                            placeholder=" "
                            inputmode="numeric"
                            maxlength="6"
                            autocomplete="postal-code"
                          />
                          <label for="a2Pin">PIN code</label>
                        </div>
                        <div class="form-group s-4">
                          <input
                            type="text"
                            id="a2City"
                            name="a2_city"
                            value="Noida"
                            placeholder=" "
                            autocomplete="address-level2"
                          />
                          <label for="a2City">City</label>
                        </div>
                        <div class="form-group s-4">
                          <input
                            type="text"
                            id="a2State"
                            name="a2_state"
                            value="Uttar Pradesh"
                            placeholder=" "
                            list="stateList"
                            autocomplete="address-level1"
                          />
                          <label for="a2State">State</label>
                        </div>
                        <div class="form-group s-5">
                          <input
                            type="text"
                            id="a2House"
                            name="a2_house"
                            value="Unit 8"
                            placeholder=" "
                            autocomplete="address-line1"
                          />
                          <label for="a2House">Shop / Building no.</label>
                        </div>
                        <div class="form-group s-7">
                          <input
                            type="text"
                            id="a2Street"
                            name="a2_street"
                            value="Industrial Area Phase 2"
                            placeholder=" "
                            autocomplete="address-line2"
                          />
                          <label for="a2Street">Street / Area / Locality</label>
                        </div>
                        <div class="form-group s-12">
                          <input
                            type="text"
                            id="a2Landmark"
                            name="a2_landmark"
                            value="Near Toll Plaza"
                            placeholder=" "
                          />
                          <label for="a2Landmark">Landmark (optional)</label>
                        </div>
                      </div>

                      <fieldset class="type-group">
                        <legend>Address type</legend>
                        <div class="type-options">
                          <label class="type-chip"
                            ><input
                              type="radio"
                              name="a2_type"
                              value="shop"
                            /><span
                              ><i
                                class="fa-solid fa-store"
                                aria-hidden="true"
                              ></i>
                              Shop</span
                            ></label
                          >
                          <label class="type-chip"
                            ><input
                              type="radio"
                              name="a2_type"
                              value="warehouse"
                              checked
                            /><span
                              ><i
                                class="fa-solid fa-warehouse"
                                aria-hidden="true"
                              ></i>
                              Warehouse</span
                            ></label
                          >
                          <label class="type-chip"
                            ><input
                              type="radio"
                              name="a2_type"
                              value="other"
                            /><span
                              ><i
                                class="fa-solid fa-location-dot"
                                aria-hidden="true"
                              ></i>
                              Other</span
                            ></label
                          >
                        </div>
                      </fieldset>

                      <label class="check">
                        <input type="checkbox" name="a2_default" />
                        <span>Keep this as my default address</span>
                      </label>

                      <div class="form-actions">
                        <button
                          type="submit"
                          class="btn btn-black"
                          formaction="/checkout/address/save"
                        >
                          Save address
                        </button>
                        <label for="edit2" class="btn btn-outline-black"
                          >Cancel</label
                        >
                      </div>
                    </div>
                  </div>

                  <!-- Add new -->
                  <div class="addr-card addr-new">
                    <input
                      type="radio"
                      name="address"
                      id="addrNew"
                      class="addr-radio"
                      value="new"
                    />
                    <label for="addrNew" class="addr-body">
                      <span class="addr-ico" aria-hidden="true"
                        ><i class="fa-solid fa-plus"></i
                      ></span>
                      <span class="addr-info">
                        <span class="addr-top"
                          ><strong>Deliver to a new address</strong></span
                        >
                        <span class="addr-line"
                          >Add a different shop, warehouse or contact for this
                          order.</span
                        >
                      </span>
                      <span class="radio-dot" aria-hidden="true"></span>
                    </label>

                    <div class="addr-form">
                      <div class="fields">
                        <div class="form-group s-6">
                          <input
                            type="text"
                            id="nName"
                            name="new_name"
                            placeholder=" "
                            autocomplete="name"
                          />
                          <label for="nName">Full name</label>
                        </div>
                        <div class="form-group has-prefix s-6">
                          <span class="prefix">+91</span>
                          <input
                            type="tel"
                            id="nPhone"
                            name="new_phone"
                            placeholder=" "
                            inputmode="numeric"
                            maxlength="10"
                            autocomplete="tel-national"
                          />
                          <label for="nPhone">Phone number</label>
                        </div>
                        <div class="form-group s-4">
                          <input
                            type="text"
                            id="nPin"
                            name="new_pin"
                            placeholder=" "
                            inputmode="numeric"
                            maxlength="6"
                            autocomplete="postal-code"
                          />
                          <label for="nPin">PIN code</label>
                        </div>
                        <div class="form-group s-4">
                          <input
                            type="text"
                            id="nCity"
                            name="new_city"
                            placeholder=" "
                            autocomplete="address-level2"
                          />
                          <label for="nCity">City</label>
                        </div>
                        <div class="form-group s-4">
                          <input
                            type="text"
                            id="nState"
                            name="new_state"
                            placeholder=" "
                            list="stateList"
                            autocomplete="address-level1"
                          />
                          <label for="nState">State</label>
                        </div>
                        <div class="form-group s-5">
                          <input
                            type="text"
                            id="nHouse"
                            name="new_house"
                            placeholder=" "
                            autocomplete="address-line1"
                          />
                          <label for="nHouse">Shop / Building no.</label>
                        </div>
                        <div class="form-group s-7">
                          <input
                            type="text"
                            id="nStreet"
                            name="new_street"
                            placeholder=" "
                            autocomplete="address-line2"
                          />
                          <label for="nStreet">Street / Area / Locality</label>
                        </div>
                        <div class="form-group s-12">
                          <input
                            type="text"
                            id="nLandmark"
                            name="new_landmark"
                            placeholder=" "
                          />
                          <label for="nLandmark">Landmark (optional)</label>
                        </div>
                      </div>

                      <fieldset class="type-group">
                        <legend>Address type</legend>
                        <div class="type-options">
                          <label class="type-chip"
                            ><input
                              type="radio"
                              name="new_type"
                              value="shop"
                              checked
                            /><span
                              ><i
                                class="fa-solid fa-store"
                                aria-hidden="true"
                              ></i>
                              Shop</span
                            ></label
                          >
                          <label class="type-chip"
                            ><input
                              type="radio"
                              name="new_type"
                              value="warehouse"
                            /><span
                              ><i
                                class="fa-solid fa-warehouse"
                                aria-hidden="true"
                              ></i>
                              Warehouse</span
                            ></label
                          >
                          <label class="type-chip"
                            ><input
                              type="radio"
                              name="new_type"
                              value="other"
                            /><span
                              ><i
                                class="fa-solid fa-location-dot"
                                aria-hidden="true"
                              ></i>
                              Other</span
                            ></label
                          >
                        </div>
                      </fieldset>

                      <label class="check">
                        <input type="checkbox" name="new_default" />
                        <span>Save this address for next time</span>
                      </label>

                      <div class="form-actions">
                        <button
                          type="submit"
                          class="btn btn-black"
                          formaction="/checkout/address/save"
                        >
                          Save &amp; deliver here
                        </button>
                        <label for="addr1" class="btn btn-outline-black"
                          >Cancel</label
                        >
                      </div>
                    </div>
                  </div>
                </div>
              </section>

              <!-- 3. DELIVERY METHOD -->
              <!-- Delivery timelines and priority charges: confirm with client before publishing -->
              <section class="co-block">
                <div class="co-row">
                  <h4 class="co-title">
                    <span class="num">3</span> How should we ship it?
                  </h4>
                  <p class="co-aside">
                    Timeline is confirmed after your pincode check
                  </p>
                </div>

                <div
                  class="method-list"
                  role="radiogroup"
                  aria-label="Choose a delivery method"
                >
                  <label class="method">
                    <input
                      type="radio"
                      name="delivery"
                      value="standard"
                      checked
                    />
                    <span class="method-body">
                      <span class="method-ico" aria-hidden="true"
                        ><i class="fa-solid fa-truck-fast"></i
                      ></span>
                      <span class="method-text">
                        <strong>Standard Delivery</strong>
                        <small>Packed in cartons · Tracked</small>
                        <span class="method-price is-free">Free</span>
                      </span>
                      <span class="radio-dot" aria-hidden="true"></span>
                    </span>
                  </label>

                  <label class="method">
                    <input type="radio" name="delivery" value="priority" />
                    <span class="method-body">
                      <span class="method-ico" aria-hidden="true"
                        ><i class="fa-solid fa-bolt"></i
                      ></span>
                      <span class="method-text">
                        <strong>Priority Dispatch</strong>
                        <small>Faster dispatch · Tracked</small>
                        <span class="method-price"
                          >Charges shown at payment</span
                        >
                      </span>
                      <span class="radio-dot" aria-hidden="true"></span>
                    </span>
                  </label>
                </div>

                <ul class="co-trust">
                  <li>
                    <i class="fa-solid fa-file-invoice" aria-hidden="true"></i>
                    GST invoice with every order
                  </li>
                  <li>
                    <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                    Retail-ready cartons
                  </li>
                  <li>
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    Shipped across India
                  </li>
                </ul>
              </section>
            </div>

            <!-- SUMMARY -->
            <aside class="co-summary" aria-label="Order summary">
              <div class="sum-head">
                <h4>Order Summary</h4>
                <a href="cart.html">Edit bag</a>
              </div>

              <div class="box price-box">
                <div class="box-head">
                  <h5>In your bag <span>(3 items · 80 units)</span></h5>
                </div>

                <ul class="mini-list">
                  <li>
                    <span class="mini-img">
                      <img
                        src="{{ asset('assets/images/home/cat1.jpg') }}"
                        alt=""
                        width="56"
                        height="56"
                        loading="lazy"
                      />
                      <b>50</b>
                    </span>
                    <span class="mini-text">
                      <strong>Goolie 20W Fast Charger with Type-C Port</strong>
                      <small>White · Charger Only · ₹329 / unit</small>
                    </span>
                    <span class="mini-price">₹16,450</span>
                  </li>
                  <li>
                    <span class="mini-img">
                      <img
                        src="{{ asset('assets/images/home/cat4.jpg') }}"
                        alt=""
                        width="56"
                        height="56"
                        loading="lazy"
                      />
                      <b>20</b>
                    </span>
                    <span class="mini-text">
                      <strong
                        >Goolie USB-C Braided Fast Charging Cable, 1 m</strong
                      >
                      <small>USB-C · ₹249 / unit</small>
                    </span>
                    <span class="mini-price">₹4,980</span>
                  </li>
                  <li>
                    <span class="mini-img">
                      <img
                        src="{{ asset('assets/images/home/cat2.jpg') }}"
                        alt=""
                        width="56"
                        height="56"
                        loading="lazy"
                      />
                      <b>10</b>
                    </span>
                    <span class="mini-text">
                      <strong
                        >Goolie 10000mAh Slim Power Bank with Dual
                        Output</strong
                      >
                      <small>10000mAh · ₹1,299 / unit</small>
                    </span>
                    <span class="mini-price">₹12,990</span>
                  </li>
                </ul>

                <div class="coupon-applied">
                  <span class="applied-icon"
                    ><i class="fa-solid fa-check" aria-hidden="true"></i
                  ></span>
                  <div class="applied-text">
                    <strong>GOOLIE10 applied</strong>
                    <span>You saved ₹3,442 with this coupon</span>
                  </div>
                </div>

                <dl class="rows">
                  <div class="row">
                    <dt>Total MRP</dt>
                    <dd>₹69,920</dd>
                  </div>
                  <div class="row is-green">
                    <dt>Wholesale Discount</dt>
                    <dd>−₹35,500</dd>
                  </div>
                  <div class="row is-green">
                    <dt>Coupon (GOOLIE10)</dt>
                    <dd>−₹3,442</dd>
                  </div>
                  <div class="row">
                    <dt>Shipping Fee</dt>
                    <dd class="is-green"><del>₹149</del> Free</dd>
                  </div>
                  <div class="row row-total">
                    <dt>
                      Total Amount<small
                        >80 units · GST invoice on every order</small
                      >
                    </dt>
                    <dd>₹30,978</dd>
                  </div>
                </dl>

                <p class="save-chip">
                  <i class="fa-solid fa-piggy-bank" aria-hidden="true"></i> You
                  are saving ₹38,942 on this order
                </p>

                <a href="payment.html" class="btn btn-black place-btn">
                  Continue to Payment
                  <i
                    class="fa-solid fa-arrow-right-long"
                    aria-hidden="true"
                  ></i>
                </a>
                <p class="terms-note">
                  By continuing, you agree to our
                  <a href="javascript:void(0)">Terms</a> and
                  <a href="javascript:void(0)">Privacy Policy</a>.
                </p>

                <ul class="pay-methods" aria-label="Accepted payment methods">
                  <li title="Visa">
                    <i class="fa-brands fa-cc-visa" aria-hidden="true"></i>
                  </li>
                  <li title="Mastercard">
                    <i
                      class="fa-brands fa-cc-mastercard"
                      aria-hidden="true"
                    ></i>
                  </li>
                  <li title="UPI">
                    <i
                      class="fa-solid fa-mobile-screen-button"
                      aria-hidden="true"
                    ></i>
                  </li>
                  <li title="Net Banking">
                    <i
                      class="fa-solid fa-building-columns"
                      aria-hidden="true"
                    ></i>
                  </li>
                </ul>
              </div>

              <a href="javascript:void(0)" class="co-help">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                <span>Need a bigger quantity? <b>Talk to our team</b></span>
                <i
                  class="fa-solid fa-arrow-right-long go"
                  aria-hidden="true"
                ></i>
              </a>
            </aside>

            <datalist id="stateList">
              <option value="Andhra Pradesh"></option>
              <option value="Delhi"></option>
              <option value="Gujarat"></option>
              <option value="Haryana"></option>
              <option value="Karnataka"></option>
              <option value="Kerala"></option>
              <option value="Maharashtra"></option>
              <option value="Punjab"></option>
              <option value="Rajasthan"></option>
              <option value="Tamil Nadu"></option>
              <option value="Telangana"></option>
              <option value="Uttar Pradesh"></option>
              <option value="West Bengal"></option>
            </datalist>
          </form>

          <!-- MOBILE BAR -->
          <div class="co-bar">
            <div class="bar-total">
              <span>Total</span>
              <strong>₹30,978</strong>
            </div>
            <a href="payment.html" class="btn btn-black">
              Continue to Payment
              <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </section>
  

@endsection

@push('scripts')
 <script>
      $(window).on("load", function () {
        setInterval(function () {
          $("header").addClass("header-fixed");
        }, 100);
      });
    </script>
@endpush