<?php

require_once 'utils/Utils.php';

/** @global Kirby\Cms\App $kirby */
/** @global Kirby\Cms\Site $site */
/** @global Kirby\Cms\Page $page */

$json = Utils::getPageBaseData($page, 'job-offers');

$json['cover'] = Utils::getJsonEncodeImageDataOrNull($page->cover()->toFile());

$json['headerType'] = $page->headerType()->or('compact')->value();
$json['overtitle'] = $page->overtitle()->value();
$json['introTitle'] = $page->introTitle()->value();
$json['intro'] = Utils::getRichText($page->intro());

$json['noOffersText'] = Utils::getRichText($page->noOffersText());

$json['jobOffers'] = Utils::getJobOffers($page->children()->listed());

$json['body'] = Utils::getBodyBlocks($page->body());

$json['seo'] = Utils::getSeoDataFromPage($page);

echo json_encode($json);
