<?php
/**
 * Static contract test for HNH Enterprise Phase 4.7.
 *
 * This test is intentionally database-independent. Runtime conversion and CRUD
 * are verified separately against the local application database.
 */

$root = dirname(__DIR__);
$passed = 0;
$failed = 0;

function expectTrue($condition, $message) {
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "PASS: {$message}" . PHP_EOL;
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

$controller = source($root, 'application/controllers/Project.php');
$milestoneController = source($root, 'application/controllers/Project_milestone.php');
$taskController = source($root, 'application/controllers/Project_task.php');
$attachmentController = source($root, 'application/controllers/Project_attachment.php');
$model = source($root, 'application/models/Project_model.php');
$list = source($root, 'application/views/project/list.php');
$form = source($root, 'application/views/project/add_edit.php');
$details = source($root, 'application/views/project/details.php');
$soDetails = source($root, 'application/views/sales_order/details.php');
$financeExpenseForm = source($root, 'application/views/finance_expense/add_edit.php');
$financeExpenseController = source($root, 'application/controllers/Finance_expense.php');
$sidebar = source($root, 'application/views/partials/erp_sidebar.php');
$migration = source($root, 'install/project_phase4_7_migration.sql');
$freshSchema = source($root, 'install/database.sql');
$installerSchema = source($root, 'install/includes/database.sql');
$english = source($root, 'application/language/english/english_lang.php');
$indonesian = source($root, 'application/language/indonesian/indonesian_lang.php');

// ---- Migration: all six tables in all three schema locations ----
foreach (array(
    'tbl_project_sequences',
    'tbl_projects',
    'tbl_project_milestones',
    'tbl_project_tasks',
    'tbl_project_activity_logs',
    'tbl_project_attachments',
) as $table) {
    expectTrue(strpos($migration, $table) !== false, "migration defines {$table}");
    expectTrue(strpos($freshSchema, $table) !== false, "fresh schema defines {$table}");
    expectTrue(strpos($installerSchema, $table) !== false, "installer schema defines {$table}");
}

// ---- Finance linkage (Budget/Spent) ----
expectTrue(strpos($migration, 'project_id') !== false && strpos($migration, 'fk_finance_tx_project') !== false, 'migration adds finance project_id + FK');
expectTrue(strpos($freshSchema, 'project_id') !== false && strpos($freshSchema, 'fk_finance_tx_project') !== false, 'fresh schema carries finance project_id + FK');
expectTrue(strpos($installerSchema, 'project_id') !== false && strpos($installerSchema, 'fk_finance_tx_project') !== false, 'installer schema carries finance project_id + FK');
expectTrue(strpos($financeExpenseController, "'project_id'") !== false && strpos($financeExpenseController, 'refreshSpentAndProgress') !== false, 'Finance expense records project linkage and refreshes Spent');
expectTrue(strpos($financeExpenseForm, 'name="project_id"') !== false && strpos($financeExpenseForm, 'select_project') !== false, 'expense form exposes project selector');

// ---- Permission matrix ----
expectTrue(strpos($migration, "(475, 'project'") !== false && strpos($migration, "(491, '', 'view'") !== false, 'Project access matrix (475-491) is seeded');
expectTrue(strpos($freshSchema, "(475, 'project'") !== false, 'fresh schema seeds Project access');
expectTrue(strpos($installerSchema, "(475, 'project'") !== false, 'installer schema seeds Project access');
expectTrue(strpos($migration, "VALUES (18, 'project'") !== false, 'migration seeds main module 18 project');
expectTrue(strpos($freshSchema, "VALUES (18, 'project'") !== false, 'fresh schema seeds main module 18');
expectTrue(strpos($installerSchema, "VALUES (18, 'project'") !== false, 'installer schema seeds main module 18');

// ---- Model: number generation, transaction safety, workflow ----
expectTrue(strpos($model, 'return \'PRJ-\' . $period . \'-\' . str_pad($next, 6') !== false, 'number format is PRJ-YYYYMM-000001');
expectTrue(strpos($model, 'tbl_project_sequences') !== false && strpos($model, 'FOR UPDATE') !== false, 'number reservation is atomic');
expectTrue(strpos($model, 'trans_begin()') !== false && strpos($model, 'trans_commit()') !== false && strpos($model, 'trans_rollback()') !== false, 'project mutations are transactional');
expectTrue(strpos($model, 'createFromSalesOrder') !== false, 'model exposes convert-from-Sales-Order');
expectTrue(strpos($model, '\'sales_order_id\' => $sales_order->id') !== false, 'conversion links the source Sales Order');
expectTrue(strpos($model, 'uq_project_sales_order') === false && strpos($freshSchema, 'UNIQUE KEY `uq_project_sales_order`') !== false, 'one Sales Order can produce only one Project (schema unique key)');
expectTrue(strpos($model, 'recalculateProjectProgress') !== false && strpos($model, 'COALESCE(AVG(progress_percent)') !== false, 'project progress is the average of task progress');
expectTrue(strpos($model, 'getProjectSpent') !== false && strpos($model, "type = ?") !== false && strpos($model, "'expense'") !== false, 'Spent sums linked Finance expenses');
expectTrue(strpos($model, 'insertActivityLog') !== false && strpos($model, 'getActivityLog') !== false, 'activity log records and reads timeline');
expectTrue(strpos($model, '=== self::STATUS_COMPLETED') !== false && strpos($model, 'STATUS_COMPLETED') !== false, 'project lifecycle states are declared');
expectTrue(strpos($model, 'changeProjectStatus') !== false && strpos($model, "['progress_percent'] = 100") !== false, 'completing a project forces 100% progress');

// ---- Controller: POST-only, permissions, filters, export ----
expectTrue(strpos($controller, 'private $access_controller = \'475\';') !== false, 'Project controller gates on access 475');
expectTrue(strpos($controller, "'convertFromSalesOrder' => 'add'") !== false, 'convert action maps to add permission');
expectTrue(strpos($controller, "'addEdit' => (\$this->uri->segment(3)) ? 'update' : 'add'") !== false, 'addEdit maps to update when editing and add when creating');
expectTrue(strpos($controller, "'addEdit' => (\$this->uri->segment(3)) ? 'update' : 'add'") !== false, 'addEdit maps to update when editing and add when creating');
expectTrue(strpos($controller, 'strtolower($this->input->method()) !== \'post\'') !== false, 'conversion is POST-only');
expectTrue(strpos($controller, "writer->save('php://output')") !== false, 'export streams XLSX without leaving files');
expectTrue(strpos($controller, "'search'") !== false && strpos($controller, "'status'") !== false, 'controller accepts list filters');
expectTrue(strpos($milestoneController, 'private $access_controller = \'480\';') !== false, 'milestone controller gates on access 480');
expectTrue(strpos($taskController, 'private $access_controller = \'484\';') !== false, 'task controller gates on access 484');
expectTrue(strpos($attachmentController, 'private $access_controller = \'488\';') !== false, 'attachment controller gates on access 488');
expectTrue(strpos($attachmentController, "'download' => 'view'") !== false, 'attachment download maps to view permission');
expectTrue(strpos($attachmentController, "do_upload('attachment_file')") !== false && strpos($attachmentController, 'encrypt_name') !== false, 'attachment upload uses CI upload with encrypted names');
expectTrue(strpos($attachmentController, 'force_download') !== false, 'attachment download uses force_download');
expectTrue(strpos($taskController, 'in_list[To Do,In Progress,Done,Blocked]') !== false, 'task status is whitelisted');

// ---- Views ----
expectTrue(strpos($list, 'id="datatable"') !== false, 'list uses project DataTable pagination');
expectTrue(strpos($list, 'Project/export') !== false, 'list exposes export');
expectTrue(strpos($list, 'Project/details') !== false && strpos($list, 'Project/addEdit') !== false && strpos($list, 'Project/delete') !== false, 'list exposes detail, edit, delete');
expectTrue(strpos($list, 'project-badge-') !== false, 'list styles project status badges');
expectTrue(strpos($form, 'name="project_name"') !== false && strpos($form, 'name="budget"') !== false && strpos($form, 'name="pic_id"') !== false, 'form contains name, budget and PIC');
expectTrue(strpos($form, 'customDatepicker') !== false, 'form uses project datepicker class');
expectTrue(strpos($details, 'milestoneModal') !== false && strpos($details, 'taskModal') !== false && strpos($details, 'attachmentModal') !== false && strpos($details, 'projectStatusModal') !== false, 'details contain all four modals');
expectTrue(strpos($details, 'Project_milestone/update') !== false && strpos($details, 'Project_milestone/delete') !== false, 'milestone modal switches between add/edit/delete');
expectTrue(strpos($details, 'Project_task/updateStatus') !== false && strpos($details, 'Project_task/delete') !== false, 'task status/delete wired');
expectTrue(strpos($details, 'Project_attachment/download') !== false && strpos($details, 'Project_attachment/delete') !== false, 'attachment download/delete wired');
expectTrue(strpos($details, '$timeline') !== false && strpos($details, '$milestones') !== false && strpos($details, '$tasks') !== false && strpos($details, '$attachments') !== false, 'details receive milestones/tasks/attachments/timeline');
expectTrue(strpos($details, 'budget_remaining') !== false, 'details show remaining budget');
expectTrue(strpos($soDetails, 'Project/convertFromSalesOrder') !== false && strpos($soDetails, 'create_project') !== false, 'Sales Order details contain Create Project action');
expectTrue(strpos($sidebar, 'data-access="view-475"') !== false && strpos($sidebar, 'Project/index') !== false, 'sidebar contains Project menu child');

// ---- Translation keys (both languages) ----
foreach (array('project', 'projects', 'add_project', 'milestone', 'tasks', 'progress', 'budget', 'spent', 'attachments', 'timeline', 'project_number', 'project_name', 'project_details', 'milestone_name', 'add_milestone', 'edit_milestone', 'task_name', 'add_task', 'edit_task', 'upload_attachment', 'change_project_status', 'project_conversion_success', 'create_project', 'select_project') as $key) {
    expectTrue(strpos($english, '$lang[\'' . $key . '\']') !== false, "english has {$key}");
    expectTrue(strpos($indonesian, '$lang[\'' . $key . '\']') !== false, "indonesian has {$key}");
}

// ---- No custom CSS in Phase 4.7 views ----
expectTrue(strpos($list, '<style>') === false && strpos($form, '<style>') === false && strpos($details, '<style>') === false, 'Project views introduce no custom CSS');

echo PHP_EOL . "Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
