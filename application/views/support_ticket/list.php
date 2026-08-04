<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="top-left-header"><?php echo lang('support_tickets'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('support_tickets'); ?>" data-id_name="datatable">
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Support_ticket/index">
                <div class="row m-2 align-items-end">
                    <div class="col-sm-12 col-md-4 mb-2">
                        <label><?php echo lang('search'); ?></label>
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search_tickets'); ?>" value="<?php echo escape_output($filters['search']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('status'); ?></label>
                        <select name="status" class="form-control select2">
                            <option value=""><?php echo lang('all_status'); ?></option>
                            <?php foreach (array('Open', 'In Progress', 'Resolved', 'Closed') as $status): ?>
                                <option value="<?php echo escape_output($status); ?>" <?php echo ($filters['status'] === $status) ? 'selected' : ''; ?>><?php echo lang('ticket_status_' . strtolower(str_replace(' ', '_', $status))); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('priority'); ?></label>
                        <select name="priority" class="form-control select2">
                            <option value=""><?php echo lang('all_priority'); ?></option>
                            <?php foreach (array('Low', 'Normal', 'High', 'Critical') as $priority): ?>
                                <option value="<?php echo escape_output($priority); ?>" <?php echo ($filters['priority'] === $priority) ? 'selected' : ''; ?>><?php echo lang('priority_' . strtolower($priority)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-4 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn" data-loading-text="<?php echo lang('processing'); ?>"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Support_ticket/index" class="btn btn-default"><i data-feather="rotate-ccw"></i> <?php echo lang('reset'); ?></a>
                        <a href="<?php echo base_url(); ?>Support_ticket/addEdit" class="btn bg-blue-btn"><i data-feather="plus"></i> <?php echo lang('add_ticket'); ?></a>
                        <a href="<?php echo base_url(); ?>Support_ticket/slaTerms" class="btn btn-secondary ms-auto"><i data-feather="clock"></i> <?php echo lang('sla_terms'); ?></a>
                        <a href="<?php echo base_url(); ?>Support_ticket/export<?php echo array_filter($filters) ? '?' . http_build_query(array_filter($filters)) : ''; ?>" class="btn btn-success">
                            <i data-feather="download"></i> <?php echo lang('export'); ?>
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('ticket_number'); ?></th>
                        <th><?php echo lang('ticket_subject'); ?></th>
                        <th><?php echo lang('priority'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th><?php echo lang('requester'); ?></th>
                        <th><?php echo lang('assignee'); ?></th>
                        <th><?php echo lang('customer'); ?></th>
                        <th><?php echo lang('sla_resolution_due'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $number = count($tickets); ?>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($ticket->ticket_no); ?></b></td>
                            <td><?php echo escape_output($ticket->subject); ?></td>
                            <td><span class="badge sales-document-badge priority-badge-<?php echo escape_output(strtolower($ticket->priority)); ?>"><?php echo lang('priority_' . strtolower($ticket->priority)); ?></span></td>
                            <td><span class="badge sales-document-badge ticket-badge-<?php echo escape_output(strtolower(str_replace(' ', '-', $ticket->status))); ?>"><?php echo lang('ticket_status_' . strtolower(str_replace(' ', '_', $ticket->status))); ?></span></td>
                            <td><?php echo escape_output($ticket->requester_name ?: '-'); ?></td>
                            <td><?php echo escape_output($ticket->assignee_name ?: '-'); ?></td>
                            <td><?php echo escape_output($ticket->customer_name ?: '-'); ?></td>
                            <td><?php echo $ticket->sla_resolution_due ? escape_output(date('d M Y H:i', strtotime($ticket->sla_resolution_due))) : '-'; ?></td>
                            <td>
                                <div class="btn_group_wrap sales-document-actions">
                                    <a class="btn btn-info" href="<?php echo base_url(); ?>Support_ticket/details/<?php echo escape_output($this->custom->encrypt_decrypt($ticket->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('detail'); ?>"><i class="fa fa-eye"></i></a>
                                    <a class="btn btn-warning" href="<?php echo base_url(); ?>Support_ticket/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($ticket->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('edit'); ?>"><i class="far fa-edit"></i></a>
                                    <?php if ($ticket->status !== 'Closed'): ?>
                                        <a class="delete btn btn-danger" href="<?php echo base_url(); ?>Support_ticket/delete/<?php echo escape_output($this->custom->encrypt_decrypt($ticket->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('delete'); ?>"><i class="fa-regular fa-trash-can"></i></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($tickets)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 10, 'title' => lang('no_tickets_title'), 'message' => lang('no_tickets_message'), 'icon' => 'life-buoy')); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
