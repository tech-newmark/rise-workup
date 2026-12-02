<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

foreach ($arResult["ITEMS"] as &$item) {
  $picture = $item["PREVIEW_PICTURE"] ?? [];

  if (empty($picture["ID"])) {
    continue;
  }

  $preview = CFile::ResizeImageGet(
    $picture["ID"],
    [
      "width" => (int)$picture["WIDTH"],
      "height" => 600,
    ],
    BX_RESIZE_IMAGE_PROPORTIONAL,
    true
  );

  if ($preview) {
    $item["GALLERY_PREVIEW"] = [
      "SRC" => $preview["src"],
      "WIDTH" => $preview["width"],
      "HEIGHT" => $preview["height"],
    ];
  }
}

unset($item);
