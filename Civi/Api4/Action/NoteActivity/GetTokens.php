<?php
declare(strict_types = 1);

namespace Civi\Api4\Action\NoteActivity;

use Civi\Api4\Generic\AbstractAction;
use Civi\Api4\Generic\Result;

/**
 * Return the insertable token list (grouped for a select2 picker) for note text.
 *
 * Each result row is one token group: {text, children: [{id, text}, ...]}.
 * See \Civi\Activitynotes\Tokens for what is included.
 */
class GetTokens extends AbstractAction {

  public function _run(Result $result) {
    $result->exchangeArray(\Civi\Activitynotes\Tokens::available());
  }

}
