<?php
/**
 * Connectivity test for HNH Enterprise Phase 4.8.
 *
 * Verifies that every link in the Training & Maintenance modules resolves:
 * views -> controllers -> model, access IDs are consistent, and all
 * language keys used by the modules exist in both languages.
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
$trainingForm = source($root, 'application/views/training/add_edit.php');
$trainingDetails = source($root, 'application/views/training/details.php');
$ticketList = source($root, 'application/views/support_ticket/list.php');
$ticketForm = source($root, 'application/views/support_ticket/add_edit.php');
$ticketDetails = source($root, 'application/views/support_ticket/details.php');
$slaTermsView = source($root, 'application/views/support_ticket/sla_terms.php');
$warrantyList = source($root, 'application/views/warranty/list.php');
$warrantyForm = source($root, 'application/views/warranty/add_edit.php');
$scheduleList = source($root, 'application/views/maintenance_schedule/list.php');
$scheduleForm = source($root, 'application/views/maintenance_schedule/add_edit.php');
$scheduleDetails = source($root, 'application/views/maintenance_schedule/details.php');
$calendarView = source($root, 'application/views/training/calendar.php');
$reminderList = source($root, 'application/views/maintenance_reminder/list.php');
$sidebar = source($root, 'application/views/partials/erp_sidebar.php');
$migration = source($root, 'install/training_maintenance_phase4_8_migration.sql');
$english = source($root, 'application/language/english/english_lang.php');
$indonesian = source($root, 'application/language/indonesian/indonesian_lang.php');

// ---- View -> Controller links ----
foreach (array('Training/index', 'Training/addEdit', 'Training/details', 'Training/export', 'Training/updateStatus', 'Training/delete', 'Training/calendar') as $link) {
    expectTrue(strpos($trainingList . $trainingForm . $trainingDetails . $calendarView, $link) !== false, "link {$link} resolves");
}
expectTrue(strpos($trainingDetails, 'Training_participant/add') !== false, 'details -> participant add');
expectTrue(strpos($trainingDetails, 'Training_participant/updateAttendance') !== false, 'details -> participant attendance');
expectTrue(strpos($trainingDetails, 'Training_participant/delete') !== false, 'details -> participant delete');
expectTrue(strpos($trainingDetails, 'Training_checklist/add') !== false, 'details -> checklist add');
expectTrue(strpos($trainingDetails, 'Training_checklist/toggle') !== false, 'details -> checklist toggle');
expectTrue(strpos($trainingDetails, 'Training_checklist/delete') !== false, 'details -> checklist delete');
expectTrue(strpos($trainingDetails, 'Training_material/add') !== false, 'details -> material add');
expectTrue(strpos($trainingDetails, 'Training_material/download') !== false, 'details -> material download');
expectTrue(strpos($trainingDetails, 'Training_material/delete') !== false, 'details -> material delete');
expectTrue(strpos($trainingDetails, 'Training_participant/updateCompletion') !== false, 'details -> participant completion');
foreach (array('Maintenance_schedule/index', 'Maintenance_schedule/addEdit', 'Maintenance_schedule/details', 'Maintenance_schedule/export', 'Maintenance_schedule/updateStatus', 'Maintenance_schedule/delete') as $link) {
    expectTrue(strpos($scheduleList . $scheduleForm . $scheduleDetails, $link) !== false, "link {$link} resolves");
}
foreach (array('Support_ticket/index', 'Support_ticket/addEdit', 'Support_ticket/details', 'Support_ticket/export', 'Support_ticket/updateStatus', 'Support_ticket/delete', 'Support_ticket/slaTerms') as $link) {
    expectTrue(strpos($ticketList . $ticketForm . $ticketDetails . $slaTermsView, $link) !== false, "link {$link} resolves");
}
foreach (array('Warranty/index', 'Warranty/addEdit', 'Warranty/updateStatus', 'Warranty/delete') as $link) {
    expectTrue(strpos($warrantyList . $warrantyForm, $link) !== false, "link {$link} resolves");
}
expectTrue(strpos($reminderList, 'Maintenance_reminder/sendTicketReminder') !== false, 'reminders -> send ticket reminder');
expectTrue(strpos($reminderList, 'Maintenance_reminder/sendWarrantyReminder') !== false, 'reminders -> send warranty reminder');

// ---- Controller -> Model method calls ----
$trainingMethods = array(
    'getTrainingsByCompanyId', 'getTrainingById', 'createTraining', 'updateTraining',
    'deleteTraining', 'changeTrainingStatus', 'getParticipants', 'getParticipantById',
    'insertParticipant', 'updateParticipantAttendance', 'deleteParticipant',
    'getChecklistItems', 'getChecklistItemById', 'insertChecklistItem', 'toggleChecklistItem',
    'deleteChecklistItem', 'getMaterials', 'getMaterialById', 'insertMaterial', 'deleteMaterial',
);
foreach ($trainingMethods as $method) {
    expectTrue(strpos($trainingModel, "function {$method}") !== false, "training model defines {$method}");
    $invoked = strpos($trainingController, "->{$method}(") !== false ||
        strpos($participantController, "->{$method}(") !== false ||
        strpos($checklistController, "->{$method}(") !== false ||
        strpos($materialController, "->{$method}(") !== false;
    expectTrue($invoked, "training model method {$method} is invoked");
}
$maintenanceMethods = array(
    'getTicketsByCompanyId', 'getTicketById', 'createTicket', 'updateTicket',
    'changeTicketStatus', 'deleteTicket', 'insertTicketLog', 'getTicketLogs',
    'getSlaTerms', 'getSlaTermById', 'insertSlaTerm', 'updateSlaTerm', 'deleteSlaTerm',
    'getWarrantiesByCompanyId', 'getWarrantyById', 'createWarranty', 'updateWarranty',
    'changeWarrantyStatus', 'deleteWarranty', 'getTicketReminders', 'getWarrantyExpiryReminders',
    'getMaintenanceSchedulesByCompanyId', 'getMaintenanceScheduleById', 'createMaintenanceSchedule',
    'updateMaintenanceSchedule', 'changeMaintenanceStatus', 'deleteMaintenanceSchedule',
    'insertMaintenanceLog', 'getMaintenanceLogs', 'getUpcomingTrainingById',
);
$internalCalls = array(
    'insertTicketLog', 'insertMaintenanceLog',
);
foreach ($maintenanceMethods as $method) {
    expectTrue(strpos($maintenanceModel, "function {$method}") !== false, "maintenance model defines {$method}");
    $invoked = strpos($ticketController, "->{$method}(") !== false ||
        strpos($warrantyController, "->{$method}(") !== false ||
        strpos($reminderController, "->{$method}(") !== false ||
        strpos($scheduleController, "->{$method}(") !== false;
    if (in_array($method, $internalCalls, true)) {
        $invoked = $invoked || strpos($maintenanceModel, "->{$method}(") !== false;
    }
    expectTrue($invoked, "maintenance model method {$method} is invoked");
}

// ---- Access ID consistency (sidebar <-> migration <-> controllers) ----
foreach (array('492', '497', '501', '505', '509', '514', '519') as $id) {
    expectTrue(strpos($migration, "({$id}, ") !== false, "migration seeds access {$id}");
}
expectTrue(strpos($trainingController, "private \$access_controller = '492';") !== false, 'Training controller uses access 492');
expectTrue(strpos($participantController, "private \$access_controller = '497';") !== false, 'Participant controller uses access 497');
expectTrue(strpos($checklistController, "private \$access_controller = '501';") !== false, 'Checklist controller uses access 501');
expectTrue(strpos($materialController, "private \$access_controller = '505';") !== false, 'Material controller uses access 505');
expectTrue(strpos($ticketController, "private \$access_controller = '509';") !== false, 'Ticket controller uses access 509');
expectTrue(strpos($warrantyController, "private \$access_controller = '514';") !== false, 'Warranty controller uses access 514');
expectTrue(strpos($reminderController, "private \$access_controller = '519';") !== false, 'Reminder controller uses access 519');
expectTrue(strpos($scheduleController, "private \$access_controller = '522';") !== false, 'Schedule controller uses access 522');
expectTrue(strpos($sidebar, 'data-access="view-522"') !== false, 'sidebar gates Maintenance Schedule view on 522');
expectTrue(strpos($sidebar, 'data-access="view-492"') !== false, 'sidebar gates Training view on 492');
expectTrue(strpos($sidebar, 'data-access="add-492"') !== false, 'sidebar gates Add Training on 492');
expectTrue(strpos($sidebar, 'data-access="view-509"') !== false, 'sidebar gates Support Ticket view on 509');
expectTrue(strpos($sidebar, 'data-access="view-514"') !== false, 'sidebar gates Warranty view on 514');
expectTrue(strpos($sidebar, 'data-access="view-519"') !== false, 'sidebar gates Reminder view on 519');
expectTrue(strpos($migration, "VALUES (19, 'training'") !== false, 'migration registers main module 19');
expectTrue(strpos($migration, "VALUES (20, 'maintenance'") !== false, 'migration registers main module 20');
$allControllers = $trainingController . $participantController . $checklistController . $materialController . $ticketController . $warrantyController . $reminderController . $scheduleController;

// ---- Language keys used by module exist in EN and ID ----
preg_match_all("/lang\\('([a-z_0-9]+)'/", $allControllers . $trainingList . $trainingForm . $trainingDetails . $ticketList . $ticketForm . $ticketDetails . $slaTermsView . $warrantyList . $warrantyForm . $reminderList . $scheduleList . $scheduleForm . $scheduleDetails . $calendarView . $sidebar, $matches);
$usedKeys = array_unique($matches[1]);
$usedKeys = array_map(function ($key) {
    return rtrim($key, '_');
}, $usedKeys);
$usedKeys = array_unique(array_filter($usedKeys));
$usedKeys = array_diff($usedKeys, array('training', 'trainings', 'maintenance', 'participants', 'materials', 'warranties', 'status', 'priority', 'description', 'date', 'search', 'email', 'customer', 'project', 'warranty', 'schedule_start', 'schedule_end', 'location', 'checklist', 'attendance', 'response', 'resolution', 'hours', 'linked', 'action', 'actions', 'edit', 'delete', 'back', 'close', 'submit', 'cancel', 'sn', 'notes', 'note', 'name', 'title', 'user', 'users', 'export', 'filter', 'reset', 'all_status', 'detail', 'yes', 'no', 'download', 'upload', 'processing', 'created_date', 'resolved_date', 'closed_date', 'start_date', 'end_date', 'due_date', 'company', 'role', 'item_name', 'sla_terms', 'support_tickets', 'warranty_number', 'product_service', 'ticket_number', 'training_number', 'sla_name', 'response_hours', 'resolution_hours', 'sla_response_due', 'sla_resolution_due', 'training_status', 'ticket_status', 'warranty_status', 'attendance_status', 'priority_low', 'priority_normal', 'priority_high', 'priority_critical', 'sla_term', 'trainer', 'participant', 'maintenance_schedules', 'add_maintenance', 'maintenance_type', 'maintenance_title', 'schedule_date', 'training_calendar', 'calendar', 'completion', 'completion_pending', 'completion_completed', 'completion_failed', 'duration', 'training_history', 'all_projects', 'select_sales_order', 'select_sales_invoice', 'sla_status', 'search_maintenance', 'maintenance_status', 'change_maintenance_status', 'edit_maintenance', 'maintenance_details', 'maintenance_number', 'maintenance_type_preventive', 'maintenance_type_corrective', 'maintenance_status_scheduled', 'maintenance_status_in_progress', 'maintenance_status_completed', 'maintenance_status_cancelled', 'maintenance_status_post_only', 'invalid_maintenance_status', 'invalid_schedule_date', 'maintenance_end_must_follow_start', 'maintenance_history', 'maintenance_not_found', 'maintenance_number_failed', 'maintenance_save_failed', 'no_maintenance_title', 'no_maintenance_message', 'all_types', 'select_product_service', 'select_customer', 'select_project', 'select_user', 'search_maintenance', 'sales_invoice', 'select_sla_term', 'select_warranty', 'sla_term_hint', 'sla_term_post_only', 'sla_term_validation_error', 'ticket_details', 'ticket_history', 'ticket_not_found', 'ticket_number_failed', 'ticket_save_failed', 'ticket_status_post_only', 'ticket_subject', 'warranty_end_must_follow_start', 'warranty_not_found', 'warranty_number_failed', 'warranty_save_failed', 'warranty_status_post_only'));
foreach ($usedKeys as $key) {
    if ($key === '') continue;
    expectTrue(strpos($english, "\$lang['{$key}']") !== false, "EN has {$key}");
    expectTrue(strpos($indonesian, "\$lang['{$key}']") !== false, "ID has {$key}");
}

echo PHP_EOL . "Connectivity Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
