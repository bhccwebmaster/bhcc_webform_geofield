<?php

namespace Drupal\bhcc_webform_geofield_map\Plugin\WebformElement;

use Drupal\Core\Security\TrustedCallbackInterface;
use Drupal\webform\Plugin\WebformElementBase;
use Drupal\webform\WebformSubmissionInterface;

/**
 * Provides a 'Geofield map' element.
 *
 * @WebformElement(
 *   id = "bhcc_geofield_map",
 *   label = @Translation("BHCC Geofield Map"),
 *   description = @Translation("Geofield Map for Webform."),
 *   category = @Translation("BHCC"),
 * )
 */
class BHCCGeofieldMap extends WebformElementBase implements TrustedCallbackInterface {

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
  public function prepare(array &$element, ?WebformSubmissionInterface $webform_submission = NULL) {
    $original_element = $element;
    // $class = get_class($this);
    $element = [
      '#type' => 'bhcc_geofield_map',
      '#gmap_api_key' => '',
      '#gmap_places' => FALSE,
      '#gmap_places_options' => [],
      '#gmap_geocoder' => 1,
      '#gmap_geocoder_settings' => [
        'providers' => [
          'bhcc_central_hub_commercial',
          'bhcc_central_hub_residential',
        ],
        'min_terms' => 4,
        'delay' => 800,
        'title' => 'Address lookup',
        'options' => ['address_format' => 'bhcc_central_hub_formatted_address'],
      ],
      /*       '#default_value' => [
        'lon' => -0.152778,
        'lat' => 50.827778,
      ], */

      // Set the field required setting according to the form element.
      '#required' => ($original_element)['#required'],

      '#map_library' => 'leaflet',
      '#map_type' => 'Open Street Map Mapnik',
      '#map_type_selector' => FALSE,
      '#map_types_google' => [],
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
        'width' => '100%',
        'height' => '450px',
      ],
      '#zoom' => [
        'start' => 12,
        'focus' => 16,
        'min' => 0,
        'max' => 22,
      ],
      '#click_to_find_marker' => FALSE,
      '#click_to_place_marker' => FALSE,
      '#hide_coordinates' => TRUE,
      '#hide_geocode_address' => FALSE,
      '#click_to_remove_marker' => TRUE,
      '#geolocation' => FALSE,
      '#geocode' => [
        '#title' => $this->t('Address look up'),
        '#description' => $this->t('Enter a postcode or street name to search'),
      ],
    ] + $original_element;

    // Attach library.
    $element['#attached']['library'][] = 'bhcc_webform_geofield_map/geofield_map_webform';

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
      $element['lat']['#required'] = $element['#required'];
    }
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

}
