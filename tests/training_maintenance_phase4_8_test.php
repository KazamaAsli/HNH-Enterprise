<?php
/**
 * Static contract test for HNH Enterprise Phase 4.8.
 *
 * This test is intentionally database-independent. Runtime behavior is
 * verified separately against the local application database.
 */

$root = dirname(__DIR__);
$passed = 0;
$failed = 0;

function expectTrue($condition, $message) {
    global $passed, $failed;
    if ($condition) {
        $passed++;
        return;
    }
    $failed++;
    echo "FAIL: {$message}" . PHP_EOL;
}

function source($root, $relative) {
    $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    expectTrue(is_file($path), "{$relative} exists");
    return is_file($path) ? file_get_contents($path) : '';
}

$trainingController = source($root, 'application/controllers/Training.php');
$participantController = source($root, 'application/controllers/Training_participant.php');
$checklistController = source($root, 'application/controllers/Training_checklist.php');
$materialController = source($root, 'application/controllers/Training_material.php');
$ticketController = source($root, 'application/controllers/Support_ticket.php');
$warrantyController = source($root, 'application/controllers/Warranty.php');
$reminderController = source($root, 'application/controllers/Maintenance_reminder.php');
$scheduleController = source($root, 'application/controllers/Maintenance_schedule.php');
$trainingModel = source($root, 'application/models/Training_model.php');
$maintenanceModel = source($root, 'application/models/Maintenance_model.php');
$trainingList = source($root, 'application/views/training/list.php');
$trainingCalendar = source($root, 'application/views/training/calendar.php');
$scheduleList = source($root, 'application/views/maintenance_schedule/list.php');
$scheduleForm = source($root, 'application/views/maintenance_schedule/add_edit.php');
$scheduleDetails = source($root, 'application/views/maintenance_schedule/details.php');
$trainingForm = source($root, 'application/views/training/add_edit.php');
$trainingDetails = source($root, 'application/views/training/details.php');
$ticketList = source($root, 'application/views/support_ticket/list.php');
$ticketForm = source($root, 'application/views/support_ticket/add_edit.php');
$ticketDetails = source($root, 'application/views/support_ticket/details.php');
$slaTermsView = source($root, 'application/views/support_ticket/sla_terms.php');
$warrantyList = source($root, 'application/views/warranty/list.php');
$warrantyForm = source($root, 'application/views/warranty/add_edit.php');
$enhancementMigration = source($root, 'install/phase4_8_enhancement_migration.sql');
$reminderList = source($root, 'application/views/maintenance_reminder/list.php');
$sidebar = source($root, 'application/views/partials/erp_sidebar.php');
$migration = source($root, 'install/training_maintenance_phase4_8_migration.sql');
$freshSchema = source($root, 'install/database.sql');
$installerSchema = source($root, 'install/includes/database.sql');
$english = source($root, 'application/language/english/english_lang.php');
$indonesian = source($root, 'application/language/indonesian/indonesian_lang.php');

// ---- Migration: all eleven tables in all three schema locations ----
foreach (array(
    'tbl_training_sequences',
    'tbl_trainings',
    'tbl_training_participants',
    'tbl_training_checklist_items',
    'tbl_training_materials',
    'tbl_ticket_sequences',
    'tbl_sla_terms',
    'tbl_warranty_sequences',
    'tbl_warranties',
    'tbl_support_tickets',
    'tbl_ticket_logs',
) as $table) {
    expectTrue(strpos($migration, $table) !== false, "migration defines {$table}");
    expectTrue(strpos($freshSchema, $table) !== false, "fresh schema defines {$table}");
    expectTrue(strpos($installerSchema, $table) !== false, "installer schema defines {$table}");
}

// ---- Enhancement migration: new tables + columns + access matrix ----
foreach (array(
    'tbl_training_logs',
    'tbl_maintenance_schedules',
    'tbl_maintenance_schedule_logs',
    'tbl_maintenance_sequences',
) as $table) {
    expectTrue(strpos($enhancementMigration, $table) !== false, "enhancement migration defines {$table}");
    expectTrue(strpos($freshSchema, $table) !== false, "fresh schema defines {$table}");
    expectTrue(strpos($installerSchema, $table) !== false, "installer schema defines {$table}");
}
expectTrue(strpos($enhancementMigration, '(522, \'maintenance_schedule\'') !== false && strpos($enhancementMigration, "(526, '', 'delete'" ) !== false, 'enhancement migration seeds access matrix 522-526');
expectTrue(strpos($freshSchema, "(522, 'maintenance_schedule'" ) !== false, 'fresh schema seeds access 522');
expectTrue(strpos($installerSchema, "(522, 'maintenance_schedule'" ) !== false, 'installer schema seeds access 522');
expectTrue(strpos($freshSchema, 'customer_id') !== false && strpos($freshSchema, 'project_id') !== false && strpos($freshSchema, 'sales_order_id') !== false && strpos($freshSchema, 'completion_status') !== false && strpos($freshSchema, '`version`') !== false, 'fresh schema carries enhancement columns');
expectTrue(strpos($freshSchema, 'resolution') !== false && strpos($freshSchema, 'sales_invoice_id') !== false, 'fresh schema carries ticket resolution + warranty invoice link');

// ---- Permission matrix + modules ----
expectTrue(strpos($migration, "(492, 'training'") !== false && strpos($migration, "(521, '', 'send'") !== false, 'Training & Maintenance access matrix (492-521) is seeded');
expectTrue(strpos($freshSchema, "(492, 'training'") !== false, 'fresh schema seeds Training access');
expectTrue(strpos($installerSchema, "(492, 'training'") !== false, 'installer schema seeds Training access');
expectTrue(strpos($migration, "VALUES (19, 'training'") !== false, 'migration seeds main module 19 training');
expectTrue(strpos($freshSchema, "VALUES (19, 'training'") !== false, 'fresh schema seeds main module 19');
expectTrue(strpos($installerSchema, "VALUES (19, 'training'") !== false, 'installer schema seeds main module 19');
expectTrue(strpos($migration, "VALUES (20, 'maintenance'") !== false, 'migration seeds main module 20 maintenance');
expectTrue(strpos($freshSchema, "VALUES (20, 'maintenance'") !== false, 'fresh schema seeds main module 20');
expectTrue(strpos($installerSchema, "VALUES (20, 'maintenance'") !== false, 'installer schema seeds main module 20');

// ---- Training model: enhancement (completion, history, calendar) ----
expectTrue(strpos($participantController, "array('Pending', 'Completed', 'Failed'" ) !== false, 'participant completion status is whitelisted in controller');
expectTrue(strpos($trainingModel, 'getUpcomingTrainings') !== false, 'training model queries upcoming trainings for reminders');
expectTrue(strpos($trainingModel, 'tbl_training_logs') !== false && strpos($trainingModel, 'insert(') !== false, 'training history is recorded via tbl_training_logs');
expectTrue(strpos($trainingCalendar, 'Training/details') !== false && strpos($trainingCalendar, 'calendar') !== false, 'training calendar view renders');
expectTrue(strpos($trainingForm, 'name="customer_id"') !== false && strpos($trainingForm, 'name="project_id"') !== false && strpos($trainingForm, 'name="sales_order_id"') !== false, 'training form links customer, project, sales order');
expectTrue(strpos($trainingDetails, 'completion_status') !== false && strpos($trainingDetails, 'Training_participant/updateCompletion') !== false, 'training details expose completion status');
expectTrue(strpos($materialController, 'mp4') !== false || strpos($materialController, 'video') !== false, 'material upload accepts video files');
expectTrue(strpos($trainingModel, "'version' =>") !== false && strpos($trainingModel, 'version') !== false, 'material versioning exists');

// ---- Maintenance model: numbering, atomicity, child CRUD ----
expectTrue(strpos($trainingModel, "return 'TRN-' . \$period . '-' . str_pad(\$next, 6") !== false, 'training number format is TRN-YYYYMM-000001');
expectTrue(strpos($trainingModel, 'tbl_training_sequences') !== false && strpos($trainingModel, 'FOR UPDATE') !== false, 'training number reservation is atomic');
expectTrue(strpos($trainingModel, 'trans_begin()') !== false && strpos($trainingModel, 'trans_commit()') !== false && strpos($trainingModel, 'trans_rollback()') !== false, 'training mutations are transactional');
expectTrue(strpos($trainingModel, 'getParticipants') !== false && strpos($trainingModel, 'insertParticipant') !== false, 'training model manages participants');
expectTrue(strpos($trainingModel, 'attendance_status') !== false, 'participants carry attendance status');
expectTrue(strpos($trainingModel, 'getChecklistItems') !== false && strpos($trainingModel, 'is_checked') !== false, 'training model manages checklist items');
expectTrue(strpos($trainingModel, 'getMaterials') !== false && strpos($trainingModel, 'file_path') !== false, 'training model manages material attachments');

// ---- Maintenance model: tickets, SLA, warranties, reminders ----
expectTrue(strpos($maintenanceModel, "return 'TCK-' . \$period . '-' . str_pad(\$next, 6") !== false, 'ticket number format is TCK-YYYYMM-000001');
expectTrue(strpos($maintenanceModel, "return 'WAR-' . \$period . '-' . str_pad(\$next, 6") !== false, 'warranty number format is WAR-YYYYMM-000001');
expectTrue(strpos($maintenanceModel, "return 'MNT-' . \$period . '-' . str_pad(\$next, 6") !== false, 'maintenance schedule number format is MNT-YYYYMM-000001');
expectTrue(strpos($maintenanceModel, 'getMaintenanceSchedulesByCompanyId') !== false && strpos($maintenanceModel, 'createMaintenanceSchedule') !== false && strpos($maintenanceModel, 'changeMaintenanceStatus') !== false, 'maintenance schedules CRUD exists in model');
expectTrue(strpos($maintenanceModel, 'insertMaintenanceLog') !== false && strpos($maintenanceModel, 'getMaintenanceLogs') !== false, 'maintenance history is recorded and read');
expectTrue(strpos($maintenanceModel, 'getUpcomingTrainingById') !== false, 'maintenance model queries upcoming training for reminders');
expectTrue(strpos($scheduleController, "in_list[Preventive,Corrective]" ) !== false, 'maintenance type is whitelisted in controller');
expectTrue(strpos($maintenanceModel, 'insertTicketLog') !== false && strpos($maintenanceModel, 'getTicketLogs') !== false, 'ticket history is recorded and read');
expectTrue(strpos($maintenanceModel, 'sla_response_due') !== false && strpos($maintenanceModel, 'sla_resolution_due') !== false, 'tickets carry SLA due dates');
expectTrue(strpos($maintenanceModel, 'getSlaTerms') !== false && strpos($maintenanceModel, 'insertSlaTerm') !== false, 'SLA term library is managed');
expectTrue(strpos($maintenanceModel, 'getTicketReminders') !== false && strpos($maintenanceModel, 'getWarrantyExpiryReminders') !== false, 'reminder queries exist');
expectTrue(strpos($maintenanceModel, "'Active'") !== false && strpos($maintenanceModel, 'end_date') !== false, 'warranty expiry window uses Active status');

// ---- Controllers: POST-only, whitelists, permissions ----
expectTrue(strpos($trainingController, "private \$access_controller = '492';") !== false, 'Training controller gates on access 492');
expectTrue(strpos($participantController, "private \$access_controller = '497';") !== false, 'participant controller gates on access 497');
expectTrue(strpos($checklistController, "private \$access_controller = '501';") !== false, 'checklist controller gates on access 501');
expectTrue(strpos($materialController, "private \$access_controller = '505';") !== false, 'material controller gates on access 505');
expectTrue(strpos($ticketController, "private \$access_controller = '509';") !== false, 'ticket controller gates on access 509');
expectTrue(strpos($warrantyController, "private \$access_controller = '514';") !== false, 'warranty controller gates on access 514');
expectTrue(strpos($reminderController, "private \$access_controller = '519';") !== false, 'reminder controller gates on access 519');
expectTrue(strpos($scheduleController, "private \$access_controller = '522';") !== false, 'maintenance schedule controller gates on access 522');
expectTrue(strpos($trainingController, "array('Scheduled', 'In Progress', 'Completed', 'Cancelled')") !== false, 'training status is whitelisted in controller');
expectTrue(strpos($trainingController, "'addEdit' => (\$this->uri->segment(3)) ? 'update' : 'add'") !== false, 'training addEdit maps to update when editing and add when creating');
expectTrue(strpos($ticketController, 'in_list[Low,Normal,High,Critical]') !== false, 'ticket priority is whitelisted');
expectTrue(strpos($ticketController, "array('Open', 'In Progress', 'Resolved', 'Closed')") !== false, 'ticket status is whitelisted');
expectTrue(strpos($ticketController, 'resolution') !== false, 'ticket resolution text is captured');
expectTrue(strpos($warrantyController, "array('Active', 'Expired', 'Claimed')") !== false, 'warranty status is whitelisted');
expectTrue(strpos($participantController, "array('Pending', 'Attended', 'Absent')") !== false, 'attendance status is whitelisted');
expectTrue(strpos($materialController, "do_upload('material_file')") !== false && strpos($materialController, 'encrypt_name') !== false, 'material upload uses CI upload with encrypted names');
expectTrue(strpos($materialController, 'force_download') !== false, 'material download uses force_download');
expectTrue(strpos($reminderController, 'sendEmailOnly') !== false, 'reminders send email via the existing helper');

// ---- Views ----
expectTrue(strpos($trainingList, 'id="datatable"') !== false, 'training list uses DataTable');
expectTrue(strpos($trainingList, 'Training/details') !== false && strpos($trainingList, 'Training/export') !== false, 'training list exposes detail + export');
expectTrue(strpos($trainingForm, 'name="title"') !== false && strpos($trainingForm, 'name="trainer_id"') !== false, 'training form contains title + trainer');
expectTrue(strpos($trainingDetails, 'participantModal') !== false && strpos($trainingDetails, 'checklistModal') !== false && strpos($trainingDetails, 'materialModal') !== false, 'training details contain all three child modals');
expectTrue(strpos($trainingDetails, 'Training_participant/updateAttendance') !== false, 'participant attendance wired');
expectTrue(strpos($trainingDetails, 'Training_checklist/toggle') !== false, 'checklist toggle wired');
expectTrue(strpos($trainingDetails, 'Training_material/download') !== false, 'material download wired');
expectTrue(strpos($ticketList, 'Support_ticket/slaTerms') !== false && strpos($ticketList, 'Support_ticket/export') !== false, 'ticket list exposes SLA terms + export');
expectTrue(strpos($ticketForm, 'name="subject"') !== false && strpos($ticketForm, 'name="priority"') !== false && strpos($ticketForm, 'name="sla_term_id"') !== false, 'ticket form contains subject, priority, SLA');
expectTrue(strpos($ticketDetails, 'ticketStatusModal') !== false && strpos($ticketDetails, '$logs') !== false, 'ticket details contain status modal + history');
expectTrue(strpos($slaTermsView, 'saveSlaTerm') !== false && strpos($slaTermsView, 'editSlaModal') !== false, 'SLA terms view supports add/edit');
expectTrue(strpos($warrantyList, 'Warranty/updateStatus') !== false, 'warranty status change wired');
expectTrue(strpos($warrantyForm, 'name="product_service_id"') !== false && strpos($warrantyForm, 'name="customer_id"') !== false, 'warranty form contains product + customer');
expectTrue(strpos($warrantyForm, 'name="sales_invoice_id"') !== false, 'warranty form links a sales invoice');
expectTrue(strpos($ticketForm, 'name="resolution"') !== false, 'ticket form contains resolution field');
expectTrue(strpos($scheduleList, 'id="datatable"') !== false && strpos($scheduleList, 'Maintenance_schedule/details') !== false, 'maintenance schedule list uses DataTable');
expectTrue(strpos($scheduleForm, 'name="maintenance_type"') !== false && strpos($scheduleForm, 'name="schedule_date"') !== false, 'maintenance schedule form contains type + dates');
expectTrue(strpos($scheduleDetails, 'Maintenance_schedule/updateStatus') !== false && strpos($scheduleDetails, '$logs') !== false, 'maintenance details contain status action + history');
expectTrue(strpos($sidebar, 'data-access="view-522"') !== false && strpos($sidebar, 'Maintenance_schedule/index') !== false, 'sidebar contains Maintenance Schedule menu');
expectTrue(strpos($reminderList, 'sendTicketReminder') !== false && strpos($reminderList, 'sendWarrantyReminder') !== false, 'reminder view exposes ticket + warranty send actions');
expectTrue(strpos($reminderList, 'sendTrainingReminder') !== false && strpos($reminderList, 'sendMaintenanceReminder') !== false, 'reminder view exposes training + maintenance send actions');
expectTrue(strpos($sidebar, 'data-access="view-492"') !== false && strpos($sidebar, 'Training/index') !== false, 'sidebar contains Training menu');
expectTrue(strpos($sidebar, 'data-access="view-509"') !== false && strpos($sidebar, 'Support_ticket/index') !== false, 'sidebar contains Maintenance menu');

// ---- Translation keys (both languages) ----
foreach (array('training', 'trainings', 'add_training', 'trainer', 'participants', 'attendance', 'checklist', 'materials', 'schedule_start', 'location', 'maintenance', 'support_tickets', 'add_ticket', 'priority', 'sla_terms', 'warranties', 'add_warranty', 'maintenance_reminders', 'training_number', 'training_title', 'ticket_number', 'ticket_subject', 'warranty_number', 'product_service', 'sla_name', 'response_hours', 'resolution_hours') as $key) {
    expectTrue(strpos($english, '$lang[\'' . $key . '\']') !== false, "english has {$key}");
    expectTrue(strpos($indonesian, '$lang[\'' . $key . '\']') !== false, "indonesian has {$key}");
}

// ---- No custom CSS in Phase 4.8 views ----
$all_views = $trainingList . $trainingForm . $trainingDetails . $ticketList . $ticketForm . $ticketDetails . $slaTermsView . $warrantyList . $warrantyForm . $reminderList . $scheduleList . $scheduleForm . $scheduleDetails . $trainingCalendar;
expectTrue(strpos($all_views, '<style>') === false, 'Phase 4.8 views introduce no custom CSS');

echo PHP_EOL . "Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
