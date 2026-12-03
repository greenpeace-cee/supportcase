<?php

namespace Civi\Supportcase\Hook;

use Civi\Token\Event\TokenValueEvent;
use Civi\Token\TokenRow;
use CRM_Core_Session;

class EvaluateTokens {

  /**
   * @param TokenValueEvent $e
   * @return void
   */
  public static function run(TokenValueEvent $e) {
    $contact = [];
    $currentContactId = CRM_Core_Session::getLoggedInContactID();
    if ($currentContactId) {
      $contact = \Civi\Api4\Contact::get(FALSE)
        ->addSelect('display_name', 'addressee_display')
        ->addWhere('id', '=', $currentContactId)
        ->execute()
        ->first() ?? [];
    }

    foreach ($e->getRows() as $row) {
      /** @var TokenRow $row */
      $row->format('text/html');
      // TokenRow::tokens() treats NULL values differently, so always pass strings.
      $row->tokens('supportcase_user', 'addressee', $contact['addressee_display'] ?? '');
      $row->tokens('supportcase_user', 'display_name', $contact['display_name'] ?? '');
    }
  }

}
