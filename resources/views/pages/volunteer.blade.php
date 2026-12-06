@extends('layouts.app')

@section('title', 'Volunteer | The Companion Circle')

@section('content')
  <section class="page" id="page-volunteer" data-name="Become a volunteer"
    data-title="Become a Volunteer | Befriending in Coventry"
    data-desc="Volunteer as a companion for older people in Coventry. Flexible hours, full training, references and DBS checks. Apply online."
    data-path="volunteer/">
    <div class="wrap section">
      <p class="eyebrow">Become a volunteer</p>
      <h1>Become a companion in Coventry</h1>
      <p class="lead">Give an hour a week and you could change how someone's whole week feels. In return, you get training, support and a genuine reason to feel good about Tuesday afternoons.</p>

      <div class="split" style="margin-top:48px">
        <div>
          <h2>What volunteers do</h2>
          <ul>
            <li>Visit someone at home for a chat and a shared activity</li>
            <li>Make a regular telephone call to someone who is housebound</li>
            <li>Accompany someone on a short walk, to the shops or to an appointment</li>
            <li>Help at a coffee morning or social group</li>
            <li>Share a skill — knitting, cards, gardening, music, local history</li>
          </ul>

          <h2 style="margin-top:1.6em">What we ask of you</h2>
          <ul>
            <li>Reliability — turning up when you said you would matters enormously</li>
            <li>A warm, respectful manner and good listening skills</li>
            <li>Two references</li>
            <li>An appropriate DBS check</li>
            <li>Completion of our safeguarding and boundaries training</li>
            <li>Agreement to follow our policies on confidentiality and boundaries</li>
          </ul>
          <p>You do not need previous care experience, and you do not need any qualifications. You will not be providing personal care or medical support.</p>
        </div>
        <figure class="ph">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9.5" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9"/>
          </svg>
          <figcaption>
            <strong>Photograph placeholder</strong>
            Authentic image needed: a volunteer and an older person chatting while walking together.
          </figcaption>
        </figure>
      </div>

      <hr class="divider">

      <h2>Volunteer interest form</h2>
      <p class="lead" style="margin-bottom:30px">Tell us a little about yourself. We will get back to you within a few working days to arrange an informal chat.</p>

      <div class="form-wrap">
        <div class="form-success" id="vol-success" hidden tabindex="-1" role="status">
          <h3>Thank you — we have your details</h3>
          <p>One of our coordinators will be in touch within a few working days to arrange an informal chat. There is no obligation at this stage.</p>
          <p class="hint">(Demo note: connect this form to your secure backend, CRM or form service to receive real submissions.)</p>
          <a class="btn btn-outline" href="{{ route('home') }}">Back to the homepage</a>
        </div>

        <form class="form-grid" data-form novalidate>
          <p class="form-status full" role="alert" hidden></p>

          <div class="field full">
            <label for="v-name">Full name <span class="req">(required)</span></label>
            <input id="v-name" name="name" type="text" autocomplete="name" required aria-describedby="v-name-err">
            <p class="error" id="v-name-err" hidden>Please enter your full name.</p>
          </div>

          <div class="field">
            <label for="v-email">Email address <span class="req">(required)</span></label>
            <input id="v-email" name="email" type="email" autocomplete="email" required aria-describedby="v-email-err">
            <p class="error" id="v-email-err" hidden>Please enter a valid email address.</p>
          </div>

          <div class="field">
            <label for="v-phone">Telephone number <span class="req">(required)</span></label>
            <input id="v-phone" name="phone" type="tel" autocomplete="tel" required aria-describedby="v-phone-err">
            <p class="error" id="v-phone-err" hidden>Please enter a phone number we can reach you on.</p>
          </div>

          <div class="field">
            <label for="v-location">General location <span class="req">(required)</span></label>
            <input id="v-location" name="location" type="text" placeholder="e.g. Earlsdon, CV5" autocomplete="address-level2" required aria-describedby="v-location-err">
            <p class="error" id="v-location-err" hidden>Please tell us the area you live in.</p>
          </div>

          <div class="field">
            <label for="v-availability">Availability</label>
            <input id="v-availability" name="availability" type="text" placeholder="e.g. weekday mornings, 1–2 hours">
          </div>

          <div class="field full">
            <label for="v-interests">Interests and hobbies</label>
            <textarea id="v-interests" name="interests" placeholder="What do you enjoy? Cards, gardening, music, cooking, local history, walking…"></textarea>
          </div>

          <div class="field full">
            <label for="v-experience">Relevant experience (optional)</label>
            <textarea id="v-experience" name="experience" placeholder="Any volunteering, community or befriending experience — it is fine if you have none."></textarea>
          </div>

          <div class="field full">
            <label for="v-role">Preferred volunteering role</label>
            <select id="v-role" name="role">
              <option value="">Please choose (optional)</option>
              <option>Home visiting companion</option>
              <option>Telephone companion</option>
              <option>Accompanied outings</option>
              <option>Help at social activities</option>
              <option>Flexible / happy to help wherever needed</option>
            </select>
          </div>

          <div class="checkbox-field full">
            <input id="v-consent" name="consent" type="checkbox" required aria-describedby="v-consent-err">
            <label for="v-consent">I understand that an application, references, identity checks, appropriate DBS checks and safeguarding training may be required before any volunteering placement. I have read the <a href="{{ route('privacy') }}">privacy policy</a>.</label>
          </div>
          <p class="error full" id="v-consent-err" hidden>Please confirm that you understand the checks and training required.</p>

          <div class="hp" aria-hidden="true">
            <label for="v-website">Leave this field empty</label>
            <input id="v-website" name="website" type="text" tabindex="-1" autocomplete="off">
          </div>

          <div class="full">
            <button class="btn btn-primary" type="submit">Send my volunteer application</button>
          </div>
        </form>
      </div>
    </div>
  </section>
@endsection