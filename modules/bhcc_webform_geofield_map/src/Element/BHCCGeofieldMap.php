<?php

namespace Drupal\bhcc_webform_geofield_map\Element;

use Drupal\Component\Utility\NestedArray;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Element;
use Drupal\bhcc_webform\BHCCWebformHelper;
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

      // Get all errors so they can be reapplied.
      $errors = $form_state->getErrors();
      $element_name = $element['#name'];
      $form_state->clearErrors();
      foreach ($errors as $name => $message) {

        // If it's not this elements children, reapply the error message.
        if (strpos($name, $element_name . ']') !== 0) {
          $form_state->setErrorByName($name, $message);
        }
      }
      // $form_state->setErrorByName($element_key, "Please select a location");
      $form_state->setError($element, "Please select a location by placing the pin on the map or searching for an address.");
    }
  }

  /**
   * {@inheritdoc}
   */
  public static function latLonProcess(array &$element, FormStateInterface $form_state, array &$complete_form) {

    // Call parent method to process the lat/lon elements.
    parent::latLonProcess($element, $form_state, $complete_form);

    // Add a markup instructions element to the map element.
    $element['instructions'] = [
      '#type' => 'webform_html_editor_markup',
      '#markup' => $element['#instruction_text'] ?? '',
      '#prefix' => '<div class="bhcc-geofield-map-instructions rich-text text:0 m:text:1 l:text:3 line:8 m:line:7 l:line:5 text-wrap:pretty blue-links">',
      '#suffix' => '</div>',
      '#weight' => -50,
    ];
    return $element;
  }

}
