<?php
	require_once('files/header.php');

	$user->IsLogged();
?>
<?php
$get_curs_valam = 0;
$get_curs = @file_get_contents('https://api.privatbank.ua/p24api/pubinfo?exchange&json&coursid=11');
$get_curs = @json_decode($get_curs, true);
if (!empty($get_curs)) {
  foreach($get_curs as $get_curs_key => $get_curs_val) {
    $get_curs_cname = isset($get_curs_val['ccy']) ? $get_curs_val['ccy'] : '';
    if ($get_curs_cname == 'USD') {
      $get_curs_buy = isset($get_curs_val['buy']) ? $get_curs_val['buy'] : '';
      if (!empty($get_curs_buy) && !is_array($get_curs_buy)) $get_curs_valam = $get_curs_buy;
    }
  }
}
$get_curs_valam_usd = 0;
$get_curs = @file_get_contents('https://www.cbr-xml-daily.ru/daily_json.js');
$get_curs = @json_decode($get_curs, true);
$get_curs_valam = $get_curs["Valute"]["USD"]["Value"];
/*if (!empty($get_curs)) {
  foreach($get_curs as $get_curs_key => $get_curs_val) {
    $get_curs_cname = isset($get_curs_val['ccy']) ? $get_curs_val['ccy'] : '';
    if ($get_curs_cname == 'USD') {
      $get_curs_buy = isset($get_curs_val['buy']) ? $get_curs_val['buy'] : '';
      if (!empty($get_curs_buy) && !is_array($get_curs_buy)) $get_curs_valam = $get_curs_buy;
    }
  }
}*/
?>
<section class="page-section new-order">
	<?php
		$stmt = $pdo->prepare('SELECT * FROM categories WHERE CategoryActive = "Yes"');
		$stmt->execute();

		if($stmt->rowCount() > 0) {
	?>
	<div class="container relative">
		<a style="text-decoration: none;" href="" target="_blank"><i class="icon far fa-usd-circle" aria-hidden="true"></i> Получить ежедневный бонус</a>
		<div class="row">
			<div class="col-portlet mb-40" style="font-size: 14px; font-weight: 600; color: #5f5f5f; padding: 10px; border: 1px solid #ccc; border-radius:  5px;text-align: center; margin-bottom: 15px;">
				<div>
					<img src="/theme/img/smile1.png" width="20">
					Вы можете прочитать или оставить отзывы о нашем сервисе: <a href="" target="_blank">перейти</a>
				</div>
			</div>
			<div class="col-sm-6 mb-20 col-portlet">
				<div class="col-sm-12">
					<a style="text-decoration: none; margin-bottom: 15px;" href="new-order.php" class="text-center btn btn-default btn-default-2 btn-sm"><i class="fal fa-file-medical"></i> Одиночный заказ</a>
					<form method="POST" id="new-order" onsubmit="event.preventDefault(); newOrder();">
						<div class="form-group">
							<div>
								Каждый новый заказ с новой строки<br>
							<b>Вид заказа:</b> ссылка|количество|ID сервиса </div>
							<textarea class="form-control orders" name="orders" placeholder="https://instagram.com/xxxxxx/|1000|14" rows="8"></textarea>
						</div>
						<div class="form-group">
							<div class="form-tip">
								<i class="fa fa-rub" aria-hidden="true" style="width: 0px;visibility: hidden;"></i>
								Стоимость, $
							</div>
							<div class="input-group">
								<input type="text" class="input-md form-control def-text" id="new_order_price_usd" style="cursor: not-allowed;background-color: #eeeeee;" value="0">
								<span class="input-group-addon" id="basic-addon2"><span class="new_order_price_rub">0</span>₽</span>
							</div>
							<a href="" target="_blank" style="color: #aaa;">Получить скидку</a>
						</div>
						<div class="form-group">
							<input type="submit" name="order" class="submit_btn btn btn-mod btn-medium btn-round" value="Создать заказы">
						</div>
					</form>
				</div>
			</div>
			<div class="col-sm-5 mb-20 col-sm-offset-1 col-portlet">
				<div class="col-sm-12">
					<div style="font-size: 14px;">
						<h4 class="uppercase text-center">Пополнение баланса</h4>
						<hr>
						<h5 class="uppercase"><b>Ваш Баланс:</b> <span id="current-balance"><?php echo $UserBalance; ?></span> <?php echo $currency; ?></h5>
						<hr>

						<style>
							.payment_system_tab {
								display: none;
							}

							.payment_system {
								margin-bottom: 3px;
							}

							.payment_system label {
								cursor: pointer;
							}

							.payment_error {
								color: red;
								font-weight: bold;
							}
						</style>
						<div class="col-sm-12">
							<div class="col-sm-12 input-group m-bot15 payment_system">
								<label class="pay">
									<input type="radio" disabled name="paymentType" value="CARDLINK_CARD"> <span style="font-weight: 400;">
									<img src="https://wiq.ru/img/plat/bankcard.png" width="25"> БАНК. КАРТА (РФ) <span class="badge">0%</span> </span>
								</label>
							</div>
							<div class="col-sm-12 input-group m-bot15 payment_system">
								<label class="pay">
									<input type="radio" disabled name="paymentType" value="CARDLINK_CARD_INT"> <span style="font-weight: 400;">
									<img src="https://wiq.ru/img/plat/bankcard.png" width="25"> БАНК. КАРТА (ДРУГИЕ СТРАНЫ) <span class="badge">9%</span> </span>
								</label>
							</div>
							<div class="col-sm-12 input-group m-bot15 payment_system">
								<label class="pay">
									<input type="radio" name="paymentType" value="LIQPAY"> <span style="font-weight: 400;">
									<img src="https://wiq.ru/img/plat/bankcard.png" width="25"> БАНК. КАРТА (ДРУГИЕ СТРАНЫ) V2 <span class="badge"><?=$liqpay_comission;?>%</span> </span>
								</label>
							</div>
							<div class="col-sm-12 input-group m-bot15 payment_system">
								<label class="pay">
									<input type="radio" disabled name="paymentType" value="OBMENKA_QIWI"> <span style="font-weight: 400;">
									<img src="https://wiq.ru/img/plat/qiwi2.png" width="25"> QIWI <span class="badge">0%</span> </span>
								</label>
							</div>
							<div class="col-sm-12 input-group m-bot15 payment_system">
								<label class="pay">
									<input type="radio" disabled name="paymentType" value="OBMENKA_ADV"> <span style="font-weight: 400;">
									<img src="https://wiq.ru/img/plat/advcash.png" width="25"> ADVCASH <span class="badge">0%</span> </span>
								</label>
							</div>
							<div class="col-sm-12 input-group m-bot15 payment_system">
								<label class="pay">
									<input type="radio" disabled name="paymentType" value="PERFECTMONEY"> <span style="font-weight: 400;">
									<img src="https://wiq.ru/img/plat/pm.png" width="25"> Perfect Money <span class="badge">0%</span> </span>
								</label>
							</div>
							<div class="col-sm-12 input-group m-bot15 payment_system">
								<label class="pay">
									<input type="radio" disabled name="paymentType" value="USDT_ERC20"> <span style="font-weight: 400;">
									<img src="https://wiq.ru/img/plat/usdt.png?2" width="25"> Tether USDT ERC20 <span class="badge">0%</span> </span>
								</label>
							</div>
							<div class="col-sm-12 input-group m-bot15 payment_system">
								<label class="pay">
									<input type="radio" disabled name="paymentType" value="USDT_TRC20"> <span style="font-weight: 400;">
									<img src="https://wiq.ru/img/plat/usdt.png?2" width="25"> Tether USDT TRC20 <span class="badge">0%</span> </span>
								</label>
							</div>
							<div class="col-sm-12 input-group m-bot15 payment_system">
								<label class="pay">
									<input type="radio" disabled name="paymentType" value="COINBASE"> <span style="font-weight: 400;">
									<img src="https://wiq.ru/img/plat/crypto.png" width="25"> Криптовалюта <span class="badge">0%</span> </span>
								</label>
							</div>
							<hr>
						</div>



						<div class="col-sm-12 payment_system_tab" id="tabLIQPAY" style="display:none">
							<div class="form-group">
								<form method="get" action="liqpay_create.php">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.01" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
											<input type="hidden" name="user" value="<?php echo $UserID; ?>">
										</div>
										<div class="payment_error" style="display:none"></div><span class="usercom">Комиссия: <?=$liqpay_comission;?>%</span>
										<br><span>1 USD = <?php echo $get_curs_valam; ?> ₽</span></div>
									<input type="submit" name="liqpay_create" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabPAYEER">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/payeer-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.01" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0-10%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="submit" name="m_process" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabPAYEER_USD">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/payeer-create-usd.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.01" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabUNITPAY_MOB">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/unitpay-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 12%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="mc">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ" name="ok">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabUNITPAY_APPLE">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/unitpay-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="applepay">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ" name="ok">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabUNITPAY_SAMSUNG">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/unitpay-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="samsungpay">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ" name="ok">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabUNITPAY_GOOGLE">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/unitpay-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 3%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="googlepay">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ" name="ok">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabYOOMONEY">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/ym-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.02" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="PC">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ" name="ok">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabYOOKASSA_YOOMONEY">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/yk-create-smart.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.02" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 3%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="yoo_money">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ" name="ok">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabYOOKASSA_APPLE">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/yk-create-smart.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 3%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ" name="ok">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabYOOKASSA_GOOGLE">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/yk-create-smart.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 3%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ" name="ok">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabFK_YOOMONEY">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/fk-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.5" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 3%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="6">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ" name="ok">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabCARDLINK_CARD">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/cardlink-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.15" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabCARDLINK_CARD_INT">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/cardlink-create-int.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="2" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 12.5%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabUNITPAY_WM">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/unitpay-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="webmoney">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ" name="ok">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabWM">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/wm-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ" name="ok">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabPERFECTMONEY">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/pm-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabCOINBASE">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/coinbase_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="user_id" value="350597">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabENOT_ADVCASH">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/enot_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.45" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="cd">
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabbeznal">
							<div class="form-group"> <b>Только для юр.лиц и ИП</b>
								<br> Для получения реквизитов, свяжитесь с нами:
								<br> <i class="fab fa-telegram"></i> <a href="tg://resolve?domain=instagram777support" target="_blank">instagram777support</a> | <i class="fab fa-whatsapp-square"></i> <a href="https://wa.me/79006269838" target="_blank">+79006269838</a> </div>
							<hr>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabOBMENKA_QIWI">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/obmenka_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="user_id" value="350597">
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabOBMENKA_ADV">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/obmenka_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="advcash.usd">
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabUSDT_ERC20">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/obmenka_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="usdt_erc20">
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabUSDT_TRC20">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/obmenka_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 0%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="hidden" name="type" value="usdt_trc20">
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabLAVA">
							<div class="form-group">
								<form method="POST" action="https://wiq.ru/payment/lava-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div>Введите сумму платежа:</div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.15" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom">Комиссия: 5%</span>
										<br> <span>1 USD = 65 ₽</span> </div>
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="ПОПОЛНИТЬ">
								</form>
							</div>
						</div>
						<script>
						function payment_validate(_this) {
							var amount = $(_this).find('.form_amount').val().replace(/[^0-9]/g, '');
							var min = $(_this).find('.form_amount').attr('data-min');
							$('.payment_error').hide();
							if(parseInt(amount) < parseInt(min)) {
								$('.payment_error').show().text('Минимальная сумма: ' + min + ' $');
								return false;
							}
							return true;
						}
						</script>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php
	} else {
		$display->ReturnInfo('Сорян\'товаров то нету.');
	}
?>
</section>
<?php
	require_once('files/footer.php');
?>

<script>
$(window).bind('beforeunload',function(){

    $('body').html('');

});
$('.payment_system').on('click', function () {
  var system = $(this).find('input').val();
  $(document).find('.payment_system_tab').each(function (i) {
    if ($(this).attr('id') == 'tab' + system) {
      $(this).show();
    } else {
      $(this).hide();
    }
  });
  $('.payment_system_tab input[name=amount]').val('0 $');
  $('.payment_system_tab .amount_rub').text(0);
  $('.payment_error').hide();
});
$(document).on("change", "#new_order_price_usd" , function(){
    $(".new_order_price_rub").html(Math.round(parseFloat($("#new_order_price_usd").val().replace(/[^.0-9]/g, '')) * <?=$get_curs_valam;?> * 100)/100);
});
</script>
