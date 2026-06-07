<?php
require_once('files/header.php');
$user->IsLogged();

// Asosiy sozlamalar
$dateStart = date('d.m.Y', time() - 864000);
$dateEnd = date('d.m.Y');
$method = $status = '0';
$error = '';

// Filtri sozlamalari
if (isset($_POST['need_filter'])) {
    $dateStart = filter_input(INPUT_POST, 'date_start', FILTER_SANITIZE_STRING) ?: $dateStart;
    $dateEnd = filter_input(INPUT_POST, 'date_end', FILTER_SANITIZE_STRING) ?: $dateEnd;
    $method = filter_input(INPUT_POST, 'method', FILTER_SANITIZE_STRING) ?: $method;
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING) ?: $status;

    if (strtotime($dateEnd) <= strtotime($dateStart)) {
        $error = 'Время начала должно быть больше времени конца';
    }
}

// To'lov turlari va holatlari
$allMethods = [
    '0' => 'Все', 'Paypal' => 'Paypal', 'FreeKassa' => 'FreeKassa', 
    'Bitcoin' => 'Bitcoin', 'Payeer' => 'Payeer', 'LiqPay' => 'LiqPay'
];

$allStatuses = [
    '0' => 'Все', 'Created' => 'Создан', 'Pending' => 'Ожидает',
    'Processing' => 'В обработке', 'Canceled' => 'Отменен', 'Success' => 'Успешно',
];

// SQL so'rovini tayyorlash
$fields = [':id_user' => $UserID];
$conditions = ['`DepositUserID` = :id_user'];

if ($method != '0') {
    $conditions[] = '`DepositType` = :method';
    $fields[':method'] = $method;
}

if ($status != '0') {
    $conditions[] = '`DepositStatus` = :status';
    $fields[':status'] = $status;
}

if (isset($_POST['showData'])) {
    $conditions[] = '`DepositDate` BETWEEN :start AND :end';
    $fields[':start'] = strtotime($dateStart) ?: (time() - 2592000);
    $fields[':end'] = (strtotime($dateEnd) ?: time()) + 86400;
}

// Ma'lumotlarni olish - endi commission maydonini ham olamiz
$sql = "SELECT * FROM deposits 
        WHERE " . implode(' AND ', $conditions) . " 
        ORDER BY DepositID DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($fields);
$deposits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hisoblagichlar
$allSum = $allSuccess = $nt = 0;
?>
<section class="page-section">
    <div class="container relative">
        <div class="row">
            <div class="col-md-12 mb-20">
                <h1 class="section-title font-alt mb-40">История пополнений</h1>
                <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <strong>Ошибка!</strong> <?= htmlspecialchars($error) ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <?php endif; ?>
                <form role="form" action='deposit-history' method='POST'>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-2">
                                <label>Дата начала</label>
                                <input type="text" name="date_start" class="form-control datepicker" value="<?= htmlspecialchars($dateStart) ?>" placeholder="DD.MM.YYYY" autocomplete="off">
                            </div>
                            <div class="col-sm-2">
                                <label>До даты</label>
                                <input type="text" name="date_end" class="form-control datepicker" value="<?= htmlspecialchars($dateEnd) ?>" placeholder="DD.MM.YYYY" autocomplete="off">
                            </div>
                            <div class="col-sm-3">
                                <label>Способ пополнения</label>
                                <select class="form-control" name="method">
                                <?php foreach ($allMethods as $methodId => $methodName):?>
                                    <option value="<?= htmlspecialchars($methodId) ?>" <?= ($methodId === $method ? 'selected="selected"' : '') ?>><?= htmlspecialchars($methodName) ?></option>
                                <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <label>Статус</label>
                                <select class="form-control" name="status">
                                <?php foreach ($allStatuses as $statusId => $statusName):?>
                                    <option value="<?= htmlspecialchars($statusId) ?>" <?= ($statusId === $status ? 'selected="selected"' : '') ?>><?= htmlspecialchars($statusName) ?></option>
                                <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label style='visibility: hidden'>s</label>
                                <input type="hidden" name="need_filter" value="1" />
                                <button type='submit' name="showData" class='btn btn-primary btn-block'>Показать</button>
                            </div>
                        </div>
                    </div>
                </form>
                <table class="table table-hover table-bordered">
                    <thead>
                    <tr>
                        <th width="160">Дата</th>
                        <th>Способ</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                    </tr>
                    </thead>
                    <tbody>
										<?php foreach ($deposits as $row): 
    $nt++;
    $amount = (float)$row['DepositAmount'];
    $allSum += $amount; // Komissiyasiz, faqat asl summani qo'shamiz
    if ($row['DepositStatus'] === 'Success') $allSuccess++;
?>
    <tr>
        <td><?= htmlspecialchars(date('d.m.Y H:i:s', $row['DepositDate'])) ?></td>
        <td><?= htmlspecialchars($row['DepositType']) ?></td>
        <td>$<?= number_format($amount, 2) ?></td> <!-- Komissiyasiz, faqat asl summa -->
        <td><?= htmlspecialchars($allStatuses[$row['DepositStatus']]) ?></td>
    </tr>
<?php endforeach; ?>
</tbody>

                    <tfoot>
                    <tr>
                        <th class="text-right">Итого:</th>
                        <th><?= $nt ?></th>
                        <th><?= htmlspecialchars($allSum) ?></th>
                        <th><?= $allSuccess ?> успешных</th>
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

<link href="/theme/js/datepicker/datepicker3.css" rel="stylesheet" type="text/css" media="screen">
<script src="/theme/js/datepicker/bootstrap-datepicker.js?2" type="text/javascript"></script>
<script>
    $(function () {
        $(".datepicker").datepicker({
            format: 'dd.mm.yyyy',
            weekStart: 1,
        });
    });
</script>