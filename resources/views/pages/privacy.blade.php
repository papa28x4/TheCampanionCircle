@extends('layouts.app')

@section('title', 'Privacy | The Companion Circle')

@section('content')
  <section class="page" id="page-privacy" data-name="Privacy policy"
    data-title="Privacy Policy | The Companion Circle Coventry"
    data-desc="How The Companion Circle collects, uses and protects personal information, and your rights under UK data protection law."
    data-path="privacy/">
    <div class="wrap section prose">
      <p class="eyebrow">Legal</p>
      <h1>Privacy policy</h1>
      <div class="notice"><p><strong>Template notice:</strong> this policy is a starting point. It should be reviewed and adapted by a qualified data protection adviser before publication, and must reflect the organisation's actual processing activities.</p></div>
      <p>This policy explains what personal information The Companion Circle collects, why we collect it, how we look after it and what rights you have. We are the data controller for the information described here.</p>

      <h2>What we collect</h2>
      <ul>
        <li><strong>Enquiry information:</strong> name, telephone number, email address, whether the enquiry is for you or a relative, general area or postcode, preferred companionship type and contact method, preferred days and times, and any optional notes you choose to provide.</li>
        <li><strong>Volunteer information:</strong> name, email, telephone, location, availability, interests, relevant experience and preferred role.</li>
        <li><strong>Service records:</strong> where companionship goes ahead, we keep limited records of arrangements, contact and any concerns raised.</li>
        <li><strong>Technical information:</strong> basic, aggregated information about how the website is used, if analytics are enabled (see our <a href="{{ route('cookies') }}">cookie policy</a>).</li>
      </ul>

      <h2>What we do not collect through the website</h2>
      <p>We do not ask for detailed medical information, health records, financial details or other sensitive personal data through the general enquiry or volunteer forms. If we need to discuss something sensitive, we will do it privately and only where there is a clear reason.</p>

      <h2>Why we use your information</h2>
      <ul>
        <li>To respond to your enquiry and arrange companionship</li>
        <li>To assess volunteer applications and carry out checks</li>
        <li>To keep people safe, including safeguarding and welfare concerns</li>
        <li>To meet our legal and regulatory obligations</li>
        <li>To improve our services, using aggregated information where possible</li>
      </ul>

      <h2>Our lawful bases</h2>
      <p>Depending on the activity, we rely on <strong>consent</strong> (for example, to contact you about an enquiry), <strong>legitimate interests</strong> (running and improving our service safely), <strong>contract</strong> (where we have agreed to provide companionship) and <strong>legal obligation</strong> (for example, safeguarding or accounting records).</p>

      <h2>How long we keep it</h2>
      <p>We keep enquiry information only as long as needed to deal with the enquiry and any resulting arrangement. Volunteer records are kept for the duration of volunteering plus a reasonable period afterwards. Safeguarding records may be kept longer where necessary. We review retention regularly.</p>

      <h2>Who we share it with</h2>
      <p>We do not sell personal information. We may share limited information with:</p>
      <ul>
        <li>Companions or volunteers, only as needed for an arrangement</li>
        <li>Trusted service providers who support our systems, under contract</li>
        <li>Statutory agencies, where there is a safeguarding or legal duty to do so</li>
      </ul>

      <h2>Your rights</h2>
      <p>You have the right to access your personal information, ask for it to be corrected, ask for it to be deleted, restrict or object to certain processing, and receive a portable copy of information you provided. Where processing is based on consent, you can withdraw it at any time.</p>
      <p>To exercise any of these rights, contact us at <a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a>. If you are unhappy with our response, you can complain to the Information Commissioner's Office (ICO) at <a href="https://ico.org.uk" rel="noopener">ico.org.uk</a>.</p>

      <h2>Security</h2>
      <p>We use appropriate technical and organisational measures to protect personal information, including restricted access, secure storage and staff training. No system is completely secure, but we take our responsibilities seriously.</p>

      <h2>Contact</h2>
      <p>For any privacy question, please contact us at <a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a> or call <a href="tel:+442476000000">024 7600 0000</a>.</p>
    </div>
  </section>
@endsection