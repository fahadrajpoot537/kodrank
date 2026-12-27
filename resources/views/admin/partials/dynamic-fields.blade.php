@php
  if (! function_exists('admin_render_fields_v2')) {
      function admin_blank_from_sample(mixed $sample): mixed
      {
          if (! is_array($sample)) {
              return '';
          }
          $isList = $sample === [] || array_keys($sample) === range(0, count($sample) - 1);
          if ($isList) {
              return [admin_blank_from_sample($sample[0] ?? '')];
          }
          $blank = [];
          foreach ($sample as $k => $v) {
              $blank[$k] = is_array($v) ? admin_blank_from_sample($v) : '';
          }

          return $blank;
      }

      function admin_is_video_field_key(string $key): bool
      {
          $k = strtolower($key);
          if (str_contains($k, 'poster') || str_ends_with($k, '_label') || str_ends_with($k, '_alt')) {
              return false;
          }

          return $k === 'video_url' || (bool) preg_match('/(^|_)video(_|$)/', $k);
      }

      function admin_is_image_field_key(string $key): bool
      {
          $k = strtolower($key);
          if (admin_is_video_field_key($k) || str_ends_with($k, '_alt') || str_ends_with($k, '_label') || str_ends_with($k, '_position') || str_ends_with($k, '_note') || str_contains($k, 'aria')) {
              return false;
          }

          return (bool) preg_match('/(^|_)(image|photo|poster|logo|background_image|og_image|hero_image|illustration|art|avatar|icon_image)(_|$)/', $k)
              || in_array($k, ['image', 'photo', 'background_image', 'og_image', 'illustration', 'art', 'avatar'], true);
      }

      function admin_image_public_url(?string $path): ?string
      {
          $path = trim((string) $path);
          if ($path === '') {
              return null;
          }
          if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
              return $path;
          }

          return asset(ltrim($path, '/'));
      }

      function admin_upload_input_name(string $dataNameBase): string
      {
          // data[members][0][image] → uploads[members][0][image]
          if (str_starts_with($dataNameBase, 'data')) {
              return 'uploads'.substr($dataNameBase, 4);
          }

          return 'uploads['.$dataNameBase.']';
      }

      function admin_render_fields_v2($data, $prefix = 'data'): string
      {
          $html = '';
          foreach ($data as $key => $value) {
              $nameBase = $prefix.'['.$key.']';
              $nice = [
                  'title_html' => 'Heading',
                  'lede_html' => 'Intro',
                  'lead_html' => 'Intro',
                  'paragraphs_html' => 'Paragraphs',
                  'foot_html' => 'Closing line',
                  'closing_html' => 'Closing line',
                  'cta_text' => 'Button text',
                  'cta_url' => 'Button link',
                  'secondary_text' => 'Second button text',
                  'secondary_url' => 'Second button link',
                  'eyebrow' => 'Small label',
                  'lede' => 'Intro',
                  'title' => 'Heading',
                  'title_accent' => 'Highlighted words',
                  'body' => 'Card text',
                  'group_label' => 'Group label',
                  'submit_text' => 'Submit button',
                  'form_title' => 'Form heading',
                  'image_alt' => 'Image description',
                  'trust_points' => 'Check marks',
                  'badges' => 'Stats',
                  'cards' => 'Cards',
                  'items' => 'Items',
                  'steps' => 'Steps',
                  'logos' => 'Logos',
                  'breadcrumb' => 'Breadcrumb',
                  'link_text' => 'Link text',
                  'link_url' => 'Link',
                  'num' => 'Number',
                  'label' => 'Label',
                  'video_url' => 'Video',
                  'video_poster' => 'Poster image',
                  'icon' => 'Icon name',
                  'icon_image' => 'Icon file',
                  'visual_image' => 'Hero graphic',
                  'avatar_image' => 'Photo',
                  'spark_image' => 'Chart image',
                  'check_image' => 'Check icon',
                  'name_icon_image' => 'Name field icon',
                  'email_icon_image' => 'Email field icon',
                  'website_icon_image' => 'Website field icon',
                  'country_icon_image' => 'Country field icon',
                  'service_icon_image' => 'Plan field icon',
                  'message_icon_image' => 'Message field icon',
                  'kicker' => 'Small heading',
                  'title_em' => 'Highlighted words',
                  'title_lock' => 'Words kept on one line',
                  'body_hit' => 'Orange sentence',
                  'body_2_hit' => 'Second orange sentence',
                  'art_image' => 'Side illustration',
                  'art_icon' => 'Decorative icon',
                  'other_image' => 'Left card illustration',
                  'us_image' => 'Right card illustration',
                  'spark_label' => 'Chart label',
                  'form_sub' => 'Form note',
                  'quote' => 'Quote',
                  'name' => 'Name',
                  'role' => 'Role',
                  'text' => 'Text',
                  'value' => 'Value',
                  'results_background_image' => 'Section photo',
                  'why_background_image' => 'Why WordPress photo',
                  'background_image' => 'Background image',
                  'seo_title' => 'SEO title',
                  'seo_description' => 'SEO description',
                  'meta_title' => 'Meta title',
                  'meta_description' => 'Meta description',
                  'og_title' => 'Social title',
                  'og_description' => 'Social description',
                  'og_image' => 'Social image',
                  'og_image_alt' => 'Social image description',
                  'canonical_url' => 'Canonical URL',
                  'robots' => 'Robots',
                  'keywords' => 'Keywords',
              ];
              $label = $nice[$key] ?? ucwords(str_replace('_', ' ', (string) $key));
              $htmlKey = (string) $key;
              if (in_array($htmlKey, ['title', 'title_accent', 'title_em'], true) && isset($data['title_html']) && is_string($data['title_html']) && trim($data['title_html']) !== '') {
                  $html .= '<input type="hidden" name="'.e($nameBase).'" value="'.e(is_string($value) ? $value : '').'">';
                  continue;
              }
              if ($htmlKey === 'lede' && isset($data['lede_html']) && is_string($data['lede_html']) && trim($data['lede_html']) !== '') {
                  $html .= '<input type="hidden" name="'.e($nameBase).'" value="'.e(is_string($value) ? $value : '').'">';
                  continue;
              }
              if (in_array($htmlKey, ['video_alt', 'video_url', 'video_poster'], true) && empty($data['video_url']) && ! empty($data['background_image'])) {
                  continue;
              }
              if (in_array($htmlKey, ['icon_image', 'icon_image_alt'], true) && trim((string) ($data['icon_image'] ?? '')) === '' && array_key_exists('art_image', $data)) {
                  continue;
              }

              if (is_array($value)) {
                  $isList = $value === [] || array_keys($value) === range(0, count($value) - 1);
                  if ($isList) {
                      $sample = $value[0] ?? '';
                      $blank = admin_blank_from_sample(is_array($sample) ? $sample : '');
                      $templateHtml = '';
                      if (is_array($blank) && (array_keys($blank) !== range(0, max(count($blank) - 1, 0)))) {
                          $templateHtml = admin_render_fields_v2($blank, $nameBase.'[__INDEX__]');
                      } else {
                          $templateHtml = '<div class="field"><label>Item</label><input type="text" name="'.$nameBase.'[__INDEX__]" value=""></div>';
                      }

                      $html .= '<div class="rep-block js-repeater" data-prefix="'.e($nameBase).'">';
                      $html .= '<div class="rep-head"><div class="rep-title">'.e($label).'</div>';
                      $html .= '<button type="button" class="btn btn-ghost btn-xs js-add-item">+ Add item</button></div>';
                      $html .= '<div class="js-repeater-items">';

                      if (count($value) === 0) {
                          $html .= '<p class="rep-empty">No items yet. Click “Add item”.</p>';
                      }

                      foreach ($value as $i => $item) {
                          $html .= '<div class="rep-block rep-item" style="background:#fff" data-index="'.$i.'">';
                          $html .= '<div class="rep-head"><div class="rep-title">#'.($i + 1).'</div>';
                          $html .= '<button type="button" class="btn-link-danger js-remove-item">Remove</button></div>';
                          if (is_array($item)) {
                              $html .= admin_render_fields_v2($item, $nameBase.'['.$i.']');
                          } else {
                              $html .= '<div class="field"><label>'.e($label).' item</label><input type="text" name="'.$nameBase.'['.$i.']" value="'.e((string) $item).'"></div>';
                          }
                          $html .= '</div>';
                      }

                      $html .= '</div>';
                      $html .= '<template class="js-item-template">';
                      $html .= '<div class="rep-block rep-item" style="background:#fff" data-index="__INDEX__">';
                      $html .= '<div class="rep-head"><div class="rep-title">#__NUM__</div>';
                      $html .= '<button type="button" class="btn-link-danger js-remove-item">Remove</button></div>';
                      $html .= $templateHtml;
                      $html .= '</div></template>';
                      $html .= '</div>';
                  } else {
                      $html .= '<div class="rep-block"><div class="rep-title">'.e($label).'</div>';
                      $html .= admin_render_fields_v2($value, $nameBase);
                      $html .= '</div>';
                  }
              } else {
                  $isVideo = admin_is_video_field_key((string) $key);
                  $isImage = ! $isVideo && admin_is_image_field_key((string) $key);
                  $shown = is_string($value) ? html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8') : (string) $value;
                  $isHtmlCopy = is_string($value) && str_ends_with((string) $key, '_html');
                  $isLong = is_string($value) && (strlen($shown) > 120 || str_contains($shown, "\n") || str_contains($shown, '<') || $isHtmlCopy);
                  $html .= '<div class="field'.($isImage || $isVideo ? ' field-image' : '').'"><label>'.e($label).'</label>';

                  if ($isVideo) {
                      $url = admin_image_public_url((string) $value);
                      $uploadName = admin_upload_input_name($nameBase);
                      $isFile = is_string($value) && preg_match('~\.(mp4|webm|ogg|ogv)(\?.*)?$~i', (string) $value);
                      if ($url && $isFile) {
                          $html .= '<div class="admin-img-preview" style="margin:0 0 10px">';
                          $html .= '<video src="'.e($url).'" controls preload="metadata" style="width:240px;max-width:100%;border-radius:10px;background:#0A1A22"></video>';
                          $html .= '</div>';
                      }
                      $html .= '<input type="text" name="'.e($nameBase).'" value="'.e($shown).'" placeholder="YouTube or Vimeo link, or leave blank and upload">';
                      $html .= '<label class="admin-hint" style="display:block;margin:8px 0 4px">Or upload a video</label>';
                      $html .= '<input type="file" name="'.e($uploadName).'" accept="video/mp4,video/webm,video/ogg,.mp4,.webm,.ogg,.ogv">';
                      $html .= '<p class="admin-hint">MP4, WebM, or OGG. Upload replaces the link above after Save. Max 50MB. Poster image is the image field below.</p>';
                  } elseif ($isImage) {
                      $url = admin_image_public_url((string) $value);
                      $uploadName = admin_upload_input_name($nameBase);
                      if ($url) {
                          $html .= '<div class="admin-img-preview" style="margin:0 0 10px">';
                          $html .= '<img src="'.e($url).'" alt="" style="width:120px;height:120px;object-fit:cover;object-position:center top;border-radius:10px;border:1px solid #E1E9E5;background:#F1F5F3" loading="lazy">';
                          $html .= '</div>';
                      }
                      $html .= '<input type="text" name="'.e($nameBase).'" value="'.e($shown).'" placeholder="media/about/photo.jpg or storage/...">';
                      $html .= '<label class="admin-hint" style="display:block;margin:8px 0 4px">Or upload a new image</label>';
                      $html .= '<input type="file" name="'.e($uploadName).'" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml,.svg">';
                      $html .= '<p class="admin-hint">Upload a PNG, JPG, WebP, GIF, or SVG. It replaces the path above after Save. Leave the file empty to keep the current drawing. Max 5MB.</p>';
                  } elseif ($isLong || (string) $key === 'html') {
                      $rows = (string) $key === 'html' ? 24 : ($isHtmlCopy ? 3 : 4);
                      $html .= '<textarea name="'.e($nameBase).'" rows="'.$rows.'">'.e($shown).'</textarea>';
                      if ($isHtmlCopy && str_contains($shown, '<span')) {
                          $html .= '<p class="admin-hint">Highlighted words sit inside the span tag already in this field. Keep that tag if you want the highlight.</p>';
                      }
                  } else {
                      $html .= '<input type="text" name="'.e($nameBase).'" value="'.e($shown).'">';
                      if ((string) $key === 'icon') {
                          $html .= '<p class="admin-hint">Icon name: trend-up, trend-down, key, eye, clock, doc, flat, alert, gear, pen, link, chart, search, check, refresh, target, tag, user.</p>';
                      }
                  }
                  $html .= '</div>';
              }
          }

          return $html;
      }
  }
@endphp

{!! admin_render_fields_v2($fieldsData ?? [], $fieldsPrefix ?? 'data') !!}
