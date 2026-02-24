<?php
/**
 * Template Part: Stats Bar
 */

$stats = array();
for ($i = 1; $i <= 4; $i++) {
    $number = '';
    $label  = '';
    if (function_exists('get_field')) {
        $number = get_field("stat_{$i}_number", 'option');
        $label  = get_field("stat_{$i}_label", 'option');
    }
    $stats[] = array(
        'number' => $number,
        'label'  => $label,
    );
}

// Defaults if ACF not filled
$defaults = array(
    array('number' => '120+', 'label' => 'Aktivních hráčů'),
    array('number' => '8',    'label' => 'Týmů mládeže'),
    array('number' => '15+',  'label' => 'Let tradice'),
    array('number' => '50+',  'label' => 'Turnajů ročně'),
);

foreach ($stats as $i => &$stat) {
    if (empty($stat['number'])) $stat['number'] = $defaults[$i]['number'];
    if (empty($stat['label']))  $stat['label']  = $defaults[$i]['label'];
}
unset($stat);
?>

<div class="stats-bar">
    <div class="container">
        <?php foreach ($stats as $stat) : ?>
            <div class="stat-card">
                <div class="stat-number"><?php echo esc_html($stat['number']); ?></div>
                <div class="stat-label"><?php echo esc_html($stat['label']); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
