<?php

use CRM_Activitynotes_ExtensionUtil as E;

/**
 * Legacy search-task form: add a "Note" activity to every selected contact.
 *
 * This is the classic-search (Find Contacts) counterpart to the SearchKit
 * "Add Note" task. It collects a subject, a rich-text body and a visibility, then
 * hands the selected contacts to NoteActivity.createForContacts - the same batch
 * action the SearchKit task uses - so one contact gets one note activity and
 * {contact.*} tokens resolve per contact.
 *
 * It stays policy-free: a consumer that needs extra fields (e.g. a classification)
 * subclasses this form, adds its elements in addExtraFields(), returns their saved
 * values from getExtraValues(), and reuses this template by listing the element
 * names in the 'extraFields' template variable.
 */
class CRM_Activitynotes_Form_Task_AddNote extends CRM_Contact_Form_Task {

  public function preProcess() {
    parent::preProcess();
    $this->setTitle(E::ts('Add Note'));
    $this->assign('noteContactCount', count($this->_contactIds));
  }

  public function buildQuickForm() {
    // Subclass extension point: inject extra fields (and populate 'extraFields').
    $this->assign('extraFields', []);
    $this->addExtraFields();

    $this->add('text', 'subject', E::ts('Subject'), ['class' => 'huge']);
    $this->add('wysiwyg', 'details', E::ts('Note'), ['rows' => 6, 'cols' => 60]);
    $this->add(
      'select',
      'visibility',
      E::ts('Visibility'),
      \CRM_Core_OptionGroup::values('activitynotes_note_visibility'),
      TRUE,
      ['class' => 'crm-select2']
    );

    $this->addDefaultButtons(E::ts('Add Note'), 'done');
  }

  public function setDefaultValues() {
    return ['visibility' => 'staff'] + (array) $this->getExtraDefaults();
  }

  public function postProcess() {
    $contactIds = array_values(array_unique(array_filter(array_map('intval', $this->_contactIds))));

    $extra = $this->getExtraValues();
    $visibility = $this->getSubmittedValue('visibility');
    if ($visibility !== NULL && $visibility !== '') {
      $extra['activitynotes_note.visibility'] = $visibility;
    }

    $created = \Civi\Api4\NoteActivity::createForContacts(FALSE)
      ->setContactIds($contactIds)
      ->setSubject((string) $this->getSubmittedValue('subject'))
      ->setDetails((string) $this->getSubmittedValue('details'))
      ->setValues($extra)
      ->execute();

    \CRM_Core_Session::setStatus(
      E::ts('Added a note to %count contact.', [
        'plural' => 'Added a note to %count contacts.',
        'count' => count($created),
      ]),
      E::ts('Notes Added'),
      'success'
    );
  }

  /**
   * Subclass hook: add extra QuickForm elements (e.g. a classification), and
   * assign their element names to the 'extraFields' template variable so the
   * shared template renders them above the note body. No-op in the generic form.
   */
  protected function addExtraFields(): void {
  }

  /**
   * Subclass hook: extra values written onto every note activity, keyed by API
   * field name (e.g. a custom field). No-op in the generic form.
   */
  protected function getExtraValues(): array {
    return [];
  }

  /**
   * Subclass hook: default values for any extra fields. No-op in the generic form.
   */
  protected function getExtraDefaults(): array {
    return [];
  }

}
