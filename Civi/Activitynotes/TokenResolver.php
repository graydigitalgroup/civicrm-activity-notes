<?php

namespace Civi\Activitynotes;

use Civi\Token\TokenProcessor;

/**
 * Resolves tokens (e.g. {contact.first_name}) in note text against a contact.
 *
 * Kept deliberately framework-agnostic - plain APIv4/TokenProcessor, no Angular
 * or QuickForm - so both the save-time hook and any UI can reuse it.
 */
class TokenResolver {

  /**
   * Replace tokens in $text using $contactId's data.
   *
   * @param string|null $text HTML or plain text containing tokens.
   * @param int|null $contactId Contact to resolve against (the note's subject).
   * @return string|null The text with tokens replaced (unchanged if either arg is empty).
   */
  public static function resolve(?string $text, ?int $contactId): ?string {
    if ($text === NULL || $text === '' || !$contactId) {
      return $text;
    }
    $processor = new TokenProcessor(\Civi::dispatcher(), [
      'controller' => __CLASS__,
      'smarty' => FALSE,
      'schema' => ['contactId'],
    ]);
    $format = (strip_tags($text) === $text) ? 'text/plain' : 'text/html';
    $processor->addMessage('text', $text, $format);
    $processor->addRow(['contactId' => $contactId]);
    $processor->evaluate();
    foreach ($processor->getRows() as $row) {
      return $row->render('text');
    }
    return $text;
  }

}
