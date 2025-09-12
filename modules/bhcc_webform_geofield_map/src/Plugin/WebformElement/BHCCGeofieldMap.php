<?php

namespace Drupal\bhcc_webform_geofield_map\Plugin\WebformElement;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Security\TrustedCallbackInterface;
use Drupal\webform\Plugin\WebformElement\WebformCompositeBase;
use Drupal\webform\WebformSubmissionInterface;

/**
 * Provides a 'Geofield map' element.
 *
 * @WebformElement(
 *   id = "bhcc_geofield_map",
 *   label = @Translation("BHCC Geofield Map"),
 *   description = @Translation("Geofield Map for Webform."),
 *   category = @Translation("BHCC"),
 *   composite = TRUE,
 * )
 */
class BHCCGeofieldMap extends WebformCompositeBase implements TrustedCallbackInterface {

  const MAP_TYPE_OPTIONS = [
    'roadmap' => 'Roadmap',
    'satellite' => 'Satellite',
    'hybrid' => 'Hybrid',
    'terrain' => 'Terrain',
  ];

  /**
   * {@inheritdoc}
   */
  public static function trustedCallbacks() {
    return [
      'prerender',
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getCompositeElements() {

    // Return empty array as using the geofield_map element directly.
    // @See \Drupal\office_hours\Plugin\WebformElement\WebformOfficeHours::getCompositeElements().
    return [];
  }

  /**
   * {@inheritdoc}
   */
  public function initializeCompositeElements(array &$element) {

    // Return empty array as using the geofield_map element directly.
    // @See \Drupal\office_hours\Plugin\WebformElement\WebformOfficeHours::initializeCompositeElements().
    $element['#webform_composite_elements'] = [];
  }

  /**
   * {@inheritdoc}
   */
  public function prepare(array &$element, ?WebformSubmissionInterface $webform_submission = NULL) {
    $original_element = $element;
    // @codingStandardsIgnoreStart
    // $class = get_class($this);
    
    $element = [
      '#type' => 'bhcc_geofield_map',
      '#gmap_api_key' => \Drupal::service('geofield_map.google_maps')->getGmapApiKey(),
      '#gmap_places' => 1,
      '#gmap_places_options' => '{"strictBounds": true, "bounds": { "north": ' . $this->getElementProperty($element, 'bounds_north') . 
          ', "south": ' . $this->getElementProperty($element, 'bounds_south') . 
          ', "east": ' . $this->getElementProperty($element, 'bounds_east') . 
          ', "west": ' . $this->getElementProperty($element, 'bounds_west') . ' }}',
      // '#gmap_places_options' => '{"strictBounds": true, "bounds": { "north": 33.685, "south": 33.671, "east": -116.234, "west": -116.251 }}',
      '#gmap_geocoder' => 0,
      '#gmap_geocoder_settings' => [
        'providers' => [
          // 'bhcc_central_hub_commercial',
          // 'bhcc_central_hub_residential',
          // 'localgov_os_places',
        ],
        'min_terms' => 4,
        'delay' => 800,
        'title' => 'Address lookup',
        // 'options' => ['address_format' => 'bhcc_central_hub_formatted_address'],
        'options' => ['address_format' => 'gmap'],
      ],
      // '#default_value' => [
      //   'lon' => -0.152778,
      //   'lat' => 50.827778,
      // ],
      // Set the field required setting according to the form element.
      '#required' => ($original_element)['#required'] ?? FALSE ,
      '#map_library' => 'gmap',
      '#map_type' => $this->getElementProperty($element, 'map_type'),
      '#map_type_selector' => $this->getElementProperty($element, 'allow_user_map_type_selection'),
      '#map_types_google' => self::MAP_TYPE_OPTIONS,
      '#map_types_leaflet' => [
        'Open Street Map Mapnik' => [
          'label' => 'OpenStreetMap Mapnik',
          'url' => 'http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
          'options' => [
            'attribution' => '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            'maxZoom' => 19,
          ],
        ],
      ],
      '#map_dimensions' => [
        // @todo put in error handling if property value null or invalid
        'width' => $this->getElementProperty($element, 'dimensions_width'),
        // @todo do we need to add px here ?
        'height' => $this->getElementProperty($element, 'dimensions_height')
      ],
      '#zoom' => [
        'start' => $this->getElementProperty($element, 'zoom_start'),
        'focus' => $this->getElementProperty($element, 'zoom_focus'),
        'min' => $this->getElementProperty($element, 'zoom_min'),
        'max' => $this->getElementProperty($element, 'zoom_max'),
      ],
      '#click_to_find_marker' => $this->getElementProperty($element, 'click_to_find_marker'),
      '#click_to_place_marker' => $this->getElementProperty($element, 'click_to_place_marker'),
      '#hide_coordinates' => TRUE,
      '#hide_geocode_address' => FALSE,
      '#click_to_remove_marker' => $this->getElementProperty($element, 'click_to_remove_marker'),
      '#instruction_text' => $this->getElementProperty($element, 'instruction_text'),
      '#geolocation' => FALSE,
      '#geocode' => [
        '#title' => $this->t('Address look up'),
        '#description' => $this->t('Enter a postcode or street name to search'),
      ],
    ] + $original_element;
    // @codingStandardsIgnoreEnd

    // Attach library.
    // @codingStandardsIgnoreLine
    // $element['#attached']['library'][] = 'bhcc_webform_geofield_map/geofield_map_webform';.
    $element['#attached']['library'][] = 'bhcc_webform_geofield_map/geofield_map_webform_gmap';

    // Use prerender callback.
    $element['#pre_render'][] = 'Drupal\bhcc_webform_geofield_map\Plugin\WebformElement\BHCCGeofieldMap::prerender';

    parent::prepare($element, $webform_submission);
  }

  /**
   * Pre render element callback.
   *
   * @param array $element
   *   Element build array.
   *
   * @return array
   *   Element build array.
   */
  public static function prerender($element) {

    // If a geocode option is present, use this to set the form elements
    // for the geocode text field.
    // (Has to be done here as not present when building the webform element.)
    if (!empty($element['#geocode']) && is_array($element['#geocode'])) {
      foreach ($element['#geocode'] as $key => $value) {
        $element['map']['geocode'][$key] = $value;
      }
    }

    // Make the lat required if the element is required.
    $element['lat']['#required'] = $element['#required'];

    // Make sure no child element sets an error, just the geofield map itself.
    foreach ($element as $key => &$sub_element) {
      if (strpos($key, '#') !== 0) {
        $sub_element['#error_no_message'] = TRUE;
      }
    }
    $element['map']['geocode']['#error_no_message'] = TRUE;
    return $element;
  }

  /**
   * {@inheritdoc}
   */
  public function preSave(array &$element, WebformSubmissionInterface $webform_submission) {
    $submission_data = $webform_submission->getData();
    $webform = $webform_submission->getWebform();
    foreach ($submission_data as $key => $value) {
      $webform_element = $webform->getElement($key);

      // Make sure the geocode search values are not sent to contact management.
      if ($webform_element['#type'] == 'bhcc_geofield_map') {
        if ($submission_data[$key]['map'] != NULL) {
          $submission_data[$key]['geocode'] = $submission_data[$key]['map']['geocode'];
          unset($submission_data[$key]['map']);
        }
      }
    }
    $webform_submission->setData($submission_data);
  }

  /**
   * {@inheritdoc}
   */
  protected function formatHtmlItemValue(array $element, WebformSubmissionInterface $webform_submission, array $options = []) {
    return $this->formatTextItemValue($element, $webform_submission, $options);
  }

  /**
   * {@inheritdoc}
   */
  protected function formatTextItemValue(array $element, WebformSubmissionInterface $webform_submission, array $options = []) {
    $value = $this->getValue($element, $webform_submission, $options);
    $lines = array_values($value);
    return $lines;
  }

  /**
   * {@inheritdoc}
   */
  protected function defineDefaultProperties() {
    return [
      'dimensions_width' => '100%',
      'dimensions_height' => '450px',
      'bounds_north' => '50.8800',
      'bounds_south' => '50.7900',
      'bounds_east' => '-0.1000',
      'bounds_west' => '-0.2200',
      'zoom_start' => 12,
      'zoom_focus' => 16,
      'zoom_min' => 0,
      'zoom_max' => 22,
      'map_type' => 'roadmap',
      'click_to_find_marker' => FALSE,
      'click_to_place_marker' => FALSE,
      'click_to_remove_marker' => TRUE,
      'allow_user_map_type_selection' => TRUE,
      'map_type_options' => self::MAP_TYPE_OPTIONS,
      'instruction_text' => '<p><strong>To drop a pin on the map, you can:</strong></p><ul><li>search for the address in the address look up, or<li>click or tap on the map</li></ul><p><strong>To change the position of the pin, drag it to the point that you want on the map</strong></p>',

    ] + parent::defineDefaultProperties();
  }

  /**
   * {@inheritdoc}
   */
  public function form(array $form, FormStateInterface $form_state) {

    $form = parent::form($form, $form_state);
    $zoom_max = $this->getDefaultProperty('zoom_max');
    $zoom_min = $this->getDefaultProperty('zoom_min');
    $instruction_text = $this->getDefaultProperty('instruction_text');

    // Map settings.
    $form['map_configuration'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Map configuration'),
    ];

    // Map dimensions.
    $form['map_configuration']['map_dimensions'] = [
      '#type' => 'details',
      '#title' => $this->t('Map Dimensions'),
      '#open' => FALSE,
    ];

    $form['map_configuration']['map_dimensions']['dimensions_width'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Map width'),
      '#size' => 25,
      '#maxlength' => 25,
      '#description' => $this->t('The default width of a Google map, as a CSS length or percentage. Examples: <em>50px</em>, <em>5em</em>, <em>2.5in</em>, <em>95%</em>'),
    ];

    $form['map_configuration']['map_dimensions']['dimensions_height'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Map height'),
      '#size' => 25,
      '#maxlength' => 25,
      '#description' => $this->t('The default height of a Google map, as a CSS length or percentage. Examples: <em>50px</em>, <em>5em</em>, <em>2.5in</em>, <em>95%</em>'),
    ];

    // Map bounds.
    $form['map_configuration']['map_bounds'] = [
      '#type' => 'details',
      '#title' => $this->t('Bounds'),
      '#open' => FALSE,
    ];
    $form['map_configuration']['map_bounds']['bounds_north'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Map bounds north'),
      '#description' => $this->t("Map bounds north"),
      '#size' => 64,
    ];

    $form['map_configuration']['map_bounds']['bounds_south'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Map bounds south'),
      '#description' => $this->t("Map bounds south"),
      '#size' => 64,
    ];

    $form['map_configuration']['map_bounds']['bounds_east'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Map bounds east'),
      '#description' => $this->t("Map bounds east"),
      '#size' => 64,
    ];

    $form['map_configuration']['map_bounds']['bounds_west'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Map bounds west'),
      '#description' => $this->t("Map bounds west"),
      '#size' => 64,
    ];

    // Map zoom.
    $form['map_configuration']['map_zoom'] = [
      '#type' => 'details',
      '#title' => $this->t('Zoom'),
      '#open' => FALSE,
    ];
    $form['map_configuration']['map_zoom']['zoom_start'] = [
      '#type' => 'number',
      '#max' => $zoom_max,
      '#min' => $zoom_min,
      '#title' => $this->t('Start Zoom level'),
      '#description' => $this->t('The initial Zoom level for an empty Geofield.<br>Admitted values usually range from 0 (the whole world) to 20 - 22, depending on the max zoom supported by the specific Map Tile in use.<br>As a reference consider Zoom 5 for a large country, 10 for a city, 15 for a road or a district, etc.'),
    ];
    $form['map_configuration']['map_zoom']['zoom_focus'] = [
      '#type' => 'number',
      '#max' => $zoom_max,
      '#min' => $zoom_min,
      '#title' => $this->t('Focus Zoom level'),
      '#description' => $this->t('The Zoom level for an assigned Geofield or for Geocoding operations results.'),
    ];
    $form['map_configuration']['map_zoom']['zoom_min'] = [
      '#type' => 'number',
      '#max' => $zoom_max,
      '#min' => $zoom_min,
      '#title' => $this->t('Min Zoom level'),
      '#description' => $this->t('The Minimum Zoom level for the Map.'),
    ];
    $form['map_configuration']['map_zoom']['zoom_max'] = [
      '#type' => 'number',
      '#max' => $zoom_max,
      '#min' => $zoom_min,
      '#title' => $this->t('Max Zoom level'),
      '#description' => $this->t('The Maximum Zoom level for the Map.'),
    ];

    // Map type.
    $form['map_configuration']['map_type'] = [
      '#type' => 'details',
      '#title' => $this->t('Map type settings'),
      '#open' => FALSE,
    ];

    $form['map_configuration']['map_type']['allow_user_map_type_selection'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Allow the user to select the map type'),
      '#description' => $this->t('a feature or control that allows users to switch between different map display types, such as satellite, terrain, or road maps'),
    ];
    $form['map_configuration']['map_type']['map_type'] = [
      '#type' => 'select',
      '#title' => $this->t('Display the map as'),
      '#options' => $zoom_max = $this->getDefaultProperty('map_type_options'),
      '#default_value' => $this->getDefaultProperty('map_type'),
      '#description' => $this->t('The default map type to display.'),
    ];

    // Map markers.
    $form['map_configuration']['map_markers'] = [
      '#type' => 'details',
      '#title' => $this->t('Map markers'),
      '#open' => FALSE,
    ];
    $form['map_configuration']['map_markers']['click_to_find_marker'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Click to Find marker'),
      '#description' => $this->t('Provides a button to recenter the map on the marker location.'),
    ];
    $form['map_configuration']['map_markers']['click_to_place_marker']  = [
      '#type' => 'checkbox',
      '#title' => $this->t('Click to place marker'),
      '#description' => $this->t('Provides a button to place the marker in the center location.'),
    ];
    $form['map_configuration']['map_markers']['click_to_remove_marker'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Click to remove marker'),
      '#description' => $this->t('Provides a button to remove the marker from the map.'),
    ];

    // Map type.
    $form['map_configuration']['instructions'] = [
      '#type' => 'details',
      '#title' => $this->t('Map instructions'),
      '#open' => FALSE,
    ];

    $form['map_configuration']['instructions']['instruction_text'] = [
      '#type' => 'webform_html_editor',
      '#title' => $this->t('Instructions text'),
      '#description' => $this->t('Provides instructions for the user on how to use the map element.'),
      '#default_value' => $instruction_text,
    ];

    return $form;
  }

}
