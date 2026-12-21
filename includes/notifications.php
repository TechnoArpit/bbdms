<?php

function bbdmsSendNotification($recipient, $subject, $message)
{
	if (!is_string($recipient) || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
		error_log('BBDMS notification skipped because the recipient email address is invalid.');
		return false;
	}

	$headers = array(
		'MIME-Version: 1.0',
		'Content-Type: text/plain; charset=UTF-8'
	);
	$fromAddress = getenv('BBDMS_NOTIFICATION_FROM');
	if ($fromAddress !== false && $fromAddress !== '') {
		if (!filter_var($fromAddress, FILTER_VALIDATE_EMAIL)) {
			error_log('BBDMS notification skipped because BBDMS_NOTIFICATION_FROM is invalid.');
			return false;
		}
		$headers[] = 'From: BBDMS <' . $fromAddress . '>';
	}

	// Configure PHP's mail transport in php.ini (or a server-side SMTP relay) before deployment.
	// Set BBDMS_NOTIFICATION_FROM to a valid sender address when the host requires it.
	$sent = mail($recipient, $subject, $message, implode("\r\n", $headers));
	if (!$sent) {
		error_log('BBDMS notification could not be sent by the configured PHP mail transport.');
	}

	return $sent;
}
