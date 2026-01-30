<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Application $application
 * @var string[]|\Cake\Collection\CollectionInterface $users
 */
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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $application->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $application->id), 'class' => 'dropdown-item', 'escapeTitle' => false]
            ) ?>
            <?= $this->Html->link(__('List Applications'), ['action' => 'index'], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?>
				</div>
		</div>
    </div>
</div>
<div class="line mb-4"></div>
<!--/Header-->

<div class="card rounded-0 mb-3 bg-body-tertiary border-0 shadow">
    <div class="card-body text-body-secondary">
            <?= $this->Form->create($application) ?>
            <fieldset>
                <legend><?= __('Edit Application') ?></legend>
                
                    <?php echo $this->Form->control('category', [
                        'options' =>[
                            'Annual leave' => 'Annual leave',
                            'Emegency leave' => 'Emengency leave',
                            'Maternity leave' => 'Maternity leave',
                            'Medical leave'  => 'Medical leave',
                            'Compassionate' => 'Compassionate',
                            'Unpaid leave' => 'Unpaid leave',
                            'Study leave' => 'Study leave',
                            'Public leave' => 'Public leave',
                            'Half day' => 'Half day',
                            'Common illness' => 'Common illness',
                            'Headache' => 'Headache',
                            'Stomach Ache' => 'Stomach Ache',
                            'Dental Issue' => 'Dental Issue',
                            'Eye Infection' => 'Eye Infection',
                            'Minor Physical Injury' => 'Minor Physical Injury',
                            'Chronis Illness' => 'Chronis Illnes',
                        ],
                        'empty' => 'Selected category',
                        'class' => 'form-select',
                        'Label' => 'Category'
                        ]); ?>
                    <div class="row">
                        <div class="col-md-6"><?php echo $this->Form->control('start_date'); ?></div>
                        <div class="col-md-6"><?php echo $this->Form->control('end_date'); ?></div>
                    </div>
                    <?php echo $this->Form->control('total_date'); ?>
                    <?php echo $this->Form->control('application_date', ['value'=> date ('Y-m-d'),'readonly'=>true]); ?>
                    <?php echo $this->Form->control('reason'); ?>
                    <?php echo $this->Form->control('status'); ?>
               
            </fieldset>
				<div class="text-end">
				  <?= $this->Form->button('Reset', ['type' => 'reset', 'class' => 'btn btn-outline-warning']); ?>
				  <?= $this->Form->button(__('Submit'),['type' => 'submit', 'class' => 'btn btn-outline-primary']) ?>
                </div>
        <?= $this->Form->end() ?>
    </div>
</div>