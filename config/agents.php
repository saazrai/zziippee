<?php

return [
    'heartbeat_interval' => (int) env('AGENT_HEARTBEAT_INTERVAL', 45),
    'claim_interval' => (int) env('AGENT_CLAIM_INTERVAL', 15),
    'offline_after' => (int) env('AGENT_OFFLINE_AFTER', 120),
];
