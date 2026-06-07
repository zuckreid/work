<?php
$needCaptcha = true;

require_once('files/header.php');

$user->IsLogged();

if (!isset($bonus)) {
    $bonus = 0;
}

if (!isset($UserBalance)) {
    $UserBalance = 0;
}
?>

<section class="page-section">
    <div class="row col-md-12 col-center">
        <div class="container relative">
            <h1 class="section-title font-alt">Ежедневный бонус</h1>
            <div class="row">
                <div class="col-md-12" style="font-size: 18px;">
                    <p class="text-center"><img src="/theme/img/bonus/filled-star.png" width="250px"></p>
                    <p class="text-center" style='font-weight: bold'>
                        Приходи сюда каждый день и получай ежедневный бонус от 0,01 до 0,04 $ на свой рекламный баланс
                    </p>
                    <?php if ($bonus == 0) : ?>
                        <div class="js-process-hide" style="width: 100%; text-align: center;">
                            <div style="display: flex; justify-content: center;">
                                <div id="recaptcha1"></div>
                            </div>
                            <div class="text-danger" id="recaptchaError1"></div>
                        </div>
                        <br>
                        <p id="answ" class="text-center">
                            <button id="btn_get_bonus" type="button" class="btn btn-default btn-lg"><i class="far fa-hands-usd"></i> Получить бонус</button>
                        </p>
                    <?php else : ?>
                        <p id="answ" class="text-center">
                            Ваш бонус сегодня составил: <?= htmlspecialchars($bonus) ?>&nbsp;$
                        </p>
                    <?php endif; ?>
                <div id="social-icons" style="text-align: center; margin-top: 20px; font-size: 0;">
                    <a href="https://vk.com/share.php?url=https%3A%2F%2Fwi-sy.com%2Fbonus&amp;title=%D0%95%D0%B6%D0%B5%D0%B4%D0%BD%D0%B5%D0%B2%D0%BD%D1%8B%D0%B9%20%D0%B1%D0%BE%D0%BD%D1%83%D1%81%20%7C%20WI-SY.COM&amp;utm_source=share2" rel="nofollow noopener" target="_blank" title="ВКонтакте" style="display: inline-block; margin: 0; padding: 0;">
                        <img src="/theme/img/bonus/vk.svg" alt="VK" width="29" height="29" style="display: block;">
                    </a>
                    <a href="https://t.me/share/url?url=https%3A%2F%2Fwi-sy.com%2Fbonus&amp;text=%D0%95%D0%B6%D0%B5%D0%B4%D0%BD%D0%B5%D0%B2%D0%BD%D1%8B%D0%B9%20%D0%B1%D0%BE%D0%BD%D1%83%D1%81%20%7C%20WI-SY.COM&amp;utm_source=share2" rel="nofollow noopener" target="_blank" title="Telegram" style="display: inline-block; margin: 0; padding: 0;">
                        <img src="/theme/img/bonus/telegram.svg" alt="Telegram" width="29" height="29" style="display: block;">
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=%D0%95%D0%B6%D0%B5%D0%B4%D0%BD%D0%B5%D0%B2%D0%BD%D1%8B%D0%B9%20%D0%B1%D0%BE%D0%BD%D1%83%D1%81%20%7C%20WI-SY.COM&amp;url=https%3A%2F%2Fwi-sy.com%2Fbonus&amp;utm_source=share2" rel="nofollow noopener" target="_blank" title="X" style="display: inline-block; margin: 0; padding: 0;">
                        <img src="/theme/img/bonus/x.svg" alt="X" width="29" height="29" style="display: block;">
                    </a>
                    <a href="https://api.whatsapp.com/send?text=%D0%95%D0%B6%D0%B5%D0%B4%D0%BD%D0%B5%D0%B2%D0%BD%D1%8B%D0%B9%20%D0%B1%D0%BE%D0%BD%D1%83%D1%81%20%7C%20WI-SY.COM%20https%3A%2F%2Fwi-sy.com%2Fbonus&amp;utm_source=share2" rel="nofollow noopener" target="_blank" title="WhatsApp" style="display: inline-block; margin: 0; padding: 0;">
                        <img src="/theme/img/bonus/whatsapp.svg" alt="WhatsApp" width="29" height="29" style="display: block;">
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
<div id="repost" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">Расскажи друзьям!</h4>
            </div>
            <div class="modal-body">
                <div id="social-icons" style="text-align: center; font-size: 0;">
                    <a href="https://vk.com/share.php?url=https%3A%2F%2Fwi-sy.com%2Fbonus&amp;title=%D0%95%D0%B6%D0%B5%D0%B4%D0%BD%D0%B5%D0%B2%D0%BD%D1%8B%D0%B9%20%D0%B1%D0%BE%D0%BD%D1%83%D1%81%20%7C%20WI-SY.COM&amp;utm_source=share2" rel="nofollow noopener" target="_blank" title="ВКонтакте" style="display: inline-block; margin: 0; padding: 0;">
                        <img src="/theme/img/bonus/vk.svg" alt="VK" width="29" height="29" style="display: block;">
                    </a>
                    <a href="https://t.me/share/url?url=https%3A%2F%2Fwi-sy.com%2Fbonus&amp;text=%D0%95%D0%B6%D0%B5%D0%B4%D0%BD%D0%B5%D0%B2%D0%BD%D1%8B%D0%B9%20%D0%B1%D0%BE%D0%BD%D1%83%D1%81%20%7C%20WI-SY.COM&amp;utm_source=share2" rel="nofollow noopener" target="_blank" title="Telegram" style="display: inline-block; margin: 0; padding: 0;">
                        <img src="/theme/img/bonus/telegram.svg" alt="Telegram" width="29" height="29" style="display: block;">
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=%D0%95%D0%B6%D0%B5%D0%B4%D0%BD%D0%B5%D0%B2%D0%BD%D1%8B%D0%B9%20%D0%B1%D0%BE%D0%BD%D1%83%D1%81%20%7C%20WI-SY.COM&amp;url=https%3A%2F%2Fwi-sy.com%2Fbonus&amp;utm_source=share2" rel="nofollow noopener" target="_blank" title="X" style="display: inline-block; margin: 0; padding: 0;">
                        <img src="/theme/img/bonus/x.svg" alt="X" width="29" height="29" style="display: block;">
                    </a>
                    <a href="https://api.whatsapp.com/send?text=%D0%95%D0%B6%D0%B5%D0%B4%D0%BD%D0%B5%D0%B2%D0%BD%D1%8B%D0%B9%20%D0%B1%D0%BE%D0%BD%D1%83%D1%81%20%7C%20WI-SY.COM%20https%3A%2F%2Fwi-sy.com%2Fbonus&amp;utm_source=share2" rel="nofollow noopener" target="_blank" title="WhatsApp" style="display: inline-block; margin: 0; padding: 0;">
                        <img src="/theme/img/bonus/whatsapp.svg" alt="WhatsApp" width="29" height="29" style="display: block;">
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Продолжить</button>
            </div>
        </div>
    </div>
</div>

<?php
require_once('files/footer.php');
?>

<script type="text/javascript">
var UserBalance = <?= json_encode($UserBalance) ?>;

function handleBonusRequest() {
    if (grecaptcha.getResponse() == "") {
        alert("Поставьте галочку 'Я не робот'!");
        return;
    }
    if (UserBalance <= 0) {
        $('#answ').html("Для получения бонуса необходимо пополнить баланс.");
        return;
    }

    $('.js-process-hide, #btn_get_bonus').hide();
    $('#answ').html('<i class="fas fa-sync fa-spin fa-3x fa-fw"></i><span class="sr-only">Загрузка...</span><br>Собираем бонусы, подождите...');

    setTimeout(sendBonusRequest, <?= mt_rand(3000, 10000); ?>);
}

function sendBonusRequest() {
    $.ajax({
        type: "POST",
        url: "https://wi-sy.com/create-bonus.php",
        data: {
            'ok': '1',
            'g-recaptcha-response': grecaptcha.getResponse()
        },
        success: function (data) {
            try {
                const r = (typeof data === 'string') ? JSON.parse(data) : data;
                $('#answ').html(r.msg || 'Нет сообщения');
                if (r.result === 'ok') $('#repost').modal('show');
            } catch (e) {
                console.log('RAW response:', data);
                $('#answ').html('⚠️ Сервер прислал непонятный ответ');
            }
        },
        error: function (xhr) {
            console.log('XHR ERROR', xhr);
            $('#answ').html('Произошла ошибка: ' + xhr.status);
        }
    });
}

$(function() {
    $('#btn_get_bonus').click(handleBonusRequest);
});

var onloadCallback = function() {
    var mysitekey = '6LdjpWErAAAAANzhbt8sqQSl94drXQRyAworMHZa';
    ['recaptcha1', 'recaptcha2'].forEach(function(id) {
        var element = document.getElementById(id);
        if (element) {
            grecaptcha.render(element, {'sitekey': mysitekey});
        }
    });
};
</script>
<script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
<style>
    .open-tg-bot {
        text-decoration: none;
        margin-bottom: 15px;
        padding: 5px 10px;
        font-size: 12px;
        line-height: 1.5;
        border-radius: 3px;
        color: #333;
        background-color: #fff;
        border-color: #ccc;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
    }
</style>
