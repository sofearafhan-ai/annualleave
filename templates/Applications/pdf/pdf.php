<!DOCTYPE html>
<html lang="en">

<head>
    <title>Applications</title>
    <style>
        @page{
            margin: 0px !important;
            padding: 0px !important;
        }
        body{
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
        }
        .right{
            text-align: right;
            padding-right: 50px;
        }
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
        .content {
            margin-left:70px;
            margin-right: 70px;
        }
    </style>

</head>

<body>
                <section class="top">
                    <div class="one"></div>
                    <div class="two"></div>
                </section>

                <div class="text-end my-4 me-5">
                    <?php echo $this->Html->image('../img/surat/logo.png',['width'=>'200px', 'fullBase' => true]) ?>
                </div>

                <hr />

                <div class = "content">

                <table width = "320px" align = "right">
                <tr>
                    <td width = "70px">Letter</td>
                    <td>:</td>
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
                <td>Date</td>
                <td>:</td>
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
                        <table>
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
                </div>

                <hr />
                <div class = "center">
                    <?php echo $this->Html->image('../img/surat/footer.png', ['width' => '800px', 'fullBase' => true]) ?>
                </div>
</body>

</html>