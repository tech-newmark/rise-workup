<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetPageProperty("description", "Публичная оферта RISE");
$APPLICATION->SetPageProperty("title", "Публичная оферта RISE");
$APPLICATION->SetTitle("Публичная оферта");
?>
<section>
	<div class="container">
		<div class="content">
			<? $APPLICATION->IncludeFile(
				SITE_DIR . "include/agreement.php",
				array(),
				array(
					"MODE" => "html",
					"NAME" => "Текст",
					"TEMPLATE" => "include_area.php",
				)
			); ?>
		</div>
	</div>
</section>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>