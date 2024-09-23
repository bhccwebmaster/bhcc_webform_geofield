<?php

namespace Drupal\bhcc_webform_geofield\Plugin\WebformElement;

use Drupal\webform\Plugin\WebformElementBase;
use Drupal\webform\WebformSubmissionInterface;

/**
 * Provides a 'Geofield DMS' element.
 *
 * @WebformElement(
 *   id = "bhcc_geofield_dms",
 *   label = @Translation("BHCC Geofield DMS"),
 *   description = @Translation("Geofield dms for Webform."),
 *   category = @Translation("BHCC"),
 * )
 */
class BHCCGeofieldDMS extends WebformElementBase {

  /**
   * {@inheritdoc}
   */
  public function prepare(array &$element, ?WebformSubmissionInterface $webform_submission = NULL) {
    $original_element = $element;
    // $class = get_class($this);
    $element = [
      '#type' => 'geofield_dms',
    ] + $original_element;

    parent::prepare($element, $webform_submission);
  }

}
