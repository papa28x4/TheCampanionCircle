@extends('layouts.app')

@section('title', 'Community | The Companion Circle')

@section('content')
  <section class="page" id="page-coventry" data-name="Our community in Coventry"
    data-title="Our Community in Coventry | Areas We Serve"
    data-desc="Companionship across Coventry — City Centre, Earlsdon, Foleshill, Tile Hill, Cheylesmore, Walsgrave and Binley. Local, friendly support near you."
    data-path="coventry/">
    <div class="wrap section">
      <p class="eyebrow">Our community in Coventry</p>
      <h1>Companionship across Coventry</h1>
      <p class="lead">Coventry is a city of distinct neighbourhoods, each with its own high street, its own groups and its own rhythm. We work where our members live.</p>

      <p style="margin-top:26px">Below is an overview of the areas we cover. Each has its own page with genuinely local information — the sorts of places people meet, how to get around, and how companionship works in that part of the city.</p>

      <div class="auto-grid" style="margin-top:44px">
        <article class="area-card">
          <h2>Coventry City Centre</h2>
          <span class="postcode">CV1</span>
          <p>The city centre is well served by buses and has a compact, walkable core, which makes it a practical meeting point for people travelling in from different neighbourhoods. The covered market, the central library and the cathedral quarter are all familiar landmarks, and there are regular buses from most suburbs.</p>
          <p>Companionship in the centre often involves meeting for a coffee, a wander around the shops, or company at a museum or cathedral visit. For people living in flats or sheltered housing, home visits and telephone calls are popular too.</p>
          <p><strong>Good to know:</strong> pedestrianised areas can be busy on Saturdays. We usually suggest weekday mornings for people who prefer a calmer pace.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about companionship in CV1 <span aria-hidden="true">→</span></a>
        </article>

        <article class="area-card">
          <h2>Earlsdon</h2>
          <span class="postcode">CV5</span>
          <p>Earlsdon has a strong village feel, with a busy high street of independent shops, cafés and pubs. It is a popular area for older residents, and there is a good spread of community venues within walking distance of the main road.</p>
          <p>Many of our Earlsdon members enjoy a short walk to a café, a browse around the shops, or company at a local group. The area's flat, pavemented streets suit people using walking sticks or frames.</p>
          <p><strong>Good to know:</strong> parking near the high street can be tight, so companions often walk or use the bus rather than drive.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about companionship in CV5 <span aria-hidden="true">→</span></a>
        </article>

        <article class="area-card">
          <h2>Foleshill</h2>
          <span class="postcode">CV6</span>
          <p>Foleshill is one of the most diverse parts of Coventry, with a long high street, a wide range of shops and a strong sense of community. Many residents have deep roots in the area and value company that reflects their culture and language.</p>
          <p>We take matching seriously here: shared language, shared food, shared faith or shared history can make a real difference to how quickly a friendship settles. Companionship might mean a walk along the Foleshill Road, a visit to a local community centre, or a chat at home.</p>
          <p><strong>Good to know:</strong> tell us if a particular language or cultural understanding would help, and we will do our best to match accordingly.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about companionship in CV6 <span aria-hidden="true">→</span></a>
        </article>

        <article class="area-card">
          <h2>Tile Hill</h2>
          <span class="postcode">CV4</span>
          <p>Tile Hill is a well-established residential area with good bus links into the city and a range of local shops and community spaces. Many older residents have lived in the area for decades and have family nearby, but still spend much of the week alone.</p>
          <p>Home visits and telephone companionship are especially popular here, alongside accompanied trips to the shops or to a local group. The area's green spaces make short walks a good option when the weather allows.</p>
          <p><strong>Good to know:</strong> if getting to the city centre is difficult, we can build companionship around what is within a short walk or bus ride.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about companionship in CV4 <span aria-hidden="true">→</span></a>
        </article>

        <article class="area-card">
          <h2>Cheylesmore</h2>
          <span class="postcode">CV3</span>
          <p>Cheylesmore sits close to the city centre and the memorial park, with a mix of housing and a friendly local shopping area. It is a practical base for people who want to stay active but prefer not to travel far.</p>
          <p>A typical companionship arrangement here might be a weekly walk, a coffee and a crossword, or company on a bus into town. For people who have recently stopped driving, accompanied outings can help rebuild confidence.</p>
          <p><strong>Good to know:</strong> the park is a lovely place for a gentle stroll, and there are benches at regular intervals.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about companionship in CV3 <span aria-hidden="true">→</span></a>
        </article>

        <article class="area-card">
          <h2>Walsgrave</h2>
          <span class="postcode">CV2</span>
          <p>Walsgrave is home to the university hospital and a large residential community, with good bus connections and a range of local amenities. Many residents here are managing health appointments alongside everyday life.</p>
          <p>Appointment accompaniment is particularly useful in this area, as is telephone companionship for people who are recuperating at home. Home visits and short local outings are also popular.</p>
          <p><strong>Good to know:</strong> hospital appointments can be tiring and unpredictable. We plan travel with plenty of time and never rush.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about companionship in CV2 <span aria-hidden="true">→</span></a>
        </article>

        <article class="area-card">
          <h2>Binley</h2>
          <span class="postcode">CV3</span>
          <p>Binley combines older residential streets with newer developments and good access to the eastern side of the city. It is a quieter area where people often know their neighbours — but that does not mean nobody is lonely.</p>
          <p>Companionship in Binley often centres on home visits, shared hobbies and accompanied trips to local shops or garden centres. Several residents have told us they would like company for a regular walk.</p>
          <p><strong>Good to know:</strong> if you are unsure whether your postcode counts as Binley or Cheylesmore, just ask — we will work it out.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about companionship in CV3 <span aria-hidden="true">→</span></a>
        </article>
      </div>

      <div class="notice" style="margin-top:44px">
        <p><strong>Note on this demo:</strong> in production, each area above would be published as its own page with a unique URL (for example <code>/coventry/earlsdon/</code>), a unique title, meta description and local content, and internal links between neighbouring areas. We never publish thin or duplicated location pages.</p>
      </div>
    </div>
  </section>
@endsection