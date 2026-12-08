<?php

namespace Civi\Activitynotes;

use Civi\Token\TokenProcessor;
use CRM_Activitynotes_ExtensionUtil as E;

/**
 * Builds the list of tokens a note author can insert, for the token-picker UI.
 *
 * Scoped to a contact context, so it covers core contact tokens plus any
 * contact tokens other installed token providers expose - most notably
 * civitoken (nz.co.fuzion.civitoken) and its "Latest Current Membership" set.
 * civitoken is optional: its tokens are included only when it is installed.
 *
 * Resolution of these tokens at save time is handled separately by
 * TokenResolver; this class is only the pick list.
 */
class Tokens {

  /**
   * Token groups formatted for a crmSelect2 picker:
   * [ ['text' => 'Contact', 'children' => [['id' => '{contact.first_name}', 'text' => 'First Name'], ...]], ... ]
   *
   * @return array
   */
  public static function available(): array {
    $processor = new TokenProcessor(\Civi::dispatcher(), [
      'controller' => __CLASS__,
      'smarty' => FALSE,
      'schema' => ['contactId'],
    ]);

    // Only contact-context tokens make sense for a note about a contact.
    $tokens = array_filter(
      $processor->listTokens(),
      fn($key) => strpos($key, '{contact.') === 0,
      ARRAY_FILTER_USE_KEY
    );

    // Optional civitoken: make sure its tokens are declared, and fold in the
    // "Latest Current Membership" set when that companion extension is present.
    // Both are guarded so activitynotes works standalone.
    if (function_exists('civitoken_initialize')) {
      civitoken_initialize();
    }
    if (function_exists('latestcurrentmembership_civitoken_declare')) {
      $tokens = array_merge($tokens, latestcurrentmembership_civitoken_declare('latestcurrentmembership'));
    }

    $groups = \CRM_Utils_Token::formatTokensForDisplay($tokens);

    // formatTokensForDisplay leaves the latestcurrentmembership child ids without
    // braces; wrap them so inserting one yields a real token.
    foreach ($groups as $gkey => $group) {
      if (($group['text'] ?? '') === 'Latestcurrentmembership') {
        $groups[$gkey]['text'] = E::ts('Latest Current Membership');
        foreach ($group['children'] ?? [] as $ckey => $child) {
          if (strpos((string) $child['id'], '{') !== 0) {
            $groups[$gkey]['children'][$ckey]['id'] = sprintf('{%s}', $child['id']);
          }
        }
      }
    }

    return array_values($groups);
  }

}
