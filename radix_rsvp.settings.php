<?php

use Drupal\Core\Form\FormStateInterface;
use Drupal\file\Entity\File;

/**
 * Implements hook_form_system_theme_settings_alter() for radix_rsvp theme.
 */
function radix_rsvp_form_system_theme_settings_alter(&$form, FormStateInterface $form_state) {
  // --- Logos ---------------------------------------------------------------
  $form['rsvp_logo_settings'] = [
    '#type' => 'details',
    '#title' => t('RSVP System Logo Settings'),
    '#open' => TRUE,
  ];

  $sizes = ['mobile', 'tablet', 'desktop'];

  foreach ($sizes as $size) {
    // Helper to normalize default: managed_file needs ARRAY of FIDs.
    $def_logo      = theme_get_setting("rsvp_logo_{$size}", 'radix_rsvp');
    $def_logo      = is_array($def_logo) ? $def_logo : ($def_logo ? [(int) $def_logo] : NULL);

    $def_logo_inv  = theme_get_setting("rsvp_logo_{$size}_invert", 'radix_rsvp');
    $def_logo_inv  = is_array($def_logo_inv) ? $def_logo_inv : ($def_logo_inv ? [(int) $def_logo_inv] : NULL);

    $form['rsvp_logo_settings']["rsvp_logo_{$size}"] = [
      '#type' => 'managed_file',
      '#title' => t('RSVP @size Logo', ['@size' => ucfirst($size)]),
      '#description' => t('Upload the logo to be used on @size devices.', ['@size' => $size]),
      '#default_value' => $def_logo,
      '#upload_location' => 'public://logos',
      '#upload_validators' => [
        // D10.2+/D11 style constraint key + argument.
        'FileExtension' => ['extensions' => 'png jpg jpeg svg webp gif'],
      ],
    ];

    $form['rsvp_logo_settings']["rsvp_logo_{$size}_invert"] = [
      '#type' => 'managed_file',
      '#title' => t('RSVP @size Inverted Scroll Logo', ['@size' => ucfirst($size)]),
      '#description' => t('Upload the inverted scroll effect logo for @size devices.', ['@size' => $size]),
      '#default_value' => $def_logo_inv,
      '#upload_location' => 'public://logos',
      '#upload_validators' => [
        'FileExtension' => ['extensions' => 'png jpg jpeg svg webp gif'],
      ],
    ];

    // Optional remove toggles.
    $form['rsvp_logo_settings']["rsvp_logo_{$size}_remove"] = [
      '#type' => 'checkbox',
      '#title' => t('Remove RSVP @size Logo', ['@size' => ucfirst($size)]),
      '#default_value' => FALSE,
    ];
    $form['rsvp_logo_settings']["rsvp_logo_{$size}_invert_remove"] = [
      '#type' => 'checkbox',
      '#title' => t('Remove RSVP @size Inverted Logo', ['@size' => ucfirst($size)]),
      '#default_value' => FALSE,
    ];
  }

  $form['rsvp_logo_settings']['rsvp_logo_alt_text'] = [
    '#type' => 'textfield',
    '#title' => t('Logo Alt Text'),
    '#default_value' => theme_get_setting('rsvp_logo_alt_text', 'radix_rsvp') ?: '',
    '#description' => t('Enter the alt text for the logos.'),
  ];

  // --- Site name images ----------------------------------------------------
  $form['rsvp_site_name_settings'] = [
    '#type' => 'details',
    '#title' => t('RSVP System Site Name Image Settings'),
    '#open' => TRUE,
  ];

  foreach ($sizes as $size) {
    $def_name     = theme_get_setting("rsvp_site_name_{$size}", 'radix_rsvp');
    $def_name     = is_array($def_name) ? $def_name : ($def_name ? [(int) $def_name] : NULL);

    $def_name_inv = theme_get_setting("rsvp_site_name_{$size}_invert", 'radix_rsvp');
    $def_name_inv = is_array($def_name_inv) ? $def_name_inv : ($def_name_inv ? [(int) $def_name_inv] : NULL);

    $form['rsvp_site_name_settings']["rsvp_site_name_{$size}"] = [
      '#type' => 'managed_file',
      '#title' => t('RSVP @size Site Name Image', ['@size' => ucfirst($size)]),
      '#description' => t('Upload the site name image to be used on @size devices.', ['@size' => $size]),
      '#default_value' => $def_name,
      '#upload_location' => 'public://logos',
      '#upload_validators' => [
        'FileExtension' => ['extensions' => 'png jpg jpeg svg webp gif'],
      ],
    ];

    $form['rsvp_site_name_settings']["rsvp_site_name_{$size}_invert"] = [
      '#type' => 'managed_file',
      '#title' => t('RSVP @size Inverted Site Name Image', ['@size' => ucfirst($size)]),
      '#description' => t('Upload the inverted scroll effect site name image for @size devices.', ['@size' => $size]),
      '#default_value' => $def_name_inv,
      '#upload_location' => 'public://logos',
      '#upload_validators' => [
        'FileExtension' => ['extensions' => 'png jpg jpeg svg webp gif'],
      ],
    ];

    $form['rsvp_site_name_settings']["rsvp_site_name_{$size}_remove"] = [
      '#type' => 'checkbox',
      '#title' => t('Remove RSVP @size Site Name Image', ['@size' => ucfirst($size)]),
      '#default_value' => FALSE,
    ];
    $form['rsvp_site_name_settings']["rsvp_site_name_{$size}_invert_remove"] = [
      '#type' => 'checkbox',
      '#title' => t('Remove RSVP @size Inverted Site Name Image', ['@size' => ucfirst($size)]),
      '#default_value' => FALSE,
    ];
  }

  $form['rsvp_site_name_settings']['rsvp_logo_text_alt_text'] = [
    '#type' => 'textfield',
    '#title' => t('Site Name Alt Text'),
    '#default_value' => theme_get_setting('rsvp_logo_text_alt_text', 'radix_rsvp') ?: '',
    '#description' => t('Enter the alt text for the site name images.'),
  ];

  // --- Color settings ------------------------------------------------------
  $form['rsvp_color_settings'] = [
    '#type' => 'details',
    '#title' => t('Color Settings'),
    '#open' => TRUE,
  ];

  $colors = [
    'dark_primary'   => '#183043',
    'accent_primary' => '#2B6CB0',
    'absolute_dark'  => '#000000',
    'grey'           => '#808080',
    'accent_light'   => '#F2F6FB',
    'trace_primary'  => '#EDF2F7',
    'trace_accent'   => '#E2E8F0',
  ];

  foreach ($colors as $key => $default) {
    $form['rsvp_color_settings']["color_{$key}"] = [
      '#type' => 'textfield',
      '#title' => t('@name Color', ['@name' => ucwords(str_replace('_', ' ', $key))]),
      '#default_value' => theme_get_setting("color_{$key}", 'radix_rsvp') ?: $default,
      '#description' => t('Enter a hex color code (e.g. #183043).'),
      '#attributes' => [
        'pattern' => '^#[0-9A-Fa-f]{6}$',
        'title' => t('Please enter a valid 6-digit hex color code beginning with "#".'),
      ],
    ];
  }

  // Wire up submit & validate.
  $form['#submit'][] = 'radix_rsvp_theme_settings_submit';
  $form['#validate'][] = 'radix_rsvp_color_settings_validate';
}

/**
 * Submit handler: mark files permanent and store FIDs (ints) in config.
 */
function radix_rsvp_theme_settings_submit(&$form, FormStateInterface $form_state) {
  $sizes = ['mobile', 'tablet', 'desktop'];
  $config = \Drupal::configFactory()->getEditable('radix_rsvp.settings');

  $all_keys = [];
  foreach ($sizes as $size) {
    $all_keys[] = "rsvp_logo_{$size}";
    $all_keys[] = "rsvp_logo_{$size}_invert";
    $all_keys[] = "rsvp_site_name_{$size}";
    $all_keys[] = "rsvp_site_name_{$size}_invert";
  }

  foreach ($all_keys as $key) {
    // managed_file returns an ARRAY of FIDs; pick the first.
    $arr = (array) $form_state->getValue($key);
    $fid = $arr ? (int) reset($arr) : 0;

    // Handle remove checkboxes if present.
    $remove = $form_state->getValue("{$key}_remove");
    if ($remove) {
      $config->set($key, NULL);
      continue;
    }

    if ($fid && ($file = File::load($fid))) {
      $file->setPermanent();
      $file->save();
      $config->set($key, $fid); // store as INT (matches schema)
    } else {
      // If nothing uploaded, keep whatever is there (or null out).
      // Here we explicitly null to avoid array storage from system default handling.
      $config->set($key, NULL);
    }
  }

  $config
    ->set('rsvp_logo_alt_text', $form_state->getValue('rsvp_logo_alt_text') ?: '')
    ->set('rsvp_logo_text_alt_text', $form_state->getValue('rsvp_logo_text_alt_text') ?: '')
    ->save();
}

/**
 * Validation callback to ensure color fields are valid hex codes.
 */
function radix_rsvp_color_settings_validate($form, FormStateInterface $form_state) {
  $colors = [
    'dark_primary',
    'accent_primary',
    'absolute_dark',
    'grey',
    'accent_light',
    'trace_primary',
    'trace_accent',
  ];
  foreach ($colors as $color_key) {
    $value = (string) $form_state->getValue("color_{$color_key}");
    if ($value !== '' && !preg_match('/^#[0-9A-Fa-f]{6}$/', $value)) {
      $form_state->setErrorByName("color_{$color_key}", t('Please enter a valid 6-digit hex code for @name.', [
        '@name' => str_replace('_', ' ', $color_key),
      ]));
    }
  }
}
