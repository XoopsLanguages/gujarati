<?php
/**
 * DebugBar Module - Main Language Constants
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              trabis <lusopoemas@gmail.com>
 * @author              Richard Griffith <richard@geekwright.com>
 */

define('_MD_DEBUGBAR_DEBUG', 'ડિબગ');
define('_MD_DEBUGBAR_INCLUDED_FILES', 'સામેલ ફાઇલો');
define('_MD_DEBUGBAR_PHP_VERSION', 'PHP આવૃત્તિ');
define('_MD_DEBUGBAR_NONE', 'કંઈ નહીં');
define('_MD_DEBUGBAR_ERRORS', 'ભૂલો');
define('_MD_DEBUGBAR_DEPRECATED', 'અપ્રચલિત');
define('_MD_DEBUGBAR_QUERIES', 'ક્વેરીઓ');
define('_MD_DEBUGBAR_BLOCKS', 'બ્લોક્સ');
define('_MD_DEBUGBAR_EXTRA', 'વધારાનું');
define('_MD_DEBUGBAR_TIMERS', 'ટાઈમર્સ');
define('_MD_DEBUGBAR_TIMETOLOAD', '%s ને લોડ થવામાં %s સેકન્ડ લાગી.');
define('_MD_DEBUGBAR_TOTAL', 'કુલ');
define('_MD_DEBUGBAR_NOT_CACHED', 'કૅશ થયેલ નથી');
define('_MD_DEBUGBAR_CACHED', 'કૅશ થયેલ (દર %s સેકન્ડે પુનર્જનિત થાય છે)');

// Value display labels (Smarty/DebugBar panels)
define('_MD_DEBUGBAR_EMPTY_STRING', '(ખાલી સ્ટ્રિંગ)');
define('_MD_DEBUGBAR_NULL', 'NULL');
define('_MD_DEBUGBAR_BOOL_TRUE', 'bool TRUE');
define('_MD_DEBUGBAR_BOOL_FALSE', 'bool FALSE');

// Extra panel labels
define('_MD_DEBUGBAR_DATABASE_QUERIES', 'ડેટાબેઝ ક્વેરીઓ');
define('_MD_DEBUGBAR_MEMORY_USAGE', 'મેમરી વપરાશ');
define('_MD_DEBUGBAR_QUERY_SUMMARY', '%d ક્વેરીઓ');
define('_MD_DEBUGBAR_QUERY_DUPLICATES', ' (%d ડુપ્લિકેટ)');
define('_MD_DEBUGBAR_BYTES', '%s બાઇટ્સ');
define('_MD_DEBUGBAR_DB_VERSION', '%s આવૃત્તિ');

// Query error formatting
define('_MD_DEBUGBAR_QUERY_ERROR', ' -- ભૂલ નંબર: %s ભૂલ સંદેશ: %s');
define('_MD_DEBUGBAR_QUERY_ERROR_RAY', '\\n-- ભૂલ #%s: %s');

// Ray labels
define('_MD_DEBUGBAR_RAY_EXCEPTION', 'અપવાદ');
define('_MD_DEBUGBAR_RAY_QUERY', 'ક્વેરી #%d');
define('_MD_DEBUGBAR_RAY_DUP', '[DUP x%d]');
define('_MD_DEBUGBAR_RAY_SLOW', ' ધીમું');
define('_MD_DEBUGBAR_RAY_BLOCK_CACHED', 'બ્લોક (કૅશ થયેલ %ds)');
define('_MD_DEBUGBAR_RAY_BLOCK_NOT_CACHED', 'બ્લોક (કૅશ થયેલ નથી)');
define('_MD_DEBUGBAR_RAY_DUMP', 'ડમ્પ');
define('_MD_DEBUGBAR_RAY_TEMPLATE_CONTEXT', 'ટેમ્પલેટ સંદર્ભ');
define('_MD_DEBUGBAR_RAY_NO_VARS', '(કોઈ ટેમ્પલેટ ચલો નથી)');
define('_MD_DEBUGBAR_RAY_VARS_COUNT', '%s (%d ચલો)');

// Install error messages
define('_MD_DEBUGBAR_ERR_DIR_CREATE', 'ડિરેક્ટરી "modules/debugbar/%s" બનાવવામાં આવી નથી');
define('_MD_DEBUGBAR_ERR_DIR_COPY', 'એસેટ કૉપિ દરમિયાન ડિરેક્ટરી "%s" બનાવવામાં નિષ્ફળ');
