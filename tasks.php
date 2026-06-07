<?php
require_once('files/header.php');
?>
<style>
    .alert {
        border: 0;
        background-color: #f0f1f2;
        position: relative;
        margin-bottom: 0px !important;
    }
    .panel-text {
        margin-bottom: 20px !important;
    }
    a {
        color: #337ab7;
    text-decoration: none;
    }
    .cont {
        font-size: 18px;
    }
    .fa {
        font-size: inherit !important;
    }
    .label {
        font-size: 10px !important;
    }

    .bot__btn {
        position: absolute;
        top: 50%;
        right: 5px;
        transform:
            translateY(-50%);
    }

    .panel {
        border-color: #f0f1f2 !important;
         
    }
    .alert-dismissible,
    .modal-body .alert {
        margin-bottom: 20px !important;
    }
    .panel-text {
        margin-top: 10px;
        margin-bottom: 15px;
        font-weight: bold;
    }
    .fa-bars:before {
        font-size: 21px !important;
    }
</style>
<?php if (!isset($_SESSION['auth']) && !isset($_COOKIE['auth'])) : ?>
    <!-- Контент для неавторизованного пользователя -->
<link rel="stylesheet" href="/theme/tasks/css/style-ref.css">
<link rel="stylesheet" href="/theme/tasks/css/style-r.css">
<br>
<br>
<section class="screen-1">
<ul class="circles">
<li class="like">
<i class="fas fa-heart"></i>
</li>
<li class="comment">
<i class="fas fa-comment"></i>
</li>
<li class="grin">
<i class="far fa-grin"></i>
</li>
<li class="person">
<i class="fas fa-person-booth"></i>
</li>
<li class="square">
<i class="fas fa-share-square"></i>
</li>
<li class="eye">
<i class="fas fa-eye"></i>
</li>
</ul>
<h1><?php echo Language('_instagram_earnings'); ?><br></h1>
<div class="boxs">
<div class="box">
    <svg class="icon icon-stats">
<use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#icon-stats">
<svg id="icon-stats" viewBox="0 0 70 70">
<path d="M45.5 28h7v24.5h-7V28z" fill="var(--feature-icon-1)"></path>
<path d="M63 10.5v49H7v-49h56zM0 7v56c0 1.9 1.6 3.5 3.5 3.5h63c1.9 0 3.5-1.6 3.5-3.5V7c0-1.9-1.6-3.5-3.5-3.5h-63C1.6 3.5 0 5.1 0 7z"></path>
<path d="M17.5 38.5h7v14h-7v-14z" fill="var(--feature-icon-1)"></path>
<path d="M31.5 17.5h7v35h-7v-35z" fill="var(--feature-icon-1)"></path>
</svg>
    <span><?php echo Language('_tasks_completed'); ?></span>
    <p>163 117 960</p>
</div>
<div class="box">
    <svg class="icon icon-calendar">
<use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#icon-calendar">
<svg id="icon-calendar" viewBox="0 0 70 70">
<path d="M45.5 21h7v-7H63v14H7V14h10.5v7h7v-7h21v7zM63 63H7V35h56v28zM52.5 0h-7v7h-21V0h-7v7h-14C1.6 7 0 8.6 0 10.5v56C0 68.4 1.6 70 3.5 70h63c1.9 0 3.5-1.6 3.5-3.5v-56C70 8.6 68.4 7 66.5 7h-14V0z"></path>
<path d="M31.5 42h7v7h-7v-7z" fill="var(--feature-icon-1)"></path>
<path d="M14 42h7v7h-7v-7z" fill="var(--feature-icon-1)"></path>
<path d="M49 42h7v7h-7v-7z" fill="var(--feature-icon-1)"></path>
</svg>
</use>
</svg>
    <span><?php echo Language('_paid_out'); ?></span>
    <p>810 108 $</p>
</div>
<a href="#" class="btn-s" onClick="location.href = '/login'"><?php echo Language('_start_earning'); ?></a>
</section>
<section class="screen-2" style="margin-top:50px;">
<div class="container">
<div class="top">
    <h3 class="ng-binding"><?php echo Language('_for_performers'); ?></h3>
    <span class="ng-binding"><?php echo Language('_earn_for_subscriptions_and_likes'); ?></span>
</div>
<ul class="features">
    <li>
        <i class="far fa-thumbs-up"></i>
        <div class="title ng-binding"><?php echo Language('_simple_tasks'); ?></div>
        <span class="ng-binding"><?php echo Language('_simple_tasks_description'); ?></span>
    </li>
    <li>
        <i class="fas fa-tasks"></i>
        <div class="title ng-binding"><?php echo Language('_fast_payouts'); ?></div>
        <span class="ng-binding"><?php echo Language('_fast_payouts_description'); ?></span>
    </li>
    <li>
        <i class="fas fa-user-secret"></i>
        <div class="title ng-binding"><?php echo Language('_referral_system'); ?></div>
        <span class="ng-binding"><?php echo Language('_referral_system_description'); ?></span>
    </li>
</ul>
</div>
</section>
<section class="p-section p-section--how-it-works">
<div class="container">
<div class="columns">
    <div class="columns__item">
        <h1 class="page-title">
            <div class="page-title__text">
                <?php echo Language('_how_it_works'); ?>
            </div>
        </h1>
    </div>
    <div class="columns__item">
        <div class="steps">
            <div class="steps__item" data-step="1">
                <div class="steps__title">
                    <?php echo Language('_choose_task'); ?>
                </div>
                <div class="steps__subtitle">
                    <?php echo Language('_choose_task_description'); ?>
                </div>
            </div>
            <div class="steps__item" data-step="2">
                <div class="steps__title">
                    <?php echo Language('_start_execution'); ?>
                </div>
                <div class="steps__subtitle">
                    <?php echo Language('_start_execution_description'); ?>
                </div>
            </div>
            <div class="steps__item" data-step="3">
                <div class="steps__title">
                    <?php echo Language('_receive_reward'); ?>
                </div>
                <div class="steps__subtitle">
                    <?php echo Language('_receive_reward_description'); ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</section>
<section class="p-section p-section--why-its-best">
<div class="container">
<div class="page-title__subtext">
<?php echo Language('_best_earning_platform'); ?>
</div>
<h1 class="page-title">
<div class="page-title__text">
<?php echo Language('_why_its_profitable'); ?>
</div>
</h1>
<div class="features">
<div class="features__column">
<div class="features__text">
<?php echo Language('_high_reward_for_tasks'); ?>
</div>
<div class="features__image">
<img src="https://wiq.ru/theme/tasks/images/chatus/01.png " alt>
</div>
</div>
<div class="features__column">
<div class="features__image">
<img src="https://wiq.ru/theme/tasks/images/chatus/02.png " alt>
</div>
<div class="features__text">
<?php echo Language('_low_minimum_withdrawal'); ?>
</div>
</div>
<div class="features__column">
<div class="features__text">
<?php echo Language('_high_referral_commissions'); ?>
</div>
<div class="features__image">
<img src="https://wiq.ru/theme/tasks/images/chatus/03.png" alt>
</div>
</div>
</div>
</div>
</section>
<?php else : ?>
    <!-- Контент для авторизованного пользователя -->
<link href="/theme/css/bootstrap.min.css" rel="stylesheet">
<section class="page-section">
    <div class="col-center row col-md-12">
        <div class="container relative">
            <h2 class="section-title"><?php echo Language('_control_panel'); ?></h2>
            <div class="row">
                <div class="col-md-12 cont">
                    <div class="alert">
                        <span class="label label-success">
                            <img src="/theme/img/task/coins.webp" width="35" />
                            <b id="user_balance">0. $
                            </b>
                        </span>
                        <a href class="btn btn-xs" role="button" data-toggle="modal" data-target="#exampleModal" aria-disabled="true"><i class="fal fa-wallet"></i> <?php echo Language('_withdrawal'); ?></a>
                        <a class="btn btn-xs" href="#" role="button" data-toggle="modal" data-target="#modal_shtraf" aria-disabled="true"><?php echo Language('_penalties'); ?></a>
                        <a href="#" class="btn btn-xs bot__btn" role="button" data-toggle="modal" data-target="#myModal2" aria-disabled="true"><i class="fal fa-robot"></i> <?php echo Language('_bot'); ?> <span class="hidden-xs"><?php echo Language('_for_earning'); ?></span></a>
                    </div>
                    <div id="butns" class="text-center">
                        <a href="tasks_ref" class="btn btn-sm" role="button"><i class="fal fa-users"></i> <?php echo Language('_referrals'); ?></a>
                        <span style="color: #dddddd">|</span>
                        <a href="tg://resolve?domain=wiq_official" class="btn btn-sm"><i class="fab fa-telegram-plane"></i> <?php echo Language('_telegram_chat'); ?></a>
                    </div>
                    <div class="row">
                        <div class="col-md-4 col-lg-4 col-xlg-4">
                            <div class="panel">
                                <div class="panel-body">
                                    <h3 class="panel-text">0</h3>
                                    <?php echo Language('_completed_today'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-4 col-xlg-4">
                            <div class="panel">
                                <div class="panel-body">
                                    <h3 class="panel-text">0 $</small></h3>
                                    <?php echo Language('_earned_today'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-4 col-xlg-4">
                            <div class="panel">
                                <div class="panel-body">
                                    <h3 class="panel-text">0. $</h3>
                                    <?php echo Language('_available_for_withdrawal'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="position: relative; height: 400px">
                        <canvas id="tasks_chart1"></canvas>
                    </div>
                    <div class="text-center" style="margin-top: 15px; margin-bottom: 20px"><a class="btn btn-sm" href="bot-stat.php" target="_blank"><i class="fa fa-line-chart" aria-hidden="true"></i> <?php echo Language('_daily_statistics'); ?></a></div>
                    <div class="row">
                        <div class="col-md-6 col-lg-6 col-xlg-6">
                            <div class="panel" style="font-size: 12px">
                                <div class="panel-body">
                                    <h3 class="panel-text"><?php echo Language('_category_1'); ?></small></h3>
                                    <?php echo Language('_1000_subscriptions'); ?>: 0.28 $<br>
                                    <?php echo Language('_1000_likes'); ?>: 0.079 $<br>
                                    <?php echo Language('_tasks_actions_subscriptions'); ?>: <br>[<?php echo Language('_active'); ?>: 79 / 162678]<br> [<?php echo Language('_per_day'); ?>:924 / 324198] <br>
                                    <?php echo Language('_tasks_actions_likes'); ?>: <br>[<?php echo Language('_active'); ?>: 17 / 73285]<br> [<?php echo Language('_per_day'); ?>:11925 / 5465373] <br>
                                    <br>
                                    <?php echo Language('_performer_account_requirements'); ?><br>
                                    <?php echo Language('_public_profile'); ?><br>
                                    <?php echo Language('_avatar'); ?><br>
                                    <?php echo Language('_russian_name'); ?><br>
                                    <?php echo Language('_min_10_followers'); ?><br>
                                    <?php echo Language('_min_6_posts'); ?><br>
                                    <?php echo Language('_natural_content'); ?><br>
                                    <?php echo Language('_real_person_account'); ?><br>
                                    <?php echo Language('_no_generated_faces'); ?><br>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-6 col-xlg-6">
                            <div class="panel" style="font-size: 12px">
                                <div class="panel-body">
                                    <h3 class="panel-text"><?php echo Language('_category_3'); ?></small></h3>
                                    <?php echo Language('_1000_subscriptions'); ?>: 0.05 $<br>
                                    <?php echo Language('_1000_likes'); ?>: 0.018 $ <br>
                                    <?php echo Language('_tasks_actions_subscriptions'); ?>: <br>[<?php echo Language('_active'); ?>: 1455 / 15006710]<br> [<?php echo Language('_per_day'); ?>:104995 / 37061518]<br>
                                    <?php echo Language('_tasks_actions_likes'); ?>: <br>[<?php echo Language('_active'); ?>: 396 / 2738870]<br> [<?php echo Language('_per_day'); ?>:369909 / 82134415]<br>
                                    <br>
                                    <?php echo Language('_performer_account_requirements'); ?><br>
                                    <?php echo Language('_public_profile'); ?><br>
                                    <?php echo Language('_avatar'); ?><br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel"><?php echo Language('_modal_title_bots'); ?></h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning alert-dismissible" role="alert">
                    <?php echo Language('_modal_warning'); ?>
                </div>
                <hr>
				<div class="text-center">
					<h4><?php echo Language('_modal_allowed_bots'); ?></h4>
					<i class="fal fa-robot"></i> <a href="tg://resolve?domain=mospanoff_news"><?php echo Language('_bot_name'); ?></a> <br>
				</div>
                <hr>
                <div class="alert alert-info">
                    <i class="far fa-info-circle"></i>
                    <?php echo Language('_modal_attention'); ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo Language('_modal_close'); ?></button>
            </div>
        </div>
    </div>
</div>

<div id="myModalBox2" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title"><?php echo Language('_modal_title_add_task'); ?></h4>
            </div>
            <div class="modal-body">
                <?php echo Language('_modal_add_task_step1'); ?>
                <?php echo Language('_modal_add_task_step2'); ?>
                <?php echo Language('_modal_add_task_step3'); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo Language('_modal_close'); ?></button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?php echo Language('_modal_title_balance'); ?></h5>
            </div>
            <?php
                $get_curs = @file_get_contents('https://www.cbr-xml-daily.ru/daily_json.js');
                $get_curs = @json_decode($get_curs, true);
                $get_curs_valam = number_format($get_curs["Valute"]["USD"]["Value"], 1);
            ?>
            <div class="modal-body">
                <form action="tasks/outpay.php" method="post" id="outpay_form">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="ourbalance" value="UserBalance" data-toggle="collapse" data-target=".collapseOne:not(.in)">
                        <label class="form-check-label" for="ourbalance">
                            <?php echo Language('_modal_min_balance_ad'); ?>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios2" value="Card" data-toggle="collapse" data-target=".collapseOne:not(.in)">
                        <label class="form-check-label" for="exampleRadios2">
                            <?php echo Language('_modal_min_balance_card'); ?>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios3" value="Qiwi" data-toggle="collapse" data-target=".collapseOne:not(.in)">
                        <label class="form-check-label" for="exampleRadios3">
                            <?php echo Language('_modal_min_balance_qiwi'); ?>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios5" value="Payeer" data-toggle="collapse" data-target=".collapseOne:not(.in)">
                        <label class="form-check-label" for="exampleRadios5">
                            <?php echo Language('_modal_min_balance_payeer'); ?>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadiosPerfectMoney" value="PerfectMoney" data-toggle="collapse" data-target=".collapseOne:not(.in)">
                        <label class="form-check-label" for="exampleRadiosPerfectMoney">
                            <?php echo Language('_modal_min_balance_pm'); ?>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadiosTether" value="Tether" data-toggle="collapse" data-target=".collapseOne:not(.in)">
                        <label class="form-check-label" for="exampleRadiosTether">
                            <?php echo Language('_modal_min_balance_tether'); ?>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios4" value="Yandex" data-toggle="collapse" data-target=".collapseOne:not(.in)" disabled>
                        <label class="form-check-label" for="exampleRadios4">
                            <?php echo Language('_modal_min_balance_yandex'); ?>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios6" value="mc" data-toggle="collapse" data-target=".collapseOne:not(.in)" disabled>
                        <label class="form-check-label" for="exampleRadios6">
                            <?php echo Language('_modal_min_balance_mobile'); ?>
                        </label>
                    </div>

                    <div class="collapse collapseOne">
                        <div class="form-group" style="margin-top: 15px;">
                            <label for="outdraw_amount"><?php echo Language('_modal_amount'); ?></label>
                            <input type="text" class="form-control" name="amount" id="outdraw_amount" autocomplete="off" required />
                        </div>
                        <div class="form-group" style="display: none">
                            <label for="data"><?php echo Language('_modal_account_number'); ?></label>
                            <input type="text" class="form-control" name="data" id="data" placeholder="Номер кошелька / карты / телефона" />
                            <?php echo Language('_modal_transfer_time'); ?>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" id="outpay_but"><?php echo Language('_modal_transfer'); ?></button>
                    <div><span>1$ = <?php echo $get_curs_valam; ?> ₽</span></div>
                </form>
                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

                <div class="alert alert-info alert-dismissible mt-10" role="alert">
                    <?php echo Language('_modal_commissions'); ?>
                </div>
            </div>
            <div class="col-sm-12">
                <h4 class="text-center"><?php echo Language('_modal_recent_operations'); ?></h4>
                <?php echo Language('_modal_no_data'); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo Language('_modal_close'); ?></button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_shtraf" tabindex="-1" role="dialog" aria-labelledby="modal_holdLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?php echo Language('_modal_fines_title'); ?></h5>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning alert-dismissible" role="alert">
                    <?php echo Language('_modal_fines_warning'); ?>
                </div>
                <?php echo Language('_modal_no_fines'); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo Language('_modal_close'); ?></button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_hold" tabindex="-1" role="dialog" aria-labelledby="modal_holdLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?php echo Language('_modal_hold_title'); ?></h5>
            </div>
            <div class="modal-body">
                <span class="label label-success text-center"><?php echo Language('_modal_hold_period'); ?></span><br>
                <?php echo Language('_modal_hold_description'); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo Language('_modal_close'); ?></button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Остальной код здесь -->

<?php
require_once('files/footer.php');
?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    
                    <script>
                        $(document).ready(function () {
                                        
                            $.ajax({
                                url: '/canvas.php',
                                method: 'GET',
                                success: function (data) {
                                    var response = JSON.parse(data);
                                    
                                    if (!response.status) {
                                        return false;
                                    }
                                    
                                    var chartData = {
                                        labels: response.data.labels,
                                        datasets: [
                                            {
                                                label: 'Выполнения',
                                                borderColor: 'rgb(37, 170, 225)',
                                                data: response.data.data_count
                                            },
                                            {
                                                label: 'Заработок',
                                                borderColor: 'rgb(92, 184, 92)',
                                                data: response.data.data_sum
                                            }
                                        ]
                                    };
                                    
                                    var config = {
                                        type: 'line',
                                        data: chartData,
                                        options: {
                                            responsive: true,
                                            maintainAspectRatio: false,
                                            scales: {
                                                y: {
                                                    suggestedMin: 10,
                                                    suggestedMax: 10
                                            }
                                    }
                                        }
                                    };
                                
                                    var myChart = new Chart(document.getElementById('tasks_chart1'), config);
                                }
                            });
                    
                                
                        });
                    </script>