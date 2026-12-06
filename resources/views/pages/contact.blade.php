@extends('layouts.app')

@section('title', 'Contact | The Companion Circle')

@push('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
   <section class="page" id="page-contact" data-name="Contact us"
  data-title="Contact Us | Request Companionship in Coventry"
  data-desc="Request companionship for yourself or a relative in Coventry. Call 024 7600 0000, chat on WhatsApp, or use our short, accessible enquiry form."
  data-path="contact/">
      <div class="wrap section">
        <p class="eyebrow">Contact us</p>
        <h1>Request companionship</h1>
        <p class="lead">Tell us a little about what you are looking for and we will get back to you within a few working days. There is no obligation and no charge for the first conversation.</p>

        <div class="split" style="margin-top:44px;align-items:start">
          <div>
            <h2>Speak to a person</h2>
            <p>Some things are easier to say out loud. If you would rather talk than type, please call us or send a WhatsApp message.</p>
            <p style="font-size:1.35rem;font-weight:700;margin-bottom:.3em">
              <a href="tel:+442476000000">024 7600 0000</a>
            </p>
            <p class="hint">Monday to Friday, 9am–5pm. If we miss you, we will call back.</p>

            <div class="btn-row" style="margin:18px 0 24px">
              <a class="btn btn-whatsapp"
                href="https://wa.me/447487300764?text=Hello%20The%20Companion%20Circle%2C%20I%20would%20like%20to%20enquire%20about%20companionship."
                target="_blank" rel="noopener noreferrer"
                aria-label="Chat with us on WhatsApp (opens in a new tab)">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 18.13h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.36c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.83 2.42a8.19 8.19 0 0 1 2.42 5.83c0 4.54-3.7 8.24-8.25 8.24zm4.52-6.17c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.17-.47-.29z"/>
                </svg>
                Chat on WhatsApp
              </a>
            </div>
            <p class="hint"><strong>WhatsApp is not for emergencies.</strong> If someone is in immediate danger, call 999. For urgent mental health support, contact NHS 111. The Companion Circle is not an emergency service. WhatsApp messages are answered during office hours.</p>

            <p>Email: <a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a></p>
            <p>We are based in Coventry and visit across the city. Full postal address to be confirmed.</p>

            <div class="notice" style="margin-top:24px">
              <p><strong>If someone is in immediate danger, call 999.</strong> For urgent mental health support, contact NHS 111. The Companion Circle is not an emergency service.</p>
            </div>

            <!-- ============================================================
                INTERACTIVE MAP — FIND US IN COVENTRY
                Placed below the contact details and above the enquiry form.
                No invented office address is displayed.
                ============================================================ -->
            <section class="map-block" aria-labelledby="map-heading">
              <h2 id="map-heading">Find Us in Coventry</h2>
              <p>The Companion Circle supports older people and their families across Coventry. Explore the map to see the area we serve.</p>

              <div class="map-shell">
                <div id="coventry-map"
                    class="coventry-map"
                    role="region"
                    aria-label="Interactive map centred on Coventry city centre, showing the area served by The Companion Circle">
                  <p class="map-fallback">
                    The interactive map needs JavaScript. You can still
                    <a href="https://www.openstreetmap.org/?mlat=52.4081&amp;mlon=-1.5106#map=12/52.4081/-1.5106" target="_blank" rel="noopener noreferrer">view Coventry on OpenStreetMap</a>
                    or use the directions link below.
                  </p>
                </div>
              </div>

              <p class="map-caption">Supporting older people and families across Coventry.</p>
              <p class="map-hint">The shaded circle shows the approximate part of Coventry we serve. Use the <strong>+</strong> and <strong>−</strong> buttons to zoom and drag to move around; keyboard users can focus the map and use the arrow keys. Select the marker for details and directions.</p>

              <div class="btn-row">
                <a class="btn btn-outline"
                  href="https://www.google.com/maps/dir/?api=1&amp;destination=52.4081%2C-1.5106"
                  target="_blank" rel="noopener noreferrer">
                  Get directions on Google Maps
                  <span class="sr-only">(opens in a new tab)</span>
                </a>
              </div>

              <p class="map-hint">No public office address is shown because none has been confirmed. Companionship visits and meetings are arranged individually across the city — please contact us by phone, WhatsApp or email.</p>
            </section>

            <h2 style="margin-top:2em">Prefer to write?</h2>
            <p>Use the form and we will reply by your preferred method. You can ask a family member or friend to complete it with you.</p>
          </div>

          <div class="form-wrap">
            <div class="form-success" id="enq-success" hidden tabindex="-1" role="status">
              <h3>Thank you — your enquiry is with us</h3>
              <p>One of our coordinators will be in touch within a few working days using the contact method you chose.</p>
              <p>If you would like to speak to someone sooner, please call <a href="tel:+442476000000">024 7600 0000</a> or <a href="https://wa.me/442476000000?text=Hello%20The%20Companion%20Circle%2C%20I%20would%20like%20to%20enquire%20about%20companionship." target="_blank" rel="noopener noreferrer">message us on WhatsApp</a>.</p>
              <p class="hint">(Demo note: connect this form to your secure backend, CRM or form service. Do not store personal data in the browser.)</p>
            </div>

            <form class="form-grid" data-form novalidate>
              <p class="form-status full" role="alert" hidden></p>

              <div class="field full">
                <label for="e-name">Your name <span class="req">(required)</span></label>
                <input id="e-name" name="name" type="text" autocomplete="name" required aria-describedby="e-name-err">
                <p class="error" id="e-name-err" hidden>Please enter your name.</p>
              </div>

              <div class="field">
                <label for="e-phone">Contact telephone number <span class="req">(required)</span></label>
                <input id="e-phone" name="phone" type="tel" autocomplete="tel" required aria-describedby="e-phone-err">
                <p class="error" id="e-phone-err" hidden>Please enter a telephone number we can reach you on.</p>
              </div>

              <div class="field">
                <label for="e-email">Email address <span class="req">(optional)</span></label>
                <input id="e-email" name="email" type="email" autocomplete="email" aria-describedby="e-email-err">
                <p class="error" id="e-email-err" hidden>Please check the email address and try again.</p>
              </div>

              <fieldset class="full">
                <legend class="req" style="font-weight:700;color:var(--navy);margin-bottom:10px">Who is this enquiry for? <span class="req">(required)</span></legend>
                <div class="radio-group">
                  <label><input type="radio" name="subject" value="myself" required> For myself</label>
                  <label><input type="radio" name="subject" value="relative" required> For a relative or friend</label>
                </div>
              </fieldset>

              <div class="field">
                <label for="e-area">General area or postcode</label>
                <input id="e-area" name="area" type="text" placeholder="e.g. Earlsdon, CV5" autocomplete="address-level2">
              </div>

              <div class="field">
                <label for="e-type">Preferred companionship type</label>
                <select id="e-type" name="type">
                  <option value="">Please choose (optional)</option>
                  <option>One-to-one companionship</option>
                  <option>Friendly home visits</option>
                  <option>Telephone companionship</option>
                  <option>Social activities</option>
                  <option>Accompanied walks and outings</option>
                  <option>Shopping companionship</option>
                  <option>Appointment accompaniment</option>
                  <option>Hobbies, games and conversation</option>
                  <option>Not sure yet</option>
                </select>
              </div>

              <div class="field">
                <label for="e-method">Preferred contact method</label>
                <select id="e-method" name="method">
                  <option>Telephone</option>
                  <option>Email</option>
                  <option>WhatsApp</option>
                  <option>Either is fine</option>
                </select>
              </div>

              <div class="field">
                <label for="e-times">Preferred days and times</label>
                <input id="e-times" name="times" type="text" placeholder="e.g. Tuesday and Thursday mornings">
              </div>

              <div class="field full">
                <label for="e-notes">Anything else we should know? <span class="req">(optional)</span></label>
                <textarea id="e-notes" name="notes" placeholder="Interests, hobbies, what you are hoping for. Please do not include detailed medical information."></textarea>
              </div>

              <div class="checkbox-field full">
                <input id="e-consent" name="consent" type="checkbox" required aria-describedby="e-consent-err">
                <label for="e-consent">I agree that The Companion Circle may contact me about this enquiry, and I have read the <a href="{{ route('privacy') }}">privacy policy</a>. <span class="req">(required)</span></label>
              </div>
              <p class="error full" id="e-consent-err" hidden>Please confirm you are happy for us to contact you.</p>

              {{-- <div class="hp" aria-hidden="true">
                <label for="e-website">Leave this field empty</label>
                <input id="e-website" name="website" type="text" tabindex="-1" autocomplete="off">
              </div> --}}

              <div class="full">
                <button class="btn btn-primary" type="submit">Send my enquiry</button>
                <p class="hint" style="margin-top:12px">We only collect what we need to respond. Please do not send medical or sensitive information through this form.</p>
              </div>
            </form>
          </div>
        </div>
      </div>
   </section>
@endsection

@push('child-scripts')
    <script src="{{ asset('js/submitcontact.js') }}"></script>
@endpush
