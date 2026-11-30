@php
  $ct = $s['contact'] ?? [];
  $fields = $ct['fields'] ?? [];
  $points = $ct['points'] ?? [];
  $defaultService = $ct['default_service'] ?? ($page->name ?? 'Monthly SEO Services');
@endphp
<section class="mk-sec mk-lead" id="contact">
  <div class="mk-wrap">
    <div class="mk-lead-box">
      <div class="mk-lead-grid">
        <div>
          @if(!empty($ct['eyebrow']))<span class="mk-pill">{{ $ct['eyebrow'] }}</span>@endif
          <h2 class="mk-h">{{ $ct['title'] ?? '' }}</h2>
          @if(!empty($ct['lede']))<p class="mk-lede">{{ $ct['lede'] }}</p>@endif
          <div class="mk-points">
            @foreach($points as $point)
              <div class="mk-point"><span class="mk-ic">{{ is_array($point) ? ($point['icon'] ?? '') : '' }}</span> {{ is_array($point) ? ($point['text'] ?? '') : $point }}</div>
            @endforeach
          </div>
        </div>
        <form class="mk-form" method="POST" action="{{ route('seo-services.inquiry.store') }}">
          @csrf
          <h3>{{ $ct['form_title'] ?? 'Request your plan' }}</h3>
          @if(!empty($ct['form_sub']))<p class="mk-sub">{{ $ct['form_sub'] }}</p>@endif
          <input type="hidden" name="page_type" value="{{ $ct['page_type'] ?? 'monthly_seo' }}">
          <input type="hidden" name="fax_number" value="" tabindex="-1" autocomplete="off" aria-hidden="true">
          <input type="hidden" name="redirect_to" value="{{ url()->current() }}#contact">
          @if(session('contact_success'))
            <p class="contact-flash" role="status">{{ session('contact_success') }}</p>
          @endif
          <div class="form-field">
            <label for="mk-name">{{ $fields['name_label'] ?? 'Full name' }}</label>
            <input type="text" id="mk-name" name="name" value="{{ old('name') }}" placeholder="{{ ($fields['name_placeholder'] ?? '') !== '' ? $fields['name_placeholder'] : ($fields['name_label'] ?? 'Full name') }}" required>
            @error('name')<span class="field-err">{{ $message }}</span>@enderror
          </div>
          <div class="form-field">
            <label for="mk-email">{{ $fields['email_label'] ?? 'Work email' }}</label>
            <input type="email" id="mk-email" name="email" value="{{ old('email') }}" placeholder="{{ ($fields['email_placeholder'] ?? '') !== '' ? $fields['email_placeholder'] : ($fields['email_label'] ?? 'Work email') }}" required>
            @error('email')<span class="field-err">{{ $message }}</span>@enderror
          </div>
          <div class="form-field">
            <label for="mk-web">{{ $fields['website_label'] ?? 'Website URL' }}</label>
            <input type="text" id="mk-web" name="website" value="{{ old('website') }}" placeholder="{{ $fields['website_placeholder'] ?? 'https://' }}" autocomplete="url">
            @error('website')<span class="field-err">{{ $message }}</span>@enderror
          </div>
          @include('partials.country-field', ['id' => 'monthly-seo-country', 'label' => $fields['country_label'] ?? 'Country'])
          @if(!empty($ct['service_options']))
            <div class="form-field">
              <label for="mk-plan">{{ $fields['service_label'] ?? 'Which plan interests you?' }}</label>
              <select id="mk-plan" name="service_name" required>
                <option value="">{{ $fields['service_label'] ?? 'Which plan interests you?' }}</option>
                @foreach($ct['service_options'] as $opt)
                  @php $optLabel = is_array($opt) ? ($opt['text'] ?? '') : $opt; @endphp
                  <option value="{{ $optLabel }}" @selected(old('service_name') === $optLabel)>{{ $optLabel }}</option>
                @endforeach
              </select>
            </div>
          @else
            <input type="hidden" name="service_name" value="{{ $defaultService }}">
          @endif
          <div class="form-field">
            <label for="mk-msg">{{ $fields['message_label'] ?? 'Anything else we should know?' }}</label>
            <textarea id="mk-msg" name="message" rows="3" placeholder="{{ ($fields['message_placeholder'] ?? '') !== '' ? $fields['message_placeholder'] : ($fields['message_label'] ?? 'Anything else we should know?') }}" required>{{ old('message') }}</textarea>
            @error('message')<span class="field-err">{{ $message }}</span>@enderror
          </div>
          @include('partials.recaptcha')
          <button type="submit">{{ $ct['submit_text'] ?? 'Send Me My Free Plan' }} →</button>
        </form>
      </div>
    </div>
  </div>
</section>
