<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY4_MIGRATION', 'XOOPS Smarty4 સ્થળાંતર');

define('_XOOPS_SMARTY4_SCANNER_RESULTS', 'સ્કૅનર પરિણામો');
define('_XOOPS_SMARTY4_SCANNER_RUN', 'સ્કૅન ચલાવો');
define('_XOOPS_SMARTY4_SCANNER_END', 'સ્કૅનરમાંથી બહાર નીકળો');
define('_XOOPS_SMARTY4_SCANNER_RULE', 'નિયમ');
define('_XOOPS_SMARTY4_SCANNER_MATCH', 'મેળ');
define('_XOOPS_SMARTY4_SCANNER_FILE', 'ફાઇલ');
define('_XOOPS_SMARTY4_SCANNER_FIXED', 'ઠીક કરેલ ગણતરી');
define('_XOOPS_SMARTY4_SCANNER_MANUAL_REVIEW', 'મેન્યુઅલ સમીક્ષા આવશ્યક');
define('_XOOPS_SMARTY4_SCANNER_AUTOFIX', 'આપમેળે ઠીક કરી શકાય છે: foreach આઇટમ ચલનું નામ "_item" ઉમેરીને બદલવામાં આવશે (દા.ત. "foo" એ "foo_item" બને છે).');
define('_XOOPS_SMARTY4_SCANNER_NOT_WRITABLE', 'લખવાયોગ્ય નથી');

define('_XOOPS_SMARTY4_RESCAN_OPTIONS', 'ફરીથી સ્કૅન વિકલ્પો');

define('_XOOPS_SMARTY4_FIX_BUTTON', 'નીચેના "હા" ચેકબોક્સ પર ક્લિક કરો અને પછી મળેલી કોઈપણ સમસ્યાઓને આપમેળે ઠીક કરવાનો પ્રયાસ કરવા Run Scan બટન પર ક્લિક કરો.');
define('_XOOPS_SMARTY4_SCANNER_MARK_COMPLETE', 'પૂર્ણ તરીકે ચિહ્નિત કરો');

define('_XOOPS_SMARTY4_TEMPLATE_DIR', 'ટેમ્પલેટ ડિરેક્ટરી (વૈકલ્પિક)');
define('_XOOPS_SMARTY4_TEMPLATE_EXT', 'ટેમ્પલેટ એક્સટેન્શન (વૈકલ્પિક)');


define(
    '_XOOPS_SMARTY4_SCANNER_OFFER',
    <<<'EOT'
<h3>XOOPS 2.7.0 introduces a significant change: Smarty 4</h3>

<p>Unfortunately, this change may potentially disrupt some older themes. Therefore, before proceeding with the upgrade, please ensure that you follow these steps:

<li>Run preflight.php to check for any outdated themes or module templates.</li>
<li>If any issues are identified, consult this document to understand the necessary modifications before proceeding with the upgrade.</li>
<li>After making the required changes, run preflight.php again.</li>
<li>If there are no more issues, you can begin the upgrade process.</li>
</p>
EOT,
);
