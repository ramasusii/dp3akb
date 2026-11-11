<?php

use yii\helpers\Html;

/** @var array $answerMap */

$valueOf = function ($key) use ($answerMap) {
    if (!array_key_exists($key, $answerMap)) {
        return '';
    }

    $value = $answerMap[$key];

    return is_array($value)
        ? ''
        : (string) $value;
};

$ageRows = [
    ['label' => '0–5 tahun',  'female' => 'q6_1a', 'male' => 'q6_1h'],
    ['label' => '6–9 tahun',  'female' => 'q6_1b', 'male' => 'q6_1i'],
    ['label' => '10–14 tahun','female' => 'q6_1c', 'male' => 'q6_1j'],
    ['label' => '15–24 tahun','female' => 'q6_1d', 'male' => 'q6_1k'],
    ['label' => '25–49 tahun','female' => 'q6_1e', 'male' => 'q6_1l'],
    ['label' => '50–59 tahun','female' => 'q6_1f', 'male' => 'q6_1m'],
    ['label' => '60 tahun ke atas','female' => 'q6_1g', 'male' => 'q6_1n'],
];

$disabilityTypes = [
    ['label' => 'Tuli', 'key' => 'q6_5a'],
    ['label' => 'Netra', 'key' => 'q6_5b'],
    ['label' => 'Wicara', 'key' => 'q6_5c'],
    ['label' => 'Fisik', 'key' => 'q6_5d'],
    ['label' => 'Mental', 'key' => 'q6_5e'],
    ['label' => 'Intelektual', 'key' => 'q6_5f'],
];

$disabilityAgeRows = [
    ['label' => '0–5 tahun', 'female' => 'q6_6a', 'male' => 'q6_6h'],
    ['label' => '6–9 tahun', 'female' => 'q6_6b', 'male' => 'q6_6i'],
    ['label' => '10–14 tahun', 'female' => 'q6_6c', 'male' => 'q6_6j'],
    ['label' => '15–24 tahun', 'female' => 'q6_6d', 'male' => 'q6_6k'],
    ['label' => '24–49 (P) / 25–49 (L)', 'female' => 'q6_6e', 'male' => 'q6_6l'],
    ['label' => '50–59 tahun', 'female' => 'q6_6f', 'male' => 'q6_6m'],
    ['label' => '60 tahun ke atas', 'female' => 'q6_6g', 'male' => 'q6_6n'],
];
?>

<div class="kbg-demo-simple-intro">
    <div class="kbg-demo-simple-icon">
        <i class="fa fa-users"></i>
    </div>

    <div>
        <strong>Data Demografi Pengungsi</strong>
        <p>
            Data ditampilkan lebih ringkas agar mudah diisi dan dibaca.
            Struktur data serta penyimpanannya tetap menggunakan format instrumen yang sama.
        </p>
    </div>
</div>


<div class="kbg-demo-summary-grid">
    <div class="kbg-demo-field-card">
        <label>
            <span class="kbg-question-code">6.1</span>
            Jumlah total pengungsi
            <b class="kbg-required">*</b>
        </label>

        <div class="kbg-input-group">
            <input
                type="number"
                min="0"
                step="any"
                class="kbg-control"
                name="answers[q6_1]"
                value="<?= Html::encode($valueOf('q6_1')) ?>"
            >
            <span class="kbg-addon">orang</span>
        </div>
    </div>

    <div class="kbg-demo-field-card">
        <label>
            <span class="kbg-question-code">6.2</span>
            Jumlah kepala keluarga
        </label>

        <div class="kbg-input-group">
            <input
                type="number"
                min="0"
                step="any"
                class="kbg-control"
                name="answers[q6_2]"
                value="<?= Html::encode($valueOf('q6_2')) ?>"
            >
            <span class="kbg-addon">KK</span>
        </div>
    </div>

    <div class="kbg-demo-field-card">
        <label>
            <span class="kbg-question-code">6.3</span>
            Perempuan kepala keluarga
        </label>

        <div class="kbg-input-group">
            <input
                type="number"
                min="0"
                step="any"
                class="kbg-control"
                name="answers[q6_3]"
                value="<?= Html::encode($valueOf('q6_3')) ?>"
            >
            <span class="kbg-addon">orang</span>
        </div>
    </div>

    <div class="kbg-demo-field-card">
        <label>
            <span class="kbg-question-code">6.4</span>
            Perempuan hamil
        </label>

        <div class="kbg-input-group">
            <input
                type="number"
                min="0"
                step="any"
                class="kbg-control"
                name="answers[q6_4]"
                value="<?= Html::encode($valueOf('q6_4')) ?>"
            >
            <span class="kbg-addon">orang</span>
        </div>
    </div>
</div>


<div class="kbg-subheading kbg-demo-heading">
    <i class="fa fa-angle-right"></i>
    Komposisi Pengungsi menurut Jenis Kelamin &amp; Usia
</div>

<div class="kbg-demo-table-card">
    <div class="kbg-demo-table-scroll">
        <table class="kbg-demo-demography-table">
            <thead>
                <tr>
                    <th>Kelompok usia</th>
                    <th>Perempuan <small>(orang)</small></th>
                    <th>Laki-laki <small>(orang)</small></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ageRows as $row): ?>
                    <tr>
                        <td data-label="Kelompok usia">
                            <?= Html::encode($row['label']) ?>
                        </td>
                        <td data-label="Perempuan">
                            <input
                                type="number"
                                min="0"
                                step="any"
                                class="kbg-control kbg-demo-number"
                                name="answers[<?= Html::encode($row['female']) ?>]"
                                value="<?= Html::encode($valueOf($row['female'])) ?>"
                                data-demo-demography="<?= Html::encode($row['female']) ?>"
                            >
                        </td>
                        <td data-label="Laki-laki">
                            <input
                                type="number"
                                min="0"
                                step="any"
                                class="kbg-control kbg-demo-number"
                                name="answers[<?= Html::encode($row['male']) ?>]"
                                value="<?= Html::encode($valueOf($row['male'])) ?>"
                                data-demo-demography="<?= Html::encode($row['male']) ?>"
                            >
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="kbg-demo-auto-summary">
        <div>
            <span>Perempuan</span>
            <strong id="demoTotalFemale">0</strong>
        </div>
        <div>
            <span>Laki-laki</span>
            <strong id="demoTotalMale">0</strong>
        </div>
        <div>
            <span>Anak 0–14</span>
            <strong id="demoTotalChildren">0</strong>
        </div>
        <div>
            <span>Dewasa 15–59</span>
            <strong id="demoTotalAdult">0</strong>
        </div>
        <div>
            <span>Lansia 60+</span>
            <strong id="demoTotalElderly">0</strong>
        </div>
    </div>

    <div class="kbg-demo-helper-note">
        <i class="fa fa-info-circle"></i>
        Ringkasan jumlah di atas dihitung otomatis dari rincian usia dan tidak mengubah data yang disimpan.
    </div>
</div>


<div class="kbg-subheading kbg-demo-heading">
    <i class="fa fa-angle-right"></i>
    Penyandang Disabilitas
</div>

<div class="kbg-demo-disability-grid">
    <?php foreach ($disabilityTypes as $item): ?>
        <div class="kbg-demo-mini-field">
            <label><?= Html::encode($item['label']) ?></label>
            <div class="kbg-input-group">
                <input
                    type="number"
                    min="0"
                    step="any"
                    class="kbg-control"
                    name="answers[<?= Html::encode($item['key']) ?>]"
                    value="<?= Html::encode($valueOf($item['key'])) ?>"
                >
                <span class="kbg-addon">orang</span>
            </div>
        </div>
    <?php endforeach; ?>
</div>


<details class="kbg-demo-detail-box">
    <summary>
        <span>
            <i class="fa fa-wheelchair"></i>
            Rincian disabilitas menurut jenis kelamin &amp; usia
        </span>
        <small>Klik untuk membuka rincian</small>
    </summary>

    <div class="kbg-demo-detail-body">
        <div class="kbg-demo-table-scroll">
            <table class="kbg-demo-demography-table">
                <thead>
                    <tr>
                        <th>Kelompok usia</th>
                        <th>Perempuan <small>(orang)</small></th>
                        <th>Laki-laki <small>(orang)</small></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($disabilityAgeRows as $row): ?>
                        <tr>
                            <td data-label="Kelompok usia">
                                <?= Html::encode($row['label']) ?>
                            </td>
                            <td data-label="Perempuan">
                                <input
                                    type="number"
                                    min="0"
                                    step="any"
                                    class="kbg-control kbg-demo-number"
                                    name="answers[<?= Html::encode($row['female']) ?>]"
                                    value="<?= Html::encode($valueOf($row['female'])) ?>"
                                >
                            </td>
                            <td data-label="Laki-laki">
                                <input
                                    type="number"
                                    min="0"
                                    step="any"
                                    class="kbg-control kbg-demo-number"
                                    name="answers[<?= Html::encode($row['male']) ?>]"
                                    value="<?= Html::encode($valueOf($row['male'])) ?>"
                                >
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</details>


<script>
(function () {
    function numberValue(key) {
        var field = document.querySelector(
            '[data-demo-demography="' + key + '"]'
        );

        if (!field) {
            return 0;
        }

        var value = parseFloat(field.value);

        return isNaN(value) ? 0 : value;
    }

    function sum(keys) {
        return keys.reduce(function (total, key) {
            return total + numberValue(key);
        }, 0);
    }

    function formatNumber(value) {
        return Number.isInteger(value)
            ? value.toString()
            : value.toFixed(2).replace(/\.00$/, '');
    }

    function updateSummary() {
        var female = [
            'q6_1a', 'q6_1b', 'q6_1c', 'q6_1d',
            'q6_1e', 'q6_1f', 'q6_1g'
        ];

        var male = [
            'q6_1h', 'q6_1i', 'q6_1j', 'q6_1k',
            'q6_1l', 'q6_1m', 'q6_1n'
        ];

        var children = [
            'q6_1a', 'q6_1b', 'q6_1c',
            'q6_1h', 'q6_1i', 'q6_1j'
        ];

        var adult = [
            'q6_1d', 'q6_1e', 'q6_1f',
            'q6_1k', 'q6_1l', 'q6_1m'
        ];

        var elderly = ['q6_1g', 'q6_1n'];

        var targets = {
            demoTotalFemale: sum(female),
            demoTotalMale: sum(male),
            demoTotalChildren: sum(children),
            demoTotalAdult: sum(adult),
            demoTotalElderly: sum(elderly)
        };

        Object.keys(targets).forEach(function (id) {
            var node = document.getElementById(id);

            if (node) {
                node.textContent = formatNumber(targets[id]);
            }
        });
    }

    document.querySelectorAll('[data-demo-demography]').forEach(
        function (field) {
            field.addEventListener('input', updateSummary);
            field.addEventListener('change', updateSummary);
        }
    );

    updateSummary();
})();
</script>
