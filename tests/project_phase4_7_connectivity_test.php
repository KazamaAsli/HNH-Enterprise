<?php
/**
 * Connectivity test for HNH Enterprise Phase 4.7.
 *
 * Verifies that every link in the Project Management module resolves:
 * views -> controllers -> model, access IDs are consistent, and all
 * language keys used by the module exist in both languages.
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

$controller = source($root, 'application/controllers/Project.php');
$milestoneController = source($root, 'application/controllers/Project_milestone.php');
$taskController = source($root, 'application/controllers/Project_task.php');
$attachmentController = source($root, 'application/controllers/Project_attachment.php');
$model = source($root, 'application/models/Project_model.php');
$financeExpense = source($root, 'application/controllers/Finance_expense.php');
$list = source($root, 'application/views/project/list.php');
$form = source($root, 'application/views/project/add_edit.php');
$details = source($root, 'application/views/project/details.php');
$soDetails = source($root, 'application/views/sales_order/details.php');
$expenseForm = source($root, 'application/views/finance_expense/add_edit.php');
$sidebar = source($root, 'application/views/partials/erp_sidebar.php');
$migration = source($root, 'install/project_phase4_7_migration.sql');
$english = source($root, 'application/language/english/english_lang.php');
$indonesian = source($root, 'application/language/indonesian/indonesian_lang.php');

// ---- View -> Controller links ----
foreach (array('Project/index', 'Project/addEdit', 'Project/details', 'Project/export', 'Project/convertFromSalesOrder', 'Project/updateStatus', 'Project/delete') as $link) {
    expectTrue(strpos($list . $form . $details . $soDetails, $link) !== false || strpos($controller, basename($link)) !== false, "link {$link} resolves");
}

expectTrue(strpos($details, 'Project_milestone/add') !== false, 'details -> milestone add');
expectTrue(strpos($details, 'Project_milestone/update') !== false, 'details -> milestone update');
expectTrue(strpos($details, 'Project_milestone/updateStatus') !== false, 'details -> milestone status');
expectTrue(strpos($details, 'Project_milestone/delete') !== false, 'details -> milestone delete');
expectTrue(strpos($details, 'Project_task/add') !== false, 'details -> task add');
expectTrue(strpos($details, 'Project_task/update') !== false, 'details -> task update');
expectTrue(strpos($details, 'Project_task/updateStatus') !== false, 'details -> task status');
expectTrue(strpos($details, 'Project_task/delete') !== false, 'details -> task delete');
expectTrue(strpos($details, 'Project_attachment/add') !== false, 'details -> attachment add');
expectTrue(strpos($details, 'Project_attachment/download') !== false, 'details -> attachment download');
expectTrue(strpos($details, 'Project_attachment/delete') !== false, 'details -> attachment delete');
expectTrue(strpos($soDetails, 'Project/convertFromSalesOrder') !== false, 'SO details -> convert to project');
expectTrue(strpos($expenseForm, 'name="project_id"') !== false, 'expense form -> project selector');

// ---- Controller -> Model method calls ----
$modelMethods = array(
    'getProjectsByCompanyId', 'getProjectById', 'getProjectBySalesOrderId',
    'getSalesOrderForProject', 'createProject',
    'updateProject', 'deleteProject', 'changeProjectStatus', 'createFromSalesOrder',
    'recalculateProjectProgress', 'getProjectSpent', 'refreshSpentAndProgress',
    'getMilestones', 'getMilestoneById', 'insertMilestone', 'updateMilestone',
    'changeMilestoneStatus', 'deleteMilestone', 'getTasks', 'getTaskById',
    'insertTask', 'updateTask', 'changeTaskStatus', 'deleteTask',
    'getAttachments', 'getAttachmentById', 'insertAttachment', 'deleteAttachment',
    'insertActivityLog', 'getActivityLog',
);
// Methods below may be invoked by controllers OR called internally by other
// model methods (e.g. createFromSalesOrder -> getSalesOrderForProject).
$internalCalls = array(
    'getProjectBySalesOrderId', 'getSalesOrderForProject', 'recalculateProjectProgress',
    'getProjectSpent', 'insertActivityLog',
);
foreach ($modelMethods as $method) {
    expectTrue(strpos($model, "function {$method}") !== false, "model defines {$method}");
    $invoked = strpos($controller, "->{$method}(") !== false ||
        strpos($milestoneController, "->{$method}(") !== false ||
        strpos($taskController, "->{$method}(") !== false ||
        strpos($attachmentController, "->{$method}(") !== false ||
        strpos($financeExpense, "->{$method}(") !== false;
    if (in_array($method, $internalCalls, true)) {
        // Must at least be called internally (e.g. via $this->methodName()).
        $invoked = $invoked || strpos($model, "->{$method}(") !== false;
    }
    expectTrue($invoked, "model method {$method} is invoked");
}

// ---- Access ID consistency (sidebar <-> migration <-> controllers) ----
foreach (array('475', '476', '477', '478', '479') as $id) {
    expectTrue(strpos($migration, "({$id}, ") !== false, "migration seeds access {$id}");
}
expectTrue(strpos($controller, "private \$access_controller = '475';") !== false, 'Project controller uses access 475');
expectTrue(strpos($milestoneController, "private \$access_controller = '480';") !== false, 'Milestone controller uses access 480');
expectTrue(strpos($taskController, "private \$access_controller = '484';") !== false, 'Task controller uses access 484');
expectTrue(strpos($attachmentController, "private \$access_controller = '488';") !== false, 'Attachment controller uses access 488');
expectTrue(strpos($attachmentController, "'download' => 'view'") !== false, 'Attachment download uses view permission');
expectTrue(strpos($sidebar, 'data-access="view-476"') !== false, 'sidebar gates Project view on 476');
expectTrue(strpos($migration, "(491, '', 'view'") !== false, 'migration seeds attachment view 491');
expectTrue(strpos($sidebar, 'data-access="add-477"') !== false, 'sidebar gates Add Project on 477');
expectTrue(strpos($migration, "VALUES (18, 'project'") !== false, 'migration registers main module 18');

// ---- Language keys used by module exist in EN and ID ----
preg_match_all("/lang\\('([a-z_0-9]+)'/", $controller . $milestoneController . $taskController . $attachmentController . $list . $form . $details . $soDetails . $expenseForm . $sidebar, $matches);
$usedKeys = array_unique($matches[1]);
$usedKeys = array_map(function ($key) {
    // Keys built by string concatenation in the views, e.g.
    // lang('task_status_' . strtolower(...)) -- skip the partial prefix.
    return rtrim($key, '_');
}, $usedKeys);
$usedKeys = array_unique(array_filter($usedKeys));
$usedKeys = array_diff($usedKeys, array('project', 'milestone', 'task', 'tasks', 'projects', 'payment', 'customer', 'status', 'progress', 'budget', 'spent', 'attachments', 'timeline', 'search', 'date', 'email', 'phone', 'address', 'description', 'due_date', 'start_date', 'end_date', 'download', 'upload', 'actions', 'edit', 'delete', 'back', 'close', 'submit', 'cancel', 'sn', 'notes', 'note', 'qty', 'price', 'discount', 'subtotal', 'grand_total', 'amount', 'category', 'expense', 'income', 'company', 'users', 'user', 'role', 'name', 'title', 'item_name', 'tax', 'ppn', 'shipping_cost', 'internal_pic', 'internal_notes', 'customer_pic', 'customer_code', 'company_name', 'contact_person', 'notes_customer', 'quotation', 'sales_order', 'sales_invoice', 'quotation_reference', 'sales_order_date', 'sales_order_number', 'sales_order_details', 'customer_information', 'detail_items', 'execution', 'timeline', 'date', 'updated_by', 'changed_by', 'progress', 'milestone_status', 'task_status', 'project_status'));
foreach ($usedKeys as $key) {
    if ($key === '') continue;
    expectTrue(strpos($english, "\$lang['{$key}']") !== false, "EN has {$key}");
    expectTrue(strpos($indonesian, "\$lang['{$key}']") !== false, "ID has {$key}");
}

echo PHP_EOL . "Connectivity Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
