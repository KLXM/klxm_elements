<?php

/**
 * Programm einer Veranstaltung. Vars: items (Program::items/fromTable), style, heading, tag, intro, cols, toggle, wrapper
 *
 * @var rex_fragment $this
 */

use KLXM\Elements\Program;

$items = (array) $this->getVar('items', [], false);
if ([] === $items) {
    return;
}
$style = (string) $this->getVar('style', 'program', false);
$heading = trim((string) $this->getVar('heading', '', false));
$tag = in_array($this->getVar('tag', 'h2', false), ['h2', 'h3', 'h4', 'p'], true) ? $this->getVar('tag', 'h2', false) : 'h2';
$intro = trim((string) $this->getVar('intro', '', false));
$toggle = (bool) $this->getVar('toggle', false, false);
$wrapper = (array) $this->getVar('wrapper', [], false);
// Überschriftenebene der Einträge: eine unter der Überschrift des Elements
$base = '' !== $heading ? ['h2' => 2, 'h3' => 3, 'h4' => 4, 'p' => 2][$tag] : 2;
$groupTag = 'h' . min(6, $base + 1);
$hasGroups = in_array('group', array_column($items, 'kind'), true);
$titleTag = 'h' . min(6, $base + ($hasGroups ? 2 : 1));

$open = new rex_fragment();
$close = new rex_fragment();
$close->setVar('mode', 'close', false);
foreach ($wrapper as $key => $value) {
    $open->setVar($key, $value, false);
    $close->setVar($key, $value, false);
}

$time = static function (array $item): string {
    $text = Program::time($item['time'], $item['end']);
    if ('' === $text) {
        return '';
    }
    $datetime = Program::datetime($item['time']);

    return '' !== $datetime ? '<time datetime="' . $datetime . '">' . rex_escape($text) . '</time>' : '<span>' . rex_escape($text) . '</span>';
};
$meta = static function (array $item): string {
    $out = '';
    if ('' !== $item['speaker']) {
        $out .= '<p class="cb-program__speaker">' . rex_escape($item['speaker']) . '</p>';
    }
    if ('' !== $item['place']) {
        $out .= '<p class="cb-program__place"><span uk-icon="icon: location; ratio: .7" aria-hidden="true"></span> ' . rex_escape($item['place']) . '</p>';
    }

    return $out;
};
$body = static function (array $item, string $title) use ($toggle, $meta): string {
    $badge = '' !== $item['badge'] ? ' <span class="uk-badge">' . rex_escape($item['badge']) . '</span>' : '';
    $head = '' !== $title ? str_replace('%badge%', $badge, $title) : $badge;
    if ('' === $item['html']) {
        return $head . $meta($item);
    }
    if ($toggle && '' !== $title) {
        return $head . $meta($item) . '<details class="cb-program__more"><summary>Mehr dazu<span class="cb-program__sr">: ' . rex_escape($item['title']) . '</span></summary><div class="cb-program__text">' . $item['html'] . '</div></details>';
    }

    return $head . $meta($item) . '<div class="cb-program__text">' . $item['html'] . '</div>';
};
$title = static fn (array $item): string => '' !== $item['title'] ? '<' . $titleTag . ' class="cb-program__title">' . rex_escape($item['title']) . '%badge%</' . $titleTag . '>' : '';
$class = static fn (array $item): string => 'cb-program__item' . ('item' !== $item['kind'] ? ' cb-program__item--' . $item['kind'] : '') . ($item['highlight'] ? ' cb-program__item--highlight' : '');
// Zwischenüberschriften teilen das Programm in Listen
$groups = [['head' => null, 'items' => []]];
foreach ($items as $item) {
    if ('group' === $item['kind']) {
        $groups[] = ['head' => $item, 'items' => []];
    } else {
        $groups[array_key_last($groups)]['items'][] = $item;
    }
}
$anyTime = [] !== array_filter($items, static fn (array $i): bool => '' !== $i['time']);
static $css = false;
?>
<?= $open->parse('klxm_elements/wrapper.php') ?>
<?php if (!$css || rex::isBackend()): $css = true; ?>
<style>
.cb-program{--cb-program-accent:var(--klxm-accent,#1e87f0);--cb-program-line:rgba(0,0,0,.14);--cb-program-soft:rgba(0,0,0,.04)}
.cb-program ol{list-style:none;margin:0;padding:0}
.cb-program__group{margin:1.6em 0 .6em}
.cb-program__item{display:grid;grid-template-columns:minmax(6.5em,max-content) 1fr;gap:.2em 1.4em;padding:.8em 0;border-bottom:1px solid var(--cb-program-line);break-inside:avoid}
.cb-program ol>li:first-child{border-top:1px solid var(--cb-program-line)}
.cb-program--notime .cb-program__item{grid-template-columns:1fr}
.cb-program__time{font-weight:700;font-variant-numeric:tabular-nums;white-space:nowrap;color:var(--cb-program-accent)}
.cb-program__title{margin:0!important;font-size:1.05em;line-height:1.35;text-transform:none}
.cb-program__speaker{margin:.15em 0 0!important;font-style:italic}
.cb-program__place{margin:.15em 0 0!important;font-size:.9em;opacity:.8}
.cb-program__text{margin-top:.25em}
.cb-program__text>:first-child{margin-top:0}
.cb-program__text>:last-child{margin-bottom:0}
.cb-program__text p,.cb-program__text ul,.cb-program__text ol{margin:.35em 0}
.cb-program__text ul{list-style:disc;padding-left:1.3em}
.cb-program__item--break{background:var(--cb-program-soft)}
.cb-program__item--break .cb-program__title{font-weight:400}
.cb-program__item--highlight .cb-program__title{color:var(--cb-program-accent)}
.cb-program__more{margin-top:.3em}
.cb-program__more summary{cursor:pointer;color:var(--cb-program-accent)}
.cb-program__sr{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap}
.cb-program--program .cb-program__item--break,.cb-program--program_line .cb-program__item--break{padding-inline:.6em;margin-inline:-.6em}
.cb-program--program_line .cb-program__item{position:relative;border:0;grid-template-columns:minmax(6.5em,max-content) 1.4em 1fr;padding:0 0 1.5em}
.cb-program--program_line.cb-program--notime .cb-program__item{grid-template-columns:1.4em 1fr}
.cb-program--program_line ol>li:first-child{border-top:0}
.cb-program--program_line .cb-program__dot{position:relative}
.cb-program--program_line .cb-program__dot::before{content:"";position:absolute;top:.35em;left:50%;width:.85em;height:.85em;border:3px solid var(--cb-program-accent);border-radius:50%;background:#fff;box-sizing:border-box;transform:translateX(-50%);z-index:1}
.cb-program--program_line .cb-program__dot::after{content:"";position:absolute;top:.6em;bottom:-1.9em;left:50%;width:2px;background:var(--cb-program-line);transform:translateX(-50%)}
.cb-program--program_line li:last-child .cb-program__dot::after{display:none}
.cb-program--program_line .cb-program__item--highlight .cb-program__dot::before{background:var(--cb-program-accent)}
.cb-program--program_line .cb-program__item--break{background:none;margin:0;padding-inline:0}
.cb-program--program_line .cb-program__item--break .cb-program__dot::before{border-color:var(--cb-program-line);width:.7em;height:.7em}
.cb-program--program_cards ol{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,max(15em,calc(100%/var(--cols) - 1.2em))),1fr));gap:1em}
.cb-program--program_cards .cb-program__item,.cb-program--program_cards ol>li:first-child{display:block;padding:1em 1.2em;border:1px solid var(--cb-program-line);border-top:4px solid var(--cb-program-accent);border-radius:4px;background:#fff;color:#333}
.cb-program--program_cards .cb-program__time{margin-bottom:.3em}
.cb-program--program_cards .cb-program__item--break,.cb-program--program_cards ol>li.cb-program__item--break:first-child{border-top-color:var(--cb-program-line);background:#f6f6f6}
.cb-program table{width:100%;border-collapse:collapse}
.cb-program th,.cb-program td{padding:.5em .8em;text-align:left;vertical-align:top;border-bottom:1px solid var(--cb-program-line)}
.cb-program tbody tr:nth-child(odd){background:var(--cb-program-soft)}
.cb-program tbody th.cb-program__grouprow{background:none;padding-top:1.2em;font-size:1.05em}
.cb-program td.cb-program__time{width:1%}
@media (max-width:639px){
.cb-program--program .cb-program__item{grid-template-columns:1fr}
.cb-program--program_line .cb-program__item{grid-template-columns:1.4em 1fr}
.cb-program--program_line .cb-program__time{grid-column:2;grid-row:1}
.cb-program--program_line .cb-program__dot{grid-column:1;grid-row:1/span 2}
.cb-program--program_line .cb-program__main{grid-column:2}
.cb-program td.cb-program__time{white-space:normal}
}
@media print{.cb-program__more:not([open])>*:not(summary){display:block}}
</style>
<?php endif ?>
<div class="cb-program cb-program--<?= rex_escape($style) ?><?= $anyTime ? '' : ' cb-program--notime' ?><?= rex_escape((string) $this->getVar('margin', '', false)) ?>"<?= 'program_cards' === $style ? ' style="--cols:' . max(1, min(3, (int) $this->getVar('cols', 2, false))) . '"' : '' ?>>
<?php if ('' !== $heading): ?><<?= $tag ?> class="uk-margin-small-bottom"><?= rex_escape($heading) ?></<?= $tag ?>><?php endif ?>
<?php if ('' !== $intro): ?><p><?= nl2br(rex_escape($intro)) ?></p><?php endif ?>
<?php if ('program_table' === $style): ?>
<table>
    <thead><tr><?= $anyTime ? '<th scope="col">Uhrzeit</th>' : '' ?><th scope="col">Programm</th></tr></thead>
    <?php foreach ($groups as $group): if (!$group['head'] && !$group['items']) { continue; } ?>
    <tbody>
        <?php if ($group['head']): ?><tr><th class="cb-program__grouprow" scope="colgroup" colspan="<?= $anyTime ? 2 : 1 ?>"><?= rex_escape($group['head']['title']) ?><?= $group['head']['html'] ?></th></tr><?php endif ?>
        <?php foreach ($group['items'] as $item): ?>
        <tr class="<?= $class($item) ? ('break' === $item['kind'] ? 'is-break' : '') : '' ?>"><?= $anyTime ? '<td class="cb-program__time">' . $time($item) . '</td>' : '' ?><td><?= $body($item, '' !== $item['title'] ? '<strong class="cb-program__title">' . rex_escape($item['title']) . '%badge%</strong>' : '') ?></td></tr>
        <?php endforeach ?>
    </tbody>
    <?php endforeach ?>
</table>
<?php else: foreach ($groups as $group): ?>
<?php if ($group['head']): ?><<?= $groupTag ?> class="cb-program__group"><?= rex_escape($group['head']['title']) ?></<?= $groupTag ?>><?= $group['head']['html'] ?><?php endif ?>
<?php if ($group['items']): ?>
<ol>
    <?php foreach ($group['items'] as $item): ?>
    <li class="<?= $class($item) ?>"><?php if ($anyTime): ?><div class="cb-program__time"><?= $time($item) ?></div><?php endif ?><?php if ('program_line' === $style): ?><div class="cb-program__dot" aria-hidden="true"></div><?php endif ?><div class="cb-program__main"><?= $body($item, $title($item)) ?></div></li>
    <?php endforeach ?>
</ol>
<?php endif ?>
<?php endforeach; endif ?>
</div>
<?= $close->parse('klxm_elements/wrapper.php') ?>
