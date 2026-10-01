<?php
function alertMessage(string $message, string $type = 'info'): string {
    return '<div class="alert ' . htmlspecialchars($type) . '">' . htmlspecialchars($message) . '</div>';
}
