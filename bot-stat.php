<?php
$needDataTables = true;
require_once('files/header.php');
$user->IsLogged();

$userHasOpertions = $user->hasOperations();
?>

<section class="page-section">
    <div class="container relative">
        <div class="row">
            <div class="col-md-12 mb-20">

                <h1 class="section-title font-alt mb-40">Статистика ботовода</h1>

                <div class="row">
                    <div class="col-md-3">CAT1<br>[АКТИВНЫХ: 99 / 236967]<br> [ЗА ДЕНЬ:988 / 470270] <br>[АКТИВНЫХ: 5 / 136]<br> [ЗА ДЕНЬ:13667 / 6789149]</div>
                    <div class="col-md-3">CAT2<br>[АКТИВНЫХ: 0 / 0]<br> [ЗА ДЕНЬ:0 / 0] <br>[АКТИВНЫХ: 0 / 0]<br> [ЗА ДЕНЬ:0 / 0]</div>
                    <div class="col-md-3">CAT3<br>[АКТИВНЫХ: 101 / 4148840]<br> [ЗА ДЕНЬ:146187 / 52607785] <br>[АКТИВНЫХ: 508 / 3756519]<br> [ЗА ДЕНЬ:182506 / 82360089]</div>



                </div>

                <br />
                <form role="form" action="/bot-stat.php" method="POST">
                    <div class="form-group">
                        <div class="row">

                            <?php  
                            date_default_timezone_set( 'Europe/Minsk' );
                                $date = new DateTime('-10 days');
                            ?>
                            <div class="col-sm-2">
                                <label>Дата начала</label>
                                <input type="text" name="date_start" class="form-control datepicker" value="<?php echo $_POST['date_start'] ?? $date->format("d.m.Y"); ?>" placeholder="DD.MM.YYYY" autocomplete="off">
                            </div>

                            <div class="col-sm-2">
                                <label>До даты</label>
                                <input type="text" name="date_end" class="form-control datepicker" value="<?php echo $_POST['date_end'] ?? date("d.m.Y"); ?>" placeholder="DD.MM.YYYY" autocomplete="off">
                            </div>

                            <div class="col-sm-2">
                                <label>Категория</label>
                                <select class="form-control" name="cat">
                                    <option value="0">Все</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                </select>
                            </div>


                            <div class="col-md-2">
                                <label style="visibility: hidden">s</label>
                                <button type="submit" class="btn btn-primary btn-block">Показать</button>
                            </div>

                        </div>
                    </div>
                </form>
                <?php
                $datestart = $_POST['date_start'];
                $nowdate = $_POST['date_end'];

                ?>
                <span>Последнее обновление: <?=date("Y.m.d H:i")?></span>


                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th width="160">Дата</th>
                            <th>Выполнений</th>


                            <th>Заработок</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th class="text-right">Итого:</th>
                            <th>0</th>


                            <th>0</th>
                        </tr>
                    </tfoot>
                </table>

            </div>
        </div>
    </div>
</section>

<?php
require_once('files/footer.php');
?>
<link href="https://wiq.ru/theme/js/bootstrap-datepicker/css/datepicker3.css" rel="stylesheet" type="text/css" media="screen">
<script src="https://wiq.ru/theme/js/bootstrap-datepicker/js/bootstrap-datepicker.js?2" type="text/javascript"></script>

<script>
    $(function () {
        $(".datepicker").datepicker({
            format: 'dd.mm.yyyy',
            weekStart: 1,
//            dateStart: new Date('08.06.2020')
        });
    });
</script>