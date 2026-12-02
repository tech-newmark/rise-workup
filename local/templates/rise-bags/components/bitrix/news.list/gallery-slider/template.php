<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

// includeComponentAssets('news.list/gallery-slider');
?>
<? if ($arResult["ITEMS"]): ?>
	<? if ($arParams["SECTION_GALLERY"] === "Y"): ?>
		<section class="section">
			<div class="container">
				<? if (!empty($arParams["SECTION_TITLE"])): ?>
					<h2><?= $arParams["SECTION_TITLE"] ?></h2>
				<? endif; ?>
				<? if (!empty($arParams["SECTION_DESCRIPTION"])): ?>
					<p class="base-text"><?= $arParams["SECTION_DESCRIPTION"] ?></p>
				<? endif; ?>
			<? endif; ?>
			<div class="gallery">
				<div class="swiper gallery-slider <?= $arParams["CUSTOM_CLASS"] ?>">
					<div class="swiper-wrapper">
						<? foreach ($arResult["ITEMS"] as $arItem):
							$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
							$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
						?>
							<div class="swiper-slide" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
								<div class="gallery-item <?= ($arParams["USE_FANCY"] === "Y") ? "gallery-item--fancybox" : "" ?>">
									<? $preview = $arItem["GALLERY_PREVIEW"] ?? $arItem["PREVIEW_PICTURE"]; ?>
									<img
										class="gallery-item__img"
										src="<?= htmlspecialcharsbx($preview["SRC"]) ?>"
										width="<?= (int)$preview["WIDTH"] ?>"
										height="<?= (int)$preview["HEIGHT"] ?>"
										alt="<?= htmlspecialcharsbx($arItem["NAME"]) ?>"
										<? if ($arParams["USE_FANCY"] === "Y"): ?>
										data-fancybox="gallery-slider"
										data-src="<?= htmlspecialcharsbx($arItem["PREVIEW_PICTURE"]["SRC"]) ?>"
										<? endif; ?>>
									<? if ($arParams["SHOW_FOOTER"] === "Y" && (!empty($arItem["PREVIEW_TEXT"]) || $arItem["DETAIL_TEXT"])): ?>
										<div class="gallery-item__footer">
											<? if ($arItem["PREVIEW_TEXT"]): ?>
												<span><?= $arItem["PREVIEW_TEXT"] ?></span>
											<? endif; ?>
											<? if ($arItem["DETAIL_TEXT"]): ?>
												<span><?= $arItem["DETAIL_TEXT"] ?></span>
											<? endif; ?>
										</div>
									<? endif; ?>
								</div>
							</div>
						<? endforeach; ?>
					</div>
					<div class="swiper-pagination"></div>
				</div>
			</div>
			<? if ($arParams["SECTION_GALLERY"] === "Y"): ?>
			</div>
		</section>
	<? endif; ?>
<? endif; ?>