<?php

$mode = (string) $this->getVar('mode', 'open');
$enableSection = (bool) $this->getVar('enable_section', true);
$enableContainer = (bool) $this->getVar('enable_container', true);
// in a column of fluid_columns (builder module) the column module renders the grid: no own section/container
if (class_exists(\FriendsOfREDAXO\Builder\Content\RenderContext::class) && \FriendsOfREDAXO\Builder\Content\RenderContext::inColumn()) {
    $enableSection = false;
    $enableContainer = false;
}
$containerWidth = trim((string) $this->getVar('container_width', 'uk-container'));

if ('close' === $mode) {
    $sectionBgImage = trim((string) $this->getVar('section_bg_image', ''));
    $bgMediaExt = strtolower(pathinfo($sectionBgImage, PATHINFO_EXTENSION));
    $hasBackgroundVideo = '' !== $sectionBgImage && in_array($bgMediaExt, ['mp4', 'webm', 'ogg'], true);

    if ($enableContainer && '' !== $containerWidth) {
        echo '</div>';
    }

    if ($enableSection && $hasBackgroundVideo) {
        echo '</div>';
    }

    if ($enableSection) {
        echo '</section>';
    }

    return;
}

$sectionClasses = [];
if ($enableSection) {
    $sectionClasses[] = 'uk-section';

    $sectionBg = trim((string) $this->getVar('section_bg', ''));
    if ('' !== $sectionBg) {
        $sectionClasses[] = $sectionBg;
    }

    $sectionPadding = trim((string) $this->getVar('section_padding', ''));
    if ('' !== $sectionPadding) {
        $sectionClasses[] = $sectionPadding;
    }

    if ((bool) $this->getVar('section_light', false)) {
        $sectionClasses[] = 'uk-light';
    }

    $sectionClassExtra = trim((string) $this->getVar('section_class_extra', ''));
    if ('' !== $sectionClassExtra) {
        $sectionClasses[] = $sectionClassExtra;
    }
}

$sectionBgImage = trim((string) $this->getVar('section_bg_image', ''));
$sectionStyle = '';
$backgroundVideoHtml = '';
$hasBackgroundVideo = false;

if ($enableSection && '' !== $sectionBgImage) {
    $bgMediaExt = strtolower(pathinfo($sectionBgImage, PATHINFO_EXTENSION));
    $videoExtensions = ['mp4', 'webm', 'ogg'];

    if (in_array($bgMediaExt, $videoExtensions, true)) {
        $hasBackgroundVideo = true;
        $sectionClasses[] = 'uk-cover-container';
        $sectionClasses[] = 'uk-position-relative';
        $videoSrc = rex_url::media($sectionBgImage);
        $backgroundVideoHtml = '<video class="uk-cover" autoplay loop muted playsinline uk-cover><source src="'
            . rex_escape($videoSrc)
            . '" type="video/'
            . rex_escape($bgMediaExt)
            . '"></video>';
    } else {
        $sectionClasses[] = 'uk-background-cover';
        $bgImageUrl = rex_media_manager::getUrl('content_slideshow', $sectionBgImage);
        $sectionStyle = ' style="background-image: url(\'' . rex_escape($bgImageUrl) . '\'); background-size: cover; background-position: center;"';
    }
}

if ($enableSection) {
    $sectionId = trim((string) $this->getVar('section_id', ''));
    $sectionIdAttr = '';
    if ('' !== $sectionId) {
        $sectionIdAttr = ' id="' . rex_escape($sectionId) . '"';
    }

    $sectionAttrExtra = trim((string) $this->getVar('section_attr_extra', ''));
    if ('' !== $sectionAttrExtra) {
        $sectionAttrExtra = ' ' . $sectionAttrExtra;
    }

    echo '<section class="' . rex_escape(implode(' ', $sectionClasses)) . '"' . $sectionIdAttr . $sectionAttrExtra . $sectionStyle . '>';
    if ($hasBackgroundVideo) {
        echo $backgroundVideoHtml;
        echo '<div class="uk-position-relative">';
    }
}

if ($enableContainer && '' !== $containerWidth) {
    echo '<div class="' . rex_escape($containerWidth) . '">';
}
