<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Application $application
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
							<li><?= $this->Html->link(__('Edit Application'), ['action' => 'edit', $application->id], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
				<li><?= $this->Form->postLink(__('Delete Application'), ['action' => 'delete', $application->id], ['confirm' => __('Are you sure you want to delete # {0}?', $application->id), 'class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
				<li><hr class="dropdown-divider"></li>
				<li><?= $this->Html->link(__('List Applications'), ['action' => 'index'], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
				<li><?= $this->Html->link(__('New Application'), ['action' => 'add'], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
							</div>
		</div>
    </div>
</div>
<div class="line mb-4"></div>
<!--/Header-->

<div class="row">
	<div class="col-md-9">
		<div class="card rounded-0 mb-3 bg-body-tertiary border-0 shadow">
			<div class="card-body text-body-secondary">
           
            <style>
                .top {
                    width: 100%;
                    margin: auto;
                }
                .one {
                    width: 70%;
                    height: 25px;
                    background: #b2cf4a;
                    float: left;
                }
                .two {
                    margin-left: 15%;
                    height: 25px;
                    background: #53db97;
                }
                .capital {
                    text-transform: uppercase;
                }
                .justify {
                    text-align: justify;
                }
            </style>

                 <section class="top">
                    <div class="one"></div>
                    <div class="two"></div>
                </section>

                <div class="text-end my-4 me-5">
                    <?php echo $this->Html->image('../img/surat/logo.png',['width'=>'180px']) ?>
                </div>

                <hr />

                <table width = "100%">
                <tr>
                    <td width = "75%" class = "text-end">Letter &nbsp;: &nbsp; </td>
                <td>
                <?php if ($application->status == 0){
                    echo '-';
                } elseif ($application->status == 1){
                    echo $application->ref_no;
                } else
                    echo 'Rejected';
                ?>
                </td>
                </tr>
                <tr>
                <td class = "text-end">Date &nbsp;: &nbsp;</td>
                <td>
                <?php if ($application->status == 0){
                    echo '-';
                } elseif ($application->status == 1){
                    echo date('d F Y', strtotime($application->modified));
                } else
                    echo 'Rejected';
                ?>
                </td>
                </tr>
                </table>
                <br />
                <strong>ANNUAL LEAVE APPLICATION</strong>
                <br /><br />
                        <table class = "table table-bordered table-sm capital table_transparent">
                            <tr>
                                <td>ID</td>
                                <td>:</td>
                                <td><?= h($application->user->fullname) ?></td>
                            </tr>
                            <tr>
                                <td>APPLICATION ID</td>
                                <td>:</td>
                                <td><?= $this->Number->format($application->id) ?></td>
                            </tr>
                            <tr>
                                <td>CATEGORY</td>
                                <td>:</td>
                                <td><?= h($application->category) ?></td>
                            </tr>
                            <tr>
                                <td>START DATE</td>
                                <td>:</td>
                                <td><?php echo date('d F Y', strtotime($application->start_date)) ?></td>
                            </tr>
                            <tr>
                                <td>END DATE</td>
                                <td>:</td>
                                <td><?php echo date('d F Y', strtotime($application->end_date)) ?></td>
                            </tr>
                            <tr>
                                <td>TOTAL DATE</td>
                                <td>:</td>
                                <td><?= $this->Number->format($application->total_date) ?></td>
                            </tr>
                            <tr>
                                <td>REASON</td>
                                <td>:</td>
                                <td><?= h($application->reason) ?></td>
                            </tr>
                        </table>

                <br />

                <div class = "justify">
                    This is to formally inform that <?= h($application->user->fullname) ?> has submitted a leave application under the category of <?= h($application->category) ?> for a total of <?= $this->Number->format($application->total_date) ?> day(s), starting from <strong><?php echo date('d F Y', strtotime($application->start_date)) ?></strong> to <strong><?php echo date('d F Y', strtotime($application->end_date)) ?></strong>, due to <?= h($application->reason) ?>.
                <br /><br />
                Kindly take note of this leave request for necessary action and record-keeping.
                <br /><br />
            
                Thank you.
                <br /><br />
                <?php if ($application->status == 0){
                    echo '<strong class = "text-danger">[Pending Review]</strong>';
                } elseif  ($application->status == 1){
                    echo 'Awan Tech <br />';
                    echo '<strong>THIS DOCUMENT IS COMPUTER-GENERATED AND DOES NOT REQUIRE A SIGNATURE.</strong>';
                } else
                echo 'Rejected';
                ?>
                </div>

                <hr />
                <div class = "text-center my-4">
                    <?php echo $this->Html->image('../img/surat/footer.png', ['width' => '600px']) ?>
                </div>
</div>
</div>

		
	</div>
	<div class="col-md-3">
	  <div class="card">
        <div class = "card-body">

        <div class = "card-title mb-0 mt-3">Application Data</div>
        <div class = "line mb-3"></div>


    <table class = "table table-sm table-hover">
    <tr>
        <td>Application Date</td>
        <td><?php echo date('M d,Y (h:i A)', strtotime($application->application_date)); ?></td>
    </tr>
    <tr>
        <td>Approval Date</td>
        <td><?php echo date('M d,Y (h:i A)', strtotime($application->modified)); ?></td>
    </tr>
    <tr>
        <td>Application Status</td>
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
    </tr>
</table>

<?php echo $this->Html->link(('Download PDF'), ['action' => 'pdf', $application -> id], ['class' => 'btn btn-sm btn-outline-primary', 'escapeTitle' => false]);?>
        </div>
      </div>
	</div>
</div>