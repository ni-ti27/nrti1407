<?php

/*
| ONE SWITCH (in .env):
|   RTI_PAYMENT_FLOW=both      -> applicant chooses on the fee page: payment gateway, e-Challan (manual) or office
|   RTI_PAYMENT_FLOW=offline   -> cash / DD / cheque / applicant-reported e-Challan only
|   RTI_PAYMENT_FLOW=online    -> original flow: payment gateway only
| After changing .env run:  php artisan config:clear
*/
$flow = strtolower((string) env('RTI_PAYMENT_FLOW', 'both'));
if (!in_array($flow, ['online', 'offline', 'both'], true)) {
    $flow = 'both';
}

return [
    'payment_flow'    => $flow,
    'offline_enabled' => in_array($flow, ['offline', 'both'], true),
    'online_enabled'  => in_array($flow, ['online', 'both'], true),
];