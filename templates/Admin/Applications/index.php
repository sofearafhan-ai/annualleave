<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Application> $applications
 */
	use Cake\Routing\Router;
	echo $this->Html->css('select2/css/select2.css');
	echo $this->Html->script('select2/js/select2.full.min.js');
	echo $this->Html->css('jquery.datetimepicker.min.css');
	echo $this->Html->script('jquery.datetimepicker.full.js');
	echo $this->Html->script('https://cdn.jsdelivr.net/npm/apexcharts');
	echo $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js');
	$c_name = $this->request->getParam('controller');
	echo $this->Html->script('bootstrapModal', ['block' => 'scriptBottom']);
?>
<!--Header-->
<div class="row text-body-secondary">
	<div class="col-10">
		<h1 class="my-0 page_title"><?php echo $title; ?></h1>
		<h6 class="sub_title text-body-secondary"><?php echo $system_name; ?></h6>
	</div>
	<div class="col-2 text-end">
		<div class="dropdown mx-3 mt-2">
			<button class="btn p-0 border-0" type="button" id="orederStatistics" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="fa-solid fa-bars text-primary"></i>
			</button>
				<div class="dropdown-menu dropdown-menu-end" aria-labelledby="orederStatistics">
							<li><?= $this->Html->link(__('<i class="fa-solid fa-plus"></i> New Application'), ['action' => 'add'], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
							</div>
		</div>
</div>
</div>
<div class="line mb-4"></div>

<div class="col-md-12">
<div class="card bg-body-tertiary border-0 shadow mb-4">
	<div class="card-body">
		<div class="card-title mb-0">Search</div>
			<div class="line mb-3"></div>
			<?php echo $this->Form->create(null, ['valueSources' => 'query', 'url' => ['controller' => 'Applications','action' => 'index']]); ?>
				<fieldset>
					<div class="mb-1"><?php echo $this->Form->control('id',['required' => false]); ?></div>
				</fieldset>
		<div class="text-end">
			<?php 
				if (!empty($_isSearch)) {
					echo ' ';
					echo $this->Html->link(__('Reset'), ['action' => 'index', '?' => array_intersect_key($this->request->getQuery(), array_flip(['sort', 'direction']))], ['class' => 'btn btn-outline-warning btn-sm']);
				}
				echo '&nbsp;&nbsp;';
				echo $this->Form->button(__('Search'), ['class' => 'btn btn-outline-primary btn-sm']);
			?>
			<?= $this->Form->end() ?>
		</div>
</div>
	</div>
</div>
</div>
<div class="row">
	<div class="col-md-12">

    <div class="card bg-body-tertiary border-0 shadow mb-4">
	<div class="card-body">

	<div class="card-title mb-0">Applications List</div>
			<div class="line mb-3"></div>

	<div class="table-responsive">
        <table class="table table-striped table-bordered table-hover align-middle">
            <thead class="text-center">
			
		<?php
			$page = $this->Paginator->counter('{{page}}');
			$limit = 10; 
			$counter = ($page * $limit) - $limit + 1;
		?>
                <tr>
					<th style="width: 5%;">No</th>
                    <th style="width: 10%;"><?= $this->Paginator->sort('user_id') ?></th>
                    <th style="width: 15%;"><?= $this->Paginator->sort('category') ?></th>
                    <th style="width: 10%;"><?= $this->Paginator->sort('start_date') ?></th>
                    <th style="width: 10%;"><?= $this->Paginator->sort('end_date') ?></th>
                    <th style="width: 5%;"><?= $this->Paginator->sort('total_date') ?></th>
                    <th style="width: 10%;"><?= $this->Paginator->sort('application_date') ?></th>
                    <th style="width: 10%;"><?= $this->Paginator->sort('reason') ?></th>
                    <th style="width: 10%;"><?= $this->Paginator->sort('status') ?></th>
                    <th style="width: 15%;" class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody id="applicationsList" class="text-center">
                <?php foreach ($applications as $application): ?>
                <tr>
				<td><?php echo $counter++ ?></td>
                    <td><?= $application->hasValue('user') ? $this->Html->link($application->user->fullname, ['controller' => 'Users', 'action' => 'view', $application->user->id]) : '' ?></td>
                    <td><?= h($application->category) ?></td>
                    <td><?= date('M d, Y', strtotime($application->start_date)) ?></td>
                    <td><?= date('M d, Y', strtotime($application->end_date)) ?></td>
                    <td><?= $this->Number->format($application->total_date) ?></td>
                    <td><?= date('M d, Y', strtotime($application->application_date)) ?></td>
                    <td><?= h($application->reason) ?></td>
                    <td>
						<?php if ($application->status == 0){
							echo '<span class="badge bg-warning">Pending</span>';
						}elseif ($application->status == 1){
							echo '<span class="badge bg-success">Approved</span>';
						}elseif ($application->status == 2){
							echo '<span class="badge bg-danger">Rejected</span>';
						}else 
							echo '<span class="badge bg-danger">Error</span>';
						?>
						</td>
					<td class="actions text-center">
						<div class="btn-group shadow" role="group" aria-label="Basic example">
							<?= $this->Html->link(__('<i class="far fa-folder-open"></i>'), ['action' => 'view', $application->id], ['class' => 'btn btn-outline-primary btn-xs', 'escapeTitle' => false]) ?>
							<?= $this->Html->link(__('<i class="fa-regular fa-pen-to-square"></i>'), ['action' => 'edit', $application->id], ['class' => 'btn btn-outline-warning btn-xs', 'escapeTitle' => false]) ?>
							<?php $this->Form->setTemplates([
								'confirmJs' => 'addToModal("{{formName}}"); return false;'
							]); ?>
							<?= $this->Form->postLink(
								__('<i class="fa-regular fa-trash-can"></i>'),
								['action' => 'delete', $application->id],
								[
									'confirm' => __('Are you sure you want to delete Applications: "{0}"?', $application->id),
									'title' => __('Delete'),
									'class' => 'btn btn-outline-danger btn-xs',
									'escapeTitle' => false,
									'data-bs-toggle' => "modal",
									'data-bs-target' => "#bootstrapModal"
								]
							) ?>
						</div>
					</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<div aria-label="Page navigation" class="mt-3 px-2">
    <ul class="pagination justify-content-end flex-wrap">
        <?= $this->Paginator->first('<< ' . __('First')) ?>
        <?= $this->Paginator->prev('< ' . __('Previous')) ?>
        <?= $this->Paginator->numbers(['before' => '', 'after' => '']) ?>
        <?= $this->Paginator->next(__('Next') . ' >') ?>
        <?= $this->Paginator->last(__('Last') . ' >>') ?>
    </ul>
    <div class="text-end"><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></div>
					</div>
				</div>
			</div>
		</div>

<div class="modal" id="bootstrapModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fa-regular fa-circle-xmark fa-6x text-danger mb-3"></i>
                <p id="confirmMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="ok">OK</button>
            </div>
        </div>
    </div>
</div>