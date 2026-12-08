<?php
declare(strict_types = 1);

namespace Civi\Api4\Action\NoteActivity;

use Civi\Api4\Activity;
use Civi\Api4\Generic\AbstractAction;
use Civi\Api4\Generic\Result;
use Civi\Activitynotes\NoteActivity;

/**
 * Create one "Note" activity for each of a list of contacts.
 *
 * Each contact gets its own activity (that contact as the sole target), so
 * {contact.*} tokens in the subject/body resolve per-contact via the extension's
 * save-time resolver. Extra fields - e.g. a consumer's own classification custom
 * fields - can be passed through in `values` and are written onto every activity.
 *
 * @method $this setContactIds(array $contactIds)
 * @method array getContactIds()
 * @method $this setSubject(string $subject)
 * @method string getSubject()
 * @method $this setDetails(string $details)
 * @method string getDetails()
 * @method $this setActivityDateTime(string $activityDateTime)
 * @method string getActivityDateTime()
 * @method $this setSourceContactId(int $sourceContactId)
 * @method int getSourceContactId()
 * @method $this setResolveTokens(bool $resolveTokens)
 * @method bool getResolveTokens()
 * @method $this setValues(array $values)
 * @method array getValues()
 */
class CreateForContacts extends AbstractAction {

  /**
   * Contacts to add a note activity to (each becomes one activity's target).
   *
   * @var array
   * @required
   */
  protected $contactIds = [];

  /**
   * Subject line for every activity. May contain tokens.
   *
   * @var string
   */
  protected $subject = '';

  /**
   * Rich-text body (details) for every activity. May contain tokens.
   *
   * @var string
   */
  protected $details = '';

  /**
   * Activity date/time (Y-m-d H:i:s). Defaults to now when empty.
   *
   * @var string
   */
  protected $activityDateTime = '';

  /**
   * Activity source ("Added by"). Defaults to the logged-in contact, falling back
   * to the domain contact for a context with no user (e.g. a queue runner).
   *
   * @var int
   */
  protected $sourceContactId = 0;

  /**
   * Whether to resolve {contact.*} tokens on save (default TRUE). Set FALSE to
   * store the text verbatim.
   *
   * @var bool
   */
  protected $resolveTokens = TRUE;

  /**
   * Extra field values written onto every activity, e.g. custom classification
   * fields ('Activity_Classification.Subtype' => '...'). Core fields set by this
   * action (type, subject, details, date, source, target) take precedence.
   *
   * @var array
   */
  protected $values = [];

  public function _run(Result $result) {
    $typeId = NoteActivity::typeId();
    if (!$typeId) {
      throw new \CRM_Core_Exception('No "Note" activity type found. Is the activitynotes extension enabled?');
    }

    $contactIds = array_values(array_unique(array_filter(array_map('intval', $this->contactIds))));
    if (!$contactIds) {
      throw new \CRM_Core_Exception('contactIds is required');
    }

    $source = $this->sourceContactId
      ?: (\CRM_Core_Session::getLoggedInContactID() ?: (int) \CRM_Core_BAO_Domain::getDomain()->contact_id);
    $date = $this->activityDateTime ?: date('Y-m-d H:i:s');

    $previousSuppress = NoteActivity::$suppressTokenResolve;
    if (!$this->resolveTokens) {
      NoteActivity::$suppressTokenResolve = TRUE;
    }

    try {
      foreach ($contactIds as $contactId) {
        // Core fields win over caller-supplied values (left side of +), so values
        // can only add fields (classification, medium, ...), never redefine the
        // note's identity.
        $values = [
          'activity_type_id'   => $typeId,
          'subject'            => $this->subject,
          'details'            => $this->details,
          'activity_date_time' => $date,
          'status_id:name'     => 'Completed',
          'source_contact_id'  => $source,
          'target_contact_id'  => [$contactId],
        ] + $this->values;

        $activityId = (int) Activity::create($this->getCheckPermissions())
          ->setValues($values)
          ->execute()
          ->first()['id'];

        $result[] = ['id' => $activityId, 'target_contact_id' => $contactId];
      }
    }
    finally {
      NoteActivity::$suppressTokenResolve = $previousSuppress;
    }
  }

  /**
   * This action creates activities; require the ability to create them.
   */
  public function getPermissions() {
    return [
      'default' => ['access CiviCRM'],
    ];
  }

}
