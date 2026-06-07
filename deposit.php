<?php
	require_once('files/header.php');
    require_once('files/currency_conversion.php');


		// function getPayeerSettings() {
		// 	global $pdo;
		// 	$stmt = $pdo->query("SELECT merchant_id, secret_key, commission, bonus FROM payeer_api LIMIT 1"); // ✅ Bonusni ham olish
		// 	return $stmt->fetch(PDO::FETCH_ASSOC);
		// }

		$payeer = getPayeerSettings();

	$user->IsLogged();
?>
	<section class="page-section">
		<div class="container relative">
			<div class="row">
            <h1 class="section-title font-alt" style="margin-bottom: 40px"><?= Language('_balance_replenishment') ?></h1>
				<div class="col-sm-6 mb-20 col-portlet">
					<style>

					.tobottom {
							position: relative;
							padding-bottom: 0;
					}

					#tabPAYEER_EUR,
					#tabPAYEER_USD {
							position: absolute;
							bottom: 0;
					}

					.payment_system_tab {
						display: none;
  						padding: 0;
					}
					.payment_system {
						margin-bottom: 3px
					}

					.payment_system label {
						cursor: pointer
					}

					.payment_error {
						color: red;
						font-weight: 700
					}
					</style>
					<div class="">
					<h4 class="text-center"><?= Language('_select_payment_method') ?></h4>
					<div class="alert bshadow"><?= Language('_deposit_bonus_notice') ?></div>
					<hr>
								<div class="tobottom">
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
											<input type="radio" disabled name="paymentType" value="CARDLINK_CARD-"> <span style="font-weight: 400;">
											<img src="/theme/img/payment/bankcard.png" width="25"> <?=Language('_bank_card_rf')?> <span class="badge">0%</span> </span>
										</label>
									</div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
											<input type="radio" name="paymentType" value="LIQPAY"> <span style="font-weight: 400;">
											<img src="/theme/img/payment/bankcard.png" width="25"> <?=Language('_bank_card_other_countries')?> <span class="badge"><?=$liqpay_comission;?></span></span>
										</label>
									</div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
											<input type="radio" disabled name="paymentType" value="OBMENKA_LAVA-"> <span style="font-weight: 400;">
											<img src="/theme/img/payment/lava.svg" width="25"> <?=Language('_lava')?> <span class="badge">0%</span> </span>
										</label>
									</div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
											<input type="radio" disabled name="paymentType" value="OBMENKA_QIWI-"> <span style="font-weight: 400;">
											<img src="/theme/img/payment/um.png" width="25"> <?=Language('_yandex_money')?> <span class="badge">3%</span> </span>
										</label>
									</div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
											<input type="radio" disabled name="paymentType" value="OBMENKA_QIWI-"> <span style="font-weight: 400;">
											<img src="/theme/img/payment/apple.png" width="25"> <?=Language('_apple_pay')?> <span class="badge">0%</span> </span>
										</label>
									</div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
											<input type="radio" disabled name="paymentType" value="OBMENKA_QIWI-"> <span style="font-weight: 400;">
											<img src="/theme/img/payment/google.png" width="35"> <?=Language('_google_pay')?> <span class="badge">0%</span> </span>
										</label>
									</div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
											<input type="radio" disabled name="paymentType" value="OBMENKA_ADV-"> <span style="font-weight: 400;">
											<img src="/theme/img/payment/advcash.png" width="25"> <?=Language('_advcash')?> <span class="badge">0%</span> </span>
										</label>
									</div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
												<input type="radio" name="paymentType" value="PAYEER_EUR"> <span style="font-weight: 400;">
												<i class="fab fa-product-hunt" style="font-size: 25px; vertical-align: middle;"></i>
												<?=Language('_payeer_eur')?> <span class="badge"><?=htmlspecialchars($payeer['commission'])?></span>
										</label>
                                      </div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
											<label class="pay">
												<input type="radio" name="paymentType" value="PAYEER_USD"> <span style="font-weight: 400;">
												<i class="fab fa-product-hunt" style="font-size: 25px; vertical-align: middle;"></i>
												<?=Language('_payeer_usd')?> <span class="badge"><?=htmlspecialchars($payeer['commission'])?></span>
											</label>
									</div>
									<div class="col-sm-12 payment_system_tab" id="tabPAYEER_EUR" style="display:none">
										<div class="form-group">
											<form method="POST" action="payment/payeer-create.php" onsubmit="return payment_validate(this)">
												<div class="col-sm-12 input-group m-bot15 pb-20">
													<div><?=Language('_enter_payment_amount')?></div>
													<div class="input-group">
														<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount"
															   data-min="0.1" name="amount" autocomplete="off" value="0">
														<span class="input-group-addon" id="basic-addon2" style="border-left: 1px solid #ccc; border-radius: 0;">
															<span class="amount_usd">0</span>₽
														</span>
													</div>
													<div class="payment_error" style="display: none"></div>
													<span class="usercom"><?=Language('_commission')?> <?=htmlspecialchars($payeer['commission'])?></span>
													<br>
													<span>1 USD = <?php echo $rate . ' ' . $currency; ?></span>
												</div>
												<input type="hidden" name="type" value="PAYEER_EUR">
												<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round"
													   value="<?=Language('_deposit')?>" name="ok">
											</form>
										</div>
									</div>
									<div class="col-sm-12 payment_system_tab" id="tabPAYEER_USD" style="display:none">
										<div class="form-group">
											<form method="POST" action="payment/payeer-create.php" onsubmit="return payment_validate(this)">
												<div class="col-sm-12 input-group m-bot15 pb-20">
													<div><?=Language('_enter_payment_amount')?></div>
													<div class="input-group">
														<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount"
															   data-min="0.1" name="amount" autocomplete="off" value="0">
														<span class="input-group-addon" id="basic-addon2" style="border-left: 1px solid #ccc; border-radius: 0;">
															<span class="amount_rub">0</span>₽
														</span>
													</div>
													<div class="payment_error" style="display: none"></div>
													<span class="usercom"><?=Language('_commission')?> <?=htmlspecialchars($payeer['commission'])?></span>
													<br>
													<span>1 USD = <?php echo $rate . ' ' . $currency; ?></span>
												</div>
												<input type="hidden" name="type" value="PAYEER_USD">
												<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round"
													   value="<?=Language('_deposit')?>" name="ok">
											</form>
										</div>
									</div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
											<input type="radio" disabled name="paymentType" value="PERFECTMONEY-"> <span style="font-weight: 400;">
											<img src="/theme/img/payment/pm.png" width="25"> <?=Language('_perfect_money')?> <span class="badge">0%</span> </span>
										</label>
									</div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
											<input type="radio" disabled name="paymentType" value="USDT_ERC20-"> <span style="font-weight: 400;">
											<img src="/theme/img/payment/usdt.png?2" width="25"> <?=Language('_usdt_erc20')?> <span class="badge">0%</span> </span>
										</label>
									</div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
											<input type="radio" disabled name="paymentType" value="USDT_TRC20-"> <span style="font-weight: 400;">
											<img src="/theme/img/payment/usdt.png?2" width="25"> <?=Language('_usdt_trc20')?> <span class="badge">0%</span> </span>
										</label>
									</div>
									<div class="col-sm-12 input-group m-bot15 payment_system">
										<label class="pay">
											<input type="radio" disabled name="paymentType" value="COINBASE-"> <span style="font-weight: 400;">
											<img src="/theme/img/payment/crypto.png" width="25"> <?=Language('_cryptocurrency')?> <span class="badge">0%</span> </span>
										</label>
									</div>
									<hr>
								</div>
						<div class="col-sm-12 payment_system_tab" id="tabLIQPAY" style="display:none">
							<div class="form-group">
								<form method="get" action="liqpay_create.php">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input inputmode="decimal" class="input-md form-control def-text form_amount" data-min="2.5" name="amount" autocomplete="off" value="0">
											<span class="input-group-addon" id="basic-addon2">
												<span class="amount_rub">0</span><?=$currency?>
											</span>
											<input type="hidden" name="user" value="<?php echo $UserID; ?>">
										</div>
										<div class="payment_error" style="display:none"></div>
										<span class="usercom"><?=Language('_commission')?> <?=$liqpay_comission;?></span>
										<br>
										<span>1 USD = <?php echo $rate . ' ' . $currency; ?></span>
									</div>
									<input type="submit" name="liqpay_create" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>">
								</form>
							</div>
						</div>
						<div class="col-sm-12 payment_system_tab" id="tabUNITPAY_MOB">
							<div class="form-group">
								<form method="POST" action="payment/unitpay-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 12%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="mc">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>" name="ok">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabUNITPAY_APPLE">
							<div class="form-group">
								<form method="POST" action="payment/unitpay-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="applepay">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>" name="ok">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabPAYV2_APPLE">
							<div class="form-group">
								<form method="POST" action="payment/unitpay-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 9-10%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="applepay">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>" name="ok">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabUNITPAY_SAMSUNG">
							<div class="form-group">
								<form method="POST" action="payment/unitpay-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="samsungpay">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>" name="ok">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabUNITPAY_GOOGLE">
							<div class="form-group">
								<form method="POST" action="payment/unitpay-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 3%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="googlepay">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>" name="ok">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabYOOMONEY">
							<div class="form-group">
								<form method="POST" action="payment/ym-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.02" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="PC">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>" name="ok">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabYOOKASSA_YOOMONEY">
							<div class="form-group">
								<form method="POST" action="payment/yk-create-smart.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.02" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 3%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="yoo_money">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>" name="ok">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabYOOKASSA_APPLE">
							<div class="form-group">
								<form method="POST" action="payment/yk-create-smart.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 3%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>" name="ok">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabFK_YOOMONEY">
							<div class="form-group">
								<form method="POST" action="payment/fk-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.5" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 3%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="6">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>" name="ok">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabCARDLINK_CARD">
							<div class="form-group">
								<form method="POST" action="payment/cardlink-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.15" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>">
								</form>
							</div>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabCARDLINK_CARD_INT">
							<div class="form-group">
								<form method="POST" action="payment/cardlink-create-int.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="2" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 9%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>">
								</form>
							</div>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabUNITPAY_WM">
							<div class="form-group">
								<form method="POST" action="payment/unitpay-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="webmoney">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>" name="ok">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabWM">
							<div class="form-group">
								<form method="POST" action="payment/wm-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>" name="ok">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabPERFECTMONEY">
							<div class="form-group">
								<form method="POST" action="payment/pm-create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabCOINBASE">
							<div class="form-group">
								<form method="POST" action="payment/coinbase_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="user_id" value="350597">
									<input type="submit" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>">
								</form>
							</div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabENOT_ADVCASH">
							<div class="form-group">
								<form method="POST" action="payment/enot_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.45" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="cd">
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>">
								</form>
							</div>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabbeznal">
							<div class="form-group"> <b>Только для юр.лиц и ИП</b>
								<br> Для получения реквизитов, свяжитесь с нами:
								<br> <i class="fab fa-telegram"></i> <a href="tg://resolve?domain=wiqsupport" target="_blank">wiqsupport</a> | <i class="fab fa-whatsapp-square"></i> <a href="https://wa.me/79006269838" target="_blank">+79006269838</a> </div>
							<hr>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabOBMENKA_QIWI">
							<div class="form-group">
								<form method="POST" action="payment/obmenka_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="user_id" value="350597">
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>">
								</form>
							</div>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabOBMENKA_ADV">
							<div class="form-group">
								<form method="POST" action="payment/obmenka_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="0.1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="advcash.usd">
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>">
								</form>
							</div>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabUSDT_ERC20">
							<div class="form-group">
								<form method="POST" action="payment/obmenka_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="usdt_erc20">
						<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>">
								</form>
							</div>
						</div>

						<div class="col-sm-12 payment_system_tab" id="tabUSDT_TRC20">
							<div class="form-group">
								<form method="POST" action="payment/obmenka_create.php" onsubmit="return payment_validate(this)">
									<div class="col-sm-12 input-group m-bot15 pb-20">
										<div><?=Language('_enter_payment_amount')?></div>
										<div class="input-group">
											<input type="text" inputmode="decimal" class="input-md form-control def-text form_amount" data-min="1" name="amount" autocomplete="off" value="0 $"> <span class="input-group-addon" id="basic-addon2"><span class="amount_rub">0</span>₽</span>
										</div>
										<div class="payment_error" style="display: none"></div> <span class="usercom"><?=Language('_commission')?> 0%</span>
										<br> <span>1 USD = <?php echo $get_curs_valam; ?> ₽</span> </div>
									<input type="hidden" name="type" value="usdt_trc20">
									<input type="submit" name="ok" class="font-alt submit_btn btn btn-mod btn-medium btn-round" value="<?=Language('_deposit')?>">
								</form>
							</div>
						</div>
						<script>
						document.addEventListener('DOMContentLoaded', function () {
						    document.querySelectorAll('.form_amount').forEach(function (formAmountInput) {
						        var paymentError = formAmountInput.closest('form').querySelector('.payment_error');
						        var form = formAmountInput.closest('form');

						        // Очистка ошибки при вводе
						        formAmountInput.addEventListener('input', function () {
						            if (paymentError) {
						                paymentError.textContent = '';
						                paymentError.style.display = 'none';
						            }
						        });

						        // Валидация при отправке формы
						        form.addEventListener('submit', function (e) {
						            var minAmount = parseFloat(formAmountInput.getAttribute('data-min'));
						            var enteredAmount = parseFloat(formAmountInput.value);
						            if (!isNumber(enteredAmount) || enteredAmount < minAmount) {
						                e.preventDefault();
						                if (paymentError) {
						                    paymentError.textContent = '<?=Language('_min_amount')?> ' + minAmount + ' $';
						                    paymentError.style.display = 'block';
						                }
						            }
						        });
						    });

						    function isNumber(value) {
						        return !isNaN(value) && !Number.isNaN(value);
						    }
						});
						</script>
						<div class="col-sm-12">
								<h4 class="text-center"><?= Language('_recent_operations') ?></h4>
								<table class="table">
									<thead>
										<tr>
											<th><?= Language('_amount') ?></th>
											<th><?= Language('_payment_method') ?></th>
											<th><?= Language('_date') ?></th>
										</tr>
									</thead>
									<tbody>
									<?php
                                        $stmt = $pdo->prepare('SELECT * FROM `deposits` WHERE `DepositUserID` = :id_user AND `DepositStatus` = "Success" ORDER BY `DepositId` DESC LIMIT 5');
                                        $stmt->execute([':id_user' => $UserID]);
										foreach ($stmt->fetchAll() as $row)
										{
											echo
											'
												<tr>
													<td>'.$row['DepositAmount'].' $</td>
													<td>'.$row['DepositType'].'</td>
													<td>'.date('d.m.Y', $row['DepositDate']).'</td>
												</tr>
											';
										}

									?>
								</tbody>
							</table>
							<br>
							<h5 class="text-center"><?= Language('_total_replenishment_amount') ?>: <?= $totalPayments ?> $</h5>
                        <center><a href="deposit-history"><?= Language('_replenishment_history') ?></a></center>
						</div>
					</div>
				</div>
				<div class="col-sm-5 mb-20 col-sm-offset-1 col-portlet">
					<div class="col-sm-12">
						<div class="text align-center">

						</div>
						<div class="col-sm-12 input-group m-bot15">
                        <?= Language('_terms_of_use') ?><br>
                        <div style="line-height: 1.2;text-align:justify;">
                            <?= Language('_service_prices_conditions_change') ?><br><br>
                            <?= Language('_no_guarantees_on_speed_timing') ?><br><br>
                            <?= Language('_disclaimer') ?><br>
                            <?= Language('_disc') ?><br><br>
                            <?= Language('_ob') ?><br>
                            <?= Language('_service_tolerance') ?><br>
                            <?= Language('_we_guarantee_service') ?><br>
                            <?= Language('_interaction_expectations') ?><br>
                            <?= Language('_prohibited_materials') ?><br>
                            <?= Language('_service_metrics_based') ?><br>
                            <?= Language('_account_must_be_open') ?><br>
                            <?= Language('_order_statuses_delayed') ?><br>
                            <?= Language('_no_support_consultations') ?><br>
                            <?= Language('_right_to_refuse_service') ?><br>
                            <?= Language('_account_balance_not_withdrawable') ?><br>
                            <?= Language('_right_to_deny_service') ?><br><br>
                            <?= Language('_subscriber_drop_guarantee') ?><br>
                            <?= Language('_subscriber_drop') ?><br><br>
                            <?= Language('_privacy_policy') ?><br>
                            <?= Language('_privacy') ?><br><br>
                            <?= Language('_discount') ?><br>
                            <?= Language('_discounts_info') ?><br><br>
                            <?= Language('_conditions_subject_to_change') ?><br><br>
                           </div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php
	require_once('files/footer.php');
?>
<script type="text/javascript">

$(document).ready(function () {
    function adjustPadding() {
        // Agar #tabPAYEER_USD yoki #tabPAYEER_EUR display block bo'lsa, padding 190px bo'lsin
        if ($("#tabPAYEER_USD").css("display") === "block" || $("#tabPAYEER_EUR").css("display") === "block") {
            $(".tobottom").css("padding-bottom", "162.8px");
        } else {
            // Aks holda, padding 0px bo'lsin
            $(".tobottom").css("padding-bottom", "0");
        }
    }

    // Har 300ms da tekshirib turish (har qanday vaziyatni nazorat qilish uchun)
    setInterval(adjustPadding, 0);

    // To'lov usuli tanlanganda padding darhol o'zgarishi uchun
    $("input[name='paymentType']").on("change", function () {
			adjustPadding();
    });
});



$(function() {
    let rate = <?= json_encode($rate) ?>;

    function updatePayeerRubAmount() {
        let formTab = $('#tabPAYEER_EUR');
        let inputField = formTab.find('input[name=amount]');
        let amount_rub = inputField.val().replace(/,/, '.').replace(/\s/g, '');
        let amount_usd = 0;

        if (!isNaN(parseFloat(amount_rub)) && amount_rub !== '' && amount_rub !== '0') {
            amount_usd = (parseFloat(amount_rub) / rate).toFixed(2);
        }

        formTab.find('.amount_usd').text(amount_usd);
        formTab.find('.input-group-addon#basic-addon2').html('<span class="amount_usd">' + amount_usd + '</span>$');
    }

    // PAYEER_EUR input eventlar
    $('#tabPAYEER_EUR input[name=amount_rub]').on('change paste input focusout', updatePayeerRubAmount);

    // Fokusda tozalash (₽ belgisi yo‘q, shunchaki joy bo‘lsa olib tashlanadi)
    $('#tabPAYEER_EUR input[name=amount_rub]').on('focusin', function () {
        let val = $(this).val().trim();
        $(this).val(val);
    });

    // Fokusdan chiqqanda formatlash (₽ belgisi qo‘shilmaydi!)
    $('#tabPAYEER_EUR input[name=amount_rub]').on('focusout', function () {
        let val = $(this).val();
        if (val === '' || isNaN(parseFloat(val))) {
            val = '0';
        }
        $(this).val(val); // Faqat sonni qaytaradi, ₽ belgisi yo‘q
    });
});




$(function() {
    $('.modal_received_but').on('click', function(event) {
        let id = $(event.target).data('modal-id');
        $.post('/requests.php', {'action' : 'set-news-viewed', 'news-id' : id}, function(data) {
            if (data.result) {
                window.myModalActive = false;
                $('#myModal_' + id).modal('hide');
                let nextId = parseInt(data.next);
                if (nextId > 0) {
                    $('#myModal_' + nextId).modal('hide');
                }
            }
        }, 'json')
    });

    $(window).bind('beforeunload', function() {
        $('body').html('');
    });

    // Получаем курс валюты и символ
    let rate = <?= json_encode($rate) ?>;
    let symbol = '<?= $currency ?>';

    // Обработчик для поля пополнения баланса
    $('.payment_system_tab input[name=amount]').on('change paste input focusout', function () {
        let amount_usd = this.value.replace(/,/, '.'), amount_converted = 0;

        if (!isNaN(parseFloat(amount_usd)) && amount_usd != 0 && amount_usd != '' && amount_usd != false) {
            amount_converted = (parseFloat(amount_usd) * rate).toFixed(2);
        }
        $(this).closest('.payment_system_tab').find('.amount_rub').text(amount_converted);
        $(this).closest('.payment_system_tab').find('input[name=amount_rub]').val(amount_converted);
        $(this).closest('.payment_system_tab').find('.input-group-addon#basic-addon2').html('<span class="amount_rub">' + amount_converted + '</span>' + symbol);
    });

    // Обработчик для поля создания заказа
    $("#new_order_price_usd").on("change input", function() {
        let usdVal = parseFloat($(this).val().replace(/[^.0-9]/g, ''));
        let convertedPrice = Math.round(usdVal * rate * 100) / 100;

        $(".new_order_price_rub").html(convertedPrice);
        $("#basic-addon2").html('<span class="new_order_price_rub">' + convertedPrice + '</span>' + symbol);
    });

    // Очистка поля при фокусе (для пополнения баланса)
    $('.form_amount').on('focusin', function () {
        let val = $(this).val(), val_clear = parseFloat(val.replace(/,/, '.').replace(/\$/, ''));
        if (val_clear == 0 || isNaN(val_clear)) {
            val_clear = '';
        }
        $(this).val(val_clear);
    });

    // Форматирование поля при потере фокуса (для пополнения баланса)
    $('.form_amount').on('focusout', function () {
        let val = $(this).val(), val_clear = parseFloat(val.replace(/,/, '.'));
        if (val_clear == 0 || isNaN(val_clear) || val_clear == '') {
            val_clear = '0';
        }
        $(this).val(val_clear + ' $');
    });
});
</script>
