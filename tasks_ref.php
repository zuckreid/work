<?php
$needDataTables = true;
require_once('files/header.php');
$user->IsLogged();
$userHasOpertions = $user->hasOperations();
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

<style>

    .ya-share2__list {
        padding: 0;
        margin: 0;
        list-style-type: none;
    }

    .dataTables_length,
    .dataTable,
    .dataTables_filter,
    .dataTables_processing,
    .dataTables_paginate {
        display: none;
    }

    .dataTables_wrapper .dataTables_info {
        padding: 0;
        margin: 0;
    }
    .dataTables_info {
        color: #111;
    text-decoration: underline;
    }

    .dataTables_wrapper {
        width: 12px;
        height: 29px;
        position: absolute;
        top: 20px;
        left: 48.4%;
    }
    .card-body .col-md-12.mt-20  {
         padding-left: 25px;
    }

    .text-center.mt-20 b {
        margin-right: 10px;

    }
    .dop-cont {
        display: inline;
        padding-left: 5px;
    }

    @media (max-width:1200px) {
        .dataTables_wrapper {

            left: 47.6% !important;
        }
    }

    @media (max-width:991px) {
        .dataTables_wrapper {
            left: 46.9% !important;
        }
    }

    @media (max-width:780px) {
        .dataTables_wrapper {
            left: 46.1% !important;
        }
    }

    @media (max-width:680px) {
        .dataTables_wrapper {
            left: 45.5% !important;
        }

    }

    @media (max-width:580px) {
        .dataTables_wrapper {
            left: 46% !important;
        }
        .card-body .col-md-12.mt-20 {
    padding-left: 22px;
}
    }

    @media (max-width:489px) {
        .dataTables_wrapper {
            left: 47.5% !important;
        }
    }

    @media (max-width:463px) {
        .dataTables_wrapper {
            left: 62.5% !important;
        }
        .card-body .col-md-12.mt-20 {
    padding-left: 15px;
}
    }

    @media (max-width:403px) {
        .dataTables_wrapper {
            left: 65% !important;
        }
    }

    @media (max-width:357px) {
        .dataTables_wrapper {
            left: 77.6% !important;
        }
    }
</style>
<section class="page-section">
    <div class="row col-md-12 col-center">
        <div class="container relative">
            <h2 class="section-title font-alt"><?php echo Language('_referral_program_title'); ?></h2>
            <div class="row">
                <div class="col-md-12" style="font-size: 18px;">
                    <div class="refbox">
                        <div class="card-body text-center">
                            <h5><?php echo Language('_use_referral_link'); ?></h5>
                            <h6><?php echo Language('_earn_up_to'); ?></h6>
                            <br />
                            <div class="col-md-12">
                                <?php echo Language('_your_referral_level'); ?>: <b><a href data-toggle="modal" data-target="#RefModal" aria-disabled="true">0</a></b>
                            </div>
                            <div class="ipp">
                                <div class="input-group">
                                    <input type="text" class="form-control disabled" id="referr" readonly onclick="this.select();" value="https://wi-sy.com/tasks?ref=<?php echo $UserID; ?>" />
                                    <span class="input-group-btn"><button class="btn btn-default" type="button" onclick="copycop()"><?php echo Language('_copy'); ?></button></span>
                                </div>
                            </div>
                            <a href="task/banners" target="_blank"><?php echo Language('_promotional_materials'); ?></a> | <a onclick="changeLink()" style="cursor: pointer;"><?php echo Language('_alternative_link'); ?></a>
                            <div class="ya-share2 pt-10" data-services="vkontakte,twitter,viber,whatsapp,skype,telegram" data-url="https://wi-sy.com/?ref=<?=$UserID?>" data-title="<?php echo Language('_easy_earnings_title'); ?>">

                            </div>
                            <div class="col-md-12 text-center mt-20 pt-20">
                                <?php echo Language('_total_referrals'); ?>: <b><a href="task/reflist.php" target="_blank">
                                        <table id="referred-users" class="cell-border" cellspacing="0" width="100%" style="box-shadow:0px 0px 16px 0px rgba(86, 77, 77, 0.21);">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                        </table>

                                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

                                        <script>
                                            $(function() {
                                                $('#referred-users').DataTable({
                                                    "order": [
                                                        [0, "desc"]
                                                    ],
                                                    "processing": true,
                                                    "serverSide": true,
                                                    "bProcessing": true,
                                                    "bServerSide": true,
                                                    "ajax": "files/SSP/referred-users.php",
                                                    "language": {
                                                        "processing": "",
                                                        "search": "",
                                                        "lengthMenu": "",
                                                        "info": "_TOTAL_",
                                                        "infoEmpty": "0",
                                                        "infoFiltered": "",
                                                        "infoPostFix": "",
                                                        "loadingRecords": "",
                                                        "zeroRecords": "",
                                                        "emptyTable": "",
                                                        "paginate": {
                                                            "first": "",
                                                            "previous": "",
                                                            "next": "",
                                                            "last": ""
                                                        },
                                                        "aria": {
                                                            "sortAscending": "",
                                                            "sortDescending": ""
                                                        },
                                                        "select": {
                                                            "rows": {
                                                                "_": "",
                                                                "0": "",
                                                                "1": ""
                                                            }
                                                        }
                                                    }
                                                });

                                            });
                                        </script>
                                    </a></b><div class="dop-cont"> | <?php echo Language('_total_earned'); ?>: </div><b>0</b>
                            </div>
                            <div class="label label-info text-center">
                                <i class="fal fa-info-square"></i> <?php echo Language('_balance_credited_info'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="text-center pb-20"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function changeLink() {
        $('#referr').val('https://wi-sy.com/?ref=<?=$UserID?>');
    }

    function copycop() {
        var copyText = document.getElementById("referr");
        copyText.select();
        document.execCommand("copy");
    }
</script>

<?php
require_once('files/footer.php');
?>
