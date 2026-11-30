<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

/** @var array $arParams */
/** @var array $arResult */

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__DIR__ . '/user_consent.php');
$config = \Bitrix\Main\Web\Json::encode($arResult['CONFIG']);

$textId = uniqid('rise-order-consent-text-');
?>
<div data-bx-user-consent="<?=htmlspecialcharsbx($config)?>" data-order-consent class="main-user-consent-request rise-order-consent">
	<label class="rise-order-consent__toggle">
		<input
			type="checkbox"
			value="Y"
			<?=($arParams['IS_CHECKED'] ? 'checked' : '')?>
			name="<?=htmlspecialcharsbx($arParams['INPUT_NAME'])?>"
			aria-labelledby="<?=htmlspecialcharsbx($textId)?>"
			aria-required="<?=($arParams['REQUIRED'] ? 'true' : 'false')?>"
		>
	</label>
	<span id="<?=htmlspecialcharsbx($textId)?>" class="rise-order-consent__text">
		Нажимая на кнопку «Оформить заказ», вы выражаете
		<a href="/agreement/" target="_blank" rel="noopener">согласие</a>
		с
		<button type="button" class="rise-order-consent__open" data-order-consent-open>офертой</button>
		и
		<a href="/politic/" target="_blank" rel="noopener">политикой</a>.
		<?php if ($arParams['REQUIRED']): ?> <span class="main-user-consent-request-announce-required">*</span><?php endif; ?>
	</span>
</div>
<div data-bx-template="main-user-consent-request-loader" style="display: none;">
	<div class="main-user-consent-request-popup">
		<div class="main-user-consent-request-popup-cont">
			<div data-bx-head="" class="main-user-consent-request-popup-header"></div>
			<div class="main-user-consent-request-popup-body">
				<div data-bx-loader="" class="main-user-consent-request-loader">
					<svg class="main-user-consent-request-circular" viewBox="25 25 50 50">
						<circle class="main-user-consent-request-path" cx="50" cy="50" r="20" fill="none" stroke-width="1" stroke-miterlimit="10"></circle>
					</svg>
				</div>
				<div data-bx-content="" class="main-user-consent-request-popup-content">
					<div class="main-user-consent-request-popup-textarea-block">
						<div data-bx-textarea="" class="main-user-consent-request-popup-text"></div>
						<div data-bx-link="" style="display: none;" class="main-user-consent-request-popup-link">
							<div><?=Loc::getMessage('MAIN_USER_CONSENT_REQUEST_URL_CONFIRM')?></div>
							<div><a target="_blank"></a></div>
						</div>
					</div>
					<div class="main-user-consent-request-popup-buttons">
						<span data-bx-btn-accept="" class="main-user-consent-request-popup-button main-user-consent-request-popup-button-acc">Y</span>
						<span data-bx-btn-reject="" class="main-user-consent-request-popup-button main-user-consent-request-popup-button-rej">N</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
