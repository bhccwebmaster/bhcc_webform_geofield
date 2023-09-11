<?php

namespace Drupal\bhcc_webform_geofield_map\Element;

use Drupal\bhcc_webform\BHCCWebformHelper;
use Drupal\Component\Utility\NestedArray;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Element;
use Drupal\geofield_map\Element\GeofieldMap;

/**
 * Provides a 'Geofield map' element.
 *
 * @FormElement("bhcc_geofield_map")
 */
class BHCCGeofieldMap extends GeofieldMap {

  /**
   * Validate elements.
   */
  public static function elementValidate(array &$element, FormStateInterface $form_state, array &$complete_form) {

    $value = NestedArray::getValue($form_state->getValues(), $element['#parents']);
    $element_key = end($element['#parents']);

    // If not visible - don't validate.
    if (!Element::isVisibleElement($element)) {
      return;
    }

    // If the element or any of its parent containers are hidden by conditions,
    // Bypass validation and clear any required element errors generated
    // for this element.
    if (!BHCCWebformHelper::isElementVisibleThroughParent($element, $form_state, $complete_form)) {
      $form_errors = $form_state->getErrors();
      $form_state->clearErrors();
      foreach ($form_errors as $error_key => $error_value) {
        if (strpos($error_key, $element_key . ']') !== 0) {
          $form_state->setErrorByName($error_key, $error_value);
        }
      }
      return;
    }

    // Is the map element required?
    // if so check that lat and lon have a value
    // if they are empty set validation error message and return.
    if ($element['lat']['#required'] && empty($value['lat'])) {
      $form_state->clearErrors();
      // $form_state->setErrorByName($element_key, "Please select a location");
      $form_state->setError($element['lat'], "Please select a location by moving the pin on the map or entering an address.");
    }
  }

}
