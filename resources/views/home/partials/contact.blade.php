@php
  $contact = $c['contact'] ?? [];
  $phone = $c['site']['phone'] ?? '';
  $email = $c['site']['email'] ?? '';
  $telHref = $phone !== '' ? 'tel:' . preg_replace('/[^\d+]/', '', $phone) : '#';
  $countries = \App\Support\Countries::names();
@endphp
<section class="kr-contact" id="contact">
  <div class="kr-wrap kr-contact-grid">
    <div>
      @if(!empty($contact['eyebrow']))
        <div class="kr-eyebrow kr-contact-start">{{ $contact['eyebrow'] }}</div>
      @endif
      <h2>
        @if(!empty($contact['title_html']))
          {!! $contact['title_html'] !!}
        @else
          {{ $contact['title'] ?? '' }}
        @endif
      </h2>
      @if(!empty($contact['lede']))
        <p>{{ $contact['lede'] }}</p>
      @endif
      <div class="kr-built">
        <div>
          @if(!empty($contact['sub_title']))
            <h3>{{ $contact['sub_title'] }}</h3>
          @endif
          @if(!empty($contact['sub_body']))
            <p>{{ $contact['sub_body'] }}</p>
          @endif
        </div>
        @if(!empty($contact['proof']))
          <div class="kr-built-metrics">
            @foreach($contact['proof'] as $proof)
              <div><b>{{ $proof['value'] ?? '' }}</b><span>{{ $proof['label'] ?? '' }}</span></div>
            @endforeach
          </div>
        @endif
      </div>
      @if($email || $phone)
        <div class="kr-contact-info">
          <h3>{{ $contact['info_title'] ?? 'Contact info' }}</h3>
          <div class="kr-pills">
            @if($email)
              <a class="mail" href="mailto:{{ $email }}"><i class="bi bi-envelope"></i> {{ $email }}</a>
            @endif
            @if($phone)
              <a class="phone" href="{{ $telHref }}"><i class="bi bi-telephone"></i> {{ $phone }}</a>
            @endif
          </div>
        </div>
      @endif
    </div>
    <div class="kr-form-card">
      <h3>{{ $contact['form_title'] ?? 'Get in Touch Now!' }}</h3>
      @if(!empty($contact['form_lede']))
        <p>{{ $contact['form_lede'] }}</p>
      @endif

      @if(session('contact_success'))
        <p class="contact-flash" role="status">{{ session('contact_success') }}</p>
      @endif

      <form method="POST" action="{{ route('contact.store') }}" novalidate>
        @csrf
        <input type="hidden" name="redirect_to" value="{{ url('/#contact') }}">
        <input type="hidden" name="fax_number" value="" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="kr-field"><i class="bi bi-person"></i><input type="text" name="name" placeholder="{{ $contact['name_placeholder'] ?? 'Full Name' }}" value="{{ old('name') }}" required></div>
        @error('name')<span class="field-err">{{ $message }}</span>@enderror
        <div class="kr-field"><i class="bi bi-envelope"></i><input type="email" name="email" placeholder="{{ $contact['email_placeholder'] ?? 'Email' }}" value="{{ old('email') }}" required></div>
        @error('email')<span class="field-err">{{ $message }}</span>@enderror
        <div class="kr-field"><i class="bi bi-phone"></i><input type="tel" name="phone" placeholder="{{ $contact['phone_placeholder'] ?? 'Number' }}" value="{{ old('phone') }}"></div>
        @error('phone')<span class="field-err">{{ $message }}</span>@enderror
        <div class="kr-field"><i class="bi bi-globe"></i>
          <select name="country" required>
            <option value="">{{ $contact['country_placeholder'] ?? 'Country' }}</option>
            @foreach($countries as $country)
              <option value="{{ $country }}" @selected(old('country') === $country)>{{ $country }}</option>
            @endforeach
          </select>
        </div>
        @error('country')<span class="field-err">{{ $message }}</span>@enderror
        <div class="kr-field area"><i class="bi bi-pencil"></i><textarea name="message" placeholder="{{ $contact['message_placeholder'] ?? 'Describe Your Project Need.' }}" required>{{ old('message') }}</textarea></div>
        @error('message')<span class="field-err">{{ $message }}</span>@enderror
        @include('partials.recaptcha')
        @if(!empty($contact['consent_html']))
          <small>{!! $contact['consent_html'] !!}</small>
        @endif
        <button class="kr-submit" type="submit">{{ $contact['submit_text'] ?? 'Get in Touch' }} <i class="bi bi-send"></i></button>
      </form>
    </div>
  </div>
</section>
